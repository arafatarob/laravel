<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-50 flex w-[264px] -translate-x-full flex-col border-r border-slate-800/70 bg-[#111827] px-4 pb-5 pt-5 text-slate-300 transition-transform duration-300 lg:translate-x-0"
    aria-label="Main navigation"
>
    <div class="flex items-center justify-between px-2">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="grid size-10 place-items-center rounded-[14px] bg-violet-500 text-white shadow-lg shadow-violet-900/30">
                <svg class="size-[21px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 6.5A1.5 1.5 0 0 1 6.5 5h11A1.5 1.5 0 0 1 19 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 17.5v-11Z"/>
                    <path stroke-linecap="round" d="M8 9h8M8 12h5M8 15h3"/>
                </svg>
            </span>
            <span class="font-[Manrope] text-[15px] font-extrabold tracking-tight text-white">post<span class="text-violet-400">planner</span></span>
        </a>
        <button type="button" @click="sidebarOpen = false" class="grid size-9 place-items-center rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden" aria-label="Close navigation">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
    </div>

    <div class="mt-10 px-3">
        <p class="eyebrow !text-slate-500">Workspace</p>
    </div>
    <nav class="mt-3 space-y-1" @click="if ($event.target.closest('a')) sidebarOpen = false">
        <a href="{{ route('dashboard') }}" @class([
            'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold transition',
            'bg-violet-500/15 text-white ring-1 ring-inset ring-violet-400/20' => request()->routeIs('dashboard'),
            'text-slate-400 hover:bg-slate-800/70 hover:text-white' => !request()->routeIs('dashboard'),
        ]) @if(request()->routeIs('dashboard')) aria-current="page" @endif>
            <svg class="size-[18px] {{ request()->routeIs('dashboard') ? 'text-violet-300' : 'text-slate-500 group-hover:text-slate-200' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="4" rx="1.5"/><rect x="13" y="10" width="7" height="10" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/></svg>
            Overview
        </a>
        <a href="{{ route('posts.index') }}" @class([
            'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold transition',
            'bg-violet-500/15 text-white ring-1 ring-inset ring-violet-400/20' => request()->routeIs('posts.*'),
            'text-slate-400 hover:bg-slate-800/70 hover:text-white' => !request()->routeIs('posts.*'),
        ]) @if(request()->routeIs('posts.*')) aria-current="page" @endif>
            <svg class="size-[18px] {{ request()->routeIs('posts.*') ? 'text-violet-300' : 'text-slate-500 group-hover:text-slate-200' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path stroke-linecap="round" d="M8 3v4m8-4v4M4 10h16m-11 4h2m3 0h2m-7 3h2"/></svg>
            Content planner
            <span class="ml-auto rounded-md bg-slate-800 px-1.5 py-0.5 text-[10px] font-bold text-slate-400">30d</span>
        </a>
        <a href="{{ route('social-accounts.index') }}" @class([
            'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold transition',
            'bg-violet-500/15 text-white ring-1 ring-inset ring-violet-400/20' => request()->routeIs('social-accounts.*'),
            'text-slate-400 hover:bg-slate-800/70 hover:text-white' => !request()->routeIs('social-accounts.*'),
        ]) @if(request()->routeIs('social-accounts.*')) aria-current="page" @endif>
            <svg class="size-[18px] {{ request()->routeIs('social-accounts.*') ? 'text-violet-300' : 'text-slate-500 group-hover:text-slate-200' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path stroke-linecap="round" d="M3 19c0-2.8 2.2-5 5-5s5 2.2 5 5m1-4.5a4.5 4.5 0 0 1 7 3.8"/></svg>
            Social accounts
            @php($connectedCount = auth()->user()->socialAccounts()->where('status', 'connected')->count())
            @if($connectedCount)
                <span class="ml-auto flex size-5 items-center justify-center rounded-full bg-emerald-400/15 text-[10px] font-bold text-emerald-300">{{ $connectedCount }}</span>
            @endif
        </a>
    </nav>

    <div class="mt-8 px-3">
        <p class="eyebrow !text-slate-500">Preferences</p>
    </div>
    <nav class="mt-3 space-y-1" @click="if ($event.target.closest('a')) sidebarOpen = false">
        <a href="{{ route('profile.edit') }}" @class([
            'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-semibold transition',
            'bg-violet-500/15 text-white ring-1 ring-inset ring-violet-400/20' => request()->routeIs('profile.*'),
            'text-slate-400 hover:bg-slate-800/70 hover:text-white' => !request()->routeIs('profile.*'),
        ]) @if(request()->routeIs('profile.*')) aria-current="page" @endif>
            <svg class="size-[18px] {{ request()->routeIs('profile.*') ? 'text-violet-300' : 'text-slate-500 group-hover:text-slate-200' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="8" r="3.2"/><path stroke-linecap="round" d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg>
            Profile settings
        </a>
    </nav>

    <div class="mt-auto">
        <div class="overflow-hidden rounded-2xl border border-slate-700/70 bg-gradient-to-br from-slate-800 to-slate-900 p-4">
            <div class="flex items-center gap-2">
                <span class="grid size-7 place-items-center rounded-lg bg-amber-400/15 text-amber-300">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Zm6 12 1.1 2.9L22 19l-2.9 1.1L18 23l-1.1-2.9L14 19l2.9-1.1L18 15Z"/></svg>
                </span>
                <span class="text-xs font-bold text-white">Keep your rhythm</span>
            </div>
            <p class="mt-2 text-[11px] leading-5 text-slate-400">A little planning today makes tomorrow's publishing easier.</p>
            <a href="{{ route('posts.index') }}" class="mt-3 inline-flex items-center gap-1 text-[11px] font-bold text-violet-300 hover:text-violet-200">
                Plan a post <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="mt-4 flex items-center gap-3 border-t border-slate-800 pt-4">
            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-violet-400 to-indigo-500 text-sm font-bold text-white">
                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-xs font-semibold text-white">{{ auth()->user()->name }}</p>
                <p class="truncate text-[11px] text-slate-500">{{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="grid size-9 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-800 hover:text-white" aria-label="Log out" title="Log out">
                    <svg class="size-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>
