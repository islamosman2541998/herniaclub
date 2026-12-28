<?php

namespace App\Http\Controllers\Front;

use App\Models\Member;
use App\Models\News;
use App\Models\Page;
use App\Models\Post;
use App\Support\Redirector;

/** Pages, members, news and topics all live at the site root, like the original WordPress URLs. */
class ContentController extends FrontController
{
    public function show(string $slug, ?int $pageNo = null)
    {
        $slug = rawurldecode($slug);

        if ($page = Page::active()->where('slug', $slug)->first()) {
            if ($pageNo !== null && $page->template !== 'activities') {
                abort(404);
            }

            return $this->page($page, $pageNo ?? 1);
        }
        if ($pageNo === null) {
            if ($member = Member::active()->where('has_page', true)->where('slug', $slug)->first()) {
                return $this->member($member);
            }
            if ($news = News::active()->where('slug', $slug)->first()) {
                return $this->news($news);
            }
            if ($post = Post::published()->with(['member', 'author'])->where('slug', $slug)->first()) {
                return $this->post($post);
            }
        }

        return Redirector::handle() ?? abort(404);
    }

    protected function pageSeo(Page $page, array $extra = []): array
    {
        return $extra + [
            'title' => $page->seoTitle(),
            'description' => $page->seoDescription(),
            'keywords' => $page->meta_keywords,
            'image' => $page->seoImage(),
            'noindex' => $page->noindex,
            'modified' => $page->updated_at?->toIso8601String(),
            'breadcrumbs' => [[$page->title, $page->url()]],
            'schema_type' => match ($page->template) {
                'contact' => 'ContactPage', 'about' => 'AboutPage', 'topics', 'activities', 'members' => 'CollectionPage', default => 'WebPage',
            },
        ];
    }

    protected function page(Page $page, int $pageNo)
    {
        $data = ['page' => $page];

        switch ($page->template) {
            case 'management':
                $data['president'] = Member::active()->where('is_president', true)->first();
                break;
            case 'members':
                $data['president'] = Member::active()->where('is_president', true)->first();
                $data['members'] = Member::active()->clubMembers()->ordered()->get();
                break;
            case 'topics':
                $data['topics'] = Post::published()->where('show_in_topics', true)->with('member')->orderBy('sort')->orderByDesc('published_at')->get();
                break;
            case 'activities':
                $posts = Post::published()->with('member', 'author')->orderByDesc('published_at')->orderByDesc('id')
                    ->paginate(max(1, (int) setting('posts_per_page', 10)), ['*'], 'page', $pageNo);
                abort_if($pageNo > 1 && $posts->isEmpty(), 404);
                $data['posts'] = $posts;
                break;
        }

        $view = view()->exists('front.pages.'.$page->template) ? 'front.pages.'.$page->template : 'front.pages.default';
        $seo = $this->pageSeo($page, $pageNo > 1 ? [
            'title' => $page->seoTitle().' – '.__('site.page_n', ['n' => $pageNo]),
            // page 2, 3… get their own description too, so it is not a copy of page 1
            'description' => __('site.page_n', ['n' => $pageNo]).': '.($page->seoDescription() ?: tsetting('seo_description')),
        ] : []);

        return $this->render($view, $data, $seo);
    }

    protected function member(Member $member)
    {
        $membersPage = Page::active()->where('template', 'members')->first();
        return $this->render('front.member', compact('member', 'membersPage'), [
            'title' => $member->seoTitle(),
            // own text in this language, cut to 160 characters; otherwise a short sentence in the page's language
            'description' => $member->seoDescription() ?: __('site.member_meta', ['name' => strip_tags((string) $member->name), 'site' => tsetting('site_name')]),
            'keywords' => $member->meta_keywords,
            'image' => $member->seoImage(),
            'noindex' => $member->noindex,
            'type' => 'profile',
            'modified' => $member->updated_at?->toIso8601String(),
            'breadcrumbs' => array_values(array_filter([$membersPage ? [$membersPage->title, $membersPage->url()] : null, [$member->name, $member->url()]])),
            'schema_type' => 'ProfilePage',
        ]);
    }

    protected function news(News $news)
    {
        return $this->render('front.news', compact('news'), [
            'title' => $news->seoTitle(),
            'description' => $news->seoDescription(),
            'keywords' => $news->meta_keywords,
            'image' => $news->seoImage(),
            'noindex' => $news->noindex,
            'type' => 'article',
            'published' => $news->published_at?->toIso8601String(),
            'modified' => $news->updated_at?->toIso8601String(),
            'breadcrumbs' => [[__('site.news'), lurl().'#news'], [$news->title, $news->url()]],
        ]);
    }

    protected function post(Post $post)
    {
        $post->increment('views');
        $topicsPage = Page::active()->where('template', 'topics')->first();

        return $this->render('front.post', compact('post'), [
            'title' => $post->seoTitle(),
            'description' => $post->seoDescription(),
            'keywords' => $post->meta_keywords,
            'image' => $post->seoImage(),
            'noindex' => $post->noindex,
            'type' => 'article',
            'author' => $post->authorLabel(),
            'published' => $post->published_at?->toIso8601String(),
            'modified' => $post->updated_at?->toIso8601String(),
            'section' => $topicsPage?->title,
            'breadcrumbs' => array_values(array_filter([$topicsPage ? [$topicsPage->title, $topicsPage->url()] : null, [$post->title, $post->url()]])),
        ]);
    }
}
