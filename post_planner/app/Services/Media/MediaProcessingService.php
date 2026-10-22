<?php

namespace App\Services\Media;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Laravel\Facades\Image;
use RuntimeException;
use Symfony\Component\Process\Process;

class MediaProcessingService
{
    public function process(Media $media): Media
    {
        $media->forceFill(['processing_status' => 'processing', 'processing_error' => null])->save();

        try {
            $path = Storage::disk($media->disk)->path($media->path);
            $variants = match ($media->media_type) {
                'image' => $this->processImage($media, $path),
                'video' => $this->processVideo($media, $path),
                default => throw new RuntimeException('Unsupported media type.'),
            };

            $media->forceFill([
                'variants' => $variants,
                'processing_status' => 'ready',
                'processing_error' => null,
            ])->save();

            return $media->refresh();
        } catch (\Throwable $exception) {
            $media->forceFill([
                'processing_status' => 'failed',
                'processing_error' => mb_substr($exception->getMessage(), 0, 5000),
            ])->save();

            throw $exception;
        }
    }

    private function processImage(Media $media, string $sourcePath): array
    {
        if (! extension_loaded('gd') && ! extension_loaded('imagick')) {
            throw new RuntimeException('Enable the PHP GD or Imagick extension to process images.');
        }

        $size = getimagesize($sourcePath);

        if ($size === false || $size[0] < 1 || $size[1] < 1) {
            throw new RuntimeException('The uploaded file is not a valid image.');
        }

        $variants = [];

        foreach (config('post-planner.image_variants') as $name => [$width, $height]) {
            $destination = "users/{$media->user_id}/processed/{$media->id}/{$name}.jpg";
            $image = Image::read($sourcePath)->cover($width, $height);
            $contents = (string) $image->encode(new JpegEncoder(quality: 85));

            if (! Storage::disk($media->disk)->put($destination, $contents)) {
                throw new RuntimeException("Unable to save the {$name} image variant.");
            }

            $variants[$name] = [
                'path' => $destination,
                'mime_type' => 'image/jpeg',
                'width' => $width,
                'height' => $height,
            ];
        }

        $media->forceFill(['width' => $size[0], 'height' => $size[1]])->save();

        return $variants;
    }

    private function processVideo(Media $media, string $sourcePath): array
    {
        $ffprobe = new Process([
            config('post-planner.ffprobe'),
            '-v', 'error',
            '-select_streams', 'v:0',
            '-show_entries', 'stream=codec_name,width,height:format=duration',
            '-of', 'json',
            $sourcePath,
        ]);
        $ffprobe->setTimeout(60);
        $ffprobe->mustRun();
        $details = json_decode($ffprobe->getOutput(), true, 512, JSON_THROW_ON_ERROR);
        $videoStream = $details['streams'][0] ?? null;
        $duration = (float) ($details['format']['duration'] ?? 0);

        if (! is_array($videoStream) || $duration <= 0) {
            throw new RuntimeException('The uploaded file does not contain a readable video stream.');
        }

        if ($duration > config('post-planner.max_video_seconds')) {
            throw new RuntimeException('The video exceeds the configured maximum duration.');
        }

        $directory = storage_path('app/temp');
        if (! is_dir($directory) && ! mkdir($directory, 0775, true) && ! is_dir($directory)) {
            throw new RuntimeException('Unable to create a temporary directory for video processing.');
        }

        $temporaryPath = $directory.DIRECTORY_SEPARATOR.'post-planner-'.$media->id.'-'.bin2hex(random_bytes(6)).'.mp4';
        $width = config('post-planner.video.width');
        $height = config('post-planner.video.height');
        $process = new Process([
            config('post-planner.ffmpeg'),
            '-y',
            '-i', $sourcePath,
            '-map', '0:v:0',
            '-map', '0:a:0?',
            '-vf', "scale={$width}:{$height}:force_original_aspect_ratio=increase,crop={$width}:{$height},setsar=1",
            '-c:v', config('post-planner.video.video_codec'),
            '-pix_fmt', 'yuv420p',
            '-c:a', config('post-planner.video.audio_codec'),
            '-movflags', '+faststart',
            '-t', (string) config('post-planner.max_video_seconds'),
            $temporaryPath,
        ]);
        $process->setTimeout(720);

        try {
            $process->mustRun();
            clearstatcache(true, $temporaryPath);
            $sizeBytes = filesize($temporaryPath);

            if ($sizeBytes === false || $sizeBytes > config('post-planner.max_video_kb') * 1024) {
                throw new RuntimeException('The processed video exceeds the configured upload size limit.');
            }

            $destination = "users/{$media->user_id}/processed/{$media->id}/portrait.mp4";
            $fileStream = fopen($temporaryPath, 'rb');

            if ($fileStream === false) {
                throw new RuntimeException('Unable to read the processed video.');
            }

            try {
                if (! Storage::disk($media->disk)->put($destination, $fileStream)) {
                    throw new RuntimeException('Unable to save the processed video.');
                }
            } finally {
                fclose($fileStream);
            }
        } finally {
            if (is_file($temporaryPath)) {
                unlink($temporaryPath);
            }
        }

        $media->forceFill([
            'width' => $videoStream['width'] ?? null,
            'height' => $videoStream['height'] ?? null,
            'duration_seconds' => round($duration, 2),
            'metadata' => [
                ...($media->metadata ?? []),
                'source_video_codec' => $videoStream['codec_name'] ?? null,
                'source_video_width' => $videoStream['width'] ?? null,
                'source_video_height' => $videoStream['height'] ?? null,
            ],
        ])->save();

        return [
            'portrait_video' => [
                'path' => $destination,
                'mime_type' => 'video/mp4',
                'width' => $width,
                'height' => $height,
                'duration_seconds' => round($duration, 2),
            ],
        ];
    }
}
