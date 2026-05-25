<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user('hotel');

        $notifications = UserNotification::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(20);

        // Marcar como leídas todas las que se ven
        UserNotification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('hotel.notifications.index', [
            'notifications' => $notifications,
        ]);
    }

    public function clear(Request $request)
    {
        $user = $request->user('hotel');
        UserNotification::where('user_id', $user->id)->delete();
        return back()->with('flash_success', __('panel.notifications_cleared'));
    }
}
