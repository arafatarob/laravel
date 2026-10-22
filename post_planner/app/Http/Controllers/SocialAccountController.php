<?php

namespace App\Http\Controllers;

use App\Models\SocialAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SocialAccountController extends Controller
{
    public function index(Request $request): View
    {
        return view('social-accounts.index', [
            'accounts' => $request->user()->socialAccounts()->withCount([
                'schedules as pending_schedules_count' => fn ($query) => $query->whereIn('status', ['pending', 'queued', 'processing']),
            ])->latest()->get(),
            'providerSetup' => [
                'meta' => filled(config('services.meta.app_id')) && filled(config('services.meta.app_secret')),
                'tiktok' => filled(config('services.tiktok.client_key')) && filled(config('services.tiktok.client_secret')),
                'youtube' => filled(config('services.youtube.client_id')) && filled(config('services.youtube.client_secret')),
                'twitter' => filled(config('services.twitter.client_id')),
                'pinterest' => filled(config('services.pinterest.app_id')) && filled(config('services.pinterest.app_secret')),
            ],
        ]);
    }

    public function disconnect(Request $request, SocialAccount $socialAccount): RedirectResponse
    {
        abort_unless($socialAccount->user_id === $request->user()->id, 404);

        if ($socialAccount->schedules()->whereIn('status', ['pending', 'queued', 'processing'])->exists()) {
            return back()->withErrors([
                'account' => 'This account has scheduled posts. Reschedule or cancel them before disconnecting.',
            ]);
        }

        $socialAccount->forceFill([
            'status' => 'disconnected',
            'access_token' => null,
            'refresh_token' => null,
            'access_token_expires_at' => null,
            'refresh_token_expires_at' => null,
        ])->save();

        return back()->with('status', 'The social account has been disconnected.');
    }
}
