<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BusinessHour;
use App\Models\Client;
use App\Models\Holiday;
use App\Models\Service;
use App\Support\BangladeshPhone;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function availableSlots(Service $service, string $date): array
    {
        $day = $this->parseDate($date);
        if (! $day) {
            return [];
        }

        $day->startOfDay();
        if ($day->lt(Carbon::today(config('app.timezone')))) {
            return [];
        }

        $hours = BusinessHour::query()->where('day_of_week', $day->dayOfWeek)->first();
        if (! $hours || $hours->is_closed || ! $hours->opens_at || ! $hours->closes_at) {
            return [];
        }

        if (Holiday::query()->whereDate('holiday_date', $day)->exists()) {
            return [];
        }

        $opening = $day->copy()->setTimeFromTimeString($hours->opens_at);
        $closing = $day->copy()->setTimeFromTimeString($hours->closes_at);
        $slots = [];

        for ($start = $opening->copy(); $start->copy()->addMinutes($service->duration_minutes)->lte($closing); $start->addMinutes($hours->slot_minutes)) {
            if ($start->lte(now(config('app.timezone')))) {
                continue;
            }

            $end = $start->copy()->addMinutes($service->duration_minutes);
            $occupied = Booking::query()
                ->where('starts_at', '<', $end)
                ->where('ends_at', '>', $start)
                ->whereNotIn('status', [BookingStatus::Cancelled->value, BookingStatus::NoShow->value])
                ->count();

            if ($occupied < $hours->capacity_per_slot) {
                $slots[] = $start->format('H:i');
            }
        }

        return $slots;
    }

    public function create(array $data, ?int $createdBy = null): Booking
    {
        Validator::make($data, [
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
        ], [
            'date.date_format' => 'তারিখটি সঠিক ফরম্যাটে নির্বাচন করুন।',
            'time.date_format' => 'সময়টি সঠিক ফরম্যাটে নির্বাচন করুন।',
        ])->validate();

        $service = Service::query()->where('is_active', true)->findOrFail($data['service_id']);
        $date = Carbon::createFromFormat('!Y-m-d', $data['date'], config('app.timezone'));
        $time = Carbon::createFromFormat('!H:i', $data['time'], config('app.timezone'));
        $start = $date->copy()->setTime($time->hour, $time->minute);
        $end = $start->copy()->addMinutes($service->duration_minutes);

        $booking = DB::transaction(function () use ($data, $service, $start, $end, $createdBy): Booking {
            if (! $this->isWithinOpeningHours($start, $end)) {
                throw ValidationException::withMessages(['time' => 'এই সময়ে বুকিং নেওয়া সম্ভব নয়।']);
            }

            DB::table('booking_day_locks')->insertOrIgnore([
                'booking_date' => $start->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            if (! DB::table('booking_day_locks')->where('booking_date', $start->toDateString())->lockForUpdate()->first()) {
                throw new \RuntimeException('Booking day lock could not be acquired.');
            }

            $hours = BusinessHour::query()->where('day_of_week', $start->dayOfWeek)->firstOrFail();
            $overlapping = Booking::query()
                ->where('starts_at', '<', $end)
                ->where('ends_at', '>', $start)
                ->whereNotIn('status', [BookingStatus::Cancelled->value, BookingStatus::NoShow->value])
                ->lockForUpdate()
                ->get();

            if ($overlapping->count() >= $hours->capacity_per_slot) {
                throw ValidationException::withMessages(['time' => 'এই সময়টি ইতিমধ্যে বুক হয়ে গেছে। অন্য সময় বেছে নিন।']);
            }

            $phone = BangladeshPhone::normalize($data['phone']);
            $client = Client::query()->firstOrNew(['phone' => $phone]);
            $client->fill([
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'whatsapp_phone' => isset($data['whatsapp_phone']) ? BangladeshPhone::normalize($data['whatsapp_phone']) : null,
            ]);
            $client->save();

            $booking = Booking::create([
                'booking_code' => $this->bookingCode(),
                'client_id' => $client->id,
                'service_id' => $service->id,
                'starts_at' => $start,
                'ends_at' => $end,
                'status' => BookingStatus::Pending->value,
                'client_note' => $data['client_note'] ?? null,
                'reminders_consent' => (bool) $data['reminders_consent'],
                'created_by' => $createdBy,
            ]);

            app(AuditLogger::class)->record('booking_created', $booking, null, [
                'booking_code' => $booking->booking_code,
                'service_id' => $service->id,
                'starts_at' => $start->toIso8601String(),
                'status' => $booking->status,
            ]);

            return $booking->load(['service', 'client']);
        }, attempts: 3);

        app(BeautyFlyNotificationService::class)->queueBookingEvent($booking, 'booking_confirmation');

        return $booking;
    }

    public function reschedule(Booking $booking, string $date, string $time): Booking
    {
        $start = Carbon::createFromFormat('!Y-m-d H:i', "{$date} {$time}", config('app.timezone'));
        $previousDate = $booking->starts_at->toDateString();

        return DB::transaction(function () use ($booking, $start, $previousDate): Booking {
            $dates = collect([$previousDate, $start->toDateString()])->unique()->sort()->values();
            foreach ($dates as $date) {
                DB::table('booking_day_locks')->insertOrIgnore([
                    'booking_date' => $date,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                if (! DB::table('booking_day_locks')->where('booking_date', $date)->lockForUpdate()->first()) {
                    throw new \RuntimeException('Booking day lock could not be acquired.');
                }
            }

            $locked = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            if ($locked->starts_at->toDateString() !== $previousDate) {
                throw ValidationException::withMessages(['time' => 'বুকিংটি অন্য কেউ পরিবর্তন করেছেন। পৃষ্ঠাটি রিফ্রেশ করে আবার চেষ্টা করুন।']);
            }

            if (! $locked->isActiveForCapacity() || $locked->status === BookingStatus::Completed->value) {
                throw ValidationException::withMessages(['time' => 'এই বুকিংটি পুনর্নির্ধারণ করা যাচ্ছে না।']);
            }

            $end = $start->copy()->addMinutes($locked->service->duration_minutes);
            if (! $this->isWithinOpeningHours($start, $end)) {
                throw ValidationException::withMessages(['time' => 'এই সময়ে বুকিং নেওয়া সম্ভব নয়।']);
            }

            $hours = BusinessHour::query()->where('day_of_week', $start->dayOfWeek)->firstOrFail();
            $occupied = Booking::query()
                ->whereKeyNot($locked->id)
                ->where('starts_at', '<', $end)
                ->where('ends_at', '>', $start)
                ->whereNotIn('status', [BookingStatus::Cancelled->value, BookingStatus::NoShow->value])
                ->lockForUpdate()
                ->count();
            if ($occupied >= $hours->capacity_per_slot) {
                throw ValidationException::withMessages(['time' => 'এই সময়টি ইতিমধ্যে বুক হয়ে গেছে। অন্য সময় বেছে নিন।']);
            }

            $locked->update(['starts_at' => $start, 'ends_at' => $end]);

            return $locked->load(['client', 'service']);
        }, attempts: 3);
    }

    private function isWithinOpeningHours(Carbon $start, Carbon $end): bool
    {
        if ($start->lt(now(config('app.timezone'))) || Holiday::query()->whereDate('holiday_date', $start)->exists()) {
            return false;
        }

        $hours = BusinessHour::query()->where('day_of_week', $start->dayOfWeek)->first();
        if (! $hours || $hours->is_closed || ! $hours->opens_at || ! $hours->closes_at) {
            return false;
        }

        $opening = $start->copy()->setTimeFromTimeString($hours->opens_at);
        $closing = $start->copy()->setTimeFromTimeString($hours->closes_at);

        $offsetFromOpening = $opening->diffInMinutes($start);

        return $start->gte($opening)
            && $end->lte($closing)
            && $offsetFromOpening % $hours->slot_minutes === 0;
    }

    private function bookingCode(): string
    {
        do {
            $code = 'BF-'.strtoupper(Str::random(8));
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }

    private function parseDate(string $date): ?Carbon
    {
        if (! preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $date)) {
            return null;
        }

        [$year, $month, $day] = array_map('intval', explode('-', $date));
        if (! checkdate($month, $day, $year)) {
            return null;
        }

        return Carbon::createFromFormat('!Y-m-d', $date, config('app.timezone'));
    }
}
