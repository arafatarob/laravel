<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Batch;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PharmacyBillingService
{
    public function __construct(private readonly StockMovementService $stockMovements) {}

    public function checkout(User $user, array $data, ?UploadedFile $prescription = null): Sale
    {
        $prescriptionPath = $prescription?->store('prescriptions', 'local');

        try {
            return DB::transaction(function () use ($user, $data, $prescriptionPath) {
                $shift = Shift::query()->whereKey($data['shift_id'])->lockForUpdate()->firstOrFail();
                if ($shift->user_id !== $user->id || $shift->closed_at !== null) {
                    throw ValidationException::withMessages(['shift_id' => ['An active shift owned by you is required.']]);
                }

                $cart = collect($data['items'])->sortBy(fn ($item) => sprintf('%010d-%010d', $item['medicine_id'], $item['batch_id'] ?? 0));
                $prepared = [];
                $subtotalCents = 0;
                $medicines = Medicine::query()
                    ->whereIn('id', $cart->pluck('medicine_id'))
                    ->where('is_active', true)
                    ->get()->keyBy('id');
                if ($medicines->count() !== $cart->count()) {
                    throw ValidationException::withMessages([
                        'items' => ['One or more medicines in this cart are no longer active.'],
                    ]);
                }

                foreach ($cart as $item) {
                    $query = Batch::query()
                        ->where('branch_id', $user->branch_id)
                        ->where('medicine_id', $item['medicine_id'])
                        ->where('expiry_date', '>', now()->toDateString())
                        ->where('is_quarantined', false)
                        ->when(isset($item['batch_id']), fn ($query) => $query->whereKey($item['batch_id']))
                        ->orderBy('expiry_date')->orderBy('id');
                    $batch = $query->lockForUpdate()->get()
                        ->first(fn (Batch $batch) => (float) $batch->stock_qty >= (float) $item['quantity']);

                    if (! $batch) {
                        throw ValidationException::withMessages([
                            'items' => ["Insufficient unexpired stock for medicine #{$item['medicine_id']}; refresh the cart."],
                        ]);
                    }

                    $unitPrice = (float) $batch->mrp;
                    $lineCents = (int) round($unitPrice * (float) $item['quantity'] * 100);
                    $subtotalCents += $lineCents;
                    $prepared[] = ['batch' => $batch, 'quantity' => (float) $item['quantity'], 'unit_price' => $unitPrice, 'line_cents' => $lineCents];
                }

                if (! $prescriptionPath && $medicines->contains(fn (Medicine $medicine) => $medicine->is_prescription_required)) {
                    throw ValidationException::withMessages([
                        'prescription_image' => ['A prescription image is required for one or more medicines in this sale.'],
                    ]);
                }

                $discountCents = (int) round((float) ($data['discount'] ?? 0) * 100);
                $taxCents = (int) round((float) ($data['tax'] ?? 0) * 100);
                $grandTotalCents = $subtotalCents - $discountCents + $taxCents;
                $paidCents = (int) round((float) $data['paid_amount'] * 100);
                $isDue = $data['payment_type'] === 'Due';

                if ($subtotalCents > 999999999999 || $grandTotalCents > 999999999999) {
                    throw ValidationException::withMessages([
                        'items' => ['This sale exceeds the maximum supported invoice amount.'],
                    ]);
                }

                if ($grandTotalCents < 0 || ($isDue ? $paidCents > $grandTotalCents : $paidCents < $grandTotalCents)) {
                    throw ValidationException::withMessages([
                        'paid_amount' => [$isDue ? 'Amount paid cannot exceed the total for a due sale.' : 'Payment is insufficient for this sale.'],
                    ]);
                }

                $invoice = 'RX-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
                $sale = Sale::create([
                    'invoice_no' => $invoice,
                    'user_id' => $user->id,
                    'branch_id' => $user->branch_id,
                    'customer_name' => $data['customer_name'] ?? null,
                    'customer_phone' => $data['customer_phone'] ?? null,
                    'prescription_image' => $prescriptionPath,
                    'subtotal' => $subtotalCents / 100,
                    'discount' => $discountCents / 100,
                    'tax' => $taxCents / 100,
                    'grand_total' => $grandTotalCents / 100,
                    'payment_type' => $data['payment_type'],
                    'paid_amount' => $paidCents / 100,
                    'change_amount' => max(0, $paidCents - $grandTotalCents) / 100,
                    'shift_id' => $shift->id,
                ]);

                foreach ($prepared as $line) {
                    $batch = $line['batch'];
                    $batch->decrement('stock_qty', $line['quantity']);
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'medicine_id' => $batch->medicine_id,
                        'batch_id' => $batch->id,
                        'quantity' => $line['quantity'],
                        'unit_price' => $line['unit_price'],
                        'subtotal' => $line['line_cents'] / 100,
                    ]);
                    $this->stockMovements->record($batch, 'sale', -$line['quantity'], $user, $invoice);
                }

                $shift->increment(
                    $data['payment_type'] === 'Cash' || $isDue ? 'cash_sales' : 'digital_sales',
                    $isDue ? $paidCents / 100 : $grandTotalCents / 100
                );

                AuditLog::create([
                    'user_id' => $user->id,
                    'action' => 'sale.completed',
                    'auditable_type' => Sale::class,
                    'auditable_id' => $sale->id,
                    'metadata' => ['invoice_no' => $invoice, 'total' => $grandTotalCents / 100],
                    'ip_address' => request()->ip(),
                ]);

                return $sale->load(['items.medicine', 'items.batch', 'user', 'branch']);
            }, attempts: 3);
        } catch (\Throwable $exception) {
            if ($prescriptionPath) {
                Storage::disk('local')->delete($prescriptionPath);
            }

            throw $exception;
        }
    }
}
