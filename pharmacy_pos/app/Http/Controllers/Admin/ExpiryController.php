<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Batch;
use Illuminate\Http\Request;

class ExpiryController extends Controller
{
    public function index(Request $request)
    {
        $days = (int) $request->query('days', 90);
        abort_unless(in_array($days, [30, 60, 90], true), 422);

        $batches = Batch::query()->with('medicine')
            ->where('stock_qty', '>', 0)
            ->where('expiry_date', '<=', today()->addDays($days))
            ->when(! $request->user()->hasRole('Super Admin'), fn ($query) => $query->where('branch_id', $request->user()->branch_id))
            ->orderBy('expiry_date')->paginate(30)->withQueryString();

        return view('admin.expiry.index', compact('batches', 'days'));
    }

    public function quarantine(Batch $batch)
    {
        if (! request()->user()->hasRole('Super Admin')) {
            abort_unless($batch->branch_id === request()->user()->branch_id, 404);
        }
        abort_if($batch->is_quarantined, 422, 'This batch is already quarantined.');
        $batch->update(['is_quarantined' => true]);
        AuditLog::create([
            'user_id' => request()->user()->id,
            'action' => 'stock.batch_quarantined',
            'auditable_type' => Batch::class,
            'auditable_id' => $batch->id,
            'metadata' => ['quantity' => (float) $batch->stock_qty, 'batch_no' => $batch->batch_no],
            'ip_address' => request()->ip(),
        ]);

        return back()->with('status', 'Batch moved to billing quarantine.');
    }
}
