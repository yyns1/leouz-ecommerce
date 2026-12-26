<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
   // KONTROL: Giriş yapmış mı VE Rolü 'admin' mi?
    if (Auth::check() && Auth::user()->role === 'admin') {
        return $next($request); // Buyur geç ağam
    }

    // Değilse anasayfaya şutla ve hata ver
    abort(403, 'Yetkiniz Yok! Burası patronlara özel.');
    }
}
