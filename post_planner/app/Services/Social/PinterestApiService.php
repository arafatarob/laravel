<?php

namespace App\Services\Social;

use App\Models\PostSchedule;
use App\Services\Media\PublishedMediaUrlService;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PinterestApiService
{
    public function __construct(
        private readonly SocialTokenRefreshService $tokens,
        private readonly PublishedMediaUrlService $mediaUrls,
    ) {}

    public function publish(PostSchedule $schedule): array
    {
        $schedule->loadMissing(['post.media', 'socialAccount']);
        $account = $schedule->socialAccount;
        $options = $schedule->post->platform_options ?? [];

        if ($account->platform !== 'pinterest' || $account->status !== 'connected') {
            throw new RuntimeException('Choose a connected Pinterest account to publish this Pin.');
        }

        if ($schedule->post->media->count() !== 1 || $schedule->post->media->first()->media_type !== 'image') {
            throw new RuntimeException('Pinterest Pins need exactly one processed image.');
        }

        $boardId = $options['board_id'] ?? null;
        $validBoard = collect($account->metadata['boards'] ?? [])
            ->contains(fn (array $board): bool => ($board['id'] ?? null) === $boardId);

        if (! is_string($boardId) || ! $validBoard) {
            throw new RuntimeException('Choose a valid board for this Pinterest Pin.');
        }

        $caption = trim($schedule->post->caption);
        $hashtags = collect($schedule->post->hashtags ?? [])
            ->map(fn (string $tag): string => '#'.ltrim(trim($tag), '#'))
            ->filter()
            ->implode(' ');

        if ($hashtags !== '') {
            $caption = trim($caption.' '.$hashtags);
        }

        $image = $schedule->post->media->first();
        $response = Http::withToken($this->tokens->validAccessToken($account))
            ->acceptJson()
            ->timeout(60)
            ->post('https://api.pinterest.com/v5/pins', [
                'board_id' => $boardId,
                'title' => $options['title'] ?: null,
                'description' => $caption,
                'link' => $options['link'] ?? null,
                'media_source' => [
                    'source_type' => 'image_url',
                    'url' => $this->mediaUrls->forSchedule($image, $schedule),
                ],
            ])
            ->throw()
            ->json();
        $pinId = $response['id'] ?? null;

        if (! is_string($pinId)) {
            throw new RuntimeException('Pinterest did not return a published Pin ID.');
        }

        return ['status' => 'published', 'provider_post_id' => $pinId, 'response' => $response];
    }
}
