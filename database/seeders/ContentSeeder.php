<?php

namespace Database\Seeders;

use App\Models\GalleryImage;
use App\Models\Member;
use App\Models\MenuItem;
use App\Models\News;
use App\Models\Page;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\SocialLink;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;

/**
 * Imports the content of the old WordPress site (database/data/content.json).
 * Slugs are the original WordPress ones, so every old link keeps working.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('data/content.json')), true);
        $t = fn ($ar, $en = null) => array_filter(['ar' => $ar, 'en' => $en], fn ($v) => $v !== null && $v !== '');

        // ------------------------------------------------------------ pages
        $pages = [
            ['about', 'about-us', $t('من نحن', 'About Us'), $t('جراحة الفتق في جدة', 'Hernia Surgery in Jeddah'), $data['about'], $data['images']['logo']],
            ['management', 'management', $t('الإدارة', 'Management'), null, null, null],
            ['members', 'members', $t('الأعضاء', 'Members'), $t('أعضاء النادي', 'Club Members'), null, null],
            ['topics', 'topics', $t('المواضيع الطبية', 'Medical Topics'), null, null, null],
            ['activities', 'activities', $t('الأنشطة', 'Activities'), null, null, null],
            ['contact', 'اتصل-بنا', $t('اتصل بنا', 'Contact Us'), null, null, null],
            ['default', 'privacy-policy', $t('سياسة الخصوصية', 'Privacy Policy'), null, $t($data['privacy']), null],
        ];
        foreach ($pages as $i => [$template, $slug, $title, $heading, $content, $image]) {
            Page::updateOrCreate(['slug' => $slug], [
                'wp_id' => $data['wp_pages'][$slug] ?? null, 'template' => $template, 'title' => $title, 'heading' => $heading,
                'content' => $content, 'image' => $image, 'sort' => $i + 1, 'is_active' => true,
            ]);
        }

        // ------------------------------------------------------------ members
        $memberIds = [];
        foreach ($data['members'] as $m) {
            $key = $m['slug'] ?? ($m['is_president'] ? '__president' : null);
            $attributes = [
                'wp_id' => $m['wp_id'] ?? null, 'name' => $m['name'], 'role' => $m['role'] ?? null, 'photo' => $m['photo'],
                'bio' => $m['bio'] ?? null, 'website' => $m['website'], 'socials' => $m['socials'],
                'is_president' => $m['is_president'], 'has_page' => $m['has_page'], 'sort' => $m['sort'], 'is_active' => true,
            ];
            $member = $m['slug']
                ? Member::updateOrCreate(['slug' => $m['slug']], $attributes)
                : ($m['is_president']
                    ? Member::updateOrCreate(['is_president' => true], $attributes)
                    : Member::updateOrCreate(['slug' => null, 'sort' => $m['sort']], $attributes));
            if ($key) {
                $memberIds[$key === '__president' ? 'president' : $key] = $member->id;
            }
        }

        // ------------------------------------------------------------ medical topics
        $users = User::query()->whereNotNull('wp_id')->pluck('id', 'wp_id');
        foreach ($data['posts'] as $i => $p) {
            Post::updateOrCreate(['slug' => $p['slug']], [
                'wp_id' => $p['wp_id'], 'author_id' => $users[$p['wp_author']] ?? null,
                'member_id' => $p['member'] ? ($memberIds[$p['member']] ?? null) : null,
                'author_name' => $p['author_name'], 'title' => $p['title'], 'content' => $p['content'],
                'featured_image' => $p['featured_image'], 'published_at' => $p['published_at'],
                'show_in_topics' => $p['show_in_topics'], 'show_on_home' => $p['show_on_home'], 'home_sort' => $p['home_sort'], 'sort' => $i + 1, 'is_active' => true,
            ]);
        }

        // ------------------------------------------------------------ news
        foreach ($data['news'] as $i => $n) {
            News::updateOrCreate(['slug' => $n['slug']], [
                'wp_id' => $n['wp_id'], 'title' => $n['title'], 'card_title' => $n['card_title'], 'image' => $n['image'],
                'content' => $n['content'], 'gallery' => $n['gallery'], 'videos' => $n['videos'],
                'published_at' => $n['published_at'], 'sort' => $i + 1, 'is_active' => true, 'show_on_home' => true,
            ]);
        }

        // ------------------------------------------------------------ home activities: videos and photos
        if (! Video::exists()) {
            foreach ($data['videos'] as $i => $v) {
                Video::create(['type' => $v['type'], 'src' => $v['src'], 'sort' => $i + 1]);
            }
        }
        if (! GalleryImage::exists()) {
            foreach ($data['gallery'] as $i => $image) {
                GalleryImage::create(['image' => $image, 'sort' => $i + 1]);
            }
        }

        // ------------------------------------------------------------ menus
        if (! MenuItem::exists()) {
            $page = fn ($slug) => Page::where('slug', $slug)->value('id');
            $header = [
                [$t('الرئيسية', 'Home'), '/', null],
                [$t('من نحن', 'About Us'), null, 'about-us'],
                [$t('الإدارة', 'Management'), null, 'management'],
                [$t('الأعضاء', 'Members'), null, 'members'],
                [$t('المواضيع الطبية', 'Medical Topics'), null, 'topics'],
                [$t('الأنشطة', 'Activities'), null, 'activities'],
                [$t('اتصل بنا', 'Contact Us'), null, 'اتصل-بنا'],
            ];
            foreach ($header as $i => [$label, $url, $slug]) {
                MenuItem::create(['location' => 'header', 'label' => $label, 'url' => $url, 'page_id' => $slug ? $page($slug) : null, 'sort' => $i + 1]);
            }
            $footer = [['من نحن', 'About Us', 'about-us'], ['الإدارة', 'Management', 'management'], ['الأعضاء', 'Members', 'members'],
                ['المواضيع الطبية', 'Medical Topics', 'topics'], ['الأنشطة', 'Activities', 'activities'], ['اتصل بنا', 'Contact Us', 'اتصل-بنا']];
            foreach ($footer as $i => [$ar, $en, $slug]) {
                MenuItem::create(['location' => 'footer', 'label' => $t($ar, $en), 'page_id' => $page($slug), 'sort' => $i + 1]);
            }
        }

        // ------------------------------------------------------------ social links
        if (! SocialLink::exists()) {
            $links = [
                ['facebook', 'https://www.facebook.com/jeddahherniaclub'],
                ['twitter', 'https://twitter.com/HerniaClub'],
                ['instagram', 'https://www.instagram.com/jeddahherniaclub/'],
                ['linkedin', 'https://www.linkedin.com/in/jeddah-hernia-club-74089117b/'],
            ];
            foreach ($links as $i => [$platform, $url]) {
                SocialLink::create(['platform' => $platform, 'url' => $url, 'icon' => SocialLink::PLATFORMS[$platform], 'sort' => $i + 1]);
            }
        }

        // ------------------------------------------------------------ old WordPress pages that are not kept as they were
        $redirects = [
            '/جراحة-الفتق-الداخلي' => '/الفتق-الداخلي/',
            '/جراحة-الفتق-الإربي' => '/inguinal-hernia/',
            '/terms' => '/privacy-policy/',
            '/home' => '/',
        ];
        foreach ($redirects as $from => $to) {
            Redirect::firstOrCreate(['from_path' => $from], ['to_url' => $to, 'code' => 301, 'is_active' => true]);
        }
    }
}
