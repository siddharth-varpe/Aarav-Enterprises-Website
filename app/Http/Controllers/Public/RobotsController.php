<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(SeoService $seoService): Response
    {
        if ($seoService->canEmitProductionSignals()) {
            $sitemapUrl = $seoService->baseUrl() . '/sitemap.xml';
            $content = implode("\n", [
                'User-agent: *',
                'Allow: /',
                '',
                "Sitemap: {$sitemapUrl}",
                '',
            ]);
        } else {
            $content = implode("\n", [
                'User-agent: *',
                'Disallow: /',
                '',
            ]);
        }

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
