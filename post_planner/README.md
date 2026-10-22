# Post Planner

Self-hosted Laravel application for connecting Facebook Pages, linked Instagram Business/Creator profiles, and TikTok accounts; preparing media; generating captions; and scheduling posts.

## Project structure

```text
app/
  Console/Commands/       Due-post dispatcher and admin role command
  Http/Controllers/       Dashboard, post, media, OAuth, and caption endpoints
  Jobs/                   Queued publishing and media processing
  Models/                 User, SocialAccount, Post, PostSchedule, Media
  Services/
    AI/                   OpenAI and Gemini caption generation
    Media/                Image/video transforms and signed delivery URLs
    Social/               Meta/TikTok API clients and token refresh
database/
  factories/
  migrations/             Users, permissions, media, posts, accounts, schedules
  seeders/                Admin/User role seeders
resources/
  css/ js/ views/          Tailwind assets, Breeze auth, planner screens
routes/
  console.php              One-minute due-post schedule
  web.php                  Authenticated planner and signed media routes
```

## Requirements

- PHP 8.3 or later with `bcmath`, `ctype`, `curl`, `fileinfo`, `gd` or `imagick`, `mbstring`, `openssl`, `pdo_mysql`, and `zip`.
- MySQL 8.0+ or a compatible recent MariaDB, and Redis 6+.
- Composer, Node.js/npm, FFmpeg, and FFprobe.
- A public HTTPS application URL for Meta/TikTok callbacks and for providers to fetch signed media.

On XAMPP, enable the required PHP extensions in the CLI's `php.ini` (the one shown by `php --ini`), then restart PHP/Apache. Predis is included, so PHP's native Redis extension is not required; a Redis server is still required for queued jobs.

## Local setup

1. Create a MySQL database named `post_planner` in phpMyAdmin or MySQL:

   ```sql
   CREATE DATABASE post_planner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Copy `.env.example` to `.env`, then set `APP_URL`, MySQL credentials, Redis host/password, API keys, and OAuth credentials. The checked-in example uses a local XAMPP MySQL account (`root`, blank password); change it for your machine.

3. Install dependencies and prepare the app:

   ```bash
   composer install
   php artisan key:generate
   npm install
   npm run build
   php artisan migrate --seed
   ```

4. Register through the app. To grant an existing user the Admin role:

   ```bash
   php artisan users:assign-admin admin@example.com
   ```

5. Run the local web server and a Redis worker:

   ```bash
   php artisan serve
   php artisan queue:work redis --queue=publishing,media --sleep=3 --tries=5 --timeout=840
   ```

6. Confirm the scheduler is registered, then run it once manually:

   ```bash
   php artisan schedule:list
   php artisan posts:dispatch-due
   ```

`APP_KEY` encrypts social tokens at rest. Keep `.env` private and back up the key; changing it makes existing encrypted account tokens unreadable. Cache uses the local file driver by default, while background work uses Redis.

## Provider setup

### Meta

- Create a Meta developer app and enable Facebook Login plus the required Graph API products.
- Set `META_APP_ID`, `META_APP_SECRET`, and `META_GRAPH_VERSION`.
- Register the exact callback URL `https://your-domain.example/social-accounts/meta/callback`.
- Request/review `pages_show_list`, `pages_read_engagement`, `pages_manage_posts`, `instagram_basic`, and `instagram_content_publish`.
- Instagram publishing requires an eligible Business/Creator profile linked to a Facebook Page and the necessary app permissions.

### TikTok

- Create a TikTok developer app and set `TIKTOK_CLIENT_KEY` and `TIKTOK_CLIENT_SECRET`.
- Register `https://your-domain.example/social-accounts/tiktok/callback` and request `user.info.basic`, `video.publish`, and `video.upload`.
- TikTok may require app review, direct-post authorization, privacy settings, and verification of the HTTPS domain used for `PULL_FROM_URL`.

### Caption generation

Set `AI_PROVIDER=openai` with `OPENAI_API_KEY`, or `AI_PROVIDER=gemini` with `GEMINI_API_KEY`. Models are configurable with `OPENAI_MODEL` and `GEMINI_MODEL`. Generated text is a draft: review it before scheduling.

## Media and publishing notes

- Uploaded originals are stored on Laravel's private local disk. Processed image variants are generated at 1:1, 4:5, and 9:16; video output is normalized to H.264/AAC MP4 at 9:16.
- FFmpeg/FFprobe binaries must be installed and available as `ffmpeg`/`ffprobe` on `PATH`, or set `FFMPEG_PATH` and `FFPROBE_PATH`.
- The publishing worker exposes only short-lived, signed media URLs. `APP_URL` must resolve publicly over HTTPS when Meta or TikTok fetches a scheduled media file. TikTok also requires domain verification.
- Provider permissions, app-review rules, region, account eligibility, media size/duration limits, and API version can change. API acceptance is not a guarantee that a post will appear; TikTok schedules are marked `submitted` while TikTok finishes its own processing.
- Failed jobs are stored in `failed_jobs`. Inspect with `php artisan queue:failed`; retry with `php artisan queue:retry all` after correcting the provider/configuration problem.

## Cron and workers

### Linux VPS

Run the scheduler once per minute:

```cron
* * * * * cd /var/www/post_planner && /usr/bin/php artisan schedule:run >> /var/www/post_planner/storage/logs/scheduler.log 2>&1
```

Keep a worker alive using Supervisor or systemd (recommended):

```ini
[program:post-planner-worker]
directory=/var/www/post_planner
command=/usr/bin/php artisan queue:work redis --queue=publishing,media --sleep=3 --tries=5 --timeout=840
user=www-data
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
redirect_stderr=true
stdout_logfile=/var/www/post_planner/storage/logs/worker.log
stopwaitsecs=900
```

Set `REDIS_QUEUE_RETRY_AFTER=900`, which is longer than the 840-second worker timeout. Restart workers after deployments with `php artisan queue:restart`.

### cPanel

In **cPanel → Cron Jobs**, add a job for every minute. Replace the paths/user with the values shown by your host:

```cron
* * * * * cd /home/CPANEL_USER/post_planner && /usr/local/bin/php artisan schedule:run >> /home/CPANEL_USER/post_planner/storage/logs/scheduler.log 2>&1
```

If the host does not offer a persistent worker manager, `flock` can prevent overlapping cron-started workers:

```cron
* * * * * /usr/bin/flock -n /tmp/post-planner-worker.lock /bin/sh -c 'cd /home/CPANEL_USER/post_planner && /usr/local/bin/php artisan queue:work redis --queue=publishing,media --stop-when-empty --tries=5 --timeout=840' >> /home/CPANEL_USER/post_planner/storage/logs/worker.log 2>&1
```

Ask the host whether cron jobs may run for up to 14 minutes; some shared hosts terminate long-running commands. If `flock` is unavailable, use the host's Supervisor/daemon feature or a managed VPS worker instead. Ensure `storage/` and `bootstrap/cache/` are writable by the PHP user.

### Windows/XAMPP

For a persistent local worker, keep this running in PowerShell:

```powershell
Set-Location C:\xampp\htdocs\post_planner
php artisan queue:work redis --queue=publishing,media --sleep=3 --tries=5 --timeout=840
```

Create a Windows Task Scheduler task to run `C:\xampp\php\php.exe` with arguments `artisan schedule:run` every minute, with the working directory set to the project folder. Start Redis separately (for example through a managed Redis-compatible service or Docker/WSL).
