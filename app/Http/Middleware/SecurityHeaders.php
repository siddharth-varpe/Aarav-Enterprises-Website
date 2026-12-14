<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Apply baseline HTTP security headers, compatible CSP, and private cache controls.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if ($request->isSecure() && app()->isProduction()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // Prevent shared proxies or browsers from caching authenticated admin views or draft previews.
        if ($request->is('admin*')) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        // Apply Content-Security-Policy when not running the local Vite HMR dev server.
        if (! file_exists(public_path('hot'))) {
            $imgSrc = $request->is('admin*') ? "img-src 'self' data: https:;" : "img-src 'self' https:;";
            $csp = implode(' ', [
                "default-src 'self';",
                "script-src 'self';",
                "style-src 'self' 'unsafe-inline';",
                $imgSrc,
                "font-src 'self' data:;",
                "connect-src 'self';",
                "frame-src 'self' https://www.google.com;",
                "object-src 'none';",
                "base-uri 'self';",
                "frame-ancestors 'self';",
                "form-action 'self';",
            ]);

            $response->headers->set('Content-Security-Policy', $csp);
        }

        return $response;
    }
}
