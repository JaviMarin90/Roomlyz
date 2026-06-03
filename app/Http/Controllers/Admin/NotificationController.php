<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\Hotel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        // Sin leer = no leídas y ya visibles (las programadas futuras no cuentan aún).
        // Se ordenan por el momento en que "saltan" (scheduled_for) o por su creación.
        $unread = AdminNotification::unread()->active()
            ->with('hotel:id,uuid,nombre')
            ->orderByRaw('COALESCE(scheduled_for, created_at) DESC')
            ->get();

        $read = AdminNotification::whereNotNull('read_at')
            ->with('hotel:id,uuid,nombre')
            ->latest('read_at')
            ->limit(50)
            ->get();

        // Programadas = recordatorios cuya hora aún no ha llegado.
        $scheduled = AdminNotification::scheduled()
            ->with('hotel:id,uuid,nombre')
            ->orderBy('scheduled_for')
            ->get();

        return view('admin.notifications.index', [
            'currentRoute' => 'notifications',
            'unread' => $unread,
            'read' => $read,
            'scheduled' => $scheduled,
        ]);
    }

    public function create()
    {
        return view('admin.notifications.form', [
            'currentRoute' => 'notifications',
            'notification' => new AdminNotification(),
            'hotels' => Hotel::orderBy('nombre')->get(['id', 'nombre']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        AdminNotification::create([
            'type' => 'reminder',
            'title' => $data['title'],
            'body' => $data['body'] ?? null,
            'hotel_id' => $data['hotel_id'] ?? null,
            'scheduled_for' => $data['scheduled_for'],
        ]);

        return redirect()
            ->route('admin.notifications.index')
            ->with('flash_success', 'Recordatorio programado correctamente.');
    }

    public function edit(AdminNotification $notification)
    {
        // Solo se pueden editar los recordatorios manuales.
        abort_unless($notification->type === 'reminder', 404);

        return view('admin.notifications.form', [
            'currentRoute' => 'notifications',
            'notification' => $notification,
            'hotels' => Hotel::orderBy('nombre')->get(['id', 'nombre']),
        ]);
    }

    public function update(Request $request, AdminNotification $notification): RedirectResponse
    {
        abort_unless($notification->type === 'reminder', 404);

        $data = $this->validateData($request);

        $notification->update([
            'title' => $data['title'],
            'body' => $data['body'] ?? null,
            'hotel_id' => $data['hotel_id'] ?? null,
            'scheduled_for' => $data['scheduled_for'],
        ]);

        return redirect()
            ->route('admin.notifications.index')
            ->with('flash_success', 'Recordatorio actualizado.');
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
        // Solo las ya visibles: no marca como leídas las programadas futuras.
        AdminNotification::unread()->active()->update(['read_at' => now()]);

        return back()->with('flash_success', 'Todas las notificaciones marcadas como leídas.');
    }

    public function destroy(AdminNotification $notification): RedirectResponse
    {
        $notification->delete();

        return back()->with('flash_success', 'Notificación eliminada.');
    }

    /** Reglas compartidas por crear y editar un recordatorio. */
    private function validateData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['nullable', 'string', 'max:2000'],
            'scheduled_for' => ['required', 'date'],
            'hotel_id' => ['nullable', 'integer', 'exists:hotels,id'],
        ], [], [
            'title' => 'título',
            'scheduled_for' => 'fecha y hora',
        ]);
    }
}
