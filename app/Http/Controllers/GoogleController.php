<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    // 1. Google'a Yönlendirme Fonksiyonu
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // 2. Google'dan Dönen Cevabı Karşılama Fonksiyonu
    public function handleGoogleCallback()
    {
        try {
            // Google'dan kullanıcı bilgilerini al
            $googleUser = Socialite::driver('google')->user();

            // Sitemizde bu Google ID ile kayıtlı biri var mı?
            $finduser = User::where('google_id', $googleUser->id)->first();

            if($finduser){
                // Varsa direkt giriş yap
                Auth::login($finduser);
                return redirect()->intended('dashboard'); // Giriş sonrası gideceği yer
            }else{
                // Yoksa, peki ya bu mail adresiyle normal üye olmuş mu?
                $existingUser = User::where('email', $googleUser->email)->first();

                if($existingUser){
                    // Mail varsa, Google ID'sini güncelle ve giriş yap (Hesapları birleştir)
                    $existingUser->update(['google_id' => $googleUser->id]);
                    Auth::login($existingUser);
                    return redirect()->intended('dashboard');
                } else {
                    // Hiç yoksa SIFIRDAN YENİ ÜYE OLUŞTUR
                    $newUser = User::create([
                        'name' => $googleUser->name,
                        'email' => $googleUser->email,
                        'google_id'=> $googleUser->id,
                        'password' => bcrypt(Str::random(16)) // Rastgele güvenli şifre ata
                    ]);
    
                    Auth::login($newUser);
                    return redirect()->intended('dashboard');
                }
            }
    
        } catch (\Exception $e) {
            // Hata olursa login sayfasına geri at
            return redirect()->route('login')->with('error', 'Google ile giriş yapılamadı.');
        }
    }
}