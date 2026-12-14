@props([
    'name',
    'label',
    'type' => 'text',
    'id' => null,
    'value' => null,
    'required' => false,
    'help' => null,
    'placeholder' => null,
    'options' => [],
])

@php
    $inputId = $id ?? 'field-' . str_replace(['[', ']', '.'], '-', $name);
    $hasError = $errors->has($name);
    $helpId = $help ? "{$inputId}-help" : null;
    $errorId = $hasError ? "{$inputId}-error" : null;
    $describedBy = trim(implode(' ', array_filter([$helpId, $errorId])));
    $resolvedValue = old($name, $value);
@endphp

<div class="form-field">
    <label for="{{ $inputId }}" class="form-label">
        <span>{{ $label }}</span>
        @if ($required)
            <span class="form-label__required" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $inputId }}"
            name="{{ $name }}"
            @if ($required) required @endif
            @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->merge(['class' => 'form-control']) }}
        >{{ $resolvedValue }}</textarea>
    @elseif ($type === 'select')
        <select
            id="{{ $inputId }}"
            name="{{ $name }}"
            @if ($required) required @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->merge(['class' => 'form-control']) }}
        >
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $resolvedValue === (string) $optionValue)>
                    {{ $optionLabel }}
                </option>
            @endforeach
        </select>
    @else
        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $resolvedValue }}"
            @if ($required) required @endif
            @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->merge(['class' => 'form-control']) }}
        >
    @endif

    @if ($help)
        <p id="{{ $helpId }}" class="form-help">{{ $help }}</p>
    @endif

    @error($name)
        <p id="{{ $errorId }}" class="form-error" role="alert">{{ $message }}</p>
    @enderror
</div>
