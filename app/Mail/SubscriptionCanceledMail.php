<?php

namespace App\Mail;

use App\Models\Hotel;
use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionCanceledMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Hotel $hotel, public Subscription $subscription, public string $effectiveDate)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('emails.subscription_canceled_subject'));
    }

    public function content(): Content
    {
        $panelBase = 'https://panel.'.config('roomlyz.base_domain', 'roomlyz.com');

        return new Content(view: 'emails.subscription-canceled', with: [
            'hotel' => $this->hotel,
            'subscription' => $this->subscription,
            'effectiveDate' => $this->effectiveDate,
            'panelUrl' => $panelBase.'/suscripcion',
        ]);
    }
}
