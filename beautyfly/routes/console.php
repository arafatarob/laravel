<?php

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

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
