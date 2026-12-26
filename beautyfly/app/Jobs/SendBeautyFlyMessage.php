<?php

namespace App\Jobs;

use App\Models\NotificationLog;
use App\Services\BeautyFlyNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendBeautyFlyMessage implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [60, 300, 900];

    public function __construct(public readonly int $notificationLogId) {}

    public function handle(BeautyFlyNotificationService $notifications): void
    {
        $log = NotificationLog::query()->with(['client', 'booking.service', 'serviceSession.service'])->findOrFail($this->notificationLogId);

        if ($log->status === 'sent') {
            return;
        }

        $log->increment('attempts');

        try {
            $notifications->send($log);
            $log->update([
                'status' => 'sent',
                'sent_at' => now(),
                'error' => null,
            ]);
        } catch (\Throwable $exception) {
            $log->update([
                'status' => 'failed',
                'error' => mb_substr($exception->getMessage(), 0, 4000),
            ]);
            Log::error('BeautyFly notification delivery failed', [
                'notification_log_id' => $log->id,
                'channel' => $log->channel,
                'event' => $log->event,
                'exception' => $exception,
            ]);

            throw $exception;
        }
    }
}
