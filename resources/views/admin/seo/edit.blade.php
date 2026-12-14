@php
    $supportingKeywordsText = old(
        'supporting_keywords_input',
        is_array($pageSeo->supporting_keywords) ? implode(', ', $pageSeo->supporting_keywords) : ''
    );
    $pageDefaults = config("seo.defaults.{$pageSeo->page_key}", []);
    $defaultTitle = $pageDefaults['title'] ?? ($pageSeo->page_label . ' | ' . config('business.name'));
    $defaultDescription = $pageDefaults['description'] ?? (config('business.name') . ' - ' . config('business.category') . ' in Rahatani, Pune.');
    $checklist = $pageSeo->completionChecklist();
@endphp

<x-layouts::admin
    :title="'Edit SEO - ' . $pageSeo->page_label"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Page SEO', 'url' => route('admin.page-seo.index')],
        ['label' => $pageSeo->page_label],
    ]"
>
    <div class="admin-page-head">
        <div>
            <h1>SEO Settings: {{ $pageSeo->page_label }}</h1>
            <p class="text-small">Changes appear immediately in the server-rendered HTML for <span class="text-mono">{{ $publicUrl }}</span>.</p>
        </div>

        <a href="{{ $publicUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn--secondary">
            Open Public Page
        </a>
    </div>

    <div class="editor-grid">
        <form method="POST" action="{{ route('admin.page-seo.update', $pageSeo->page_key) }}" enctype="multipart/form-data" class="admin-panel stack" data-unsaved-guard>
            @csrf
            @method('PUT')

            <div class="stack stack--sm">
                <x-form-input
                    name="seo_title"
                    label="SEO Title"
                    :value="$pageSeo->seo_title"
                    placeholder="Leave blank to use the default page title"
                    data-char-target="page-seo-title-count"
                />
                <span id="page-seo-title-count" class="form-help">0 characters (recommended 50–65 characters)</span>
            </div>

            <div class="stack stack--sm">
                <x-form-input
                    name="meta_description"
                    label="Meta Description"
                    type="textarea"
                    :value="$pageSeo->meta_description"
                    placeholder="Leave blank to use the default page description"
                    data-char-target="page-meta-desc-count"
                />
                <span id="page-meta-desc-count" class="form-help">0 characters (recommended 120–160 characters)</span>
            </div>

            <div class="grid grid--2">
                <x-form-input
                    name="search_intent"
                    label="Search Intent"
                    type="select"
                    :value="old('search_intent', $pageSeo->search_intent)"
                    placeholder="Select primary search intent"
                    :options="$intentOptions"
                    help="Defines why visitors search for this page (prevents cannibalization across pages)."
                />

                <x-form-input
                    name="target_location"
                    label="Target Location (Optional)"
                    :value="old('target_location', $pageSeo->target_location)"
                    placeholder="e.g. Rahatani, Pune, Maharashtra"
                    help="Leave blank for general informational guides without local geographic focus."
                />
            </div>

            <x-form-input
                name="focus_keyword"
                label="Primary Focus Keyword"
                :value="old('focus_keyword', $pageSeo->focus_keyword)"
                placeholder="Primary editorial keyword for this page"
                help="Choose one primary keyword that best represents the search intent of this page. Supporting keywords should cover closely related searches."
            />

            <div class="form-field" data-keyword-tags-field>
                <label for="field-supporting_keywords_input" class="form-label">Supporting Keywords</label>

                <input
                    id="field-supporting_keywords_input"
                    name="supporting_keywords_input"
                    type="text"
                    value="{{ $supportingKeywordsText }}"
                    placeholder="Comma-separated related search phrases"
                    class="form-control @error('supporting_keywords_input') is-invalid @enderror"
                    data-keyword-tags-source
                >

                <div class="keyword-tags-widget" data-keyword-tags-widget hidden>
                    <div class="keyword-tags-list" data-keyword-tags-list aria-live="polite"></div>

                    <div class="keyword-tags-input-row">
                        <input
                            type="text"
                            class="form-control"
                            placeholder="Add a supporting keyword phrase and press Enter or comma"
                            aria-label="Add supporting keyword phrase"
                            maxlength="100"
                            data-keyword-tags-entry
                        >
                        <button type="button" class="btn btn--secondary btn--sm" data-keyword-tags-add>Add</button>
                    </div>
                </div>

                <p class="form-help">Press Enter or comma to add a keyword, click a tag to edit it, or click × to remove. Stored in the database for editorial guidance - never output as a meta keywords tag.</p>
                @error('supporting_keywords_input')
                    <p class="form-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <x-form-input
                name="canonical_url"
                label="Canonical URL Override (Optional)"
                type="url"
                :value="old('canonical_url', $pageSeo->canonical_url)"
                placeholder="{{ $publicUrl }}"
                help="Leave blank to automatically use this page's own URL."
            />

            <div class="form-field">
                <label for="field-og_image" class="form-label">Social Sharing Image (Optional)</label>
                @if ($pageSeo->og_image_path)
                    <div class="image-preview-box">
                        <img src="{{ asset('storage/' . $pageSeo->og_image_path) }}" alt="Current social sharing image for {{ $pageSeo->page_label }}">
                        <label class="checkbox-row" style="margin-top: var(--space-2);">
                            <input type="checkbox" name="remove_og_image" value="1">
                            <span>Remove current social sharing image</span>
                        </label>
                    </div>
                @endif
                <input id="field-og_image" name="og_image" type="file" accept="image/jpeg,image/png,image/webp" class="form-control" data-image-input="page-og-preview">
                <div id="page-og-preview" class="image-preview-box" hidden></div>
                @error('og_image')
                    <p class="form-error" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="stack stack--sm" style="padding: var(--space-4); background-color: var(--color-ice-tint); border: 1px solid var(--color-border-subtle); border-radius: var(--radius-sm);">
                <x-form-input
                    name="is_indexable"
                    label="Search Engine Indexing"
                    type="select"
                    :value="$pageSeo->is_indexable ? '1' : '0'"
                    :options="[
                        '1' => 'Indexable (index, follow) - Recommended',
                        '0' => 'Noindex (noindex, follow)',
                    ]"
                    data-indexable-select
                />

                <div data-noindex-confirm @if (old('is_indexable', $pageSeo->is_indexable ? '1' : '0') === '1') hidden @endif>
                    <label class="checkbox-row">
                        <input type="checkbox" name="confirm_noindex" value="1" @checked(old('confirm_noindex'))>
                        <span style="color: var(--color-error);">I confirm I want search engines NOT to index the {{ $pageSeo->page_label }} page.</span>
                    </label>
                    @error('confirm_noindex')
                        <p class="form-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="cluster">
                <x-button-primary type="submit">Save Page SEO</x-button-primary>
                <x-button-secondary :href="route('admin.page-seo.index')">Back to All Pages</x-button-secondary>
            </div>
        </form>

        <aside class="admin-panel stack">
            <h2 class="h3">Metadata Snippet Preview</h2>
            <p class="text-small">Approximate preview of how your title and description appear in search results.</p>

            <div
                class="serp-preview"
                data-serp-preview
                data-default-url="{{ $publicUrl }}"
                data-default-title="{{ $defaultTitle }}"
                data-default-desc="{{ $defaultDescription }}"
            >
                <span class="serp-preview__url" data-serp-url>{{ $pageSeo->canonical_url ?: $publicUrl }}</span>
                <span class="serp-preview__title" data-serp-title>{{ $pageSeo->seo_title ?: $defaultTitle }}</span>
                <span class="serp-preview__desc" data-serp-desc>{{ $pageSeo->meta_description ?: $defaultDescription }}</span>
            </div>

            <hr class="admin-divider">

            <div class="stack stack--sm">
                <h3 class="h4">Configuration Status</h3>
                <ul class="seo-status-list" data-page-seo-checklist>
                    <li class="{{ $checklist['seo_title'] ? 'is-met' : '' }}" data-page-seo-check="title">SEO title configured</li>
                    <li class="{{ $checklist['meta_description'] ? 'is-met' : '' }}" data-page-seo-check="description">Meta description configured</li>
                    <li class="{{ $checklist['focus_keyword'] ? 'is-met' : '' }}" data-page-seo-check="focus">Primary focus keyword assigned</li>
                    <li class="{{ $checklist['supporting_keywords'] ? 'is-met' : '' }}" data-page-seo-check="supporting">Supporting keywords added</li>
                    <li class="{{ $checklist['search_intent'] ? 'is-met' : '' }}" data-page-seo-check="intent">Search intent selected</li>
                </ul>
            </div>
        </aside>
    </div>
</x-layouts::admin>
