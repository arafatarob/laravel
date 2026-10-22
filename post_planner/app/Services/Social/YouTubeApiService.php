<?php

namespace App\Services\Social;

use App\Models\PostSchedule;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class YouTubeApiService
{
    public function __construct(
        private readonly SocialTokenRefreshService $tokens,
    ) {}

    public function publish(PostSchedule $schedule): array
    {
        $schedule->loadMissing(['post.media', 'socialAccount']);
        $account = $schedule->socialAccount;

        if ($account->platform !== 'youtube' || $account->status !== 'connected') {
            throw new RuntimeException('Choose a connected YouTube channel to publish this video.');
        }

        if ($schedule->post->media->count() !== 1 || $schedule->post->media->first()->media_type !== 'video') {
            throw new RuntimeException('YouTube uploads need exactly one processed video.');
        }

        $media = $schedule->post->media->first();
        $path = $media->variants['portrait_video']['path'] ?? null;

        if (! is_string($path)) {
            throw new RuntimeException('Processed YouTube video file is missing.');
        }

        $localPath = Storage::disk($media->disk)->path($path);
        $fileSize = filesize($localPath);

        if ($fileSize === false) {
            throw new RuntimeException('Unable to read the processed YouTube video.');
        }

        $accessToken = $this->tokens->validAccessToken($account);
        $options = $schedule->post->platform_options ?? [];

        $init = curl_init('https://www.googleapis.com/upload/youtube/v3/videos?uploadType=resumable&part=snippet,status');

        if ($init === false) {
            throw new RuntimeException('Unable to initialize the YouTube upload request.');
        }

        curl_setopt_array($init, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer '.$accessToken,
                'Content-Type: application/json; charset=UTF-8',
                'X-Upload-Content-Type: video/mp4',
                'X-Upload-Content-Length: '.$fileSize,
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'snippet' => [
                    'title' => $options['title'] ?? $schedule->post->title ?? 'Scheduled video',
                    'description' => $this->caption($schedule),
                ],
                'status' => [
                    'privacyStatus' => $options['privacy'] ?? 'private',
                ],
            ], JSON_THROW_ON_ERROR),
            CURLOPT_TIMEOUT => 60,
        ]);

        $initResponse = curl_exec($init);
        $initStatus = curl_getinfo($init, CURLINFO_RESPONSE_CODE);
        $headerSize = curl_getinfo($init, CURLINFO_HEADER_SIZE);
        $initError = curl_error($init);
        curl_close($init);

        if (! is_string($initResponse)) {
            throw new RuntimeException('YouTube upload initialization failed: '.($initError ?: 'empty response'));
        }

        if ($initStatus < 200 || $initStatus >= 300) {
            throw new RuntimeException('YouTube rejected the upload initialization: '.substr($initResponse, $headerSize, 1000));
        }

        $headers = substr($initResponse, 0, $headerSize);
        preg_match('/^location:\s*(.+)$/im', $headers, $location);
        $uploadUrl = trim($location[1] ?? '');

        if (! str_starts_with($uploadUrl, 'https://www.googleapis.com/upload/youtube/v3/videos?')) {
            throw new RuntimeException('YouTube did not return a valid resumable upload URL.');
        }

        $stream = fopen($localPath, 'rb');

        if ($stream === false) {
            throw new RuntimeException('Unable to open the processed YouTube video.');
        }

        $upload = curl_init($uploadUrl);

        if ($upload === false) {
            fclose($stream);

            throw new RuntimeException('Unable to initialize the YouTube video transfer.');
        }

        curl_setopt_array($upload, [
            CURLOPT_UPLOAD => true,
            CURLOPT_INFILE => $stream,
            CURLOPT_INFILESIZE => $fileSize,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer '.$accessToken,
                'Content-Type: video/mp4',
                'Content-Length: '.$fileSize,
            ],
            CURLOPT_TIMEOUT => 840,
        ]);
        $responseBody = curl_exec($upload);
        $status = curl_getinfo($upload, CURLINFO_RESPONSE_CODE);
        $uploadError = curl_error($upload);
        curl_close($upload);
        fclose($stream);

        if (! is_string($responseBody)) {
            throw new RuntimeException('YouTube video transfer failed: '.($uploadError ?: 'empty response'));
        }

        $response = json_decode($responseBody, true);

        if ($status < 200 || $status >= 300 || ! is_array($response) || ! is_string($response['id'] ?? null)) {
            throw new RuntimeException('YouTube did not finish accepting the uploaded video: '.substr($responseBody, 0, 1000));
        }

        return [
            'status' => 'published',
            'provider_post_id' => $response['id'],
            'response' => $response,
        ];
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
