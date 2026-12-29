@extends('layouts.pos')
@section('title', 'Sales terminal')
@section('content')
<div class="mb-5 flex flex-wrap items-end justify-between gap-3"><div><p class="text-sm font-semibold text-emerald-600">POINT OF SALE</p><h1 class="mt-1 text-2xl font-bold">Sales terminal</h1><p class="mt-1 text-sm text-slate-500">Scan a barcode or search a medicine. Stock is allocated by earliest expiry.</p></div><div class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm dark:border-slate-800 dark:bg-slate-900"><span class="mr-2 inline-block h-2 w-2 rounded-full {{ $shift ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>{{ $shift ? 'Shift open · '.$shift->opened_at->format('H:i') : 'No active shift' }}</div></div>
@if(!$shift)
    <section class="mx-auto max-w-xl rounded-2xl border border-amber-200 bg-amber-50 p-7 dark:border-amber-900 dark:bg-amber-950/30"><p class="text-sm font-semibold text-amber-800 dark:text-amber-200">Register a shift to start selling</p><p class="mt-2 text-sm text-amber-700 dark:text-amber-300">Enter the opening cash amount. Your sales and closing cash will be audited against this shift.</p><form method="POST" action="{{ route('pos.shifts.open') }}" class="mt-5 flex gap-3">@csrf<input class="min-w-0 flex-1" type="number" step="0.01" min="0" name="opening_cash" placeholder="Opening cash (৳)" required><button class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white">Open shift</button></form></section>
@else
<div id="pos-app" data-search-url="{{ route('api.pos.medicines') }}" data-cart-url="{{ route('api.pos.cart.show') }}" data-add-url="{{ route('api.pos.cart.add') }}" data-update-url="{{ route('api.pos.cart.update') }}" data-remove-url="{{ route('api.pos.cart.remove') }}" data-clear-url="{{ route('api.pos.cart.clear') }}" data-checkout-url="{{ route('api.pos.checkout') }}" data-shift-id="{{ $shift->id }}" class="grid items-start gap-5 xl:grid-cols-[minmax(0,1.3fr)_minmax(380px,.7fr)]">
    <section class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 sm:p-5">
        <div class="relative"><label for="medicine-search" class="sr-only">Search medicine or scan barcode</label><span class="pointer-events-none absolute left-4 top-3 text-slate-400">⌕</span><input id="medicine-search" class="w-full !py-3 !pl-11" placeholder="Search brand, generic or scan barcode…" autocomplete="off"></div>
        <div id="search-results" class="mt-3 grid gap-2 sm:grid-cols-2" aria-live="polite">
            @foreach($medicines as $medicine)
                <button type="button" data-medicine-id="{{ $medicine->id }}" class="medicine-result flex items-center justify-between rounded-xl border border-slate-200 p-3 text-left hover:border-emerald-400 hover:bg-emerald-50/50 dark:border-slate-800 dark:hover:bg-emerald-950/30"><span><span class="block text-sm font-semibold">{{ $medicine->brand_name }}</span><span class="block text-xs text-slate-500">{{ $medicine->generic_name }} · {{ $medicine->strength }}</span></span><span class="ml-2 text-emerald-600">＋</span></button>
            @endforeach
        </div>
        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 dark:border-slate-800"><h2 class="font-bold">Cart</h2><button id="clear-cart" type="button" class="text-sm text-slate-500 hover:text-rose-600">Clear cart</button></div>
        <div id="cart-items" class="mt-3 divide-y divide-slate-100 dark:divide-slate-800"></div>
        <div id="cart-empty" class="rounded-xl bg-slate-50 p-7 text-center text-sm text-slate-500 dark:bg-slate-950">Scan or search for a medicine to add it to the cart.</div>
    </section>
    <aside class="sticky top-4 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
        <h2 class="font-bold">Checkout</h2><div class="mt-5 space-y-3 text-sm"><div class="flex justify-between text-slate-500"><span>Subtotal</span><span id="subtotal">৳ 0.00</span></div>
        @can('apply discounts')
            <label class="flex items-center justify-between gap-4 text-slate-500"><span>Discount <span class="block text-xs">Manager-authorized</span></span><input id="discount" class="w-32 text-right" type="number" min="0" step="0.01" value="0"></label>
        @else
            <input id="discount" type="hidden" value="0">
            <p class="text-xs text-slate-500">Discounts require manager authorization.</p>
        @endcan
        <label class="flex items-center justify-between gap-4 text-slate-500"><span>Tax</span><input id="tax" class="w-32 text-right" type="number" min="0" step="0.01" value="0"></label>
        <div class="flex justify-between border-t border-slate-200 pt-4 text-base font-bold dark:border-slate-700"><span>Total</span><span id="grand-total">৳ 0.00</span></div></div>
        <p class="mt-2 text-xs leading-relaxed text-slate-500">Prices come from the selected batch MRP. Enter tax only when required by your pharmacy’s configured tax policy.</p>
        <form id="checkout-form" class="mt-5 space-y-3">
            <label class="block text-sm">Customer name<input id="customer-name" class="mt-1 w-full" name="customer_name" maxlength="255" placeholder="Optional except for due sales"></label>
            <label class="block text-sm">Phone<input id="customer-phone" class="mt-1 w-full" name="customer_phone" maxlength="30" placeholder="Optional except for due sales"></label>
            <p id="customer-help" class="text-xs text-slate-500">For a due sale, enter a customer name or phone so the outstanding balance can be identified.</p>
            <label class="block text-sm">Payment method<select id="payment-type" class="mt-1 w-full" name="payment_type"><option>Cash</option><option>Card</option><option>bKash</option><option>Due</option></select></label>
            <p class="text-xs text-slate-500">Cash/card/bKash must cover the total. Due can be partially or fully unpaid; the receipt will show the balance.</p>
            <label class="block text-sm">Amount received<input id="paid-amount" class="mt-1 w-full" type="number" name="paid_amount" min="0" step="0.01" value="0" required></label>
            <p id="payment-balance" class="text-xs text-slate-500" aria-live="polite">Exact payment is filled in automatically; edit to record cash received or partial due.</p>
            <label class="block text-sm">Prescription image (required for prescription medicines)<input class="mt-1 w-full text-xs" type="file" name="prescription_image" accept="image/*"></label>
            <p id="checkout-error" class="hidden rounded-xl bg-rose-50 p-3 text-sm text-rose-700 dark:bg-rose-950/40 dark:text-rose-300" role="alert"></p>
            <button id="checkout-button" class="w-full rounded-xl bg-emerald-600 px-4 py-3 font-semibold text-white hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50">Complete sale</button>
        </form>
        <a href="{{ route('pos.shifts.index') }}" class="mt-3 block text-center text-xs text-slate-500 hover:text-emerald-600">Manage shift &amp; cash movements</a>
    </aside>
</div>
@endif
@endsection
@section('scripts')
@if($shift) @vite('resources/js/pos.js') @endif
@endsection
