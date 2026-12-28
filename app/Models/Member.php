<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Member extends Model
{
    use HasSeo, HasTranslations, SiteContent;

    /** Platforms a member profile can link to: key => [Tabler icon, translation key]. */
    public const SOCIALS = [
        'twitter' => 'brand-x', 'linkedin' => 'brand-linkedin', 'instagram' => 'brand-instagram', 'facebook' => 'brand-facebook',
        'snapchat' => 'brand-snapchat', 'youtube' => 'brand-youtube', 'whatsapp' => 'brand-whatsapp', 'envelope' => 'mail', 'phone' => 'phone',
    ];

    protected $guarded = ['id'];

    public array $translatable = ['name', 'role', 'bio', 'meta_title', 'meta_description', 'meta_keywords'];

    protected $casts = [
        'socials' => 'array', 'is_president' => 'boolean', 'has_page' => 'boolean', 'is_active' => 'boolean', 'noindex' => 'boolean',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function scopeClubMembers(Builder $query): Builder
    {
        return $query->where('is_president', false);
    }

    /** A member without a profile page (placeholders) shows as a plain card. */
    public function hasProfile(): bool
    {
        return $this->has_page && filled($this->slug);
    }

    public function url(): ?string
    {
        return $this->hasProfile() ? lurl($this->slug) : null;
    }

    public function photoUrl(): string
    {
        return media($this->photo, setting('member_avatar', 'assets/media/2022/08/imgbin-surgery-hospital-health-care-medicine-physician-others-sQnr-1.png'));
    }

    /** [['icon' => key, 'url' => …], …] without empty rows. */
    public function socialLinks(): array
    {
        return array_values(array_filter((array) $this->socials, fn ($s) => filled($s['url'] ?? null)));
    }

    public function seoTitle(): string
    {
        return $this->meta_title ?: strip_tags((string) $this->name);
    }

    public function seoImage(): ?string
    {
        return $this->og_image ?: $this->photo;
    }
}
