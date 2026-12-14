@props([
    'href' => null,
    'type' => 'button',
    'size' => 'md',
])

@php
    $sizeClass = match ($size) {
        'sm' => 'btn--sm',
        'lg' => 'btn--lg',
        default => '',
    };
    $classes = trim("btn btn--primary {$sizeClass}");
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
