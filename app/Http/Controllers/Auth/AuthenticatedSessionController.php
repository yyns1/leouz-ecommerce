<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

// --- BU İKİSİNİ KESİNLİKLE EKLE ---
use Illuminate\Support\Facades\Cache; // Sayaç için
use App\Models\BannedIp; // Banlamak için
// ----------------------------------

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. GİRİŞ DENEMESİ VE SAYAÇ MANTIĞI
        try {
            $request->authenticate();

            // Eğer giriş BAŞARILI olursa, bu IP'nin hata sayacını SIFIRLA.
            // (Adam şifresini hatırladıysa eski hatalarını affediyoruz)
            Cache::forget('fail_count_' . $request->ip());

        } catch (ValidationException $e) {
            
            // --- HATA VARSA: SAYAÇ VE BAN İŞLEMLERİ ---
            $ip = $request->ip();
            $key = 'fail_count_' . $ip;

            // 1. Sayacı artır (Yoksa 1'den başlat, süresi 1 gün olsun)
            if (Cache::has($key)) {
                $attempts = Cache::increment($key);
            } else {
                Cache::put($key, 1, now()->addDay()); // İlk hatası, sayaç 24 saat tutulur
                $attempts = 1;
            }

            // 2. LİMİT KONTROLÜ (20 Deneme)
            if ($attempts >= 20) {
                // Zaten banlı değilse veritabanına ekle
                if (!BannedIp::where('ip_address', $ip)->exists()) {
                    BannedIp::create([
                        'ip_address' => $ip,
                        'reason' => 'Otomatik Ban: 20 kez hatalı giriş denemesi.'
                    ]);

                    // Banlandığını Logla
                    activity()
                        ->withProperties(['ip' => $ip, 'deneme' => $attempts])
                        ->log('ip_otomatik_banlandi');
                }
                
                // (Burada kullanıcıya 403 hatası vermiyoruz, bir sonraki isteğinde Middleware onu zaten engelleyecek)
            }

            // 3. HATALI GİRİŞİ LOGLA
            activity()
                ->withProperties([
                    'ip' => $request->ip(), 
                    'email' => $request->email,
                    'kalan_hak' => (20 - $attempts) > 0 ? (20 - $attempts) : 0 
                ])
                ->log('hatali_giris_denemesi'); 
            // ------------------------------------------

            throw $e; // Hatayı kullanıcıya göster (Şifre yanlış vs.)
        }

        // 2. YASAK KONTROLÜ (KULLANICI AKTİF Mİ?)
        if ($request->user()->is_active == 0) {
            
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Hesabınız yönetici tarafından askıya alınmıştır. Lütfen iletişim kurun.',
            ]);
        }

        // 3. HER ŞEY YOLUNDAYSA OTURUMU YENİLE
        $request->session()->regenerate();

        // 4. BAŞARILI GİRİŞ LOGU (DETAYLI)
        activity()
            ->causedBy($request->user())
            ->withProperties([
                'ip' => $request->ip(),
                'tarayici' => $request->header('User-Agent'),
            ])
            ->log('giris_yapti');

        // 5. YÖNLENDİRME
        if ($request->user()->role === 'admin') {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return redirect()->intended(route('home', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Çıkış Logu
        if ($request->user()) {
            activity()
                ->causedBy($request->user())
                ->withProperties([
                    'ip' => $request->ip(),
                    'tarayici' => $request->header('User-Agent')
                ])
                ->log('cikis_yapti');
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}