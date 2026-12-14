<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use App\Services\SeoService;
use App\Services\StructuredDataService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(
        Request $request,
        SeoService $seoService,
        StructuredDataService $structuredDataService,
    ): View {
        $breadcrumbs = [
            ['label' => 'Home', 'url' => route('public.home')],
            ['label' => 'About Us'],
        ];

        $pageSeo = PageSeo::forPage('about');
        $seo = $seoService->resolvePageMetadata('about', $pageSeo, $request);
        $schemaGraph = $structuredDataService->buildGraph($seo, $breadcrumbs);

        return view('public.about', [
            'business' => config('business'),
            'ownerBackground' => config('business.pending.owner_background'),
            'breadcrumbs' => $breadcrumbs,
            'seo' => $seo,
            'schemaGraph' => $schemaGraph,
        ]);
    }
}
