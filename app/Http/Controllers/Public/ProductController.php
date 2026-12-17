<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\SeoService;
use App\Services\StructuredDataService;
use App\Support\SafeDb;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(
        Request $request,
        SeoService $seoService,
        StructuredDataService $structuredDataService,
    ): View {
        $search = trim((string) $request->query('q', ''));
        $search = mb_substr($search, 0, 120);

        $categorySlug = trim((string) $request->query('category', ''));

        $catalogueState = SafeDb::run(function () use ($request, $search, $categorySlug) {
            $comparablePriceCount = Product::query()
                ->publiclyVisible()
                ->where('price_display_mode', Product::PRICE_SHOW)
                ->whereNotNull('price')
                ->count();
            $hasComparablePrices = $comparablePriceCount >= 2;

            $allowedSorts = ['featured', 'newest', 'name_asc'];
            if ($hasComparablePrices) {
                $allowedSorts[] = 'price_asc';
                $allowedSorts[] = 'price_desc';
            }

            $sort = (string) $request->query('sort', 'featured');
            if (! in_array($sort, $allowedSorts, true)) {
                $sort = 'featured';
            }

            $categories = ProductCategory::query()
                ->active()
                ->withCount(['products as published_products_count' => fn ($q) => $q->publiclyVisible()])
                ->orderBy('display_order')
                ->orderBy('name')
                ->get()
                ->filter(fn ($cat) => $cat->published_products_count > 0 || $cat->slug === $categorySlug)
                ->values();

            $activeCategory = $categorySlug !== ''
                ? $categories->firstWhere('slug', $categorySlug)
                : null;

            $hasPublishedProducts = Product::query()->publiclyVisible()->exists();

            $query = Product::query()
                ->publiclyVisible()
                ->with(['category', 'images', 'specifications']);

            if ($categorySlug !== '') {
                if ($activeCategory) {
                    $query->where('category_id', $activeCategory->id);
                } else {
                    // Unknown or inactive category filter must match zero items without exposing inactive groupings.
                    $query->whereRaw('1 = 0');
                }
            }

            if ($search !== '') {
                $like = SafeDb::likeOperator();
                $query->where(function ($sub) use ($search, $like) {
                    $sub->where('name', $like, "%{$search}%")
                        ->orWhere('brand', $like, "%{$search}%")
                        ->orWhere('model_number', $like, "%{$search}%")
                        ->orWhere('short_description', $like, "%{$search}%")
                        ->orWhereHas('category', function ($catQ) use ($search, $like) {
                            $catQ->where('is_active', true)->where('name', $like, "%{$search}%");
                        });
                });
            }

            match ($sort) {
                'newest' => $query->orderByDesc('published_at')->orderByDesc('id'),
                'name_asc' => $query->orderBy('name')->orderBy('display_order'),
                'price_asc' => $query->orderByRaw('CASE WHEN offer_price IS NOT NULL AND offer_price > 0 AND offer_price < price THEN offer_price ELSE price END ASC'),
                'price_desc' => $query->orderByRaw('CASE WHEN offer_price IS NOT NULL AND offer_price > 0 AND offer_price < price THEN offer_price ELSE price END DESC'),
                default => $query->orderByDesc('is_featured')->orderBy('display_order')->orderByDesc('published_at')->orderByDesc('id'),
            };

            $products = $query->paginate(9)->withQueryString();

            return [
                'hasComparablePrices' => $hasComparablePrices,
                'sort' => $sort,
                'categories' => $categories,
                'activeCategory' => $activeCategory,
                'hasPublishedProducts' => $hasPublishedProducts,
                'products' => $products,
            ];
        }, [
            'hasComparablePrices' => false,
            'sort' => 'featured',
            'categories' => collect(),
            'activeCategory' => null,
            'hasPublishedProducts' => false,
            'products' => (new LengthAwarePaginator([], 0, 9, 1, [
                'path' => $request->url(),
            ]))->withQueryString(),
        ]);

        [
            'hasComparablePrices' => $hasComparablePrices,
            'sort' => $sort,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'hasPublishedProducts' => $hasPublishedProducts,
            'products' => $products,
        ] = $catalogueState;

        $faqs = [
            [
                'question' => 'How can I check which RO water purifiers are currently available?',
                'answer' => 'Please contact Aarav Enterprises on WhatsApp or call +91 97306 02146. We will share currently available RO water purifier options directly based on your enquiry.',
            ],
            [
                'question' => 'How do I enquire about product price or specifications?',
                'answer' => 'Click the WhatsApp Enquiry button on any listed purifier or view full product details to check listed specifications and pricing preferences.',
            ],
            [
                'question' => 'What should I mention when sending a product enquiry?',
                'answer' => 'You can mention whether the purifier is for home or another setting and any preference you have in mind. We will discuss suitable available options with you.',
            ],
            [
                'question' => 'Can I visit the Rahatani location to discuss product options?',
                'answer' => 'Yes. You can call +91 97306 02146 ahead of your visit to Dwarka Sai, Shatantai Apartment, Sai Sagar Colony, Rahatani, Pune 411017.',
            ],
        ];

        $breadcrumbs = [
            ['label' => 'Home', 'url' => route('public.home')],
            ['label' => 'RO Products'],
        ];

        $pageSeo = PageSeo::forPage('products');
        $seo = $seoService->resolvePageMetadata('products', $pageSeo, $request);

        $isFilteredView = $search !== ''
            || $categorySlug !== ''
            || $sort !== 'featured'
            || (int) $request->query('page', 1) > 1;

        if ($isFilteredView && $seoService->isIndexingEnabled()) {
            $seo['robots'] = 'noindex, follow';
        }

        $schemaGraph = $structuredDataService->buildGraph($seo, $breadcrumbs);

        return view('public.products', [
            'products' => $products,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'hasPublishedProducts' => $hasPublishedProducts,
            'hasComparablePrices' => $hasComparablePrices,
            'isFilteredView' => $search !== '' || $categorySlug !== '' || $sort !== 'featured',
            'filters' => [
                'q' => $search,
                'category' => $categorySlug,
                'sort' => $sort,
            ],
            'selectionGuidance' => config('business.pending.product_selection_guidance'),
            'faqs' => $faqs,
            'breadcrumbs' => $breadcrumbs,
            'seo' => $seo,
            'schemaGraph' => $schemaGraph,
        ]);
    }
}
