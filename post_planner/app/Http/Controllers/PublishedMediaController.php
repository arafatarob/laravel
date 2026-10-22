<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\PostSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PublishedMediaController extends Controller
{
    public function __invoke(Request $request, Media $media, PostSchedule $schedule)
    {
        $variant = $request->query('variant');
        $path = is_string($variant) ? ($media->variants[$variant]['path'] ?? null) : null;
        $attached = $media->posts()->whereKey($schedule->post_id)->exists();

        if (
            ! $attached
            || $schedule->post?->user_id !== $media->user_id
            || ! in_array($schedule->status, ['processing', 'submitted', 'published'], true)
            || ! is_string($path)
        ) {
            throw new NotFoundHttpException();
        }

        $mimeType = $media->variants[$variant]['mime_type'] ?? $media->mime_type;

        return Storage::disk($media->disk)->response(
            $path,
            basename($path),
            [
                'Content-Type' => $mimeType,
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, max-age=300',
            ],
            'inline',
        );
    }
}
