@extends('layouts.admin')
@section('title', 'খোলার সময়')
@section('content')
<h1 class="font-serif text-3xl font-semibold">সাপ্তাহিক খোলার সময়</h1>
<p class="mt-2 text-sm text-stone-600">সময় Dhaka timezone-এ। Friday-সহ প্রতিটি দিন আলাদাভাবে নির্ধারণ করুন।</p>
<form method="POST" action="{{ route('admin.hours.update') }}" class="mt-5 space-y-3">@csrf @method('PUT')
    @foreach($hours as $hour)
        @php($dayNames = ['রবিবার', 'সোমবার', 'মঙ্গলবার', 'বুধবার', 'বৃহস্পতিবার', 'শুক্রবার', 'শনিবার'])
        <section class="grid items-end gap-3 rounded-2xl border border-rose-100 bg-white p-4 sm:grid-cols-2 lg:grid-cols-6">
            <div class="font-semibold lg:col-span-1">{{ $dayNames[$hour->day_of_week] }}</div>
            <label class="text-xs text-stone-500">খোলে<input type="time" name="hours[{{ $hour->day_of_week }}][opens_at]" value="{{ old('hours.'.$hour->day_of_week.'.opens_at', substr((string) $hour->opens_at, 0, 5)) }}" class="form-control"></label>
            <label class="text-xs text-stone-500">বন্ধ<input type="time" name="hours[{{ $hour->day_of_week }}][closes_at]" value="{{ old('hours.'.$hour->day_of_week.'.closes_at', substr((string) $hour->closes_at, 0, 5)) }}" class="form-control"></label>
            <label class="text-xs text-stone-500">স্লট (মিনিট)<input type="number" min="5" max="240" name="hours[{{ $hour->day_of_week }}][slot_minutes]" value="{{ old('hours.'.$hour->day_of_week.'.slot_minutes', $hour->slot_minutes) }}" required class="form-control"></label>
            <label class="text-xs text-stone-500">প্রতি স্লটে capacity<input type="number" min="1" max="100" name="hours[{{ $hour->day_of_week }}][capacity_per_slot]" value="{{ old('hours.'.$hour->day_of_week.'.capacity_per_slot', $hour->capacity_per_slot) }}" required class="form-control"></label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="hours[{{ $hour->day_of_week }}][is_closed]" value="1" @checked(old('hours.'.$hour->day_of_week.'.is_closed', $hour->is_closed))> বন্ধ</label>
        </section>
    @endforeach
    <button class="rounded-xl bg-rose-800 px-5 py-3 font-semibold text-white">সময় সংরক্ষণ</button>
</form>
@endsection
