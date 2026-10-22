<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">One place for every platform</p>
                <h1 class="mt-2 font-[Manrope] text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[30px]">Social accounts</h1>
                <p class="mt-1.5 text-sm text-slate-500">Connect the channels you manage, then choose a platform-specific post format.</p>
            </div>
            <span class="inline-flex items-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-600 shadow-sm sm:self-auto">
                <span class="size-2 rounded-full {{ $accounts->where('status', 'connected')->isNotEmpty() ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                {{ $accounts->where('status', 'connected')->count() }} connected
            </span>
        </div>
    </x-slot>

    <div class="mx-auto max-w-6xl space-y-6">
        @if (session('status'))
            <div role="status" class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800">
                <span class="grid size-7 shrink-0 place-items-center rounded-full bg-emerald-100">✓</span>{{ session('status') }}
            </div>
        @endif
        @if ($errors->any())
            <div role="alert" class="flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-800">
                <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v5m0 3h.01"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <section>
            <div class="mb-3">
                <p class="eyebrow">Connect your channels</p>
                <h2 class="mt-1 font-[Manrope] text-base font-bold text-slate-900">Choose a platform</h2>
                <p class="mt-1 text-xs leading-5 text-slate-500">Each provider requires your own developer app credentials and an exact callback URL. Until credentials are added, the connection button stays disabled.</p>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @php
                    $providers = [
                        [
                            'key' => 'meta', 'title' => 'Facebook & Instagram', 'description' => 'Connect Pages and linked Instagram Business or Creator profiles in one step.',
                            'route' => 'social-accounts.meta.redirect', 'label' => 'Meta', 'ready' => $providerSetup['meta'], 'glyph' => 'f', 'tone' => 'bg-blue-50 text-blue-600',
                            'callback' => route('social-accounts.meta.callback'),
                        ],
                        [
                            'key' => 'tiktok', 'title' => 'TikTok', 'description' => 'Connect a creator account for approved video publishing access.',
                            'route' => 'social-accounts.tiktok.redirect', 'label' => 'TikTok', 'ready' => $providerSetup['tiktok'], 'glyph' => '♪', 'tone' => 'bg-slate-100 text-slate-900',
                            'callback' => route('social-accounts.tiktok.callback'),
                        ],
                        [
                            'key' => 'youtube', 'title' => 'YouTube', 'description' => 'Connect your channel to schedule video uploads as Shorts or regular videos.',
                            'route' => 'social-accounts.youtube.redirect', 'label' => 'YouTube', 'ready' => $providerSetup['youtube'], 'glyph' => '▶', 'tone' => 'bg-red-50 text-red-600',
                            'callback' => route('social-accounts.youtube.callback'),
                        ],
                        [
                            'key' => 'twitter', 'title' => 'Twitter / X', 'description' => 'Connect with OAuth 2.0 PKCE for scheduled text posts.',
                            'route' => 'social-accounts.twitter.redirect', 'label' => 'X / Twitter', 'ready' => $providerSetup['twitter'], 'glyph' => '𝕏', 'tone' => 'bg-slate-100 text-slate-900',
                            'callback' => route('social-accounts.twitter.callback'),
                        ],
                        [
                            'key' => 'pinterest', 'title' => 'Pinterest', 'description' => 'Connect an account, load your boards, and schedule image Pins.',
                            'route' => 'social-accounts.pinterest.redirect', 'label' => 'Pinterest', 'ready' => $providerSetup['pinterest'], 'glyph' => 'P', 'tone' => 'bg-rose-50 text-rose-600',
                            'callback' => route('social-accounts.pinterest.callback'),
                        ],
                    ];
                @endphp
                @foreach ($providers as $provider)
                    <article class="surface flex min-h-[230px] flex-col p-5">
                        <div class="flex items-start justify-between gap-3">
                            <span class="grid size-11 place-items-center rounded-[14px] text-xl font-extrabold {{ $provider['tone'] }}">{{ $provider['glyph'] }}</span>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[9px] font-bold uppercase tracking-wide {{ $provider['ready'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                <span class="size-1.5 rounded-full {{ $provider['ready'] ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                {{ $provider['ready'] ? 'App configured' : 'Setup needed' }}
                            </span>
                        </div>
                        <h3 class="mt-4 font-[Manrope] text-sm font-extrabold text-slate-900">{{ $provider['title'] }}</h3>
                        <p class="mt-1 text-[11px] leading-5 text-slate-500">{{ $provider['description'] }}</p>
                        <div class="mt-auto pt-4">
                            @if ($provider['ready'])
                                <a href="{{ route($provider['route']) }}" class="primary-action w-full !py-2.5 !text-xs">Connect {{ $provider['label'] }} <span aria-hidden="true">→</span></a>
                            @else
                                <button type="button" disabled class="secondary-action w-full cursor-not-allowed !py-2.5 !text-xs opacity-60">Add app credentials to enable</button>
                            @endif
                            <details class="group mt-3">
                                <summary class="cursor-pointer list-none text-[10px] font-semibold text-slate-500 hover:text-violet-700">
                                    <span class="inline-flex items-center gap-1.5">Callback URL <svg class="size-3 transition group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.2 7.2a.75.75 0 0 1 1.06 0L10 10.94l3.74-3.74a.75.75 0 1 1 1.06 1.06l-4.27 4.27a.75.75 0 0 1-1.06 0L5.2 8.26a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg></span>
                                </summary>
                                <code class="mt-2 block break-all rounded-lg bg-slate-50 p-2 text-[9px] leading-4 text-slate-600">{{ $provider['callback'] }}</code>
                            </details>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="surface overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <p class="eyebrow">Your workspace</p>
                    <h2 class="mt-1 font-[Manrope] text-base font-bold text-slate-900">Connected accounts</h2>
                </div>
                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-500">{{ $accounts->count() }} total</span>
            </div>

            @forelse ($accounts as $account)
                <article class="flex flex-col gap-4 border-b border-slate-100 px-5 py-4 last:border-0 sm:flex-row sm:items-center sm:px-6">
                    <span class="grid size-11 shrink-0 place-items-center rounded-[14px] text-xl font-extrabold {{ $account->platformBadgeClass() }}">{{ $account->platformGlyph() }}</span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="truncate text-sm font-bold capitalize text-slate-800">{{ $account->display_name }}</h3>
                            <span class="rounded-full px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide {{ $account->status === 'connected' ? 'bg-emerald-50 text-emerald-700' : ($account->status === 'reauth_required' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-500') }}">
                                {{ str_replace('_', ' ', $account->status) }}
                            </span>
                        </div>
                        <p class="mt-1 truncate text-[11px] capitalize text-slate-400">{{ $account->platform }}{{ $account->username ? ' · @'.$account->username : '' }}{{ $account->account_type ? ' · '.$account->account_type : '' }}</p>
                        @if ($account->access_token_expires_at)
                            <p class="mt-1 text-[10px] text-slate-400">Token expires {{ $account->access_token_expires_at->diffForHumans() }}</p>
                        @endif
                        @if ($account->pending_schedules_count > 0)
                            <p class="mt-1 text-[10px] font-medium text-amber-700">{{ $account->pending_schedules_count }} scheduled post(s) are still active</p>
                        @endif
                    </div>
                    @if ($account->status !== 'disconnected')
                        <form method="POST" action="{{ route('social-accounts.disconnect', $account) }}" onsubmit="return confirm('Disconnect this social account?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary-action w-full !px-3 !py-2 !text-xs sm:w-auto">Disconnect</button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="px-5 py-12 text-center">
                    <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-violet-50 text-violet-500">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path stroke-linecap="round" d="M3 19c0-2.8 2.2-5 5-5s5 2.2 5 5m1-4.5a4.5 4.5 0 0 1 7 3.8"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-bold text-slate-800">Your channels will appear here</h3>
                    <p class="mx-auto mt-1 max-w-sm text-xs leading-5 text-slate-500">Set up a provider app above to securely authorize your social account. Your tokens stay encrypted.</p>
                </div>
            @endforelse
        </section>

        <div class="flex items-start gap-3 rounded-xl border border-sky-100 bg-sky-50/70 px-4 py-3.5">
            <svg class="mt-0.5 size-4 shrink-0 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 11v5m0-8h.01"/></svg>
            <p class="text-[11px] leading-5 text-sky-900/75">OAuth tokens are encrypted before storage and never displayed here. Providers may require app review, verified callback URLs, approved publishing scopes, and eligible account types. Localhost callback URLs are usually not accepted by production social apps.</p>
        </div>
    </div>
</x-app-layout>
