<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Models\Coupon;
use App\Mail\OrderPlacedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\AdminNewOrderMail;
use App\Models\User;

class CheckoutController extends Controller
{
    // 1. Ödeme Sayfasını Göster
    public function show()
    {
       if(!session('cart') || count(session('cart')) == 0) {
        return redirect()->route('cart')->with('error', 'Your cart is empty, you cannot make a payment!');
    }

    $countries = \App\Models\Country::where('is_active', 1)->orderBy('order')->orderBy('name')->get();
    return view('checkout', compact('countries'));
    }

    public function store(Request $request)
    {
        // A) Validasyon
        $request->validate([
 'name' => 'required|string|max:255',
    'phone' => [
        'required',
        'string',
        'max:15',
        'regex:/^[0-9]+$/',
    ],
   'address' => [
    'required',
    'string',
    'max:500',
    'regex:/^[a-zA-Z0-9\s\-\.,\/#]+$/u', // Sadece harf, sayı, boşluk ve bazı özel karakterler
],
    'city' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-\.,\/#]+$/u',
    'country_id' => 'required|exists:countries,id',
    'payment_method' => 'required|in:havale',
    'email' => 'required|email|max:255'
], [
    'phone.regex' => 'The phone number must contain only numbers.',
    'phone.max' => 'The phone number cannot exceed 15 digits.',
    'phone.required' => 'Phone number is required.',
    'city.required' => 'City is required.',
    'city.regex' => 'City name contains invalid characters.',
    'country_id.required' => 'Please select a country.',
    'country_id.exists' => 'Selected country is invalid.',
        ]);

        // B) Sepet Tutarını Hesapla
      // B) Sepet Tutarını Hesapla
$cart = session('cart');
$subTotal = 0;
foreach($cart as $item) {
    $subTotal += $item['price'] * $item['quantity'];
}

// --- KARGO ÜCRETİ HESAPLAMA ---
$freeShippingThreshold = 100;
$shippingCost = 6; // 100€ altında kargo ücreti
$shippingFee = ($subTotal < $freeShippingThreshold) ? $shippingCost : 0;

// --- KUPON HESAPLAMASI ---
$discountAmount = 0;
$couponCode = null;

if (session()->has('coupon')) {
    $discountAmount = session('coupon')['discount'];
    $couponCode = session('coupon')['code'];

    // Kupon sayacını artır
    $coupon = Coupon::where('code', $couponCode)->first();
    if($coupon) {
        $coupon->increment('used_count');
    }
}

// Genel Toplam (Ara Toplam - İndirim + Kargo)
$finalTotal = $subTotal - $discountAmount + $shippingFee;
        // -----------------------------------

        // C) Siparişi Oluştur


$order = Order::create([
    'user_id' => Auth::id(),
    'order_no' => 'SIP-' . time() . rand(100,999),
    'total_price' => $finalTotal,
    'coupon_code' => $couponCode,
    'discount_amount' => $discountAmount,
    'shipping_cost' => $shippingFee,
    'name' => $request->name,
    'phone' => ($request->phone_code ? $request->phone_code . ' ' : '') . $request->phone,
    'email' => $request->email,
    'address' => strip_tags(trim($request->address)), // HTML tag'lerini temizle
    'city' => strip_tags(trim($request->city)), // Şehir alanını ekle
    'country_id' => $request->country_id,
    'payment_method' => $request->payment_method,
    'status' => 'bekliyor'
]);

        
        // D) Sipariş Detaylarını Kaydet
        foreach($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'size' => $item['size'] ?? null,
                'color' => $item['color'] ?? null
            ]);
        }

        // --- LOGLAMA BAŞLANGICI ---
        $logUrunler = [];
        foreach($cart as $item) {
            $logUrunler[] = [
                'urun'  => $item['name'] ?? 'Bilinmeyen Ürün',
                'adet'  => $item['quantity'],
                'fiyat' => $item['price'],
                'beden' => $item['size'] ?? '-',
                'renk'  => $item['color'] ?? '-'
            ];
        }

        if (Auth::check()) {
            activity()
                ->causedBy(Auth::user())
                ->performedOn($order)
                ->withProperties([
                    'siparis_no' => $order->order_no,
                    'odenen_tutar' => $finalTotal . ' TL',
                    'adres' => $request->address . ' / ' . strip_tags(trim($request->city)),
                    'telefon' => $request->phone,
                    'kupon' => $couponCode ?? 'Kullanılmadı',
                    'urunler' => $logUrunler
                ])
                ->log('siparis_olusturdu');
        }
        // --- LOGLAMA BİTİŞ ---


        // E) Sepeti ve Kuponu Boşalt
        session()->forget('cart');
        session()->forget('coupon');

        // F) MAİL GÖNDERME İŞLEMİ (Mailtrap Dostu Yavaş Mod)
        try {
            Log::info('--- MAİL SÜRECİ BAŞLADI ---');

            // 1. MÜŞTERİYE MAIL GÖNDER
            $emailToSend = Auth::check() ? Auth::user()->email : $request->email;
            
            if($emailToSend) {
                Mail::to($emailToSend)->send(new OrderPlacedMail($order));
                Log::info('✅ Müşteri maili gitti: ' . $emailToSend);
                
                // Mailtrap hatası almamak için 4 saniye bekle
                Log::info('⏳ Admin mailleri öncesi 4 sn bekleniyor...');
                sleep(4); 
            }

            // 2. ADMİNLERE MAIL GÖNDER
            // Veritabanında role='admin' olanları bul
            $admins = User::where('role', 'admin')->get();
            Log::info('Bulunan Admin Sayısı: ' . $admins->count());

            foreach($admins as $index => $admin) {
                $adminEmail = $admin->email;

                // Mail adresi geçerli mi kontrol et
                if (empty($adminEmail) || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                    continue;
                }

                // İlk adminden sonraki her gönderimde 3 saniye bekle
                if ($index > 0) { 
                    Log::info('⏳ Sıradaki admin için 3 sn bekleniyor...');
                    sleep(3);
                }

                try {
                    Log::info("📨 Gönderiliyor: {$adminEmail}");
                    
                    Mail::to($adminEmail)->send(new AdminNewOrderMail($order));
                    
                    Log::info("✅ BAŞARILI: {$adminEmail}");

                } catch (\Exception $mailError) {
                    // Tek bir admine gidemezse diğerlerini engellemesin
                    Log::error("🔥 HATA ({$adminEmail}): " . $mailError->getMessage());
                }
            }

            Log::info('--- MAİL SÜRECİ BİTTİ ---');

        } catch (\Exception $e) {
            // Genel kritik hata
            Log::error('GENEL KRİTİK HATA: ' . $e->getMessage());
        }

        return redirect()->route('home')->with('success', 'Your order has been placed! No: ' . $order->order_no);
    }
}