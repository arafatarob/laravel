@extends('layouts.admin')
@section('title', $client->name)
@section('content')
<a href="{{ route('admin.clients.index') }}" class="text-sm text-rose-800">← ক্লায়েন্ট তালিকা</a><h1 class="mt-2 font-serif text-3xl font-semibold">{{ $client->name }}</h1>
<form method="POST" action="{{ route('admin.clients.update', $client) }}" class="mt-5 grid gap-3 rounded-2xl border border-rose-100 bg-white p-5 md:grid-cols-2">@csrf @method('PUT')
    <label class="text-sm">নাম<input name="name" required value="{{ old('name', $client->name) }}" class="form-control"></label>
    <label class="text-sm">ফোন<input name="phone" required value="{{ old('phone', $client->phone) }}" class="form-control"></label>
    <label class="text-sm">WhatsApp<input name="whatsapp_phone" value="{{ old('whatsapp_phone', $client->whatsapp_phone) }}" class="form-control"></label>
    <label class="text-sm">ইমেইল<input type="email" name="email" value="{{ old('email', $client->email) }}" class="form-control"></label>
    <label class="text-sm md:col-span-2">অ্যাডমিন নোট<textarea name="admin_notes" rows="3" class="form-control">{{ old('admin_notes', $client->admin_notes) }}</textarea></label>
    <button class="w-fit rounded-xl bg-rose-800 px-4 py-2 text-white">তথ্য সংরক্ষণ</button>
</form>
<div class="mt-5 flex items-center justify-between"><h2 class="font-serif text-xl font-semibold">সেশন টাইমলাইন</h2><a href="{{ route('admin.sessions.create') }}" class="text-sm text-rose-800">পূর্ববর্তী সেশন যোগ করুন</a></div>
<div class="mt-3 space-y-3">@forelse($sessions as $session)<article class="rounded-xl border border-rose-100 bg-white p-4"><p class="font-medium">{{ $session->service->name_bn }} · সেশন {{ $session->session_number }}</p><p class="mt-1 text-sm text-stone-600">সম্পন্ন: {{ $session->completed_at->format('d-m-Y') }} · পরবর্তী নির্ধারিত: {{ $session->next_due_on?->format('d-m-Y') ?? '—' }}</p>@if($session->gap_override_reason)<p class="mt-1 text-xs text-amber-800">ব্যবধান override: {{ $session->gap_days_used }} দিন · কারণ: {{ $session->gap_override_reason }}</p>@endif</article>@empty<p class="rounded-xl bg-white p-4 text-sm text-stone-500">এখনো সেশন যোগ হয়নি।</p>@endforelse</div>
<h2 class="mt-8 font-serif text-xl font-semibold">বুকিং ইতিহাস</h2>
<div class="mt-3 overflow-x-auto rounded-xl border border-rose-100 bg-white p-4"><table class="w-full min-w-[550px] text-left text-sm"><thead class="border-b text-stone-500"><tr><th class="py-2">বুকিং ID</th><th>সেবা</th><th>সময়</th><th>অবস্থা</th></tr></thead><tbody>@foreach($bookings as $booking)<tr class="border-b border-stone-100"><td class="py-2"><a class="text-rose-800" href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->booking_code }}</a></td><td>{{ $booking->service->name_bn }}</td><td>{{ $booking->starts_at->format('d-m-Y H:i') }}</td><td>{{ $booking->status }}</td></tr>@endforeach</tbody></table><div class="mt-4">{{ $bookings->links() }}</div></div>
@endsection
