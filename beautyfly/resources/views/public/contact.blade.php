@extends('layouts.public')
@section('title', 'যোগাযোগ | BeautyFly')
@section('content')
<section class="mx-auto max-w-6xl px-4 py-12 sm:px-6"><p class="text-xs font-semibold uppercase tracking-[.22em] text-aurora-800">CONTACT</p><h1 class="mt-2 font-serif text-4xl font-semibold text-kohl-950">যোগাযোগ করুন</h1><div class="mt-8 grid gap-5 md:grid-cols-2">
    <section class="rounded-2xl border border-aurora-100 bg-white p-6 sm:p-8"><h2 class="font-serif text-2xl font-semibold text-kohl-950">স্টুডিও তথ্য</h2><dl class="mt-5 space-y-5 text-sm"><div><dt class="text-kohl-500">ঠিকানা</dt><dd class="mt-1 leading-6">{{ $settings['address_bn'] ?? '' }}</dd></div><div><dt class="text-kohl-500">ফোন</dt><dd class="mt-1"><a class="text-aurora-900 underline" href="tel:{{ $settings['phone'] ?? '' }}">{{ $settings['phone'] ?? '' }}</a></dd></div><div><dt class="text-kohl-500">সময়</dt><dd class="mt-1">প্রতিদিন, সকাল ১০টা – রাত ৮টা (পরিবর্তনযোগ্য)</dd></div></dl>
        <div class="mt-7 flex flex-wrap gap-3"><a href="https://wa.me/{{ preg_replace('/\\D+/', '', $settings['whatsapp'] ?? '') }}" rel="noopener noreferrer" target="_blank" class="rounded-full bg-aurora-700 px-5 py-3 text-sm font-semibold text-white">WhatsApp-এ কথা বলুন</a><a href="{{ route('booking.create') }}" class="rounded-full border border-ember-900/20 px-5 py-3 text-sm font-semibold text-ember-900">বুকিং করুন</a></div>
    </section>
    <section class="overflow-hidden rounded-2xl border border-aurora-100 bg-white p-2">
        @if(!empty($settings['map_embed_url']))<iframe src="{{ $settings['map_embed_url'] }}" title="BeautyFly স্টুডিওর মানচিত্র" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="h-full min-h-80 w-full rounded-xl border-0"></iframe>@else<div class="grid min-h-80 place-items-center rounded-xl bg-aurora-50 p-8 text-center"><div><p class="font-serif text-xl text-kohl-900">মানচিত্র</p><p class="mt-2 max-w-sm text-sm text-kohl-600">অ্যাডমিন প্যানেলের স্টুডিও তথ্য থেকে Google Maps embed URL যোগ করুন।</p></div></div>@endif
    </section>
</div></section>
@endsection
