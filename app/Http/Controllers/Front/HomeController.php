<?php

namespace App\Http\Controllers\Front;

use App\Models\GalleryImage;
use App\Models\HeroSlide;
use App\Models\Member;
use App\Models\News;
use App\Models\Page;
use App\Models\Post;
use App\Models\Video;
use Illuminate\Http\Request;

class HomeController extends FrontController
{
    public const SECTIONS = ['hero', 'about', 'news', 'activities', 'topics', 'contact'];

    public function index(Request $request)
    {
        // Old WordPress short links: /?p=352 and /?page_id=352 → the page itself
        $wpId = (int) ($request->query('p') ?: $request->query('page_id'));
        if ($wpId > 0) {
            foreach ([Post::class, Page::class, News::class, Member::class] as $model) {
                if (($item = $model::where('wp_id', $wpId)->where('is_active', true)->first()) && $item->url()) {
                    return redirect()->to($item->url(), 301);
                }
            }
        }

        $order = setting('home_sections_order', self::SECTIONS);
        $sections = collect(is_array($order) ? $order : self::SECTIONS)
            ->filter(fn ($key) => in_array($key, self::SECTIONS, true) && setting('home_'.$key.'_enabled', true))
            ->values()->all();

        return $this->render('front.home', [
            'sections' => $sections,
            'about' => Page::active()->where('template', 'about')->first(),
            'news' => News::active()->where('show_on_home', true)->latestFirst()->take(max(1, (int) setting('home_news_count', 3)))->get(),
            'topics' => Post::published()->where('show_on_home', true)->with('member', 'author')->orderBy('home_sort')->orderByDesc('published_at')->get(),
            'slides' => HeroSlide::active()->ordered()->get(),
            'videos' => Video::active()->ordered()->get(),
            'gallery' => GalleryImage::active()->ordered()->get(),
        ], [
            'title' => tsetting('seo_home_title') ?: tsetting('site_name'),
            'raw_title' => true,
            'share_title' => tsetting('seo_share_title') ?: tsetting('site_name'),
            'description' => tsetting('seo_home_description') ?: tsetting('seo_description'),
            'keywords' => tsetting('seo_home_keywords'),
            'image' => setting('seo_home_image') ?: setting('seo_og_image'),
            'schema_type' => 'WebPage',
        ]);
    }
}
