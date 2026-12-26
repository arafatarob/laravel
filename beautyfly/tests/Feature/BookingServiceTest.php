<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Services\BookingService;
use App\Services\SessionTracker;
use Database\Seeders\BeautyFlySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BookingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-12-26 08:00:00', 'Asia/Dhaka'));
        $this->seed(BeautyFlySeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_a_slot_cannot_be_booked_twice_even_for_different_services(): void
    {
        $bookingService = app(BookingService::class);
        $date = now('Asia/Dhaka')->addDay()->toDateString();
        $firstService = Service::query()->where('slug', 'upper-lip-hair-removal')->firstOrFail();
        $secondService = Service::query()->where('slug', 'full-face-hair-removal')->firstOrFail();

        $bookingService->create($this->data($firstService->id, $date));

        $this->expectException(ValidationException::class);
        $bookingService->create($this->data($secondService->id, $date));
    }

    public function test_only_completed_sessions_increment_the_session_number_and_set_the_next_due_date(): void
    {
        $service = Service::query()->where('slug', 'upper-lip-hair-removal')->firstOrFail();
        $booking = app(BookingService::class)->create($this->data($service->id, now('Asia/Dhaka')->addDay()->toDateString()));

        $session = app(SessionTracker::class)->completeBooking($booking);

        $this->assertSame(1, $session->session_number);
        $this->assertSame('2027-01-25', $session->next_due_on->toDateString());
        $this->assertSame('completed', $booking->fresh()->status);
        $this->assertSame(1, $booking->fresh()->session_number);
    }

    public function test_rescheduling_respects_service_duration_and_slot_capacity(): void
    {
        $service = Service::query()->where('slug', 'facial')->firstOrFail();
        $bookingService = app(BookingService::class);
        $date = now('Asia/Dhaka')->addDay()->toDateString();
        $booking = $bookingService->create($this->data($service->id, $date));
        $other = $bookingService->create(array_merge($this->data($service->id, $date), [
            'time' => '12:00',
            'phone' => '01812345678',
        ]));

        $this->expectException(ValidationException::class);
        $bookingService->reschedule($other, $date, '10:30');
    }

    public function test_invalid_date_is_rejected_before_carbon_parsing(): void
    {
        $service = Service::query()->where('slug', 'facial')->firstOrFail();

        try {
            app(BookingService::class)->create($this->data($service->id, '26-12-2026'));
            $this->fail('An invalid booking date should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('date', $exception->errors());
        }

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_invalid_date_returns_no_available_slots_without_throwing(): void
    {
        $service = Service::query()->where('slug', 'facial')->firstOrFail();
        $bookingService = app(BookingService::class);

        $this->assertSame([], $bookingService->availableSlots($service, '26-12-2026'));
        $this->assertSame([], $bookingService->availableSlots($service, '2026-02-30'));
    }

    private function data(int $serviceId, string $date): array
    {
        return [
            'service_id' => $serviceId,
            'date' => $date,
            'time' => '10:00',
            'name' => 'Test Client',
            'phone' => '01712345678',
            'whatsapp_phone' => null,
            'email' => null,
            'client_note' => null,
            'reminders_consent' => false,
        ];
    }
}
