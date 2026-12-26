<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\BannedIp;

class CheckBannedIp
{
    public function handle(Request $request, Closure $next): Response
    {
        // Gelen kişinin IP adresi veritabanında var mı?
        $banned = BannedIp::where('ip_address', $request->ip())->exists();

        if ($banned) {
            // Varsa 403 Hatası ver ve işlemi durdur.
            abort(403, 'Bu IP adresi güvenlik nedeniyle engellenmiştir. Erişiminiz yasaklandı.');
        }

        return $next($request);
    }
}