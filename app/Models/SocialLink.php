<?php

namespace App\Models;

use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use SiteContent;

    public const PLACES = ['in_header', 'in_footer', 'in_contact'];

    /** Platform => Tabler icon name. */
    public const PLATFORMS = [
        'facebook' => 'brand-facebook', 'twitter' => 'brand-x', 'instagram' => 'brand-instagram', 'linkedin' => 'brand-linkedin',
        'youtube' => 'brand-youtube', 'snapchat' => 'brand-snapchat', 'tiktok' => 'brand-tiktok', 'whatsapp' => 'brand-whatsapp',
        'telegram' => 'brand-telegram', 'email' => 'mail', 'phone' => 'phone', 'website' => 'world',
    ];

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean', 'in_header' => 'boolean', 'in_footer' => 'boolean', 'in_contact' => 'boolean'];

    public function label(): string
    {
        return __('site.social.'.$this->platform);
    }
}
