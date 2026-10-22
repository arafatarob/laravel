<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Your workspace</p>
                <h1 class="mt-2 font-[Manrope] text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[30px]">Good to see you, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }} <span aria-hidden="true">✦</span></h1>
                <p class="mt-1.5 text-sm text-slate-500">Your social channels, content, and schedule — all in one place.</p>
            </div>
            <a href="{{ route('posts.index') }}" class="primary-action self-start sm:self-auto">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                Create a post
            </a>
        </div>
    </x-slot>

    <div class="space-y-7">
        @if (session('status'))
            <div role="status" class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800">
                <span class="grid size-7 shrink-0 place-items-center rounded-full bg-emerald-100">✓</span>{{ session('status') }}
            </div>
        @endif

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @php
                $stats = [
                    ['label' => 'Connected channels', 'value' => $counts['accounts'], 'hint' => 'Ready to publish', 'icon' => 'channels', 'tone' => 'violet'],
                    ['label' => 'Scheduled posts', 'value' => $counts['scheduled'], 'hint' => 'In your content queue', 'icon' => 'calendar', 'tone' => 'blue'],
                    ['label' => 'Published posts', 'value' => $counts['published'], 'hint' => 'Successfully shared', 'icon' => 'check', 'tone' => 'emerald'],
                    ['label' => 'Drafts', 'value' => $counts['drafts'], 'hint' => 'Ready when you are', 'icon' => 'draft', 'tone' => 'amber'],
                ];
                $tones = [
                    'violet' => ['icon' => 'bg-violet-50 text-violet-600', 'dot' => 'bg-violet-500'],
                    'blue' => ['icon' => 'bg-sky-50 text-sky-600', 'dot' => 'bg-sky-500'],
                    'emerald' => ['icon' => 'bg-emerald-50 text-emerald-600', 'dot' => 'bg-emerald-500'],
                    'amber' => ['icon' => 'bg-amber-50 text-amber-600', 'dot' => 'bg-amber-500'],
                ];
            @endphp
            @foreach ($stats as $stat)
                <article class="surface group p-5 transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_14px_36px_rgba(23,32,51,0.08)]">
                    <div class="flex items-center justify-between">
                        <span class="grid size-11 place-items-center rounded-[14px] {{ $tones[$stat['tone']]['icon'] }}">
                            @if($stat['icon'] === 'channels')
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path stroke-linecap="round" d="M3 19c0-2.8 2.2-5 5-5s5 2.2 5 5m1-4.5a4.5 4.5 0 0 1 7 3.8"/></svg>
                            @elseif($stat['icon'] === 'calendar')
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path stroke-linecap="round" d="M8 3v4m8-4v4M4 10h16m-11 4h2m3 0h2"/></svg>
                            @elseif($stat['icon'] === 'check')
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/><circle cx="12" cy="12" r="9"/></svg>
                            @else
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path stroke-linecap="round" d="M14 3v6h5m-9 5h5m-5 4h5"/></svg>
                            @endif
                        </span>
                        <span class="flex items-center gap-1.5 rounded-full bg-slate-50 px-2.5 py-1 text-[10px] font-semibold text-slate-500">
                            <span class="size-1.5 rounded-full {{ $tones[$stat['tone']]['dot'] }}"></span>All time
                        </span>
                    </div>
                    <p class="mt-5 font-[Manrope] text-[32px] font-extrabold leading-none tracking-tight text-slate-900">{{ number_format($stat['value']) }}</p>
                    <p class="mt-2 text-[13px] font-semibold text-slate-700">{{ $stat['label'] }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $stat['hint'] }}</p>
                </article>
            @endforeach
        </section>

        <section class="grid gap-6 xl:grid-cols-[minmax(0,1.6fr)_minmax(300px,0.8fr)]">
            <div class="surface overflow-hidden">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div>
                        <p class="eyebrow">Your content</p>
                        <h2 class="mt-1 font-[Manrope] text-base font-bold text-slate-900">Recent posts</h2>
                    </div>
                    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-violet-600 hover:text-violet-800">View planner <span aria-hidden="true">→</span></a>
                </div>
                @forelse ($posts as $post)
                    <article class="flex items-start gap-4 border-b border-slate-100 px-5 py-4 last:border-0 sm:px-6">
                        <div class="grid size-11 shrink-0 place-items-center rounded-xl {{ $post->status === 'published' ? 'bg-emerald-50 text-emerald-600' : 'bg-violet-50 text-violet-600' }}">
                            @if($post->media->isNotEmpty())
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 15-5-5L5 20"/></svg>
                            @else
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path stroke-linecap="round" d="M14 3v6h5m-9 5h5m-5 4h5"/></svg>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ $post->title ?: \Illuminate\Support\Str::limit($post->caption, 64) }}</p>
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold capitalize {{ $post->status === 'published' ? 'bg-emerald-50 text-emerald-700' : ($post->status === 'failed' ? 'bg-rose-50 text-rose-700' : 'bg-violet-50 text-violet-700') }}">{{ str_replace('_', ' ', $post->status) }}</span>
                            </div>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($post->caption, 100) }}</p>
                            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-400">
                                <span>{{ $post->schedules->pluck('socialAccount.platform')->filter()->unique()->map(fn ($platform) => ucfirst($platform))->join(' · ') ?: 'No channels' }}</span>
                                @if($post->schedules->isNotEmpty())
                                    <span aria-hidden="true">·</span>
                                    <span>{{ $post->schedules->first()->scheduled_at->timezone(auth()->user()->timezone)->format('M j, g:i A') }}</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="px-6 py-14 text-center">
                        <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-violet-50 text-violet-500">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path stroke-linecap="round" d="M8 3v4m8-4v4M4 10h16m4 4h2"/></svg>
                        </span>
                        <h3 class="mt-4 text-sm font-bold text-slate-800">Your next great post starts here</h3>
                        <p class="mx-auto mt-1 max-w-xs text-xs leading-5 text-slate-500">Create a post, choose your social accounts, and pick a time to publish.</p>
                        <a href="{{ route('posts.index') }}" class="primary-action mt-4 !py-2 text-xs">Plan your first post</a>
                    </div>
                @endforelse
            </div>

            <div class="space-y-6">
                <section class="surface overflow-hidden">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <div>
                            <p class="eyebrow">Connected platforms</p>
                            <h2 class="mt-1 font-[Manrope] text-base font-bold text-slate-900">Your channels</h2>
                        </div>
                        <a href="{{ route('social-accounts.index') }}" class="grid size-8 place-items-center rounded-lg text-slate-400 hover:bg-violet-50 hover:text-violet-600" aria-label="Manage social accounts">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                        </a>
                    </div>
                    <div class="space-y-1 p-3">
                        @forelse ($accounts->where('status', 'connected')->take(5) as $account)
                            @php
                                $platformStyle = match ($account->platform) {
                                    'facebook' => 'bg-blue-50 text-blue-600',
                                    'instagram' => 'bg-pink-50 text-pink-600',
                                    default => 'bg-slate-100 text-slate-800',
                                };
                                $platformLetter = match ($account->platform) {
                                    'facebook' => 'f',
                                    'instagram' => '◎',
                                    default => '♪',
                                };
                            @endphp
                            <div class="flex items-center gap-3 rounded-xl px-2.5 py-3 transition hover:bg-slate-50">
                                <span class="grid size-10 shrink-0 place-items-center rounded-xl text-lg font-extrabold {{ $platformStyle }}">{{ $platformLetter }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-bold capitalize text-slate-800">{{ $account->display_name }}</p>
                                    <p class="mt-0.5 text-[11px] capitalize text-slate-400">{{ $account->platform }} {{ $account->account_type ? '· '.$account->account_type : '' }}</p>
                                </div>
                                <span class="size-2 rounded-full bg-emerald-500" title="Connected"></span>
                            </div>
                        @empty
                            <div class="px-3 py-7 text-center">
                                <p class="text-xs font-semibold text-slate-700">No channels connected yet</p>
                                <p class="mt-1 text-[11px] text-slate-400">Connect a platform to start planning.</p>
                                <a href="{{ route('social-accounts.index') }}" class="secondary-action mt-3 !px-3 !py-2 !text-xs">Connect a channel</a>
                            </div>
                        @endforelse
                    </div>
                    @if($accounts->where('status', 'connected')->count() > 5)
                        <a href="{{ route('social-accounts.index') }}" class="block border-t border-slate-100 px-5 py-3 text-center text-[11px] font-bold text-violet-600 hover:bg-violet-50">See all {{ $accounts->where('status', 'connected')->count() }} accounts</a>
                    @endif
                </section>

                <section class="overflow-hidden rounded-2xl bg-gradient-to-br from-violet-600 via-violet-600 to-indigo-700 p-5 text-white shadow-lg shadow-violet-900/10">
                    <span class="grid size-10 place-items-center rounded-xl bg-white/15">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.8 5.5L19 10.5l-5.2 2L12 18l-1.8-5.5-5.2-2 5.2-2L12 3Zm6 12 1 3 3 1-3 1-1 3-1-3-3-1 3-1 1-3Z"/></svg>
                    </span>
                    <h2 class="mt-4 font-[Manrope] text-lg font-extrabold">A little AI inspiration?</h2>
                    <p class="mt-1.5 max-w-xs text-xs leading-5 text-violet-100">Turn a quick idea into a polished caption and relevant hashtags.</p>
                    <a href="{{ route('posts.index') }}" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-white px-3.5 py-2.5 text-xs font-bold text-violet-700 transition hover:bg-violet-50">Open post planner <span aria-hidden="true">→</span></a>
                </section>
            </div>
        </section>
    </div>
</x-app-layout>
