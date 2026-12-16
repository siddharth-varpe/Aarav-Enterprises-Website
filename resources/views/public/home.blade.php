<x-layouts::app
    title="RO Water Purifier Sales & Services in Rahatani, Pune"
    description="Aarav Enterprises in Rahatani, Pune offers RO water purifier sales, repair, and servicing enquiries. Call +91 97306 02146 or send a WhatsApp enquiry."
    :seo="$seo ?? null"
    :schema-graph="$schemaGraph ?? null"
>
    {{-- HERO: FULL-BLEED ATMOSPHERIC RO PURIFIER SHOWCASE --}}
    <section class="hero-stage section--navy-deep surface-dark">
        <div class="hero-stage__media">
            <picture class="hero-stage__picture">
                <source
                    media="(max-width: 63.99rem)"
                    srcset="{{ asset('assets/images/hero/aarav-ro-purifier-hero-mobile.webp') }}"
                    width="760"
                    height="570"
                >
                <img
                    src="{{ asset('assets/images/hero/aarav-ro-purifier-hero.webp') }}"
                    srcset="{{ asset('assets/images/hero/aarav-ro-purifier-hero-640.webp') }} 640w, {{ asset('assets/images/hero/aarav-ro-purifier-hero.webp') }} 1344w"
                    sizes="100vw"
                    width="1344"
                    height="756"
                    alt="Wall-mounted white and navy domestic RO water purifier dispensing clean drinking water into a glass tumbler"
                    class="hero-stage__bg-img"
                    loading="eager"
                    fetchpriority="high"
                    decoding="sync"
                >
            </picture>
        </div>

        <div class="hero-stage__scrim" aria-hidden="true"></div>

        <div class="container hero-stage__container">
            <div class="hero-stage__content">
                <p class="hero-stage__eyebrow">
                    <span>{{ config('business.name') }}</span>
                    <span class="hero-stage__eyebrow-rule" aria-hidden="true"></span>
                    <span class="hero-stage__eyebrow-loc">Rahatani, Pune</span>
                </p>

                <h1 class="hero-stage__title">
                    <span class="hero-stage__title-main">RO Water</span>
                    <span class="hero-stage__title-mid"><span class="hero-stage__title-main">Purifier</span><span class="hero-stage__desktop-break" aria-hidden="true"></span> <span class="hero-stage__title-accent">Sales</span></span>
                    <span class="hero-stage__title-accent">&amp; Services.</span>
                    <span class="sr-only"> in Rahatani, Pune</span>
                </h1>

                <div class="hero-stage__mobile-spotlight" aria-hidden="true"></div>

                <div class="hero-stage__lower">
                    <p class="text-lead hero-stage__lead">
                        <strong class="hero-stage__lead-strong">Clean, safe drinking water for your home.</strong>
                        Explore domestic RO water purifiers or get reliable repair and servicing support from Aarav Enterprises.
                    </p>

                    <div class="contact-actions hero-stage__actions">
                        <x-contact-action
                            channel="whatsapp"
                            label="WhatsApp Us"
                            message="Hello Aarav Enterprises, I would like to enquire about RO water purifier sales or service."
                            aria-label="Enquire with Aarav Enterprises on WhatsApp"
                            title="WhatsApp Us"
                        />
                        <x-contact-action channel="phone" label="Call Now" />
                    </div>
                </div>

                <dl class="hero-stage__metrics">
                    <div class="hero-stage__metric hero-stage__metric--mobile-secondary">
                        <span class="hero-stage__metric-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </span>
                        <div class="hero-stage__metric-body">
                            <dt>Our Location</dt>
                            <dd>Sai Sagar Colony, Rahatani, Pune 411017</dd>
                        </div>
                    </div>

                    <div class="hero-stage__metric hero-stage__metric--mobile-secondary">
                        <span class="hero-stage__metric-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path d="M15.05 5A5 5 0 0 1 19 8.95M15.05 1A9 9 0 0 1 23 8.94m-1 7.98v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                        </span>
                        <div class="hero-stage__metric-body">
                            <dt>Direct Line</dt>
                            <dd><a href="{{ config('business.contact.phone_href') }}" class="tabular-nums">{{ config('business.contact.phone_display') }}</a></dd>
                        </div>
                    </div>

                    <div class="hero-stage__metric hero-stage__metric--primary">
                        <span class="hero-stage__metric-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <circle cx="12" cy="12" r="3" />
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l-.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                            </svg>
                        </span>
                        <div class="hero-stage__metric-body">
                            <dt>Our Operations</dt>
                            <dd>RO Purifier Sales, Repair &amp; Servicing</dd>
                        </div>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- CHAPTER 1: BUSINESS INTRODUCTION (EDITORIAL SPLIT) --}}
    <x-section surface="white" id="introduction">
        <div class="editorial-lead-grid">
            <div class="stack stack--sm" data-motion="slide-left">
                <span class="eyebrow">Who We Are</span>
                <h2>Focused RO Purifier Sales &amp; Technical Care Under One Identity</h2>
                <div class="editorial-rule" aria-hidden="true"></div>
            </div>

            <div class="stack" data-motion="slide-right">
                <p class="text-lead">
                    Aarav Enterprises operates from Rahatani, Pune with a straightforward focus: helping households and workspaces enquire about RO water purifiers, repairs, and regular servicing without friction.
                </p>
                <div class="cluster" style="padding-top: var(--space-2);">
                    <x-button-secondary :href="route('public.about')" data-curtain data-curtain-label="About Us">About Aarav Enterprises</x-button-secondary>
                </div>
            </div>
        </div>
    </x-section>

    {{-- CHAPTER 2: FEATURED PRODUCTS SHOWROOM --}}
    <x-section surface="ice" id="featured-products">
        <div class="section-head-split" data-motion="drop-in">
            <div class="stack stack--sm">
                <span class="eyebrow">RO Water Purifiers</span>
                <h2>Explore RO Purifier Options</h2>
            </div>
            <a href="{{ route('public.products') }}" class="section-head-link" data-curtain data-curtain-label="RO Water Purifiers">
                <span>Catalogue</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </a>
        </div>

        @if ($featuredProducts->count() > 0)
            @php
                $showroomCount = $featuredProducts->count();
                $cardMotions = ['converge-bl', 'converge-bottom', 'converge-br', 'fan-up'];
            @endphp

            <div class="home-showroom-wrap">
                <div class="product-grid home-showroom-grid home-showroom-grid--count-{{ $showroomCount }}">
                    @foreach ($featuredProducts as $item)
                        @php
                            $itemPricing = $item->resolvedPricing();
                            $cardMotion = $cardMotions[$loop->index % count($cardMotions)];
                        @endphp

                        <article class="product-card {{ $item->is_featured ? 'product-card--featured' : '' }}" id="home-product-{{ $item->slug }}" data-motion="{{ $cardMotion }}">
                            <div class="product-card__media home-showroom-card__media">
                                @if ($item->mainThumbUrl())
                                    <img
                                        src="{{ $item->mainThumbUrl() }}"
                                        alt="{{ $item->resolvedMainImageAlt() }}"
                                        width="480"
                                        height="480"
                                        loading="lazy"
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
                                    @if ($item->category)
                                        <span class="eyebrow">{{ $item->category->name }}</span>
                                    @else
                                        <span class="eyebrow">RO Purifier</span>
                                    @endif
                                    @if ($item->is_featured)
                                        <span class="product-tag product-tag--featured">Featured</span>
                                    @endif
                                </div>

                                <h3 class="product-card__title">{{ $item->name }}</h3>

                                @if ($item->brand || $item->model_number)
                                    <p class="product-card__meta text-small">
                                        {{ collect([$item->brand, $item->model_number])->filter()->implode(' • ') }}
                                    </p>
                                @endif

                                @if ($itemPricing !== null)
                                    <div class="product-card__commercial">
                                        <div class="product-card__price">
                                            @if ($itemPricing['mode'] === 'contact')
                                                <span class="product-price__contact">{{ $itemPricing['label'] }}</span>
                                            @else
                                                <strong class="product-price__main tabular-nums">{{ $itemPricing['label'] }}</strong>
                                                @if ($itemPricing['regular'])
                                                    <span class="product-price__strike tabular-nums">{{ $itemPricing['regular'] }}</span>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="product-card__footer">
                                <div class="product-card__actions">
                                    <a
                                        href="{{ route('public.products') . '#product-' . $item->slug }}"
                                        class="btn btn--secondary btn--sm"
                                        data-curtain
                                        data-curtain-label="{{ $item->name }}"
                                    >
                                        View Details
                                    </a>

                                    <x-contact-action
                                        channel="whatsapp"
                                        label="WhatsApp Enquiry"
                                        :message="$item->whatsappEnquiryMessage()"
                                        :aria-label="'Enquire about ' . $item->name . ' on WhatsApp'"
                                        title="WhatsApp Enquiry"
                                        class="product-card__wa-btn"
                                    />
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @else
            <div class="showroom-category-split">
                <div class="showroom-category-split__media curtain-img-box" data-motion="curtain">
                    <span class="img-veil" aria-hidden="true"></span>
                    <img
                        src="{{ asset('assets/images/products/domestic-ro-water-purifier.webp') }}"
                        srcset="{{ asset('assets/images/products/domestic-ro-water-purifier-640.webp') }} 640w, {{ asset('assets/images/products/domestic-ro-water-purifier.webp') }} 1152w"
                        sizes="(min-width: 48rem) 52vw, 92vw"
                        alt="Wall-mounted white domestic RO water purifier with water-blue accent strip and clean glass carafe in a bright kitchen"
                        width="1152"
                        height="864"
                        loading="lazy"
                        decoding="async"
                        class="showroom-category-split__img"
                    >
                </div>

                <div class="showroom-category-split__panel surface-dark stack" data-motion="slide-right">
                    <span class="eyebrow">RO Purifier Sales</span>
                    <h3>Discuss Current RO Water Purifier Options</h3>
                    <p class="text-body">
                        Whether choosing a unit for a home kitchen or workplace, contact Aarav Enterprises directly to enquire about currently available RO purifiers and confirm suitability.
                    </p>
                    <ul class="showroom-checklist">
                        <li>Direct enquiry for current unit availability</li>
                        <li>Discuss home or workspace placement format</li>
                        <li>Confirm current pricing directly with the owner</li>
                    </ul>
                    <div class="contact-actions" style="margin-top: auto;">
                        <x-button-primary :href="route('public.products')" data-curtain data-curtain-label="RO Water Purifiers">Explore Products</x-button-primary>
                        <x-contact-action
                            channel="whatsapp"
                            label="Product Enquiry"
                            message="Hello Aarav Enterprises, I would like to enquire about available RO water purifiers."
                        />
                    </div>
                </div>
            </div>
        @endif
    </x-section>

    {{-- CHAPTER 3: IMAGE-LED RO REPAIR & SERVICING SHOWCASE --}}
    <x-section surface="navy" id="services-overview">
        <div class="service-stage">
            <div class="service-stage__content stack stack--lg">
                <div class="service-stage__header stack stack--sm" data-motion="slide-left">
                    <span class="eyebrow">Technical Service Enquiries</span>
                    <h2>RO Water Purifier Repair &amp; Routine Servicing</h2>
                    <p class="text-lead">
                        Reliable operation depends on timely attention when a purifier stops working properly or needs routine servicing.
                    </p>
                </div>

                <div class="service-stage__items">
                    <article class="service-stage__item" data-motion="fan-right">
                        <span class="service-stage__index">01</span>
                        <div class="stack stack--sm">
                            <h3>RO Purifier Repair</h3>
                            <p class="text-body">
                                Reach out when your existing RO unit needs inspection or repair attention. Share the symptom and purifier brand or model if known.
                            </p>
                        </div>
                    </article>

                    <article class="service-stage__item" data-motion="fan-up">
                        <span class="service-stage__index">02</span>
                        <div class="stack stack--sm">
                            <h3>RO Purifier Servicing</h3>
                            <p class="text-body">
                                Enquire about routine RO water purifier servicing and general purifier maintenance discussions with the business.
                            </p>
                        </div>
                    </article>
                </div>

                <div class="cluster service-stage__actions" data-motion="fan-up">
                    <x-button-secondary :href="route('public.services')" :inverse="true" data-curtain data-curtain-label="Repair & Services">Explore Services</x-button-secondary>
                    <x-contact-action
                        channel="whatsapp"
                        label="Request Service Info"
                        message="Hello Aarav Enterprises, I would like to enquire about RO water purifier repair or servicing."
                    />
                </div>
            </div>

            <div class="service-stage__mosaic" data-parallax>
                <figure class="service-stage__primary-photo curtain-img-box" data-motion="curtain">
                    <span class="img-veil" aria-hidden="true"></span>
                    <img
                        src="{{ asset('assets/images/services/ro-purifier-repair-technician.webp') }}"
                        srcset="{{ asset('assets/images/services/ro-purifier-repair-technician-640.webp') }} 640w, {{ asset('assets/images/services/ro-purifier-repair-technician.webp') }} 1152w"
                        sizes="(min-width: 64rem) 46vw, 92vw"
                        alt="Technician inspecting tubing and internal booster pump assembly inside an open wall-mounted domestic RO water purifier"
                        width="1152"
                        height="864"
                        loading="lazy"
                        decoding="async"
                        class="service-stage__img service-stage__img--repair"
                    >
                </figure>

                <div class="service-stage__secondary-col">
                    <figure class="service-stage__sub-photo curtain-img-box" data-motion="curtain">
                        <span class="img-veil" aria-hidden="true"></span>
                        <img
                            src="{{ asset('assets/images/services/ro-servicing-process.webp') }}"
                            srcset="{{ asset('assets/images/services/ro-servicing-process-640.webp') }} 640w, {{ asset('assets/images/services/ro-servicing-process.webp') }} 1152w"
                            sizes="(min-width: 64rem) 23vw, 46vw"
                            alt="Gloved technician placing a sediment filter cartridge into a clean blue pre-filter housing bowl beside RO tubing"
                            width="1152"
                            height="864"
                            loading="lazy"
                            decoding="async"
                            class="service-stage__img"
                        >
                    </figure>

                    <figure class="service-stage__sub-photo curtain-img-box" data-motion="curtain">
                        <span class="img-veil" aria-hidden="true"></span>
                        <img
                            src="{{ asset('assets/images/services/water-filtration-equipment.webp') }}"
                            srcset="{{ asset('assets/images/services/water-filtration-equipment-640.webp') }} 640w, {{ asset('assets/images/services/water-filtration-equipment.webp') }} 1152w"
                            sizes="(min-width: 64rem) 23vw, 46vw"
                            alt="Internal reverse osmosis membrane cylinder, carbon filter cartridges, blue filter housing, fittings, and white tubing"
                            width="1152"
                            height="864"
                            loading="lazy"
                            decoding="async"
                            class="service-stage__img"
                        >
                    </figure>
                </div>
            </div>
        </div>
    </x-section>

    {{-- CHAPTER 4: WHY AARAV ENTERPRISES (ARCHITECTURAL TRUST MATRIX) --}}
    <x-section surface="white" id="why-aarav">
        <div class="trust-matrix">
            <div class="trust-matrix__lead stack" data-motion="slide-left">
                <span class="eyebrow">Business Focus</span>
                <h2>Why Aarav Enterprises</h2>
                <p class="text-body">
                    Built around clarity, accessible local communication, and dedicated attention to RO water purifiers in Rahatani, Pune.
                </p>

                <div class="trust-matrix__callout">
                    <span class="trust-matrix__emblem" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                            <path d="M12 3C12 3 6.5 10.2 6.5 14A5.5 5.5 0 0 0 17.5 14C17.5 10.2 12 3 12 3Z" fill="#0D75AE" />
                        </svg>
                    </span>
                    <div class="stack stack--sm">
                        <span class="text-small"><strong>Sai Sagar Colony, Rahatani, Pune 411017</strong></span>
                        <a href="{{ route('public.about') }}" class="text-small" data-curtain data-curtain-label="About Us">Learn more about Aarav Enterprises &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="trust-matrix__grid">
                <article class="trust-tile tilt-card" data-motion="converge-bl">
                    <span class="trust-tile__index">01</span>
                    <h3>Dedicated RO Purifier Business</h3>
                    <p class="text-body">
                        Focused specifically on RO water purifier sales, repair, and maintenance enquiries.
                    </p>
                </article>
                <article class="trust-tile tilt-card" data-motion="converge-tr">
                    <span class="trust-tile__index">02</span>
                    <h3>Accessible Direct Communication</h3>
                    <p class="text-body">
                        Direct phone, WhatsApp, and email access without complicated enquiry portals.
                    </p>
                </article>
                <article class="trust-tile tilt-card" data-motion="converge-bl">
                    <span class="trust-tile__index">03</span>
                    <h3>Sales &amp; Service Together</h3>
                    <p class="text-body">
                        One consistent local identity whether purchasing a unit or arranging purifier care.
                    </p>
                </article>
                <article class="trust-tile tilt-card" data-motion="converge-br">
                    <span class="trust-tile__index">04</span>
                    <h3>Rahatani Local Presence</h3>
                    <p class="text-body">
                        Located at Sai Sagar Colony, Rahatani, Pune 411017 with clear address and direction access.
                    </p>
                </article>
            </div>
        </div>
    </x-section>

    {{-- CHAPTER 5: CONNECTED 3-STEP ENQUIRY PROCESS --}}
    <x-section
        surface="ice"
        id="enquiry-process"
        eyebrow="Simple Enquiry Flow"
        heading="How the Enquiry Process Works"
    >
        <ol class="process-track">
            <li class="process-node spotlight-card" data-motion="converge-bl">
                <div class="process-node__head">
                    <span class="process-node__num">01</span>
                    <svg class="process-node__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                </div>
                <h3>Get in Touch</h3>
                <p class="text-body">
                    Call {{ config('business.contact.phone_display') }} or WhatsApp us to start.
                </p>
            </li>
            <li class="process-node spotlight-card" data-motion="converge-bottom">
                <div class="process-node__head">
                    <span class="process-node__num">02</span>
                    <svg class="process-node__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                </div>
                <h3>Discuss Your Requirement</h3>
                <p class="text-body">
                    Tell us if you need a purifier, repair, or servicing.
                </p>
            </li>
            <li class="process-node spotlight-card" data-motion="converge-br">
                <div class="process-node__head">
                    <span class="process-node__num">03</span>
                    <svg class="process-node__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                </div>
                <h3>Confirm Next Steps</h3>
                <p class="text-body">
                    Confirm available options or service details directly with us.
                </p>
            </li>
        </ol>
    </x-section>

    {{-- CHAPTER 6: FIND AARAV ENTERPRISES (GOOGLE MAPS LOCATION SECTION) --}}
    <x-section
        surface="white"
        eyebrow="Location & Directions"
        heading="Find Aarav Enterprises"
        id="find-aarav"
    >
        <div class="find-aarav-grid">
            <div class="find-aarav__info stack" data-motion="slide-left">
                <p class="text-lead">
                    Looking for RO water purifier sales and services? Connect with Aarav Enterprises in Rahatani, Pune.
                </p>

                <dl class="meta-list">
                    <div class="meta-list__row">
                        <dt>Business</dt>
                        <dd>{{ config('business.name') }}</dd>
                    </div>
                    <div class="meta-list__row">
                        <dt>Location</dt>
                        <dd>
                            @if ($googleMaps['show_full_address'])
                                {{ config('business.address.full') }}
                            @else
                                Rahatani, Pune, Maharashtra
                            @endif
                        </dd>
                    </div>
                    <div class="meta-list__row">
                        <dt>Telephone</dt>
                        <dd><a href="{{ config('business.contact.phone_href') }}" class="tabular-nums">{{ config('business.contact.phone_display') }}</a></dd>
                    </div>
                    <div class="meta-list__row">
                        <dt>Email</dt>
                        <dd><a href="{{ config('business.contact.email_href') }}">{{ config('business.contact.email') }}</a></dd>
                    </div>
                </dl>

                <div class="contact-actions find-aarav__actions">
                    <x-button-primary
                        :href="$googleMaps['directions_url']"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Get Directions
                    </x-button-primary>
                    <x-contact-action
                        channel="whatsapp"
                        label="WhatsApp Us"
                        message="Hello Aarav Enterprises, I would like to enquire about RO water purifier sales or service in Rahatani, Pune."
                        aria-label="Enquire with Aarav Enterprises on WhatsApp"
                        title="WhatsApp Us"
                    />
                    <x-contact-action
                        channel="phone"
                        label="Call Now"
                        aria-label="Call Aarav Enterprises now"
                        title="Call Now"
                    />
                </div>
            </div>

            <div class="find-aarav__map" data-motion="slide-right">
                <x-google-map-embed
                    :embed-url="$googleMaps['embed_url']"
                    :profile-url="$googleMaps['profile_url']"
                    :directions-url="$googleMaps['directions_url']"
                    :listing-name="$googleMaps['listing_name']"
                />
            </div>
        </div>
    </x-section>

    {{-- CHAPTER 7: LIVE GOOGLE CUSTOMER REVIEWS (LAZY LOADED) --}}
    <x-section
        surface="ice"
        eyebrow="Google Maps Reviews"
        heading="Trusted by Our Customers"
        id="customer-reviews"
    >
        <div class="stack stack--lg" data-motion="fan-up">
            <p class="text-lead">
                See what customers are saying about {{ config('business.name') }} on Google.
            </p>

            @if ($googleReviewsCanLazyLoad)
                <div
                    class="reviews-lazy-slot"
                    data-google-reviews-url="{{ route('public.google-reviews.fragment') }}"
                >
                    <div class="reviews-loading-notice" role="status" aria-live="polite">
                        <p class="text-body">Loading live Google customer reviews...</p>
                        <x-button-secondary
                            :href="$googleMaps['profile_url']"
                            target="_blank"
                            rel="noopener noreferrer"
                            size="sm"
                        >
                            Read All Reviews on Google Maps
                        </x-button-secondary>
                    </div>
                </div>
            @else
                <x-google-reviews-content
                    :review-data="$googleReviewsFallback"
                    :owner-reviews="$testimonials"
                />
            @endif
        </div>
    </x-section>

    {{-- CHAPTER 8: FAQ --}}
    <x-section surface="white" id="faq">
        <div class="faq-layout">
            <div class="stack stack--sm" data-motion="slide-left">
                <span class="eyebrow">Common Questions</span>
                <h2>Frequently Asked Questions</h2>
            </div>

            <div data-motion="fan-up">
                <x-faq-list :items="$faqs" />
            </div>
        </div>
    </x-section>

    {{-- FINAL CTA BAND --}}
    <x-section surface="navy-deep">
        <div class="cta-banner" data-motion="unfold-3d">
            <div class="stack">
                <span class="eyebrow">Get in Touch</span>
                <h2>Looking for an RO Water Purifier or Service?</h2>
                <p class="text-lead">
                    Contact Aarav Enterprises in Rahatani, Pune directly by WhatsApp or phone to discuss your RO purifier requirement.
                </p>
            </div>
            <div class="contact-actions">
                <x-contact-action
                    channel="whatsapp"
                    label="WhatsApp Us"
                    message="Hello Aarav Enterprises, I would like to enquire about an RO water purifier or service."
                />
                <x-contact-action channel="phone" label="Call Now" />
            </div>
        </div>
    </x-section>
</x-layouts::app>
