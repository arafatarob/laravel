@extends('layouts.auth')
@section('content')
<div class="mb-8 flex items-center justify-between"><div><p class="text-sm font-bold text-emerald-600">MEDISTOCK POS</p><h2 class="mt-2 text-2xl font-bold">{{ $panel }} sign in</h2></div><button data-theme-toggle class="rounded-xl border border-slate-200 px-3 py-2 text-sm dark:border-slate-700" aria-label="Toggle theme">☼</button></div>
@if ($errors->any())<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300">{{ $errors->first() }}</div>@endif
@if (session('status'))<p class="mb-5 rounded-xl bg-emerald-50 p-3 text-sm text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-200">{{ session('status') }}</p>@endif
<form method="POST" action="{{ $panel === 'Admin' ? route('admin.login.store') : route('pos.login.store') }}" class="space-y-5">
    @csrf
    <label class="block text-sm font-medium">Work email<input class="mt-2 w-full" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
    <label class="block text-sm font-medium">Password<input class="mt-2 w-full" type="password" name="password" required autocomplete="current-password"></label>
    <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Remember me</label>
    <button class="w-full rounded-xl bg-emerald-600 px-4 py-3 font-semibold text-white hover:bg-emerald-700">Sign in to {{ $panel }}</button>
</form>
<p class="mt-7 text-center text-sm text-slate-500">{{ $panel === 'Admin' ? 'Staff member?' : 'Administrator?' }} <a class="font-semibold text-emerald-600" href="{{ $panel === 'Admin' ? route('pos.login') : route('admin.login') }}">{{ $panel === 'Admin' ? 'Open POS sign in' : 'Admin sign in' }}</a></p>
@if ($panel === 'Staff POS')<p class="mt-3 text-center text-sm text-slate-500">New to this pharmacy? <a class="font-semibold text-emerald-600" href="{{ route('register') }}">Request a staff account</a></p>@endif
@endsection
