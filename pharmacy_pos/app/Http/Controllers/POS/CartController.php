<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Medicine;
use App\Repositories\MedicineRepository;
use App\Services\FIFOInventoryService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function batches(Request $request, Medicine $medicine)
    {
        abort_unless($medicine->is_active, 404);

        return response()->json(Batch::query()
            ->where('medicine_id', $medicine->id)
            ->where('branch_id', $request->user()->branch_id)
            ->where('stock_qty', '>', 0)
            ->where('expiry_date', '>', today())
            ->where('is_quarantined', false)
            ->orderBy('expiry_date')
            ->get(['id', 'batch_no', 'expiry_date', 'stock_qty', 'mrp']));
    }

    public function search(Request $request, MedicineRepository $medicines)
    {
        $results = $medicines->search((string) $request->query('q', ''), 12, $request->user()->branch_id);

        return response()->json($results->items());
    }

    public function show()
    {
        return response()->json(array_values(session('pos_cart', [])));
    }

    public function add(Request $request, FIFOInventoryService $inventory)
    {
        $data = $request->validate([
            'medicine_id' => ['required', 'integer', 'exists:medicines,id'],
            'quantity' => ['nullable', 'numeric', 'gt:0', 'max:100000'],
            'batch_id' => ['nullable', 'integer', 'exists:batches,id'],
        ]);
        $medicine = Medicine::query()->where('is_active', true)->findOrFail($data['medicine_id']);
        $cart = session('pos_cart', []);
        $key = (string) $medicine->id;
        $quantity = (float) ($cart[$key]['quantity'] ?? 0) + (float) ($data['quantity'] ?? 1);
        $batch = $inventory->selectBatch($medicine->id, $quantity, isset($data['batch_id']) ? (int) $data['batch_id'] : null, $request->user()->branch_id);
        $cart[$key] = [
            'medicine_id' => $medicine->id,
            'batch_id' => $batch->id,
            'brand_name' => $medicine->brand_name,
            'generic_name' => $medicine->generic_name,
            'strength' => $medicine->strength,
            'is_prescription_required' => $medicine->is_prescription_required,
            'quantity' => $quantity,
            'unit_price' => (float) $batch->mrp,
            'batch_no' => $batch->batch_no,
            'expiry_date' => $batch->expiry_date->toDateString(),
        ];
        session(['pos_cart' => $cart]);

        return response()->json(array_values($cart));
    }

    public function update(Request $request, FIFOInventoryService $inventory)
    {
        $data = $request->validate([
            'medicine_id' => ['required', 'integer', 'exists:medicines,id'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'batch_id' => ['nullable', 'integer', 'exists:batches,id'],
        ]);
        $medicine = Medicine::query()->where('is_active', true)->findOrFail($data['medicine_id']);
        $cart = session('pos_cart', []);
        $key = (string) $medicine->id;
        $batchId = $data['batch_id'] ?? ($cart[$key]['batch_id'] ?? null);
        $batch = $inventory->selectBatch($medicine->id, (float) $data['quantity'], $batchId ? (int) $batchId : null, $request->user()->branch_id);
        abort_unless(isset($cart[$key]), 404, 'Medicine is not in the cart.');
        $cart[$key]['batch_id'] = $batch->id;
        $cart[$key]['quantity'] = (float) $data['quantity'];
        $cart[$key]['unit_price'] = (float) $batch->mrp;
        $cart[$key]['batch_no'] = $batch->batch_no;
        $cart[$key]['expiry_date'] = $batch->expiry_date->toDateString();
        session(['pos_cart' => $cart]);

        return response()->json(array_values($cart));
    }

    public function remove(Request $request)
    {
        $data = $request->validate(['medicine_id' => ['required', 'integer']]);
        $cart = session('pos_cart', []);
        unset($cart[(string) $data['medicine_id']]);
        session(['pos_cart' => $cart]);

        return response()->json(array_values($cart));
    }

    public function clear()
    {
        session()->forget('pos_cart');

        return response()->json([]);
    }
}
