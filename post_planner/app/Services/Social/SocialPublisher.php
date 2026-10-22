<?php

namespace App\Services\Social;

use App\Models\PostSchedule;
use RuntimeException;

class SocialPublisher
{
    public function __construct(
        private readonly MetaGraphApiService $meta,
        private readonly TikTokApiService $tiktok,
        private readonly YouTubeApiService $youtube,
        private readonly TwitterApiService $twitter,
        private readonly PinterestApiService $pinterest,
    ) {}

    public function publish(PostSchedule $schedule): array
    {
        return match ($schedule->socialAccount?->platform) {
            'facebook', 'instagram' => $this->meta->publish($schedule),
            'tiktok' => $this->tiktok->publish($schedule),
            'youtube' => $this->youtube->publish($schedule),
            'twitter' => $this->twitter->publish($schedule),
            'pinterest' => $this->pinterest->publish($schedule),
            default => throw new RuntimeException('The scheduled social platform is not supported.'),
        };
    }
}
