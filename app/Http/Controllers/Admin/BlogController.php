<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBlogRequest;
use App\Http\Requests\Admin\UpdateBlogRequest;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogSlugRedirect;
use App\Services\BlogImageService;
use App\Services\MarkdownSanitizerService;
use App\Services\SeoService;
use App\Services\StructuredDataService;
use App\Support\SafeDb;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(
        private readonly MarkdownSanitizerService $markdownSanitizer,
        private readonly BlogImageService $imageService,
        private readonly SeoService $seoService,
        private readonly StructuredDataService $structuredDataService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $categoryId = $request->query('category');

        $blogs = Blog::query()
            ->with(['category', 'author'])
            ->when($search !== '', function ($query) use ($search) {
                $like = SafeDb::likeOperator();
                $query->where(function ($sub) use ($search, $like) {
                    $sub->where('title', $like, "%{$search}%")
                        ->orWhere('slug', $like, "%{$search}%")
                        ->orWhere('focus_keyword', $like, "%{$search}%");
                });
            })
            ->when(in_array($status, [Blog::STATUS_DRAFT, Blog::STATUS_PUBLISHED], true), fn ($q) => $q->where('status', $status))
            ->when($categoryId !== null && $categoryId !== '', fn ($q) => $q->where('category_id', (int) $categoryId))
            ->orderByDesc('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.blogs.index', [
            'blogs' => $blogs,
            'categories' => BlogCategory::query()->orderBy('name')->get(),
            'filters' => [
                'q' => $search,
                'status' => $status,
                'category' => $categoryId,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.blogs.form', [
            'blog' => new Blog([
                'status' => Blog::STATUS_DRAFT,
                'is_indexable' => true,
                'author_name' => auth()->user()?->name ?? config('business.name'),
            ]),
            'categories' => BlogCategory::query()->orderBy('name')->get(),
            'isEditing' => false,
        ]);
    }

    public function store(StoreBlogRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $action = $request->input('submit_action');
        $status = match ($action) {
            'publish' => Blog::STATUS_PUBLISHED,
            'draft' => Blog::STATUS_DRAFT,
            default => $data['status'],
        };

        $publishedAt = $data['published_at'] ?? null;
        if ($status === Blog::STATUS_PUBLISHED && ! $publishedAt) {
            $publishedAt = now();
        }

        $featuredPath = null;
        if ($request->hasFile('featured_image')) {
            $featuredPath = $this->imageService->storeUploadedImage($request->file('featured_image'), 'blog/featured');
        }

        $ogPath = null;
        if ($request->hasFile('og_image')) {
            $ogPath = $this->imageService->storeUploadedImage($request->file('og_image'), 'blog/og');
        }

        $blog = Blog::query()->create([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'body_html' => $this->markdownSanitizer->toSafeHtml($data['body']),
            'featured_image_path' => $featuredPath,
            'featured_image_alt' => $data['featured_image_alt'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'author_id' => $request->user()->id,
            'author_name' => $data['author_name'] ?? $request->user()->name,
            'status' => $status,
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'published_at' => $publishedAt,
            'seo_title' => $data['seo_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'focus_keyword' => $data['focus_keyword'] ?? null,
            'supporting_keywords' => $request->parsedSupportingKeywords(),
            'canonical_url' => $data['canonical_url'] ?? null,
            'og_image_path' => $ogPath,
            'is_indexable' => (bool) ($data['is_indexable'] ?? true),
        ]);

        if ($action === 'preview') {
            return redirect()
                ->route('admin.blogs.preview', $blog->id)
                ->with('status', 'Draft saved. Showing administrator preview.');
        }

        return redirect()
            ->route('admin.blogs.edit', $blog->id)
            ->with('status', $status === Blog::STATUS_PUBLISHED ? 'Article published.' : 'Draft saved.');
    }

    public function edit(int $id): View
    {
        $blog = Blog::query()->with('slugRedirects')->findOrFail($id);

        return view('admin.blogs.form', [
            'blog' => $blog,
            'categories' => BlogCategory::query()->orderBy('name')->get(),
            'isEditing' => true,
        ]);
    }

    public function update(UpdateBlogRequest $request, int $id): RedirectResponse
    {
        $blog = Blog::query()->findOrFail($id);
        $data = $request->validated();

        $action = $request->input('submit_action');
        $status = match ($action) {
            'publish' => Blog::STATUS_PUBLISHED,
            'draft' => Blog::STATUS_DRAFT,
            default => $data['status'],
        };

        $publishedAt = $data['published_at'] ?? $blog->published_at;
        if ($status === Blog::STATUS_PUBLISHED && ! $publishedAt) {
            $publishedAt = now();
        }

        $previousSlug = $blog->slug;
        $wasEverPublished = $blog->status === Blog::STATUS_PUBLISHED || $blog->published_at !== null;
        $newSlug = $data['slug'];

        $oldFeaturedToCheck = null;
        $featuredPath = $blog->featured_image_path;
        if ($request->boolean('remove_featured_image') && $featuredPath) {
            $oldFeaturedToCheck = $featuredPath;
            $featuredPath = null;
        }
        if ($request->hasFile('featured_image')) {
            if ($featuredPath) {
                $oldFeaturedToCheck = $featuredPath;
            }
            $featuredPath = $this->imageService->storeUploadedImage($request->file('featured_image'), 'blog/featured');
        }

        $oldOgToCheck = null;
        $ogPath = $blog->og_image_path;
        if ($request->boolean('remove_og_image') && $ogPath) {
            $oldOgToCheck = $ogPath;
            $ogPath = null;
        }
        if ($request->hasFile('og_image')) {
            if ($ogPath) {
                $oldOgToCheck = $ogPath;
            }
            $ogPath = $this->imageService->storeUploadedImage($request->file('og_image'), 'blog/og');
        }

        DB::transaction(function () use (
            $blog,
            $data,
            $status,
            $publishedAt,
            $featuredPath,
            $ogPath,
            $request,
            $previousSlug,
            $newSlug,
            $wasEverPublished
        ): void {
            $blog->update([
                'title' => $data['title'],
                'slug' => $newSlug,
                'excerpt' => $data['excerpt'] ?? null,
                'body' => $data['body'],
                'body_html' => $this->markdownSanitizer->toSafeHtml($data['body']),
                'featured_image_path' => $featuredPath,
                'featured_image_alt' => $data['featured_image_alt'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'author_name' => $data['author_name'] ?? $blog->author_name,
                'status' => $status,
                'is_featured' => (bool) ($data['is_featured'] ?? false),
                'published_at' => $publishedAt,
                'seo_title' => $data['seo_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'focus_keyword' => $data['focus_keyword'] ?? null,
                'supporting_keywords' => $request->parsedSupportingKeywords(),
                'canonical_url' => $data['canonical_url'] ?? null,
                'og_image_path' => $ogPath,
                'is_indexable' => (bool) ($data['is_indexable'] ?? true),
            ]);

            if ($previousSlug !== $newSlug) {
                // Remove any historical redirect matching the new active slug to avoid loops.
                BlogSlugRedirect::query()->where('old_slug', $newSlug)->delete();

                if ($wasEverPublished || $status === Blog::STATUS_PUBLISHED) {
                    BlogSlugRedirect::query()->updateOrCreate(
                        ['old_slug' => $previousSlug],
                        ['blog_id' => $blog->id]
                    );
                }
            }
        });

        $this->imageService->deleteIfUnused($oldFeaturedToCheck, ignoreBlogId: $blog->id);
        $this->imageService->deleteIfUnused($oldOgToCheck, ignoreBlogId: $blog->id);

        if ($action === 'preview') {
            return redirect()
                ->route('admin.blogs.preview', $blog->id)
                ->with('status', 'Changes saved. Showing administrator preview.');
        }

        return redirect()
            ->route('admin.blogs.edit', $blog->id)
            ->with('status', 'Article updated.');
    }

    public function publish(int $id): RedirectResponse
    {
        $blog = Blog::query()->findOrFail($id);

        $blog->update([
            'status' => Blog::STATUS_PUBLISHED,
            'published_at' => $blog->published_at ?? now(),
        ]);

        return back()->with('status', 'Article published.');
    }

    public function unpublish(int $id): RedirectResponse
    {
        $blog = Blog::query()->findOrFail($id);

        $blog->update([
            'status' => Blog::STATUS_DRAFT,
        ]);

        return back()->with('status', 'Article unpublished and moved to drafts.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $blog = Blog::query()->findOrFail($id);
        $featuredPath = $blog->featured_image_path;
        $ogPath = $blog->og_image_path;

        $blog->delete();

        $this->imageService->deleteIfUnused($featuredPath);
        $this->imageService->deleteIfUnused($ogPath);

        return redirect()
            ->route('admin.blogs.index')
            ->with('status', 'Article deleted.');
    }

    public function preview(int $id): View
    {
        $blog = Blog::query()->with(['category', 'author'])->findOrFail($id);
        $breadcrumbs = [
            ['label' => 'Home', 'url' => route('public.home')],
            ['label' => 'Blog', 'url' => route('public.blog.index')],
            ['label' => $blog->title],
        ];
        $seo = $this->seoService->resolveBlogMetadata($blog, isPreview: true);
        $schemaGraph = $this->structuredDataService->buildGraph($seo, $breadcrumbs, blog: $blog, isPreview: true);

        return view('public.blog.show', [
            'article' => $blog->toPublicViewData(),
            'relatedArticles' => [],
            'breadcrumbs' => $breadcrumbs,
            'seo' => $seo,
            'schemaGraph' => $schemaGraph,
            'isAdminPreview' => true,
            'blogId' => $blog->id,
            'blogStatus' => $blog->status,
        ]);
    }

    public function previewMarkdown(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'markdown' => ['nullable', 'string', 'max:100000'],
        ]);

        $html = $this->markdownSanitizer->toSafeHtml((string) ($validated['markdown'] ?? ''));

        return response()->json([
            'html' => $html,
        ]);
    }
}
