<?php

namespace App\Repositories;

use App\Models\Medicine;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MedicineRepository
{
    public function search(string $term = '', int $perPage = 20, ?int $branchId = null, bool $allBranches = false): LengthAwarePaginator
    {
        return Medicine::query()
            ->with(['category', 'manufacturer'])
            ->withSum(['batches as available_stock' => fn ($query) => $query
                ->where('stock_qty', '>', 0)->where('expiry_date', '>', now()->toDateString())
                ->where('is_quarantined', false)->when(! $allBranches, fn ($query) => $query->where('branch_id', $branchId))], 'stock_qty')
            ->where('is_active', true)
            ->when($term !== '', fn ($query) => $query->where(function ($query) use ($term) {
                $query->where('brand_name', 'like', "%{$term}%")
                    ->orWhere('generic_name', 'like', "%{$term}%")
                    ->orWhere('barcode', $term);
            }))
            ->when($term !== '', fn ($query) => $query->orderByRaw('CASE WHEN barcode = ? THEN 0 ELSE 1 END', [$term]))
            ->orderBy('brand_name')
            ->paginate($perPage);
    }

    public function create(array $attributes): Medicine
    {
        return Medicine::create($attributes);
    }
}
