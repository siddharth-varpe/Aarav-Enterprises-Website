<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\GooglePlaceReviewsService;
use Illuminate\Http\Response;

class GoogleReviewsController extends Controller
{
    public function fragment(GooglePlaceReviewsService $reviewsService): Response
    {
        $reviewData = $reviewsService->fetchReviews();

        $html = view('components.google-reviews-content', [
            'reviewData' => $reviewData,
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
            'Pragma' => 'no-cache',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
