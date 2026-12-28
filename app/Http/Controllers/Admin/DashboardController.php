<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Models\Member;
use App\Models\Message;
use App\Models\News;
use App\Models\Page;
use App\Models\Post;
use App\Models\Video;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $stats = [
            ['label' => __('admin.stats.new_messages'), 'value' => Message::where('status', 'new')->count(), 'icon' => 'bi-envelope-exclamation', 'color' => 'danger', 'url' => route('admin.messages.index', ['status' => 'new'])],
            ['label' => __('admin.stats.month_messages'), 'value' => Message::where('created_at', '>=', $today->copy()->startOfMonth())->count(), 'icon' => 'bi-envelope-paper', 'color' => 'primary', 'url' => route('admin.messages.index', ['created_at_from' => $today->copy()->startOfMonth()->toDateString()])],
            ['label' => __('admin.nav.posts'), 'value' => Post::count(), 'icon' => 'bi-journal-medical', 'color' => 'success', 'url' => route('admin.posts.index')],
            ['label' => __('admin.stats.views'), 'value' => (int) Post::sum('views'), 'icon' => 'bi-eye', 'color' => 'info', 'url' => route('admin.posts.index', ['sort' => 'views', 'dir' => 'desc'])],
            ['label' => __('admin.nav.news'), 'value' => News::count(), 'icon' => 'bi-newspaper', 'color' => 'warning', 'url' => route('admin.news.index')],
            ['label' => __('admin.nav.members'), 'value' => Member::count(), 'icon' => 'bi-person-vcard', 'color' => 'secondary', 'url' => route('admin.members.index')],
            ['label' => __('admin.nav.videos'), 'value' => Video::count(), 'icon' => 'bi-camera-video', 'color' => 'dark', 'url' => route('admin.videos.index')],
            ['label' => __('admin.nav.gallery-images'), 'value' => GalleryImage::count(), 'icon' => 'bi-images', 'color' => 'teal', 'url' => route('admin.gallery-images.index')],
        ];

        // Messages per day for the last 30 days
        $from = $today->copy()->subDays(29);
        $perDay = Message::where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')->groupBy('d')->pluck('c', 'd');
        $chart = ['labels' => [], 'values' => []];
        for ($day = $from->copy(); $day <= $today; $day->addDay()) {
            $chart['labels'][] = $day->format('m/d');
            $chart['values'][] = (int) ($perDay[$day->toDateString()] ?? 0);
        }

        $byStatus = Message::query()->select('status', DB::raw('COUNT(*) as c'))->groupBy('status')->pluck('c', 'status');
        $statusChart = collect(Message::STATUSES)->map(fn ($s) => [
            'label' => __("admin.message_statuses.$s"), 'value' => (int) ($byStatus[$s] ?? 0), 'color' => (new Message(['status' => $s]))->statusColor(),
        ])->values();

        return view('admin.dashboard', [
            'stats' => $stats,
            'chart' => $chart,
            'statusChart' => $statusChart,
            'latestMessages' => Message::latest()->take(8)->get(),
            'topPosts' => Post::query()->orderByDesc('views')->take(6)->get(),
            'latestPosts' => Post::query()->latest('published_at')->take(5)->get(),
            'health' => $this->health(),
        ]);
    }

    /** Quick checks of what makes the site visible and measurable. */
    protected function health(): array
    {
        $tracking = collect(['ga4' => 'Google Analytics', 'gtm' => 'Tag Manager', 'gads' => 'Google Ads', 'meta_pixel' => 'Meta', 'snap_pixel' => 'Snapchat',
            'tiktok_pixel' => 'TikTok', 'x_pixel' => 'X', 'linkedin' => 'LinkedIn', 'clarity' => 'Clarity'])
            ->filter(fn ($label, $key) => setting($key.'_enabled') && setting($key === 'gads' ? 'gads_id' : ($key === 'linkedin' ? 'linkedin_id' : $key.'_id')))
            ->values();
        $oldPasswords = \App\Models\User::query()->whereNotNull('wp_id')->get()->filter->hasLegacyPassword()->count();

        return array_values(array_filter([
            ['ok' => (bool) setting('seo_indexing', true), 'label' => __('admin.health.indexing'), 'url' => route('admin.settings', 'seo')],
            ['ok' => (bool) setting('verify_google'), 'label' => __('admin.health.search_console'), 'url' => route('admin.settings', 'seo')],
            ['ok' => tracking_active() && $tracking->isNotEmpty(), 'label' => __('admin.health.tracking').($tracking->isNotEmpty() ? ' ('.$tracking->implode('، ').')' : ''), 'url' => route('admin.settings', 'tracking')],
            ['ok' => (bool) setting('contact_notify_enabled') && (bool) setting('contact_notify_email'), 'label' => __('admin.health.contact_notify'), 'url' => route('admin.settings', 'contact')],
            ['ok' => (bool) setting('page_cache_enabled', true), 'label' => __('admin.health.page_cache'), 'url' => route('admin.settings', 'performance')],
            ['ok' => ! config('app.debug'), 'label' => __('admin.health.debug'), 'url' => null],
            ['ok' => str_starts_with(config('app.url'), 'https://'), 'label' => __('admin.health.https'), 'url' => null],
            $oldPasswords ? ['ok' => false, 'label' => __('admin.health.wp_passwords', ['count' => $oldPasswords]), 'url' => route('admin.users.index')] : null,
        ]));
    }
}
