<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Service;
use App\Services\AuditLogger;
use App\Services\SessionTracker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function create(): View
    {
        return view('admin.sessions.create', [
            'clients' => Client::query()->orderBy('name')->get(),
            'services' => Service::query()->whereNotNull('recommended_sessions')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, SessionTracker $tracker, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'service_id' => ['required', 'exists:services,id'],
            'completed_at' => ['required', 'date', 'before_or_equal:today'],
            'gap_override' => ['nullable', 'integer', 'min:1', 'max:365'],
            'gap_override_reason' => ['nullable', 'string', 'max:255'],
        ]);
        $session = $tracker->recordPreviousSession(
            (int) $data['client_id'],
            (int) $data['service_id'],
            $data['completed_at'],
            isset($data['gap_override']) ? (int) $data['gap_override'] : null,
            $data['gap_override_reason'] ?? null,
            $request->user()->id,
        );
        $audit->record('previous_session_added', $session, null, $session->getAttributes());

        return redirect()->route('admin.clients.show', $session->client_id)->with('status', 'পূর্ববর্তী সেশন যোগ হয়েছে।');
    }
}
