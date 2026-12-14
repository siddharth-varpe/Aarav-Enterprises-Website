@php
    $pricing = $product->resolvedPricing();
    $gallery = $product->galleryItems();
@endphp

<x-layouts::admin
    :title="'Preview: ' . $product->name"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
        ['label' => 'Manage Products', 'url' => route('admin.products.index')],
        ['label' => 'Edit Product', 'url' => route('admin.products.edit', $product->id)],
        ['label' => 'Preview'],
    ]"
>
    <div class="admin-page-head">
        <div>
            <span class="badge {{ $product->isPublished() ? 'badge--published' : 'badge--draft' }}">
                {{ $product->isPublished() ? 'Published Product' : 'Draft - Private Admin Preview' }}
            </span>
            <h1 style="margin-top: var(--space-2);">{{ $product->name }}</h1>
            <p class="text-small">This preview is visible only to authenticated administrators.</p>
        </div>

        <div class="cluster">
            <x-button-primary :href="route('admin.products.edit', $product->id)">Back to Editor</x-button-primary>
            @if ($product->isPublished())
                <a href="{{ route('public.products') }}" target="_blank" rel="noopener noreferrer" class="btn btn--secondary">View Live Catalogue</a>
            @endif
        </div>
    </div>

    <div class="admin-panel">
        <div class="product-detail-grid">
            <div class="stack">
                @if (count($gallery) > 0)
                    <div class="product-detail-media">
                        <img
                            src="{{ $gallery[0]['url'] }}"
                            alt="{{ $gallery[0]['alt'] }}"
                            class="product-detail-media__img"
                        >
                    </div>
                    @if (count($gallery) > 1)
                        <div class="gallery-admin-grid">
                            @foreach ($gallery as $item)
                                <img
                                    src="{{ $item['thumb_url'] }}"
                                    alt="{{ $item['alt'] }}"
                                    class="gallery-admin-item__img"
                                >
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="notice">No product photograph uploaded yet.</div>
                @endif
            </div>

            <div class="stack">
                @if ($product->category)
                    <span class="eyebrow">{{ $product->category->name }}</span>
                @endif

                <h2 class="h3">{{ $product->name }}</h2>

                @if ($product->brand || $product->model_number)
                    <p class="text-small">
                        @if ($product->brand)
                            <strong>Brand:</strong> {{ $product->brand }}
                        @endif
                        @if ($product->brand && $product->model_number)
                            &nbsp;|&nbsp;
                        @endif
                        @if ($product->model_number)
                            <strong>Model:</strong> {{ $product->model_number }}
                        @endif
                    </p>
                @endif

                <div class="cluster">
                    <span class="badge {{ $product->availability_status === 'available' ? 'badge--published' : ($product->availability_status === 'out_of_stock' ? 'badge--danger' : 'badge--scheduled') }}">
                        {{ $product->availabilityLabel() }}
                    </span>
                    @if ($product->is_featured)
                        <span class="badge badge--featured">Featured</span>
                    @endif
                    @if ($product->is_demo)
                        <span class="badge badge--warning">Sample Product</span>
                    @endif
                </div>

                @if ($product->is_demo)
                    <div class="notice text-small">
                        {{ \App\Models\Product::DEMO_CATALOGUE_DISCLAIMER }}
                    </div>
                @endif

                @if ($pricing !== null)
                    <div class="product-price-block">
                        @if ($pricing['mode'] === 'contact')
                            <strong class="product-price__main">{{ $pricing['label'] }}</strong>
                        @else
                            <strong class="product-price__main tabular-nums">{{ $pricing['label'] }}</strong>
                            @if ($pricing['regular'])
                                <span class="product-price__strike tabular-nums">{{ $pricing['regular'] }}</span>
                            @endif
                        @endif
                    </div>
                @else
                    <p class="text-small"><em>Price is currently set to: Hide Price Entirely.</em></p>
                @endif

                @if ($product->short_description)
                    <p class="text-body">{{ $product->short_description }}</p>
                @endif

                @if ($product->full_description_html)
                    <div class="article-prose">{!! $product->full_description_html !!}</div>
                @endif

                @if ($product->specifications->count() > 0)
                    <div class="stack stack--sm">
                        <strong class="text-small">Specifications</strong>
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

                <div class="notice">
                    <strong class="text-small">WhatsApp Enquiry Preview:</strong>
                    <p class="text-small" style="margin-top: var(--space-1);">{{ $product->whatsappEnquiryMessage() }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts::admin>
