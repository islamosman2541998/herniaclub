<?php

use App\Support\Settings;
use Illuminate\Database\Migrations\Migration;

/**
 * The default share image was the small transparent logo (299×201), which Facebook, WhatsApp and X crop.
 * Switch it to the 1200×630 image with the whole logo centred, unless another image was already chosen.
 */
return new class extends Migration
{
    private const OLD = 'assets/media/2023/02/WhatsApp_Image_2022-11-02_at_13.50.01-removebg-preview-1.png';

    private const NEW = 'assets/img/share-image.jpg';

    public function up(): void
    {
        $current = Settings::get('seo_og_image');
        if ((! $current || $current === self::OLD || $current === Settings::get('logo')) && is_file(public_path(self::NEW))) {
            Settings::set(['seo_og_image' => self::NEW]);
        }
    }

    public function down(): void
    {
        if (Settings::get('seo_og_image') === self::NEW) {
            Settings::set(['seo_og_image' => self::OLD]);
        }
    }
};
