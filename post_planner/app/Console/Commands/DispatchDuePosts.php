<?php

namespace App\Console\Commands;

use App\Jobs\PublishScheduledPost;
use App\Models\PostSchedule;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DispatchDuePosts extends Command
{
    protected $signature = 'posts:dispatch-due {--limit=100 : Maximum schedules to dispatch in one run}';

    protected $description = 'Queue posts whose scheduled publishing time has arrived';

    public function handle(): int
    {
        $limit = max(1, min(1000, (int) $this->option('limit')));
        $scheduleIds = PostSchedule::query()
            ->where('status', 'pending')
            ->where('scheduled_at', '<=', now())
            ->whereHas('post', fn ($query) => $query->where('status', 'scheduled'))
            ->orderBy('scheduled_at')
            ->limit($limit)
            ->pluck('id');

        $dispatched = 0;

        foreach ($scheduleIds as $scheduleId) {
            $queued = DB::transaction(function () use ($scheduleId): bool {
                $schedule = PostSchedule::query()->lockForUpdate()->find($scheduleId);

                if (! $schedule || $schedule->status !== 'pending' || $schedule->scheduled_at->isFuture()) {
                    return false;
                }

                $schedule->forceFill([
                    'status' => 'queued',
                    'queued_at' => now(),
                    'last_error' => null,
                ])->save();

                PublishScheduledPost::dispatch($schedule->id)->onQueue('publishing');

                return true;
            });

            if ($queued) {
                $dispatched++;
            }
        }

        $this->info("Queued {$dispatched} due post schedule(s).");

        return self::SUCCESS;
    }
}
