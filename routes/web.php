<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageSeoController;
use App\Http\Controllers\Admin\ProductCategoryController as AdminProductCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\BlogController as PublicBlogController;
use App\Http\Controllers\Public\GoogleReviewsController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MediaController;
use App\Http\Controllers\Public\ProductController;
use App\Http\Controllers\Public\RobotsController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes (Fixed Five-Page Architecture + Dynamic Blog Posts)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::get('/about', [AboutController::class, 'index'])->name('public.about');
Route::get('/products', [ProductController::class, 'index'])->name('public.products');
Route::get('/services', [ServiceController::class, 'index'])->name('public.services');
Route::get('/blog', [PublicBlogController::class, 'index'])->name('public.blog.index');
Route::get('/blog/{slug}', [PublicBlogController::class, 'show'])->name('public.blog.show');
Route::get('/google-reviews/fragment', [GoogleReviewsController::class, 'fragment'])->name('public.google-reviews.fragment');
Route::get('/storage/{path}', [MediaController::class, 'show'])->where('path', '.*')->name('public.storage.asset');
Route::get('/sitemap.xml', SitemapController::class)->name('public.sitemap');
Route::get('/robots.txt', RobotsController::class)->name('public.robots');

/*
|--------------------------------------------------------------------------
| Administrative Routes (Authenticated, Protected, Noindex)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
        Route::get('/blogs/create', [AdminBlogController::class, 'create'])->name('blogs.create');
        Route::post('/blogs', [AdminBlogController::class, 'store'])->name('blogs.store');
        Route::get('/blogs/edit/{id}', [AdminBlogController::class, 'edit'])->whereNumber('id')->name('blogs.edit');
        Route::put('/blogs/{id}', [AdminBlogController::class, 'update'])->whereNumber('id')->name('blogs.update');
        Route::patch('/blogs/{id}/publish', [AdminBlogController::class, 'publish'])->whereNumber('id')->name('blogs.publish');
        Route::patch('/blogs/{id}/unpublish', [AdminBlogController::class, 'unpublish'])->whereNumber('id')->name('blogs.unpublish');
        Route::delete('/blogs/{id}', [AdminBlogController::class, 'destroy'])->whereNumber('id')->name('blogs.destroy');
        Route::get('/blogs/{id}/preview', [AdminBlogController::class, 'preview'])->whereNumber('id')->name('blogs.preview');
        Route::post('/blogs/preview-markdown', [AdminBlogController::class, 'previewMarkdown'])->name('blogs.preview-markdown');

        Route::post('/categories', [BlogCategoryController::class, 'store'])->name('categories.store');
        Route::delete('/categories/{id}', [BlogCategoryController::class, 'destroy'])->whereNumber('id')->name('categories.destroy');

        Route::get('/page-seo', [PageSeoController::class, 'index'])->name('page-seo.index');
        Route::get('/page-seo/{pageKey}/edit', [PageSeoController::class, 'edit'])->name('page-seo.edit');
        Route::put('/page-seo/{pageKey}', [PageSeoController::class, 'update'])->name('page-seo.update');

        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/edit/{id}', [AdminProductController::class, 'edit'])->whereNumber('id')->name('products.edit');
        Route::put('/products/{id}', [AdminProductController::class, 'update'])->whereNumber('id')->name('products.update');
        Route::patch('/products/{id}/publish', [AdminProductController::class, 'publish'])->whereNumber('id')->name('products.publish');
        Route::patch('/products/{id}/unpublish', [AdminProductController::class, 'unpublish'])->whereNumber('id')->name('products.unpublish');
        Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->whereNumber('id')->name('products.destroy');
        Route::get('/products/{id}/preview', [AdminProductController::class, 'preview'])->whereNumber('id')->name('products.preview');

        Route::get('/product-categories', [AdminProductCategoryController::class, 'index'])->name('product-categories.index');
        Route::get('/product-categories/create', [AdminProductCategoryController::class, 'create'])->name('product-categories.create');
        Route::post('/product-categories', [AdminProductCategoryController::class, 'store'])->name('product-categories.store');
        Route::get('/product-categories/edit/{id}', [AdminProductCategoryController::class, 'edit'])->whereNumber('id')->name('product-categories.edit');
        Route::put('/product-categories/{id}', [AdminProductCategoryController::class, 'update'])->whereNumber('id')->name('product-categories.update');
        Route::delete('/product-categories/{id}', [AdminProductCategoryController::class, 'destroy'])->whereNumber('id')->name('product-categories.destroy');
    });
});
