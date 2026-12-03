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

        // HSTS - only in production with HTTPS
        if ($request->isSecure() || config('app.env') === 'production') {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // CSP - restrictive in production; relaxed only for local/dev (Vite HMR)
        // and Filament which rely on inline scripts/styles.
        $isLocal = app()->environment('local', 'dev');

        $csp = [
            "default-src 'self'",
            $isLocal
                ? "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://js.stripe.com"
                : "script-src 'self' https://js.stripe.com",
            $isLocal
                ? "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com"
                : "style-src 'self' https://fonts.googleapis.com",
            "font-src 'self' data: https://fonts.gstatic.com",
            "img-src 'self' data: https:",
            "connect-src 'self' https://api.stripe.com",
            'frame-src https://js.stripe.com https://hooks.stripe.com',
            "form-action 'self'",
            "frame-ancestors 'none'",
            "base-uri 'self'",
            "object-src 'none'",
        ];

        $response->headers->set('Content-Security-Policy', implode('; ', $csp));

        // Cache public, read-only pages briefly; session/cart/checkout are not cached.
        $route = $request->route();
        $name = $route ? $route->getName() : null;
        if ($request->isMethod('GET') && in_array($name, ['home', 'catalog', 'catalog.category', 'catalog.producers', 'catalog.producer', 'qr', 'reorder'], true)) {
            $response->headers->set('Cache-Control', 'public, max-age=60, stale-while-revalidate=120');
        }

        // Other security headers
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        // X-XSS-Protection is a no-op in modern browsers and can introduce leaks.
        $response->headers->set('X-XSS-Protection', '0');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // Remove server header
        $response->headers->remove('Server');

        return $response;
    }
}
