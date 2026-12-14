<x-layouts::app
    title="RO Water Purifiers"
    description="Looking for an RO water purifier in Rahatani, Pune? Contact Aarav Enterprises to enquire about available RO water purifier products and options."
    :seo="$seo ?? null"
    :schema-graph="$schemaGraph ?? null"
>
    {{-- SECTION 1: COMPACT E-COMMERCE SHOWROOM HEADER (~140px desktop) --}}
    <section class="catalogue-header">
        <div class="container">
            <div class="catalogue-header__copy">
                <span class="eyebrow">RO Water Purifier Sales &bull; Rahatani, Pune</span>
                <h1 class="catalogue-header__title">RO Water Purifiers</h1>
                <p class="catalogue-header__lead">
                    Explore domestic RO water purifier options from Aarav Enterprises in Rahatani, Pune, or enquire directly about available products and pricing.
                </p>
            </div>
        </div>
    </section>

    {{-- SECTION 2: DYNAMIC PRODUCT CATALOGUE, CATEGORY STRIP, TOOLBAR & 4-COLUMN GRID --}}
    <section class="catalogue-stage section--white" id="catalogue" aria-label="RO Water Purifier Catalogue">
        <div class="container">
        @if ($hasPublishedProducts)
            <div class="stack stack--md">
                {{-- Category Navigation Strip --}}
                @if ($categories->count() > 0)
                    <nav class="catalogue-categories" aria-label="Product Categories">
                        <a
                            href="{{ route('public.products', array_filter(['q' => $filters['q'] ?: null, 'sort' => $filters['sort'] !== 'featured' ? $filters['sort'] : null])) }}"
                            class="category-pill {{ $filters['category'] === '' ? 'category-pill--active' : '' }}"
                            @if ($filters['category'] === '') aria-current="true" @endif
                        >
                            All Products
                        </a>

                        @foreach ($categories as $category)
                            @php
                                $isSelected = $filters['category'] === $category->slug;
                            @endphp
                            <a
                                href="{{ route('public.products', array_filter([
                                    'category' => $category->slug,
                                    'q' => $filters['q'] ?: null,
                                    'sort' => $filters['sort'] !== 'featured' ? $filters['sort'] : null,
                                ])) }}"
                                class="category-pill {{ $isSelected ? 'category-pill--active' : '' }}"
                                @if ($isSelected) aria-current="true" @endif
                            >
                                <span>{{ $category->name }}</span>
                                @if ($category->published_products_count > 0)
                                    <span class="category-pill__count tabular-nums">{{ $category->published_products_count }}</span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                @endif

                {{-- E-Commerce Shopping Toolbar: Left Result Count | Center Search | Right Sort --}}
                <div class="catalogue-shopbar">
                    <div class="catalogue-shopbar__meta">
                        <p class="catalogue-shopbar__count">
                            Showing <strong class="tabular-nums">{{ $products->total() }}</strong> {{ $products->total() === 1 ? 'product' : 'products' }}
                            @if ($activeCategory)
                                in <strong>{{ $activeCategory->name }}</strong>
                            @endif
                            @if ($filters['q'] !== '')
                                matching &ldquo;{{ $filters['q'] }}&rdquo;
                            @endif
                        </p>
                        @if ($isFilteredView)
                            <a href="{{ route('public.products') }}" class="catalogue-shopbar__reset">Clear filters</a>
                        @endif
                    </div>

                    <button
                        type="button"
                        class="btn btn--secondary btn--sm catalogue-filter-toggle"
                        aria-expanded="{{ $filters['q'] !== '' || $filters['sort'] !== 'featured' ? 'true' : 'false' }}"
                        aria-controls="catalogue-toolbar-controls"
                        data-catalogue-filter-toggle
                    >
                        Search &amp; Sort
                    </button>

                    <form
                        id="catalogue-toolbar-controls"
                        method="GET"
                        action="{{ route('public.products') }}"
                        class="catalogue-toolbar {{ $filters['q'] !== '' || $filters['sort'] !== 'featured' ? 'is-open' : '' }}"
                        role="search"
                        aria-label="Search and Sort Products"
                        data-catalogue-filter-panel
                    >
                        @if ($filters['category'] !== '')
                            <input type="hidden" name="category" value="{{ $filters['category'] }}">
                        @endif

                        <div class="catalogue-toolbar__search">
                            <label for="catalogue-search" class="sr-only">Search Products</label>
                            <input
                                id="catalogue-search"
                                type="search"
                                name="q"
                                value="{{ $filters['q'] }}"
                                placeholder="Search purifier name or category..."
                                maxlength="120"
                                class="form-control"
                            >
                            <button type="submit" class="btn btn--primary btn--sm">Search</button>
                        </div>

                        <div class="catalogue-toolbar__sort">
                            <label for="catalogue-sort" class="sr-only">Sort Products</label>
                            <select id="catalogue-sort" name="sort" class="form-control" data-catalogue-sort>
                                <option value="featured" @selected($filters['sort'] === 'featured')>Sort: Featured</option>
                                <option value="newest" @selected($filters['sort'] === 'newest')>Sort: Newest</option>
                                <option value="name_asc" @selected($filters['sort'] === 'name_asc')>Sort: Name (A–Z)</option>
                                @if (! empty($hasComparablePrices))
                                    <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Price: Low to High</option>
                                    <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Price: High to Low</option>
                                @endif
                            </select>
                        </div>
                    </form>
                </div>

                {{-- Product Grid --}}
                @if ($products->count() > 0)
                    <div class="product-grid">
                        @foreach ($products as $product)
                            @php
                                $pricing = $product->resolvedPricing();
                                $gallery = $product->galleryItems();
                                $modalTplId = 'product-modal-' . $product->slug;
                            @endphp

                            <article class="product-card {{ $product->is_featured ? 'product-card--featured' : '' }}" id="product-{{ $product->slug }}">
                                <div class="product-card__media">
                                    @if ($product->mainThumbUrl())
                                        <img
                                            src="{{ $product->mainThumbUrl() }}"
                                            alt="{{ $product->resolvedMainImageAlt() }}"
                                            width="480"
                                            height="480"
                                            loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}"
                                            decoding="async"
                                            class="product-card__img"
                                        >
                                    @else
                                        <div class="product-card__no-photo" aria-hidden="true">
                                            <span>Photograph Pending</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="product-card__body">
                                    <div class="product-card__badges">
                                        @if ($product->category)
                                            <span class="eyebrow">{{ $product->category->name }}</span>
                                        @endif
                                        @if (! $product->is_demo && $product->is_featured)
                                            <span class="product-tag product-tag--featured">Featured</span>
                                        @endif
                                    </div>

                                    <h3 class="product-card__title">{{ $product->name }}</h3>

                                    @if ($product->brand || $product->model_number)
                                        <p class="product-card__meta text-small">
                                            {{ collect([$product->brand, $product->model_number])->filter()->implode(' • ') }}
                                        </p>
                                    @endif

                                    @if ($pricing !== null)
                                        <div class="product-card__commercial">
                                            <div class="product-card__price">
                                                @if ($pricing['mode'] === 'contact')
                                                    <span class="product-price__contact">{{ $pricing['label'] }}</span>
                                                @else
                                                    <strong class="product-price__main tabular-nums">{{ $pricing['label'] }}</strong>
                                                    @if ($pricing['regular'])
                                                        <span class="product-price__strike tabular-nums">{{ $pricing['regular'] }}</span>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="product-card__footer stack stack--sm">
                                    <div class="product-card__actions">
                                        <button
                                            type="button"
                                            class="btn btn--secondary btn--sm"
                                            data-product-open="{{ $modalTplId }}"
                                        >
                                            View Details
                                        </button>

                                        <x-contact-action
                                            channel="whatsapp"
                                            label="WhatsApp Enquiry"
                                            :message="$product->whatsappEnquiryMessage()"
                                            :aria-label="'Enquire about ' . $product->name . ' on WhatsApp'"
                                            title="WhatsApp Enquiry"
                                            class="product-card__wa-btn"
                                        />
                                    </div>

                                    {{-- Non-JavaScript Progressive Disclosure Fallback --}}
                                    <details class="product-card__nojs-details">
                                        <summary class="text-small">Full Details &amp; Specifications</summary>
                                        <div class="stack stack--sm" style="margin-top: var(--space-3);">
                                            @if ($product->is_demo)
                                                <p class="product-demo-note">{{ \App\Models\Product::DEMO_CATALOGUE_DISCLAIMER }}</p>
                                            @endif
                                            <span class="product-availability product-availability--{{ $product->availability_status }}">
                                                {{ $product->availabilityLabel() }}
                                            </span>
                                            @if ($product->full_description_html)
                                                <div class="article-prose text-small">{!! $product->full_description_html !!}</div>
                                            @endif
                                            @if ($product->specifications->count() > 0)
                                                <dl class="meta-list">
                                                    @foreach ($product->specifications as $spec)
                                                        <div class="meta-list__row">
                                                            <dt>{{ $spec->spec_name }}</dt>
                                                            <dd>{{ $spec->spec_value }}</dd>
                                                        </div>
                                                    @endforeach
                                                </dl>
                                            @endif
                                        </div>
                                    </details>
                                </div>

                                {{-- Server-Rendered Product Detail Payload for Accessible Modal --}}
                                <template id="{{ $modalTplId }}">
                                    <div class="product-modal-content">
                                        <div class="product-modal__media">
                                            @if (count($gallery) > 0)
                                                <div class="product-modal__stage">
                                                    <img
                                                        src="{{ $gallery[0]['url'] }}"
                                                        alt="{{ $gallery[0]['alt'] }}"
                                                        class="product-modal__main-img"
                                                        data-gallery-stage
                                                    >
                                                </div>
                                                @if (count($gallery) > 1)
                                                    <div class="product-modal__thumbs" role="group" aria-label="Additional Product Photographs">
                                                        @foreach ($gallery as $gIdx => $photo)
                                                            <button
                                                                type="button"
                                                                class="product-modal__thumb-btn {{ $gIdx === 0 ? 'is-active' : '' }}"
                                                                data-gallery-thumb="{{ $photo['url'] }}"
                                                                data-gallery-alt="{{ $photo['alt'] }}"
                                                                aria-label="View photograph {{ $gIdx + 1 }}"
                                                            >
                                                                <img src="{{ $photo['thumb_url'] }}" alt="">
                                                            </button>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            @else
                                                <div class="product-card__no-photo product-card__no-photo--tall">
                                                    <span>No Photograph Uploaded</span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="product-modal__info stack">
                                            <div class="product-card__badges">
                                                @if ($product->category)
                                                    <span class="eyebrow">{{ $product->category->name }}</span>
                                                @endif
                                                <div class="cluster">
                                                    @if ($product->is_demo)
                                                        <span class="product-tag product-tag--demo">Sample</span>
                                                    @endif
                                                    @if ($product->is_featured)
                                                        <span class="product-tag product-tag--featured">Featured</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <h2 id="product-dialog-title" class="h3">{{ $product->name }}</h2>

                                            @if ($product->is_demo)
                                                <p class="product-demo-note">{{ \App\Models\Product::DEMO_CATALOGUE_DISCLAIMER }}</p>
                                            @endif

                                            @if ($product->brand || $product->model_number)
                                                <p class="text-small product-card__meta">
                                                    @if ($product->brand)
                                                        <strong>Brand:</strong> {{ $product->brand }}
                                                    @endif
                                                    @if ($product->brand && $product->model_number)
                                                        &nbsp;&bull;&nbsp;
                                                    @endif
                                                    @if ($product->model_number)
                                                        <strong>Model:</strong> {{ $product->model_number }}
                                                    @endif
                                                </p>
                                            @endif

                                            <div class="product-card__commercial">
                                                @if ($pricing !== null)
                                                    <div class="product-card__price">
                                                        @if ($pricing['mode'] === 'contact')
                                                            <span class="product-price__contact">{{ $pricing['label'] }}</span>
                                                        @else
                                                            <strong class="product-price__main tabular-nums">{{ $pricing['label'] }}</strong>
                                                            @if ($pricing['regular'])
                                                                <span class="product-price__strike tabular-nums">{{ $pricing['regular'] }}</span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                @endif

                                                <span class="product-availability product-availability--{{ $product->availability_status }}">
                                                    {{ $product->availabilityLabel() }}
                                                </span>
                                            </div>

                                            @if ($product->short_description)
                                                <p class="text-body">{{ $product->short_description }}</p>
                                            @endif

                                            @if ($product->full_description_html)
                                                <div class="article-prose">{!! $product->full_description_html !!}</div>
                                            @endif

                                            @if ($product->specifications->count() > 0)
                                                <div class="stack stack--sm">
                                                    <h3 class="eyebrow">Specifications</h3>
                                                    <dl class="meta-list">
                                                        @foreach ($product->specifications as $spec)
                                                            <div class="meta-list__row">
                                                                <dt>{{ $spec->spec_name }}</dt>
                                                                <dd>{{ $spec->spec_value }}</dd>
                                                            </div>
                                                        @endforeach
                                                    </dl>
                                                </div>
                                            @endif

                                            <div class="contact-actions" style="padding-top: var(--space-3);">
                                                <x-contact-action
                                                    channel="whatsapp"
                                                    label="Enquire on WhatsApp"
                                                    :message="$product->whatsappEnquiryMessage()"
                                                />
                                                <x-contact-action channel="phone" label="Call {{ config('business.contact.phone_display') }}" />
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </article>
                        @endforeach
                    </div>

                    @if ($products->hasPages())
                        <nav class="pagination-bar" aria-label="Product Catalogue Pagination">
                            {{ $products->links() }}
                        </nav>
                    @endif
                @else
                    <div class="catalogue-no-results stack">
                        <h3>No Matching RO Products Found</h3>
                        <p class="text-body">
                            No published products matched your current category or search selection. Reset filters to view all published RO purifiers or message Aarav Enterprises directly.
                        </p>
                        <div class="contact-actions">
                            <x-button-primary :href="route('public.products')">Show All Products</x-button-primary>
                            <x-contact-action
                                channel="whatsapp"
                                label="Ask on WhatsApp"
                                message="Hello Aarav Enterprises, I am looking for an RO water purifier and would like to know available options."
                            />
                        </div>
                    </div>
                @endif
            </div>
        @else
            <div class="empty-catalogue">
                <div class="empty-catalogue__intro stack">
                    <span class="eyebrow">Product Listings Pending Owner Confirmation</span>
                    <h3>Enquire Directly for Current RO Purifier Availability</h3>
                    <p class="text-body">
                        Looking for an RO water purifier? Contact Aarav Enterprises to enquire about available products. Verified product models, specifications, and owner-approved details are being prepared for online display.
                    </p>
                    <div class="contact-actions">
                        <x-contact-action
                            channel="whatsapp"
                            label="Enquire About Products"
                            message="Hello Aarav Enterprises, please share details of available RO water purifiers."
                        />
                        <x-contact-action channel="phone" label="Call {{ config('business.contact.phone_display') }}" />
                    </div>
                </div>

                <div class="empty-catalogue__aside stack">
                    <figure class="empty-catalogue__media">
                        <img
                            src="{{ asset('assets/images/services/water-filtration-equipment.webp') }}"
                            srcset="{{ asset('assets/images/services/water-filtration-equipment-640.webp') }} 640w, {{ asset('assets/images/services/water-filtration-equipment.webp') }} 1152w"
                            sizes="(min-width: 48rem) 34vw, 92vw"
                            alt="Internal reverse osmosis membrane cylinder, carbon filter cartridges, blue filter housing, fittings, and white tubing"
                            width="1152"
                            height="864"
                            loading="lazy"
                            decoding="async"
                            class="media-frame__img"
                        >
                    </figure>

                    <div class="empty-catalogue__schema">
                        <span class="eyebrow">Catalogue Framework Ready For</span>
                        <ul class="schema-list">
                            <li>Product Name &amp; Brand</li>
                            <li>Confirmed Model Details</li>
                            <li>Verified Product Photographs</li>
                            <li>Approved Specifications &amp; Pricing</li>
                            <li>Direct WhatsApp Product Enquiry</li>
                        </ul>
                    </div>
                </div>
            </div>
        @endif
        </div>
    </section>

    {{-- SECTION 3: PRODUCT ENQUIRY --}}
    <x-section surface="ice">
        <div class="editorial-split">
            <div class="stack stack--sm">
                <span class="eyebrow">Product Enquiries</span>
                <h2>How to Check Product Availability</h2>
            </div>
            <div class="stack">
                <p class="text-body">
                    Every household or workplace has different space and usage preferences. Contact Aarav Enterprises on WhatsApp, telephone, or email ({{ config('business.contact.email') }}) to check which RO water purifier options are available and discuss what suits your setting.
                </p>
                <div class="cluster">
                    <x-contact-action
                        channel="whatsapp"
                        label="Enquire About Products"
                        message="Hello Aarav Enterprises, I am looking to buy an RO water purifier and would like to know available options."
                    />
                    <x-button-secondary :href="route('public.services')">Need RO Service Instead?</x-button-secondary>
                    <x-button-secondary :href="route('public.blog.index')">Read Buying Guides</x-button-secondary>
                </div>
            </div>
        </div>
    </x-section>

    {{-- SECTION 4: PRODUCT SELECTION GUIDANCE --}}
    <x-section
        surface="white"
        eyebrow="Buyer Guidance"
        heading="Product Selection Guidance"
    >
        @if ($selectionGuidance)
            <div class="stack">
                <p class="text-body">{{ $selectionGuidance }}</p>
            </div>
        @else
            <div class="grid grid--3">
                <x-card eyebrow="01 / Usage Context" title="Share Your Setting">
                    <p class="text-body">
                        Let us know whether the purifier is needed for a home kitchen or another premises when you call or message.
                    </p>
                </x-card>
                <x-card eyebrow="02 / Space & Placement" title="Mention Placement Preferences">
                    <p class="text-body">
                        Discuss your preferred placement area so available RO purifier formats can be explained clearly.
                    </p>
                </x-card>
                <x-card eyebrow="03 / Verified Options" title="Confirm Details Directly">
                    <p class="text-body">
                        Owner-approved buying guidance and model comparisons will be added to this section once confirmed.
                    </p>
                </x-card>
            </div>
        @endif
    </x-section>

    {{-- SECTION 5: FAQ --}}
    <x-section surface="ice">
        <div class="faq-layout">
            <div class="stack stack--sm">
                <span class="eyebrow">Product Questions</span>
                <h2>Product Enquiry FAQs</h2>
                <p class="text-body">
                    Helpful answers on how product availability and enquiries work at Aarav Enterprises.
                </p>
            </div>

            <x-faq-list :items="$faqs" />
        </div>
    </x-section>

    {{-- SECTION 6: FINAL CTA --}}
    <x-section surface="navy-secondary" spacing="spacious">
        <div class="cta-banner">
            <div class="stack">
                <span class="eyebrow">Direct Product Enquiry</span>
                <h2>Ready to Enquire About an RO Water Purifier?</h2>
                <p class="text-lead">
                    Reach Aarav Enterprises in Rahatani, Pune by WhatsApp or phone for current product availability.
                </p>
            </div>
            <div class="contact-actions">
                <x-contact-action
                    channel="whatsapp"
                    label="Enquire on WhatsApp"
                    message="Hello Aarav Enterprises, I would like to enquire about RO water purifiers."
                />
                <x-contact-action channel="phone" label="Call Now" />
            </div>
        </div>
    </x-section>

    {{-- ACCESSIBLE PRODUCT DETAILS DIALOG --}}
    <dialog
        id="product-detail-dialog"
        class="product-dialog"
        aria-labelledby="product-dialog-title"
        aria-modal="true"
    >
        <div class="product-dialog__frame">
            <div class="product-dialog__header">
                <span class="eyebrow">Product Details</span>
                <button
                    type="button"
                    class="product-dialog__close"
                    data-product-close
                    aria-label="Close product details"
                >
                    Close
                </button>
            </div>
            <div class="product-dialog__body" data-product-dialog-body></div>
        </div>
    </dialog>
</x-layouts::app>
