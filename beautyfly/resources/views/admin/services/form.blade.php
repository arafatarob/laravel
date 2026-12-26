@extends('layouts.admin')
@section('title', $service->exists ? 'সেবা সম্পাদনা' : 'নতুন সেবা')
@section('content')
<h1 class="font-serif text-3xl font-semibold">{{ $service->exists ? 'সেবা সম্পাদনা' : 'নতুন সেবা যোগ' }}</h1>
<form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="mt-5 grid gap-4 rounded-2xl border border-rose-100 bg-white p-5 md:grid-cols-2">
    @csrf @if($service->exists) @method('PUT') @endif
    <label class="text-sm">ক্যাটাগরি<select name="category" required class="form-control"><option value="Parlour" @selected(old('category', $service->category) === 'Parlour')>Parlour</option><option value="Laser" @selected(old('category', $service->category) === 'Laser')>Laser</option><option value="Aesthetic" @selected(old('category', $service->category) === 'Aesthetic')>Aesthetic</option></select></label>
    <label class="text-sm">সেবার নাম (English)<input name="name" value="{{ old('name', $service->name) }}" required class="form-control"></label>
    <label class="text-sm">সেবার নাম (বাংলা)<input name="name_bn" value="{{ old('name_bn', $service->name_bn) }}" required class="form-control"></label>
    <label class="text-sm">মূল্য (BDT)<input type="number" min="0" name="price_bdt" value="{{ old('price_bdt', $service->price_bdt) }}" required class="form-control"></label>
    <label class="text-sm">সময় (মিনিট)<input type="number" min="5" max="600" name="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" required class="form-control"></label>
    <label class="text-sm">প্রস্তাবিত সেশন<input type="number" min="1" name="recommended_sessions" value="{{ old('recommended_sessions', $service->recommended_sessions) }}" class="form-control"></label>
    <label class="text-sm">সেশনের ব্যবধান (দিন)<input type="number" min="1" name="gap_days" value="{{ old('gap_days', $service->gap_days) }}" class="form-control"></label>
    <label class="text-sm md:col-span-2">বিবরণ<textarea name="description_bn" rows="4" class="form-control">{{ old('description_bn', $service->description_bn) }}</textarea></label>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))> ওয়েবসাইটে প্রকাশ</label>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_demo_price" value="1" @checked(old('is_demo_price', $service->is_demo_price))> ডেমো মূল্য হিসেবে দেখান</label>
    <div class="md:col-span-2"><button class="rounded-xl bg-rose-800 px-5 py-3 font-semibold text-white">সংরক্ষণ</button> <a href="{{ route('admin.services.index') }}" class="ml-2 text-stone-600">ফিরে যান</a></div>
</form>
@endsection
