<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · MediStock</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="min-h-screen lg:flex">
    <aside class="no-print flex w-full flex-col border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900 lg:fixed lg:inset-y-0 lg:w-64 lg:border-b-0 lg:border-r">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-6 py-6"><span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-600 text-xl font-black text-white">✚</span><span class="font-bold">MediStock <span class="block text-xs font-normal text-slate-500">PHARMACY ADMIN</span></span></a>
        <nav class="flex gap-2 overflow-x-auto px-4 pb-4 lg:flex-col lg:overflow-visible">
            @foreach ([['admin.dashboard','Overview'],['admin.medicines.index','Medicines'],['admin.batches.index','Inventory batches'],['admin.suppliers.index','Suppliers'],['admin.expiry.index','Expiry & quarantine'],['admin.reports.index','Sales reports'],['admin.users.index','Staff accounts']] as [$route,$label])
                <a href="{{ route($route) }}" class="whitespace-nowrap rounded-xl px-4 py-2.5 text-sm font-medium {{ request()->routeIs($route) ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="mt-auto hidden border-t border-slate-200 p-4 dark:border-slate-800 lg:block"><p class="truncate px-2 text-sm font-semibold">{{ auth()->user()->name }}</p><form method="POST" action="{{ route('logout') }}">@csrf<button class="mt-2 w-full rounded-xl px-3 py-2 text-left text-sm text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">Sign out</button></form></div>
    </aside>
    <main class="min-w-0 flex-1 lg:ml-64">
        <header class="no-print flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800 sm:px-8"><div><p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Pharmacy management</p><h1 class="mt-1 text-lg font-bold">@yield('heading', 'Overview')</h1></div><div class="flex items-center gap-2"><button data-theme-toggle class="rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700">☼ Theme</button><a href="{{ route('pos.terminal') }}" class="rounded-xl bg-slate-900 px-3 py-2 text-sm font-semibold text-white dark:bg-emerald-600">Open POS</a></div></header>
        <div class="p-5 sm:p-8">
            @if(session('status'))<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200">{{ session('status') }}</div>@endif
            @if($errors->any())<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-200">{{ $errors->first() }}</div>@endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
