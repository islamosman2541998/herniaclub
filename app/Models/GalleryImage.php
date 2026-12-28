<?php

namespace App\Models;

use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class GalleryImage extends Model
{
    use HasTranslations, SiteContent;

    protected $guarded = ['id'];

    public array $translatable = ['caption'];

    protected $casts = ['is_active' => 'boolean'];
}
