@extends('layouts.admin')
@section('title', 'Inventory batches')
@section('heading', 'Inventory & batches')
@section('content')
<div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_380px]">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800"><h2 class="font-bold">Batch stock</h2><p class="mt-1 text-sm text-slate-500">Branch-aware inventory with expiry-first allocation.</p></div>
        <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Medicine</th><th class="px-4 py-3">Batch / branch</th><th class="px-4 py-3">Expiry</th><th class="px-4 py-3">Stock</th><th class="px-4 py-3">MRP</th><th class="px-4 py-3">State</th></tr></thead><tbody class="divide-y divide-slate-100 dark:divide-slate-800">
        @forelse($batches as $batch)
            @php($expired=$batch->expiry_date->isPast() || $batch->expiry_date->isToday())
            <tr><td class="px-4 py-4 font-semibold">{{ $batch->medicine->brand_name }}<span class="block text-xs text-slate-500">{{ $batch->medicine->generic_name }}</span></td><td class="px-4 py-4">{{ $batch->batch_no }}<span class="block text-xs text-slate-500">{{ $batch->branch?->name ?? 'Unassigned' }}</span></td><td class="px-4 py-4">{{ $batch->expiry_date->format('d M Y') }}</td><td class="px-4 py-4">{{ number_format((float)$batch->stock_qty,3) }}</td><td class="px-4 py-4">৳ {{ number_format((float)$batch->mrp,2) }}</td><td class="px-4 py-4"><span class="rounded-full px-2 py-1 text-xs {{ $expired || $batch->is_quarantined?'bg-rose-50 text-rose-700 dark:bg-rose-950 dark:text-rose-200':'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-200' }}">{{ $expired?'Expired':($batch->is_quarantined?'Quarantined':'Sellable') }}</span></td></tr>
        @empty<tr><td colspan="6" class="px-4 py-12 text-center text-slate-500">No batches registered. Receive stock using the form.</td></tr>@endforelse
        </tbody></table></div><div class="p-4">{{ $batches->links() }}</div>
    </section>
    <form method="POST" action="{{ route('admin.batches.store') }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">@csrf
        <div><h2 class="font-bold">Receive batch stock</h2><p class="mt-1 text-sm text-slate-500">Stock receipt is written to the movement audit trail.</p></div>
        <label class="block text-sm">Medicine<select name="medicine_id" class="mt-1 w-full" required><option value="">Select medicine</option>@foreach($medicines as $medicine)<option value="{{ $medicine->id }}">{{ $medicine->brand_name }} · {{ $medicine->strength }}</option>@endforeach</select></label>
        @if(auth()->user()->hasRole('Super Admin'))<label class="block text-sm">Branch<select name="branch_id" class="mt-1 w-full" required><option value="">Select branch</option>@foreach($branches as $branch)<option value="{{ $branch->id }}">{{ $branch->name }}</option>@endforeach</select></label>@endif
        <label class="block text-sm">Supplier<select name="supplier_id" class="mt-1 w-full"><option value="">Unspecified</option>@foreach($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select></label>
        <label class="block text-sm">Batch number<input name="batch_no" class="mt-1 w-full" maxlength="100" required></label>
        <div class="grid grid-cols-2 gap-3"><label class="block text-sm">Purchase rate<input name="purchase_rate" class="mt-1 w-full" type="number" step="0.0001" min="0" required></label><label class="block text-sm">MRP<input name="mrp" class="mt-1 w-full" type="number" step="0.0001" min="0.0001" required></label></div>
        <div class="grid grid-cols-2 gap-3"><label class="block text-sm">Expiry date<input name="expiry_date" class="mt-1 w-full" type="date" min="{{ today()->addDay()->toDateString() }}" required></label><label class="block text-sm">Quantity<input name="stock_qty" class="mt-1 w-full" type="number" step="0.001" min="0.001" required></label></div>
        <label class="block text-sm">Expiry alert days<input name="alert_days" class="mt-1 w-full" type="number" min="1" max="365" value="90" required></label>
        <button class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white">Receive stock</button>
    </form>
</div>
@endsection
