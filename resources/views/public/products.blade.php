<x-layouts::app
    title="RO Water Purifiers"
    description="Looking for an RO water purifier in Rahatani, Pune? Contact Aarav Enterprises to enquire about available RO water purifier products and options."
    :seo="$seo ?? null"
    :schema-graph="$schemaGraph ?? null"
>
    {{-- SECTION 1: SAMPLE-INSPIRED CLEAN LIGHT HERO (SINGLE PRODUCT IMAGE) --}}
    <section class="catalogue-header sample-hero">
        <div class="container sample-hero__grid">
            <div class="sample-hero__copy">
                <span class="sample-hero__pill">
                    <span class="sample-hero__dot" aria-hidden="true"></span>
                    <span>Our Products</span>
                </span>
                <h1 class="sample-hero__title">RO <span class="sample-hero__accent">Purifiers.</span><span class="sr-only"> RO Water Purifiers</span></h1>
                <p class="sample-hero__lead">
                    Browse domestic RO water purifier models below and send a direct WhatsApp or phone enquiry for pricing and availability.
                </p>
            </div>

            <div class="sample-hero__media">
                <figure class="sample-hero__frame">
                    <img
                        src="{{ asset('assets/images/products/domestic-ro-water-purifier.webp') }}"
                        srcset="{{ asset('assets/images/products/domestic-ro-water-purifier-640.webp') }} 640w, {{ asset('assets/images/products/domestic-ro-water-purifier.webp') }} 1152w"
                        sizes="(max-width: 63.99rem) 100vw, 44vw"
                        alt="Wall-mounted white domestic RO water purifier with blue accent trim and glass carafe in a clean kitchen"
                        width="1152"
                        height="864"
                        loading="eager"
                        fetchpriority="high"
                        decoding="sync"
                        class="sample-hero__img"
                    >
                    <span class="sample-hero__float-pill">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" />
                        </svg>
                        <span>Domestic RO Purifiers</span>
                    </span>
                </figure>
            </div>
        </div>
    </section>

    {{-- SECTION 2: DYNAMIC PRODUCT CATALOGUE, CATEGORY STRIP, TOOLBAR & 4-COLUMN GRID --}}
    <section class="catalogue-stage section--white" id="catalogue" aria-label="RO Water Purifier Catalogue">
        <div class="container">
        @if ($hasPublishedProducts)
            <div class="stack stack--md">
                {{-- Category Filter Dropdown (Right-Aligned, Opens Down Below) --}}
                @if ($categories->count() > 0)
                    <div class="catalogue-filter-row">
                        <div class="catalogue-filter-menu" data-catalogue-filter-menu>
                            <button
                                type="button"
                                id="catalogue-category-filter"
                                class="catalogue-filter-menu__trigger"
                                aria-haspopup="true"
                                aria-expanded="false"
                                aria-controls="catalogue-category-dropdown-list"
                                data-catalogue-filter-trigger
                            >
                                <svg class="catalogue-filter-menu__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                                </svg>
                                <span>{{ $activeCategory ? $activeCategory->name : 'Filter' }}</span>
                                <svg class="catalogue-filter-menu__chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9" />
                                </svg>
                            </button>

                            <ul
                                id="catalogue-category-dropdown-list"
                                class="catalogue-filter-menu__list"
                                role="menu"
                                aria-label="Filter by Product Category"
                                hidden
                                data-catalogue-filter-list
                            >
                                <li role="none">
                                    <a
                                        href="{{ route('public.products', array_filter(['q' => $filters['q'] ?: null, 'sort' => $filters['sort'] !== 'featured' ? $filters['sort'] : null])) }}"
                                        role="menuitemradio"
                                        aria-checked="{{ $filters['category'] === '' ? 'true' : 'false' }}"
                                        class="catalogue-filter-menu__item {{ $filters['category'] === '' ? 'is-active' : '' }}"
                                    >
                                        <span>All Products</span>
                                    </a>
                                </li>
                                @foreach ($categories as $category)
                                    @php
                                        $isSelected = $filters['category'] === $category->slug;
                                    @endphp
                                    <li role="none">
                                        <a
                                            href="{{ route('public.products', array_filter([
                                                'category' => $category->slug,
                                                'q' => $filters['q'] ?: null,
                                                'sort' => $filters['sort'] !== 'featured' ? $filters['sort'] : null,
                                            ])) }}"
                                            role="menuitemradio"
                                            aria-checked="{{ $isSelected ? 'true' : 'false' }}"
                                            class="catalogue-filter-menu__item {{ $isSelected ? 'is-active' : '' }}"
                                        >
                                            <span>{{ $category->name }}</span>
                                            @if ($category->published_products_count > 0)
                                                <span class="catalogue-filter-menu__count tabular-nums">{{ $category->published_products_count }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- Product Grid --}}
                @if ($products->count() > 0)
                    @php
                        $productMotions = ['converge-bl', 'converge-bottom', 'converge-br', 'fan-up'];
                    @endphp
                    <div class="product-grid">
                        @foreach ($products as $product)
                            @php
                                $pricing = $product->resolvedPricing();
                                $gallery = $product->galleryItems();
                                $modalTplId = 'product-modal-' . $product->slug;
                                $productMotion = $productMotions[$loop->index % count($productMotions)];
                            @endphp

                            <article class="product-card {{ $product->is_featured ? 'product-card--featured' : '' }}" id="product-{{ $product->slug }}" data-motion="{{ $productMotion }}">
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
                                        @if ($product->is_featured)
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
                                                    @if ($product->is_featured)
                                                        <span class="product-tag product-tag--featured">Featured</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <h2 id="product-dialog-title" class="h3">{{ $product->name }}</h2>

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

                                            <div class="contact-actions product-modal__actions">
                                                <x-contact-action
                                                    channel="whatsapp"
                                                    label="Enquire"
                                                    :message="$product->whatsappEnquiryMessage()"
                                                />
                                                <x-contact-action channel="phone" label="Call" />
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
            <div class="stack stack--sm" data-motion="slide-left">
                <span class="eyebrow">Product Enquiries</span>
                <h2>How to Check Product Availability</h2>
            </div>
            <div class="stack" data-motion="slide-right">
                <p class="text-body">
                    Every household or workplace has different space and usage preferences. Contact Aarav Enterprises on WhatsApp, telephone, or email ({{ config('business.contact.email') }}) to check which RO water purifier options are available and discuss what suits your setting.
                </p>
                <div class="cluster product-enquiry__actions">
                    <x-contact-action
                        channel="whatsapp"
                        label="Enquire"
                        message="Hello Aarav Enterprises, I am looking to buy an RO water purifier and would like to know available options."
                    />
                    <x-button-secondary :href="route('public.blog.index')" data-curtain data-curtain-label="Knowledge Centre">Read Buying Guides</x-button-secondary>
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
            <div class="stack" data-motion="fan-up">
                <p class="text-body">{{ $selectionGuidance }}</p>
            </div>
        @else
            <div class="grid grid--3">
                <x-card eyebrow="01 / Usage Context" title="Share Your Setting" class="tilt-card" data-motion="converge-bl">
                    <p class="text-body">
                        Let us know whether the purifier is needed for a home kitchen or another premises when you call or message.
                    </p>
                </x-card>
                <x-card eyebrow="02 / Space & Placement" title="Mention Placement Preferences" class="tilt-card" data-motion="converge-bottom">
                    <p class="text-body">
                        Discuss your preferred placement area so available RO purifier formats can be explained clearly.
                    </p>
                </x-card>
                <x-card eyebrow="03 / Verified Options" title="Confirm Details Directly" class="tilt-card" data-motion="converge-br">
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
            <div class="stack stack--sm" data-motion="slide-left">
                <span class="eyebrow">Product Questions</span>
                <h2>Product Enquiry FAQs</h2>
                <p class="text-body">
                    Helpful answers on how product availability and enquiries work at Aarav Enterprises.
                </p>
            </div>

            <div data-motion="fan-up">
                <x-faq-list :items="$faqs" />
            </div>
        </div>
    </x-section>

    {{-- SECTION 6: FINAL CTA --}}
    <x-section surface="navy-secondary" spacing="spacious">
        <div class="cta-banner" data-motion="unfold-3d">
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
