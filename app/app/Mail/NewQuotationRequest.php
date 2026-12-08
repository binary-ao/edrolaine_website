<?php

namespace App\Mail;

use App\Models\QuotationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Notificação de novo pedido de proposta. Os anexos não seguem por e-mail:
 * consultam-se no CMS (área protegida).
 */
class NewQuotationRequest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public QuotationRequest $quotation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->quotation->email, $this->quotation->name)],
            subject: "[Website] Pedido de proposta {$this->quotation->reference} — {$this->quotation->organization}",
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.new-quotation-request');
    }
}
