<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Product;
use App\Services\GooglePlaceReviewsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(GooglePlaceReviewsService $googlePlaceReviewsService): View
    {
        $totalBlogs = Blog::query()->count();
        $publishedBlogs = Blog::query()->published()->count();
        $draftBlogs = Blog::query()->where('status', Blog::STATUS_DRAFT)->count();
        $recentlyUpdatedCount = Blog::query()
            ->where('updated_at', '>=', now()->subDays(7))
            ->count();

        $recentBlogs = Blog::query()
            ->with('category')
            ->orderByDesc('updated_at')
            ->limit(6)
            ->get();

        $productStats = [
            'total' => Product::query()->count(),
            'published' => Product::query()->published()->count(),
            'drafts' => Product::query()->where('status', Product::STATUS_DRAFT)->count(),
            'featured' => Product::query()->where('is_featured', true)->count(),
        ];

        return view('admin.dashboard.index', [
            'stats' => [
                'total' => $totalBlogs,
                'published' => $publishedBlogs,
                'drafts' => $draftBlogs,
                'recently_updated' => $recentlyUpdatedCount,
            ],
            'productStats' => $productStats,
            'googleStatus' => $googlePlaceReviewsService->adminDiagnostics(),
            'recentBlogs' => $recentBlogs,
        ]);
    }
}
