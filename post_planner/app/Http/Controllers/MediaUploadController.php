<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessUploadedMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MediaUploadController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $file = $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,mp4,mov',
                'max:'.max(config('post-planner.max_image_kb'), config('post-planner.max_video_kb')),
            ],
        ])['file'];

        $mimeType = $file->getMimeType();
        $isImage = is_string($mimeType) && str_starts_with($mimeType, 'image/');
        $isVideo = is_string($mimeType) && str_starts_with($mimeType, 'video/');

        if (! $isImage && ! $isVideo) {
            throw ValidationException::withMessages(['file' => 'Only supported image and video files may be uploaded.']);
        }

        $maxKilobytes = $isImage
            ? config('post-planner.max_image_kb')
            : config('post-planner.max_video_kb');

        if ($file->getSize() > $maxKilobytes * 1024) {
            throw ValidationException::withMessages(['file' => 'The uploaded file exceeds the size limit for this media type.']);
        }

        $user = $request->user();
        $path = $file->store("users/{$user->id}/uploads", 'local');

        if (! is_string($path)) {
            throw new \RuntimeException('Unable to store the uploaded media.');
        }

        $media = $user->media()->create([
            'disk' => 'local',
            'path' => $path,
            'original_filename' => Str::limit(basename($file->getClientOriginalName()), 255, ''),
            'mime_type' => $mimeType,
            'media_type' => $isImage ? 'image' : 'video',
            'size_bytes' => $file->getSize(),
            'processing_status' => 'uploaded',
        ]);

        ProcessUploadedMedia::dispatch($media->id)->onQueue('media');

        return back()->with('status', 'Media uploaded. It will be available after processing finishes.');
    }
}
