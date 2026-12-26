@extends('layouts.public')
@section('title', 'BeautyFly | পার্লার, লেজার ও অ্যাস্থেটিক স্টুডিও')
@section('description', $settings['seo_description'] ?? 'BeautyFly-এ পার্লার, লেজার ও অ্যাস্থেটিক সেবার জন্য অনলাইনে সময় বুক করুন।')
@section('content')
<div class="bg-kohl-950 text-aurora-100">
    <div class="mx-auto flex max-w-7xl items-center justify-center gap-2 px-4 py-2 text-center text-[11px] font-medium tracking-wide sm:text-xs">
        <span class="size-1.5 rounded-full bg-ember-400"></span>
        প্রতিদিন সকাল ১০টা – রাত ৮টা · শুক্রবারও খোলা · অ্যাপয়েন্টমেন্ট বুকিং চালু
    </div>
</div>
<section class="relative isolate overflow-hidden bg-kohl-950 text-white">
    <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_78%_18%,rgba(50,157,130,.28),transparent_35%),radial-gradient(ellipse_at_14%_105%,rgba(202,101,60,.22),transparent_43%)]"></div>
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 sm:py-20 md:grid-cols-[1.05fr_.95fr] md:py-24">
        <div class="max-w-2xl">
            <p class="inline-flex items-center gap-2 rounded-full border border-aurora-300/30 bg-aurora-900/30 px-4 py-2 text-[11px] font-semibold tracking-[.18em] text-aurora-200 sm:text-xs">
                <span class="size-1.5 rounded-full bg-ember-400"></span> MAKEUP <span class="text-aurora-400">·</span> LASER <span class="text-aurora-400">·</span> AESTHETIC
            </p>
            <h1 class="mt-7 font-serif text-[2.65rem] font-medium leading-[1.13] tracking-tight text-white sm:text-6xl md:text-[4.25rem]">
                আপনার যত্নে<br>
                <span class="text-aurora-300">সৌন্দর্যের নতুন</span><br>
                <span class="text-ember-300">ছোঁয়া।</span>
            </h1>
            <p class="mt-6 max-w-xl text-sm leading-7 text-kohl-100 sm:text-base sm:leading-8">
                মেকআপ, স্কিন কেয়ার ও লেজার সেবার জন্য—নিজের সুবিধামতো একটি সময় বেছে নিন। সহজ অনলাইন বুকিং, যত্নে সাজানো আপনার অভিজ্ঞতা।
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('booking.create') }}" class="rounded-full bg-ember-500 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-ember-950/30 transition hover:bg-ember-400">অ্যাপয়েন্টমেন্ট বুক করুন <span class="ml-1" aria-hidden="true">↗</span></a>
                <a href="{{ route('services.index') }}" class="rounded-full border border-aurora-200/35 bg-aurora-950/35 px-6 py-3.5 text-sm font-semibold text-aurora-100 transition hover:bg-aurora-900/50">সেবাগুলো দেখুন</a>
            </div>
            <div class="mt-9 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-kohl-200">
                <span class="flex items-center gap-2"><span class="text-aurora-300">✓</span> নিজের সময় বেছে নিন</span>
                <span class="flex items-center gap-2"><span class="text-aurora-300">✓</span> ৪ ধাপে বুকিং</span>
                <span class="flex items-center gap-2"><span class="text-aurora-300">✓</span> Dhaka সময়</span>
            </div>
            <p class="mt-5 text-[11px] text-kohl-300">ওয়েবসাইটে দেখানো মূল্যগুলো ডেমো—চিকিৎসা পরামর্শ নয়।</p>
        </div>
        <div class="relative mx-auto w-full max-w-[490px] md:ml-auto">
            <div class="absolute -inset-4 rotate-3 rounded-[2rem] border border-aurora-300/20"></div>
            <div class="absolute -right-5 -top-5 size-28 rounded-full bg-ember-500/20 blur-2xl"></div>
            <img src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?w=1000&auto=format&fit=crop&q=80" alt="BeautyFly স্টুডিওতে সৌন্দর্যচর্চা" width="900" height="1050" fetchpriority="high" class="relative aspect-[4/4.7] w-full rounded-[1.75rem] object-cover object-center shadow-2xl shadow-kohl-950/50">
            <div class="absolute inset-x-4 bottom-4 flex items-center justify-between rounded-2xl border border-white/30 bg-kohl-950/75 p-4 backdrop-blur-md sm:inset-x-5 sm:bottom-5 sm:p-5">
                <div><p class="font-serif text-lg text-white sm:text-xl">নিজের জন্য একটু সময়</p><p class="mt-1 text-xs text-aurora-100/75">আপনার পছন্দের সেবা · আপনার পছন্দের সময়</p></div>
                <span class="grid size-11 place-items-center rounded-full bg-ember-500 text-xl text-white" aria-hidden="true">✳</span>
            </div>
            <div class="absolute -left-5 top-8 hidden rounded-xl border border-aurora-200/20 bg-kohl-900/90 px-4 py-3 shadow-xl backdrop-blur sm:block">
                <p class="text-[10px] uppercase tracking-[.2em] text-aurora-300">BEAUTYFLY STUDIO</p><p class="mt-1 text-sm font-medium text-white">যত্নে, আপনার মতো করে</p>
            </div>
        </div>
    </div>
