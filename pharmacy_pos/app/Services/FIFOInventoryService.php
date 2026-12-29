<?php

namespace App\Services;

use App\Models\Batch;
use App\Repositories\BatchRepository;
use Illuminate\Validation\ValidationException;

class FIFOInventoryService
{
    public function __construct(private readonly BatchRepository $batches) {}

    public function selectBatch(int $medicineId, float $quantity, ?int $batchId = null, ?int $branchId = null): Batch
    {
        $query = Batch::query()->where('branch_id', $branchId);
        $batch = $batchId
            ? $query->whereKey($batchId)->where('medicine_id', $medicineId)->first()
            : $this->batches->fifoForQuantity($medicineId, $quantity, $branchId);

        if (! $batch || $batch->expiry_date->isPast() || $batch->expiry_date->isToday()
            || $batch->is_quarantined || (float) $batch->stock_qty < $quantity) {
            throw ValidationException::withMessages([
                'quantity' => ['No non-expired, non-quarantined batch has sufficient stock.'],
            ]);
        }

        return $batch;
    }
}
