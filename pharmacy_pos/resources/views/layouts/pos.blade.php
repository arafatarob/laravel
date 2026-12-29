<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS Terminal') · MediStock</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="no-print flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900 sm:px-7">
    <a href="{{ route('pos.terminal') }}" class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-600 font-black text-white">✚</span><span class="font-bold">MediStock <span class="text-xs font-medium text-slate-500">POS</span></span></a>
    <div class="flex items-center gap-2"><a href="{{ route('pos.shifts.index') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">Cash shift</a>@if(auth()->user()->hasAnyRole(['Super Admin','Branch Manager']))<a href="{{ route('admin.dashboard') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">Admin</a>@endif<button data-theme-toggle class="rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700">☼</button><form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-xl px-3 py-2 text-sm text-slate-500">Sign out</button></form></div>
</header>
<main class="mx-auto max-w-[1500px] p-4 sm:p-7">
    @if(session('status'))<div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-200">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="mb-5 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:bg-rose-950/40 dark:text-rose-200">{{ $errors->first() }}</div>@endif
    @yield('content')
</main>
@yield('scripts')
</body>
</html>
