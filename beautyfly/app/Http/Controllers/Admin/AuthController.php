<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('admin.auth.login');
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $key = mb_strtolower($credentials['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $audit->record('login_throttled');
            throw ValidationException::withMessages([
                'email' => 'অনেকবার চেষ্টা হয়েছে। কিছুক্ষণ পরে আবার চেষ্টা করুন।',
            ]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember')) || ! Auth::user()?->is_active) {
            Auth::logout();
            RateLimiter::hit($key, 60);
            $audit->record('login_failed');

            throw ValidationException::withMessages([
                'email' => 'ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।',
            ]);
        }

        $user = Auth::user();
        if (! $user->isAdmin() && ! collect(['bookings', 'clients', 'sessions'])->contains(fn (string $permission): bool => $user->hasPermission($permission))) {
            Auth::logout();
            $audit->record('login_failed');

            throw ValidationException::withMessages([
                'email' => 'এই অ্যাকাউন্টে কোনো সক্রিয় অনুমতি নেই।',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $audit->record('login_succeeded', $user);

        $destination = $user->isAdmin()
            ? route('admin.dashboard')
            : route('admin.'.($user->hasPermission('bookings') ? 'bookings.index' : ($user->hasPermission('clients') ? 'clients.index' : 'sessions.create')));

        return redirect()->intended($destination);
    }

    public function destroy(Request $request, AuditLogger $audit): RedirectResponse
    {
        $audit->record('logout', $request->user());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
