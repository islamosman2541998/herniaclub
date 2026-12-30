<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/** Default values for every setting the dashboard controls. Existing values are kept. */
class SettingsSeeder extends Seeder
{
    public static function defaults(): array
    {
        $t = fn ($ar, $en) => ['ar' => $ar, 'en' => $en];
        $img = json_decode(file_get_contents(database_path('data/content.json')), true)['images'];

        return [
            // General
            'site_name' => $t('نادي جدة لجراحة الفتق', 'Jeddah Hernia Club'),
            'site_short_name' => $t('نادي جدة لجراحة الفتق', 'Jeddah Hernia Club'),
            'site_tagline' => $t('تجمع علمي يضم الجراحين المهتمين بجراحة الفتق وترميم جدار البطن في السعودية', 'A scientific group of surgeons dedicated to hernia surgery and abdominal wall reconstruction in Saudi Arabia'),
            'logo' => $img['logo'],
            'footer_logo' => 'assets/img/logo-footer.png',
            'favicon' => $img['favicon'],
            'theme_color' => '#e3161e',
            'copyright' => $t('جميع الحقوق محفوظة لموقع نادي جدة لجراحة الفتق', 'All rights reserved, Jeddah Hernia Club'),
            'english_enabled' => true,
            'show_language_switcher' => true,
            'posts_per_page' => 10,
            'page_hero_image' => 'assets/media/2022/10/WhatsApp-Image-2022-10-18-at-1.09.12-PM.jpeg',
            'page_hero_overlay' => '#1c1f24',
            'page_hero_opacity' => 75,
            'footer_cta_enabled' => true, 'footer_cta_phone' => true,
            'footer_cta_title' => ['ar' => 'عندك سؤال عن الفتق أو علاجه؟', 'en' => 'Have a question about hernia or its treatment?'],
            'footer_cta_text' => ['ar' => 'فريق نادي جدة لجراحة الفتق يسعد بالرد على استفساراتكم.', 'en' => 'The Jeddah Hernia Club team is happy to answer your questions.'],
            'footer_cta_button' => ['ar' => 'تواصل معنا', 'en' => 'Contact us'], 'footer_cta_url' => '',
            'footer_about' => ['ar' => '', 'en' => ''], 'footer_links_title' => ['ar' => '', 'en' => ''], 'footer_watermark' => true,
            'footer_topics_enabled' => true, 'footer_topics_title' => ['ar' => '', 'en' => ''], 'footer_topics_count' => 4,
            'footer_contact_enabled' => true, 'footer_contact_title' => ['ar' => '', 'en' => ''],
            'anim_enabled' => true, 'anim_style' => 'rise', 'anim_mobile' => true, 'anim_speed' => 800, 'anim_stagger' => 110,
            'anim_image_reveal' => true, 'anim_card_effects' => true,
            'topic_icon' => $img['topic_icon'],
            'member_avatar' => $img['member_avatar'],
            'share_buttons_enabled' => true,

            // Contact
            'contact_phone' => '0537753535',
            'contact_email' => 'herniaclub@hotmail.com',
            'contact_form_enabled' => true,
            'contact_success_message' => $t('شكراً لتواصلك معنا، تم استلام رسالتك وسنرد عليك قريباً.', 'Thank you for contacting us. We received your message and will reply soon.'),
            'contact_notify_enabled' => false,
            'contact_notify_email' => 'herniaclub@hotmail.com',
            'address_city' => $t('جدة', 'Jeddah'),
            'address_country' => 'SA',

            // Home page
            'home_sections_order' => ['hero', 'about', 'news', 'activities', 'topics', 'contact'],
            'home_hero_enabled' => true, 'home_about_enabled' => true, 'home_news_enabled' => true,
            'home_activities_enabled' => true, 'home_topics_enabled' => true, 'home_contact_enabled' => true,
            'home_hero_interval' => 7,
            'home_hero_height' => 82, 'home_hero_height_mobile' => 560, 'home_hero_title_size' => 58,
            'home_hero_autoplay' => true, 'home_hero_pause_hover' => true, 'home_hero_effect' => 'fade', 'home_hero_speed' => 1100,
            'home_hero_loop' => true, 'home_hero_arrows' => true, 'home_hero_dots' => true, 'home_hero_zoom' => true,
            'home_hero_text_animation' => true, 'home_hero_title_line' => true, 'home_hero_bottom_line' => true,
            'home_about_title' => $t('من نحن', 'About Us'),
            'home_about_bg' => $img['about_bg'],
            'home_news_title' => $t('الأخبار', 'News'),
            'home_news_count' => 3,
            'home_activities_title' => $t('الأنشطة', 'Activities'),
            'home_videos_enabled' => true, 'home_videos_title' => $t('فيديوهات من فعاليات النادي', 'Videos from club events'),
            'home_videos_per_view' => 4, 'home_videos_autoplay' => true, 'home_videos_interval' => 5, 'home_videos_loop' => true, 'home_videos_captions' => true,
            'home_gallery_enabled' => true, 'home_gallery_title' => $t('صور من فعاليات النادي', 'Photos from club events'),
            'home_gallery_per_view' => 3, 'home_gallery_autoplay' => true, 'home_gallery_interval' => 4, 'home_gallery_loop' => true, 'home_gallery_captions' => true,
            'home_topics_title' => $t('المواضيع الطبية', 'Medical Topics'),
            'home_contact_title' => $t('اتصل بنا', 'Contact Us'),
            'home_contact_bg' => $img['contact_bg'],

            // Loading screen between pages
            'preloader_enabled' => true,
            'preloader_logo' => 'assets/img/logo-mark.png',
            'preloader_text' => $t('', ''),
            'preloader_bg' => '#ffffff',
            'preloader_accent' => '#e3161e',
            'preloader_min_seconds' => 0,
            'preloader_max_seconds' => 4,

            // Login page
            'login_title' => $t('لوحة التحكم', 'Dashboard'),
            'login_subtitle' => $t('سجّل الدخول لإدارة موقع نادي جدة لجراحة الفتق', 'Sign in to manage the Jeddah Hernia Club website'),
            'login_logo' => $img['logo'],
            'login_bg' => $img['contact_bg'],
            'login_color' => '#e3161e',
            'login_remember' => true,
            'login_captcha' => false,
            'login_max_attempts' => 5,
            'login_lockout_minutes' => 15,

            // SEO
            'seo_indexing' => true,
            'seo_title_format' => $t('%title% – %site%', '%title% – %site%'),
            'seo_share_title' => $t('نادي جدة لجراحة الفتق – Jeddah Hernia Club', 'Jeddah Hernia Club'),
            'seo_home_title' => $t('Jeddah Hernia Club – نادي جدة لجراحة الفتق', 'Jeddah Hernia Club – Hernia Surgery and Abdominal Wall Reconstruction'),
            'seo_description' => $t('نادي جدة لجراحة الفتق تجمع حرفي علمي يضم الجراحين المهتمين بجراحة الفتق و ترميم جدار البطن في السعودية.', 'Jeddah Hernia Club is a scientific group of surgeons interested in hernia surgery and abdominal wall reconstruction in Saudi Arabia.'),
            'seo_home_description' => $t('', ''),
            'seo_keywords' => $t('نادي جدة لجراحة الفتق, جراحة الفتق, الفتق الإربي, ترميم جدار البطن, جدة', 'Jeddah Hernia Club, hernia surgery, inguinal hernia, abdominal wall reconstruction, Jeddah'),
            'seo_og_image' => 'assets/img/share-image.jpg',
            'seo_twitter_handle' => '@HerniaClub',
            'seo_facebook_app_id' => '',
            'schema_type' => 'MedicalOrganization',
            'verify_google' => '', 'verify_bing' => '', 'verify_yandex' => '', 'verify_pinterest' => '', 'verify_facebook' => '',
            'sitemap_pages' => true, 'sitemap_posts' => true, 'sitemap_news' => true, 'sitemap_members' => true,
            'sitemap_include_english' => true,
            'robots_extra' => '',

            // Ads and tracking (all off until an ID is entered)
            'tracking_enabled' => true,
            'ga4_enabled' => false, 'ga4_id' => '',
            'gtm_enabled' => false, 'gtm_id' => '',
            'gads_enabled' => false, 'gads_id' => '', 'gads_label' => '',
            'meta_pixel_enabled' => false, 'meta_pixel_id' => '',
            'snap_pixel_enabled' => false, 'snap_pixel_id' => '',
            'tiktok_pixel_enabled' => false, 'tiktok_pixel_id' => '',
            'x_pixel_enabled' => false, 'x_pixel_id' => '', 'x_lead_event_id' => '',
            'linkedin_enabled' => false, 'linkedin_id' => '', 'linkedin_conversion_id' => '',
            'clarity_enabled' => false, 'clarity_id' => '',
            'custom_head_enabled' => false, 'custom_head_code' => '',
            'custom_body_enabled' => false, 'custom_body_code' => '',

            // Performance
            'page_cache_enabled' => true,
            'page_cache_minutes' => 60,
        ];
    }

    public function run(): void
    {
        foreach (self::defaults() as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
