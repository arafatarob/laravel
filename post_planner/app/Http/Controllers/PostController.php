<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Post;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        return view('posts.index', [
            'posts' => $request->user()->posts()
                ->with(['schedules.socialAccount', 'media'])
                ->latest()
                ->paginate(15),
            'accounts' => $request->user()->socialAccounts()
                ->where('status', 'connected')
                ->orderBy('platform')
                ->get(),
            'media' => $request->user()->media()
                ->where('processing_status', 'ready')
                ->latest()
                ->limit(30)
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'caption' => ['required', 'string', 'max:10000'],
            'hashtags' => ['nullable', 'string', 'max:2000'],
            'ai_prompt' => ['nullable', 'string', 'max:2000'],
            'ai_tone' => ['nullable', 'string', 'max:64'],
            'target_language' => ['required', 'string', 'in:en,bn,fr'],
            'scheduled_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'platform' => ['required', 'string', 'in:facebook,instagram,tiktok,youtube,twitter,pinterest'],
            'social_account_ids' => ['required', 'array', 'min:1', 'max:20'],
            'social_account_ids.*' => ['required', 'integer', 'distinct'],
            'media_ids' => ['nullable', 'array', 'max:10'],
            'media_ids.*' => ['required', 'integer', 'distinct'],
            'youtube_title' => ['nullable', 'string', 'max:100'],
            'youtube_privacy' => ['nullable', 'string', 'in:private,unlisted,public'],
            'pinterest_board_id' => ['nullable', 'string', 'max:255'],
            'pinterest_title' => ['nullable', 'string', 'max:100'],
            'pinterest_link' => ['nullable', 'url', 'max:2048'],
        ]);

        $scheduledAt = CarbonImmutable::createFromFormat(
            'Y-m-d\TH:i',
            $validated['scheduled_at'],
            $request->user()->timezone,
        )->utc();

        if ($scheduledAt->lessThanOrEqualTo(now())) {
            return back()->withErrors(['scheduled_at' => 'Choose a publishing time in the future.'])->withInput();
        }

        $accounts = $request->user()->socialAccounts()
            ->whereIn('id', $validated['social_account_ids'])
            ->where('status', 'connected')
            ->get();

        if (
            $accounts->count() !== count($validated['social_account_ids'])
            || $accounts->contains(fn ($account): bool => $account->platform !== $validated['platform'])
        ) {
            throw ValidationException::withMessages([
                'social_account_ids' => 'Choose connected accounts for the selected platform only.',
            ]);
        }

        $mediaIds = $validated['media_ids'] ?? [];
        $media = Media::query()
            ->where('user_id', $request->user()->id)
            ->where('processing_status', 'ready')
            ->whereIn('id', $mediaIds)
            ->get();

        if ($media->count() !== count($mediaIds)) {
            throw ValidationException::withMessages([
                'media_ids' => 'Select only your media that has finished processing.',
            ]);
        }

        $images = $media->where('media_type', 'image');
        $videos = $media->where('media_type', 'video');
        $platform = $validated['platform'];

        $mediaError = match ($platform) {
            'instagram' => $media->isEmpty()
                ? 'Instagram posts need at least one image or one Reel video.'
                : ($images->isNotEmpty() && $videos->isNotEmpty()
                    ? 'Choose images for an Instagram feed post or one video for a Reel.'
                    : ($videos->isNotEmpty() && $videos->count() !== 1
                        ? 'An Instagram Reel supports one video.'
                        : ($images->count() > 10 ? 'An Instagram carousel supports up to 10 images.' : null))),
            'tiktok', 'youtube' => $videos->count() !== 1 || $media->count() !== 1
                ? ($platform === 'tiktok' ? 'TikTok posts need exactly one video.' : 'YouTube Shorts/videos need exactly one video.')
                : null,
            'twitter' => $media->isNotEmpty()
                ? 'Twitter/X currently supports text-only scheduled posts. Remove attached media before scheduling.'
                : (mb_strlen(trim($validated['caption'])) > 280 ? 'Twitter/X posts are limited to 280 characters.' : null),
            'pinterest' => $images->count() !== 1 || $media->count() !== 1
                ? 'Pinterest Pins need exactly one image.'
                : null,
            'facebook' => $videos->isNotEmpty() && ($videos->count() !== 1 || $media->count() !== 1)
                ? 'Facebook video posts support one video. Remove other media.'
                : ($images->count() > 10 ? 'Facebook image posts support up to 10 attached images.' : null),
            default => null,
        };

        if ($mediaError !== null) {
            throw ValidationException::withMessages(['media_ids' => $mediaError]);
        }

        if ($platform === 'youtube' && trim($validated['youtube_title'] ?? '') === '') {
            throw ValidationException::withMessages(['youtube_title' => 'Add a title for your YouTube video.']);
        }

        if ($platform === 'pinterest') {
            if ($accounts->count() !== 1) {
                throw ValidationException::withMessages(['social_account_ids' => 'Select one Pinterest account per Pin.']);
            }

            $boardExists = collect($accounts->first()->metadata['boards'] ?? [])
                ->contains(fn (array $board): bool => ($board['id'] ?? null) === ($validated['pinterest_board_id'] ?? null));

            if (! $boardExists) {
                throw ValidationException::withMessages(['pinterest_board_id' => 'Choose one of the connected Pinterest account’s boards.']);
            }
        }

        $post = $request->user()->posts()->create([
            'title' => $validated['title'] ?? null,
            'caption' => trim($validated['caption']),
            'hashtags' => collect(explode(',', $validated['hashtags'] ?? ''))
                ->map(static fn (string $tag): string => ltrim(trim($tag), '#'))
                ->filter()
                ->unique()
                ->take(30)
                ->values()
                ->all(),
            'ai_prompt' => $validated['ai_prompt'] ?? null,
            'ai_tone' => $validated['ai_tone'] ?? null,
            'target_language' => $validated['target_language'],
            'platform_options' => match ($platform) {
                'youtube' => [
                    'title' => trim($validated['youtube_title']),
                    'privacy' => $validated['youtube_privacy'] ?? 'private',
                ],
                'pinterest' => [
                    'board_id' => $validated['pinterest_board_id'],
                    'title' => trim($validated['pinterest_title'] ?? ''),
                    'link' => $validated['pinterest_link'] ?? null,
                ],
                default => [],
            },
            'status' => 'scheduled',
        ]);

        foreach ($mediaIds as $position => $mediaId) {
            $post->media()->attach($mediaId, ['position' => $position]);
        }

        foreach ($accounts as $account) {
            $post->schedules()->create([
                'social_account_id' => $account->id,
                'scheduled_at' => $scheduledAt,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('posts.index')->with('status', 'Your post was scheduled.');
    }
}
