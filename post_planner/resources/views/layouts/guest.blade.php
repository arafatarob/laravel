<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#f6f7fb">
        <title>{{ config('app.name', 'Post Planner') }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen antialiased">
        <main class="grid min-h-screen lg:grid-cols-[minmax(0,1.05fr)_minmax(480px,0.95fr)]">
            <section class="relative hidden overflow-hidden bg-[#111827] px-10 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
                <div class="absolute -right-36 top-16 size-[480px] rounded-full border border-white/[0.06]"></div>
                <div class="absolute -right-20 top-32 size-[350px] rounded-full border border-white/[0.08]"></div>
                <div class="absolute -bottom-48 -left-32 size-[500px] rounded-full bg-violet-600/20 blur-[100px]"></div>
                <a href="{{ route('home') }}" class="relative z-10 flex items-center gap-3">
                    <span class="grid size-11 place-items-center rounded-[14px] bg-violet-500">
                        <svg class="size-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 6.5A1.5 1.5 0 0 1 6.5 5h11A1.5 1.5 0 0 1 19 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 17.5v-11Z"/><path stroke-linecap="round" d="M8 9h8M8 12h5M8 15h3"/></svg>
                    </span>
                    <span class="font-[Manrope] text-base font-extrabold tracking-tight">post<span class="text-violet-400">planner</span></span>
                </a>

                <div class="relative z-10 my-16 max-w-xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-violet-300/20 bg-violet-400/10 px-3 py-1.5 text-[11px] font-semibold text-violet-200">
                        <span class="size-1.5 rounded-full bg-emerald-400"></span>
                        Your social media, in sync
                    </span>
                    <h1 class="mt-7 font-[Manrope] text-4xl font-extrabold leading-[1.16] tracking-tight xl:text-5xl">Make space for the <span class="text-violet-300">ideas.</span><br>We’ll help with the timing.</h1>
                    <p class="mt-5 max-w-md text-sm leading-7 text-slate-400">Bring your channels together, plan ahead, and publish with a little more peace of mind.</p>

                    <div class="mt-10 space-y-4">
                        @foreach ([
                            ['icon' => 'calendar', 'title' => 'Plan ahead', 'text' => 'Keep your publishing schedule in one place.'],
                            ['icon' => 'spark', 'title' => 'Find the words', 'text' => 'Shape a caption draft to fit your voice.'],
                            ['icon' => 'shield', 'title' => 'Stay in control', 'text' => 'Your connected account tokens stay encrypted.'],
                        ] as $feature)
                            <div class="flex items-center gap-3.5">
                                <span class="grid size-9 place-items-center rounded-xl border border-white/10 bg-white/[0.04] text-violet-300">
                                    @if($feature['icon'] === 'calendar')
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path stroke-linecap="round" d="M8 3v4m8-4v4M4 10h16"/></svg>
                                    @elseif($feature['icon'] === 'spark')
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.8 5.5L19 10.5l-5.2 2L12 18l-1.8-5.5-5.2-2 5.2-2L12 3Z"/></svg>
                                    @else
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 5 6v5c0 4.5 3 8.5 7 10 4-1.5 7-5.5 7-10V6l-7-3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
                                    @endif
                                </span>
                                <div>
                                    <p class="text-xs font-bold text-slate-100">{{ $feature['title'] }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-500">{{ $feature['text'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <p class="relative z-10 text-[11px] text-slate-500">© {{ now()->year }} {{ config('app.name', 'Post Planner') }} · Built for thoughtful publishing.</p>
            </section>

            <section class="flex min-h-screen flex-col justify-center px-5 py-10 sm:px-10 lg:px-12 xl:px-20">
                <a href="{{ route('home') }}" class="mx-auto mb-8 flex items-center gap-2.5 lg:hidden">
                    <span class="grid size-9 place-items-center rounded-xl bg-violet-600 text-white">
                        <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 6.5A1.5 1.5 0 0 1 6.5 5h11A1.5 1.5 0 0 1 19 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 17.5v-11Z"/><path stroke-linecap="round" d="M8 9h8M8 12h5M8 15h3"/></svg>
                    </span>
                    <span class="font-[Manrope] text-sm font-extrabold tracking-tight text-slate-900">post<span class="text-violet-600">planner</span></span>
                </a>
                <div class="mx-auto w-full max-w-[420px]">
                    {{ $slot }}
                </div>
            </section>
        </main>
    </body>
</html>
