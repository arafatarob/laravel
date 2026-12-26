<?php

namespace Tests\Feature;

use App\Livewire\BookingWizard;
use App\Models\Booking;
use App\Models\Service;
use Database\Seeders\BeautyFlySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class BookingWizardTest extends TestCase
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

    public function test_guest_can_complete_exactly_four_booking_steps(): void
    {
        $service = Service::query()->where('slug', 'facial')->firstOrFail();

        $wizard = Livewire::test(BookingWizard::class)
            ->set('category', 'Parlour')
            ->set('serviceId', (string) $service->id)
            ->call('continueToDate')
            ->assertSet('step', 2)
            ->set('date', '2026-12-27')
            ->set('time', '10:00')
            ->call('continueToClient')
            ->assertSet('step', 3)
            ->assertSet('selectedDate', '2026-12-27')
            ->assertSet('selectedTime', '10:00')
            ->set('date', '')
            ->set('clientName', 'Beauty Client')
            ->set('phone', '01712345678')
            ->set('email', 'client@example.com')
            ->set('remindersConsent', '0')
            ->call('continueToReview')
            ->assertSet('step', 4)
            ->call('confirmBooking')
            ->assertSet('step', 4)
            ->assertSee('আপনার বুকিং অনুরোধ পেয়েছি');

        $this->assertMatchesRegularExpression('/^BF-[A-Z0-9]{8}$/', $wizard->get('bookingCode'));
        $this->assertDatabaseCount('bookings', 1);
        $this->assertSame('pending', Booking::query()->firstOrFail()->status);
        $this->assertSame('2026-12-27 10:00:00', Booking::query()->firstOrFail()->starts_at->format('Y-m-d H:i:s'));
    }

    public function test_confirm_revalidates_booking_date_before_creating_booking(): void
    {
        $service = Service::query()->where('slug', 'facial')->firstOrFail();

        Livewire::test(BookingWizard::class)
            ->set('serviceId', (string) $service->id)
            ->set('date', '26-12-2026')
            ->set('time', '10:00')
            ->set('clientName', 'Beauty Client')
            ->set('phone', '01712345678')
            ->set('remindersConsent', '0')
            ->call('confirmBooking')
            ->assertHasErrors(['selectedDate' => 'required']);

        $this->assertDatabaseCount('bookings', 0);
    }
}
