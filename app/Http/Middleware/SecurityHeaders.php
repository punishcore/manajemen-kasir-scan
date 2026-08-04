<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=*, geolocation=(), microphone=()');

        $response->headers->set('Content-Security-Policy', $this->buildCsp());

        return $response;
    }

    private function buildCsp(): string
    {
        $isDev = app()->environment('local', 'development');

        // In dev, allow the Vite HMR dev server (ws + http on 127.0.0.1:5173)
        $vite        = $isDev ? 'http://127.0.0.1:5173 ws://127.0.0.1:5173' : '';
        $viteScripts = $isDev ? 'http://127.0.0.1:5173' : '';

        $directives = [
            "default-src 'self'",

            // Scripts: self + inline (Inertia needs it) + Vite HMR in dev
            "script-src 'self' 'unsafe-inline'" . ($viteScripts ? " $viteScripts" : ''),

            // Styles: self + inline (Tailwind) + bunny fonts
            "style-src 'self' 'unsafe-inline' https://fonts.bunny.net" . ($viteScripts ? " $viteScripts" : ''),

            // Fonts: self + bunny
            "font-src 'self' https://fonts.bunny.net",

            // Images: self + data URIs (barcode/QR inline) + blob (camera)
            "img-src 'self' data: blob:",

            // Media/camera: blob for ZXing camera stream
            "media-src 'self' blob:",

            // WebSocket + XHR: self + Vite HMR in dev
            "connect-src 'self'" . ($vite ? " $vite" : ''),

            // Workers (ZXing uses a worker)
            "worker-src 'self' blob:",

            // No framing
            "frame-ancestors 'none'",
        ];

        return implode('; ', $directives) . ';';
    }
}
