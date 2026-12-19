<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = AppNotification::where('user_id', $request->user()->id)
            ->when($request->filter === 'unread', fn ($q) => $q->where('is_read', false))
            ->latest()->paginate(20)->withQueryString();

        return view('notifications.index', compact('notifications'));
    }

    public function markRead(AppNotification $notification, Request $request)
    {
        abort_unless($notification->user_id === $request->user()->id, 403);
        $notification->markAsRead();
        return back()->with('success', 'Notifikasi ditandai dibaca.');
    }

    public function readAll(Request $request)
    {
        AppNotification::where('user_id', $request->user()->id)->where('is_read', false)->update([
            'is_read' => true, 'read_at' => now(),
        ]);
        return back()->with('success', 'Semua notifikasi ditandai dibaca.');
    }
}
