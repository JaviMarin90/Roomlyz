<?php

namespace App\Mail;

use App\Models\Hotel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DomainPublishedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Hotel $hotel, public string $domain)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('emails.domain_published_subject', ['domain' => $this->domain]));
    }

    public function content(): Content
    {
        $panelBase = 'https://panel.'.config('roomlyz.base_domain', 'roomlyz.com');

        return new Content(view: 'emails.domain-published', with: [
            'hotel' => $this->hotel,
            'domain' => $this->domain,
            'siteUrl' => 'https://'.$this->domain.'/',
            'panelUrl' => $panelBase,
        ]);
    }
}
