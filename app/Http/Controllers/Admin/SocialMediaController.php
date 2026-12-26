<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SocialMedia;

class SocialMediaController extends Controller
{
    // 1. Listeleme Sayfası
    public function index()
    {
        $socials = SocialMedia::all(); // Hepsini getir
        return view('admin.socials.index', compact('socials'));
    }

    // 2. Güncelleme İşlemi (Toplu Kayıt)
    public function updateAll(Request $request)
    {
        $data = $request->socials; // Formdan gelen dizi verisi

        foreach ($data as $id => $values) {
            $social = SocialMedia::find($id);
            if ($social) {
                // Linki güncelle
                $social->url = $values['url'] ?? null;
                
                // Aktiflik durumunu güncelle (Tikliyse 1, değilse 0)
                $social->status = isset($values['status']) ? 1 : 0;
                
                $social->save();
            }
        }

        return back()->with('success', 'Sosyal medya ayarları başarıyla güncellendi.');
    }
}