<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendBeautyFlyMessage;
use App\Models\NotificationLog;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        return view('admin.notifications.index', [
            'notifications' => NotificationLog::query()->with('client')->latest()->paginate(40),
        ]);
    }

    public function retry(NotificationLog $notification, AuditLogger $audit): RedirectResponse
    {
        abort_unless($notification->status === 'failed', 422);
        $old = $notification->only(['status', 'error']);
        $notification->update([
            'status' => 'pending',
            'error' => null,
        ]);
        $audit->record('notification_retry_requested', $notification, $old, $notification->only(['status', 'error']));
        SendBeautyFlyMessage::dispatch($notification->id)->afterCommit();

        return back()->with('status', 'නোটিফিকেশন পুনরায় পাঠানোর কাজ queue হয়েছে।');
    }
}
