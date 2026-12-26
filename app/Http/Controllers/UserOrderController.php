<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class UserOrderController extends Controller
{
    // 1. Müşterinin Sipariş Listesi
    public function index()
    {
        // SADECE giriş yapan kullanıcının siparişlerini çek (where user_id)
        $orders = Order::where('user_id', Auth::id())
                        ->latest() // En yeni en üstte
                        ->get();
        
        return view('user_orders.index', compact('orders'));
    }

    // 2. Sipariş Detayı
    public function show($id)
    {
        // Güvenlik Önlemi: Kullanıcı sadece KENDİ siparişini görebilmeli!
        // Başkasının ID'sini yazıp göremesin.
        $order = Order::where('user_id', Auth::id())
                      ->where('id', $id)
                      ->with('items.product','country')
                      ->firstOrFail(); // Bulamazsa 404 ver

        return view('user_orders.show', compact('order'));
    }
}