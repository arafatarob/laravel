@extends('layouts.auth', ['panel' => 'Staff POS'])
@section('content')
<p class="mb-5 text-sm text-slate-500">Create a staff account request. Your pharmacy administrator must approve it before you can sign in.</p>
@if($errors->any())<div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('register.store') }}" class="space-y-4">
    @csrf
    <label class="block text-sm font-medium">Full name<input class="mt-2 w-full" name="name" value="{{ old('name') }}" maxlength="255" required autofocus></label>
    <label class="block text-sm font-medium">Work email<input class="mt-2 w-full" type="email" name="email" value="{{ old('email') }}" maxlength="255" required autocomplete="email"></label>
    <label class="block text-sm font-medium">Phone (optional)<input class="mt-2 w-full" name="phone" value="{{ old('phone') }}" maxlength="30"></label>
    <label class="block text-sm font-medium">Pharmacy branch<select class="mt-2 w-full" name="branch_id" required><option value="">Select a branch</option>@foreach($branches as $branch)<option value="{{ $branch->id }}" @selected(old('branch_id')==$branch->id)>{{ $branch->name }}</option>@endforeach</select></label>
    <label class="block text-sm font-medium">Password<input class="mt-2 w-full" type="password" name="password" minlength="12" required autocomplete="new-password"><span class="mt-1 block text-xs text-slate-500">At least 12 characters with uppercase, lowercase and numbers.</span></label>
    <label class="block text-sm font-medium">Confirm password<input class="mt-2 w-full" type="password" name="password_confirmation" minlength="12" required autocomplete="new-password"></label>
    <button class="w-full rounded-xl bg-emerald-600 px-4 py-3 font-semibold text-white hover:bg-emerald-700">Request staff account</button>
</form>
@endsection
