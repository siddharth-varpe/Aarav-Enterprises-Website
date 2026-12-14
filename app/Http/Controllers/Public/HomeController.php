<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use App\Models\Product;
use App\Services\GooglePlaceReviewsService;
use App\Services\SeoService;
use App\Services\StructuredDataService;
use App\Support\SafeDb;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(
        Request $request,
        SeoService $seoService,
        StructuredDataService $structuredDataService,
        GooglePlaceReviewsService $googlePlaceReviewsService,
    ): View {
        $featuredProducts = SafeDb::run(
            fn () => Product::query()
                ->publiclyVisible()
                ->with(['category'])
                ->orderByDesc('is_featured')
                ->orderBy('display_order')
                ->orderByDesc('published_at')
                ->limit(4)
                ->get(),
            collect(),
        );

        $testimonials = config('business.pending.testimonials', []);

        $faqs = [
            [
                'question' => 'How do I enquire about purchasing an RO water purifier?',
                'answer' => 'You can call +91 97306 02146 or send a WhatsApp message to Aarav Enterprises. Let us know you are looking for an RO water purifier, and we will share available options and next steps directly.',
            ],
            [
                'question' => 'Can I contact Aarav Enterprises for RO water purifier repair?',
                'answer' => 'Yes. Aarav Enterprises handles RO water purifier repair and general servicing enquiries. Reach out by phone or WhatsApp and describe the issue with your purifier.',
            ],
            [
                'question' => 'What details should I share when requesting RO service information?',
                'answer' => 'Sharing your purifier type or brand if known, the issue you are facing, and your locality helps us understand your requirement clearly during the initial enquiry.',
            ],
            [
                'question' => 'Where is Aarav Enterprises located?',
                'answer' => 'Aarav Enterprises operates in Rahatani, Pune, Maharashtra. Open our Google Maps listing or get directions directly from the homepage location section.',
            ],
            [
                'question' => 'What is the quickest way to contact the business?',
                'answer' => 'Direct phone calls on +91 97306 02146 and WhatsApp messages are the fastest ways to reach Aarav Enterprises. You can also write to aaraventerprises02015@gmail.com.',
            ],
        ];

        $pageSeo = PageSeo::forPage('home');
        $seo = $seoService->resolvePageMetadata('home', $pageSeo, $request);
        $schemaGraph = $structuredDataService->buildGraph($seo);

        $googleReviewsCanLazyLoad = $googlePlaceReviewsService->canAttemptLiveFetch();
        $googleReviewsFallback = [
            'state' => $googlePlaceReviewsService->isReviewsEnabled() ? 'unconfigured' : 'disabled',
            'rating' => null,
            'user_rating_count' => null,
            'reviews' => [],
            'profile_url' => $googlePlaceReviewsService->profileUrl(),
            'write_review_url' => $googlePlaceReviewsService->profileUrl(),
        ];

        return view('public.home', [
            'featuredProducts' => $featuredProducts,
            'testimonials' => $testimonials,
            'faqs' => $faqs,
            'googleMaps' => [
                'embed_url' => $googlePlaceReviewsService->embedIframeUrl(),
                'profile_url' => $googlePlaceReviewsService->profileUrl(),
                'directions_url' => $googlePlaceReviewsService->directionsUrl(),
                'listing_name' => config('google.maps.listing_name'),
                'show_full_address' => (bool) config('business.schema.local_business_verified', false),
            ],
            'googleReviewsCanLazyLoad' => $googleReviewsCanLazyLoad,
            'googleReviewsFallback' => $googleReviewsFallback,
            'seo' => $seo,
            'schemaGraph' => $schemaGraph,
        ]);
    }
}
