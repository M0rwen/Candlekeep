<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderConfirmationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
        $this->order->load(['user', 'items.product']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Order Confirmation - {$this->order->order_number}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmation',
        );
    }

    public function attachments(): array
    {
        $pdf = Pdf::loadView('orders.receipt', ['order' => $this->order]);
        
        return [
            Attachment::fromData(fn() => $pdf->output(), "receipt-{$this->order->order_number}.pdf")
                ->withMime('application/pdf'),
        ];
    }
}
