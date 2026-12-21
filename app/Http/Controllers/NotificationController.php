<?php

namespace App\Http\Controllers;

use App\Models\NotificationRps;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = NotificationRps::where('user_id', auth()->id())->latest()->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(NotificationRps $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        $notification->update(['is_read' => true]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markRead(NotificationRps $notification)
    {
        return $this->markAsRead($notification);
    }

    public function markAllRead()
    {
        NotificationRps::where('user_id', auth()->id())->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function destroy(NotificationRps $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        $notification->delete();

        return back()->with('success', 'Notifikasi dihapus.');
    }
}
