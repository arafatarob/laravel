@extends('layouts.public')
@section('title', 'গ্যালারি | BeautyFly')
@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6"><p class="text-xs font-semibold uppercase tracking-[.22em] text-aurora-800">OUR SPACE</p><h1 class="mt-2 font-serif text-4xl font-semibold text-kohl-950">গ্যালারি</h1><p class="mt-3 text-kohl-600">স্টুডিওর ছবি অ্যাডমিন প্যানেল থেকে পরিবর্তন বা যোগ করা যাবে।</p>
<div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">@forelse($gallery as $image)<figure class="overflow-hidden rounded-2xl bg-white shadow-sm"><img src="{{ $image->image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($image->image_path) : $image->image_url }}" alt="{{ $image->alt_text ?: $image->title }}" width="900" height="675" loading="lazy" class="aspect-[4/3] w-full object-cover"><figcaption class="p-4 text-sm font-medium">{{ $image->title }}</figcaption></figure>@empty<p class="rounded-xl bg-rose-50 p-5 text-stone-600">ছবি শিগগিরই যোগ করা হবে।</p>@endforelse</div></section>
@endsection
