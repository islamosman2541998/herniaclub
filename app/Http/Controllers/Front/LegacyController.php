<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

/**
 * Old WordPress addresses that Google, image search and shared links still point to.
 * Each one is sent permanently (301) to where the same thing lives now.
 */
class LegacyController extends Controller
{
    /** /wp-content/uploads/2023/02/photo.jpeg → /assets/media/2023/02/photo.jpeg */
    public function upload(string $path): RedirectResponse
    {
        $path = rawurldecode($path);
        if (str_contains($path, '..')) {
            abort(404);
        }

        $target = $path;
        if (! is_file(public_path('assets/media/'.$target))) {
            // A resized copy (photo-300x200.jpeg) that no longer exists falls back to the original.
            $original = preg_replace('/-\d+x\d+(?=\.[a-z0-9]+$)/i', '', $target);
            abort_unless($original !== $target && is_file(public_path('assets/media/'.$original)), 404);
            $target = $original;
        }

        return redirect()->to($this->assetUrl('assets/media/'.$target), 301);
    }

    /** All in One SEO sitemap names → the new sitemaps. */
    public function sitemap(string $type): RedirectResponse
    {
        $map = ['post' => 'posts', 'page' => 'pages', 'news' => 'news', 'members' => 'members'];
        abort_unless(isset($map[$type]), 404);

        return redirect()->to(url("sitemap-{$map[$type]}.xml"), 301);
    }

    /** /comments/feed and /any-post/feed → the site feed. */
    public function feed(): RedirectResponse
    {
        return redirect()->to(url('feed'), 301);
    }

    private function assetUrl(string $path): string
    {
        return url(implode('/', array_map('rawurlencode', explode('/', $path))));
    }
}
