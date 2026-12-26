<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BeautyFly Makeup Studio & Laser Center')</title>
    <meta name="description" content="@yield('description', $settings['seo_description'] ?? 'BeautyFly Makeup Studio & Laser Center-এ পার্লার, লেজার ও অ্যাস্থেটিক সেবা।')">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="BeautyFly Makeup Studio & Laser Center">
    <meta property="og:title" content="@yield('title', 'BeautyFly Makeup Studio & Laser Center')">
    <meta property="og:description" content="@yield('description', $settings['seo_description'] ?? 'BeautyFly Makeup Studio & Laser Center')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', 'https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?w=1200&auto=format&fit=crop&q=80')">
    <meta name="theme-color" content="#16463f">
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @php
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BeautySalon',
            'name' => 'BeautyFly Makeup Studio & Laser Center',
            'description' => $settings['seo_description'] ?? 'Beauty studio',
            'telephone' => $settings['phone'] ?? '',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $settings['address_bn'] ?? '',
                'addressCountry' => 'BD',
            ],
            'openingHoursSpecification' => collect($settings['_business_hours'] ?? [])->map(fn (array $hours) => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => $hours['dayOfWeek'],
                'opens' => $hours['opens'],
                'closes' => $hours['closes'],
            ])->values()->all(),
            'url' => url('/'),
        ];
    @endphp
    <script type="application/ld+json">{{ \Illuminate\Support\Js::from($schema) }}</script>
</head>
<body class="bg-[#fbfaf6] text-kohl-800 antialiased">
    <header class="sticky top-0 z-40 border-b border-aurora-100 bg-[#fbfaf6]/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="font-serif text-xl font-semibold tracking-tight text-kohl-950 sm:text-2xl">BeautyFly<span class="ml-1 text-[10px] font-sans font-normal uppercase tracking-[.22em] text-aurora-700">Studio</span></a>
            <nav class="hidden items-center gap-5 text-sm md:flex">
                <a href="{{ route('home') }}" class="hover:text-aurora-800">হোম</a>
                <a href="{{ route('services.index') }}" class="hover:text-aurora-800">সেবাসমূহ</a>
                <a href="{{ route('pricing') }}" class="hover:text-aurora-800">মূল্য তালিকা</a>
                <a href="{{ route('gallery') }}" class="hover:text-aurora-800">গ্যালারি</a>
                <a href="{{ route('about') }}" class="hover:text-aurora-800">আমাদের কথা</a>
                <a href="{{ route('contact') }}" class="hover:text-aurora-800">যোগাযোগ</a>
            </nav>
            <a href="{{ route('booking.create') }}" class="rounded-full bg-ember-700 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-ember-800 sm:text-sm">বুক করুন</a>
        </div>
        <nav class="mx-auto flex max-w-7xl gap-4 overflow-x-auto px-4 pb-3 text-xs md:hidden">
            <a class="whitespace-nowrap" href="{{ route('services.index') }}">সেবাসমূহ</a><a class="whitespace-nowrap" href="{{ route('pricing') }}">মূল্য</a><a class="whitespace-nowrap" href="{{ route('gallery') }}">গ্যালারি</a><a class="whitespace-nowrap" href="{{ route('about') }}">আমাদের কথা</a><a class="whitespace-nowrap" href="{{ route('contact') }}">যোগাযোগ</a>
        </nav>
    </header>
    <main>@yield('content')</main>
    <footer class="mt-20 bg-kohl-950 text-kohl-50">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 md:grid-cols-3">
            <div><a href="{{ route('home') }}" class="font-serif text-2xl text-aurora-200">BeautyFly</a><p class="mt-3 max-w-sm text-sm leading-7 text-kohl-200">আপনার সৌন্দর্য ও যত্নের জন্য আন্তরিক একটি স্টুডিও।</p></div>
            <div><h2 class="font-semibold text-aurora-100">যোগাযোগ</h2><p class="mt-3 text-sm text-kohl-200">{{ $settings['address_bn'] ?? 'ঠিকানা অ্যাডমিন প্যানেল থেকে যোগ করুন' }}</p><a class="mt-2 inline-block text-sm text-aurora-100" href="tel:{{ $settings['phone'] ?? '' }}">{{ $settings['phone'] ?? '' }}</a></div>
            <div><h2 class="font-semibold text-aurora-100">দ্রুত লিংক</h2><div class="mt-3 flex flex-col gap-2 text-sm text-kohl-200"><a href="{{ route('services.index') }}">সেবাসমূহ</a><a href="{{ route('booking.create') }}">বুকিং</a><a href="{{ route('privacy') }}">গোপনীয়তা নীতি</a><a href="{{ route('admin.login') }}">অ্যাডমিন লগইন</a></div></div>
        </div>
        <div class="border-t border-white/10 px-4 py-4 text-center text-xs text-kohl-300">© {{ now()->year }} BeautyFly Makeup Studio & Laser Center</div>
    </footer>
    @livewireScripts
</body>
</html>
