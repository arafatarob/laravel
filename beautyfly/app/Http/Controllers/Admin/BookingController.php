<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\AuditLogger;
use App\Services\SessionTracker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::query()
            ->with(['client', 'service'])
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->orderByDesc('starts_at')
            ->paginate(30)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking): View
    {
        return view('admin.bookings.show', ['booking' => $booking->load(['client', 'service', 'sessions'])]);
    }

    public function updateStatus(
        Request $request,
        Booking $booking,
        SessionTracker $sessions,
        AuditLogger $audit,
    ): RedirectResponse {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled,no-show'],
        ]);
        $old = $booking->only(['status', 'session_number']);

        if ($data['status'] === BookingStatus::Completed->value) {
            $sessions->completeBooking($booking, $request->user()->id);
            $booking->refresh();
        } else {
            $booking->update(['status' => $data['status']]);
        }

        $audit->record('booking_status_updated', $booking, $old, $booking->only(['status', 'session_number']));

        return back()->with('status', 'বুকিংয়ের অবস্থা আপডেট হয়েছে।');
    }

    public function export(AuditLogger $audit): Response
    {
        $audit->record('booking_exported');
        $csv = fopen('php://temp', 'r+');
        fputcsv($csv, ['booking_id', 'client', 'phone', 'service', 'start', 'status']);

        Booking::query()->with(['client', 'service'])->orderByDesc('starts_at')->chunk(500, function ($bookings) use ($csv): void {
            foreach ($bookings as $booking) {
                fputcsv($csv, [
                    $booking->booking_code,
                    $booking->client->name,
                    $booking->client->phone,
                    $booking->service->name,
                    $booking->starts_at->toIso8601String(),
                    $booking->status,
                ]);
            }
        });

        rewind($csv);
        $contents = stream_get_contents($csv);
        fclose($csv);

        return response($contents, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="beautyfly-bookings.csv"',
        ]);
    }
}
