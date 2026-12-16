@props([
    'reviewData',
    'ownerReviews' => [],
])

@php
    $state = $reviewData['state'] ?? 'disabled';
    $rating = $reviewData['rating'] ?? null;
    $count = $reviewData['user_rating_count'] ?? null;
    $reviews = $reviewData['reviews'] ?? [];
    $profileUrl = $reviewData['profile_url'] ?? config('google.maps.profile_url');
    $writeReviewUrl = $reviewData['write_review_url'] ?? $profileUrl;
    $hasLiveApiReviews = $state === 'ready' && ($rating !== null || count($reviews) > 0);
    $displayedReviews = $hasLiveApiReviews ? $reviews : (is_array($ownerReviews) ? $ownerReviews : []);
@endphp

@if ($hasLiveApiReviews || count($displayedReviews) > 0)
    <div class="reviews-showcase stack stack--lg">
        @if ($hasLiveApiReviews)
            {{-- Live Rating Summary & Official Google Maps Attribution --}}
            <div class="reviews-summary">
                <div class="reviews-summary__score">
                    @if ($rating !== null)
                        <div class="reviews-summary__value tabular-nums">
                            <strong>{{ number_format((float) $rating, 1) }}</strong>
                            <span>/ 5</span>
                        </div>

                        <div class="review-stars review-stars--lg" aria-label="Average Google customer rating: {{ number_format((float) $rating, 1) }} out of 5 stars">
                            @for ($star = 1; $star <= 5; $star++)
                                @php $isFilled = $rating >= ($star - 0.35); @endphp
                                <svg
                                    class="review-star {{ $isFilled ? 'review-star--filled' : 'review-star--empty' }}"
                                    viewBox="0 0 24 24"
                                    aria-hidden="true"
                                >
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                </svg>
                            @endfor
                        </div>
                    @endif

                    @if ($count !== null)
                        <p class="text-small tabular-nums">
                            <strong>{{ number_format((int) $count) }}</strong> {{ (int) $count === 1 ? 'Google customer rating' : 'Google customer ratings' }}
                        </p>
                    @endif
                </div>

                <div class="reviews-summary__meta stack stack--sm">
                    <div class="google-attribution">
                        <span class="google-attribution__mark">Google Maps</span>
                        <span class="text-small">
                            Live customer reviews retrieved from
                            <a href="{{ $profileUrl }}" target="_blank" rel="noopener noreferrer">
                                {{ config('google.maps.listing_name') }}
                            </a>.
                        </span>
                    </div>
                    <p class="text-small">
                        Reviews are ordered by relevance as returned by Google and reflect individual customer submissions.
                    </p>
                </div>
            </div>
        @endif

        {{-- Horizontal Auto-Scrolling Google Maps Customer Reviews Carousel --}}
        @if (count($displayedReviews) > 0)
            <div class="reviews-carousel" data-reviews-autoscroll>
                <div class="reviews-rail-bar">
                    <div class="google-attribution">
                        <span class="google-attribution__mark">Google Maps</span>
                        <span class="text-small">
                            {{ count($displayedReviews) }} customer {{ count($displayedReviews) === 1 ? 'review' : 'reviews' }} for
                            <a href="{{ $profileUrl }}" target="_blank" rel="noopener noreferrer">{{ config('google.maps.listing_name') }}</a>
                        </span>
                    </div>
                </div>

                <div
                    class="reviews-track"
                    tabindex="0"
                    role="region"
                    aria-label="Horizontal scrolling Google customer reviews"
                    data-reviews-track
                >
                    @foreach ($displayedReviews as $review)
                        <article class="review-card reflect-card">
                            <header class="review-card__header">
                                <div class="review-card__author">
                                    @if (! empty($review['author_photo_url']))
                                        <img
                                            src="{{ $review['author_photo_url'] }}"
                                            alt="{{ $review['author_name'] ? $review['author_name'] . ' profile photo' : '' }}"
                                            width="44"
                                            height="44"
                                            loading="lazy"
                                            referrerpolicy="no-referrer"
                                            class="review-card__avatar"
                                        >
                                    @else
                                        <span class="review-card__avatar-fallback" aria-hidden="true">
                                            {{ mb_strtoupper(mb_substr((string) ($review['author_name'] ?? 'G'), 0, 1)) }}
                                        </span>
                                    @endif

                                    <div class="stack" style="gap: 0.15rem;">
                                        @if (! empty($review['author_name']))
                                            @if (! empty($review['author_uri']))
                                                <a
                                                    href="{{ $review['author_uri'] }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="review-card__author-name"
                                                >
                                                    {{ $review['author_name'] }}
                                                </a>
                                            @else
                                                <span class="review-card__author-name">{{ $review['author_name'] }}</span>
                                            @endif
                                        @else
                                            <span class="review-card__author-name">Google Maps Reviewer</span>
                                        @endif

                                        @if (! empty($review['relative_time']) || ! empty($review['publish_date_label']) || ! empty($review['review_meta']))
                                            <span class="text-small">
                                                {{ collect([$review['review_meta'] ?? null, $review['relative_time'] ?? ($review['publish_date_label'] ?? null)])->filter()->implode(' • ') }}
                                                @if (! empty($review['relative_time']) && ! empty($review['publish_date_label']))
                                                    &bull; <time datetime="{{ $review['publish_time_iso'] }}">{{ $review['publish_date_label'] }}</time>
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if (! empty($review['rating']))
                                    <div class="review-stars" aria-label="Rated {{ $review['rating'] }} out of 5 stars">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <svg
                                                class="review-star {{ $star <= (int) $review['rating'] ? 'review-star--filled' : 'review-star--empty' }}"
                                                viewBox="0 0 24 24"
                                                aria-hidden="true"
                                            >
                                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                            </svg>
                                        @endfor
                                    </div>
                                @endif
                            </header>

                            @if (! empty($review['text']))
                                <p class="review-card__text">{{ $review['text'] }}</p>
                            @endif

                            @if (! empty($review['owner_response']))
                                <div class="review-card__owner-reply">
                                    <strong>Owner reply:</strong> {{ $review['owner_response'] }}
                                </div>
                            @endif

                            <footer class="review-card__footer">
                                @if (! empty($review['is_translated']))
                                    <span class="text-small">Translated by Google</span>
                                @else
                                    <span class="text-small">Google Maps Review</span>
                                @endif

                                @if (! empty($review['source_uri']))
                                    <a
                                        href="{{ $review['source_uri'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-small"
                                    >
                                        View on Google Maps &rarr;
                                    </a>
                                @elseif (! empty($review['author_uri']))
                                    <a
                                        href="{{ $review['author_uri'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-small"
                                    >
                                        Reviewer Profile &rarr;
                                    </a>
                                @else
                                    <a
                                        href="{{ $profileUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-small"
                                    >
                                        View on Google Maps &rarr;
                                    </a>
                                @endif
                            </footer>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="reviews-actions cluster">
            <div class="reviews-actions__buttons">
                <x-button-primary :href="$profileUrl" target="_blank" rel="noopener noreferrer">
                    Read All Reviews
                </x-button-primary>
                <x-button-secondary
                    :href="$writeReviewUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Review Us on Google Maps"
                >
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                    </svg>
                    <span>Review Us</span>
                </x-button-secondary>
            </div>
            @if (! $hasLiveApiReviews)
                <span class="text-small">Read customer reviews directly on Google Maps.</span>
            @endif
        </div>
    </div>
