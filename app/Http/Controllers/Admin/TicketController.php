<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TicketRepliedOwnerMail;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    /**
     * Listado de tickets con filtro opcional por estado.
     * Ordenado por last_message_at desc (los mas recientes con actividad arriba).
     */
    public function index(Request $request)
    {
        $request->validate([
            'estado' => ['nullable', Rule::in(Ticket::ESTADOS)],
            'q' => ['nullable', 'string', 'max:80'],
        ]);

        $query = Ticket::query()
            ->with(['hotel:id,nombre', 'user:id,nombre,email'])
            ->orderByDesc('last_message_at');

        if ($estado = $request->input('estado')) {
            $query->where('estado', $estado);
        }
        if ($q = $request->input('q')) {
            $query->where('subject', 'LIKE', '%'.$q.'%');
        }

        $tickets = $query->paginate(20)->withQueryString();

        return view('admin.tickets.index', [
            'tickets' => $tickets,
            'filters' => [
                'estado' => $request->input('estado'),
                'q' => $request->input('q'),
            ],
        ]);
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['hotel', 'user', 'messages']);

        return view('admin.tickets.show', [
            'ticket' => $ticket,
        ]);
    }

    /**
     * El admin responde y opcionalmente cambia el estado del ticket.
     * Manda email al propietario avisando de que tiene respuesta.
     */
    public function reply(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:10000'],
            'estado' => ['nullable', Rule::in(Ticket::ESTADOS)],
        ]);

        $admin = auth('admin')->user();

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'author_kind' => 'admin',
            'author_id' => $admin?->id,
            'author_name' => $admin?->nombre ?? 'Soporte',
            'body' => $data['body'],
        ]);

        $ticket->update([
            'estado' => $data['estado'] ?? $ticket->estado,
            'last_message_at' => now(),
        ]);

        AuditService::log('ticket.reply.admin', $ticket->hotel_id, datosNuevos: ['ticket_uuid' => $ticket->uuid]);

        // Avisamos por email al propietario en SU idioma (si tiene email).
        if ($ticket->user?->email) {
            try {
                Mail::to($ticket->user->email)
                    ->locale($ticket->user->idioma_panel ?? 'es')
                    ->send(new TicketRepliedOwnerMail($ticket->fresh(['hotel', 'user'])));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('admin.tickets.show', $ticket)
            ->with('flash_success', 'Respuesta enviada.');
    }

    /**
     * Cambia solo el estado sin escribir un mensaje (cierra/reabre directamente).
     */
    public function changeStatus(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'estado' => ['required', Rule::in(Ticket::ESTADOS)],
        ]);

        $ticket->update(['estado' => $data['estado']]);

        AuditService::log('ticket.status', $ticket->hotel_id, datosNuevos: [
            'ticket_uuid' => $ticket->uuid,
            'estado' => $data['estado'],
        ]);

        return back()->with('flash_success', 'Estado actualizado.');
    }
}
