<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Sadece Ana Kategorileri çekiyoruz, ama yanlarına çocuklarını (alt kategorilerini) da ekliyoruz (Eager Loading)
    $categories = Category::whereNull('parent_id')
                          ->with('children') // Modelde children() fonksiyonunu yazmıştık ya, işte o burada işe yarıyor
                          ->get(); 

    return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      // Sadece Ana Kategorileri çek (parent_id'si boş olanlar)
    $mainCategories = Category::whereNull('parent_id')->get();
    
    return view('categories.create', compact('mainCategories'));
    }
    

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
  // 1. Doğrulama
    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Max 2MB
        'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' // Banner görseli
    ]);

    $input = $request->all();
// Checkbox işaretliyse 1, değilse 0 yap
$input['show_in_menu'] = $request->has('show_in_menu') ? 1 : 0;
    // 2. Resim Yükleme
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $name = time() . '.' . $image->getClientOriginalExtension();
        
        // Klasör yoksa oluşturur, varsa içine atar
        $image->move(public_path('uploads/categories'), $name);
        
        $input['image'] = 'uploads/categories/' . $name;
    }

    // 2.1. Banner Görseli Yükleme
    if ($request->hasFile('banner_image')) {
        $bannerImage = $request->file('banner_image');
        $bannerName = time() . '_banner.' . $bannerImage->getClientOriginalExtension();
        
        $bannerImage->move(public_path('uploads/categories'), $bannerName);
        
        $input['banner_image'] = 'uploads/categories/' . $bannerName;
    }

    // 3. Kayıt
    \App\Models\Category::create($input);

    return redirect()->route('categories.index')->with('success', 'Kategori başarıyla oluşturuldu.');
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
       // 1. Düzenlenecek kategoriyi veritabanından bul
    $category = Category::findOrFail($id); // findOrFail: Bulamazsan 404 hatası ver demek
// Kendisi hariç diğer ana kategorileri çek
    $mainCategories = Category::whereNull('parent_id')->where('id', '!=', $id)->get();
    
    return view('categories.edit', compact('category', 'mainCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, string $id)
{
   $category = \App\Models\Category::findOrFail($id);

    // 1. Doğrulama
    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' // Banner görseli
    ]);

    $input = $request->all();
// Checkbox işaretliyse 1, değilse 0 yap
$input['show_in_menu'] = $request->has('show_in_menu') ? 1 : 0;
    // 2. Resim Güncelleme
    if ($request->hasFile('image')) {
        // Eski resmi sil (Çöp birikmesin)
        if ($category->image && \Illuminate\Support\Facades\File::exists(public_path($category->image))) {
            \Illuminate\Support\Facades\File::delete(public_path($category->image));
        }

        // Yeni resmi yükle
        $image = $request->file('image');
        $name = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/categories'), $name);
        
        $input['image'] = 'uploads/categories/' . $name;
    }

    // 2.1. Banner Görseli Güncelleme
    if ($request->hasFile('banner_image')) {
        // Eski banner görselini sil
        if ($category->banner_image && \Illuminate\Support\Facades\File::exists(public_path($category->banner_image))) {
            \Illuminate\Support\Facades\File::delete(public_path($category->banner_image));
        }

        // Yeni banner görselini yükle
        $bannerImage = $request->file('banner_image');
        $bannerName = time() . '_banner.' . $bannerImage->getClientOriginalExtension();
        $bannerImage->move(public_path('uploads/categories'), $bannerName);
        
        $input['banner_image'] = 'uploads/categories/' . $bannerName;
    }

    // 3. Güncelleme
    $category->update($input);

    return redirect()->route('categories.index')->with('success', 'Kategori güncellendi.');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {$category = \App\Models\Category::findOrFail($id);

        // 1. ÜRÜNLERİ KURTAR (HEM CANLI HEM SİLİNMİŞ OLANLARI)
        // withTrashed() ekledik. Artık çöp kutusundaki ürünlerin de kategorisini null yapar.
        // Böylece veritabanı "Cascade" yapıp onları silmeye çalışmaz.
        if ($category->products()->withTrashed()->count() > 0) {
            $category->products()->withTrashed()->update(['category_id' => null]);
        }

        // 2. ALT KATEGORİLERİ KURTAR
        if ($category->children()->count() > 0) {
            $category->children()->update(['parent_id' => null]);
        }

        // 3. KATEGORİYİ SİL
        $category->delete();

        return redirect()->back()->with('success', 'Kategori başarıyla silindi.');  }
    }