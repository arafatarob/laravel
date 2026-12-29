<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBatchRequest;
use App\Models\AuditLog;
use App\Models\Batch;
use App\Models\Branch;
use App\Models\Medicine;
use App\Models\Supplier;
use App\Services\StockMovementService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BatchController extends Controller
{
    public function index()
    {
        $user = request()->user();
        abort_if(! $user->hasRole('Super Admin') && ! $user->branch_id, 403, 'Assign your account to a branch before managing stock.');
        $query = Batch::query()->with(['medicine', 'supplier', 'branch'])->latest('created_at');
        if (! $user->hasRole('Super Admin')) {
            $query->where('branch_id', $user->branch_id);
        }

        return view('admin.batches.index', [
            'batches' => $query->paginate(25),
            'medicines' => Medicine::query()->where('is_active', true)->orderBy('brand_name')->get(),
            'suppliers' => Supplier::query()->where('is_active', true)->orderBy('name')->get(),
            'branches' => Branch::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreBatchRequest $request, StockMovementService $stockMovements)
    {
        $data = $request->validated();
        abort_if(! $request->user()->hasRole('Super Admin') && ! $request->user()->branch_id, 403, 'Assign your account to a branch before receiving stock.');
        $branchId = $request->user()->hasRole('Super Admin')
            ? (int) $data['branch_id']
            : $request->user()->branch_id;
        abort_if(! $branchId, 422, 'Assign your account to a branch before receiving stock.');

        $batch = DB::transaction(function () use ($data, $branchId, $request, $stockMovements) {
            $duplicate = Batch::query()
                ->where('branch_id', $branchId)
                ->where('medicine_id', $data['medicine_id'])
                ->where('batch_no', $data['batch_no'])
                ->exists();
            if ($duplicate) {
                throw ValidationException::withMessages(['batch_no' => ['This batch is already registered for this branch and medicine.']]);
            }

            $batch = Batch::create(array_merge($data, ['branch_id' => $branchId]));
            $stockMovements->record($batch, 'purchase', (float) $batch->stock_qty, $request->user(), $batch->batch_no, 'Initial stock received');
            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'stock.batch_received',
                'auditable_type' => Batch::class,
                'auditable_id' => $batch->id,
                'metadata' => ['branch_id' => $branchId, 'quantity' => (float) $batch->stock_qty],
                'ip_address' => $request->ip(),
            ]);

            return $batch;
        });

        return back()->with('status', "Batch {$batch->batch_no} received into stock.");
    }
}
