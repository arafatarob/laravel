<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\AuditLogger;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(): View
    {
        return view('admin.audit.index', ['logs' => AuditLog::query()->with('user')->latest('created_at')->paginate(50)]);
    }

    public function export(AuditLogger $audit): Response
    {
        $audit->record('audit_log_exported');
        $rows = AuditLog::query()->with('user')->latest('created_at')->get();
        $csv = fopen('php://temp', 'r+');
        fputcsv($csv, ['time', 'user', 'action', 'subject', 'subject_id', 'ip', 'old_values', 'new_values']);

        foreach ($rows as $row) {
            fputcsv($csv, [
                $row->created_at?->toIso8601String(),
                $row->user?->email,
                $row->action,
                $row->subject_type,
                $row->subject_id,
                $row->ip_address,
                json_encode($row->old_values, JSON_UNESCAPED_UNICODE),
                json_encode($row->new_values, JSON_UNESCAPED_UNICODE),
            ]);
        }

        rewind($csv);
        $contents = stream_get_contents($csv);
        fclose($csv);

        return response($contents, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="beautyfly-audit.csv"',
        ]);
    }
}
