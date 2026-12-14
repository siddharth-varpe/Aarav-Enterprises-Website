@props([
    'href' => null,
    'type' => 'button',
    'size' => 'md',
    'inverse' => false,
])

@php
    $sizeClass = match ($size) {
        'sm' => 'btn--sm',
        'lg' => 'btn--lg',
        default => '',
    };
    $inverseClass = $inverse ? 'btn--secondary-inverse' : '';
    $classes = trim("btn btn--secondary {$sizeClass} {$inverseClass}");
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
