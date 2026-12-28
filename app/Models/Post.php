<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

/** A medical topic. All topics form the "activities" blog; the listed ones also show on the topics page. */
class Post extends Model
{
    use HasSeo, HasTranslations, SiteContent;

    protected $guarded = ['id'];

    public array $translatable = ['title', 'author_name', 'excerpt', 'content', 'meta_title', 'meta_description', 'meta_keywords'];

    protected $casts = [
        'published_at' => 'datetime', 'is_active' => 'boolean', 'show_in_topics' => 'boolean', 'show_on_home' => 'boolean', 'noindex' => 'boolean',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /** Active and already published. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('posts.is_active', true)->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function url(): string
    {
        return lurl($this->slug);
    }

    /** The doctor's name shown on the topic: written name, else the linked member's name. */
    public function authorLabel(): ?string
    {
        return $this->author_name ?: $this->member?->name;
    }

    public function summary(int $words = 30): string
    {
        return excerpt($this->excerpt ?: $this->content, $words);
    }
}
