<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Sepete Ekleme
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        
        $qty = intval($request->input('quantity', 1));
        $size = $request->input('size');
        $color = $request->input('color');

        // Ürün varyasyonuna göre benzersiz ID oluştur
        $cartKey = $id . ($size ? '_'.$size : '') . ($color ? '_'.$color : '');

        if(isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $qty;
        } else {
            $cart[$cartKey] = [
                "product_id" => $product->id,
                "name" => $product->name,
                "quantity" => $qty,
                "price" => $product->price,
                "image" => $product->image,
                "size" => $size,
                "color" => $color
            ];
        }

        session()->put('cart', $cart);
        
        // Sepet değiştiği için indirim tutarını güncelle
        $this->updateCouponDiscount(); 
        
        // --- LOGLAMA BAŞLANGICI ---
        if (Auth::check()) {
            // $product zaten yukarıda bulundu
            activity()
                ->causedBy(Auth::user())
                ->performedOn($product)
                ->withProperties([
                    'miktar' => $qty,
                    'renk' => $color ?? 'Standart',
                    'beden' => $size ?? 'Standart'
                ]) 
                ->log('sepete_ekledi');
        }
        // --- LOGLAMA BİTİŞ ---

        // ÇEVİRİ: Türkçe -> İngilizce
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    // Sepet Sayfası
    public function cart()
    {
        return view('cart');
    }

    // Ürün Silme
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
                
                // Silince indirimi tekrar hesapla
                $this->updateCouponDiscount(); 
            }
            // ÇEVİRİ: Türkçe -> İngilizce
            return redirect()->back()->with('success', 'Item removed from cart successfully.');
        }
    }

    // Adet Artırma
    public function increase($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
            session()->put('cart', $cart);
            
            $this->updateCouponDiscount(); 
            
            // ÇEVİRİ: Türkçe -> İngilizce
            return redirect()->back()->with('success', 'Quantity updated.');
        }
    }

    // Adet Azaltma
    public function decrease($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            if($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
                session()->put('cart', $cart);
                
                $this->updateCouponDiscount(); 
            } else {
                // 1'in altına düşerse silme işlemi yapılabilir veya işlem yapılmaz.
            }
        }
        // ÇEVİRİ: Türkçe -> İngilizce
        return redirect()->back()->with('success', 'Quantity updated.');
    }

    // Kupon Uygula
    public function applyCoupon(Request $request)
    {
        $code = $request->code;
        $coupon = Coupon::where('code', $code)->where('is_active', 1)->first();

        // 1. HATA KONTROLÜ: KUPON YOKSA
        if (!$coupon) {
            // ÇEVİRİ: Invalid coupon code
            return redirect()->back()->with('error', 'Invalid coupon code! Please try again.');
        }

        // 2. HATA KONTROLÜ: SÜRE BİTMİŞSE
        if ($coupon->expiry_date && Carbon::now()->gt($coupon->expiry_date)) {
            // ÇEVİRİ: Expired coupon
            return redirect()->back()->with('error', 'This coupon code has expired!');
        }

        // 3. HATA KONTROLÜ: LİMİT DOLMUŞSA
        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            // ÇEVİRİ: Usage limit reached
            return redirect()->back()->with('error', 'This coupon usage limit has been reached.');
        }

        // Hesaplama Kısmı
        $cart = session()->get('cart');
        
        // Eğer sepet boşsa kupon uygulanamaz
        if(!$cart || count($cart) == 0) {
            return redirect()->back()->with('error', 'Cart is empty!');
        }

        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        if ($coupon->type == 'percent') {
            $discountAmount = ($total * $coupon->value) / 100;
        } else {
            $discountAmount = $coupon->value;
        }

        session()->put('coupon', [
            'code' => $coupon->code,
            'discount' => $discountAmount,
            'type' => $coupon->type,
            'value' => $coupon->value
        ]);

        // ÇEVİRİ: Başarılı
        return redirect()->back()->with('success', 'Coupon applied successfully!');
    }

    // Kuponu Kaldır
    public function removeCoupon()
    {
        session()->forget('coupon');
        // ÇEVİRİ: Kaldırıldı
        return redirect()->back()->with('success', 'Coupon removed successfully.');
    }

    // Yardımcı Fonksiyon: İndirimi Güncelle (Sepet değişince çağrılır)
    private function updateCouponDiscount()
    {
        if(session()->has('coupon') && session()->has('cart')) {
            $coupon = session()->get('coupon');
            $cart = session()->get('cart');
            
            $total = 0;
            foreach($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            $newDiscount = 0;
            $type = $coupon['type'] ?? 'fixed';
            $value = $coupon['value'] ?? 0;

            if($type == 'percent') {
                $newDiscount = ($total * $value) / 100;
            } else {
                $newDiscount = ($value > $total) ? $total : $value;
            }

            $coupon['discount'] = $newDiscount;
            session()->put('coupon', $coupon);
        }
    }
    // GÜNCELLEME (Mini Cart'taki + ve - butonları burayı kullanır)
    public function update(Request $request)
    {
        if($request->id && $request->quantity) {
            $cart = session()->get('cart');
            
            if(isset($cart[$request->id])) {
                $qty = intval($request->quantity);
                
                // Miktar 1'den küçük olamaz
                if($qty < 1) { 
                    $qty = 1; 
                }

                $cart[$request->id]["quantity"] = $qty;
                session()->put('cart', $cart);
                
                // İndirim varsa güncelle
                $this->updateCouponDiscount(); 
                
                return redirect()->back()->with('success', 'Cart updated successfully');
            }
        }
        return redirect()->back();
    }
}