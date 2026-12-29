# BeautyFly Makeup Studio & Laser Center

BeautyFly is a Bangla-first Laravel website for a beauty studio. Demo service names, prices, timings and pictures are examples; replace them with approved studio information before launch. Laser and aesthetic information is not medical advice.

The interface uses a shared Kohl (`#1a241e`), Aurora (`#24816d`) and Ember (`#ca653c`) palette.

## স্থানীয়ভাবে চালানো (Windows + XAMPP)

### যা লাগবে

- XAMPP-এর PHP 8.5 এবং MySQL 8/MariaDB
- Composer 2
- Node.js এবং npm
- Apache/MySQL চালু করুন XAMPP Control Panel থেকে

প্রজেক্ট ফোল্ডার: `C:\xampp\htdocs\beautyfly`

### প্রথমবার setup

PowerShell-এ:

```powershell
cd C:\xampp\htdocs\beautyfly
composer install
npm install
```

MySQL-এ শুধু `beautyfly` নামে utf8mb4 database তৈরি করুন। `.env` ফাইলে `DB_DATABASE=beautyfly`, `DB_USERNAME`, `DB_PASSWORD`, এবং `APP_URL` নিজের পরিবেশ অনুযায়ী দিন। XAMPP default-এ database user `root` এবং password ফাঁকা।

```powershell
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
npm run build
```

`migrate:fresh` চালাবেন না—এটি database-এর সব টেবিল মুছে দিতে পারে। সাধারণ update-এর জন্য `php artisan migrate` যথেষ্ট।

অ্যাপ চালাতে `start.bat` double-click করুন। এটি asset তৈরি করে web server, queue worker ও scheduler আলাদা terminal-এ চালু করবে। তারপর `http://127.0.0.1:8000` খুলুন।

অ্যাডমিন লগইন: `http://127.0.0.1:8000/admin/login`

Local development admin login হলো setup-এর সময় তৈরি করা account। Database-এ password hash-ই থাকে। Live deploy-এর আগে শক্ত, আলাদা password দিন:

```powershell
php artisan beautyfly:change-admin-password
```

নতুন অ্যাডমিন তৈরি:

```powershell
php artisan beautyfly:make-admin
```

ইমেইল ও password terminal-এ দিন। Password terminal-এ গোপনে নেওয়া হয় এবং database-এ Laravel hash হিসেবে সংরক্ষিত হয়। এই project-এ তৈরি development admin password launch-এর আগে বদলান।

## ইমেইল, SMS ও WhatsApp keys

Secrets `.env`-এ রাখুন; কখনো Git, source code বা chat-এ পাঠাবেন না। `.env.example`-এ খালি placeholder আছে।

### Gmail SMTP

