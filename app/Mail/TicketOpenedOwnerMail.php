<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketOpenedOwnerMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Ticket $ticket)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('emails.ticket_owner_subject_opened', ['subject' => $this->ticket->subject]),
        );
    }

    public function content(): Content
    {
        $panelBase = 'https://panel.'.config('roomlyz.base_domain', 'roomlyz.com');

        return new Content(
            view: 'emails.ticket-opened-owner',
            with: [
                'ticket' => $this->ticket,
                'ownerUrl' => $panelBase.'/tickets/'.$this->ticket->uuid,
            ],
        );
    }
}
