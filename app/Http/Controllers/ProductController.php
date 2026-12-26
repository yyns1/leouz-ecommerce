<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductImage; // Model eklendi
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 1. Ana Kategorileri ve Çocuklarını Çek
        $categories = Category::whereNull('parent_id')->with('children')->get();

        // 2. Tüm Ürünleri Çek
        $products = Product::with('category')->latest()->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mainCategories = Category::whereNull('parent_id')->with('children')->get();
        $brands = Brand::where('status', 1)->get();

        return view('products.create', compact('mainCategories', 'brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. DOĞRULAMA
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'second_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        // KONTROL: Hem kıyafet hem ayakkabı seçilemez
        if ($request->has('sizes_cloth') && $request->has('sizes_shoe')) {
            return back()->withInput()->withErrors(['sizes' => 'HATA: Aynı ürün için hem Kıyafet Bedeni hem Ayakkabı Numarası seçemezsiniz!']);
        }

        $input = $request->all();

        // 2. TEMEL VERİ HAZIRLIĞI
        
        // Video Yükleme
        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $videoName = time() . rand(1, 1000) . '_video.' . $video->getClientOriginalExtension();
            $video->move(public_path('uploads/videos'), $videoName);
            $input['video'] = 'uploads/videos/' . $videoName;
        }

        // Slug
        $input['slug'] = Str::slug($request->name) . '-' . time();

        // Bedenler
        if ($request->has('sizes_cloth')) {
            $input['sizes'] = implode(',', $request->sizes_cloth);
        } elseif ($request->has('sizes_shoe')) {
            $input['sizes'] = implode(',', $request->sizes_shoe);
        } else {
            $input['sizes'] = null;
        }

        // Renkler
        if ($request->has('colors')) {
            $input['colors'] = implode(',', $request->colors);
        } else {
            $input['colors'] = null;
        }

        // Checkboxlar
        $input['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $input['is_popular'] = $request->has('is_popular') ? 1 : 0;
        $input['is_active'] = $request->has('is_active') ? 1 : 0;

        // 3. ANA RESİM VE HOVER RESMİ YÜKLEME (Klasöre)
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time() . rand(1, 1000) . '.' . $image->extension();
            $image->move(public_path('uploads'), $name);
            $input['image'] = 'uploads/' . $name;
        }

        if ($request->hasFile('second_image')) {
            $image2 = $request->file('second_image');
            $name2 = time() . rand(1001, 2000) . '_hover.' . $image2->extension();
            $image2->move(public_path('uploads'), $name2);
            $input['second_image'] = 'uploads/' . $name2;
        }

        // 4. ÜRÜNÜ OLUŞTUR (Product Tablosuna Kayıt)
        $product = Product::create($input);

        // =========================================================
        // 5. PRODUCT_IMAGES TABLOSUNA KAYIT (GALERİ SİSTEMİ)
        // =========================================================

        // A) DEFAULT ANA RESİM (color = null)
        if (isset($input['image'])) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $input['image'],
                'color' => null,
                'is_main' => 1,
                'is_hover' => 0
            ]);
        }

        // B) DEFAULT HOVER RESİM (color = null)
        if (isset($input['second_image'])) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $input['second_image'],
                'color' => null,
                'is_main' => 0,
                'is_hover' => 1
            ]);
        }

        // C) DEFAULT GALERİ RESİMLERİ (color = null)
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                if ($file->isValid()) {
                    $name = time() . rand(1, 1000) . '_gallery.' . $file->extension();
                    $file->move(public_path('uploads/products_gallery'), $name);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => 'uploads/products_gallery/' . $name,
                        'color' => null,
                        'is_main' => 0,
                        'is_hover' => 0
                    ]);
                }
            }
        }

        // D) RENK BAZLI RESİMLER (Sorunun Çözüldüğü Yer)
        if ($request->has('color_images') && is_array($request->color_images)) {
            
            // Klasör kontrolü
            $galleryPath = public_path('uploads/products_gallery');
            if (!File::exists($galleryPath)) {
                File::makeDirectory($galleryPath, 0755, true);
            }

            foreach ($request->color_images as $color => $images) {
                // Renk adını temizle (dosya adı için)
                $cleanColor = preg_replace('/[^a-z0-9-]/', '', str_replace(' ', '-', strtolower(trim($color))));

                // 1. Bu rengin ANA resmi
                if (isset($images['main']) && $request->hasFile("color_images.{$color}.main")) {
                    $mainFile = $request->file("color_images.{$color}.main");
                    
                    if ($mainFile->isValid()) {
                        $mainName = time() . '_' . rand(10000, 99999) . '_' . $cleanColor . '_main.' . $mainFile->getClientOriginalExtension();
                        $mainFile->move($galleryPath, $mainName);
                        
                        ProductImage::create([
                            'product_id' => $product->id,
                            'image_path' => 'uploads/products_gallery/' . $mainName,
                            'color' => trim($color), // Orijinal renk adı
                            'is_main' => 1,
                            'is_hover' => 0
                        ]);
                    }
                }

                // 2. Bu rengin GALERİ resimleri
                if (isset($images['gallery']) && $request->hasFile("color_images.{$color}.gallery")) {
                    $galleryFiles = $request->file("color_images.{$color}.gallery");
                    
                    // Tek dosya gelirse array yap
                    if (!is_array($galleryFiles)) {
                        $galleryFiles = [$galleryFiles];
                    }

                    foreach ($galleryFiles as $gFile) {
                        if ($gFile->isValid()) {
                            $gName = time() . '_' . rand(10000, 99999) . '_' . $cleanColor . '_gallery.' . $gFile->getClientOriginalExtension();
                            $gFile->move($galleryPath, $gName);

                            ProductImage::create([
                                'product_id' => $product->id,
                                'image_path' => 'uploads/products_gallery/' . $gName,
                                'color' => trim($color),
                                'is_main' => 0,
                                'is_hover' => 0
                            ]);
                        }
                    }
                }
            }
        }

        return redirect()->route('products.index')->with('success', 'Ürün başarıyla eklendi.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $mainCategories = Category::whereNull('parent_id')->with('children')->get();
        $brands = Brand::where('status', 1)->get();

        return view('products.edit', compact('product', 'mainCategories', 'brands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'second_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->has('sizes_cloth') && $request->has('sizes_shoe')) {
            return back()->withInput()->withErrors(['sizes' => 'HATA: Hem kıyafet hem ayakkabı bedeni seçilemez!']);
        }

        $input = $request->all();

        // Video Güncelleme
        if ($request->hasFile('video')) {
            if ($product->video && File::exists(public_path($product->video))) {
                File::delete(public_path($product->video));
            }
            $video = $request->file('video');
            $videoName = time() . '_' . $product->id . '_video.' . $video->getClientOriginalExtension();
            $video->move(public_path('uploads/videos'), $videoName);
            $input['video'] = 'uploads/videos/' . $videoName;
        }

        // Slug
        $input['slug'] = Str::slug($request->name) . '-' . $product->id;

        // Bedenler
        if ($request->has('sizes_cloth')) {
            $input['sizes'] = implode(',', $request->sizes_cloth);
        } elseif ($request->has('sizes_shoe')) {
            $input['sizes'] = implode(',', $request->sizes_shoe);
        } else {
            $input['sizes'] = null;
        }

        // Renkler
        if ($request->has('colors')) {
            $input['colors'] = implode(',', $request->colors);
        } else {
            $input['colors'] = null;
        }

        // Checkboxlar
        $input['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $input['is_popular'] = $request->has('is_popular') ? 1 : 0;
        $input['is_active'] = $request->has('is_active') ? 1 : 0;

        // 1. ANA RESİM GÜNCELLEME
        if ($request->hasFile('image')) {
            if ($product->image && File::exists(public_path($product->image))) {
                File::delete(public_path($product->image));
            }
            $image = $request->file('image');
            $name = time() . rand(1, 1000) . '.' . $image->extension();
            $image->move(public_path('uploads'), $name);
            $input['image'] = 'uploads/' . $name;

            // ProductImage tablosunu da güncelle (Default Main)
            ProductImage::where('product_id', $product->id)->whereNull('color')->where('is_main', 1)->delete();
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $input['image'],
                'color' => null,
                'is_main' => 1,
                'is_hover' => 0
            ]);
        }

        // 2. HOVER RESİM GÜNCELLEME
        if ($request->hasFile('second_image')) {
            if ($product->second_image && File::exists(public_path($product->second_image))) {
                File::delete(public_path($product->second_image));
            }
            $image2 = $request->file('second_image');
            $name2 = time() . rand(1001, 2000) . '_hover.' . $image2->extension();
            $image2->move(public_path('uploads'), $name2);
            $input['second_image'] = 'uploads/' . $name2;

            // ProductImage tablosunu da güncelle (Default Hover)
            ProductImage::where('product_id', $product->id)->whereNull('color')->where('is_hover', 1)->delete();
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $input['second_image'],
                'color' => null,
                'is_main' => 0,
                'is_hover' => 1
            ]);
        }

        // Ürün Bilgilerini Güncelle
        $product->update($input);

        // 3. YENİ DEFAULT GALERİ RESİMLERİ EKLEME
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                if ($file->isValid()) {
                    $name = time() . rand(1, 1000) . '_gallery.' . $file->extension();
                    $file->move(public_path('uploads/products_gallery'), $name);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => 'uploads/products_gallery/' . $name,
                        'color' => null,
                        'is_main' => 0,
                        'is_hover' => 0
                    ]);
                }
            }
        }

        // 4. RENK BAZLI RESİM EKLEME (Update sırasında yeni renk görseli eklenirse)
        if ($request->has('color_images') && is_array($request->color_images)) {
            $galleryPath = public_path('uploads/products_gallery');
            if (!File::exists($galleryPath)) {
                File::makeDirectory($galleryPath, 0755, true);
            }

            foreach ($request->color_images as $color => $images) {
                $cleanColor = preg_replace('/[^a-z0-9-]/', '', str_replace(' ', '-', strtolower(trim($color))));

                // Ana Resim Ekleme
                if (isset($images['main']) && $request->hasFile("color_images.{$color}.main")) {
                    $mainFile = $request->file("color_images.{$color}.main");
                    if ($mainFile->isValid()) {
                        $mainName = time() . '_' . rand(10000, 99999) . '_' . $cleanColor . '_main.' . $mainFile->getClientOriginalExtension();
                        $mainFile->move($galleryPath, $mainName);
                        
                        // Önce o rengin eski ana resmini bulup silebiliriz veya üstüne ekleyebiliriz.
                        // Şimdilik ekliyoruz.
                        ProductImage::create([
                            'product_id' => $product->id,
                            'image_path' => 'uploads/products_gallery/' . $mainName,
                            'color' => trim($color),
                            'is_main' => 1,
                            'is_hover' => 0
                        ]);
                    }
                }

                // Galeri Ekleme
                if (isset($images['gallery']) && $request->hasFile("color_images.{$color}.gallery")) {
                    $galleryFiles = $request->file("color_images.{$color}.gallery");
                    if (!is_array($galleryFiles)) $galleryFiles = [$galleryFiles];

                    foreach ($galleryFiles as $gFile) {
                        if ($gFile->isValid()) {
                            $gName = time() . '_' . rand(10000, 99999) . '_' . $cleanColor . '_gallery.' . $gFile->getClientOriginalExtension();
                            $gFile->move($galleryPath, $gName);

                            ProductImage::create([
                                'product_id' => $product->id,
                                'image_path' => 'uploads/products_gallery/' . $gName,
                                'color' => trim($color),
                                'is_main' => 0,
                                'is_hover' => 0
                            ]);
                        }
                    }
                }
            }
        }

        return redirect()->route('products.index')->with('success', 'Ürün başarıyla güncellendi.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        // 1. Ana resmi sil
        if ($product->image && File::exists(public_path($product->image))) {
            File::delete(public_path($product->image));
        }
        
        // 2. Diğer tüm ilişkili resimleri (galeri, renkler) silmek iyi olur
        // Ancak cascade delete varsa veritabanı halleder. Dosyaları silmek için döngü gerekir.
        // Şimdilik sadece veritabanından siliyoruz.

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Ürün silindi.');
    }

    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->is_active = !$product->is_active;
        $product->save();

        $mesaj = $product->is_active ? 'Ürün satışa açıldı.' : 'Ürün satışa kapatıldı.';
        return redirect()->back()->with('success', $mesaj);
    }

    public function quickView($id)
    {
        $product = Product::findOrFail($id);
        return response()->json([
            'html' => view('partials.quick_view_modal', compact('product'))->render()
        ]);
    }

    // GALERİ RESMİNİ SİLME FONKSİYONU
    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);

        // 1. Klasörden sil
        if (File::exists(public_path($image->image_path))) {
            File::delete(public_path($image->image_path));
        }

        // 2. Veritabanından sil
        $image->delete();

        return back()->with('success', 'Resim başarıyla silindi.');
    }
}