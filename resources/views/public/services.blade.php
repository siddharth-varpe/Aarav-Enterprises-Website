<x-layouts::app
    title="RO Water Purifier Repair & Services"
    description="Contact Aarav Enterprises in Rahatani, Pune for RO water purifier repair and general servicing enquiries. Call +91 97306 02146 or message on WhatsApp."
    :seo="$seo ?? null"
    :schema-graph="$schemaGraph ?? null"
>
    {{-- SECTION 1: PHOTOGRAPHY-LED IMMERSIVE SERVICE HERO --}}
    <section class="services-hero surface-dark">
        <div class="services-hero__media">
            <img
                src="{{ asset('assets/images/services/ro-purifier-repair-technician.webp') }}"
                srcset="{{ asset('assets/images/services/ro-purifier-repair-technician-640.webp') }} 640w, {{ asset('assets/images/services/ro-purifier-repair-technician.webp') }} 1152w"
                sizes="100vw"
                alt="Technician inspecting internal tubing and booster assembly inside an open wall-mounted domestic RO water purifier"
                width="1152"
                height="864"
                loading="eager"
                fetchpriority="high"
                decoding="sync"
                class="services-hero__img"
            >
        </div>
        <div class="services-hero__scrim" aria-hidden="true"></div>

        <div class="container services-hero__container">
            <div class="services-hero__panel stack stack--lg">
                <div class="stack stack--sm">
                    <span class="eyebrow services-hero__eyebrow">Technical Care &bull; Rahatani, Pune</span>
                    <h1 class="services-hero__title">RO Water Purifier Repair &amp; Services</h1>
                </div>

                <p class="text-lead services-hero__lead">
                    Aarav Enterprises handles RO water purifier repair and general servicing enquiries in Rahatani, Pune. Share your purifier symptom or servicing requirement directly to discuss arrangements.
                </p>

                <div class="contact-actions services-hero__actions">
                    <x-contact-action
                        channel="whatsapp"
                        label="Request Service Information"
                        message="Hello Aarav Enterprises, I would like to request information regarding RO water purifier repair or servicing."
                    />
                    <x-contact-action
                        channel="phone"
                        label="Call Now"
                        aria-label="Call Aarav Enterprises"
                        title="Call Now"
                    />
                </div>

                <dl class="services-hero__scope">
                    <div>
                        <dt>01 / Repair</dt>
                        <dd>Purifier fault diagnosis &amp; repair enquiries</dd>
                    </div>
                    <div>
                        <dt>02 / Servicing</dt>
                        <dd>Periodic domestic RO servicing enquiries</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- SECTION 2: SERVICE PRESENTATION --}}
    <x-section
        surface="white"
        eyebrow="Confirmed Offerings"
        heading="Available RO Service Enquiries"
    >
        <div class="service-rows">
            @foreach ($services as $service)
                <article class="service-entry service-entry--row {{ $loop->even ? 'service-entry--reversed' : '' }}">
                    <div class="service-entry__visual">
                        @if (! empty($service['image']))
                            @php
                                $srcset = ! empty($service['image_sm'])
                                    ? asset($service['image_sm']) . ' ' . ($service['image_sm_width'] ?? 560) . 'w, ' . asset($service['image']) . ' ' . ($service['image_width'] ?? 960) . 'w'
                                    : null;
                            @endphp
                            <div class="curtain-img-box" data-motion="curtain">
                                <span class="img-veil" aria-hidden="true"></span>
                                <img
                                    src="{{ asset($service['image']) }}"
                                    @if ($srcset)
                                        srcset="{{ $srcset }}"
                                        sizes="(min-width: 48rem) 42vw, 92vw"
                                    @endif
                                    alt="{{ $service['image_alt'] ?? $service['name'] }}"
                                    width="{{ $service['image_width'] ?? 960 }}"
                                    height="{{ $service['image_height'] ?? 720 }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="media-frame__img {{ $service['image_modifier'] ?? '' }}"
                                >
                            </div>
                        @else
                            <div class="service-entry__motif" aria-hidden="true">
                                <svg viewBox="0 0 280 120" fill="none">
                                    <rect x="1" y="1" width="278" height="118" rx="4" fill="#F4F9FC" stroke="#CFE0EB" stroke-width="1.5" />
                                    <circle cx="72" cy="60" r="28" fill="#EAF3F8" stroke="#0D75AE" stroke-width="1.5" />
                                    <path d="M72 44C72 44 61 57 61 64A11 11 0 0 0 83 64C83 57 72 44 72 44Z" fill="#0D75AE" />
                                    <line x1="120" y1="48" x2="236" y2="48" stroke="#0B2942" stroke-width="2" />
                                    <line x1="120" y1="64" x2="210" y2="64" stroke="#94B3C7" stroke-width="2" />
                                    <line x1="120" y1="80" x2="184" y2="80" stroke="#CFE0EB" stroke-width="2" />
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="service-entry__body stack" data-motion="{{ $loop->even ? 'slide-left' : 'slide-right' }}">
                        <h3>{{ $service['name'] }}</h3>
                        <p class="text-body">{{ $service['description'] }}</p>

                        @if (! empty($service['customer_requirement']))
                            <div class="service-entry__note">
                                <span class="eyebrow">Helpful to Share</span>
                                <p class="text-small">{{ $service['customer_requirement'] }}</p>
                            </div>
                        @endif

                        <div class="service-entry__action">
                            <x-contact-action
                                channel="whatsapp"
                                label="Request Service Information"
                                :message="$service['enquiry_message']"
                            />
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </x-section>

    {{-- SECTION 3: SERVICE ENQUIRY PROCESS --}}
    <x-section
        surface="navy"
        eyebrow="Enquiry Steps"
        heading="How Service Enquiries Work"
    >
        <ol class="step-grid">
            <li class="step-card spotlight-card" data-motion="converge-bl">
                <span class="step-card__num">Step 01</span>
                <h3>Contact Us</h3>
                <p class="text-small">
                    Call {{ config('business.contact.phone_display') }} or message on WhatsApp.
                </p>
            </li>
            <li class="step-card spotlight-card" data-motion="converge-bottom">
                <span class="step-card__num">Step 02</span>
                <h3>Share the Issue</h3>
                <p class="text-small">
                    Describe your RO purifier repair or servicing need.
                </p>
            </li>
            <li class="step-card spotlight-card" data-motion="converge-br">
                <span class="step-card__num">Step 03</span>
                <h3>Confirm Service</h3>
                <p class="text-small">
                    Review and confirm service arrangements directly.
                </p>
            </li>
        </ol>
    </x-section>

    {{-- SECTION 4: SERVICE AREA INFORMATION --}}
    <x-section
        surface="white"
        eyebrow="Location"
        heading="Service Area Information"
    >
        <div class="stack stack--lg">
            <div class="editorial-split">
                <div class="stack stack--sm" data-motion="slide-left">
                    <h3>Base Location: Rahatani, Pune, Maharashtra</h3>
                    <p class="text-body">
                        Aarav Enterprises operates from Dwarka Sai, Shatantai Apartment, Sai Sagar Colony, Rahatani, Pune 411017.
                    </p>
                </div>

                <div class="card card--ice tilt-card" data-motion="slide-right">
                    @if (count($nearbyAreas) > 0)
                        <span class="eyebrow">Confirmed Service Localities</span>
                        <ul class="schema-list">
                            @foreach ($nearbyAreas as $area)
                                <li>{{ $area }}</li>
                            @endforeach
                        </ul>
                    @else
                        <span class="eyebrow">Locality Coverage</span>
                        <p class="text-body">
                            Please share your locality when calling or messaging on WhatsApp so we can confirm service availability for your area. Looking for a new unit? <a href="{{ route('public.products') }}" data-curtain data-curtain-label="RO Water Purifiers">Explore RO Products</a> or read our <a href="{{ route('public.blog.index') }}" data-curtain data-curtain-label="Knowledge Centre">Knowledge Centre</a>.
                        </p>
                    @endif
                </div>
            </div>

            <div class="service-equipment-banner">
                <figure class="service-equipment-banner__media curtain-img-box" data-motion="curtain">
                    <span class="img-veil" aria-hidden="true"></span>
                    <img
                        src="{{ asset('assets/images/services/water-filtration-equipment.webp') }}"
                        srcset="{{ asset('assets/images/services/water-filtration-equipment-640.webp') }} 640w, {{ asset('assets/images/services/water-filtration-equipment.webp') }} 1152w"
                        sizes="(min-width: 48rem) 38vw, 92vw"
                        alt="Internal reverse osmosis membrane cylinder, carbon filter cartridges, blue filter housing, fittings, and white tubing"
                        width="1152"
                        height="864"
                        loading="lazy"
                        decoding="async"
                        class="media-frame__img"
                    >
                </figure>
                <div class="stack stack--sm" data-motion="slide-right">
                    <span class="eyebrow">Component Familiarity</span>
                    <h3>Prepared for Common RO Purifier Enquiries</h3>
                    <p class="text-body">
                        Whether you are calling regarding purifier repair diagnostics or general periodic servicing, sharing your purifier make or issue clearly helps Aarav Enterprises respond promptly.
                    </p>
                </div>
            </div>

            <div data-motion="converge-bottom">
                <x-location-block />
            </div>
        </div>
    </x-section>

    {{-- SECTION 5: FAQ --}}
    <x-section surface="ice">
        <div class="faq-layout">
            <div class="stack stack--sm" data-motion="slide-left">
                <span class="eyebrow">Service Questions</span>
                <h2>Service Enquiry FAQs</h2>
                <p class="text-body">
                    Common questions about requesting RO purifier repair or servicing information.
                </p>
            </div>

            <div data-motion="fan-up">
                <x-faq-list :items="$faqs" />
            </div>
        </div>
    </x-section>

    {{-- SECTION 6: CONTACT SECTION --}}
    <x-section surface="navy-deep">
        <div class="cta-banner" data-motion="unfold-3d">
            <div class="stack">
                <span class="eyebrow">Need RO Service?</span>
                <h2>Speak Directly With Aarav Enterprises</h2>
                <p class="text-lead">
                    Share your RO water purifier repair or servicing enquiry by phone or WhatsApp.
                </p>
            </div>
            <div class="contact-actions">
                <x-contact-action
                    channel="whatsapp"
                    label="Request Service Information"
                    message="Hello Aarav Enterprises, I need information about RO purifier repair or servicing."
                />
                <x-contact-action channel="phone" label="Call Now" />
            </div>
        </div>
    </x-section>
</x-layouts::app>
