<?php

namespace App\Services\Social;

use App\Models\PostSchedule;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class TwitterApiService
{
    public function __construct(private readonly SocialTokenRefreshService $tokens) {}

    public function publish(PostSchedule $schedule): array
    {
        $schedule->loadMissing(['post.media', 'socialAccount']);
        $account = $schedule->socialAccount;

        if ($account->platform !== 'twitter' || $account->status !== 'connected') {
            throw new RuntimeException('Choose a connected Twitter/X account to publish this post.');
        }

        if ($schedule->post->media->isNotEmpty()) {
            throw new RuntimeException('Twitter/X media upload is not enabled yet. Remove media and schedule a text post.');
        }

        $text = trim($schedule->post->caption);
        $hashtags = collect($schedule->post->hashtags ?? [])
            ->map(fn (string $tag): string => '#'.ltrim(trim($tag), '#'))
            ->filter()
            ->implode(' ');

        if ($hashtags !== '') {
            $text = trim($text.' '.$hashtags);
        }

        if (mb_strlen($text) > 280) {
            throw new RuntimeException('Twitter/X posts are limited to 280 characters including hashtags.');
        }

        $response = Http::withToken($this->tokens->validAccessToken($account))
            ->acceptJson()
            ->timeout(45)
            ->post('https://api.twitter.com/2/tweets', ['text' => $text])
            ->throw()
            ->json();

        $postId = $response['data']['id'] ?? null;

        if (! is_string($postId)) {
            throw new RuntimeException('Twitter/X did not return a published post ID.');
        }

        return ['status' => 'published', 'provider_post_id' => $postId, 'response' => $response];
    }
}
