<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Plan, create, publish</p>
                <h1 class="mt-2 font-[Manrope] text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[30px]">Content planner</h1>
                <p class="mt-1.5 text-sm text-slate-500">One idea, all your channels, right on schedule.</p>
            </div>
            <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-medium text-slate-500 shadow-sm">
                <svg class="size-4 text-violet-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                Times shown in {{ auth()->user()->timezone }}
            </div>
        </div>
    </x-slot>

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
        <div class="space-y-6">
            @if (session('status'))
                <div role="status" class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800">
                    <span class="grid size-7 shrink-0 place-items-center rounded-full bg-emerald-100">✓</span>{{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-800">
                    <p class="font-bold">There’s something to check:</p>
                    <ul class="mt-1 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('posts.store') }}" class="surface overflow-hidden">
                @csrf
                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div class="flex items-center gap-3">
                        <span class="grid size-9 place-items-center rounded-xl bg-violet-50 text-violet-600">
                            <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/></svg>
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Create a new post</h2>
                            <p id="composer-platform-hint" class="mt-0.5 text-xs text-slate-400">Choose a platform to see its post requirements.</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 p-5 sm:p-6">
                    @php($selectedPlatform = old('platform', $accounts->first()?->platform ?? 'facebook'))
                    <div>
                        <label for="platform" class="mb-1.5 block text-xs font-bold text-slate-700">Choose a platform</label>
                        <select id="platform" name="platform" required class="field-control sm:max-w-xs">
                            @foreach ([
                                'facebook' => 'Facebook Page',
                                'instagram' => 'Instagram',
                                'tiktok' => 'TikTok',
                                'youtube' => 'YouTube',
                                'twitter' => 'Twitter / X',
                                'pinterest' => 'Pinterest',
                            ] as $platformKey => $platformName)
                                <option value="{{ $platformKey }}" @selected($selectedPlatform === $platformKey)>{{ $platformName }}</option>
                            @endforeach
                        </select>
                        <p id="platform-requirements" class="mt-1.5 text-[11px] leading-5 text-slate-500"></p>
                    </div>

                    <div>
                        <label for="title" class="mb-1.5 block text-xs font-bold text-slate-700">Post title <span class="font-normal text-slate-400">(optional, for your reference)</span></label>
                        <input id="title" name="title" value="{{ old('title') }}" maxlength="255" placeholder="e.g. Friday product spotlight" class="field-control">
                    </div>

                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="caption" class="text-xs font-bold text-slate-700">Caption</label>
                            <span class="text-[11px] text-slate-400">Your audience sees this</span>
                        </div>
                        <textarea id="caption" name="caption" rows="6" required maxlength="10000" placeholder="What's the story you want to share today?" class="field-control min-h-36 resize-y leading-6">{{ old('caption') }}</textarea>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="hashtags" class="mb-1.5 block text-xs font-bold text-slate-700">Hashtags</label>
                            <input id="hashtags" name="hashtags" value="{{ old('hashtags') }}" placeholder="travel, photography, weekend" class="field-control">
                            <p class="mt-1.5 text-[11px] text-slate-400">Separate tags with commas. The # sign is optional.</p>
                        </div>
                        <div>
                            <label for="target_language" class="mb-1.5 block text-xs font-bold text-slate-700">Caption language</label>
                            <select id="target_language" name="target_language" class="field-control">
                                <option value="en" @selected(old('target_language', auth()->user()->locale) === 'en')>English</option>
                                <option value="bn" @selected(old('target_language', auth()->user()->locale) === 'bn')>বাংলা</option>
                                <option value="fr" @selected(old('target_language', auth()->user()->locale) === 'fr')>Français</option>
                            </select>
                        </div>
                    </div>

                    <section data-platform-panel="facebook,instagram,tiktok,youtube,twitter,pinterest" class="overflow-hidden rounded-2xl border border-violet-100 bg-gradient-to-br from-violet-50/80 to-indigo-50/60">
                        <div class="flex items-center gap-3 border-b border-violet-100/80 px-4 py-3">
                            <span class="grid size-8 place-items-center rounded-lg bg-white text-violet-600 shadow-sm">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.8 5.5L19 10.5l-5.2 2L12 18l-1.8-5.5-5.2-2 5.2-2L12 3Zm6 12 1 3 3 1-3 1-1 3-1-3-3-1 3-1 1-3Z"/></svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-slate-800">AI caption assistant</p>
                                <p class="text-[11px] text-slate-500">Get a first draft, then make it yours.</p>
                            </div>
                            <span class="ml-auto rounded-full bg-white/80 px-2.5 py-1 text-[10px] font-bold text-violet-600">AI</span>
                        </div>
                        <div class="space-y-3 p-4">
                            <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_140px]">
                                <div>
                                    <label for="ai_prompt" class="mb-1.5 block text-[11px] font-bold text-slate-600">What should the post be about?</label>
                                    <input id="ai_prompt" name="ai_prompt" value="{{ old('ai_prompt') }}" maxlength="2000" placeholder="Describe your post idea…" class="field-control !border-violet-100 !bg-white/90">
                                </div>
                                <div>
                                    <label for="ai_tone" class="mb-1.5 block text-[11px] font-bold text-slate-600">Writing tone</label>
                                    <input id="ai_tone" name="ai_tone" value="{{ old('ai_tone', 'friendly') }}" maxlength="64" placeholder="friendly" class="field-control !border-violet-100 !bg-white/90">
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <label for="ai_platform" class="sr-only">AI platform</label>
                                <span id="ai-platform-label" class="rounded-lg bg-white/90 px-3 py-2 text-xs font-semibold capitalize text-slate-600"></span>
                                <button id="generate-caption" type="button" class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-3.5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-violet-700 disabled:cursor-wait disabled:opacity-60">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.8 5.5L19 10.5l-5.2 2L12 18l-1.8-5.5-5.2-2 5.2-2L12 3Z"/></svg>
                                    Generate caption
                                </button>
                                <span id="ai-message" role="status" aria-live="polite" class="text-xs text-slate-500"></span>
                            </div>
                        </div>
                    </section>

                    <fieldset>
                        <div class="flex items-end justify-between gap-3">
                            <div>
                                <legend class="text-xs font-bold text-slate-700">Publish to</legend>
                                <p class="mt-1 text-[11px] text-slate-400">Select one or more connected channels.</p>
                            </div>
                            <a href="{{ route('social-accounts.index') }}" class="text-[11px] font-bold text-violet-600 hover:text-violet-800">Manage accounts</a>
                        </div>
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            @forelse ($accounts as $account)
                                <label data-platform-account="{{ $account->platform }}" data-boards="{{ json_encode($account->metadata['boards'] ?? [], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}" class="platform-account group flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-white p-3 transition hover:border-violet-200 hover:bg-violet-50/30 has-[:checked]:border-violet-300 has-[:checked]:bg-violet-50/60 has-[:checked]:ring-2 has-[:checked]:ring-violet-100">
                                    <input type="checkbox" name="social_account_ids[]" value="{{ $account->id }}" @checked(in_array($account->id, old('social_account_ids', []))) class="size-4 rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-xl text-base font-extrabold {{ $account->platformBadgeClass() }}">{{ $account->platformGlyph() }}</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-xs font-bold capitalize text-slate-800">{{ $account->display_name }}</span>
                                        <span class="mt-0.5 block text-[10px] capitalize text-slate-400">{{ $account->platform }} {{ $account->account_type ? '· '.$account->account_type : '' }}</span>
                                    </span>
                                    <span class="size-2 shrink-0 rounded-full bg-emerald-500" title="Connected"></span>
                                </label>
                            @empty
                                <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5 text-center">
                                    <p class="text-xs font-semibold text-slate-700">Connect a channel to get started</p>
                                    <p class="mt-1 text-[11px] text-slate-500">Your connected Facebook, Instagram, and TikTok accounts will appear here.</p>
                                    <a href="{{ route('social-accounts.index') }}" class="secondary-action mt-3 !px-3 !py-2 !text-xs">Connect social accounts</a>
                                </div>
                            @endforelse
                        </div>
                    </fieldset>

                    <fieldset>
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <legend class="text-xs font-bold text-slate-700">Add media</legend>
                                <p class="mt-1 text-[11px] text-slate-400">Choose up to 10 ready-to-publish files.</p>
                            </div>
                            <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-500">{{ $media->count() }} available</span>
                        </div>
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            @forelse ($media as $item)
                                <label data-media-type="{{ $item->media_type }}" class="platform-media flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 transition hover:border-violet-200 hover:bg-violet-50/30 has-[:checked]:border-violet-300 has-[:checked]:bg-violet-50/60 has-[:checked]:ring-2 has-[:checked]:ring-violet-100">
                                    <input type="checkbox" name="media_ids[]" value="{{ $item->id }}" @checked(in_array($item->id, old('media_ids', []))) class="size-4 rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-lg {{ $item->media_type === 'video' ? 'bg-amber-50 text-amber-600' : 'bg-sky-50 text-sky-600' }}">
                                        @if($item->media_type === 'video')
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="13" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m16 10 5-3v10l-5-3"/></svg>
                                        @else
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 20"/></svg>
                                        @endif
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-xs font-bold text-slate-700">{{ $item->original_filename }}</span>
                                        <span class="mt-0.5 block text-[10px] capitalize text-slate-400">{{ $item->media_type }} · {{ number_format($item->size_bytes / 1048576, 1) }} MB</span>
                                    </span>
                                </label>
                            @empty
                                <p class="col-span-full rounded-xl bg-slate-50 px-4 py-5 text-center text-xs text-slate-500">Your processed media will be available here.</p>
                            @endforelse
                        </div>
                        <p class="mt-2 text-[10px] leading-4 text-slate-400">Square, portrait, and story image crops are prepared automatically. Videos are normalized to vertical 9:16.</p>
                    </fieldset>

                    <section data-platform-panel="youtube,pinterest" class="hidden grid gap-4 rounded-xl border border-slate-200 bg-slate-50/80 p-4 sm:grid-cols-2">
                        <div data-platform-panel="youtube">
                            <label for="youtube_title" class="mb-1.5 block text-xs font-bold text-slate-700">YouTube video title</label>
                            <input id="youtube_title" name="youtube_title" value="{{ old('youtube_title') }}" maxlength="100" placeholder="Give your video a clear title" class="field-control">
                            <label for="youtube_privacy" class="mb-1.5 mt-3 block text-xs font-bold text-slate-700">Initial visibility</label>
                            <select id="youtube_privacy" name="youtube_privacy" class="field-control">
                                <option value="private" @selected(old('youtube_privacy', 'private') === 'private')>Private</option>
                                <option value="unlisted" @selected(old('youtube_privacy') === 'unlisted')>Unlisted</option>
                                <option value="public" @selected(old('youtube_privacy') === 'public')>Public</option>
                            </select>
                        </div>
                        <div data-platform-panel="pinterest">
                            <label for="pinterest_board_id" class="mb-1.5 block text-xs font-bold text-slate-700">Pinterest board</label>
                            <select id="pinterest_board_id" name="pinterest_board_id" data-board-select class="field-control">
                                <option value="">Choose a Pinterest account first</option>
                            </select>
                            <label for="pinterest_title" class="mb-1.5 mt-3 block text-xs font-bold text-slate-700">Pin title <span class="font-normal text-slate-400">(optional)</span></label>
                            <input id="pinterest_title" name="pinterest_title" value="{{ old('pinterest_title') }}" maxlength="100" placeholder="A short title for your Pin" class="field-control">
                            <label for="pinterest_link" class="mb-1.5 mt-3 block text-xs font-bold text-slate-700">Destination link <span class="font-normal text-slate-400">(optional)</span></label>
                            <input id="pinterest_link" type="url" name="pinterest_link" value="{{ old('pinterest_link') }}" maxlength="2048" placeholder="https://example.com" class="field-control">
                        </div>
                    </section>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-4">
                        <div class="flex items-center gap-2">
                            <svg class="size-4 text-violet-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path stroke-linecap="round" d="M8 3v4m8-4v4M4 10h16"/></svg>
                            <label for="scheduled_at" class="text-xs font-bold text-slate-700">Choose a publishing time</label>
                        </div>
                        <input id="scheduled_at" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', now(auth()->user()->timezone)->addHour()->format('Y-m-d\TH:i')) }}" required class="field-control mt-3">
                        <p class="mt-2 text-[10px] text-slate-400">Your post will be queued automatically at the selected time. {{ auth()->user()->timezone }} timezone.</p>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] leading-5 text-slate-400">Review your caption and channel selection before scheduling.</p>
                        <button type="submit" @disabled($accounts->isEmpty()) class="primary-action w-full sm:w-auto">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4m-4 7v2a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-2"/></svg>
                            Schedule post
                        </button>
                    </div>
                </div>
            </form>

            <section class="surface overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div>
                        <p class="eyebrow">Content library</p>
                        <h2 class="mt-1 font-[Manrope] text-base font-bold text-slate-900">Your posts</h2>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-500">{{ $posts->total() }} total</span>
                </div>
                @forelse ($posts as $post)
                    <article class="border-b border-slate-100 px-5 py-4 last:border-0 sm:px-6">
                        <div class="flex items-start gap-3">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl {{ $post->status === 'published' ? 'bg-emerald-50 text-emerald-600' : 'bg-violet-50 text-violet-600' }}">
                                <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path stroke-linecap="round" d="M14 3v6h5m-9 5h5m-5 4h5"/></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="truncate text-xs font-bold text-slate-800">{{ $post->title ?: \Illuminate\Support\Str::limit($post->caption, 80) }}</h3>
                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-bold capitalize {{ $post->status === 'published' ? 'bg-emerald-50 text-emerald-700' : ($post->status === 'failed' ? 'bg-rose-50 text-rose-700' : 'bg-violet-50 text-violet-700') }}">{{ str_replace('_', ' ', $post->status) }}</span>
                                </div>
                                <p class="mt-1.5 text-xs leading-5 text-slate-500">{{ \Illuminate\Support\Str::limit($post->caption, 180) }}</p>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @foreach ($post->schedules as $schedule)
                                        <span class="rounded-lg bg-slate-50 px-2.5 py-1.5 text-[10px] font-medium text-slate-500">
                                            <span class="capitalize">{{ $schedule->socialAccount->platform }}</span> · {{ str_replace('_', ' ', $schedule->status) }} · {{ $schedule->scheduled_at->timezone(auth()->user()->timezone)->format('M j, g:i A') }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="px-6 py-10 text-center">
                        <p class="text-sm font-semibold text-slate-700">No posts in your library yet</p>
                        <p class="mt-1 text-xs text-slate-400">Your scheduled posts will show up here.</p>
                    </div>
                @endforelse
                @if($posts->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $posts->links() }}</div>
                @endif
            </section>
        </div>

        <aside class="space-y-5 xl:sticky xl:top-[100px]">
            <section class="surface overflow-hidden">
                <div class="border-b border-slate-100 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="grid size-9 place-items-center rounded-xl bg-sky-50 text-sky-600">
                            <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5V19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2.5M12 3v12m0 0 4-4m-4 4-4-4"/></svg>
                        </span>
                        <div>
                            <h2 class="text-xs font-bold text-slate-800">Upload media</h2>
                            <p class="mt-0.5 text-[11px] text-slate-400">Images or video files</p>
                        </div>
                    </div>
                </div>
                @if ($errors->has('file'))
                    <p role="alert" class="mx-5 mt-4 rounded-lg bg-rose-50 px-3 py-2 text-xs text-rose-700">{{ $errors->first('file') }}</p>
                @endif
                <form method="POST" action="{{ route('media.store') }}" enctype="multipart/form-data" class="p-5">
                    @csrf
                    <label for="file" class="group flex cursor-pointer flex-col items-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/70 px-4 py-7 text-center transition hover:border-violet-300 hover:bg-violet-50/40">
                        <span class="grid size-11 place-items-center rounded-[14px] bg-white text-violet-500 shadow-sm transition group-hover:scale-105">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5V19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2.5M12 3v12m0 0 4-4m-4 4-4-4"/></svg>
                        </span>
                        <span class="mt-3 text-xs font-bold text-slate-700">Choose a file to upload</span>
                        <span class="mt-1 text-[10px] text-slate-400">JPG, PNG, WebP, MP4 or MOV</span>
                        <input id="file" type="file" name="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime" required class="sr-only" onchange="document.getElementById('selected-file').textContent = this.files[0]?.name ?? ''">
                    </label>
                    <p id="selected-file" class="mt-2 min-h-4 truncate text-center text-[10px] font-medium text-violet-600" aria-live="polite"></p>
                    <button type="submit" class="secondary-action mt-2 w-full !py-2.5 !text-xs">Upload and process</button>
                    <div class="mt-4 space-y-2 rounded-xl bg-slate-50 p-3">
                        <p class="flex justify-between text-[10px] text-slate-500"><span>Image limit</span><span class="font-bold text-slate-700">{{ number_format(config('post-planner.max_image_kb') / 1024) }} MB</span></p>
                        <p class="flex justify-between text-[10px] text-slate-500"><span>Video limit</span><span class="font-bold text-slate-700">{{ number_format(config('post-planner.max_video_kb') / 1024) }} MB</span></p>
                        <p class="flex justify-between text-[10px] text-slate-500"><span>Max duration</span><span class="font-bold text-slate-700">{{ floor(config('post-planner.max_video_seconds') / 60) }} min</span></p>
                    </div>
                    <p class="mt-3 text-[10px] leading-4 text-slate-400">Your files are stored privately and optimized before publishing.</p>
                </form>
            </section>

            <section class="surface p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="eyebrow">Ready to publish</p>
                        <h2 class="mt-1 text-xs font-bold text-slate-800">Connected channels</h2>
                    </div>
                    <a href="{{ route('social-accounts.index') }}" class="grid size-8 place-items-center rounded-lg text-slate-400 hover:bg-violet-50 hover:text-violet-600" aria-label="Manage connected channels">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    </a>
                </div>
                <div class="mt-3 space-y-2">
                    @forelse ($accounts as $account)
                        <div class="flex items-center gap-2.5 rounded-xl bg-slate-50 px-3 py-2.5">
                            <span class="size-2 shrink-0 rounded-full {{ $account->status === 'connected' ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                            <span class="min-w-0 flex-1 truncate text-[11px] font-semibold text-slate-700">{{ $account->display_name }}</span>
                            <span class="text-[9px] font-medium capitalize text-slate-400">{{ $account->platform }}</span>
                        </div>
                    @empty
                        <div class="rounded-xl bg-slate-50 p-4 text-center">
                            <p class="text-[11px] font-semibold text-slate-700">No connected accounts</p>
                            <a href="{{ route('social-accounts.index') }}" class="mt-2 inline-flex text-[10px] font-bold text-violet-600">Connect an account →</a>
                        </div>
                    @endforelse
                </div>
            </section>

            <div class="rounded-2xl border border-violet-100 bg-violet-50/70 p-4">
                <div class="flex gap-3">
                    <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-white text-violet-600">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01"/></svg>
                    </span>
                    <p class="text-[10px] leading-5 text-slate-600"><span class="font-bold text-slate-800">Quick tip:</span> Use a single caption that works across your selected channels, then preview the post for each platform before scheduling.</p>
                </div>
            </div>
        </aside>
    </div>

    <script>
        (() => {
            const platformSelect = document.getElementById('platform');
            const platformAccounts = [...document.querySelectorAll('.platform-account')];
            const platformMedia = [...document.querySelectorAll('.platform-media')];
            const aiLabel = document.getElementById('ai-platform-label');
            const boardSelect = document.getElementById('pinterest_board_id');
            const selectedBoard = @json(old('pinterest_board_id'));
            const labels = {
                facebook: ['Facebook Page', 'Facebook supports text, single images or videos, and image posts.'],
                instagram: ['Instagram', 'Instagram needs one image, an image carousel (up to 10), or one Reel video.'],
                tiktok: ['TikTok', 'TikTok posts need exactly one vertical video.'],
                youtube: ['YouTube', 'YouTube video publishing needs one video, a title, and an initial visibility.'],
                twitter: ['Twitter / X', 'Twitter/X text posts support up to 280 characters. Media uploads are not enabled yet.'],
                pinterest: ['Pinterest', 'Pinterest Pins need one image, a board, and optionally a destination link.'],
            };
            const mediaRules = {
                facebook: ['image', 'video'],
                instagram: ['image', 'video'],
                tiktok: ['video'],
                youtube: ['video'],
                twitter: [],
                pinterest: ['image'],
            };

            const updateBoardOptions = () => {
                if (!boardSelect) return;

                const selectedAccount = platformAccounts.find((label) =>
                    label.dataset.platformAccount === 'pinterest'
                    && label.querySelector('input[type="checkbox"]')?.checked
                );
                const boards = selectedAccount ? JSON.parse(selectedAccount.dataset.boards || '[]') : [];
                boardSelect.replaceChildren(new Option(boards.length ? 'Choose a board' : 'No boards found for this account', ''));

                for (const board of boards) {
                    boardSelect.add(new Option(board.name, board.id, false, board.id === selectedBoard));
                }
            };

            const updatePlatform = () => {
                const platform = platformSelect.value;
                const [label, help] = labels[platform];
                document.getElementById('ai-platform-label').textContent = label;
                document.getElementById('platform-requirements').textContent = help;
                document.getElementById('composer-platform-hint').textContent = `Create a ${label} post. ${help}`;

                document.querySelectorAll('[data-platform-panel]').forEach((panel) => {
                    const platforms = panel.dataset.platformPanel.split(',');
                    panel.classList.toggle('hidden', !platforms.includes(platform));
                });

                platformAccounts.forEach((account) => {
                    const input = account.querySelector('input[type="checkbox"]');
                    const visible = account.dataset.platformAccount === platform;
                    account.classList.toggle('hidden', !visible);

                    if (!visible) input.checked = false;
                });

                platformMedia.forEach((media) => {
                    const input = media.querySelector('input[type="checkbox"]');
                    const visible = mediaRules[platform].includes(media.dataset.mediaType);
                    media.classList.toggle('hidden', !visible);

                    if (!visible) input.checked = false;
                });

                const mediaLegend = document.querySelector('[data-media-help]');
                if (mediaLegend) mediaLegend.textContent = platform === 'twitter'
                    ? 'Media uploads are not enabled for Twitter/X posts.'
                    : 'Choose only media supported by the selected platform.';

                updateBoardOptions();
            };

            platformSelect.addEventListener('change', updatePlatform);
            platformAccounts.forEach((account) => {
                account.querySelector('input[type="checkbox"]')?.addEventListener('change', () => {
                    if (platformSelect.value === 'pinterest' && account.querySelector('input[type="checkbox"]').checked) {
                        platformAccounts
                            .filter((other) => other !== account && other.dataset.platformAccount === 'pinterest')
                            .forEach((other) => { other.querySelector('input[type="checkbox"]').checked = false; });
                    }
                    updateBoardOptions();
                });
            });
            updatePlatform();
        })();
    </script>

    <script>
        document.getElementById('generate-caption')?.addEventListener('click', async (event) => {
            const button = event.currentTarget;
            const message = document.getElementById('ai-message');
            const prompt = document.getElementById('ai_prompt').value.trim();

            if (!prompt) {
                message.textContent = 'Add a short idea for your caption first.';
                document.getElementById('ai_prompt').focus();
                return;
            }

            button.disabled = true;
            message.textContent = 'Creating your draft…';

            try {
                const response = await fetch(@json(route('ai.captions')), {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        prompt,
                        platform: document.getElementById('platform').value,
                        tone: document.getElementById('ai_tone').value,
                        language: document.getElementById('target_language').value,
                    }),
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Caption generation failed. Please try again.');
                }

                document.getElementById('caption').value = result.caption;
                document.getElementById('hashtags').value = result.hashtags.join(', ');
                message.textContent = 'Draft ready — review it before scheduling.';
            } catch (error) {
                message.textContent = error.message || 'Caption generation failed. Please try again.';
            } finally {
                button.disabled = false;
            }
        });
    </script>
</x-app-layout>
