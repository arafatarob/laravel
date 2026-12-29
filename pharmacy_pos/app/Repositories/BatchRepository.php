<?php

namespace App\Repositories;

use App\Models\Batch;
use Illuminate\Database\Eloquent\Builder;

class BatchRepository
{
    public function fifoForQuantity(int $medicineId, float $quantity, ?int $branchId = null): ?Batch
    {
        return Batch::query()
            ->where('branch_id', $branchId)
            ->where('medicine_id', $medicineId)
            ->where('stock_qty', '>=', $quantity)
            ->where('expiry_date', '>', now()->toDateString())
            ->where('is_quarantined', false)
            ->orderBy('expiry_date')
            ->orderBy('id')
            ->first();
    }

    public function sellable(): Builder
    {
        return Batch::query()->where('stock_qty', '>', 0)
            ->where('expiry_date', '>', now()->toDateString())
            ->where('is_quarantined', false);
    }
}
