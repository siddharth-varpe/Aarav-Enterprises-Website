<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePageSeoRequest;
use App\Models\PageSeo;
use App\Services\BlogImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageSeoController extends Controller
{
    public function __construct(
        private readonly BlogImageService $imageService,
    ) {}

    public function index(): View
    {
        PageSeo::ensureDefaultsExist();

        $pages = PageSeo::query()
            ->orderByRaw("CASE page_key WHEN 'home' THEN 1 WHEN 'about' THEN 2 WHEN 'products' THEN 3 WHEN 'services' THEN 4 WHEN 'blog' THEN 5 ELSE 6 END")
            ->get();

        return view('admin.seo.index', [
            'pages' => $pages,
        ]);
    }

    public function edit(string $pageKey): View
    {
        PageSeo::ensureDefaultsExist();

        $pageSeo = PageSeo::query()->where('page_key', $pageKey)->firstOrFail();

        return view('admin.seo.edit', [
            'pageSeo' => $pageSeo,
            'publicUrl' => $this->resolvePublicUrl($pageSeo->page_key),
            'intentOptions' => PageSeo::SEARCH_INTENTS,
        ]);
    }

    public function update(UpdatePageSeoRequest $request, string $pageKey): RedirectResponse
    {
        PageSeo::ensureDefaultsExist();

        $pageSeo = PageSeo::query()->where('page_key', $pageKey)->firstOrFail();
        $data = $request->validated();

        $oldImageToCheck = null;
        $ogPath = $pageSeo->og_image_path;

        if ($request->boolean('remove_og_image') && $ogPath) {
            $oldImageToCheck = $ogPath;
            $ogPath = null;
        }

        if ($request->hasFile('og_image')) {
            if ($ogPath) {
                $oldImageToCheck = $ogPath;
            }
            $ogPath = $this->imageService->storeUploadedImage($request->file('og_image'), 'seo/og');
        }

        $pageSeo->update([
            'seo_title' => $data['seo_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'focus_keyword' => $data['focus_keyword'] ?? null,
            'supporting_keywords' => $request->has('supporting_keywords_input')
                ? $request->parsedSupportingKeywords()
                : $pageSeo->supporting_keywords,
            'search_intent' => array_key_exists('search_intent', $data)
                ? ($data['search_intent'] ?: null)
                : $pageSeo->search_intent,
            'target_location' => array_key_exists('target_location', $data)
                ? ($data['target_location'] ?: null)
                : $pageSeo->target_location,
            'canonical_url' => $data['canonical_url'] ?? null,
            'is_indexable' => (bool) $data['is_indexable'],
            'og_image_path' => $ogPath,
        ]);

        $this->imageService->deleteIfUnused($oldImageToCheck, ignorePageSeoId: $pageSeo->id);

        return redirect()
            ->route('admin.page-seo.edit', $pageSeo->page_key)
            ->with('status', "SEO settings updated for {$pageSeo->page_label}.");
    }

    private function resolvePublicUrl(string $pageKey): string
    {
        return match ($pageKey) {
            'home' => route('public.home'),
            'about' => route('public.about'),
            'products' => route('public.products'),
            'services' => route('public.services'),
            'blog' => route('public.blog.index'),
            default => url('/'),
        };
    }
}
