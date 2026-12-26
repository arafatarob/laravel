@extends('layouts.admin')
@section('title', 'ছুটির দিন')
@section('content')
<h1 class="font-serif text-3xl font-semibold">ছুটির দিন</h1>
<form method="POST" action="{{ route('admin.holidays.store') }}" class="mt-5 flex flex-wrap items-end gap-3 rounded-2xl border border-rose-100 bg-white p-5">@csrf
    <label class="text-sm">তারিখ<input type="date" name="holiday_date" required class="form-control"></label>
    <label class="text-sm">ছুটির নাম<input name="name" required maxlength="120" class="form-control"></label>
    <button class="rounded-xl bg-rose-800 px-4 py-2.5 text-white">যোগ করুন</button>
</form>
<div class="mt-4 divide-y rounded-2xl border border-rose-100 bg-white px-5">@foreach($holidays as $holiday)<div class="flex items-center justify-between py-4"><div><p class="font-medium">{{ $holiday->name }}</p><p class="text-sm text-stone-500">{{ $holiday->holiday_date->format('d-m-Y') }}</p></div><form method="POST" action="{{ route('admin.holidays.destroy', $holiday) }}">@csrf @method('DELETE')<button class="text-sm text-rose-800">সরান</button></form></div>@endforeach</div><div class="mt-4">{{ $holidays->links() }}</div>
@endsection
