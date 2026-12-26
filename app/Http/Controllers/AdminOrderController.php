<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Mail\OrderStatusUpdatedMail; // Mail sınıfını ekledik
use Illuminate\Support\Facades\Mail; // Mail facade ekledik
use Illuminate\Support\Facades\Log;
class AdminOrderController extends Controller
{
    // 1. Sipariş Listesi
    public function index()
    {
        $orders = Order::latest()->get(); 
        return view('admin.orders.index', compact('orders'));
    }

    // 2. Sipariş Detayı
    public function show($id)
    {
        $order = Order::with('items.product', 'country')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }


    public function update(Request $request, $id)
{
    // 1. Validasyon - Sadece izin verilen status değerleri
    $request->validate([
        'status' => 'required|in:bekliyor,hazirlaniyor,kargoda,teslim_edildi,iptal'
    ], [
        'status.required' => 'Sipariş durumu seçilmelidir.',
        'status.in' => 'Geçersiz sipariş durumu seçildi.'
    ]);
    
    $order = Order::findOrFail($id);
    
    $oldStatus = $order->status;
    $newStatus = $request->status; // ✅ Artık sadece izin verilen değerler geçer
    
    $order->status = $newStatus;
    $order->save();
    
    // Durum değiştiyse mail at
    if ($oldStatus !== $newStatus) {
        $email = $order->email ?? ($order->user ? $order->user->email : null);
        if ($email) {
            try {
                \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\OrderStatusUpdatedMail($order));
            } catch (\Exception $e) {
                Log::error('Sipariş durum maili hatası: ' . $e->getMessage());
            }
        }
    }
    
    return redirect()->back()->with('success', 'Sipariş durumu güncellendi.');
}
    // 3. Durum Güncelleme (GÜNCELLENEN KISIM)
    // public function update(Request $request, $id)
    // {
    //     $order = Order::findOrFail($id);
        
    //     // Eski durumu alalım ki değişip değişmediğini kontrol edelim
    //     $oldStatus = $order->status;
    //     $newStatus = $request->status;

    //     // Durumu güncelle
    //     $order->status = $newStatus;
    //     $order->save();

    //     // EĞER DURUM DEĞİŞTİYSE -> MAİL GÖNDER
    //     if ($oldStatus !== $newStatus) {
    //         try {
    //             // Kullanıcının maili varsa gönder (Misafir siparişi ise order tablosundaki email, üye ise user tablosu)
    //             $email = $order->user ? $order->user->email : $order->email; // Senin veritabanı yapına göre burası $order->email de olabilir.
                
    //             // Eğer veritabanında guest email sütunu varsa ve kullanıcı yoksa:
    //             // $email = $order->email; // Direkt bunu kullanabilirsin eğer sipariş tablosunda email tutuyorsan.

    //             if ($email) {
    //                 Mail::to($email)->send(new OrderStatusUpdatedMail($order));
    //             }
                
    //         } catch (\Exception $e) {
    //             // Mail hatası olursa logla ama işlemi durdurma
    //             Log::error('Sipariş durum maili hatası: ' . $e->getMessage());
    //         }
    //     }

    //     return redirect()->back()->with('success', 'Sipariş durumu güncellendi ve bildirim maili gönderildi.');
    // }
}