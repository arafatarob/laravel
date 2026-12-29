<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Sale;
use App\Services\PharmacyBillingService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function store(CheckoutRequest $request, PharmacyBillingService $billing)
    {
        $data = $request->validated();
        $sale = $billing->checkout($request->user(), $data, $request->file('prescription_image'));
        $request->session()->forget('pos_cart');

        return response()->json([
            'message' => 'Sale completed.',
            'invoice_no' => $sale->invoice_no,
            'receipt_url' => route('pos.receipt', $sale),
        ], 201);
    }

    public function receipt(Request $request, Sale $sale)
    {
        $user = $request->user();
        $allowed = $user->hasRole('Super Admin')
            || ($user->hasRole('Branch Manager') && $sale->branch_id === $user->branch_id)
            || $sale->user_id === $user->id;
        abort_unless($allowed, 403);

        return view('pos.receipt_thermal', ['sale' => $sale->load(['items.medicine', 'items.batch', 'user', 'branch'])]);
    }
}
