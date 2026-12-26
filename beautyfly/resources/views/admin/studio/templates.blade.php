@extends('layouts.admin')
@section('title', 'বার্তার টেমপ্লেট')
@section('content')
<h1 class="font-serif text-3xl font-semibold">বার্তার টেমপ্লেট</h1>
<p class="mt-2 text-sm text-stone-600">Variables: {name}, {service}, {date}, {time}, {session_no}, {booking_id}</p>
<div class="mt-5 space-y-4">@foreach($templates as $template)
    <form method="POST" action="{{ route('admin.templates.update', $template) }}" class="rounded-2xl border border-rose-100 bg-white p-5">@csrf @method('PUT')
        <div class="flex items-center justify-between"><h2 class="font-semibold">{{ $template->event }} · {{ $template->channel }}</h2><label class="text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked($template->is_active)> সক্রিয়</label></div>
        <textarea name="body_bn" rows="3" required class="form-control">{{ old('body_bn', $template->body_bn) }}</textarea>
        <button class="mt-3 rounded-lg border px-3 py-2 text-sm">সংরক্ষণ</button>
    </form>
@endforeach</div>
@endsection
