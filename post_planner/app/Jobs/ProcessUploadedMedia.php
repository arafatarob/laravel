<?php

namespace App\Jobs;

use App\Models\Media;
use App\Services\Media\MediaProcessingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class ProcessUploadedMedia implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 720;

    /**
     * @var list<int>
     */
    public array $backoff = [30, 120, 300];

    public function __construct(public readonly int $mediaId) {}

    public function handle(MediaProcessingService $processor): void
    {
        $media = Media::query()->find($this->mediaId);

        if (! $media || $media->processing_status === 'ready') {
            return;
        }

        $processor->process($media);
    }

    public function failed(Throwable $exception): void
    {
        $media = Media::query()->find($this->mediaId);

        if (! $media || $media->processing_status === 'ready') {
            return;
        }

        $media->forceFill([
            'processing_status' => 'failed',
            'processing_error' => Str::limit($exception->getMessage(), 5000),
        ])->save();

        Log::error('Uploaded media processing failed.', [
            'media_id' => $media->id,
            'user_id' => $media->user_id,
            'exception' => $exception::class,
        ]);
    }
}
