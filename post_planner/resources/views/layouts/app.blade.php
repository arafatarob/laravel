<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#f6f7fb">

        <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name', 'Post Planner') }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen antialiased" x-data="{ sidebarOpen: false }">
        <div x-cloak x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/45 backdrop-blur-[2px] lg:hidden" @click="sidebarOpen = false" @keydown.escape.window="sidebarOpen = false"></div>

        @include('layouts.navigation')

        <div class="min-h-screen lg:pl-[264px]">
            <header class="sticky top-0 z-30 flex h-[76px] items-center justify-between border-b border-slate-200/70 bg-white/85 px-4 backdrop-blur-xl sm:px-7 lg:px-10">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="inline-flex size-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 lg:hidden" aria-label="Open navigation">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 lg:hidden">
                        <span class="grid size-9 place-items-center rounded-xl bg-violet-600 text-white">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 6.5A1.5 1.5 0 0 1 6.5 5h11A1.5 1.5 0 0 1 19 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 17.5v-11Z"/><path stroke-linecap="round" d="M8 9h8M8 12h5M8 15h3"/></svg>
                        </span>
                        <span class="font-[Manrope] text-sm font-extrabold tracking-tight text-slate-900">post<span class="text-violet-600">planner</span></span>
                    </a>
                    <div class="hidden lg:block">
                        <p class="eyebrow">{{ now()->format('l, F j') }}</p>
                        <p class="mt-0.5 text-sm font-semibold text-slate-700">{{ request()->routeIs('posts.*') ? 'Content planner' : (request()->routeIs('social-accounts.*') ? 'Social accounts' : (request()->routeIs('profile.*') ? 'Your profile' : 'Workspace overview')) }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('social-accounts.index') }}" class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:border-violet-200 hover:text-violet-700 sm:inline-flex">
                        <span class="relative flex size-2"><span class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-50"></span><span class="relative inline-flex size-2 rounded-full bg-emerald-500"></span></span>
                        {{ auth()->user()->socialAccounts()->where('status', 'connected')->count() }} channels connected
                    </a>
                    <a href="{{ route('posts.index') }}" class="primary-action !rounded-xl !px-3.5 !py-2.5 text-xs sm:!px-4 sm:text-sm">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                        <span class="hidden sm:inline">Create post</span>
                        <span class="sm:hidden">Create</span>
                    </a>
                    <div class="hidden size-10 items-center justify-center rounded-full bg-violet-100 font-bold text-violet-700 sm:flex" aria-label="{{ auth()->user()->name }}">
                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-[1600px] px-4 pb-12 pt-7 sm:px-7 sm:pt-9 lg:px-10">
                @isset($header)
                    <div class="mb-7">{{ $header }}</div>
                @endisset
                {{ $slot }}
            </main>
            <footer class="px-4 pb-6 text-center text-xs text-slate-400 sm:px-7 lg:px-10">
                © {{ now()->year }} {{ config('app.name', 'Post Planner') }} <span class="mx-1.5">·</span> Plan thoughtfully. Publish consistently.
            </footer>
        </div>
    </body>
</html>
