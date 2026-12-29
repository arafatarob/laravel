<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\Shift;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $isSuperAdmin = $user->hasRole('Super Admin');
        $branchId = $isSuperAdmin ? null : $user->branch_id;
        $stockBatches = Batch::query()->where('stock_qty', '>', 0)
            ->where('expiry_date', '>', today())
            ->where('is_quarantined', false)
            ->when(! $isSuperAdmin, fn ($query) => $query->where('branch_id', $branchId));
        $todaySales = Sale::query()->whereDate('created_at', today())
            ->when(! $isSuperAdmin, fn ($query) => $query->where('branch_id', $branchId));
        $metrics = [
            'sales_today' => (float) (clone $todaySales)->sum('grand_total'),
            'transactions_today' => (clone $todaySales)->count(),
            'low_stock' => Medicine::query()->where('is_active', true)
                ->withSum(['batches as stock_total' => fn ($query) => $query
                    ->where('expiry_date', '>', today())->where('is_quarantined', false)
                    ->when(! $isSuperAdmin, fn ($query) => $query->where('branch_id', $branchId))], 'stock_qty')
                ->get()->filter(fn (Medicine $medicine) => (float) $medicine->stock_total <= $medicine->reorder_level)->count(),
            'open_shifts' => Shift::query()->whereNull('closed_at')
                ->when(! $isSuperAdmin, fn ($query) => $query->where('branch_id', $branchId))->count(),
            'active_medicines' => Medicine::query()->where('is_active', true)->count(),
            'inventory_units' => (float) (clone $stockBatches)->sum('stock_qty'),
            'expiring_30' => (clone $stockBatches)->where('expiry_date', '<=', today()->addDays(30))->count(),
            'expiring_60' => (clone $stockBatches)->where('expiry_date', '<=', today()->addDays(60))->count(),
            'expiring_90' => (clone $stockBatches)->where('expiry_date', '<=', today()->addDays(90))->count(),
            'pending_staff' => User::query()->where('status', 'pending')
                ->when(! $isSuperAdmin, fn ($query) => $query->where('branch_id', $branchId))->count(),
        ];

        $recentSales = Sale::query()->with('user')->when(! $isSuperAdmin, fn ($query) => $query->where('branch_id', $branchId))
            ->latest('created_at')->limit(8)->get();

        return view('admin.dashboard', compact('metrics', 'recentSales'));
    }
}
