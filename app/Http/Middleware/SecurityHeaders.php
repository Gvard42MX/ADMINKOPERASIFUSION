<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan dasar untuk semua respons: anti-clickjacking, anti MIME-sniffing,
 * pembatasan referrer & fitur browser, serta HSTS di server live ber-HTTPS.
 *
 * CSP sengaja hanya memuat direktif yang tidak membatasi sumber skrip/gaya (halaman masih
 * memakai skrip inline & CDN). Pengetatan script-src dilakukan setelah aset dipindah ke build lokal.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;

        $bawaan = [
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            // Mikrofon tetap diizinkan untuk origin sendiri (voice note di Diskusi).
            'Permissions-Policy' => 'camera=(), microphone=(self), geolocation=(), payment=(), usb=()',
            'Content-Security-Policy' => "frame-ancestors 'self'; base-uri 'self'; object-src 'none'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://unpkg.com https://cdn.tailwindcss.com https://cdn.sheetjs.com",
        ];

        foreach ($bawaan as $nama => $nilai) {
            if (!$headers->has($nama)) {
                $headers->set($nama, $nilai);
            }
        }

        if (app()->environment('production') && ($request->isSecure() || config('app.force_https'))
            && !$headers->has('Strict-Transport-Security')) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        if (!headers_sent()) {
            header_remove('X-Powered-By');
        }

        return $response;
    }
}
