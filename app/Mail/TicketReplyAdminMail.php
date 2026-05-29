<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketReplyAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Ticket $ticket)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('emails.ticket_admin_subject_reply', ['subject' => $this->ticket->subject]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-reply-admin',
            with: [
                'ticket' => $this->ticket,
                'lastMessage' => $this->ticket->messages()->orderByDesc('created_at')->first(),
                'adminUrl' => rtrim(config('app.url'), '/').'/tickets/'.$this->ticket->uuid,
            ],
        );
    }
}
