<?php

namespace App\Mail;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            subject: 'Order Confirmed – ' . $this->order->invoice_number . ' | Lily\'s Nook',
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.order-confirmation');
    }

    public function attachments(): array
    {
        $order = $this->order->load(['items.product', 'user']);
        $pdf = Pdf::loadView('orders.invoice', compact('order'));

        return [
            Attachment::fromData(
                fn () => $pdf->output(),
                'invoice-' . $this->order->invoice_number . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}
