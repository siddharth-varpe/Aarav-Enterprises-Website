<?php

namespace App\Http\Middleware;

use App\Services\SeoService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicalRedirectMiddleware
{
    public function __construct(
        private readonly SeoService $seoService,
    ) {}

    /**
     * Normalize host, HTTPS scheme, and trailing slash on public GET/HEAD requests
     * when SEO_ENFORCE_CANONICAL_REDIRECTS is enabled in production.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            ! config('seo.enforce_canonical_redirects', false)
            || ! $this->seoService->canEmitProductionSignals()
            || ! $request->isMethodSafe()
            || $request->is('admin*')
            || $request->is('up')
        ) {
            return $next($request);
        }

        $targetBase = $this->seoService->baseUrl();
        $targetScheme = parse_url($targetBase, PHP_URL_SCHEME) ?: 'https';
        $targetHost = parse_url($targetBase, PHP_URL_HOST);

        $currentPath = '/' . ltrim($request->getPathInfo(), '/');
        $desiredPath = $currentPath;

        if ($currentPath !== '/') {
            $desiredPath = config('seo.trailing_slash', false)
                ? rtrim($currentPath, '/') . '/'
                : rtrim($currentPath, '/');
        }

        $needsHostOrSchemeRedirect = $targetHost && (
            strtolower($request->getHost()) !== strtolower($targetHost)
            || strtolower($request->getScheme()) !== strtolower($targetScheme)
        );
        $needsSlashRedirect = $request->getPathInfo() !== $desiredPath;

        if ($needsHostOrSchemeRedirect || $needsSlashRedirect) {
            $query = $request->getQueryString();
            $destination = $targetBase . $desiredPath . ($query ? '?' . $query : '');

            return redirect()->away($destination, 301);
        }

        return $next($request);
    }
}
