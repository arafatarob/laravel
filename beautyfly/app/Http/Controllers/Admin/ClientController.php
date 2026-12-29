<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $clients = Client::query()
            ->when($request->query('q'), function ($query, $term): void {
                $query->where(function ($subquery) use ($term): void {
                    $subquery->where('name', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('admin.clients.index', compact('clients'));
    }

    public function show(Client $client): View
    {
        return view('admin.clients.show', [
            'client' => $client,
            'bookings' => $client->bookings()->with('service')->latest('starts_at')->paginate(15),
            'sessions' => $client->serviceSessions()->with('service')->orderByDesc('completed_at')->get(),
        ]);
    }

    public function update(Request $request, Client $client, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(?:\\+?88)?01[3-9]\\d{8}$/', 'unique:clients,phone,'.$client->id],
            'whatsapp_phone' => ['nullable', 'string', 'max:20', 'regex:/^(?:\\+?88)?01[3-9]\\d{8}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $old = $client->only(array_keys($data));
        $client->update($data);
        $audit->record('client_updated', $client, $old, $client->only(array_keys($data)));

        return back()->with('status', 'ক্লায়েন্টের তথ্য আপডেট হয়েছে।');
    }

    public function export(AuditLogger $audit): Response
    {
        $audit->record('client_exported');
        $csv = fopen('php://temp', 'r+');
        fputcsv($csv, ['name', 'phone', 'whatsapp', 'email', 'created_at']);
        Client::query()->orderBy('name')->chunk(500, function ($clients) use ($csv): void {
            foreach ($clients as $client) {
                fputcsv($csv, [$client->name, $client->phone, $client->whatsapp_phone, $client->email, $client->created_at?->toIso8601String()]);
            }
        });
        rewind($csv);
        $contents = stream_get_contents($csv);
        fclose($csv);

        return response($contents, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="beautyfly-clients.csv"',
        ]);
    }
}
