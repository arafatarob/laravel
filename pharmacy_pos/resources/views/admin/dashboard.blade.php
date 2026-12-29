@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Operations overview')
@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['Sales today', '৳ '.number_format($metrics['sales_today'], 2), '↗', 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40', 'Billed invoice value, including any due sales; not profit or cash collected.'],
        ['Transactions', $metrics['transactions_today'], '▤', 'bg-cyan-50 text-cyan-600 dark:bg-cyan-950/40', 'Number of completed invoices today.'],
        ['Low-stock medicines', $metrics['low_stock'], '!', 'bg-amber-50 text-amber-600 dark:bg-amber-950/40', 'Products with sellable stock at or below reorder level.'],
        ['Batches expiring · 90 days', $metrics['expiring_90'], '◷', 'bg-rose-50 text-rose-600 dark:bg-rose-950/40', 'In-stock batches expiring within the next 90 days.'],
    ] as [$label, $value, $icon, $tone, $help])
        <article class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-start justify-between"><p class="text-sm text-slate-500">{{ $label }}</p><span class="grid h-9 w-9 place-items-center rounded-xl {{ $tone }}">{{ $icon }}</span></div>
            <p class="mt-5 text-3xl font-bold">{{ $value }}</p><p class="mt-2 text-xs text-slate-500">{{ $help }}</p>
        </article>
    @endforeach
</div>

<section class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['Sellable inventory', number_format($metrics['inventory_units'], 0).' units', 'Unexpired stock not in quarantine.', 'admin.batches.index'],
        ['Active medicines', $metrics['active_medicines'].' products', 'Active items in the medicine catalogue.', 'admin.medicines.index'],
        ['Open cashier shifts', $metrics['open_shifts'].' shifts', 'Require a cash count and shift closeout.', 'pos.shifts.index'],
        ['Staff waiting', $metrics['pending_staff'].' requests', 'Approve or decline pending staff accounts.', 'admin.users.index'],
    ] as [$label, $value, $help, $route])
        <a href="{{ route($route) }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-emerald-400 dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-2 text-2xl font-bold">{{ $value }}</p><p class="mt-1 text-xs text-slate-500">{{ $help }}</p>
        </a>
    @endforeach
</section>

<section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div><h2 class="font-bold">Expiry watch</h2><p class="mt-1 text-sm text-slate-500">Each window counts batches expiring within that time. Expired and quarantined stock cannot be sold.</p></div>
        <a href="{{ route('admin.expiry.index', ['days' => 90]) }}" class="text-sm font-semibold text-emerald-600">Review batches →</a>
    </div>
    <div class="mt-4 grid gap-3 sm:grid-cols-3">
        @foreach ([
            [30, $metrics['expiring_30'], 'bg-rose-50 text-rose-900 dark:bg-rose-950/30 dark:text-rose-100'],
            [60, $metrics['expiring_60'], 'bg-amber-50 text-amber-900 dark:bg-amber-950/30 dark:text-amber-100'],
            [90, $metrics['expiring_90'], 'bg-cyan-50 text-cyan-900 dark:bg-cyan-950/30 dark:text-cyan-100'],
        ] as [$days, $count, $tone])
            <a href="{{ route('admin.expiry.index', ['days' => $days]) }}" class="rounded-xl p-4 {{ $tone }}">
                <p class="text-xs font-semibold uppercase">Next {{ $days }} days</p><p class="mt-1 text-2xl font-bold">{{ $count }} batches</p>
            </a>
        @endforeach
    </div>
</section>

<section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
    <div><h2 class="font-bold">Quick actions</h2><p class="mt-1 text-sm text-slate-500">Select a task to continue. Stock and access changes are recorded for auditing.</p></div>
    <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            ['Open sales terminal', 'Search/scan medicines, choose batches, review totals and take payment.', 'pos.terminal'],
            ['Receive inventory', 'Record supplier, batch number, purchase price, quantity and expiry date.', 'admin.batches.index'],
            ['Medicine catalogue', 'Add products with generic names, strength, barcode and prescription flag.', 'admin.medicines.index'],
            ['Manage suppliers', 'Register suppliers and maintain contact details.', 'admin.suppliers.index'],
            ['Staff & approvals', 'Approve signup requests, assign roles or suspend accounts.', 'admin.users.index'],
            ['Sales reports', 'Filter completed invoices by date and review revenue and discounts.', 'admin.reports.index'],
        ] as [$label, $help, $route])
            <a href="{{ route($route) }}" class="rounded-xl border border-slate-200 p-4 hover:border-emerald-400 hover:bg-emerald-50/40 dark:border-slate-700 dark:hover:bg-emerald-950/20">
                <p class="font-semibold">{{ $label }} <span class="text-emerald-600">→</span></p><p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $help }}</p>
            </a>
        @endforeach
    </div>
</section>

<section class="mt-7 overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
        <div><h2 class="font-bold">Recent sales</h2><p class="mt-1 text-sm text-slate-500">Latest pharmacy transactions</p></div>
        <a class="text-sm font-semibold text-emerald-600" href="{{ route('admin.reports.index') }}">View reports →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Invoice</th><th class="px-5 py-3">Cashier</th><th class="px-5 py-3">Payment</th><th class="px-5 py-3">Date</th><th class="px-5 py-3 text-right">Total</th></tr></thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($recentSales as $sale)
                    <tr><td class="px-5 py-4 font-semibold">{{ $sale->invoice_no }}</td><td class="px-5 py-4">{{ $sale->user->name }}</td><td class="px-5 py-4">{{ $sale->payment_type }}</td><td class="px-5 py-4 text-slate-500">{{ $sale->created_at->format('d M, H:i') }}</td><td class="px-5 py-4 text-right font-semibold">৳ {{ number_format((float) $sale->grand_total, 2) }}</td></tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">No sales recorded yet. Start at the sales terminal; completed invoices will appear here.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="mt-6 rounded-2xl border border-cyan-200 bg-cyan-50 p-4 text-sm leading-relaxed text-cyan-900 dark:border-cyan-900 dark:bg-cyan-950/30 dark:text-cyan-100">
    <strong>How to read this overview:</strong> “Sales today” is billed invoice value (including due sales), not profit or cash collected. Inventory units exclude expired/quarantined batches. The 30/60/90-day counters are nested expiry windows. Cashier closeout compares counted cash against opening cash, collected cash sales and recorded cash-in/out.
</div>
@endsection
