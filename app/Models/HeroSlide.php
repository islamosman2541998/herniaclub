<?php

namespace App\Models;

use App\Models\Concerns\SiteContent;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class HeroSlide extends Model
{
    use HasTranslations, SiteContent;

    protected $guarded = ['id'];

    public array $translatable = ['title', 'text', 'button_label', 'button2_label'];

    protected $casts = ['is_active' => 'boolean', 'overlay' => 'integer'];

    public const FOCUS = ['top' => 'center 20%', 'center' => 'center 40%', 'bottom' => 'center 75%'];

    public const OVERLAY_STYLES = ['side', 'full', 'bottom'];

    public const ALIGNS = ['start', 'center', 'end'];

    public const BUTTON_STYLES = ['primary', 'light', 'outline', 'dark'];

    public function position(): string
    {
        return self::FOCUS[$this->focus] ?? self::FOCUS['center'];
    }

    /** "r, g, b" of a #hex colour, for rgba() in CSS. */
    public static function rgb(?string $hex, string $fallback): string
    {
        $hex = ltrim((string) $hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (! preg_match('/^[0-9a-f]{6}/i', $hex)) {
            $hex = ltrim($fallback, '#');
        }

        return implode(', ', array_map('hexdec', str_split(substr($hex, 0, 6), 2)));
    }

    /** CSS custom properties and classes for this slide. */
    public function styleVars(): string
    {
        return sprintf('--hero-shade: %s; --hero-shade-rgb: %s; --hero-text-rgb: %s;',
            max(0, min(100, (int) $this->overlay)) / 100,
            self::rgb($this->overlay_color, '#141011'),
            self::rgb($this->text_color, '#ffffff'));
    }

    public function classes(): string
    {
        $align = in_array($this->align, self::ALIGNS, true) ? $this->align : 'start';
        $style = in_array($this->overlay_style, self::OVERLAY_STYLES, true) ? $this->overlay_style : 'side';

        return "home-hero__slide--{$align} home-hero__slide--layer-{$style}";
    }

    /** Buttons with a label and a link: [['label', 'url', 'external', 'style'], …]. */
    public function buttons(): array
    {
        $out = [];
        foreach ([['button_label', 'button_url', 'button_style', 'primary'], ['button2_label', 'button2_url', 'button2_style', 'light']] as [$label, $url, $style, $default]) {
            $text = trim((string) $this->{$label});
            $href = trim((string) $this->{$url});
            if ($text === '' || $href === '') {
                continue;
            }
            $out[] = [
                'label' => $text,
                'url' => preg_match('#^(https?:|mailto:|tel:|\#)#', $href) ? $href : lurl(ltrim($href, '/')),
                'external' => (bool) preg_match('#^https?://#', $href) && ! str_starts_with($href, url('/')),
                'style' => in_array($this->{$style}, self::BUTTON_STYLES, true) ? $this->{$style} : $default,
            ];
        }

        return $out;
    }
}
