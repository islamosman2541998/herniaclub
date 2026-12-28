<?php

namespace App\Models;

use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class MenuItem extends Model
{
    use HasTranslations, SiteContent;

    public const LOCATIONS = ['header', 'footer'];

    protected $guarded = ['id'];

    public array $translatable = ['label'];

    protected $casts = ['is_active' => 'boolean', 'new_tab' => 'boolean'];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function href(): string
    {
        if ($this->page) {
            return $this->page->url();
        }
        $url = (string) $this->url;

        return preg_match('#^(https?:|mailto:|tel:|\#)#', $url) ? $url : lurl(ltrim($url, '/'));
    }

    /** Highlight the item of the current section (page template or slug), or of the current address. */
    public function isCurrent(?string $section = null): bool
    {
        if ($section !== null) {
            if ($this->page) {
                return $this->page->template === $section || $this->page->slug === $section;
            }
            if (in_array(trim((string) $this->url, '/'), ['', 'en'], true)) {
                return $section === 'home';
            }
        }
        $href = rtrim(parse_url($this->href(), PHP_URL_PATH) ?? '/', '/');

        return rawurldecode($href) === rawurldecode(rtrim('/'.request()->path(), '/'));
    }
}
