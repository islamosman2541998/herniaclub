<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Settings;
use App\Support\Upload;
use Illuminate\Http\Request;

/** Site settings in tabs. Every field here is read by the public site through setting()/tsetting(). */
class SettingsController extends Controller
{
    public const HOME_SECTIONS = ['hero', 'about', 'news', 'activities', 'topics', 'contact'];

    public function tabs(): array
    {
        return [
            'general' => ['icon' => 'bi-gear', 'groups' => [
                'identity' => [
                    ['name' => 'site_name', 'type' => 'text', 'trans' => true, 'required' => true],
                    ['name' => 'site_short_name', 'type' => 'text', 'trans' => true, 'col' => 6],
                    ['name' => 'theme_color', 'type' => 'color', 'col' => 6],
                    ['name' => 'site_tagline', 'type' => 'textarea', 'trans' => true, 'rows' => 2],
                    ['name' => 'copyright', 'type' => 'text', 'trans' => true],
                ],
                'logos' => [
                    ['name' => 'logo', 'type' => 'image', 'col' => 4],
                    ['name' => 'footer_logo', 'type' => 'image', 'col' => 4, 'help' => __('admin.help.footer_logo')],
                    ['name' => 'favicon', 'type' => 'image', 'col' => 4, 'help' => '192×192'],
                ],
                'languages' => [
                    ['name' => 'english_enabled', 'type' => 'toggle', 'col' => 6, 'help' => __('admin.help.english_enabled')],
                    ['name' => 'show_language_switcher', 'type' => 'toggle', 'col' => 6],
                ],
                'pages_look' => [
                    ['name' => 'page_hero_image', 'type' => 'image', 'col' => 4, 'help' => __('admin.help.page_hero_image')],
                    ['name' => 'page_hero_overlay', 'type' => 'color', 'col' => 4, 'help' => __('admin.help.page_hero_overlay')],
                    ['name' => 'page_hero_opacity', 'type' => 'number', 'col' => 4, 'min' => 0, 'max' => 100, 'help' => __('admin.help.page_hero_opacity')],
                    ['name' => 'posts_per_page', 'type' => 'number', 'col' => 4, 'min' => 1, 'max' => 50, 'help' => __('admin.help.posts_per_page')],
                    ['name' => 'topic_icon', 'type' => 'image', 'col' => 4, 'help' => __('admin.help.topic_icon')],
                    ['name' => 'member_avatar', 'type' => 'image', 'col' => 4, 'help' => __('admin.help.member_avatar')],
                ],
                'animations' => [
                    ['name' => 'anim_enabled', 'type' => 'toggle', 'col' => 4, 'help' => __('admin.help.anim_enabled')],
                    ['name' => 'anim_style', 'type' => 'select', 'col' => 4, 'placeholder' => false, 'options' => [
                        'rise' => __('admin.anim.rise'), 'fade' => __('admin.anim.fade'), 'zoom' => __('admin.anim.zoom'),
                        'slide' => __('admin.anim.slide'), 'flip' => __('admin.anim.flip'),
                    ]],
                    ['name' => 'anim_mobile', 'type' => 'toggle', 'col' => 4, 'help' => __('admin.help.anim_mobile')],
                    ['name' => 'anim_speed', 'type' => 'number', 'col' => 4, 'min' => 200, 'max' => 2500, 'help' => __('admin.help.anim_speed')],
                    ['name' => 'anim_stagger', 'type' => 'number', 'col' => 4, 'min' => 0, 'max' => 500, 'help' => __('admin.help.anim_stagger')],
                    ['name' => 'anim_image_reveal', 'type' => 'toggle', 'col' => 4, 'help' => __('admin.help.anim_image_reveal')],
                    ['name' => 'anim_card_effects', 'type' => 'toggle', 'col' => 4, 'help' => __('admin.help.anim_card_effects')],
                ],
            ]],
            'contact' => ['icon' => 'bi-telephone', 'groups' => [
                'contact' => [
                    ['name' => 'contact_phone', 'type' => 'text', 'col' => 6, 'dir' => 'ltr'],
                    ['name' => 'contact_email', 'type' => 'email', 'col' => 6, 'dir' => 'ltr'],
                    ['name' => 'social_facebook_url', 'type' => 'url', 'col' => 12, 'dir' => 'ltr', 'help' => __('admin.help.social_facebook_url')],
                ],
                'contact_form' => [
                    ['name' => 'contact_form_enabled', 'type' => 'toggle', 'col' => 12],
                    ['name' => 'contact_success_message', 'type' => 'textarea', 'trans' => true, 'rows' => 2],
                    ['name' => 'contact_notify_enabled', 'type' => 'toggle', 'col' => 6, 'help' => __('admin.help.contact_notify')],
                    ['name' => 'contact_notify_email', 'type' => 'email', 'col' => 6, 'dir' => 'ltr'],
                ],
                'address' => [
                    ['name' => 'address_city', 'type' => 'text', 'trans' => true, 'col' => 6],
                    ['name' => 'address_country', 'type' => 'text', 'col' => 6, 'dir' => 'ltr', 'help' => 'SA'],
                ],
            ]],
            'home' => ['icon' => 'bi-house', 'groups' => [
                'sections' => [
                    ['name' => 'home_sections_order', 'type' => 'sections'],
                ],
                'hero' => [
                    ['name' => 'home_hero_note', 'type' => 'hero_note', 'col' => 12],
                    ['name' => 'home_hero_height', 'type' => 'number', 'col' => 4, 'min' => 40, 'max' => 100, 'help' => __('admin.help.hero_height')],
                    ['name' => 'home_hero_height_mobile', 'type' => 'number', 'col' => 4, 'min' => 360, 'max' => 900, 'help' => __('admin.help.hero_height_mobile')],
                    ['name' => 'home_hero_title_size', 'type' => 'number', 'col' => 4, 'min' => 28, 'max' => 90, 'help' => __('admin.help.hero_title_size')],
                    ['name' => 'home_hero_autoplay', 'type' => 'toggle', 'col' => 4, 'help' => __('admin.help.hero_autoplay')],
                    ['name' => 'home_hero_interval', 'type' => 'number', 'col' => 4, 'min' => 3, 'max' => 30],
                    ['name' => 'home_hero_pause_hover', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'home_hero_effect', 'type' => 'select', 'col' => 4, 'options' => ['fade' => __('admin.hero.effect.fade'), 'slide' => __('admin.hero.effect.slide')]],
                    ['name' => 'home_hero_speed', 'type' => 'number', 'col' => 4, 'min' => 200, 'max' => 3000, 'help' => __('admin.help.hero_speed')],
                    ['name' => 'home_hero_loop', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'home_hero_arrows', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'home_hero_dots', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'home_hero_zoom', 'type' => 'toggle', 'col' => 4, 'help' => __('admin.help.hero_zoom')],
                    ['name' => 'home_hero_text_animation', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'home_hero_title_line', 'type' => 'toggle', 'col' => 4, 'help' => __('admin.help.hero_title_line')],
                    ['name' => 'home_hero_bottom_line', 'type' => 'toggle', 'col' => 4, 'help' => __('admin.help.hero_bottom_line')],
                ],
                'about' => [
                    ['name' => 'home_about_title', 'type' => 'text', 'trans' => true, 'col' => 6, 'help' => __('admin.help.about_text')],
                    ['name' => 'home_about_bg', 'type' => 'image', 'col' => 6],
                ],
                'news_activities' => [
                    ['name' => 'home_news_title', 'type' => 'text', 'trans' => true, 'col' => 8, 'help' => __('admin.help.manage_in', ['section' => __('admin.nav.news')])],
                    ['name' => 'home_news_count', 'type' => 'number', 'col' => 4, 'min' => 1, 'max' => 12],
                    ['name' => 'home_activities_title', 'type' => 'text', 'trans' => true, 'help' => __('admin.help.activities_section')],
                    ['name' => 'home_topics_title', 'type' => 'text', 'trans' => true, 'help' => __('admin.help.home_topics')],
                ],
                'activities_sliders' => [
                    ['name' => 'home_videos_enabled', 'type' => 'toggle', 'col' => 4, 'help' => __('admin.help.home_videos', ['section' => __('admin.nav.videos')])],
                    ['name' => 'home_videos_title', 'type' => 'text', 'trans' => true, 'col' => 8, 'help' => __('admin.help.slider_heading')],
                    ['name' => 'home_videos_per_view', 'type' => 'number', 'col' => 3, 'min' => 1, 'max' => 6, 'help' => __('admin.help.slider_per_view')],
                    ['name' => 'home_videos_autoplay', 'type' => 'toggle', 'col' => 3, 'help' => __('admin.help.slider_autoplay_video')],
                    ['name' => 'home_videos_interval', 'type' => 'number', 'col' => 2, 'min' => 2, 'max' => 20],
                    ['name' => 'home_videos_loop', 'type' => 'toggle', 'col' => 2],
                    ['name' => 'home_videos_captions', 'type' => 'toggle', 'col' => 2],
                    ['name' => 'home_gallery_enabled', 'type' => 'toggle', 'col' => 4, 'help' => __('admin.help.home_gallery', ['section' => __('admin.nav.gallery-images')])],
                    ['name' => 'home_gallery_title', 'type' => 'text', 'trans' => true, 'col' => 8, 'help' => __('admin.help.slider_heading')],
                    ['name' => 'home_gallery_per_view', 'type' => 'number', 'col' => 3, 'min' => 1, 'max' => 6, 'help' => __('admin.help.slider_per_view')],
                    ['name' => 'home_gallery_autoplay', 'type' => 'toggle', 'col' => 3],
                    ['name' => 'home_gallery_interval', 'type' => 'number', 'col' => 2, 'min' => 2, 'max' => 20],
                    ['name' => 'home_gallery_loop', 'type' => 'toggle', 'col' => 2],
                    ['name' => 'home_gallery_captions', 'type' => 'toggle', 'col' => 2],
                ],
                'contact_section' => [
                    ['name' => 'home_contact_title', 'type' => 'text', 'trans' => true, 'col' => 6],
                    ['name' => 'home_contact_bg', 'type' => 'image', 'col' => 6],
                ],
            ]],
            'footer' => ['icon' => 'bi-layout-text-window-reverse', 'groups' => [
                'footer_cta' => [
                    ['name' => 'footer_cta_enabled', 'type' => 'toggle', 'col' => 6],
                    ['name' => 'footer_cta_phone', 'type' => 'toggle', 'col' => 6, 'help' => __('admin.help.footer_cta_phone')],
                    ['name' => 'footer_cta_title', 'type' => 'text', 'trans' => true],
                    ['name' => 'footer_cta_text', 'type' => 'textarea', 'trans' => true, 'rows' => 2],
                    ['name' => 'footer_cta_button', 'type' => 'text', 'trans' => true, 'col' => 6],
                    ['name' => 'footer_cta_url', 'type' => 'text', 'col' => 6, 'dir' => 'ltr', 'help' => __('admin.help.footer_cta_url')],
                ],
                'footer_columns' => [
                    ['name' => 'footer_about', 'type' => 'textarea', 'trans' => true, 'rows' => 2, 'help' => __('admin.help.footer_about')],
                    ['name' => 'footer_links_title', 'type' => 'text', 'trans' => true, 'col' => 6, 'help' => __('admin.help.footer_links_title', ['section' => __('admin.nav.menu-items')])],
                    ['name' => 'footer_watermark', 'type' => 'toggle', 'col' => 6, 'help' => __('admin.help.footer_watermark')],
                    ['name' => 'footer_topics_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'footer_topics_title', 'type' => 'text', 'trans' => true, 'col' => 5, 'help' => __('admin.help.footer_default_title')],
                    ['name' => 'footer_topics_count', 'type' => 'number', 'col' => 3, 'min' => 1, 'max' => 8],
                    ['name' => 'footer_contact_enabled', 'type' => 'toggle', 'col' => 4, 'help' => __('admin.help.footer_contact')],
                    ['name' => 'footer_contact_title', 'type' => 'text', 'trans' => true, 'col' => 8, 'help' => __('admin.help.footer_default_title')],
                ],
            ]],
            'loader' => ['icon' => 'bi-hourglass-split', 'groups' => [
                'loader' => [
                    ['name' => 'preloader_enabled', 'type' => 'toggle', 'col' => 12, 'help' => __('admin.help.preloader_enabled')],
                    ['name' => 'preloader_logo', 'type' => 'image', 'col' => 6, 'help' => __('admin.help.preloader_logo')],
                    ['name' => 'preloader_text', 'type' => 'text', 'trans' => true, 'col' => 6, 'help' => __('admin.help.preloader_text')],
                    ['name' => 'preloader_bg', 'type' => 'color', 'col' => 3],
                    ['name' => 'preloader_accent', 'type' => 'color', 'col' => 3],
                    ['name' => 'preloader_min_seconds', 'type' => 'number', 'col' => 3, 'min' => 0, 'max' => 5, 'help' => __('admin.help.preloader_min')],
                    ['name' => 'preloader_max_seconds', 'type' => 'number', 'col' => 3, 'min' => 1, 'max' => 15, 'help' => __('admin.help.preloader_max')],
                    ['name' => 'preloader_preview', 'type' => 'preloader_preview'],
                ],
            ]],
            'login' => ['icon' => 'bi-shield-lock', 'groups' => [
                'login_look' => [
                    ['name' => 'login_title', 'type' => 'text', 'trans' => true],
                    ['name' => 'login_subtitle', 'type' => 'text', 'trans' => true],
                    ['name' => 'login_logo', 'type' => 'image', 'col' => 4],
                    ['name' => 'login_bg', 'type' => 'image', 'col' => 4],
                    ['name' => 'login_color', 'type' => 'color', 'col' => 4],
                ],
                'login_security' => [
                    ['name' => 'login_remember', 'type' => 'toggle', 'col' => 6],
                    ['name' => 'login_captcha', 'type' => 'toggle', 'col' => 6, 'help' => __('admin.help.login_captcha')],
                    ['name' => 'login_max_attempts', 'type' => 'number', 'col' => 6, 'min' => 1, 'max' => 50],
                    ['name' => 'login_lockout_minutes', 'type' => 'number', 'col' => 6, 'min' => 1, 'max' => 1440],
                    ['name' => 'login_url_info', 'type' => 'login_url'],
                ],
            ]],
            'seo' => ['icon' => 'bi-google', 'groups' => [
                'seo_general' => [
                    ['name' => 'seo_indexing', 'type' => 'toggle', 'help' => __('admin.help.seo_indexing')],
                    ['name' => 'seo_title_format', 'type' => 'text', 'trans' => true, 'help' => __('admin.help.title_format')],
                    ['name' => 'seo_description', 'type' => 'textarea', 'trans' => true, 'rows' => 2, 'counter' => 160],
                    ['name' => 'seo_keywords', 'type' => 'text', 'trans' => true],
                    ['name' => 'schema_type', 'type' => 'select', 'col' => 6, 'placeholder' => false,
                        'options' => ['Physician' => 'Physician', 'MedicalClinic' => 'MedicalClinic', 'MedicalOrganization' => 'MedicalOrganization', 'Organization' => 'Organization', 'Person' => 'Person']],
                ],
                'seo_home' => [
                    ['name' => 'seo_home_title', 'type' => 'text', 'trans' => true, 'counter' => 60],
                    ['name' => 'seo_home_description', 'type' => 'textarea', 'trans' => true, 'rows' => 2, 'counter' => 160],
                    ['name' => 'seo_home_keywords', 'type' => 'text', 'trans' => true],
                    ['name' => 'seo_home_image', 'type' => 'image', 'col' => 6],
                    ['name' => 'google_preview', 'type' => 'google_preview', 'col' => 6],
                ],
                'social_share' => [
                    ['name' => 'seo_share_title', 'type' => 'text', 'trans' => true, 'help' => __('admin.help.share_title')],
                    ['name' => 'seo_og_image', 'type' => 'image', 'col' => 6, 'help' => __('admin.help.og_image')],
                    ['name' => 'seo_twitter_handle', 'type' => 'text', 'col' => 3, 'dir' => 'ltr'],
                    ['name' => 'seo_facebook_app_id', 'type' => 'text', 'col' => 3, 'dir' => 'ltr'],
                    ['name' => 'share_preview', 'type' => 'share_preview'],
                ],
                'verification' => [
                    ['name' => 'verify_google', 'type' => 'text', 'col' => 6, 'dir' => 'ltr', 'help' => __('admin.help.verify')],
                    ['name' => 'verify_bing', 'type' => 'text', 'col' => 6, 'dir' => 'ltr'],
                    ['name' => 'verify_yandex', 'type' => 'text', 'col' => 4, 'dir' => 'ltr'],
                    ['name' => 'verify_pinterest', 'type' => 'text', 'col' => 4, 'dir' => 'ltr'],
                    ['name' => 'verify_facebook', 'type' => 'text', 'col' => 4, 'dir' => 'ltr'],
                ],
                'sitemap' => [
                    ['name' => 'sitemap_pages', 'type' => 'toggle', 'col' => 3],
                    ['name' => 'sitemap_posts', 'type' => 'toggle', 'col' => 3],
                    ['name' => 'sitemap_news', 'type' => 'toggle', 'col' => 3],
                    ['name' => 'sitemap_members', 'type' => 'toggle', 'col' => 3],
                    ['name' => 'sitemap_include_english', 'type' => 'toggle', 'col' => 6],
                    ['name' => 'seo_links', 'type' => 'seo_links', 'col' => 6],
                    ['name' => 'robots_extra', 'type' => 'code', 'rows' => 4, 'help' => __('admin.help.robots_extra')],
                ],
            ]],
            'tracking' => ['icon' => 'bi-megaphone', 'groups' => [
                'tracking_general' => [
                    ['name' => 'tracking_enabled', 'type' => 'toggle', 'help' => __('admin.help.tracking_enabled')],
                    ['name' => 'tracking_events', 'type' => 'tracking_events'],
                ],
                'google' => [
                    ['name' => 'ga4_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'ga4_id', 'type' => 'text', 'col' => 8, 'dir' => 'ltr', 'placeholder' => 'G-XXXXXXXXXX'],
                    ['name' => 'gtm_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'gtm_id', 'type' => 'text', 'col' => 8, 'dir' => 'ltr', 'placeholder' => 'GTM-XXXXXXX'],
                    ['name' => 'gads_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'gads_id', 'type' => 'text', 'col' => 4, 'dir' => 'ltr', 'placeholder' => 'AW-123456789'],
                    ['name' => 'gads_label', 'type' => 'text', 'col' => 4, 'dir' => 'ltr', 'help' => __('admin.help.gads_label')],
                ],
                'social_ads' => [
                    ['name' => 'meta_pixel_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'meta_pixel_id', 'type' => 'text', 'col' => 8, 'dir' => 'ltr', 'placeholder' => '123456789012345'],
                    ['name' => 'snap_pixel_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'snap_pixel_id', 'type' => 'text', 'col' => 8, 'dir' => 'ltr', 'placeholder' => 'xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx'],
                    ['name' => 'tiktok_pixel_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'tiktok_pixel_id', 'type' => 'text', 'col' => 8, 'dir' => 'ltr', 'placeholder' => 'CXXXXXXXXXXXXXXXXXXX'],
                    ['name' => 'x_pixel_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'x_pixel_id', 'type' => 'text', 'col' => 4, 'dir' => 'ltr', 'placeholder' => 'o1234'],
                    ['name' => 'x_lead_event_id', 'type' => 'text', 'col' => 4, 'dir' => 'ltr', 'placeholder' => 'tw-o1234-o5678'],
                    ['name' => 'linkedin_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'linkedin_id', 'type' => 'text', 'col' => 4, 'dir' => 'ltr', 'placeholder' => '1234567'],
                    ['name' => 'linkedin_conversion_id', 'type' => 'text', 'col' => 4, 'dir' => 'ltr'],
                ],
                'analytics' => [
                    ['name' => 'clarity_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'clarity_id', 'type' => 'text', 'col' => 8, 'dir' => 'ltr', 'placeholder' => 'abcdefghij'],
                ],
                'custom_code' => [
                    ['name' => 'custom_head_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'custom_head_code', 'type' => 'code', 'col' => 8, 'rows' => 5, 'help' => __('admin.help.custom_head')],
                    ['name' => 'custom_body_enabled', 'type' => 'toggle', 'col' => 4],
                    ['name' => 'custom_body_code', 'type' => 'code', 'col' => 8, 'rows' => 5, 'help' => __('admin.help.custom_body')],
                ],
            ]],
            'performance' => ['icon' => 'bi-speedometer2', 'groups' => [
                'page_cache' => [
                    ['name' => 'page_cache_enabled', 'type' => 'toggle', 'col' => 6, 'help' => __('admin.help.page_cache')],
                    ['name' => 'page_cache_minutes', 'type' => 'number', 'col' => 6, 'min' => 1, 'max' => 10080],
                    ['name' => 'cache_tools', 'type' => 'cache_tools'],
                ],
            ]],
        ];
    }

    public function edit(?string $tab = null)
    {
        $tabs = $this->tabs();
        $tab ??= 'general';
        abort_unless(isset($tabs[$tab]), 404);

        return view('admin.settings.edit', [
            'tabs' => $tabs,
            'tab' => $tab,
            'groups' => $tabs[$tab]['groups'],
            'values' => Settings::all(),
        ]);
    }

    public function update(Request $request, string $tab)
    {
        $tabs = $this->tabs();
        abort_unless(isset($tabs[$tab]), 404);
        $fields = collect($tabs[$tab]['groups'])->flatten(1);

        $rules = [];
        $labels = [];
        foreach ($fields as $field) {
            $name = $field['name'];
            $label = __("admin.s.$name");
            $labels[$name] = $label;
            match ($field['type']) {
                'image' => $rules[$name.'_file'] = 'nullable|'.Upload::IMAGE_RULE,
                'number' => $rules[$name] = 'nullable|integer|min:'.($field['min'] ?? 0).'|max:'.($field['max'] ?? 100000),
                'email' => $rules[$name] = 'nullable|email|max:191',
                'url' => $rules[$name] = 'nullable|url|max:500',
                'color' => $rules[$name] = ['nullable', 'regex:/^#[0-9a-fA-F]{3,8}$/'],
                'select' => $rules[$name] = empty($field['options']) ? null : 'nullable|in:'.implode(',', array_keys($field['options'])),
                default => null,
            };
            if (! empty($field['required'])) {
                $rules[$name.(! empty($field['trans']) ? '.ar' : '')] = 'required';
                $labels[$name.'.ar'] = $label;
            }
            if ($field['type'] === 'image') {
                $labels[$name.'_file'] = $label;
            }
        }
        $request->validate($rules, [], $labels);

        $values = [];
        foreach ($fields as $field) {
            $name = $field['name'];
            switch ($field['type']) {
                case 'toggle':
                    $values[$name] = $request->boolean($name);
                    break;
                case 'number':
                    $values[$name] = $request->filled($name) ? (int) $request->input($name) : null;
                    break;
                case 'image':
                    if ($request->hasFile($name.'_file')) {
                        $values[$name] = Upload::store($request->file($name.'_file'), 'settings');
                    } elseif ($request->boolean($name.'_remove')) {
                        $values[$name] = '';
                    } else {
                        $values[$name] = (string) $request->input($name, '');
                    }
                    break;
                case 'sections':
                    $order = array_values(array_intersect((array) $request->input('home_sections_order', []), self::HOME_SECTIONS));
                    $values['home_sections_order'] = array_values(array_unique(array_merge($order, self::HOME_SECTIONS)));
                    foreach (self::HOME_SECTIONS as $section) {
                        $values["home_{$section}_enabled"] = $request->boolean("home_{$section}_enabled");
                    }
                    break;
                case 'text': case 'textarea': case 'editor': case 'email': case 'url': case 'color': case 'select': case 'code':
                    if (! empty($field['trans'])) {
                        $input = (array) $request->input($name, []);
                        $values[$name] = ['ar' => (string) ($input['ar'] ?? ''), 'en' => (string) ($input['en'] ?? '')];
                    } else {
                        $values[$name] = trim((string) $request->input($name, ''));
                    }
                    break;
                default:
                    // Display-only blocks (previews, tools) store nothing.
            }
        }

        Settings::set($values);

        return redirect()->route('admin.settings', $tab)->with('success', __('admin.settings_saved'));
    }
}
