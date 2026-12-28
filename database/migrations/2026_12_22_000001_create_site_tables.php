<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** SEO columns shared by every public content table. */
    private function seo(Blueprint $t): void
    {
        $t->json('meta_title')->nullable();
        $t->json('meta_description')->nullable();
        $t->json('meta_keywords')->nullable();
        $t->string('og_image')->nullable();
        $t->boolean('noindex')->default(false);
    }

    /** Arabic slugs must compare byte for byte. */
    private function slug(Blueprint $t, bool $nullable = false): void
    {
        $column = $t->string('slug', 191)->collation('utf8mb4_bin');
        $nullable ? $column->nullable()->unique() : $column->unique();
    }

    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->longText('value')->nullable();
            $t->timestamps();
        });

        // Fixed pages (about, management, members, topics, activities, contact) and free pages (privacy…).
        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable();
            $t->json('title');
            $t->json('heading')->nullable();
            $this->slug($t);
            $t->string('template')->default('default');
            $t->json('content')->nullable();
            $t->string('image')->nullable();
            $t->boolean('is_active')->default(true);
            $t->boolean('show_in_sitemap')->default(true);
            $t->integer('sort')->default(0);
            $this->seo($t);
            $t->timestamps();
        });

        // Club members; the president is the one shown on the management page.
        Schema::create('members', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable();
            $t->json('name');
            $this->slug($t, true);
            $t->json('role')->nullable();
            $t->string('photo')->nullable();
            $t->json('bio')->nullable();
            $t->string('website')->nullable();
            $t->json('socials')->nullable();
            $t->boolean('is_president')->default(false);
            $t->boolean('has_page')->default(true);
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $this->seo($t);
            $t->timestamps();
        });

        // Medical topics (the old WordPress posts). "Activities" is their blog listing.
        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable();
            $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
            $t->json('author_name')->nullable();
            $t->json('title');
            $this->slug($t);
            $t->json('excerpt')->nullable();
            $t->json('content')->nullable();
            $t->string('featured_image')->nullable();
            $t->timestamp('published_at')->nullable()->index();
            $t->boolean('is_active')->default(true)->index();
            $t->boolean('show_in_topics')->default(true);
            $t->boolean('show_on_home')->default(false);
            $t->integer('home_sort')->default(0);
            $t->integer('sort')->default(0);
            $t->unsignedInteger('views')->default(0);
            $this->seo($t);
            $t->timestamps();
        });

        Schema::create('news', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable();
            $t->json('title');
            $t->json('card_title')->nullable();
            $this->slug($t);
            $t->string('image')->nullable();
            $t->json('content')->nullable();
            $t->json('gallery')->nullable();
            $t->json('videos')->nullable();
            $t->timestamp('published_at')->nullable()->index();
            $t->boolean('is_active')->default(true);
            $t->boolean('show_on_home')->default(true);
            $t->integer('sort')->default(0);
            $this->seo($t);
            $t->timestamps();
        });

        // Home "activities" section: videos and photo gallery.
        Schema::create('videos', function (Blueprint $t) {
            $t->id();
            $t->json('title')->nullable();
            $t->string('type', 20)->default('file');   // file | youtube
            $t->string('src');
            $t->string('poster')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('gallery_images', function (Blueprint $t) {
            $t->id();
            $t->string('image');
            $t->json('caption')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        // Contact form submissions.
        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('phone', 40)->nullable();
            $t->text('message');
            $t->string('status', 20)->default('new')->index();
            $t->text('admin_notes')->nullable();
            $t->string('locale', 5)->default('ar');
            $t->string('source_url')->nullable();
            $t->string('ip', 45)->nullable();
            $t->string('user_agent')->nullable();
            $t->timestamps();
            $t->index('created_at');
        });

        Schema::create('menu_items', function (Blueprint $t) {
            $t->id();
            $t->string('location', 20)->index();
            $t->json('label');
            $t->string('url')->nullable();
            $t->foreignId('page_id')->nullable()->constrained()->nullOnDelete();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->boolean('new_tab')->default(false);
            $t->timestamps();
        });

        Schema::create('social_links', function (Blueprint $t) {
            $t->id();
            $t->string('platform');
            $t->string('url');
            $t->string('icon');
            $t->boolean('in_header')->default(true);
            $t->boolean('in_footer')->default(true);
            $t->boolean('in_contact')->default(true);
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('redirects', function (Blueprint $t) {
            $t->id();
            $t->string('from_path', 191)->collation('utf8mb4_bin')->unique();
            $t->string('to_url');
            $t->unsignedSmallInteger('code')->default(301);
            $t->unsignedInteger('hits')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['redirects', 'social_links', 'menu_items', 'messages', 'gallery_images', 'videos',
            'news', 'posts', 'members', 'pages', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
