<?php

namespace App\Http\Controllers\Admin;

use App\Models\Member;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Medical topics. They all appear in the activities blog; "show in topics" adds them to the topics page. */
class PostController extends CrudController
{
    protected string $model = Post::class;

    protected string $name = 'posts';

    protected string $icon = 'bi-journal-medical';

    protected array $searchable = ['title', 'slug', 'content', 'author_name'];

    protected array $with = ['member', 'author'];

    protected string $defaultSort = 'published_at';

    protected array $toggles = ['is_active', 'show_in_topics', 'show_on_home'];

    protected bool $seo = true;

    protected function members(): array
    {
        return Member::query()->whereNotNull('slug')->orWhere('is_president', true)->ordered()->get()->pluck('name', 'id')->all();
    }

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => __('admin.f.title'), 'type' => 'trans', 'sortable' => true, 'link' => true],
            ['key' => 'author_name', 'label' => __('admin.f.author'), 'value' => fn ($p) => $p->authorLabel()],
            ['key' => 'views', 'label' => __('admin.f.views'), 'sortable' => true],
            ['key' => 'published_at', 'label' => __('admin.f.published_at'), 'type' => 'date', 'sortable' => true],
            ['key' => 'sort', 'label' => __('admin.f.sort'), 'sortable' => true],
            ['key' => 'show_in_topics', 'label' => __('admin.f.show_in_topics'), 'type' => 'toggle'],
            ['key' => 'show_on_home', 'label' => __('admin.f.show_on_home'), 'type' => 'toggle'],
            $this->activeColumn(),
        ];
    }

    protected function filters(): array
    {
        return [
            ['name' => 'member_id', 'label' => __('admin.f.member'), 'options' => $this->members()],
            ['name' => 'show_in_topics', 'label' => __('admin.f.show_in_topics'), 'options' => ['1' => __('admin.yes'), '0' => __('admin.no')]],
            ['name' => 'show_on_home', 'label' => __('admin.f.show_on_home'), 'options' => ['1' => __('admin.yes'), '0' => __('admin.no')]],
            $this->activeFilter(),
            ['name' => 'published_at', 'type' => 'date_range', 'label' => __('admin.f.published_at')],
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'trans' => true, 'required' => true],
            ['name' => 'slug', 'type' => 'slug', 'source' => 'title', 'help' => __('admin.help.slug')],
            ['name' => 'content', 'type' => 'editor', 'trans' => true],
            ['name' => 'excerpt', 'type' => 'textarea', 'trans' => true, 'help' => __('admin.help.excerpt')],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'show_in_topics', 'type' => 'toggle', 'side' => true, 'default' => true, 'help' => __('admin.help.show_in_topics')],
            ['name' => 'show_on_home', 'type' => 'toggle', 'side' => true, 'default' => false],
            ['name' => 'published_at', 'type' => 'datetime', 'side' => true, 'default' => now()],
            ['name' => 'member_id', 'type' => 'select', 'side' => true, 'label' => 'admin.f.member', 'options' => $this->members(), 'help' => __('admin.help.post_member')],
            ['name' => 'author_name', 'type' => 'text', 'trans' => true, 'side' => true, 'label' => 'admin.f.author', 'help' => __('admin.help.author_name')],
            ['name' => 'featured_image', 'type' => 'image', 'side' => true],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0, 'help' => __('admin.help.topics_sort')],
            ['name' => 'home_sort', 'type' => 'number', 'side' => true, 'default' => 0],
            ['name' => 'author_id', 'type' => 'select', 'side' => true, 'advanced' => true, 'label' => 'admin.f.account',
                'options' => User::query()->pluck('name', 'id')->all(), 'default' => auth()->id()],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'title.ar' => 'required|string|max:255',
            'title.en' => 'nullable|string|max:255',
            'slug' => ['nullable', 'string', 'max:180', $this->uniqueSlug($item)],
            'published_at' => 'nullable|date',
            'member_id' => 'nullable|exists:members,id',
            'author_id' => 'nullable|exists:users,id',
            'author_name.*' => 'nullable|string|max:191',
            'sort' => 'nullable|integer',
            'home_sort' => 'nullable|integer',
        ];
    }

    protected function beforeSave(Model $item, Request $request): void
    {
        $this->slugFrom($item, $request);
        $item->published_at = $item->published_at ?: now();
    }
}
