@extends('layouts.admin')
@section('title', 'স্টুডিও তথ্য')
@section('content')
<h1 class="font-serif text-3xl font-semibold">স্টুডিও ও SEO তথ্য</h1>
<form method="POST" action="{{ route('admin.settings.update') }}" class="mt-5 max-w-3xl space-y-4 rounded-2xl border border-rose-100 bg-white p-5">@csrf @method('PUT')
    <label class="block text-sm">ফোন<input name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" required class="form-control"></label>
    <label class="block text-sm">WhatsApp<input name="whatsapp" value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}" required class="form-control"></label>
    <label class="block text-sm">ঠিকানা<textarea name="address_bn" rows="2" required class="form-control">{{ old('address_bn', $settings['address_bn'] ?? '') }}</textarea></label>
    <label class="block text-sm">Google Maps embed URL<input type="url" name="map_embed_url" value="{{ old('map_embed_url', $settings['map_embed_url'] ?? '') }}" class="form-control"></label>
    <label class="block text-sm">পরিচিতি<textarea name="about_bn" rows="5" required class="form-control">{{ old('about_bn', $settings['about_bn'] ?? '') }}</textarea></label>
    <label class="block text-sm">SEO meta description<textarea name="seo_description" rows="2" maxlength="300" required class="form-control">{{ old('seo_description', $settings['seo_description'] ?? '') }}</textarea></label>
    <button class="rounded-xl bg-rose-800 px-5 py-3 font-semibold text-white">সংরক্ষণ</button>
</form>
@endsection
