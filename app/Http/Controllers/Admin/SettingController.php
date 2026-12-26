<?php

namespace App\Http\Controllers\Admin; // Admin klasörü yoksa burayı App\Http\Controllers yap

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        // İlk ayarı çek, yoksa boş bir tane oluştur (Hata vermesin diye)
        $setting = Setting::first();
        if (!$setting) {
            $setting = new Setting();
            $setting->save();
        }
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first();

        // 1. HEADER LOGO YÜKLEME
        if ($request->hasFile('header_logo')) {
            $file = $request->file('header_logo');
            $filename = 'header_logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);
            $setting->header_logo = 'uploads/settings/' . $filename;
        }

        // 2. FOOTER LOGO YÜKLEME
        if ($request->hasFile('footer_logo')) {
            $file = $request->file('footer_logo');
            $filename = 'footer_logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);
            $setting->footer_logo = 'uploads/settings/' . $filename;
        }

        // 3. FAVICON (SEKME İKONU) YÜKLEME
        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');
            $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);
            $setting->favicon = 'uploads/settings/' . $filename;
        }

        $setting->save();

        return redirect()->back()->with('success', 'Ayarlar başarıyla güncellendi.');
    }
}