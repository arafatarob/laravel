<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Service;
use App\Models\ServiceSession;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SessionTracker
{
    public function completeBooking(Booking $booking, ?int $recordedBy = null): ServiceSession
    {
        return DB::transaction(function () use ($booking, $recordedBy): ServiceSession {
            $locked = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($locked->status === BookingStatus::Cancelled->value) {
                throw ValidationException::withMessages(['status' => 'Cancelled bookings cannot be completed.']);
            }

            $existing = ServiceSession::query()->where('booking_id', $locked->id)->first();
            if ($existing) {
                return $existing;
            }

            $previous = ServiceSession::query()
                ->where('client_id', $locked->client_id)
                ->where('service_id', $locked->service_id)
                ->lockForUpdate()
                ->orderByDesc('session_number')
                ->first();

            $number = ($previous?->session_number ?? 0) + 1;
            $gap = $locked->service->gapForSession($number);
            $completedAt = now();

            $session = ServiceSession::create([
                'client_id' => $locked->client_id,
                'service_id' => $locked->service_id,
                'booking_id' => $locked->id,
                'session_number' => $number,
                'completed_at' => $completedAt,
                'next_due_on' => $gap ? $completedAt->copy()->addDays($gap)->toDateString() : null,
                'gap_days_used' => $gap,
                'recorded_by' => $recordedBy,
            ]);

            $locked->update([
                'status' => BookingStatus::Completed->value,
                'session_number' => $number,
            ]);

            return $session;
        });
    }

    public function recordPreviousSession(
        int $clientId,
        int $serviceId,
        string $completedAt,
        ?int $gapOverride,
        ?string $overrideReason,
        int $recordedBy,
    ): ServiceSession {
        if ($gapOverride !== null && blank($overrideReason)) {
            throw ValidationException::withMessages([
                'gap_override_reason' => 'A reason is required when overriding the session gap.',
            ]);
        }

        return DB::transaction(function () use ($clientId, $serviceId, $completedAt, $gapOverride, $overrideReason, $recordedBy): ServiceSession {
            $service = Service::query()->findOrFail($serviceId);
            $last = ServiceSession::query()
                ->where('client_id', $clientId)
                ->where('service_id', $serviceId)
                ->lockForUpdate()
                ->orderByDesc('session_number')
                ->first();
            $number = ($last?->session_number ?? 0) + 1;
            $gap = $gapOverride ?? $service->gapForSession($number);
            $date = Carbon::parse($completedAt);

            return ServiceSession::create([
                'client_id' => $clientId,
                'service_id' => $serviceId,
                'session_number' => $number,
                'completed_at' => $date,
                'next_due_on' => $gap ? $date->copy()->addDays($gap)->toDateString() : null,
                'gap_days_used' => $gap,
                'gap_override_reason' => $gapOverride ? $overrideReason : null,
                'recorded_by' => $recordedBy,
            ]);
        });
    }
}
