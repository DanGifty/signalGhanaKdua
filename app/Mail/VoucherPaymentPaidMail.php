<?php

namespace App\Mail;

use App\Models\VoucherOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VoucherPaymentPaidMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public VoucherOrder $voucherOrder)
    {
        $this->afterCommit = true;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Voucher payment received - {$this->voucherOrder->reference}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.voucher-payment-paid',
            with: [
                'order' => $this->voucherOrder,
            ],
        );
    }
}
