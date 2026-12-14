<x-layouts::app
    title="About Us"
    description="Learn about Aarav Enterprises, an RO water purifier sales and services business located in Rahatani, Pune, Maharashtra."
    :seo="$seo ?? null"
    :schema-graph="$schemaGraph ?? null"
>
    {{-- SECTION 1: LIGHT EDITORIAL BRAND OPENING --}}
    <section class="about-editorial-hero section section--white">
        <div class="container about-editorial-hero__grid">
            <div class="about-editorial-hero__copy stack stack--lg">
                <div class="stack stack--sm">
                    <span class="eyebrow about-editorial-hero__kicker">About Aarav Enterprises</span>
                    <h1 class="about-editorial-hero__title">
                        Water Purification Solutions. Local Business.
                        <span class="about-editorial-hero__accent">Personal Service.</span>
                    </h1>
                </div>

                <p class="text-lead">
                    Aarav Enterprises is an RO water purifier sales and services business located in Rahatani, Pune, Maharashtra. We assist customers directly with product enquiries as well as repair and servicing enquiries.
                </p>

                <dl class="about-editorial-hero__ledger">
                    <div class="about-editorial-hero__datum">
                        <dt>Operations</dt>
                        <dd>{{ $business['category'] }}</dd>
                    </div>
                    <div class="about-editorial-hero__datum">
                        <dt>Locality</dt>
                        <dd>{{ $business['address']['line_2'] }}, {{ $business['address']['city'] }} {{ $business['address']['postal_code'] }}</dd>
                    </div>
                    <div class="about-editorial-hero__datum">
                        <dt>Telephone</dt>
                        <dd><a href="{{ $business['contact']['phone_href'] }}" class="tabular-nums">{{ $business['contact']['phone_display'] }}</a></dd>
                    </div>
                </dl>
            </div>

            <div class="about-editorial-hero__visual">
                <div class="about-editorial-hero__backdrop" aria-hidden="true"></div>
                <figure class="about-editorial-hero__figure">
                    <img
                        src="{{ asset('assets/images/services/water-filtration-equipment.webp') }}"
                        srcset="{{ asset('assets/images/services/water-filtration-equipment-640.webp') }} 640w, {{ asset('assets/images/services/water-filtration-equipment.webp') }} 1152w"
                        sizes="(min-width: 64rem) 44vw, 92vw"
                        alt="Internal reverse osmosis membrane cylinder, carbon filter cartridges, blue filter housing, fittings, and white tubing"
                        width="1152"
                        height="864"
                        loading="eager"
                        fetchpriority="high"
                        decoding="sync"
                        class="about-editorial-hero__img"
                    >
                    <figcaption class="about-editorial-hero__caption text-small">
                        RO water purifier sales &amp; technical care in Rahatani, Pune
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- SECTION 2: BRAND NARRATIVE & SERVICING VISUAL SPLIT --}}
    <x-section surface="ice">
        <div class="editorial-story" data-reveal>
            <figure class="editorial-story__media">
                <img
                    src="{{ asset('assets/images/services/ro-servicing-process.webp') }}"
                    srcset="{{ asset('assets/images/services/ro-servicing-process-640.webp') }} 640w, {{ asset('assets/images/services/ro-servicing-process.webp') }} 1152w"
                    sizes="(min-width: 48rem) 44vw, 92vw"
                    alt="Technician handling clean domestic RO water filtration cartridge housing during routine servicing"
                    width="1152"
                    height="864"
                    loading="lazy"
                    decoding="async"
                    class="editorial-story__img"
                >
                <figcaption class="editorial-story__caption text-small">
                    Direct customer assistance from Rahatani across nearby Pune neighbourhoods
                </figcaption>
            </figure>

            <div class="editorial-story__body stack">
                <div class="editorial-story__header stack stack--sm">
                    <span class="eyebrow">Business Overview</span>
                    <h2>Serving RO Purifier Customers in Rahatani</h2>
                </div>

                <div class="editorial-story__copy stack">
                    @if ($ownerBackground)
                        <p class="text-body">{{ $ownerBackground }}</p>
                    @else
                        <p class="text-body">
                            Aarav Enterprises operates as a dedicated RO water purifier sales and service business in Sai Sagar Colony, Rahatani, Pune. Customers reach out to us directly to check purifier availability or to discuss RO repair and maintenance enquiries.
                        </p>
                        <p class="text-body">
                            Direct communication ensures every household or workplace enquiry is clearly understood before confirming next steps.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </x-section>

    {{-- SECTION 3: VERIFIED PROFILE LEDGER & CORE OPERATIONS --}}
    <x-section surface="white" id="business-profile">
        <div class="profile-grid" data-reveal>
            <div class="stack">
                <span class="eyebrow">Verified Details</span>
                <h2>Business Profile</h2>
                <dl class="profile-list">
                    <div class="profile-list__row">
                        <dt>Business</dt>
                        <dd>{{ $business['name'] }}</dd>
                    </div>
                    <div class="profile-list__row">
                        <dt>Category</dt>
                        <dd>{{ $business['category'] }}</dd>
                    </div>
                    <div class="profile-list__row">
                        <dt>Location</dt>
                        <dd>{{ $business['address']['line_2'] }}, {{ $business['address']['city'] }}, {{ $business['address']['state'] }} {{ $business['address']['postal_code'] }}</dd>
                    </div>
                    <div class="profile-list__row">
                        <dt>Phone</dt>
                        <dd><a href="{{ $business['contact']['phone_href'] }}" class="tabular-nums">{{ $business['contact']['phone_display'] }}</a></dd>
                    </div>
                    <div class="profile-list__row">
                        <dt>Email</dt>
                        <dd><a href="{{ $business['contact']['email_href'] }}">{{ $business['contact']['email'] }}</a></dd>
                    </div>
                </dl>

                <div class="contact-actions about-profile__actions">
                    <x-contact-action
                        channel="whatsapp"
                        label="WhatsApp Us"
                        message="Hello Aarav Enterprises, I visited your About page and would like to enquire."
                    />
                    <x-contact-action channel="phone" label="Call Now" />
                </div>
            </div>

            <div class="stack">
                <span class="eyebrow">Core Operations</span>
                <h2>What We Do</h2>

                <div class="stack">
                    <article class="feature-row">
                        <div class="stack stack--sm">
                            <span class="eyebrow">01 / Sales</span>
                            <h3>RO Water Purifier Sales</h3>
                            <p class="text-body">
                                Product enquiries for customers considering an RO water purifier. Reach out to check currently available options and discuss what fits your requirement.
                            </p>
                        </div>
                        <div class="feature-row__action">
                            <x-button-primary :href="route('public.products')">View RO Products</x-button-primary>
                        </div>
                    </article>

                    <article class="feature-row">
                        <div class="stack stack--sm">
                            <span class="eyebrow">02 / Services</span>
                            <h3>RO Purifier Repair &amp; Services</h3>
                            <p class="text-body">
                                Repair and servicing enquiries for existing RO water purifiers. Contact the business to describe your purifier issue or general maintenance requirement.
                            </p>
                        </div>
                        <div class="feature-row__action">
                            <x-button-secondary :href="route('public.services')">View RO Services</x-button-secondary>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </x-section>

    {{-- SECTION 4: BUSINESS APPROACH --}}
    <x-section surface="navy">
        <div class="editorial-split" data-reveal>
            <div class="stack stack--sm">
                <span class="eyebrow">Our Approach</span>
                <h2>Straightforward Product &amp; Service Enquiries</h2>
            </div>
            <div class="stack">
                <p class="text-body">
                    When you contact Aarav Enterprises, our focus is on understanding your requirement clearly - whether you are enquiring about an RO water purifier or need support for an existing purifier.
                </p>
                <p class="text-body">
                    Direct phone and WhatsApp communication allows you to ask questions, explain your situation, and confirm arrangements without guesswork. You can also explore customer guides in our <a href="{{ route('public.blog.index') }}" style="color: var(--color-ice-white);">RO Knowledge Centre</a>.
                </p>
            </div>
        </div>
    </x-section>

    {{-- SECTION 5: BUSINESS LOCATION --}}
    <x-section
        surface="white"
        spacing="compact"
        eyebrow="Address & Directions"
        heading="Business Location"
    >
        <div data-reveal>
            <x-location-block />
        </div>
    </x-section>

    {{-- SECTION 6: CONTACT CTA --}}
    <x-section surface="navy-deep">
        <div class="cta-banner" data-reveal>
            <div class="stack">
                <span class="eyebrow">Direct Contact</span>
                <h2>Have a Question About RO Purifier Sales or Service?</h2>
                <p class="text-lead">
                    Speak directly with Aarav Enterprises on phone or WhatsApp.
                </p>
            </div>
            <div class="contact-actions cta-banner__actions">
                <x-contact-action
                    channel="whatsapp"
                    label="WhatsApp Us"
                    message="Hello Aarav Enterprises, I visited your About page and would like to enquire."
                />
                <x-contact-action channel="phone" label="Call Now" />
            </div>
        </div>
    </x-section>
</x-layouts::app>
