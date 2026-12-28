<?php

use App\Support\Settings;

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Settings::get($key, $default);
    }
}

if (! function_exists('tsetting')) {
    /** Translated setting for the current locale. */
    function tsetting(string $key, $default = null)
    {
        return Settings::trans($key, $default);
    }
}

if (! function_exists('media')) {
    /** Public URL of a stored file path (assets/…, uploads/…) or a full URL. */
    function media(?string $path, ?string $fallback = null): ?string
    {
        $path = $path ?: $fallback;
        if (! $path) {
            return null;
        }

        return preg_match('#^(https?:)?//#', $path) ? $path : asset(ltrim($path, '/'));
    }
}

if (! function_exists('lurl')) {
    /**
     * Site URL in the current language: Arabic at the root, English under /en.
     * Page addresses end with "/" like the old WordPress site (/about-us/); pass $slash = false
     * for form endpoints (contact).
     */
    function lurl(string $path = '', ?string $locale = null, bool $slash = true): string
    {
        $locale ??= app()->getLocale();
        $path = trim($path, '/');
        $prefix = $locale === 'en' ? 'en' : '';
        $full = trim($prefix.'/'.$path, '/');
        $url = rtrim(url($full === '' ? '/' : $full), '/');

        return $slash ? $url.'/' : $url;
    }
}

if (! function_exists('switch_locale_url')) {
    /** Same page in the other language. */
    function switch_locale_url(string $locale): string
    {
        $path = trim(rawurldecode(request()->path()), '/');
        $path = preg_replace('#^en(/|$)#', '', $path);
        $query = request()->getQueryString();

        return lurl($path, $locale).($query ? '?'.$query : '');
    }
}

if (! function_exists('is_rtl')) {
    function is_rtl(): bool
    {
        return app()->getLocale() === 'ar';
    }
}

if (! function_exists('ar_date')) {
    /** "26 مارس 2025", or "March 26, 2025" on the English site. */
    function ar_date($date): string
    {
        if (! $date) {
            return '';
        }
        $date = \Illuminate\Support\Carbon::parse($date);
        if (app()->getLocale() !== 'ar') {
            return $date->format('F j, Y');
        }
        $months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];

        return $date->day.' '.$months[$date->month - 1].' '.$date->year;
    }
}

if (! function_exists('month_name')) {
    function month_name(int $month): string
    {
        $ar = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];

        return app()->getLocale() === 'ar' ? $ar[$month - 1] : date('F', mktime(0, 0, 0, $month, 1));
    }
}

if (! function_exists('tracking_active')) {
    /** Ads/analytics code runs whenever the main switch in Settings → Ads & tracking is on. */
    function tracking_active(): bool
    {
        return (bool) setting('tracking_enabled', true);
    }
}

if (! function_exists('icon')) {
    /** Tabler icon (webfont). */
    function icon(string $name, string $class = ''): \Illuminate\Support\HtmlString
    {
        return new \Illuminate\Support\HtmlString('<i class="ti ti-'.e($name).($class ? ' '.e($class) : '').'" aria-hidden="true"></i>');
    }
}

if (! function_exists('excerpt')) {
    /** First words of an HTML text. */
    function excerpt(?string $html, int $words = 28): string
    {
        $text = html_entity_decode(strip_tags(str_replace(['<br/>', '<br>', '<br />', '</p>', '</li>'], ' ', (string) $html)), ENT_QUOTES, 'UTF-8');
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        $parts = $text === '' ? [] : explode(' ', $text);

        return count($parts) > $words ? implode(' ', array_slice($parts, 0, $words)).'…' : $text;
    }
}

if (! function_exists('flip_icon')) {
    /** Direction-aware icon name: "arrow-left" on the Arabic site becomes "arrow-right" on the English one. */
    function flip_icon(string $name): string
    {
        if (is_rtl()) {
            return $name;
        }

        return str_contains($name, 'left') ? str_replace('left', 'right', $name) : str_replace('right', 'left', $name);
    }
}
