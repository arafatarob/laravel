<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\NotificationLog;
use App\Models\ServiceSession;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = Carbon::today(config('app.timezone'));

        return view('admin.dashboard', [
            'todayBookings' => Booking::query()->whereDate('starts_at', $today)->count(),
            'upcomingBookings' => Booking::query()->where('starts_at', '>=', now())->whereIn('status', ['pending', 'confirmed'])->count(),
            'upcomingSessions' => ServiceSession::query()->whereDate('next_due_on', '>=', $today)->count(),
            'overdueSessions' => ServiceSession::query()->whereDate('next_due_on', '<', $today)->count(),
            'failedNotifications' => NotificationLog::query()->where('status', 'failed')->count(),
            'recentBookings' => Booking::query()->with(['client', 'service'])->latest('starts_at')->limit(8)->get(),
        ]);
    }
}
