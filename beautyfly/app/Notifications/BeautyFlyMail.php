<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BeautyFlyMail extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $event,
        private readonly string $body,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('BeautyFly · '.$this->event)
            ->greeting('BeautyFly থেকে শুভেচ্ছা')
            ->line($this->body)
            ->salutation('BeautyFly Makeup Studio & Laser Center');
    }
}
