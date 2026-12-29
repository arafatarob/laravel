@extends('layouts.admin')
@section('title', 'Staff accounts')
@section('heading', 'Staff accounts')
@section('content')
<div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800"><h2 class="font-bold">Team members &amp; signup requests</h2><p class="mt-1 text-sm text-slate-500">Review pending account registrations and control staff access.</p></div>
        <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Staff member</th><th class="px-4 py-3">Branch</th><th class="px-4 py-3">Role / status</th><th class="px-4 py-3">Update access</th></tr></thead><tbody class="divide-y divide-slate-100 dark:divide-slate-800">
        @forelse($users as $member)
            <tr class="align-top"><td class="px-4 py-4"><p class="font-semibold">{{ $member->name }}</p><p class="text-xs text-slate-500">{{ $member->email }}</p><p class="text-xs text-slate-500">{{ $member->phone }}</p></td><td class="px-4 py-4">{{ $member->branch?->name ?? '—' }}</td><td class="px-4 py-4"><span class="block font-medium">{{ $member->getRoleNames()->join(', ') ?: $member->role }}</span><span class="mt-1 inline-block rounded-full px-2 py-1 text-xs {{ $member->status==='active'?'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-200':($member->status==='pending'?'bg-amber-50 text-amber-800 dark:bg-amber-950 dark:text-amber-200':'bg-rose-50 text-rose-700 dark:bg-rose-950 dark:text-rose-200') }}">{{ ucfirst($member->status) }}</span></td><td class="px-4 py-4">
            @if(!$member->is(auth()->user()) && (auth()->user()->hasRole('Super Admin') || ($member->branch_id===auth()->user()->branch_id && !$member->hasAnyRole(['Super Admin','Branch Manager']))))
            <form method="POST" action="{{ route('admin.users.update',$member) }}" class="flex min-w-56 flex-wrap gap-2">@csrf @method('PUT')
                <select name="role" class="min-w-32 !py-1.5 text-xs" aria-label="Role for {{ $member->name }}">@foreach($roles as $role)<option value="{{ $role->name }}" @selected($member->hasRole($role->name))>{{ $role->name }}</option>@endforeach</select>
                @if(auth()->user()->hasRole('Super Admin'))<select name="branch_id" class="min-w-28 !py-1.5 text-xs" aria-label="Branch for {{ $member->name }}">@foreach($branches as $branch)<option value="{{ $branch->id }}" @selected($member->branch_id===$branch->id)>{{ $branch->name }}</option>@endforeach</select>@endif
                <select name="status" class="min-w-28 !py-1.5 text-xs" aria-label="Status for {{ $member->name }}"><option value="active" @selected($member->status==='active')>Active</option><option value="pending" @selected($member->status==='pending')>Pending</option><option value="suspended" @selected($member->status==='suspended')>Suspended</option></select>
                <button class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white">{{ $member->status==='pending'?'Approve':'Save' }}</button>
            </form>
            @else<span class="text-xs text-slate-400">Protected account</span>@endif
            </td></tr>
        @empty<tr><td colspan="4" class="px-4 py-12 text-center text-slate-500">No staff accounts found.</td></tr>@endforelse
        </tbody></table></div><div class="p-4">{{ $users->links() }}</div>
    </section>
    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">@csrf
        <div><h2 class="font-bold">Create staff account</h2><p class="mt-1 text-sm text-slate-500">Administrator-created accounts are active immediately.</p></div>
        <label class="block text-sm">Name<input class="mt-1 w-full" name="name" required></label>
        <label class="block text-sm">Email<input class="mt-1 w-full" type="email" name="email" required></label>
        <label class="block text-sm">Phone<input class="mt-1 w-full" name="phone"></label>
        @if(auth()->user()->hasRole('Super Admin'))<label class="block text-sm">Branch<select class="mt-1 w-full" name="branch_id" required><option value="">Select branch</option>@foreach($branches as $branch)<option value="{{ $branch->id }}" @selected(auth()->user()->branch_id===$branch->id)>{{ $branch->name }}</option>@endforeach</select></label>@endif
        <label class="block text-sm">Role<select class="mt-1 w-full" name="role" required>@foreach($roles as $role)<option value="{{ $role->name }}">{{ $role->name }}</option>@endforeach</select></label>
        <label class="block text-sm">Temporary password<input class="mt-1 w-full" type="password" name="password" minlength="12" required><span class="mt-1 block text-xs text-slate-500">At least 12 characters with uppercase, lowercase and numbers.</span></label>
        <label class="block text-sm">Confirm password<input class="mt-1 w-full" type="password" name="password_confirmation" minlength="12" required></label>
        <button class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white">Create account</button>
    </form>
</div>
@endsection
