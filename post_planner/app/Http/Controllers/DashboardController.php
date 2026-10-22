<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'accounts' => $user->socialAccounts()->latest()->get(),
            'posts' => $user->posts()->with(['schedules.socialAccount', 'media'])->latest()->limit(10)->get(),
            'counts' => [
                'accounts' => $user->socialAccounts()->where('status', 'connected')->count(),
                'scheduled' => $user->posts()->where('status', 'scheduled')->count(),
                'published' => $user->posts()->where('status', 'published')->count(),
                'drafts' => $user->posts()->where('status', 'draft')->count(),
            ],
        ]);
    }
}
