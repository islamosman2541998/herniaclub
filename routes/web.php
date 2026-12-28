<?php

use App\Http\Controllers\Front\ContentController;
use App\Http\Controllers\Front\FormController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\LegacyController;
use App\Http\Controllers\Front\SeoController;
use App\Support\Redirector;
use Illuminate\Support\Facades\Route;

require __DIR__.'/admin.php';

// Search engine files
Route::get('robots.txt', [SeoController::class, 'robots']);
Route::get('sitemap.xml', [SeoController::class, 'index']);
Route::get('sitemap-{type}.xml', [SeoController::class, 'sitemap'])->where('type', '[a-z]+');
Route::get('feed', [SeoController::class, 'feed']);
Route::get('site.webmanifest', [SeoController::class, 'manifest']);

// Old WordPress addresses (images, sitemaps, feeds) → their new place, 301.
Route::get('wp-content/uploads/{path}', [LegacyController::class, 'upload'])->where('path', '.+');
Route::get('{type}-sitemap.xml', [LegacyController::class, 'sitemap'])->where('type', '[a-z]+');
Route::get('wp-sitemap.xml', fn () => redirect(url('sitemap.xml'), 301));
Route::get('comments/feed', [LegacyController::class, 'feed']);
Route::get('{path}/feed', [LegacyController::class, 'feed'])->where('path', '.+');

$front = function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::post('contact', [FormController::class, 'contact'])->middleware('throttle:contact')->name('contact');
    // Activities blog pages, as WordPress numbered them: /activities/page/2/
    Route::get('{slug}/page/{pageNo}', [ContentController::class, 'show'])->where(['slug' => '[^/]+', 'pageNo' => '[0-9]+'])->name('content.page');
    Route::get('{slug}', [ContentController::class, 'show'])->where('slug', '[^/]+')->name('content');
};

Route::prefix('en')->name('en.')->middleware(['locale:en', 'page.cache'])->group($front);
Route::name('ar.')->middleware(['locale:ar', 'page.cache'])->group($front);

Route::fallback(fn () => Redirector::handle() ?? abort(404));
