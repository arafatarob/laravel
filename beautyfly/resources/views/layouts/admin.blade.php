<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'অ্যাডমিন') | BeautyFly</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-800">
    <header class="border-b border-rose-100 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('admin.bookings.index') }}" class="font-serif text-xl font-semibold text-rose-800">BeautyFly <span class="font-sans text-xs font-normal text-stone-500">ADMIN</span></a>
            <div class="flex items-center gap-3 text-sm">
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="rounded-lg border border-stone-200 px-3 py-2 hover:bg-stone-50">লগ আউট</button></form>
            </div>
        </div>
    </header>
    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-6 lg:grid-cols-[220px_1fr]">
        <nav class="flex flex-wrap content-start gap-2 lg:flex-col">
            @if(auth()->user()->isAdmin())
                <a class="admin-link" href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a>
                <a class="admin-link" href="{{ route('admin.services.index') }}">সেবা ও মূল্য</a>
                <a class="admin-link" href="{{ route('admin.moderators.index') }}">মডারেটর</a>
                <a class="admin-link" href="{{ route('admin.hours.index') }}">খোলার সময়</a>
                <a class="admin-link" href="{{ route('admin.holidays.index') }}">ছুটির দিন</a>
                <a class="admin-link" href="{{ route('admin.settings.index') }}">স্টুডিও তথ্য</a>
                <a class="admin-link" href="{{ route('admin.gallery.index') }}">গ্যালারি</a>
                <a class="admin-link" href="{{ route('admin.templates.index') }}">বার্তার টেমপ্লেট</a>
                <a class="admin-link" href="{{ route('admin.notifications.index') }}">নোটিফিকেশন</a>
                <a class="admin-link" href="{{ route('admin.audit.index') }}">অডিট লগ</a>
            @endif
            @if(auth()->user()->hasPermission('bookings'))<a class="admin-link" href="{{ route('admin.bookings.index') }}">বুকিং</a>@endif
            @if(auth()->user()->hasPermission('clients'))<a class="admin-link" href="{{ route('admin.clients.index') }}">ক্লায়েন্ট</a>@endif
            @if(auth()->user()->hasPermission('sessions'))<a class="admin-link" href="{{ route('admin.sessions.create') }}">সেশন যোগ</a>@endif
        </nav>
        <main class="min-w-0">
            @if(session('status'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900">
                    <ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
