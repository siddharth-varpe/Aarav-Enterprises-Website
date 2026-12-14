@php
    $pageTitle = $isEditing ? "Edit Article: {$blog->title}" : 'Create New Blog Article';
    $formAction = $isEditing ? route('admin.blogs.update', $blog->id) : route('admin.blogs.store');
    $supportingKeywordsText = old(
        'supporting_keywords_input',
        is_array($blog->supporting_keywords) ? implode(', ', $blog->supporting_keywords) : ''
    );
    $publishedAtValue = old(
        'published_at',
        $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : ''
    );
@endphp

<x-layouts::admin
    :title="$pageTitle"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Manage Blogs', 'url' => route('admin.blogs.index')],
        ['label' => $isEditing ? 'Edit Article' : 'Create Article'],
    ]"
>
    <div class="admin-page-head">
        <div>
            <h1>{{ $isEditing ? 'Edit Blog Article' : 'Create New Blog Article' }}</h1>
            <p class="text-small">Write content in clean Markdown, preview safely, and configure article SEO.</p>
        </div>

        <div class="cluster">
            @if ($isEditing)
                <a href="{{ route('admin.blogs.preview', $blog->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn--secondary">
                    Open Admin Preview
                </a>
                @if ($blog->isPublished())
                    <a href="{{ route('public.blog.show', $blog->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn--secondary">
                        View Live Article
                    </a>
                @endif
            @endif
        </div>
    </div>

    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" data-unsaved-guard>
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="editor-grid">
            {{-- Left Main Column: Article Content & SEO --}}
            <div class="stack stack--lg">
                <section class="admin-panel stack">
                    <h2 class="h3">Article Content</h2>

                    <x-form-input
                        name="title"
                        label="Article Title"
                        :value="$blog->title"
                        :required="true"
                        placeholder="Clear, descriptive headline for RO purifier customers"
                        data-slug-source
                    />

                    <div class="stack stack--sm">
                        <x-form-input
                            name="slug"
                            label="URL Slug"
                            :value="$blog->slug"
                            :required="true"
                            placeholder="ro-water-purifier-buying-guide"
                            help="Lowercase letters, numbers, and hyphens only. Forms /blog/{slug}."
                            data-slug-target
                            :data-auto-slug="$isEditing ? 'false' : 'true'"
                            :data-original-slug="$blog->slug"
                        />

                        @if ($isEditing && ($blog->status === 'published' || $blog->published_at !== null))
                            <div class="notice" data-slug-change-warning hidden>
                                <strong>Slug Change Notice:</strong> Changing this URL slug will automatically save a 301 redirect from <code>/blog/{{ $blog->slug }}</code> so existing links keep working.
                            </div>
                        @endif
                    </div>

                    <x-form-input
                        name="excerpt"
                        label="Short Excerpt / Introduction"
                        type="textarea"
                        :value="$blog->excerpt"
                        placeholder="Brief 1-2 sentence summary shown on the blog listing page and used as fallback meta description."
                    />

                    <div class="form-field">
                        <label for="field-body" class="form-label">
                            <span>Main Article Content (Markdown)</span>
                            <span class="form-label__required" aria-hidden="true">*</span>
                        </label>

                        <div class="markdown-toolbar">
                            <div class="markdown-toolbar__buttons" aria-label="Formatting Tools">
                                <button type="button" class="toolbar-btn" data-md-insert="h2">H2</button>
                                <button type="button" class="toolbar-btn" data-md-insert="h3">H3</button>
                                <button type="button" class="toolbar-btn" data-md-insert="bold">Bold</button>
                                <button type="button" class="toolbar-btn" data-md-insert="italic">Italic</button>
                                <button type="button" class="toolbar-btn" data-md-insert="ul">Bullets</button>
                                <button type="button" class="toolbar-btn" data-md-insert="ol">Numbered</button>
                                <button type="button" class="toolbar-btn" data-md-insert="link">Link</button>
                            </div>

                            <div class="markdown-toolbar__buttons">
                                <button type="button" class="toolbar-btn is-active" data-editor-tab="write">Write</button>
                                <button type="button" class="toolbar-btn" data-editor-tab="preview">Preview</button>
                            </div>
                        </div>

                        <textarea
                            id="field-body"
                            name="body"
                            required
                            class="form-control markdown-textarea"
                            data-markdown-input
                            data-preview-url="{{ route('admin.blogs.preview-markdown') }}"
                            @error('body') aria-invalid="true" @enderror
                        >{{ old('body', $blog->body) }}</textarea>

                        <div class="markdown-preview" data-markdown-preview hidden></div>

                        <p class="form-help">
                            Use <code>## Heading</code>, <code>### Subheading</code>, <code>- bullet item</code>, and <code>1. step</code>. HTML scripts and unsafe tags are stripped on save.
                        </p>
                        @error('body')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Article SEO Configuration --}}
                <section class="admin-panel stack">
                    <div>
                        <h2 class="h3">Article SEO Configuration</h2>
                        <p class="text-small">Optional search metadata overrides. Leave SEO Title or Meta Description blank to fall back cleanly to Title and Excerpt.</p>
                    </div>

                    <div class="stack stack--sm">
                        <x-form-input
                            name="seo_title"
                            label="SEO Title"
                            :value="$blog->seo_title"
                            placeholder="Optional custom title (recommended 50–60 characters)"
                            data-char-target="seo-title-count"
                        />
                        <span id="seo-title-count" class="form-help">0 characters</span>
                    </div>

                    <div class="stack stack--sm">
                        <x-form-input
                            name="meta_description"
                            label="Meta Description"
                            type="textarea"
                            :value="$blog->meta_description"
                            placeholder="Optional summary for search snippets (recommended 120–160 characters)"
                            data-char-target="meta-desc-count"
                        />
                        <span id="meta-desc-count" class="form-help">0 characters</span>
                    </div>

                    <div class="grid grid--2">
                        <x-form-input
                            name="focus_keyword"
                            label="Focus Keyword"
                            :value="$blog->focus_keyword"
                            placeholder="e.g. RO purifier maintenance"
                        />

                        <x-form-input
                            name="supporting_keywords_input"
                            label="Supporting Keywords"
                            :value="$supportingKeywordsText"
                            placeholder="Comma-separated editorial phrases"
                        />
                    </div>

                    <x-form-input
                        name="canonical_url"
                        label="Canonical URL Override (Optional)"
                        type="url"
                        :value="$blog->canonical_url"
                        placeholder="Leave blank to use this article's default URL"
                    />

                    <div class="form-field">
                        <label for="field-og_image" class="form-label">Social Sharing Image (Optional)</label>
                        @if ($blog->og_image_path)
                            <div class="image-preview-box">
                                <img src="{{ asset('storage/' . $blog->og_image_path) }}" alt="Current social sharing image">
                                <label class="checkbox-row" style="margin-top: var(--space-2);">
                                    <input type="checkbox" name="remove_og_image" value="1">
                                    <span>Remove current social sharing image</span>
                                </label>
                            </div>
                        @endif
                        <input id="field-og_image" name="og_image" type="file" accept="image/jpeg,image/png,image/webp" class="form-control" data-image-input="og-image-preview">
                        <div id="og-image-preview" class="image-preview-box" hidden></div>
                        <p class="form-help">Defaults to the Featured Image if omitted. JPG, PNG, or WebP up to 5 MB.</p>
                        @error('og_image')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="checkbox-row">
                        <input type="hidden" name="is_indexable" value="0">
                        <input type="checkbox" name="is_indexable" value="1" @checked(old('is_indexable', $blog->is_indexable ?? true))>
                        <span>Allow search engines to index this article when published</span>
                    </label>
                </section>
            </div>

            {{-- Right Sidebar: Publishing, Featured Image, SEO Guidance --}}
            <aside class="stack stack--lg">
                <section class="admin-panel stack">
                    <h2 class="h3">Publishing</h2>

                    <x-form-input
                        name="status"
                        label="Publication Status"
                        type="select"
                        :value="$blog->status ?? 'draft'"
                        :options="[
                            'draft' => 'Draft (Hidden from public)',
                            'published' => 'Published',
                        ]"
                    />

                    <div class="form-field">
                        <label for="field-published_at" class="form-label">Publication Date &amp; Time</label>
                        <input
                            id="field-published_at"
                            name="published_at"
                            type="datetime-local"
                            value="{{ $publishedAtValue }}"
                            class="form-control"
                        >
                        <p class="form-help">Future dates remain hidden publicly until the scheduled time arrives.</p>
                    </div>

                    <x-form-input
                        name="category_id"
                        label="Category"
                        type="select"
                        :value="$blog->category_id"
                        :options="['' => 'Uncategorized'] + $categories->pluck('name', 'id')->toArray()"
                    />

                    <x-form-input
                        name="author_name"
                        label="Author Name"
                        :value="$blog->author_name"
                        placeholder="Aarav Enterprises"
                    />

                    <label class="checkbox-row">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $blog->is_featured))>
                        <span>Feature this article at the top of the Blog page</span>
                    </label>

                    <div class="stack stack--sm" style="padding-top: var(--space-3); border-top: 1px solid var(--color-border-subtle);">
                        <button type="submit" name="submit_action" value="publish" class="btn btn--primary">
                            {{ $isEditing && $blog->status === 'published' ? 'Update & Keep Published' : 'Publish Article' }}
                        </button>
                        <button type="submit" name="submit_action" value="draft" class="btn btn--secondary">
                            Save as Draft
                        </button>
                        <button type="submit" name="submit_action" value="preview" class="btn btn--secondary">
                            Save &amp; Preview
                        </button>
                    </div>
                </section>

                <section class="admin-panel stack">
                    <h2 class="h3">Featured Image</h2>

                    @if ($blog->featured_image_path)
                        <div class="image-preview-box">
                            <img src="{{ asset('storage/' . $blog->featured_image_path) }}" alt="{{ $blog->featured_image_alt ?: $blog->title }}">
                            <label class="checkbox-row" style="margin-top: var(--space-2);">
                                <input type="checkbox" name="remove_featured_image" value="1">
                                <span>Remove current featured image</span>
                            </label>
                        </div>
                    @endif

                    <div class="form-field">
                        <label for="field-featured_image" class="form-label">Upload Featured Image</label>
                        <input
                            id="field-featured_image"
                            name="featured_image"
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            class="form-control"
                            data-image-input="featured-image-preview"
                        >
                        <div id="featured-image-preview" class="image-preview-box" hidden></div>
                        <p class="form-help">JPG, PNG, or WebP up to 5 MB. SVG files are rejected for security.</p>
                        @error('featured_image')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-form-input
                        name="featured_image_alt"
                        label="Featured Image Alt Text"
                        :value="$blog->featured_image_alt"
                        placeholder="Describe what appears in the photograph"
                    />
                </section>

                <section class="admin-panel stack">
                    <div>
                        <h2 class="h3">Editorial SEO Guidance</h2>
                        <p class="text-small">Helpful editorial checks only; not a search ranking guarantee.</p>
                    </div>

                    <ul class="seo-checklist" data-seo-checklist>
                        <li class="seo-checklist__item" data-seo-check="focus-title">
                            <span class="seo-checklist__dot" aria-hidden="true"></span>
                            <span>Focus keyword appears in title</span>
                        </li>
                        <li class="seo-checklist__item" data-seo-check="focus-intro">
                            <span class="seo-checklist__dot" aria-hidden="true"></span>
                            <span>Focus keyword appears in intro/excerpt</span>
                        </li>
                        <li class="seo-checklist__item" data-seo-check="title-len">
                            <span class="seo-checklist__dot" aria-hidden="true"></span>
                            <span>Title length between 25–65 characters</span>
                        </li>
                        <li class="seo-checklist__item" data-seo-check="desc-len">
                            <span class="seo-checklist__dot" aria-hidden="true"></span>
                            <span>Meta description between 70–165 characters</span>
                        </li>
                        <li class="seo-checklist__item" data-seo-check="slug-clean">
                            <span class="seo-checklist__dot" aria-hidden="true"></span>
                            <span>Readable URL slug format</span>
                        </li>
                        <li class="seo-checklist__item" data-seo-check="alt-present">
                            <span class="seo-checklist__dot" aria-hidden="true"></span>
                            <span>Featured image alt text provided</span>
                        </li>
                    </ul>
                </section>

                @if ($isEditing && $blog->slugRedirects->count() > 0)
                    <section class="admin-panel stack">
                        <h2 class="h3">Preserved Old URLs</h2>
                        <ul class="schema-list">
                            @foreach ($blog->slugRedirects as $redirect)
                                <li class="text-mono text-small">/blog/{{ $redirect->old_slug }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </aside>
        </div>
    </form>

    @if ($isEditing)
        <div class="admin-panel" style="margin-top: var(--space-6); display: flex; justify-content: space-between; align-items: center; gap: var(--space-4); flex-wrap: wrap;">
            <div>
                <strong style="color: var(--color-error);">Delete Article</strong>
                <p class="text-small">Permanently removes this article and unused uploaded images.</p>
            </div>
            <form method="POST" action="{{ route('admin.blogs.destroy', $blog->id) }}" data-confirm="Permanently delete this article?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn--danger">Delete Permanently</button>
            </form>
        </div>
    @endif
</x-layouts::admin>
