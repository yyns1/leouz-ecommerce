<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class AdminNewOrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function envelope(): Envelope
    {
        // Konu Başlığı: [YENİ SİPARİŞ] - SIP-123456 - 1.500 TL
        return new Envelope(
            subject: '[YENİ SİPARİŞ] #' . $this->order->order_no . ' - ' . number_format($this->order->total_price, 2) . ' TL',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin.new_order', // Admin klasöründe olacak
        );
    }
}