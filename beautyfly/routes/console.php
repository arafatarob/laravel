<?php

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\ServiceSession;
use App\Models\User;
use App\Notifications\BeautyFlyMail;
use App\Services\BeautyFlyNotificationService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('beautyfly:make-admin', function () {
    $name = $this->ask('Admin name');
    $email = $this->ask('Admin email');

    if (! is_string($name) || trim($name) === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('A name and valid email are required.');

        return 1;
    }

    if (User::query()->where('email', $email)->exists()) {
        $this->error('That email already belongs to an account.');

        return 1;
    }

    $password = $this->secret('Password (minimum 12 characters)');
    $confirmation = $this->secret('Confirm password');

    if (! is_string($password) || strlen($password) < 12 || $password !== $confirmation) {
        $this->error('Passwords must match and be at least 12 characters.');

        return 1;
    }

    $admin = User::create([
        'name' => trim($name),
        'email' => mb_strtolower($email),
        'password' => Hash::make($password),
        'role' => 'admin',
        'is_active' => true,
        'permissions' => [],
    ]);

    AuditLog::create([
        'action' => 'admin_created_cli',
        'subject_type' => User::class,
        'subject_id' => $admin->id,
        'new_values' => $admin->only(['name', 'email', 'role']),
        'created_at' => now(),
    ]);

    $this->info('Admin account created.');

    return 0;
})->purpose('Create the first BeautyFly administrator interactively');

Artisan::command('beautyfly:change-admin-password', function () {
    $email = $this->ask('Admin email');
    $admin = User::query()->where('email', mb_strtolower((string) $email))->where('role', 'admin')->first();

    if (! $admin) {
        $this->error('No administrator account was found for that email.');

        return 1;
    }

    $password = $this->secret('New password (minimum 12 characters)');
    $confirmation = $this->secret('Confirm new password');

    if (! is_string($password) || strlen($password) < 12 || $password !== $confirmation) {
        $this->error('Passwords must match and be at least 12 characters.');

        return 1;
    }

    $admin->update(['password' => $password]);
    AuditLog::create([
        'user_id' => $admin->id,
        'action' => 'admin_password_changed_cli',
        'subject_type' => User::class,
        'subject_id' => $admin->id,
        'created_at' => now(),
    ]);
    $this->info('Administrator password updated.');

    return 0;
})->purpose('Change an administrator password securely in the terminal');

Artisan::command('beautyfly:dispatch-reminders', function (BeautyFlyNotificationService $notifications) {
    $now = now(config('app.timezone'));
    $minuteLater = $now->copy()->addMinute();
    $tomorrow = $now->copy()->addDay();
    $tomorrowMinuteLater = $tomorrow->copy()->addMinute();

    Booking::query()
        ->whereIn('status', ['pending', 'confirmed'])
        ->where('reminders_consent', true)
        ->whereBetween('starts_at', [$tomorrow, $tomorrowMinuteLater])
        ->with(['client', 'service'])
        ->get()
        ->each(fn (Booking $booking) => $notifications->queueBookingEvent($booking, 'reminder_24h'));

    Booking::query()
        ->whereIn('status', ['pending', 'confirmed'])
        ->where('reminders_consent', true)
        ->whereBetween('starts_at', [$now, $minuteLater])
        ->with(['client', 'service'])
        ->get()
        ->each(fn (Booking $booking) => $notifications->queueBookingEvent($booking, 'same_day_reminder'));

    ServiceSession::query()
        ->whereDate('next_due_on', $now->toDateString())
        ->whereRaw('session_number = (select max(s2.session_number) from service_sessions s2 where s2.client_id = service_sessions.client_id and s2.service_id = service_sessions.service_id)')
        ->with(['client', 'service'])
        ->get()
        ->each(fn (ServiceSession $session) => $notifications->queueSessionEvent($session, 'next_session_due'));

    if ($now->dayOfWeek === 1) {
        ServiceSession::query()
            ->whereDate('next_due_on', '<', $now->toDateString())
            ->whereRaw('session_number = (select max(s2.session_number) from service_sessions s2 where s2.client_id = service_sessions.client_id and s2.service_id = service_sessions.service_id)')
            ->with(['client', 'service'])
            ->get()
            ->each(fn (ServiceSession $session) => $notifications->queueSessionEvent($session, 'overdue_follow_up'));
    }

    $this->info('Due reminder notifications queued.');
})->purpose('Queue due BeautyFly booking and session reminders');

Artisan::command('beautyfly:notification-test {channel} {recipient}', function (string $channel, string $recipient) {
    if (! in_array($channel, ['email', 'sms', 'whatsapp'], true)) {
        $this->error('Channel must be email, sms, or whatsapp.');

        return 1;
    }

    $message = 'BeautyFly connection test · '.now()->toIso8601String();

    if ($channel === 'email') {
        Notification::route('mail', $recipient)
            ->notify(new BeautyFlyMail('test', $message));
    } elseif ($channel === 'sms' && config('services.beautyfly.sms_driver') === 'log') {
        Log::info('BeautyFly test SMS (log driver)', ['to' => $recipient, 'message' => $message]);
    } elseif ($channel === 'whatsapp' && config('services.beautyfly.whatsapp_driver') === 'log') {
        Log::info('BeautyFly test WhatsApp (log driver)', ['to' => $recipient, 'message' => $message]);
    } else {
        $this->error("No live {$channel} driver is configured.");

        return 1;
    }

    $this->info("Test {$channel} message accepted by the configured driver.");

    return 0;
})->purpose('Send a test email, SMS, or WhatsApp message');
