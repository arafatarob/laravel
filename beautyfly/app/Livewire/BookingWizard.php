<?php

namespace App\Livewire;

use App\Models\Service;
use App\Services\BookingService;
use App\Services\ClientOtpService;
use App\Support\BangladeshPhone;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class BookingWizard extends Component
{
    public int $step = 1;

    public string $category = '';

    public string $serviceId = '';

    public string $date = '';

    public string $time = '';

    #[Locked]
    public string $selectedDate = '';

    #[Locked]
    public string $selectedTime = '';

    public string $clientName = '';

    public string $phone = '';

    public string $whatsappPhone = '';

    public string $email = '';

    public string $clientNote = '';

    public string $remindersConsent = '';

    public string $otp = '';

    public bool $otpSent = false;

    public bool $otpVerified = false;

    public string $honeypot = '';

    public ?string $bookingCode = null;

    public function mount(): void
    {
        $slug = request()->query('service');
        if ($slug) {
            $service = Service::query()->where('slug', $slug)->where('is_active', true)->first();
            if ($service) {
                $this->category = $service->category;
                $this->serviceId = (string) $service->id;
            }
        }
    }

    public function updatedCategory(): void
    {
        $this->serviceId = '';
        $this->clearSelectedSlot();
    }

    public function updatedPhone(): void
    {
        $this->otp = '';
        $this->otpSent = false;
        $this->otpVerified = false;
        if (request()->hasSession()) {
            request()->session()->forget(['verified_history_phone', 'verified_history_expires_at']);
        }
    }

    public function continueToDate(): void
    {
        $this->validate([
            'category' => ['required', 'in:Parlour,Laser,Aesthetic'],
            'serviceId' => ['required', 'exists:services,id'],
        ]);

        if ($this->service()->category !== $this->category || ! $this->service()->is_active) {
            throw ValidationException::withMessages(['serviceId' => 'এই সেবাটি বর্তমানে বুক করা যাচ্ছে না।']);
        }

        $this->step = 2;
    }

    public function continueToClient(): void
    {
        $this->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
        ], [
            'date.date_format' => 'তারিখটি ক্যালেন্ডার থেকে আবার নির্বাচন করুন।',
            'date.after_or_equal' => 'অতীতের তারিখে বুকিং করা যাবে না।',
        ]);

        if (! in_array($this->time, app(BookingService::class)->availableSlots($this->service(), $this->date), true)) {
            throw ValidationException::withMessages(['time' => 'এই সময়টি আর খালি নেই। অন্য সময় বেছে নিন।']);
        }

        $this->selectedDate = $this->date;
        $this->selectedTime = $this->time;
        $this->step = 3;
    }

    public function requestHistoryOtp(ClientOtpService $otpService): void
    {
        $this->validate(['phone' => ['required', 'regex:/^(?:\\+?88)?01[3-9]\\d{8}$/']]);
        $otpService->issue($this->phone);
        $this->otpSent = true;
        $this->otpVerified = false;
        $this->resetValidation('otp');
    }

    public function verifyHistoryOtp(ClientOtpService $otpService): void
    {
        $this->validate(['otp' => ['required', 'digits:6']]);

        if (! $otpService->verify($this->phone, $this->otp)) {
            throw ValidationException::withMessages(['otp' => 'কোডটি ভুল অথবা মেয়াদ শেষ হয়েছে।']);
        }

        $this->otpVerified = true;
        $this->resetValidation('otp');
    }

    public function continueToReview(): void
    {
        $this->validate([
            'clientName' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'regex:/^(?:\\+?88)?01[3-9]\\d{8}$/'],
            'whatsappPhone' => ['nullable', 'regex:/^(?:\\+?88)?01[3-9]\\d{8}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'clientNote' => ['nullable', 'string', 'max:2000'],
            'remindersConsent' => ['required', 'in:0,1'],
            'honeypot' => ['prohibited'],
        ]);

        $this->step = 4;
    }

    public function backToClient(): void
    {
        $this->step = 3;
    }

    public function backToDate(): void
    {
        $this->clearSelectedSlot();
        $this->step = 2;
    }

    public function confirmBooking(BookingService $bookings): void
    {
        if ($this->bookingCode) {
            return;
        }

        $this->validate([
            'serviceId' => ['required', 'exists:services,id'],
            'selectedDate' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'selectedTime' => ['required', 'date_format:H:i'],
            'clientName' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'regex:/^(?:\\+?88)?01[3-9]\\d{8}$/'],
            'whatsappPhone' => ['nullable', 'regex:/^(?:\\+?88)?01[3-9]\\d{8}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'clientNote' => ['nullable', 'string', 'max:2000'],
            'remindersConsent' => ['required', 'in:0,1'],
            'honeypot' => ['prohibited'],
        ], [
            'selectedDate.date_format' => 'তারিখটি ক্যালেন্ডার থেকে আবার নির্বাচন করুন।',
            'selectedDate.after_or_equal' => 'অতীতের তারিখে বুকিং করা যাবে না।',
        ]);
        $key = 'booking:'.hash('sha256', request()->ip().'|'.BangladeshPhone::normalize($this->phone));
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['booking' => 'অনেকবার বুকিংয়ের চেষ্টা হয়েছে। এক ঘণ্টা পরে আবার চেষ্টা করুন।']);
        }

        RateLimiter::hit($key, 3600);
        $booking = $bookings->create([
            'service_id' => (int) $this->serviceId,
            'date' => $this->selectedDate,
            'time' => $this->selectedTime,
            'name' => $this->clientName,
            'phone' => $this->phone,
            'whatsapp_phone' => $this->whatsappPhone ?: null,
            'email' => $this->email ?: null,
            'client_note' => $this->clientNote ?: null,
            'reminders_consent' => $this->remindersConsent === '1',
        ]);

        $this->bookingCode = $booking->booking_code;
        $this->step = 4;
    }

    public function history(ClientOtpService $otpService): array
    {
        if (! $this->serviceId || ! BangladeshPhone::isValid($this->phone)) {
            return ['verified' => false, 'session' => null, 'next_number' => null];
        }

        return $otpService->historyFor($this->phone, (int) $this->serviceId);
    }

    public function render(): View
    {
        $services = Service::query()
            ->where('is_active', true)
            ->when($this->category, fn ($query) => $query->where('category', $this->category))
            ->orderBy('name')
            ->get();
        $availableTimes = $this->serviceId && $this->date
            ? app(BookingService::class)->availableSlots($this->service(), $this->date)
            : [];

        return view('livewire.booking-wizard', [
            'services' => $services,
            'availableTimes' => $availableTimes,
            'selectedService' => $this->serviceId ? $this->service() : null,
            'history' => $this->serviceId ? $this->history(app(ClientOtpService::class)) : null,
        ]);
    }

    private function service(): Service
    {
        return Service::query()->findOrFail($this->serviceId);
    }

    private function clearSelectedSlot(): void
    {
        $this->selectedDate = '';
        $this->selectedTime = '';
    }
}
