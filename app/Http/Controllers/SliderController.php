<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Category; // <-- KATEGORİ MODELİNİ EKLEDİK
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    // 1. LİSTELEME SAYFASI
    public function index()
    {
        // Sliderları konuma göre sıralı getirelim (Önce Ana sliderlar)
        $sliders = Slider::orderBy('position', 'desc')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    // 2. EKLEME SAYFASI (FORM)
    public function create()
    {
        // Formdaki select kutusunu doldurmak için kategorileri çekiyoruz
        $categories = Category::all();
        
        // Kategorileri view'e gönderiyoruz
        return view('admin.sliders.create', compact('categories'));
    }

    // 3. KAYDETME İŞLEMİ
    public function store(Request $request)
    {
        // Doğrulama Kuralları
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'position' => 'required', // Konum seçilmesi zorunlu
        ]);

        $input = $request->all();

        // Resim Yükleme İşlemi
        if ($image = $request->file('image')) {
            $destinationPath = 'uploads/sliders/';
            $imageName = date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move(public_path($destinationPath), $imageName);
            
            $input['image'] = "$destinationPath$imageName";
        }

        // Eğer kategori seçilmediyse null olarak ayarla (Veritabanı hatası vermesin)
        if (empty($input['category_id'])) {
            $input['category_id'] = null;
        }

        // Kayıt (Fillable içinde position ve category_id olduğu için otomatik kaydeder)
        Slider::create($input);

        return redirect()->route('sliders.index')->with('success', 'Slider başarıyla eklendi.');
    }

    // 4. SİLME İŞLEMİ
    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        
        if(File::exists(public_path($slider->image))){
            File::delete(public_path($slider->image));
        }

        $slider->delete();
        return redirect()->back()->with('success', 'Slider silindi.');
    }
}