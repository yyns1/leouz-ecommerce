<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class CheckUserActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
    {
        // Eğer kullanıcı giriş yapmışsa VE hesabı pasif (0) ise
        if (Auth::check() && Auth::user()->is_active == 0) {
            
            // Oturumu sonlandır (Çıkış yap)
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Login sayfasına hata mesajıyla gönder
            return redirect()->route('login')->with('error', 'Hesabınız yönetici tarafından askıya alınmıştır.');
        }

        return $next($request);
    }
}
