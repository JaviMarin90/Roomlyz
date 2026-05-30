<?php

namespace App\Mail;

use App\Models\ContentDraft;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email al admin (Javier) cuando un propietario envia cambios pendientes
 * desde su panel "Mi web". Se dispara desde DraftService al crear un draft.
 */
class DraftPendingAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    /** Cuenta total de drafts pendientes del mismo hotel (incluido este). */
    public int $hotelPendingCount;

    public function __construct(public ContentDraft $draft, ?int $hotelPendingCount = null)
    {
        $this->hotelPendingCount = $hotelPendingCount ?? 1;
    }

    public function envelope(): Envelope
    {
        $hotel = $this->draft->hotel?->nombre ?? '—';

        return new Envelope(
            subject: "📝 Cambio pendiente · {$hotel}",
        );
    }

    public function content(): Content
    {
        $base = config('roomlyz.base_domain', 'roomlyz.com');

        return new Content(
            view: 'emails.draft-pending-admin',
            with: [
                'draft' => $this->draft,
                'hotelPendingCount' => $this->hotelPendingCount,
                'reviewUrl' => 'https://app.'.$base.'/cambios-pendientes',
                'reviewOneUrl' => 'https://app.'.$base.'/cambios-pendientes/'.$this->draft->id,
                'locale' => 'es',
            ],
        );
    }
}
