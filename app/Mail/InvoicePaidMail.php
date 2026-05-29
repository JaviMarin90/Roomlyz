<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class InvoicePaidMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Invoice $invoice)
    {
    }

    public function envelope(): Envelope
    {
        $subject = $this->invoice->concept === 'subscription'
            ? __('emails.invoice_subject_subscription', ['number' => $this->invoice->number])
            : __('emails.invoice_subject_one_time', ['number' => $this->invoice->number]);

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice-paid',
            with: [
                'invoice' => $this->invoice,
            ],
        );
    }

    /**
     * Adjuntamos el PDF generado por InvoiceService::renderAndStorePdf().
     * Vive en storage/app/local/invoices/{year}/{number}.pdf (disco 'local').
     */
    public function attachments(): array
    {
        if (! $this->invoice->pdf_path) {
            return [];
        }

        try {
            $full = Storage::disk('local')->path($this->invoice->pdf_path);
        } catch (\Throwable $e) {
            return [];
        }

        if (! is_file($full)) {
            return [];
        }

        return [
            Attachment::fromPath($full)
                ->as('Factura-'.$this->invoice->number.'.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
