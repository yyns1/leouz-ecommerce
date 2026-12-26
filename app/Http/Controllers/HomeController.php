<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Product;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Review;
use App\Models\SocialMedia;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class HomeController extends Controller
{
    // =========================================================
    // 1. ANASAYFA (SLIDER AYARLARI BURADA)
    // =========================================================
    public function index(Request $request)
    {
        // A) ANA SLIDER (Üst Kısım)
        // position = 'main' olanları çekiyoruz
        $mainSliders = Slider::where('status', 1)
                             ->where('position', 'main')
                             ->orderBy('order', 'ASC')
                             ->get();

        // B) ALT SLIDER (Footer Üstü)
        // position = 'bottom' olanları çekiyoruz + Kategori verisini de alıyoruz (Buton ismi için)
        $bottomSliders = Slider::where('status', 1)
                               ->where('position', 'bottom')
                               ->with('category') 
                               ->orderBy('order', 'ASC')
                               ->get();

        // Öne Çıkan Ürünler
       // 1. VİTRİN ÜRÜNLERİ (Featured Products)
        // Sadece 'Vitrin' butonu açık olanları getirir
        $featuredProducts = Product::where('is_active', 1)
                                   ->where('is_featured', 1) // <-- İŞTE SİHİRLİ DOKUNUŞ
                                   ->take(10) // En fazla 10 tane
                                   ->latest() // En son ekleneni başa al
                                   ->get();

        // 2. ÇOK SATANLAR (Popular Products - İstersen bunu da kullanabilirsin)
        // Sadece 'Çok Satanlar' butonu açık olanları getirir
        $bestSellers = Product::where('is_active', 1)
                              ->where('is_popular', 1) // <-- ÇOK SATANLAR FİLTRESİ
                              ->take(10)
                              ->latest()
                              ->get();
        
        // ... (Banner, Kategori, Yorum ve Sosyal Medya kodların aynı kalsın) ...
        $leftBanner = Banner::where('type', 'left')->first();
        $rightBanner = Banner::where('type', 'right')->first();
        $categories = Category::whereNotNull('image')
                      ->where('is_active', 1) // <-- Sadece aktifleri getir
                      ->get();
        $reviews = Review::with(['user', 'product'])->whereHas('product')->whereNotNull('comment')->latest()->take(5)->get();
        $socials = SocialMedia::where('status', 1)->get();


        // View'e 'featuredProducts' zaten gidiyordu, yanına 'bestSellers'ı da ekledim.
        // Eğer sayfanın bir yerinde "Çok Satanlar" diye ayrı bir başlık açarsan $bestSellers değişkenini orada kullanabilirsin.
        return view('welcome', compact(
            'mainSliders', 
            'bottomSliders', 
            'featuredProducts', 
            'bestSellers', // <-- Bunu da gönderdik
            'leftBanner', 
            'rightBanner',
            'reviews',
            'categories',
            'socials'
        ));
    }

    // =========================================================
    // 2. ÜRÜN DETAY SAYFASI
    // =========================================================
   public function show($slug) 
{
    $product = Product::where('slug', $slug)
                ->with(['images' => function($query) {
                    // Renk bazlı görselleri de getir
                }, 'reviews.user'])
                ->firstOrFail();
    
    // Görselleri renk bazlı grupla (JavaScript için)
    // Görselleri renk bazlı grupla (null değerleri düzgün işle)
$imagesByColor = $product->images->groupBy(function($image) {
    return $image->color ?? 'default'; // null ise 'default' olarak grupla
});
    
    $relatedProducts = Product::where('category_id', $product->category_id)
                        ->where('id', '!=', $product->id)
                        ->take(4)
                        ->get();

    return view('product_detail', compact('product', 'relatedProducts', 'imagesByColor'));
}

    // =========================================================
    // 3. MAĞAZA (SHOP) - FİLTRELEME MANTIĞI BURADA
    // =========================================================
    // =========================================================
    // 3. MAĞAZA (SHOP) - FİLTRELEME MANTIĞI BURADA
    // =========================================================
    public function shop(Request $request)
    {
        $query = Product::where('is_active', 1);

        // --- FİLTRELER ---

        // A) MARKA FİLTRESİ (YENİ EKLEME 🆕)
        // Eğer sidebar'dan markalar seçildiyse filtrele
        if ($request->filled('brands')) {
            $query->whereIn('brand_id', $request->brands);
        }

        // B) CHECKBOX İLE ALT KATEGORİ SEÇİMİ
        if ($request->filled('sub_categories')) {
            $query->whereIn('category_id', $request->sub_categories);
        }
        // C) ANA KATEGORİ SEÇİMİ
        elseif ($request->filled('category_id')) {
            $selectedCat = Category::find($request->category_id);
            
            if ($selectedCat) {
                $childIds = $selectedCat->children()->pluck('id')->toArray();
                $childIds[] = $selectedCat->id; 
                $query->whereIn('category_id', $childIds);
            }
        }
        // D) ESKİ USUL SLUG
        elseif ($request->filled('category')) {
            $slug = $request->category;
            $cat = Category::where('slug', $slug)->first();
            if ($cat) {
                $childIds = $cat->children()->pluck('id')->toArray();
                $childIds[] = $cat->id;
                $query->whereIn('category_id', $childIds);
            }
        }

        // Arama
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        // Fiyat
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sıralama
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc': $query->orderBy('price', 'asc'); break;
                case 'price_desc': $query->orderBy('price', 'desc'); break;
                case 'title_asc': $query->orderBy('name', 'asc'); break;
                case 'title_desc': $query->orderBy('name', 'desc'); break;
                case 'newest': 
                default: $query->orderBy('created_at', 'desc'); break;
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->with('images')->paginate(9)->withQueryString();

        // SIDEBAR KATEGORİLERİ
       // SIDEBAR KATEGORİLERİ (GÜNCELLENDİ ✅)
        $globalCategories = Category::where('is_active', 1) // 1. Ana kategori AKTİF olmalı
            ->where(function($q) {
                // Parent ID'si null olanlar VEYA 0 olanlar
                $q->whereNull('parent_id')->orWhere('parent_id', 0);
            })
            ->with(['children' => function($q){
                // 2. Alt kategoriler (children) çekilirken de SADECE AKTİF olanlar gelsin
                $q->where('is_active', 1)
                  ->withCount(['products' => function ($query) {
                      $query->where('is_active', 1);
                  }]);
            }])
            ->withCount(['products' => function ($query) {
                $query->where('is_active', 1);
            }])
            ->get();

        // SIDEBAR MARKALARI (YENİ EKLEME 🆕)
        // Sadece içinde ürün olan markaları getirsin istersek has('products') ekleyebiliriz.
        // Şimdilik hepsini getirip sayılarını (products_count) alıyoruz.
        $brands = \App\Models\Brand::where('status', 1)
                                   ->withCount('products') // Kaç ürünü var say
                                   ->get();
// BANNER İÇİN KATEGORİ BİLGİSİ
$selectedCategory = null;
$bannerImage = asset('uploads/categories/shop-banner.jpg'); // Varsayılan görselbannerImage = 'https://images.pexels.com/photos/996329/pexels-photo-996329.jpeg?auto=compress&cs=tinysrgb&w=1920'; // Varsayılan görsel
$bannerTitle = 'Shop';
$bannerSubtitle = 'Discover our latest collections';

// Kategori kontrolü
if ($request->filled('category_id')) {
    $selectedCategory = Category::find($request->category_id);
    if ($selectedCategory) {
        // Ana kategori ise direkt kullan
        if (!$selectedCategory->parent_id) {
            $bannerTitle = $selectedCategory->name;
            $bannerImage = $selectedCategory->banner_image ? asset($selectedCategory->banner_image) : $bannerImage;
        } else {
            // Alt kategori ise ana kategoriyi al
            $parentCategory = $selectedCategory->parent;
            if ($parentCategory) {
                $bannerTitle = $parentCategory->name;
                $bannerImage = $parentCategory->banner_image ? asset($parentCategory->banner_image) : $bannerImage;
            }
        }
    }
} elseif ($request->filled('sub_categories')) {
    // Alt kategori checkbox'larından biri seçiliyse
    $firstSubCat = Category::find($request->sub_categories[0]);
    if ($firstSubCat && $firstSubCat->parent) {
        $bannerTitle = $firstSubCat->parent->name;
        $bannerImage = $firstSubCat->parent->banner_image ? asset($firstSubCat->parent->banner_image) : $bannerImage;
    }
} elseif ($request->filled('category')) {
    // Slug ile gelen kategori
    $cat = Category::where('slug', $request->category)->first();
    if ($cat) {
        if (!$cat->parent_id) {
            $bannerTitle = $cat->name;
            $bannerImage = $cat->banner_image ? asset($cat->banner_image) : $bannerImage;
        } else {
            $parentCategory = $cat->parent;
            if ($parentCategory) {
                $bannerTitle = $parentCategory->name;
                $bannerImage = $parentCategory->banner_image ? asset($parentCategory->banner_image) : $bannerImage;
            }
        }
    }
}

return view('shop', compact('products', 'globalCategories', 'brands', 'bannerTitle', 'bannerImage', 'bannerSubtitle'));
    }

    // =========================================================
    // 4. İLETİŞİM SAYFASI
    // =========================================================
    public function contact()
    {
        $socials = SocialMedia::where('status', 1)->get();
        return view('contact', compact('socials'));
    }


    public function about()
{
    return view('about');
}
    // =========================================================
    // 5. KULLANICI PROFİLİ (DASHBOARD)
    // =========================================================
    public function dashboard()
    {
       $user = Auth::user();
       $orders = Order::where('user_id', $user->id)->latest()->take(5)->get();

       return view('dashboard', compact('user', 'orders'));
    }
}