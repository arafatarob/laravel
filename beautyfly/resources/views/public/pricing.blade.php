@extends('layouts.public')
@section('title', 'মূল্য তালিকা | BeautyFly')
@section('content')
<section class="mx-auto max-w-6xl px-4 py-12 sm:px-6"><p class="text-xs font-semibold uppercase tracking-[.22em] text-rose-800">DEMO PRICES</p><h1 class="mt-2 font-serif text-4xl font-semibold">মূল্য তালিকা</h1><p class="mt-3 max-w-2xl leading-7 text-stone-600">সব মূল্য নমুনা এবং অ্যাডমিন প্যানেল থেকে সম্পাদনাযোগ্য। বুকিংয়ের আগে প্রকৃত মূল্য নিশ্চিত করুন।</p>
    @foreach($services->groupBy('category') as $category => $items)<section class="mt-8 rounded-2xl border border-rose-100 bg-white p-5 sm:p-7"><h2 class="font-serif text-2xl font-semibold">{{ $category }}</h2><div class="mt-4 divide-y divide-stone-100">@foreach($items as $service)<a href="{{ route('services.show', $service) }}" class="flex flex-wrap items-center justify-between gap-3 py-4"><div><p class="font-medium">{{ $service->name_bn }}</p><p class="mt-1 text-xs text-stone-500">{{ $service->duration_minutes }} মিনিট @if($service->recommended_sessions) · {{ $service->recommended_sessions }}টি সেশন · {{ $service->gap_days }} দিনের ব্যবধান@endif</p></div><span class="text-right font-semibold text-rose-900">৳{{ number_format($service->price_bdt) }} @if($service->is_demo_price)<small class="block text-xs font-normal">ডেমো মূল্য</small>@endif</span></a>@endforeach</div></section>@endforeach
</section>
@endsection
