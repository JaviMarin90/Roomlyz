<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email del formulario de contacto de roomlyz.com (llega a Javi).
 *
 * Remitente  : SMTP de Roomlyz (config mail.from).
 * Responder-a: el interesado que rellena el formulario.
 * Para       : superadmin (se fija en Mail::to()).
 */
class SiteContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $nombre,
        public string $alojamiento,
        public string $email,
        public ?string $mensaje = null,
        // Ojo: NO usar $locale como nombre: Mailable ya tiene esa propiedad (sin tipo)
        // y redeclararla con tipo provoca un error fatal de PHP.
        public string $lang = 'es',
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->email, $this->nombre)],
            subject: '[Roomlyz] Nueva solicitud de demo · '.$this->alojamiento,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.site-contact',
            with: [
                'nombre' => $this->nombre,
                'alojamiento' => $this->alojamiento,
                'visitorEmail' => $this->email,
                'mensaje' => $this->mensaje,
                'locale' => $this->lang,
            ],
        );
    }
}
