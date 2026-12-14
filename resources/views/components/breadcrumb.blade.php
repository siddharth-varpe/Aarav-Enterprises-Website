@props([
    'items' => [],
])

@if (count($items) > 0)
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <div class="container">
            <ol class="breadcrumb__list">
                @foreach ($items as $item)
                    @php
                        $isLast = $loop->last;
                        $url = $item['url'] ?? null;
                    @endphp
                    <li class="breadcrumb__item">
                        @if ($url && ! $isLast)
                            <a href="{{ $url }}" class="breadcrumb__link">{{ $item['label'] }}</a>
                        @else
                            <span class="breadcrumb__current" @if ($isLast) aria-current="page" @endif>{{ $item['label'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </nav>
@endif
