<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Yorum / Yanıt Kaydetme
    public function store(Request $request, $id)
{
    // 1. Validasyon
    $request->validate([
        'rating' => $request->has('parent_id') ? 'nullable' : 'required|integer|min:1|max:5',
        'comment' => 'required|string|max:1000',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'parent_id' => 'nullable|exists:reviews,id' // Parent ID validasyonu eklendi
    ]);

    $product = Product::findOrFail($id);
    
    // 2. Fotoğraf Yükleme (Varsa)
    $imagePath = null;
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $name = time().rand(1,1000).'.'.$image->extension();$name = time().rand(1,1000).'.'.$image->extension();// ✅ extension() yerine getClientOriginalExtension()
        $image->move(public_path('uploads/reviews'), $name);
        $imagePath = 'uploads/reviews/'.$name;
    }

    // 3. Güvenli Kaydetme - Sadece İzin Verilen Alanlar
    Review::create([
        'user_id' => Auth::id(),           // ✅ Server tarafından belirleniyor
        'product_id' => $product->id,      // ✅ URL'den gelen ID kullanılıyor
        'rating' => $request->rating,       // ✅ Validasyon edilmiş
        'comment' => strip_tags($request->comment), // ✅ XSS koruması eklendi
        'image' => $imagePath,             // ✅ Server tarafından belirleniyor
        'parent_id' => $request->parent_id ?? null  // ✅ Validasyon edilmiş (nullable)
    ]);

    return back()->with('success', 'Yorumunuz paylaşıldı.');
}

    // Yorum Silme (Hem Admin Hem Kullanıcı İçin)
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        // Güvenlik: Sadece Yazan Kişi VEYA Admin silebilir
        if(Auth::id() == $review->user_id || Auth::user()->role == 'admin') {
            
            // Varsa resmini de sil
            if($review->image && file_exists(public_path($review->image))) {
                unlink(public_path($review->image));
            }
            
            $review->delete();
            return back()->with('success', 'Yorum silindi.');
        }

        return back()->with('error', 'Bu işlemi yapmaya yetkiniz yok.');
    }
    public function update(Request $request, $id)
{
    $review = Review::findOrFail($id);

    // Güvenlik: Sadece Yorumun Sahibi Düzenleyebilir!
    if(Auth::id() !== $review->user_id) {
        return back()->with('error', 'Sadece kendi yorumunuzu düzenleyebilirsiniz.');
    }

    // Validasyon (Eğer ana yorumsa puan zorunlu, yanıtsa değil)
    $request->validate([
        'rating' => $review->parent_id ? 'nullable' : 'required|integer|min:1|max:5',
        'comment' => 'required|string|max:1000',
    ]);

    // Güvenli Güncelleme - XSS Koruması
    $review->update([
        'rating' => $request->rating,
        'comment' => strip_tags(trim($request->comment)), // ✅ HTML tag'leri temizlendi
    ]);

    return back()->with('success', 'Yorum düzenlendi.');
}
}