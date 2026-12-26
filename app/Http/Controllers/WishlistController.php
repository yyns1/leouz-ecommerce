<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product; // <--- BUNU EKLEMEMİZ LAZIM (Loglarken ürünü belirtmek için)
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // 1. Favoriler Sayfası
    public function index()
    {
        $products = Auth::user()->wishlists()->get(); 
        return view('wishlist', compact('products'));
    }

    // 2. Ekle/Çıkar (AJAX İle Çalışacak)
    public function toggle(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'login_required']);
        }

        $userId = Auth::id();
        $productId = $request->product_id;

        // Ürünü bulalım (Loglama için gerekli)
        $product = Product::find($productId);

        // Daha önce eklemiş mi kontrol et
        $exists = Wishlist::where('user_id', $userId)->where('product_id', $productId)->first();

        if ($exists) {
            // --- VARSA SİL (Favoriden Çıkar) ---
            $exists->delete();

            // LOGLAMA: Favoriden Çıkarma İşlemi
            if($product) {
                activity()
                    ->causedBy(Auth::user())
                    ->performedOn($product) // Hangi ürün?
                    ->log('favoriden_cikardi');
            }

            return response()->json(['status' => 'removed', 'count' => Auth::user()->wishlists()->count()]);

        } else {
            // --- YOKSA EKLE ---
            Wishlist::create(['user_id' => $userId, 'product_id' => $productId]);

            // LOGLAMA: Favoriye Ekleme İşlemi
            if($product) {
                activity()
                    ->causedBy(Auth::user())
                    ->performedOn($product) // Hangi ürün?
                    ->log('favoriye_aldi');
            }

            return response()->json(['status' => 'added', 'count' => Auth::user()->wishlists()->count()]);
        }
    }
}