1. Google Account-এ 2-Step Verification চালু করুন।
2. Google Account → Security → App passwords-এ একটি mail app password তৈরি করুন। [Google-এর নির্দেশনা](https://support.google.com/accounts/answer/185833) অনুসরণ করুন; এই সুবিধার জন্য 2-Step Verification লাগবে।
3. App password-টি `.env`-এর `MAIL_USERNAME`-এ Gmail address এবং `MAIL_PASSWORD`-এ বসান।
4. `MAIL_MAILER=smtp`, `MAIL_HOST=smtp.gmail.com`, `MAIL_PORT=587`, `MAIL_SCHEME=smtp`, `MAIL_ENCRYPTION=tls` রাখুন।
5. `MAIL_FROM_ADDRESS` একই Gmail address দিন। Google Account password ব্যবহার করবেন না।

SMTP পরিবর্তনের পরে:

```powershell
php artisan config:clear
php artisan beautyfly:notification-test email your-address@example.com
```

`MAIL_MAILER=log` থাকলে email যাবে না—application log-এ লেখা হবে।

### Meta WhatsApp Cloud API

1. Meta for Developers-এ Business app তৈরি করে WhatsApp product যোগ করুন।
2. একটি test/production WhatsApp Business phone number এবং access token সেট up করুন।
3. Meta dashboard থেকে phone-number ID, business account ID এবং token সংগ্রহ করুন।
4. [WhatsApp template guide](https://developers.facebook.com/documentation/business-messaging/whatsapp/templates/overview) অনুসরণ করে WhatsApp Manager-এ বাংলা message template জমা দিয়ে approval নিন। Approved template ছাড়া business-initiated message পাঠানো যাবে না।
   Template-গুলো `Utility` category, `named` parameter format, এবং `{name}`, `{service}`, `{date}`, `{time}`, `{session_no}`, `{booking_id}`-এর জন্য একই নামের named variables দিয়ে তৈরি করুন। Template-এ যেসব variable আছে শুধু সেগুলোই পাঠানো হয়।
5. Token/chat-এ দেবেন না; `.env`-এ `META_WHATSAPP_TOKEN`, `META_WHATSAPP_PHONE_NUMBER_ID`, `META_WHATSAPP_BUSINESS_ACCOUNT_ID` বসান।
6. `META_GRAPH_VERSION`-এ Meta-র বর্তমান supported Graph API version এবং প্রতিটি event-এর জন্য WhatsApp Manager-এর approved name `.env`-এ (`WHATSAPP_TEMPLATE_BOOKING_CONFIRMATION`, `WHATSAPP_TEMPLATE_REMINDER_24H`, `WHATSAPP_TEMPLATE_SAME_DAY_REMINDER`, `WHATSAPP_TEMPLATE_NEXT_SESSION_DUE`, `WHATSAPP_TEMPLATE_OVERDUE_FOLLOW_UP`, `WHATSAPP_TEMPLATE_CANCEL_NOTICE`, `WHATSAPP_TEMPLATE_RESCHEDULE_NOTICE`) দিন।
7. Live driver [Meta Cloud API Messages endpoint](https://developers.facebook.com/documentation/business-messaging/whatsapp/reference/whatsapp-business-phone-number/message-api) ব্যবহার করে। চালুর আগে production phone number, approved template names/language ও webhook setup নিশ্চিত করুন।

`WHATSAPP_DRIVER=log` নিরাপদ default: message Laravel log-এ যাবে, WhatsApp-এ নয়। সব approved template ও credentials নিশ্চিত হলে `.env`-এ `WHATSAPP_DRIVER=meta` দিন। Live driver কেবল Meta Cloud API-র **template message endpoint** ব্যবহার করে; unapproved/free-form message পাঠায় না।

```powershell
php artisan beautyfly:notification-test whatsapp +8801XXXXXXXXX
```

### SMS gateway

`SMS_DRIVER=log` হলে SMS log-এ লেখা হয়, পাঠানো হয় না। কোন Bangladesh SMS provider ব্যবহার করবেন তা ঠিক হলে provider-এর **official API documentation** মিলিয়ে driver তৈরি করতে হবে। Provider/API key chat-এ দেবেন না; পরে পাওয়া key `.env`-এ `SMS_GATEWAY_API_KEY` ও `SMS_GATEWAY_SENDER_ID`-এ রাখুন।

```powershell
php artisan beautyfly:notification-test sms +8801XXXXXXXXX
```

### Reminder jobs

```powershell
php artisan queue:work --tries=3 --timeout=120
php artisan schedule:work
php artisan beautyfly:dispatch-reminders
```

SMS/WhatsApp/email preference এবং consent-সম্মত booking event-গুলো queue হয়। Retry-এর পর notification log ও admin panel-এ delivery status দেখা যায়। Reminder-গুলো duplicate না হয় সে জন্য database-এ unique deduplication key আছে.

## Admin panel

- Admin: services/prices, moderators/permissions, hours, holidays, studio settings, gallery, templates, audit logs, exports, notifications পরিচালনা করতে পারবেন।
- Moderator: admin-এর দেওয়া `bookings`, `clients`, `sessions` permissions অনুযায়ী server-side access পাবেন।
- Booking: status আপডেট, reschedule, CSV export।
- Client session history: শুধু OTP verification-এর পর public booking form-এ দেখা যায়। Admin client profile-এ সীমাবদ্ধ তথ্য দেখতে ও পুরনো session যোগ করতে পারেন।
- প্রতিটি slot-এর প্রাথমিক capacity ১; per-day hours, slot duration, weekly off ও holiday admin panel থেকে সম্পাদনাযোগ্য।

## cPanel-এ deploy

1. Hosting account-এ PHP 8.3+ এবং Laravel-এর দরকারি extensions চালু করুন; PHP 8.5 হলে Laravel 13 উপযুক্ত।
2. Git deploy/SSH/Composer দিয়ে project এমন private directory-তে রাখুন যাতে `.env`, `vendor` এবং application code public directory-তে প্রকাশ না পায়।
3. Domain document root-কে project-এর `public` directory-তে point করুন। Document root বদলানো সম্ভব না হলে hosting provider-এর Laravel deployment guide অনুসরণ করুন; `public`-এর বাইরে থাকা private files-এ web access বন্ধ আছে নিশ্চিত করুন।
4. MySQL-এ **নতুন, খালি** `beautyfly` database/user তৈরি করে `.env`-এ credentials দিন; `APP_KEY`, `APP_DEBUG=false`, `APP_URL=https://...`, `APP_TIMEZONE=Asia/Dhaka` সেট করুন।
5. SSH terminal-এ চালান:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan optimize
```

আগে থেকে data থাকলে seeder চালানোর আগে backup নিন। `migrate:fresh` ব্যবহার করবেন না।

6. Hosting control panel-এ Laravel-এর `storage` এবং `bootstrap/cache` writable করুন; `APP_DEBUG=false` রাখুন এবং HTTPS বাধ্যতামূলক করুন।
7. Queue worker চালুর জন্য Supervisor/systemd/process manager ব্যবহার করুন। উদাহরণ:

```bash
php /home/USER/path/beautyfly/artisan queue:work database --sleep=3 --tries=3 --timeout=120
```

Process manager চালু রাখুন এবং deploy-এর পরে queue worker restart করুন:

```bash
php artisan queue:restart
```

8. cPanel → Cron Jobs-এ প্রতি মিনিটে schedule চালান:

```cron
* * * * * cd /home/USER/path/beautyfly && php artisan schedule:run >> /dev/null 2>&1
```

9. HTTPS, backup/restore, SMTP, queue worker ও scheduler live চালিয়ে পরীক্ষা করুন। Demo price, address, map, phone ও gallery client-approved তথ্য দিয়ে বদলান।

## যাচাই

```powershell
php artisan test
vendor\bin\pint --test
npm run build
php artisan schedule:list
```
