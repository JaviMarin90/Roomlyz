<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Mail\TicketOpenedAdminMail;
use App\Mail\TicketOpenedOwnerMail;
use App\Mail\TicketReplyAdminMail;
use App\Models\Admin;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TicketController extends Controller
{
    /**
     * Listado de tickets del propietario (solo los de su hotel).
     */
    public function index(Request $request)
    {
        $user = auth('hotel')->user();
        $hotelId = $user->hotel_id;

        $tickets = Ticket::query()
            ->where('hotel_id', $hotelId)
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('hotel.tickets.index', [
            'tickets' => $tickets,
        ]);
    }

    public function create()
    {
        return view('hotel.tickets.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'body' => ['required', 'string', 'min:5', 'max:10000'],
        ]);

        $user = auth('hotel')->user();

        $ticket = Ticket::create([
            'hotel_id' => $user->hotel_id,
            'user_id' => $user->id,
            'subject' => $data['subject'],
            'estado' => 'abierto',
            'last_message_at' => now(),
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'author_kind' => 'owner',
            'author_id' => $user->id,
            'author_name' => $user->nombre,
            'body' => $data['body'],
        ]);

        $freshTicket = $ticket->fresh(['hotel', 'user']);
        $adminLocale = $this->adminLocale();

        // Notificamos al admin que hay un ticket nuevo (en su idioma de panel).
        $adminEmail = $this->adminEmail();
        if ($adminEmail) {
            try {
                Mail::to($adminEmail)->locale($adminLocale)->send(new TicketOpenedAdminMail($freshTicket));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // Confirmacion al propietario de que su ticket llego (en SU idioma).
        if ($user->email) {
            try {
                Mail::to($user->email)->locale($user->idioma_panel ?? 'es')->send(new TicketOpenedOwnerMail($freshTicket));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('hotel.tickets.show', $ticket)
            ->with('flash_success', 'Ticket enviado. Te avisaremos por email cuando respondamos.');
    }

    public function show(Ticket $ticket)
    {
        $this->authorizeAccess($ticket);
        $ticket->load(['messages']);

        return view('hotel.tickets.show', [
            'ticket' => $ticket,
        ]);
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $this->authorizeAccess($ticket);

        $data = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:10000'],
        ]);

        $user = auth('hotel')->user();

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'author_kind' => 'owner',
            'author_id' => $user->id,
            'author_name' => $user->nombre,
            'body' => $data['body'],
        ]);

        // Al responder el propietario, el ticket vuelve a estar abierto (si estaba cerrado).
        $ticket->update([
            'estado' => 'abierto',
            'last_message_at' => now(),
        ]);

        // Avisamos al admin de que hay nueva respuesta del propietario (idioma del admin).
        $adminEmail = $this->adminEmail();
        if ($adminEmail) {
            try {
                Mail::to($adminEmail)->locale($this->adminLocale())->send(new TicketReplyAdminMail($ticket->fresh(['hotel', 'user'])));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('hotel.tickets.show', $ticket)
            ->with('flash_success', 'Respuesta enviada.');
    }

    /**
     * Solo el propietario del hotel puede ver/responder sus propios tickets.
     */
    private function authorizeAccess(Ticket $ticket): void
    {
        $user = auth('hotel')->user();
        if ($ticket->hotel_id !== $user->hotel_id) {
            abort(404);
        }
    }

    /**
     * Email del admin que recibira las notificaciones de tickets.
     * Prioridad: env ROOMLYZ_SUPPORT_EMAIL > primer admin activo > config mail from.
     */
    private function adminEmail(): ?string
    {
        $env = env('ROOMLYZ_SUPPORT_EMAIL');
        if ($env) {
            return $env;
        }

        $admin = Admin::where('activo', true)->orderBy('id')->first();
        if ($admin?->email) {
            return $admin->email;
        }

        return config('mail.from.address');
    }

    /**
     * Idioma del panel del admin que recibe los avisos. Cae a 'es' si no se sabe.
     */
    private function adminLocale(): string
    {
        return Admin::where('activo', true)->orderBy('id')->value('idioma_panel') ?: 'es';
    }
}
