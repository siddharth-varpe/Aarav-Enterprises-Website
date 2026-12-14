<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use App\Services\SeoService;
use App\Services\StructuredDataService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(
        Request $request,
        SeoService $seoService,
        StructuredDataService $structuredDataService,
    ): View {
        $services = [
            [
                'slug' => 'ro-purifier-repair',
                'name' => 'RO Purifier Repair',
                'description' => 'Enquire with Aarav Enterprises when your RO water purifier is not functioning as expected or needs inspection and repair attention.',
                'customer_requirement' => 'Share the symptom you are experiencing along with your purifier brand or model if known.',
                'enquiry_message' => 'Hello Aarav Enterprises, I would like to enquire about RO water purifier repair.',
                'image' => 'assets/images/services/ro-purifier-repair-technician.webp',
                'image_sm' => 'assets/images/services/ro-purifier-repair-technician-640.webp',
                'image_sm_width' => 640,
                'image_width' => 1152,
                'image_height' => 864,
                'image_alt' => 'Technician inspecting tubing and internal booster pump assembly inside an open wall-mounted domestic RO water purifier',
                'image_modifier' => 'service-entry__img--repair',
            ],
            [
                'slug' => 'ro-purifier-servicing',
                'name' => 'RO Purifier Servicing',
                'description' => 'Contact Aarav Enterprises for routine RO water purifier servicing and general water purifier maintenance enquiries.',
                'customer_requirement' => 'Let us know your purifier type and what servicing assistance you are looking for.',
                'enquiry_message' => 'Hello Aarav Enterprises, I would like to request information about RO water purifier servicing.',
                'image' => 'assets/images/services/ro-servicing-process.webp',
                'image_sm' => 'assets/images/services/ro-servicing-process-640.webp',
                'image_sm_width' => 640,
                'image_width' => 1152,
                'image_height' => 864,
                'image_alt' => 'Gloved technician placing a sediment filter cartridge into a clean blue pre-filter housing bowl beside RO tubing',
                'image_modifier' => '',
            ],
        ];

        $faqs = [
            [
                'question' => 'How do I request RO purifier repair or servicing information?',
                'answer' => 'Call +91 97306 02146 or message Aarav Enterprises on WhatsApp. Describe the issue or servicing requirement and we will discuss available arrangements with you.',
            ],
            [
                'question' => 'What information is helpful to share during a service enquiry?',
                'answer' => 'Sharing what is happening with your purifier, the make or model if known, and your locality in or around Rahatani helps make the conversation clear from the start.',
            ],
            [
                'question' => 'How are service arrangements and charges confirmed?',
                'answer' => 'Service arrangements and applicable charges are discussed directly during your enquiry once your requirement is understood.',
            ],
            [
                'question' => 'Where is Aarav Enterprises based for service enquiries?',
                'answer' => 'Aarav Enterprises is based at Dwarka Sai, Shatantai Apartment, Sai Sagar Colony, Rahatani, Pune, Maharashtra 411017.',
            ],
        ];

        $breadcrumbs = [
            ['label' => 'Home', 'url' => route('public.home')],
            ['label' => 'RO Services'],
        ];

        $pageSeo = PageSeo::forPage('services');
        $seo = $seoService->resolvePageMetadata('services', $pageSeo, $request);
        $schemaGraph = $structuredDataService->buildGraph($seo, $breadcrumbs);

        return view('public.services', [
            'services' => $services,
            'nearbyAreas' => config('business.pending.nearby_service_areas', []),
            'faqs' => $faqs,
            'breadcrumbs' => $breadcrumbs,
            'seo' => $seo,
            'schemaGraph' => $schemaGraph,
        ]);
    }
}