@else
    <div class="reviews-fallback">
        <div class="stack stack--sm">
            <div class="google-attribution">
                <span class="google-attribution__mark">Google Maps</span>
                <span class="text-small">{{ config('google.maps.listing_name') }}</span>
            </div>

            @if ($state === 'unavailable')
                <h3>Read Customer Reviews on Google Maps</h3>
                <p class="text-body">
                    Live Google customer reviews are temporarily unavailable right now. You can read customer feedback directly on our Google Maps business profile.
                </p>
            @elseif ($state === 'empty')
                <h3>View Customer Feedback on Google Maps</h3>
                <p class="text-body">
                    No individual reviews were returned at this moment. Visit our Google Maps listing to view updates or leave feedback.
                </p>
            @else
                <h3>Read customer reviews directly on Google Maps.</h3>
                <p class="text-body">
                    Visit the verified Google Maps profile for {{ config('google.maps.listing_name') }} in Rahatani, Pune to read authentic customer feedback or share your review.
                </p>
            @endif
        </div>

        <div class="contact-actions reviews-actions__buttons">
            <x-button-primary :href="$profileUrl" target="_blank" rel="noopener noreferrer">
                Read All Reviews
            </x-button-primary>
            <x-button-secondary
                :href="$writeReviewUrl"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Review Us on Google Maps"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                </svg>
                <span>Review Us</span>
            </x-button-secondary>
        </div>
    </div>
@endif
