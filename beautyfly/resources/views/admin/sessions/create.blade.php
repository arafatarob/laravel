@extends('layouts.admin')
@section('title', 'পূর্ববর্তী সেশন')
@section('content')
<h1 class="font-serif text-3xl font-semibold">পূর্ববর্তী সেশন যোগ</h1>
<p class="mt-2 text-sm text-stone-600">প্রতিটি সম্পন্ন সেশনের নম্বর সিস্টেম নিজে গণনা করে। ব্যবধান override করলে কারণ লিখতে হবে।</p>
<form method="POST" action="{{ route('admin.sessions.store') }}" class="mt-5 max-w-2xl space-y-4 rounded-2xl border border-rose-100 bg-white p-5">@csrf
    <label class="block text-sm">ক্লায়েন্ট<select name="client_id" required class="form-control"><option value="">নির্বাচন করুন</option>@foreach($clients as $client)<option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>{{ $client->name }} — {{ $client->phone }}</option>@endforeach</select></label>
    <label class="block text-sm">সেশন-ভিত্তিক সেবা<select name="service_id" required class="form-control"><option value="">নির্বাচন করুন</option>@foreach($services as $service)<option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->name_bn }}</option>@endforeach</select></label>
    <label class="block text-sm">সম্পন্নের তারিখ<input type="date" name="completed_at" max="{{ now()->toDateString() }}" value="{{ old('completed_at') }}" required class="form-control"></label>
    <label class="block text-sm">ব্যবধান override (দিন, ঐচ্ছিক)<input type="number" min="1" max="365" name="gap_override" value="{{ old('gap_override') }}" class="form-control"></label>
    <label class="block text-sm">Override-এর কারণ<textarea name="gap_override_reason" rows="2" class="form-control">{{ old('gap_override_reason') }}</textarea></label>
    <button class="rounded-xl bg-rose-800 px-5 py-3 font-semibold text-white">সেশন সংরক্ষণ</button>
</form>
@endsection
