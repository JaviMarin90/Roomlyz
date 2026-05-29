<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketRepliedOwnerMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Ticket $ticket)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('emails.ticket_owner_subject_replied', ['subject' => $this->ticket->subject]),
        );
    }

    public function content(): Content
    {
        // URL del ticket en el panel del propietario.
        $panelBase = 'https://panel.'.config('roomlyz.base_domain', 'roomlyz.com');

        return new Content(
            view: 'emails.ticket-replied-owner',
            with: [
                'ticket' => $this->ticket,
                'lastMessage' => $this->ticket->messages()->orderByDesc('created_at')->first(),
                'ownerUrl' => $panelBase.'/tickets/'.$this->ticket->uuid,
            ],
        );
    }
}
