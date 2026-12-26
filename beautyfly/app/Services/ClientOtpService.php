<?php

namespace App\Services;

use App\Models\Client;
use App\Support\BangladeshPhone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ClientOtpService
{
    public function issue(string $rawPhone): void
    {
        $phone = BangladeshPhone::normalize($rawPhone);
        $key = 'history-otp:'.hash('sha256', $phone.'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($key, 3)) {
            throw ValidationException::withMessages(['otp' => 'অনেকবার কোড চাওয়া হয়েছে। পরে আবার চেষ্টা করুন।']);
        }

        if (config('services.beautyfly.sms_driver') !== 'log') {
            throw new RuntimeException('An SMS gateway driver is not configured. Set SMS_DRIVER=log until a provider is selected.');
        }

        RateLimiter::hit($key, 600);
        $code = (string) random_int(100000, 999999);
        DB::table('client_otp_codes')->insert([
            'phone' => $phone,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Log::info('BeautyFly history verification code (log driver)', [
            'to' => $phone,
            'code' => $code,
            'expires_at' => now()->addMinutes(10)->toIso8601String(),
        ]);
    }

    public function verify(string $rawPhone, string $code): bool
    {
        $phone = BangladeshPhone::normalize($rawPhone);

        return DB::transaction(function () use ($phone, $code): bool {
            $otp = DB::table('client_otp_codes')
                ->where('phone', $phone)
                ->whereNull('verified_at')
                ->where('expires_at', '>', now())
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (! $otp || $otp->attempts >= 5) {
                return false;
            }

            DB::table('client_otp_codes')->where('id', $otp->id)->increment('attempts');
            if (! Hash::check($code, $otp->code_hash)) {
                return false;
            }

            DB::table('client_otp_codes')->where('id', $otp->id)->update([
                'verified_at' => now(),
                'updated_at' => now(),
            ]);
            if (! request()->hasSession()) {
                throw new RuntimeException('A session is required to verify client history.');
            }

            request()->session()->put([
                'verified_history_phone' => $phone,
                'verified_history_expires_at' => now()->addMinutes(15)->timestamp,
            ]);

            return true;
        });
    }

    public function historyFor(string $rawPhone, int $serviceId): array
    {
        $phone = BangladeshPhone::normalize($rawPhone);
        $request = request();
        if (! $request->hasSession()) {
            return ['verified' => false, 'session' => null, 'next_number' => null];
        }

        if ($request->session()->get('verified_history_phone') !== $phone
            || $request->session()->get('verified_history_expires_at', 0) < now()->timestamp) {
            return ['verified' => false, 'session' => null, 'next_number' => null];
        }

        $client = Client::query()->where('phone', $phone)->first();
        if (! $client) {
            return ['verified' => true, 'session' => null, 'next_number' => 1];
        }

        $last = $client->serviceSessions()
            ->where('service_id', $serviceId)
            ->orderByDesc('session_number')
            ->first();

        return [
            'verified' => true,
            'session' => $last,
            'next_number' => ($last?->session_number ?? 0) + 1,
        ];
    }
}
