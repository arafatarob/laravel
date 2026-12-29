@extends('layouts.public')
@section('title', $service->name_bn.' | BeautyFly')
@section('description', $service->description_bn ?: $settings['seo_description'])
@section('content')
<section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 sm:py-16">
    <a href="{{ route('services.index') }}" class="text-sm font-medium text-aurora-800">← সব সেবা</a>
    <div class="mt-6 rounded-[2rem] border border-aurora-100 bg-white p-6 shadow-sm sm:p-10">
        <p class="text-xs font-semibold uppercase tracking-[.22em] text-aurora-800">{{ $service->category }}</p><h1 class="mt-3 font-serif text-4xl font-semibold text-kohl-950">{{ $service->name_bn }}</h1><p class="mt-1 text-sm text-kohl-500">{{ $service->name }}</p>
        <p class="mt-6 max-w-3xl leading-8 text-stone-700">{{ $service->description_bn }}</p>
        <div class="mt-8 grid gap-4 sm:grid-cols-3"><div class="rounded-2xl bg-aurora-50 p-5"><p class="text-xs text-kohl-600">{{ $service->is_demo_price ? 'ডেমো মূল্য' : 'মূল্য' }}</p><p class="mt-2 text-2xl font-semibold text-aurora-900">৳{{ number_format($service->price_bdt) }}</p></div><div class="rounded-2xl bg-kohl-50 p-5"><p class="text-xs text-kohl-600">সময়</p><p class="mt-2 text-2xl font-semibold text-kohl-900">{{ $service->duration_minutes }} মিনিট</p></div><div class="rounded-2xl bg-ember-50 p-5"><p class="text-xs text-kohl-600">সেশন</p><p class="mt-2 text-lg font-semibold text-ember-900">{{ $service->recommended_sessions ? $service->recommended_sessions.'টি · gap '.$service->gap_days.' দিন' : 'প্রযোজ্য নয়' }}</p></div></div>
        @if($service->recommended_sessions)<aside class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-950">সেশন ও ব্যবধানের তথ্য নমুনা। আপনার ব্যক্তিগত প্রয়োজনের জন্য প্রশিক্ষিত বিশেষজ্ঞের পরামর্শ নিন; এটি চিকিৎসা পরামর্শ নয়।</aside>@endif
        <a href="{{ route('booking.create', ['service' => $service->slug]) }}" class="mt-8 inline-block rounded-full bg-ember-700 px-6 py-3 text-sm font-semibold text-white">এই সেবা বুক করুন</a>
    </div>
</section>
@endsection
