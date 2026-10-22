<?php

namespace App\Services\Social;

use App\Models\Media;
use App\Models\PostSchedule;
use App\Services\Media\PublishedMediaUrlService;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MetaGraphApiService
{
    public function __construct(
        private readonly PublishedMediaUrlService $mediaUrls,
        private readonly SocialTokenRefreshService $tokens,
    ) {}

    /**
     * @return array{status: string, provider_post_id: string|null, response: array}
     */
    public function publish(PostSchedule $schedule): array
    {
        $schedule->loadMissing(['post.media', 'socialAccount']);
        $account = $schedule->socialAccount;

        if (! in_array($account->platform, ['facebook', 'instagram'], true)) {
            throw new RuntimeException('The selected account is not a Meta account.');
        }

        if ($account->status !== 'connected') {
            throw new RuntimeException("The {$account->platform} account is not connected.");
        }

        $account->access_token = $this->tokens->validAccessToken($account);

        return $account->platform === 'facebook'
            ? $this->publishFacebook($schedule)
            : $this->publishInstagram($schedule);
    }

    private function publishFacebook(PostSchedule $schedule): array
    {
        $account = $schedule->socialAccount;
        $media = $schedule->post->media;
        $caption = $this->caption($schedule);
        $pageId = $account->platform_account_id;

        if ($media->isEmpty()) {
            $response = $this->graph($account->access_token)
                ->asForm()
                ->post('/'.$pageId.'/feed', ['message' => $caption])
                ->throw()
                ->json();
        } elseif ($media->contains(fn (Media $item): bool => $item->media_type === 'video')) {
            if ($media->count() !== 1 || $media->first()->media_type !== 'video') {
                throw new RuntimeException('A Facebook video post can contain only one video.');
            }

            $response = $this->graph($account->access_token)
                ->asForm()
                ->post('/'.$pageId.'/videos', [
                    'file_url' => $this->mediaUrls->forSchedule($media->first(), $schedule),
                    'description' => $caption,
                ])
                ->throw()
                ->json();
        } elseif ($media->count() === 1) {
            $response = $this->graph($account->access_token)
                ->asForm()
                ->post('/'.$pageId.'/photos', [
                    'url' => $this->mediaUrls->forSchedule($media->first(), $schedule),
                    'message' => $caption,
                ])
                ->throw()
                ->json();
        } else {
            $attachments = [];

            foreach ($media as $item) {
                if ($item->media_type !== 'image') {
                    throw new RuntimeException('Facebook carousel posts support images only.');
                }

                $photo = $this->graph($account->access_token)
                    ->asForm()
                    ->post('/'.$pageId.'/photos', [
                        'url' => $this->mediaUrls->forSchedule($item, $schedule),
                        'published' => 'false',
                    ])
                    ->throw()
                    ->json();

                $photoId = $photo['id'] ?? null;

                if (! is_string($photoId)) {
                    throw new RuntimeException('Facebook did not return a photo ID for the carousel.');
                }

                $attachments['attached_media['.count($attachments).']'] = json_encode(
                    ['media_fbid' => $photoId],
                    JSON_THROW_ON_ERROR,
                );
            }

            $response = $this->graph($account->access_token)
                ->asForm()
                ->post('/'.$pageId.'/feed', ['message' => $caption, ...$attachments])
                ->throw()
                ->json();
        }

        $postId = $response['post_id'] ?? $response['id'] ?? null;

        if (! is_string($postId)) {
            throw new RuntimeException('Facebook did not return a published post ID.');
        }

        return ['status' => 'published', 'provider_post_id' => $postId, 'response' => $response];
    }

    private function publishInstagram(PostSchedule $schedule): array
    {
        $account = $schedule->socialAccount;
        $media = $schedule->post->media;

        if ($media->isEmpty()) {
            throw new RuntimeException('Instagram publishing requires at least one image or video.');
        }

        $video = $media->contains(fn (Media $item): bool => $item->media_type === 'video');

        if ($video && ($media->count() !== 1 || $media->first()->media_type !== 'video')) {
            throw new RuntimeException('Instagram Reels must contain exactly one video.');
        }

        if (! $video && $media->count() > 10) {
            throw new RuntimeException('Instagram carousels support at most 10 images.');
        }

        $children = [];

        if (! $video && $media->count() > 1) {
            foreach ($media as $item) {
                $children[] = $this->createInstagramContainer($account->access_token, $account->platform_account_id, [
                    'image_url' => $this->mediaUrls->forSchedule($item, $schedule),
                    'is_carousel_item' => 'true',
                ]);
            }

            $containerId = $this->createInstagramContainer($account->access_token, $account->platform_account_id, [
                'media_type' => 'CAROUSEL',
                'children' => implode(',', $children),
                'caption' => $this->caption($schedule),
            ]);
        } else {
            $item = $media->first();
            $container = $video
                ? [
                    'media_type' => 'REELS',
                    'video_url' => $this->mediaUrls->forSchedule($item, $schedule),
                    'share_to_feed' => 'true',
                    'caption' => $this->caption($schedule),
                ]
                : [
                    'image_url' => $this->mediaUrls->forSchedule($item, $schedule),
                    'caption' => $this->caption($schedule),
                ];

            $containerId = $this->createInstagramContainer($account->access_token, $account->platform_account_id, $container);
        }

        if ($video) {
            $this->waitForInstagramVideo($account->access_token, $containerId);
        }

        $response = $this->graph($account->access_token)
            ->asForm()
            ->post('/'.$account->platform_account_id.'/media_publish', ['creation_id' => $containerId])
            ->throw()
            ->json();

        $mediaId = $response['id'] ?? null;

        if (! is_string($mediaId)) {
            throw new RuntimeException('Instagram did not return a published media ID.');
        }

        return ['status' => 'published', 'provider_post_id' => $mediaId, 'response' => $response];
    }

    private function createInstagramContainer(string $token, string $accountId, array $payload): string
    {
        $response = $this->graph($token)
            ->asForm()
            ->post('/'.$accountId.'/media', $payload)
            ->throw()
            ->json();
        $id = $response['id'] ?? null;

        if (! is_string($id)) {
            throw new RuntimeException('Instagram did not return a media container ID.');
        }

        return $id;
    }

    private function waitForInstagramVideo(string $token, string $containerId): void
    {
        for ($attempt = 0; $attempt < 12; $attempt++) {
            $status = $this->graph($token)
                ->get('/'.$containerId, ['fields' => 'status_code'])
                ->throw()
                ->json('status_code');

            if ($status === 'FINISHED') {
                return;
            }

            if ($status === 'ERROR' || $status === 'EXPIRED') {
                throw new RuntimeException("Instagram video processing ended with status [{$status}].");
            }

            sleep(5);
        }

        throw new RuntimeException('Instagram video processing did not finish within one minute.');
    }

    private function graph(string $token): PendingRequest
    {
        $version = config('services.meta.graph_version');

        return Http::baseUrl('https://graph.facebook.com/'.$version)
            ->withToken($token)
            ->acceptJson()
            ->timeout(120)
            ->retry(2, 500);
    }

    private function caption(PostSchedule $schedule): string
    {
        $hashtags = collect($schedule->post->hashtags ?? [])
            ->map(fn (string $tag): string => '#'.ltrim(trim($tag), '#'))
            ->filter()
            ->implode(' ');

        return trim($schedule->post->caption.($hashtags !== '' ? PHP_EOL.PHP_EOL.$hashtags : ''));
    }
}
