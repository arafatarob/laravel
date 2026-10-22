<?php

namespace App\Jobs;

use App\Models\Post;
use App\Models\PostSchedule;
use App\Services\Social\SocialPublisher;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class PublishScheduledPost implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public int $timeout = 300;

    public int $maxExceptions = 5;

    /**
     * @var list<int>
     */
    public array $backoff = [60, 300, 900, 3600];

    public function __construct(public readonly int $scheduleId) {}

    public function handle(SocialPublisher $publisher): void
    {
        $schedule = DB::transaction(function (): ?PostSchedule {
            $schedule = PostSchedule::query()->lockForUpdate()->find($this->scheduleId);

            if (! $schedule || ! in_array($schedule->status, ['queued', 'processing'], true)) {
                return null;
            }

            $schedule->forceFill([
                'status' => 'processing',
                'attempts' => $schedule->attempts + 1,
                'last_error' => null,
            ])->save();

            $schedule->post()->update(['status' => 'publishing']);

            return $schedule->load(['post.media', 'socialAccount']);
        });

        if (! $schedule) {
            return;
        }

        $result = $publisher->publish($schedule);

        $schedule->forceFill([
            'status' => $result['status'],
            'provider_post_id' => $result['provider_post_id'],
            'published_at' => $result['status'] === 'published' ? now() : null,
            'provider_response' => $result['response'],
            'last_error' => null,
        ])->save();

        $this->updatePostStatus($schedule->post);
    }

    public function failed(Throwable $exception): void
    {
        $schedule = PostSchedule::query()->find($this->scheduleId);

        if (! $schedule || in_array($schedule->status, ['published', 'submitted', 'cancelled'], true)) {
            return;
        }

        $schedule->forceFill([
            'status' => 'failed',
            'last_error' => Str::limit($exception->getMessage(), 5000),
        ])->save();

        $this->updatePostStatus($schedule->post);

        Log::error('Scheduled post publishing failed.', [
            'schedule_id' => $schedule->id,
            'post_id' => $schedule->post_id,
            'platform' => $schedule->socialAccount?->platform,
            'attempts' => $schedule->attempts,
            'exception' => $exception::class,
        ]);
    }

    private function updatePostStatus(Post $post): void
    {
        $statuses = $post->schedules()->pluck('status');
        $pending = $statuses->contains(fn (string $status): bool => in_array($status, ['pending', 'queued', 'processing'], true));

        if ($pending) {
            return;
        }

        $hasSuccess = $statuses->contains(fn (string $status): bool => in_array($status, ['published', 'submitted'], true));
        $hasFailure = $statuses->contains('failed');

        $post->update([
            'status' => match (true) {
                $hasFailure && $hasSuccess => 'partially_published',
                $hasFailure => 'failed',
                default => 'published',
            },
        ]);
    }
}
