<?php

return [
    'ffmpeg' => env('FFMPEG_PATH', 'ffmpeg'),
    'ffprobe' => env('FFPROBE_PATH', 'ffprobe'),
    'max_image_kb' => (int) env('MEDIA_MAX_IMAGE_KB', 20480),
    'max_video_kb' => (int) env('MEDIA_MAX_VIDEO_KB', 512000),
    'max_video_seconds' => (int) env('MEDIA_MAX_VIDEO_SECONDS', 600),
    'image_variants' => [
        'square' => [1080, 1080],
        'portrait' => [1080, 1350],
        'story' => [1080, 1920],
    ],
    'video' => [
        'width' => 1080,
        'height' => 1920,
        'video_codec' => 'libx264',
        'audio_codec' => 'aac',
    ],
];
