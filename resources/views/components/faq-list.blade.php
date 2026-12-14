@props([
    'items' => [],
])

@if (count($items) > 0)
    <div class="faq-list">
        @foreach ($items as $index => $item)
            <details class="faq-item" @if ($index === 0) open @endif>
                <summary class="faq-item__question">
                    <span>{{ $item['question'] }}</span>
                    <span class="faq-item__indicator" aria-hidden="true"></span>
                </summary>
                <div class="faq-item__answer">
                    <p class="text-body">{{ $item['answer'] }}</p>
                </div>
            </details>
        @endforeach
    </div>
@endif
