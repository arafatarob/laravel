<?php

namespace App\Services\Media;

use App\Models\Media;
use App\Models\PostSchedule;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;

class PublishedMediaUrlService
{
    public function forSchedule(Media $media, PostSchedule $schedule): string
    {
        $isAttached = $media->posts()
            ->where('posts.id', $schedule->post_id)
            ->exists();

        if (! $isAttached || $media->user_id !== $schedule->post?->user_id) {
            throw ValidationException::withMessages([
                'media' => 'The selected media is not attached to this scheduled post.',
            ]);
        }

        $account = $schedule->socialAccount;
        $variant = $media->media_type === 'video'
            ? 'portrait_video'
            : ($account?->platform === 'instagram' ? 'portrait' : 'square');
        $path = $media->variants[$variant]['path'] ?? null;

        if (! is_string($path)) {
            throw ValidationException::withMessages([
                'media' => 'Media processing has not produced the variant required by this platform.',
            ]);
        }

        return URL::temporarySignedRoute(
            'media.publish',
            now()->addMinutes(30),
            ['media' => $media, 'schedule' => $schedule, 'variant' => $variant],
        );
    }
}
