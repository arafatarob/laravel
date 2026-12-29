@extends('layouts.admin')
@section('title', 'Medicines')
@section('heading', 'Medicine catalogue')
@section('content')
<div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
    <form class="flex gap-2 border-b border-slate-200 p-4 dark:border-slate-800"><input class="min-w-0 flex-1" name="q" value="{{ request('q') }}" placeholder="Search brand, generic or barcode"><button class="rounded-xl bg-slate-900 px-4 text-sm font-semibold text-white dark:bg-emerald-600">Search</button></form>
    <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Medicine</th><th class="px-4 py-3">Form / strength</th><th class="px-4 py-3">Category</th><th class="px-4 py-3 text-right">Available</th><th class="px-4 py-3">Barcode</th></tr></thead><tbody class="divide-y divide-slate-100 dark:divide-slate-800">@forelse($medicines as $medicine)<tr><td class="px-4 py-4"><p class="font-semibold">{{ $medicine->brand_name }}</p><p class="text-xs text-slate-500">{{ $medicine->generic_name }}</p></td><td class="px-4 py-4 capitalize">{{ $medicine->dosage_form }}<span class="block text-xs text-slate-500">{{ $medicine->strength }}</span></td><td class="px-4 py-4">{{ $medicine->category?->name ?? '—' }}</td><td class="px-4 py-4 text-right">{{ number_format((float)$medicine->available_stock,0) }}<span class="text-xs text-slate-500"> / {{ $medicine->reorder_level }} min</span></td><td class="px-4 py-4 font-mono text-xs">{{ $medicine->barcode ?? '—' }}</td></tr>@empty<tr><td colspan="5" class="px-4 py-12 text-center text-slate-500">No medicines found. Add your first product using the form.</td></tr>@endforelse</tbody></table></div>
    <div class="p-4">{{ $medicines->links() }}</div>
</section>
<form method="POST" action="{{ route('admin.medicines.store') }}" class="h-fit space-y-4 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">@csrf
    <div><h2 class="font-bold">Add medicine</h2><p class="mt-1 text-sm text-slate-500">Catalogue details; add batches separately.</p></div>
    <label class="block text-sm">Brand name<input class="mt-1 w-full" name="brand_name" required value="{{ old('brand_name') }}"></label>
    <label class="block text-sm">Generic name<input class="mt-1 w-full" name="generic_name" required value="{{ old('generic_name') }}"></label>
    <div class="grid grid-cols-2 gap-3"><label class="block text-sm">Form<select class="mt-1 w-full" name="dosage_form">@foreach(['tablet','capsule','syrup','injection','cream','drops','inhaler','other'] as $form)<option value="{{ $form }}">{{ ucfirst($form) }}</option>@endforeach</select></label><label class="block text-sm">Strength<input class="mt-1 w-full" name="strength" required placeholder="500 mg"></label></div>
    <label class="block text-sm">Category<select class="mt-1 w-full" name="category_id"><option value="">Uncategorized</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label>
    <label class="block text-sm">Manufacturer<select class="mt-1 w-full" name="manufacturer_id"><option value="">Unspecified</option>@foreach($manufacturers as $manufacturer)<option value="{{ $manufacturer->id }}">{{ $manufacturer->name }}</option>@endforeach</select></label>
    <div class="grid grid-cols-2 gap-3"><label class="block text-sm">Rack<input class="mt-1 w-full" name="rack_no"></label><label class="block text-sm">Reorder level<input class="mt-1 w-full" type="number" min="0" name="reorder_level" value="10" required></label></div>
    <label class="block text-sm">Barcode<input class="mt-1 w-full" name="barcode"></label>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_prescription_required" value="1"> Prescription required</label>
    <button class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white">Save medicine</button>
</form>
</div>
@endsection
