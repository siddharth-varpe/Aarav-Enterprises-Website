<x-layouts::admin
    title="Page SEO Settings"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Page SEO Settings'],
    ]"
>
    <div class="admin-page-head">
        <div>
            <h1>Page-Level SEO Settings</h1>
            <p class="text-small">Manage primary and supporting keywords, search intent, target location, and HTML metadata for all five public pages without editing source code.</p>
        </div>
    </div>

    <section class="admin-panel stack">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Page &amp; Route</th>
                        <th>SEO Title &amp; Meta Description</th>
                        <th>Focus &amp; Supporting Keywords</th>
                        <th>Intent &amp; Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pages as $page)
                        @php
                            $missingCount = $page->missingEssentialsCount();
                            $supporting = is_array($page->supporting_keywords) ? $page->supporting_keywords : [];
                            $visibleSupporting = array_slice($supporting, 0, 3);
                            $extraSupportingCount = max(0, count($supporting) - count($visibleSupporting));
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $page->page_label }}</strong>
                                <div class="text-small text-mono">{{ $page->routePath() }}</div>
                            </td>
                            <td class="seo-table-cell--wide">
                                <div class="text-small" style="color: var(--color-navy-primary); font-weight: 600;">
                                    {{ $page->seo_title ?: 'Using default page title' }}
                                </div>
                                <div class="text-small" style="margin-top: 2px;">
                                    {{ $page->meta_description ? \Illuminate\Support\Str::limit($page->meta_description, 105) : 'Using default meta description' }}
                                </div>
                            </td>
                            <td class="seo-table-cell--wide">
                                @if ($page->focus_keyword)
                                    <div class="text-small">
                                        <strong>Primary:</strong> {{ $page->focus_keyword }}
                                    </div>
                                @else
                                    <div class="text-small">Primary keyword not set</div>
                                @endif

                                @if (count($supporting) > 0)
                                    <div class="seo-chip-list" aria-label="Supporting keywords for {{ $page->page_label }}">
                                        @foreach ($visibleSupporting as $kw)
                                            <span class="seo-chip">{{ $kw }}</span>
                                        @endforeach
                                        @if ($extraSupportingCount > 0)
                                            <span class="seo-chip seo-chip--muted">+{{ $extraSupportingCount }} more</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if ($page->search_intent)
                                    <span class="badge badge--featured">{{ ucfirst($page->search_intent) }}</span>
                                @else
                                    <span class="badge badge--draft">Intent unset</span>
                                @endif
                                <div class="text-small" style="margin-top: 4px;">
                                    {{ $page->target_location ?: 'General / Non-local' }}
                                </div>
                            </td>
                            <td>
                                <div class="stack stack--sm">
                                    @if ($page->is_indexable)
                                        <span class="badge badge--published">Indexable</span>
                                    @else
                                        <span class="badge badge--warning">Noindex</span>
                                    @endif

                                    @if ($missingCount === 0)
                                        <span class="badge badge--published">Configured</span>
                                    @else
                                        <span class="badge badge--draft">{{ $missingCount }} field(s) unset</span>
                                    @endif

                                    @if ($page->canonical_url)
                                        <span class="text-small text-mono" title="{{ $page->canonical_url }}">Custom canonical</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.page-seo.edit', $page->page_key) }}" class="btn btn--primary btn--sm">
                                    Edit SEO
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layouts::admin>
