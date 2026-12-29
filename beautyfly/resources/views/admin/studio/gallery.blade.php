@extends('layouts.admin')
@section('title', 'গ্যালারি')
@section('content')
<h1 class="font-serif text-3xl font-semibold">গ্যালারি</h1>
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.gallery.store') }}" class="mt-5 grid gap-3 rounded-2xl border border-rose-100 bg-white p-5 md:grid-cols-2">@csrf
    <input name="title" required placeholder="ছবির নাম" class="form-control">
    <input name="alt_text" placeholder="ছবির alt text" class="form-control">
    <input type="url" name="image_url" placeholder="ছবির URL (ঐচ্ছিক)" class="form-control">
    <input type="file" name="image" accept="image/*" class="form-control">
    <p class="text-xs text-stone-500 md:col-span-2">একটি ছবি upload অথবা URL দিন। সর্বোচ্চ ৫ MB।</p>
    <button class="w-fit rounded-xl bg-rose-800 px-4 py-2 text-white">ছবি যোগ করুন</button>
</form>
<div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">@foreach($images as $image)<article class="overflow-hidden rounded-2xl border border-rose-100 bg-white">@if($image->image_path)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->image_path) }}" alt="{{ $image->alt_text }}" class="aspect-[4/3] w-full object-cover">@elseif($image->image_url)<img src="{{ $image->image_url }}" alt="{{ $image->alt_text }}" loading="lazy" class="aspect-[4/3] w-full object-cover">@endif<div class="flex items-center justify-between p-3"><span class="text-sm font-medium">{{ $image->title }}</span><form method="POST" action="{{ route('admin.gallery.destroy', $image) }}">@csrf @method('DELETE')<button class="text-sm text-rose-800">মুছুন</button></form></div></article>@endforeach</div>
<div class="mt-4">{{ $images->links() }}</div>
@endsection