</section>
<section class="border-b border-kohl-100 bg-white">
    <div class="mx-auto grid max-w-7xl grid-cols-1 divide-y divide-kohl-100 px-4 sm:grid-cols-3 sm:divide-x sm:divide-y-0 sm:px-6">
        <div class="flex items-center gap-4 py-5 sm:justify-center sm:py-6"><span class="grid size-11 place-items-center rounded-2xl bg-aurora-50 text-lg text-aurora-800">✳</span><div><p class="font-serif text-xl font-semibold text-kohl-900">১২টি</p><p class="text-xs text-kohl-500">ডেমো সেবা</p></div></div>
        <div class="flex items-center gap-4 py-5 sm:justify-center sm:py-6"><span class="grid size-11 place-items-center rounded-2xl bg-ember-50 text-lg text-ember-700">◷</span><div><p class="font-serif text-xl font-semibold text-kohl-900">১০টা – ৮টা</p><p class="text-xs text-kohl-500">প্রতিদিন, শুক্রবারসহ</p></div></div>
        <div class="flex items-center gap-4 py-5 sm:justify-center sm:py-6"><span class="grid size-11 place-items-center rounded-2xl bg-aurora-50 text-lg text-aurora-800">01</span><div><p class="font-serif text-xl font-semibold text-kohl-900">একটি বুকিং</p><p class="text-xs text-kohl-500">প্রতি স্লটে · প্রাথমিক capacity</p></div></div>
    </div>
</section>
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-[11px] font-semibold uppercase tracking-[.24em] text-aurora-800">YOUR BEAUTY MENU</p><h2 class="mt-2 font-serif text-3xl font-medium text-kohl-950 sm:text-4xl">যত্নের সেবাসমূহ</h2><p class="mt-3 max-w-xl text-sm leading-6 text-kohl-600">নিজের প্রয়োজন ও সময় অনুযায়ী পছন্দের সেবাটি খুঁজে নিন।</p></div>
        <a href="{{ route('services.index') }}" class="mb-1 text-sm font-semibold text-aurora-800 transition hover:text-ember-700">সব সেবা দেখুন <span aria-hidden="true">→</span></a>
    </div>
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($services as $index => $service)
            <a href="{{ route('services.show', $service) }}" class="group relative overflow-hidden rounded-2xl border border-kohl-100 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-aurora-200 hover:shadow-xl hover:shadow-aurora-950/5">
                <div class="absolute right-0 top-0 h-24 w-24 rounded-bl-[3rem] {{ $index % 2 === 0 ? 'bg-aurora-50' : 'bg-ember-50' }} transition group-hover:scale-110"></div>
                <div class="relative flex items-center justify-between"><span class="rounded-full bg-kohl-50 px-3 py-1 text-[10px] font-semibold uppercase tracking-[.16em] text-kohl-600">{{ $service->category }}</span><span class="font-serif text-sm text-kohl-300">0{{ $index + 1 }}</span></div>
                <h3 class="relative mt-6 font-serif text-xl font-semibold text-kohl-900 transition group-hover:text-aurora-800">{{ $service->name_bn }}</h3>
                <p class="relative mt-2 line-clamp-2 min-h-12 text-sm leading-6 text-kohl-600">{{ $service->description_bn }}</p>
                <div class="relative mt-5 flex items-end justify-between border-t border-kohl-100 pt-4">
                    <span class="font-semibold text-kohl-900">৳{{ number_format($service->price_bdt) }} @if($service->is_demo_price)<small class="block text-[10px] font-normal text-ember-700">ডেমো মূল্য</small>@endif</span>
                    <span class="text-right text-xs text-kohl-500">{{ $service->duration_minutes }} মিনিট <span class="ml-1 text-aurora-700 transition group-hover:translate-x-1">↗</span></span>
                </div>
            </a>
        @endforeach
    </div>
