<?php

namespace App\Support;

use App\Models\MenuItem;
use App\Models\Page;
use App\Models\SocialLink;

/** Cached lookups shared by every public page. */
class SiteData
{
    public static function menu(string $location)
    {
        return SiteCache::remember('site.menus', fn () => MenuItem::active()->ordered()->with('page')->get())
            ->where('location', $location)->values();
    }

    public static function socials(?string $place = null)
    {
        $all = SiteCache::remember('site.socials', fn () => SocialLink::active()->ordered()->get());

        return $place ? $all->where($place, true)->values() : $all;
    }

    /** Active pages (without their text), for links between sections. */
    public static function pages()
    {
        return SiteCache::remember('site.pages', fn () => Page::active()->ordered()->get(['id', 'title', 'slug', 'template']));
    }

    /** template => slug of the first active page that uses it. */
    public static function pageSlugs(): array
    {
        return static::pages()->reject(fn ($p) => $p->template === 'default')->unique('template')->pluck('slug', 'template')->all();
    }
}
