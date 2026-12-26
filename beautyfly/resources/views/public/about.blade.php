@extends('layouts.public')
@section('title', 'আমাদের কথা | BeautyFly')
@section('description', $settings['about_bn'] ?? 'BeautyFly Makeup Studio & Laser Center সম্পর্কে জানুন।')
@section('content')
<section class="bg-aurora-50 px-4 py-14 sm:px-6"><div class="mx-auto max-w-4xl"><p class="text-xs font-semibold uppercase tracking-[.22em] text-aurora-800">ABOUT BEAUTYFLY</p><h1 class="mt-3 font-serif text-4xl font-semibold text-kohl-950">আমাদের কথা</h1><div class="mt-7 rounded-[2rem] border border-aurora-100 bg-white p-6 leading-8 text-kohl-700 shadow-sm sm:p-10">{{ $settings['about_bn'] ?? 'স্টুডিওর পরিচিতি অ্যাডমিন প্যানেল থেকে লিখুন।' }}</div><a href="{{ route('booking.create') }}" class="mt-7 inline-block rounded-full bg-ember-700 px-6 py-3 text-sm font-semibold text-white">সময় বুক করুন</a></div></section>
@endsection