</section>
<section class="bg-aurora-50 py-16 sm:py-20">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 md:grid-cols-[.9fr_1.1fr] md:items-center">
        <div><p class="text-[11px] font-semibold uppercase tracking-[.24em] text-aurora-800">THE BEAUTYFLY EXPERIENCE</p><h2 class="mt-3 max-w-lg font-serif text-3xl font-medium leading-tight text-kohl-950 sm:text-4xl">আপনার সময়।<br>আপনার যত্ন।</h2><p class="mt-5 max-w-xl text-sm leading-7 text-kohl-700">{{ $settings['about_bn'] ?? 'BeautyFly Makeup Studio & Laser Center-এর পরিচিতি এখানে লিখুন।' }}</p><a href="{{ route('about') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-aurora-800 hover:text-ember-700">আমাদের সম্পর্কে জানুন <span aria-hidden="true">→</span></a></div>
        <div class="relative overflow-hidden rounded-[1.75rem] bg-kohl-950 p-6 text-white shadow-xl sm:p-9">
            <div class="absolute -right-10 -top-14 size-52 rounded-full bg-aurora-700/40 blur-3xl"></div>
            <div class="relative grid grid-cols-2 gap-3 sm:gap-4">
                <div class="rounded-2xl border border-aurora-300/20 bg-aurora-900/45 p-5 sm:p-6"><p class="font-serif text-3xl text-aurora-200">১২</p><p class="mt-2 text-xs text-kohl-100/80">নমুনা সেবা</p></div>
                <div class="rounded-2xl border border-ember-300/20 bg-ember-900/35 p-5 sm:p-6"><p class="font-serif text-3xl text-ember-200">৪</p><p class="mt-2 text-xs text-kohl-100/80">সহজ বুকিং ধাপ</p></div>
            </div>
            <p class="relative mt-5 text-xs leading-6 text-kohl-200">প্রদর্শিত সেবা ও মূল্য নমুনা। প্রকৃত তথ্য অ্যাডমিন প্যানেল থেকে সম্পাদনা করা যাবে।</p>
        </div>
    </div>
</section>
<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20">
    <div class="flex items-end justify-between gap-4"><div><p class="text-[11px] font-semibold uppercase tracking-[.24em] text-ember-700">A LOOK INSIDE</p><h2 class="mt-2 font-serif text-3xl font-medium text-kohl-950 sm:text-4xl">স্টুডিওর ঝলক</h2></div><a href="{{ route('gallery') }}" class="text-sm font-semibold text-aurora-800 hover:text-ember-700">সম্পূর্ণ গ্যালারি <span aria-hidden="true">→</span></a></div>
    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        @foreach($gallery as $image)
            <a href="{{ route('gallery') }}" class="group relative overflow-hidden rounded-2xl bg-kohl-100">
                <img src="{{ $image->image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($image->image_path) : $image->image_url }}" alt="{{ $image->alt_text }}" width="700" height="520" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105">
                <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-kohl-950/80 to-transparent px-4 pb-4 pt-10 text-sm font-medium text-white">{{ $image->title }}</span>
            </a>
        @endforeach
    </div>
</section>
<section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 sm:pb-20">
    <div class="relative isolate overflow-hidden rounded-[1.75rem] bg-ember-700 px-6 py-10 text-center text-white sm:px-10 sm:py-14">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_15%_120%,rgba(255,255,255,.18),transparent_50%),radial-gradient(ellipse_at_90%_0%,rgba(16,24,18,.22),transparent_42%)]"></div>
        <p class="text-[10px] font-semibold uppercase tracking-[.24em] text-ember-100">A LITTLE TIME, JUST FOR YOU</p>
        <h2 class="mt-3 font-serif text-3xl font-medium sm:text-4xl">আপনার পছন্দের সময়টি বুক করুন</h2>
        <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-white/85">সেবা বেছে নিয়ে কয়েকটি সহজ ধাপে অ্যাপয়েন্টমেন্ট অনুরোধ পাঠান।</p>
        <a href="{{ route('booking.create') }}" class="mt-7 inline-flex rounded-full bg-kohl-950 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-kohl-800">এখনই বুক করুন <span class="ml-2" aria-hidden="true">↗</span></a>
    </div>
</section>
@endsection
