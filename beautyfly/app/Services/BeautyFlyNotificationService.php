<?php

namespace App\Services;

use App\Jobs\SendBeautyFlyMessage;
use App\Models\Booking;
use App\Models\MessageTemplate;
use App\Models\NotificationLog;
use App\Models\ServiceSession;
use App\Notifications\BeautyFlyMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class BeautyFlyNotificationService
{
    public function queueBookingEvent(Booking $booking, string $event, ?string $revision = null): void
    {
        $booking->loadMissing(['client', 'service']);
        $channels = ['sms', 'whatsapp'];

        if ($booking->client->email) {
            $channels[] = 'email';
        }

        if (! in_array($event, ['booking_confirmation', 'cancel_notice', 'reschedule_notice'], true) && ! $booking->reminders_consent) {
            return;
        }

        foreach ($channels as $channel) {
            $this->queue($event, $channel, $booking, null, $revision);
        }
    }

    public function queueSessionEvent(ServiceSession $session, string $event): void
    {
        $session->loadMissing(['client', 'service', 'booking']);
        if (! $session->booking?->reminders_consent) {
            return;
        }

        foreach (['sms', 'whatsapp', 'email'] as $channel) {
            if ($channel === 'email' && ! $session->client->email) {
                continue;
            }

            $this->queue($event, $channel, null, $session);
        }
    }

    public function send(NotificationLog $log): void
    {
        $recipient = match ($log->channel) {
            'email' => $log->client?->email,
            'whatsapp' => $log->client?->whatsapp_phone ?: $log->client?->phone,
            'sms' => $log->client?->phone,
            default => null,
        };

        if (! $recipient) {
            throw new \RuntimeException("No recipient is available for {$log->channel} notification.");
        }

        $template = MessageTemplate::query()
            ->where('event', $log->event)
            ->where('channel', $log->channel)
            ->where('is_active', true)
            ->first();

        if (! $template) {
            throw new \RuntimeException("Active {$log->channel} template not found for {$log->event}.");
        }

        $booking = $log->booking;
        $session = $log->serviceSession;
        $service = $booking?->service ?? $session?->service;
        $date = $booking?->starts_at ?? $session?->next_due_on;
        $variables = [
            '{name}' => $log->client->name,
            '{service}' => $service?->name_bn ?? $service?->name ?? '',
            '{date}' => $date?->format('d-m-Y') ?? '',
            '{time}' => $booking?->starts_at?->format('H:i') ?? '',
            '{session_no}' => (string) ($booking?->session_number ?? ($session?->session_number ? $session->session_number + 1 : '')),
            '{booking_id}' => $booking?->booking_code ?? '',
        ];
        $message = str_replace(array_keys($variables), array_values($variables), $template->body_bn);

        if ($log->channel === 'email') {
            Notification::route('mail', $recipient)
                ->notify(new BeautyFlyMail($log->event, $message));
        } elseif ($log->channel === 'sms' && config('services.beautyfly.sms_driver') === 'log') {
            Log::info('BeautyFly SMS (log driver)', ['to' => $recipient, 'event' => $log->event, 'message' => $message]);
        } elseif ($log->channel === 'whatsapp' && config('services.beautyfly.whatsapp_driver') === 'log') {
            Log::info('BeautyFly WhatsApp (log driver)', ['to' => $recipient, 'event' => $log->event, 'message' => $message]);
        } elseif ($log->channel === 'whatsapp' && config('services.beautyfly.whatsapp_driver') === 'meta') {
            app(MetaWhatsAppCloudApi::class)->sendTemplate($log, $recipient, $variables, $template->body_bn);
        } else {
            throw new \RuntimeException("The live {$log->channel} driver is not configured.");
        }
    }

    private function queue(
        string $event,
        string $channel,
        ?Booking $booking,
        ?ServiceSession $session,
        ?string $revision = null,
    ): void {
        $identity = $booking
            ? 'booking-'.$booking->id
            : 'session-'.$session->id;
        $log = NotificationLog::query()->firstOrCreate(
            ['dedupe_key' => "{$event}:{$identity}:{$revision}:{$channel}"],
            [
                'booking_id' => $booking?->id,
                'service_session_id' => $session?->id,
                'client_id' => $booking?->client_id ?? $session?->client_id,
                'event' => $event,
                'channel' => $channel,
                'status' => 'pending',
            ],
        );

        if ($log->wasRecentlyCreated) {
            SendBeautyFlyMessage::dispatch($log->id)->afterCommit();
        }
    }
}
