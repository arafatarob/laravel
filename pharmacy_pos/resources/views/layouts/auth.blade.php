<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $panel }} · MediStock POS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <main class="mx-auto flex min-h-screen max-w-6xl items-center justify-center px-4 py-10">
        <section class="grid w-full overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-200/50 dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/20 md:grid-cols-2">
            <div class="hidden flex-col justify-between bg-gradient-to-br from-emerald-600 via-teal-600 to-cyan-700 p-12 text-white md:flex">
                <a class="text-xl font-black tracking-tight" href="{{ route('pos.login') }}">✚ MediStock</a>
                <div><p class="mb-3 text-sm font-semibold uppercase tracking-[.2em] text-emerald-100">Pharmacy operations</p><h1 class="text-4xl font-bold leading-tight">Inventory you trust.<br>Care that counts.</h1><p class="mt-5 max-w-sm text-emerald-50">A secure, branch-aware workspace for pharmacy teams.</p></div>
                <p class="text-sm text-emerald-100">Secure access · Auditable sales · FIFO stock</p>
            </div>
            <div class="p-8 sm:p-12">@yield('content')</div>
        </section>
    </main>
</body>
</html>
