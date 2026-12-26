@extends('layouts.admin')
@section('title', 'মডারেটর')
@section('content')
<h1 class="font-serif text-3xl font-semibold">মডারেটর ও অনুমতি</h1>
<form method="POST" action="{{ route('admin.moderators.store') }}" class="mt-5 grid gap-3 rounded-2xl border border-rose-100 bg-white p-5 md:grid-cols-2">
    @csrf
    <h2 class="text-lg font-semibold md:col-span-2">মডারেটর তৈরি করুন</h2>
    <input name="name" required placeholder="নাম" class="form-control">
    <input name="email" required type="email" placeholder="ইমেইল" class="form-control">
    <input name="password" required type="password" minlength="12" placeholder="অন্তত ১২ অক্ষরের পাসওয়ার্ড" class="form-control md:col-span-2">
    <div class="flex flex-wrap gap-4 text-sm md:col-span-2">@foreach(['bookings' => 'বুকিং', 'clients' => 'ক্লায়েন্ট', 'sessions' => 'সেশন'] as $key => $label)<label><input type="checkbox" name="permissions[]" value="{{ $key }}"> {{ $label }}</label>@endforeach</div>
    <button class="w-fit rounded-xl bg-rose-800 px-4 py-2 font-semibold text-white">তৈরি করুন</button>
</form>
<div class="mt-5 space-y-4">@foreach($moderators as $moderator)
<form method="POST" action="{{ route('admin.moderators.update', $moderator) }}" class="rounded-2xl border border-rose-100 bg-white p-5">@csrf @method('PATCH')
    <input type="hidden" name="is_active" value="0">
    <div class="flex flex-wrap items-center justify-between gap-3"><div><h2 class="font-semibold">{{ $moderator->name }}</h2><p class="text-sm text-stone-500">{{ $moderator->email }}</p></div><label class="text-sm"><input type="checkbox" name="is_active" value="1" @checked($moderator->is_active)> সক্রিয়</label></div>
    <div class="mt-3 flex flex-wrap gap-4 text-sm">@foreach(['bookings' => 'বুকিং', 'clients' => 'ক্লায়েন্ট', 'sessions' => 'সেশন'] as $key => $label)<label><input type="checkbox" name="permissions[]" value="{{ $key }}" @checked(in_array($key, $moderator->permissions ?? [], true))> {{ $label }}</label>@endforeach</div>
    <button class="mt-4 rounded-lg border px-3 py-2 text-sm">অনুমতি সংরক্ষণ</button>
</form>
@endforeach{{ $moderators->links() }}</div>
@endsection
