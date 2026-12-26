@extends('layouts.admin')
@section('title', 'ক্লায়েন্ট')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3"><h1 class="font-serif text-3xl font-semibold">ক্লায়েন্ট</h1><a href="{{ route('admin.clients.export') }}" class="rounded-xl border bg-white px-4 py-2 text-sm">CSV এক্সপোর্ট</a></div>
<form class="mt-4 flex gap-2"><input name="q" value="{{ request('q') }}" placeholder="নাম বা ফোন খুঁজুন" class="max-w-sm flex-1 rounded-xl border px-3 py-2"><button class="rounded-lg bg-rose-800 px-4 py-2 text-white">খুঁজুন</button></form>
<div class="mt-4 overflow-x-auto rounded-2xl border border-rose-100 bg-white p-4"><table class="w-full min-w-[600px] text-left text-sm"><thead class="border-b text-stone-500"><tr><th class="py-3">নাম</th><th>ফোন</th><th>ইমেইল</th><th>যোগ হয়েছে</th></tr></thead><tbody>@forelse($clients as $client)<tr class="border-b border-stone-100"><td class="py-3"><a class="font-medium text-rose-800" href="{{ route('admin.clients.show', $client) }}">{{ $client->name }}</a></td><td>{{ $client->phone }}</td><td>{{ $client->email ?: '—' }}</td><td>{{ $client->created_at->format('d-m-Y') }}</td></tr>@empty<tr><td colspan="4" class="py-6 text-center text-stone-500">ক্লায়েন্ট পাওয়া যায়নি।</td></tr>@endforelse</tbody></table><div class="mt-4">{{ $clients->links() }}</div></div>
@endsection
