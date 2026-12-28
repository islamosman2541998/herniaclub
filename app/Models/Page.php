<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasSeo, HasTranslations, SiteContent;

    /** Fixed templates have their own layout on the site; "default" shows the page text. */
    public const TEMPLATES = ['default', 'about', 'management', 'members', 'topics', 'activities', 'contact'];

    protected $guarded = ['id'];

    public array $translatable = ['title', 'heading', 'content', 'meta_title', 'meta_description', 'meta_keywords'];

    protected $casts = ['is_active' => 'boolean', 'show_in_sitemap' => 'boolean', 'noindex' => 'boolean'];

    public function url(): string
    {
        return lurl($this->slug);
    }

    /** URL of the page that uses a template (topics, activities…), or the home page. */
    public static function urlFor(string $template): string
    {
        $slug = \App\Support\SiteData::pageSlugs()[$template] ?? null;

        return $slug ? lurl($slug) : lurl();
    }

    public static function titleFor(string $template, ?string $default = null): ?string
    {
        return \App\Support\SiteData::pages()->firstWhere('template', $template)?->title ?? $default;
    }

    public function seoImage(): ?string
    {
        return $this->og_image ?: $this->image;
    }
}
