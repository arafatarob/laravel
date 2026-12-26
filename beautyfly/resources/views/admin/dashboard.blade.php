@extends('layouts.admin')
@section('title', 'ড্যাশবোর্ড')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-3">
    <div><p class="text-sm text-rose-700">BeautyFly Studio</p><h1 class="mt-1 font-serif text-3xl font-semibold">ড্যাশবোর্ড</h1></div>
    <a class="rounded-xl bg-rose-800 px-4 py-2 text-sm font-semibold text-white" href="{{ route('admin.bookings.index') }}">বুকিং দেখুন</a>
</div>
<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
    @foreach([
        ['আজকের বুকিং', $todayBookings],
        ['আসন্ন বুকিং', $upcomingBookings],
        ['আসন্ন সেশন', $upcomingSessions],
        ['বকেয়া সেশন', $overdueSessions],
        ['ব্যর্থ নোটিফিকেশন', $failedNotifications],
    ] as [$label, $value])
        <article class="rounded-2xl border border-rose-100 bg-white p-5">
            <p class="text-sm text-stone-500">{{ $label }}</p><p class="mt-2 text-3xl font-semibold text-rose-900">{{ $value }}</p>
        </article>
    @endforeach
</div>
<section class="mt-8 rounded-2xl border border-rose-100 bg-white p-5">
    <h2 class="font-serif text-xl font-semibold">সাম্প্রতিক বুকিং</h2>
    <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[600px] text-left text-sm">
            <thead class="border-b text-stone-500"><tr><th class="py-3">আইডি</th><th>ক্লায়েন্ট</th><th>সেবা</th><th>সময়</th><th>অবস্থা</th></tr></thead>
            <tbody>@forelse($recentBookings as $booking)
                <tr class="border-b border-stone-100"><td class="py-3"><a class="font-medium text-rose-800" href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->booking_code }}</a></td><td>{{ $booking->client->name }}</td><td>{{ $booking->service->name_bn }}</td><td>{{ $booking->starts_at->format('d-m-Y H:i') }}</td><td>{{ $booking->status }}</td></tr>
            @empty<tr><td colspan="5" class="py-6 text-center text-stone-500">এখনো কোনো বুকিং নেই।</td></tr>@endforelse</tbody>
        </table>
    </div>
</section>
@endsection
