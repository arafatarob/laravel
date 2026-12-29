<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = isset($filters['from']) ? Carbon::parse($filters['from'])->startOfDay() : today()->startOfMonth();
        $to = isset($filters['to']) ? Carbon::parse($filters['to'])->endOfDay() : now()->endOfDay();
        abort_if($from->gt($to), 422, 'The start date must be before the end date.');

        $isSuperAdmin = $request->user()->hasRole('Super Admin');
        $branchId = $request->user()->branch_id;
        $sales = Sale::query()->with('user')
            ->when(! $isSuperAdmin, fn ($query) => $query->where('branch_id', $branchId))
            ->whereBetween('created_at', [$from, $to])
            ->orderByDesc('created_at')->paginate(30)->withQueryString();
        $totals = Sale::query()->when(! $isSuperAdmin, fn ($query) => $query->where('branch_id', $branchId))
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('COUNT(*) as count, SUM(grand_total) as revenue, SUM(discount) as discounts')
            ->first();

        return view('admin.reports.index', compact('sales', 'totals', 'from', 'to'));
    }
}
