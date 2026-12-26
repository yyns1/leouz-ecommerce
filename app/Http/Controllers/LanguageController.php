<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        // Sadece izin verilen diller
        if (in_array($locale, ['en', 'fr'])) {
            // Session'a kaydet
            Session::put('locale', $locale);
            
            // Anlık olarak da değiştir (gerekirse)
            App::setLocale($locale);
        }

        // Geldiği sayfaya geri dön
        return redirect()->back();
    }
}