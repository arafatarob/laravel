@extends('layouts.public')
@section('title', 'অনলাইন বুকিং | BeautyFly')
@section('content')
<section class="mx-auto max-w-3xl px-4 py-10 sm:px-6 sm:py-14">
    <p class="text-center text-xs font-semibold uppercase tracking-[.22em] text-aurora-800">BOOK AN APPOINTMENT</p>
    <h1 class="mt-2 text-center font-serif text-4xl font-semibold text-kohl-950">আপনার সময় বুক করুন</h1>
    <p class="mx-auto mt-3 max-w-xl text-center text-sm leading-6 text-kohl-600">সহজ ৪ ধাপে সেবা, সময় ও যোগাযোগের তথ্য দিন। সব সময় বাংলাদেশ সময়।</p>
    <div class="mt-8"><livewire:booking-wizard /></div>
</section>
@endsection
