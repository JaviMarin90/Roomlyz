<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    public function index()
    {
        $unread = AdminNotification::unread()
            ->with('hotel:id,uuid,nombre')
            ->latest()
            ->get();

        $read = AdminNotification::whereNotNull('read_at')
            ->with('hotel:id,uuid,nombre')
            ->latest('read_at')
            ->limit(50)
            ->get();

        return view('admin.notifications.index', [
            'currentRoute' => 'notifications',
            'unread' => $unread,
            'read' => $read,
        ]);
    }

    public function markRead(AdminNotification $notification): RedirectResponse
    {
        if (! $notification->read_at) {
            $notification->update(['read_at' => now()]);
        }

        return back()->with('flash_success', 'Notificación marcada como leída.');
    }

    public function markAllRead(): RedirectResponse
    {
        AdminNotification::unread()->update(['read_at' => now()]);

        return back()->with('flash_success', 'Todas las notificaciones marcadas como leídas.');
    }

    public function destroy(AdminNotification $notification): RedirectResponse
    {
        $notification->delete();

        return back()->with('flash_success', 'Notificación eliminada.');
    }
}
