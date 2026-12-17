<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogSlugRedirect;
use App\Models\PageSeo;
use App\Services\SeoService;
use App\Services\StructuredDataService;
use App\Support\SafeDb;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(
        Request $request,
        SeoService $seoService,
        StructuredDataService $structuredDataService,
    ): View {
        $categorySlug = trim((string) $request->query('category', ''));
        $searchQuery = mb_substr(trim((string) $request->query('q', '')), 0, 120);

        $blogState = SafeDb::run(function () use ($request, $categorySlug, $searchQuery) {
            $activeCategory = $categorySlug !== ''
                ? BlogCategory::query()->where('slug', $categorySlug)->first()
                : null;

            $featuredModel = null;
            if (! $activeCategory && $searchQuery === '' && (int) $request->query('page', 1) === 1) {
                $featuredModel = Blog::query()
                    ->published()
                    ->with(['category', 'author'])
                    ->where('is_featured', true)
                    ->orderByDesc('published_at')
                    ->first();
            }

            $articles = Blog::query()
                ->published()
                ->with(['category', 'author'])
                ->when($activeCategory, fn ($q) => $q->where('category_id', $activeCategory->id))
                ->when($searchQuery !== '', function ($query) use ($searchQuery) {
                    $like = SafeDb::likeOperator();
                    $query->where(function ($sub) use ($searchQuery, $like) {
                        $sub->where('title', $like, "%{$searchQuery}%")
                            ->orWhere('excerpt', $like, "%{$searchQuery}%")
                            ->orWhere('body', $like, "%{$searchQuery}%");
                    });
                })
                ->when($featuredModel, fn ($q) => $q->where('id', '!=', $featuredModel->id))
                ->orderByDesc('published_at')
                ->paginate(9)
                ->withQueryString()
                ->through(fn (Blog $blog) => $blog->toPublicViewData());

            $categories = BlogCategory::query()
                ->whereHas('blogs', fn ($q) => $q->published())
                ->orderBy('name')
                ->get();

            return [
                'activeCategory' => $activeCategory,
                'featuredModel' => $featuredModel,
                'articles' => $articles,
                'categories' => $categories,
            ];
        }, [
            'activeCategory' => null,
            'featuredModel' => null,
            'articles' => (new LengthAwarePaginator([], 0, 9, 1, [
                'path' => $request->url(),
            ]))->withQueryString(),
            'categories' => collect(),
        ]);

        [
            'activeCategory' => $activeCategory,
            'featuredModel' => $featuredModel,
            'articles' => $articles,
            'categories' => $categories,
        ] = $blogState;

        $breadcrumbs = [
            ['label' => 'Home', 'url' => route('public.home')],
            ['label' => 'Blog'],
        ];

        $pageSeo = PageSeo::forPage('blog');
        $seo = $seoService->resolvePageMetadata('blog', $pageSeo, $request);

        // Filtered category or search views should not be indexed as duplicate listing URLs
        if (($activeCategory || $searchQuery !== '') && $seoService->isIndexingEnabled()) {
            $seo['robots'] = 'noindex, follow';
        }

        $schemaGraph = $structuredDataService->buildGraph($seo, $breadcrumbs);

        return view('public.blog.index', [
            'featuredArticle' => $featuredModel?->toPublicViewData(),
            'articles' => $articles,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'searchQuery' => $searchQuery,
            'breadcrumbs' => $breadcrumbs,
            'seo' => $seo,
            'schemaGraph' => $schemaGraph,
        ]);
    }

    public function show(
        string $slug,
        SeoService $seoService,
        StructuredDataService $structuredDataService,
    ): View|RedirectResponse {
        $blog = SafeDb::run(fn () => Blog::query()
            ->published()
            ->with(['category', 'author'])
            ->where('slug', $slug)
            ->first());

        if (! $blog) {
            $redirect = SafeDb::run(fn () => BlogSlugRedirect::query()
                ->with('blog')
                ->where('old_slug', $slug)
                ->first());

            if ($redirect && $redirect->blog && $redirect->blog->isPublished()) {
                return redirect()->route('public.blog.show', ['slug' => $redirect->blog->slug], 301);
            }

            abort(404);
        }

        $related = Blog::query()
            ->published()
            ->with(['category', 'author'])
            ->where('id', '!=', $blog->id)
            ->when($blog->category_id, fn ($q) => $q->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$blog->category_id]))
            ->orderByDesc('published_at')
            ->limit(3)
            ->get()
            ->map(fn (Blog $item) => $item->toPublicViewData())
            ->all();

        $breadcrumbs = [
            ['label' => 'Home', 'url' => route('public.home')],
            ['label' => 'Blog', 'url' => route('public.blog.index')],
            ['label' => $blog->title],
        ];

        $seo = $seoService->resolveBlogMetadata($blog, isPreview: false);
        $schemaGraph = $structuredDataService->buildGraph($seo, $breadcrumbs, blog: $blog, isPreview: false);

        return view('public.blog.show', [
            'article' => $blog->toPublicViewData(),
            'relatedArticles' => $related,
            'breadcrumbs' => $breadcrumbs,
            'seo' => $seo,
            'schemaGraph' => $schemaGraph,
        ]);
    }
}
