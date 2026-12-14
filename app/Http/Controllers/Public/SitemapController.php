<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(SeoService $seoService): Response
    {
        $entries = $seoService->getSitemapEntries();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($entries as $entry) {
            $loc = htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            if (! empty($entry['lastmod'])) {
                $lastmod = htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>' . "\n";

        $headers = [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ];

        if (! $seoService->canEmitProductionSignals()) {
            $headers['X-Robots-Tag'] = 'noindex, nofollow';
        }

        return response($xml, 200, $headers);
    }
}
