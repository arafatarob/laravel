@extends('layouts.admin')
@section('title', 'সেবা')
@section('content')
<div class="flex items-center justify-between"><h1 class="font-serif text-3xl font-semibold">সেবা ও মূল্য</h1><a href="{{ route('admin.services.create') }}" class="rounded-xl bg-rose-800 px-4 py-2 text-sm font-semibold text-white">নতুন সেবা</a></div>
<div class="mt-5 overflow-x-auto rounded-2xl border border-rose-100 bg-white p-4">
    <table class="w-full min-w-[720px] text-left text-sm"><thead class="border-b text-stone-500"><tr><th class="py-3">সেবা</th><th>ক্যাটাগরি</th><th>মূল্য</th><th>সময়</th><th>সেশন</th><th></th></tr></thead>
    <tbody>@foreach($services as $service)<tr class="border-b border-stone-100"><td class="py-3 font-medium">{{ $service->name_bn }}<div class="text-xs text-stone-500">{{ $service->name }}</div></td><td>{{ $service->category }}</td><td>৳{{ number_format($service->price_bdt) }} {{ $service->is_demo_price ? '· ডেমো' : '' }}</td><td>{{ $service->duration_minutes }} মিনিট</td><td>{{ $service->recommended_sessions ?: '—' }}</td><td class="whitespace-nowrap text-right"><a class="text-rose-800" href="{{ route('admin.services.edit', $service) }}">সম্পাদনা</a><form class="inline" method="POST" action="{{ route('admin.services.toggle', $service) }}">@csrf @method('PATCH')<button class="ml-3 text-stone-600">{{ $service->is_active ? 'আড়াল' : 'প্রকাশ' }}</button></form></td></tr>@endforeach</tbody></table>
    <div class="mt-4">{{ $services->links() }}</div>
</div>
@endsection
