<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogNotFound
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Eğer sayfa bulunamadıysa (404) ve istek bir resim/css değilse
        if ($response->getStatusCode() === 404 && !$request->is('storage/*', 'css/*', 'js/*', 'images/*')) {
            
            activity()
                ->withProperties([
                    'ip' => $request->ip(),
                    'denenen_url' => $request->fullUrl(),
                    'tarayici' => $request->header('User-Agent')
                ])
                ->log('404_tarama_tespit');
        }

        return $response;
    }
}