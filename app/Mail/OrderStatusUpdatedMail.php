<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class OrderStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $englishStatus;

    public function __construct(Order $order)
    {
        $this->order = $order;
        
        // 1. TEMİZLİK: Gelen veriyi küçük harfe çevirip boşlukları temizleyelim.
        // Veritabanından "iptal" geliyor, biz de her şeyi küçük harfe göre ayarlayalım.
        $statusClean = mb_strtolower(trim($order->status), 'UTF-8');

        // 2. EŞLEŞTİRME
        $this->englishStatus = match ($statusClean) {
            // BEKLİYOR DURUMLARI
            'bekliyor'      => 'Pending',
            
            // HAZIRLANIYOR DURUMLARI (Türkçe/İngilizce karakter ihtimalleri)
            'hazirlaniyor'  => 'Preparing',
            'hazırlanıyor'  => 'Preparing',
            
            // KARGOLANDI DURUMLARI
            'kargolandı'    => 'Shipped',
            'kargolandi'    => 'Shipped',
            
            // TAMAMLANDI DURUMLARI
            'tamamlandı'    => 'Completed',
            'tamamlandi'    => 'Completed',
            
            // İPTAL DURUMLARI (Senin veritabanın "iptal" yazıyor)
            'iptal'         => 'Cancelled',      // <-- İŞTE ÇÖZÜM BU!
            'iptal edildi'  => 'Cancelled',      // Eski veriler varsa diye kalsın
            'ıptal'         => 'Cancelled',
            
            // Eşleşmezse ne yazsın?
            default         => 'Updated',
        };
    }

    public function envelope(): Envelope
    {
        // Konu Başlığı: Order Update #SIP-12345: CANCELLED
        return new Envelope(
            subject: 'Order Update #' . $this->order->order_no . ': ' . $this->englishStatus,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.status',
            with: [
                'statusLabel' => $this->englishStatus,
            ],
        );
    }
}