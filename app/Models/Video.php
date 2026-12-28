<?php

namespace App\Models;

use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Video extends Model
{
    use HasTranslations, SiteContent;

    protected $guarded = ['id'];

    public array $translatable = ['title'];

    protected $casts = ['is_active' => 'boolean'];

    /** A YouTube link/ID or a video file path → ['type', 'src']. */
    public static function parse(string $value): ?array
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~', $value, $m)
            || preg_match('~^youtube:([A-Za-z0-9_-]{11})$~', $value, $m)
            || preg_match('~^([A-Za-z0-9_-]{11})$~', $value, $m)) {
            return ['type' => 'youtube', 'src' => $m[1]];
        }

        return ['type' => 'file', 'src' => media($value)];
    }

    /** ['type', 'src'] for the video tile. */
    public function tile(): array
    {
        return $this->type === 'youtube' ? ['type' => 'youtube', 'src' => $this->src] : ['type' => 'file', 'src' => media($this->src)];
    }
}
