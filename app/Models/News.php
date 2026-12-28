<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class News extends Model
{
    use HasSeo, HasTranslations, SiteContent;

    protected $table = 'news';

    protected $guarded = ['id'];

    public array $translatable = ['title', 'card_title', 'content', 'meta_title', 'meta_description', 'meta_keywords'];

    protected $casts = [
        'gallery' => 'array', 'videos' => 'array', 'published_at' => 'datetime',
        'is_active' => 'boolean', 'show_on_home' => 'boolean', 'noindex' => 'boolean',
    ];

    public function url(): string
    {
        return lurl($this->slug);
    }

    public function cardTitle(): string
    {
        return $this->card_title ?: $this->title;
    }

    /** Card picture: the news image, else the first YouTube thumbnail, else the site logo. */
    public function cardImage(): ?string
    {
        if ($this->image) {
            return media($this->image);
        }
        foreach ($this->videoList() as $video) {
            if ($video['type'] === 'youtube') {
                return 'https://i.ytimg.com/vi/'.$video['src'].'/hqdefault.jpg';
            }
        }

        return media(setting('logo'));
    }

    public function scopeLatestFirst($query)
    {
        return $query->orderBy('sort')->orderByDesc('published_at')->orderByDesc('id');
    }

    /** Videos as [['type' => file|youtube, 'src' => …], …]. */
    public function videoList(): array
    {
        return array_values(array_filter(array_map(fn ($v) => Video::parse((string) $v), (array) $this->videos)));
    }
}
