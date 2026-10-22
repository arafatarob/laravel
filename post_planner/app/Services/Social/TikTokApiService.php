<?php

namespace App\Services\Social;

use App\Models\Media;
use App\Models\PostSchedule;
use App\Services\Media\PublishedMediaUrlService;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class TikTokApiService
{
    public function __construct(
        private readonly PublishedMediaUrlService $mediaUrls,
        private readonly SocialTokenRefreshService $tokens,
    ) {}

    /**
     * @return array{status: string, provider_post_id: string, response: array}
     */
    public function publish(PostSchedule $schedule): array
    {
        $schedule->loadMissing(['post.media', 'socialAccount']);
        $account = $schedule->socialAccount;
        $videos = $schedule->post->media->filter(fn (Media $media): bool => $media->media_type === 'video');

        if ($account->platform !== 'tiktok') {
            throw new RuntimeException('The selected account is not a TikTok account.');
        }

        if ($account->status !== 'connected') {
            throw new RuntimeException('The TikTok account is not connected.');
        }

        $accessToken = $this->tokens->validAccessToken($account);

        if ($videos->count() !== 1 || $schedule->post->media->count() !== 1) {
            throw new RuntimeException('TikTok posts require exactly one video and no image attachments.');
        }

        $response = Http::baseUrl(rtrim(config('services.tiktok.base_url'), '/'))
            ->withToken($accessToken)
            ->acceptJson()
            ->timeout(120)
            ->retry(2, 1000)
            ->post('/v2/post/publish/video/init/', [
                'post_info' => [
                    'title' => $this->caption($schedule),
                    'privacy_level' => $account->metadata['privacy_level'] ?? 'PUBLIC_TO_EVERYONE',
                    'disable_duet' => false,
                    'disable_stitch' => false,
                    'disable_comment' => false,
                ],
                'source_info' => [
                    'source' => 'PULL_FROM_URL',
                    'video_url' => $this->mediaUrls->forSchedule($videos->first(), $schedule),
                ],
            ])
            ->throw()
            ->json();

        $errorCode = $response['error']['code'] ?? null;
        $publishId = $response['data']['publish_id'] ?? null;

        if ($errorCode !== 'ok' || ! is_string($publishId)) {
            throw new RuntimeException('TikTok did not accept the video for publishing.');
        }

        return ['status' => 'submitted', 'provider_post_id' => $publishId, 'response' => $response];
    }

    private function caption(PostSchedule $schedule): string
    {
        $hashtags = collect($schedule->post->hashtags ?? [])
            ->map(fn (string $tag): string => '#'.ltrim(trim($tag), '#'))
            ->filter()
            ->implode(' ');

        return trim($schedule->post->caption.($hashtags !== '' ? ' '.$hashtags : ''));
    }
}
