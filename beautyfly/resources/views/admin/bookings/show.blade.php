@extends('layouts.admin')
@section('title', 'বুকিং '.$booking->booking_code)
@section('content')
<a href="{{ route('admin.bookings.index') }}" class="text-sm text-rose-800">← বুকিং তালিকা</a>
<h1 class="mt-2 font-serif text-3xl font-semibold">বুকিং {{ $booking->booking_code }}</h1>
<div class="mt-5 grid gap-4 md:grid-cols-2">
    <section class="rounded-2xl border border-rose-100 bg-white p-5"><h2 class="font-semibold">বুকিং তথ্য</h2><dl class="mt-3 space-y-2 text-sm"><div><dt class="inline text-stone-500">সেবা: </dt><dd class="inline">{{ $booking->service->name_bn }}</dd></div><div><dt class="inline text-stone-500">সময়: </dt><dd class="inline">{{ $booking->starts_at->format('d-m-Y H:i') }}</dd></div><div><dt class="inline text-stone-500">অবস্থা: </dt><dd class="inline">{{ $booking->status }}</dd></div><div><dt class="inline text-stone-500">সেশন নম্বর: </dt><dd class="inline">{{ $booking->session_number ?? 'সম্পন্ন হলে নির্ধারিত হবে' }}</dd></div><div><dt class="inline text-stone-500">নোট: </dt><dd class="inline">{{ $booking->client_note ?: '—' }}</dd></div></dl>
        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="mt-5 flex gap-2">@csrf @method('PATCH')<select name="status" class="rounded-lg border px-3 py-2">@foreach(['pending','confirmed','completed','cancelled','no-show'] as $status)<option value="{{ $status }}" @selected($booking->status === $status)>{{ $status }}</option>@endforeach</select><button class="rounded-lg bg-rose-800 px-4 py-2 text-white">আপডেট</button></form>
    </section>
    <section class="rounded-2xl border border-rose-100 bg-white p-5"><h2 class="font-semibold">ক্লায়েন্ট</h2><p class="mt-2">{{ $booking->client->name }}</p><p class="text-sm text-stone-600">{{ $booking->client->phone }}</p><a class="mt-3 inline-block text-sm text-rose-800" href="{{ route('admin.clients.show', $booking->client) }}">ক্লায়েন্ট প্রোফাইল দেখুন</a></section>
</div>
@if(in_array($booking->status, ['pending', 'confirmed'], true))
<form method="POST" action="{{ route('admin.bookings.reschedule', $booking) }}" class="mt-5 flex flex-wrap items-end gap-3 rounded-2xl border border-rose-100 bg-white p-5">@csrf @method('PATCH')
    <h2 class="w-full font-semibold">বুকিং পুনর্নির্ধারণ</h2>
    <label class="text-sm">নতুন তারিখ<input type="date" name="date" min="{{ now(config('app.timezone'))->toDateString() }}" required class="form-control"></label>
    <label class="text-sm">নতুন সময়<input type="time" name="time" required class="form-control"></label>
    <button class="rounded-xl border border-rose-900/20 px-4 py-2.5 text-sm font-semibold text-rose-900">সময় পরিবর্তন</button>
</form>
@endif
<section class="mt-5 rounded-2xl border border-rose-100 bg-white p-5"><h2 class="font-semibold">সেশন হিস্ট্রি</h2><div class="mt-3 space-y-2">@forelse($booking->client->serviceSessions->where('service_id', $booking->service_id) as $session)<p class="text-sm">সেশন {{ $session->session_number }} · {{ $session->completed_at->format('d-m-Y') }} · পরবর্তী তারিখ: {{ $session->next_due_on?->format('d-m-Y') ?? '—' }}</p>@empty<p class="text-sm text-stone-500">এখনো কোনো সম্পন্ন সেশন নেই।</p>@endforelse</div></section>
@endsection
