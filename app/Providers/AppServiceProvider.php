<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Spatie\Translatable\Facades\Translatable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Missing English text falls back to Arabic.
        Translatable::fallback(fallbackLocale: 'ar', fallbackAny: true);

        Paginator::useBootstrapFive();

        // On the live server every generated link (canonical, sitemap, Open Graph) uses APP_URL
        // exactly: https://herniaclub.com, never www or http.
        // A malformed APP_URL (e.g. "https:example.com" without //) is ignored, so links then follow the
        // address the visitor used instead of breaking every CSS, JS and image link on the site.
        $appUrl = rtrim((string) config('app.url'), '/');
        if ($this->app->environment('production')
            && preg_match('#^https?://[^/\s]+#i', $appUrl) && filter_var($appUrl, FILTER_VALIDATE_URL)) {
            URL::forceRootUrl($appUrl);
            if (str_starts_with(strtolower($appUrl), 'https://')) {
                URL::forceScheme('https');
            }
        }

        RateLimiter::for('contact', fn (Request $request) => [
            Limit::perMinute(5)->by($request->ip()),
            Limit::perDay(30)->by($request->ip()),
        ]);
    }
}
