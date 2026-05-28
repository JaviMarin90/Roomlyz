<?php

namespace App\Mail;

use App\Models\Hotel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email del formulario de contacto de la web del hotel.
 *
 * Remitente  : SMTP de Roomlyz (config mail.from, ej. noreply@roomlyz.com).
 * Responder-a: el visitante que rellena el formulario (así el hotel le responde directo).
 * Para       : el email de contacto del hotel (se fija en Mail::to()).
 */
class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{name:string,email:string,subject:string,message:string}  $data
     */
    public function __construct(
        public Hotel $hotel,
        public array $data,
        public string $locale = 'es',
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->data['email'], $this->data['name'])],
            subject: '['.$this->hotel->nombre.'] '.$this->data['subject'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact',
            with: [
                'hotelName' => $this->hotel->nombre,
                'visitorName' => $this->data['name'],
                'visitorEmail' => $this->data['email'],
                'subjectText' => $this->data['subject'],
                'messageBody' => $this->data['message'],
                'locale' => $this->locale,
            ],
        );
    }
}
