<?php

namespace App\Mail;

use App\Models\Hotel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentFailedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Hotel $hotel)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('emails.payment_failed_subject'));
    }

    public function content(): Content
    {
        $panelBase = 'https://panel.'.config('roomlyz.base_domain', 'roomlyz.com');

        return new Content(view: 'emails.payment-failed', with: [
            'hotel' => $this->hotel,
            'panelUrl' => $panelBase.'/suscripcion',
        ]);
    }
}
