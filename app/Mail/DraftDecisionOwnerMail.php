<?php

namespace App\Mail;

use App\Models\ContentDraft;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email al propietario (owner) cuando el admin aprueba o rechaza su propuesta.
 * Se dispara desde DraftService::approve/reject.
 *
 * $decision = 'approved' | 'rejected'
 */
class DraftDecisionOwnerMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ContentDraft $draft,
        public User $owner,
        public string $decision,
        public ?string $reason = null,
    ) {
    }

    public function envelope(): Envelope
    {
        $hotel = $this->draft->hotel?->nombre ?? '—';
        $subject = $this->decision === 'approved'
            ? "✓ Tu cambio en {$hotel} se ha publicado"
            : "Tu cambio en {$hotel} no se ha publicado";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        $base = config('roomlyz.base_domain', 'roomlyz.com');
        $locale = $this->owner->idioma_panel ?? 'es';

        return new Content(
            view: 'emails.draft-decision-owner',
            with: [
                'draft' => $this->draft,
                'owner' => $this->owner,
                'decision' => $this->decision,
                'reason' => $this->reason,
                'panelUrl' => 'https://panel.'.$base.'/mi-web',
                'locale' => $locale,
            ],
        );
    }
}
