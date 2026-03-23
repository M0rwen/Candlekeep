<?php

namespace App\Mail;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderReceipt extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public string $emailType;

    /**
     * Create a new message instance.
     * @param Order $order The order model
     * @param string $emailType 'completed' or 'updated'
     */
    public function __construct(Order $order, string $emailType = 'completed')
    {
        $this->order = $order;
        $this->emailType = $emailType;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->emailType === 'completed' 
            ? "Your Order Receipt #{$this->order->order_number} from Candlekeep" 
            : "Update on Your Order #{$this->order->order_number}";

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.receipt',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        // Generate PDF
        $pdf = Pdf::loadView('orders.receipt', ['order' => $this->order]);
        
        return [
            Attachment::fromData(fn () => $pdf->output(), "Receipt-{$this->order->order_number}.pdf")
                    ->withMime('application/pdf'),
        ];
    }
}
