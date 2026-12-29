<?php

namespace Tests\Feature;

use App\Jobs\SendBeautyFlyMessage;
use App\Models\Booking;
use App\Models\Client;
use App\Models\NotificationLog;
use App\Models\Service;
use App\Models\ServiceSession;
use App\Services\BeautyFlyNotificationService;
use App\Services\ClientOtpService;
use Database\Seeders\BeautyFlySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NotificationReminderTest extends TestCase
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

    public function test_repeated_reminder_dispatch_creates_only_one_log_and_job_per_channel(): void
    {
        Bus::fake();
        $client = Client::create([
            'name' => 'Test Client',
            'phone' => '+8801712345678',
            'whatsapp_phone' => '+8801712345678',
            'email' => 'client@example.com',
        ]);
        $service = Service::query()->where('slug', 'facial')->firstOrFail();
        $booking = Booking::create([
            'booking_code' => 'BF-REMIND01',
            'client_id' => $client->id,
            'service_id' => $service->id,
            'starts_at' => now('Asia/Dhaka')->addDay(),
            'ends_at' => now('Asia/Dhaka')->addDay()->addMinutes($service->duration_minutes),
            'status' => 'confirmed',
            'reminders_consent' => true,
        ]);
        $notifications = app(BeautyFlyNotificationService::class);

        $notifications->queueBookingEvent($booking, 'reminder_24h');
        $notifications->queueBookingEvent($booking, 'reminder_24h');

        $this->assertDatabaseCount('notification_logs', 3);
        $this->assertSame(
            ['email', 'sms', 'whatsapp'],
            NotificationLog::query()->orderBy('channel')->pluck('channel')->all(),
        );
        Bus::assertDispatched(SendBeautyFlyMessage::class, 3);
    }

    public function test_client_history_is_hidden_until_the_phone_is_verified(): void
    {
        $client = Client::create([
            'name' => 'Private Client',
            'phone' => '+8801712345678',
        ]);
        $service = Service::query()->where('slug', 'upper-lip-hair-removal')->firstOrFail();

        request()->setLaravelSession(app('session.store'));
        $result = app(ClientOtpService::class)->historyFor($client->phone, $service->id);

        $this->assertFalse($result['verified']);
        $this->assertNull($result['session']);
    }

    public function test_session_reminders_are_not_queued_without_reminder_consent(): void
    {
        Bus::fake();
        $client = Client::create([
            'name' => 'No Consent Client',
            'phone' => '+8801712345678',
            'email' => 'client@example.com',
        ]);
        $service = Service::query()->where('slug', 'upper-lip-hair-removal')->firstOrFail();
        $booking = Booking::create([
            'booking_code' => 'BF-NOCONS01',
            'client_id' => $client->id,
            'service_id' => $service->id,
            'starts_at' => now('Asia/Dhaka')->subDays(30),
            'ends_at' => now('Asia/Dhaka')->subDays(30)->addMinutes($service->duration_minutes),
            'status' => 'completed',
            'reminders_consent' => false,
        ]);
        $session = ServiceSession::create([
            'client_id' => $client->id,
            'service_id' => $service->id,
            'booking_id' => $booking->id,
            'session_number' => 1,
            'completed_at' => now('Asia/Dhaka')->subDays(30),
            'next_due_on' => now('Asia/Dhaka')->toDateString(),
            'gap_days_used' => 30,
        ]);

        app(BeautyFlyNotificationService::class)->queueSessionEvent($session, 'next_session_due');

        $this->assertDatabaseCount('notification_logs', 0);
        Bus::assertNothingDispatched();
    }

    public function test_meta_whatsapp_driver_only_sends_the_approved_named_template(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://graph.facebook.com/*' => Http::response(['messages' => [['id' => 'test-message']]], 200),
        ]);
        config([
            'services.beautyfly.whatsapp_driver' => 'meta',
            'services.beautyfly.meta_whatsapp_token' => 'test-token',
            'services.beautyfly.meta_whatsapp_phone_number_id' => '1234567890',
            'services.beautyfly.meta_graph_version' => 'v23.0',
            'services.beautyfly.whatsapp_template_language' => 'bn',
            'services.beautyfly.whatsapp_template_parameter_format' => 'named',
            'services.beautyfly.whatsapp_templates.booking_confirmation' => 'booking_confirmation_bn',
        ]);
        $client = Client::create([
            'name' => 'Test Client',
            'phone' => '+8801712345678',
            'whatsapp_phone' => '+8801712345678',
        ]);
        $service = Service::query()->where('slug', 'facial')->firstOrFail();
        $booking = Booking::create([
            'booking_code' => 'BF-META0001',
            'client_id' => $client->id,
            'service_id' => $service->id,
            'starts_at' => now('Asia/Dhaka')->addDay()->setTime(12, 30),
            'ends_at' => now('Asia/Dhaka')->addDay()->setTime(13, 30),
            'status' => 'confirmed',
            'reminders_consent' => true,
        ]);
        $notification = NotificationLog::create([
            'dedupe_key' => 'meta-test',
            'booking_id' => $booking->id,
            'client_id' => $client->id,
            'event' => 'booking_confirmation',
            'channel' => 'whatsapp',
            'status' => 'pending',
        ]);

        app(BeautyFlyNotificationService::class)->send($notification);

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://graph.facebook.com/v23.0/1234567890/messages'
            && $request->hasHeader('Authorization', 'Bearer test-token')
            && $request->data()['type'] === 'template'
            && $request->data()['template']['name'] === 'booking_confirmation_bn'
            && $request->data()['template']['language']['code'] === 'bn'
            && $request->data()['template']['components'][0]['parameters'][0]['parameter_name'] === 'service');
    }
}
