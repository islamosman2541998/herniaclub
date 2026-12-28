<?php

namespace App\Http\Controllers\Admin;

use App\Models\Member;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Club members. The president is shown on the management page and at the top of the members page. */
class MemberController extends CrudController
{
    protected string $model = Member::class;

    protected string $name = 'members';

    protected string $icon = 'bi-person-vcard';

    protected array $searchable = ['name', 'slug', 'role', 'bio'];

    protected array $toggles = ['is_active', 'has_page', 'is_president'];

    protected bool $seo = true;

    protected bool $sortable = true;

    protected function columns(): array
    {
        return [
            ['key' => 'photo', 'label' => __('admin.f.photo'), 'type' => 'image'],
            ['key' => 'name', 'label' => __('admin.f.name'), 'type' => 'trans', 'sortable' => true, 'link' => true],
            ['key' => 'slug', 'label' => __('admin.f.slug'), 'value' => fn ($m) => $m->slug ? rawurldecode($m->slug) : '—'],
            ['key' => 'posts_count', 'label' => __('admin.nav.posts'), 'sortable' => true],
            ['key' => 'is_president', 'label' => __('admin.f.is_president'), 'type' => 'toggle'],
            ['key' => 'has_page', 'label' => __('admin.f.has_page'), 'type' => 'toggle'],
            $this->activeColumn(),
        ];
    }

    protected array $withCount = ['posts'];

    protected function filters(): array
    {
        return [
            ['name' => 'is_president', 'label' => __('admin.f.is_president'), 'options' => ['1' => __('admin.yes'), '0' => __('admin.no')]],
            ['name' => 'has_page', 'label' => __('admin.f.has_page'), 'options' => ['1' => __('admin.yes'), '0' => __('admin.no')]],
            $this->activeFilter(),
        ];
    }

    protected function fields(?Model $item): array
    {
        $socials = collect($item?->socials ?? [])->groupBy('icon')->map(fn ($rows) => $rows->pluck('url')->implode("\n"));
        $fields = [
            ['name' => 'name', 'type' => 'text', 'trans' => true, 'required' => true],
            ['name' => 'slug', 'type' => 'slug', 'source' => 'name', 'help' => __('admin.help.member_slug')],
            ['name' => 'role', 'type' => 'text', 'trans' => true, 'help' => __('admin.help.member_role')],
            ['name' => 'bio', 'type' => 'editor', 'trans' => true, 'mini' => true],
            ['name' => 'website', 'type' => 'url', 'dir' => 'ltr', 'help' => __('admin.help.member_website')],
        ];
        foreach (array_keys(Member::SOCIALS) as $platform) {
            $fields[] = ['name' => 'social_'.$platform, 'type' => 'text', 'label' => __('site.social.'.$platform), 'col' => 6, 'dir' => 'ltr', 'virtual' => true,
                'placeholder' => match ($platform) { 'envelope' => 'mailto:name@example.com', 'phone' => 'tel:05xxxxxxxx', default => 'https://' },
                'value' => fn () => $socials[$platform] ?? ''];
        }

        return array_merge($fields, [
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'has_page', 'type' => 'toggle', 'side' => true, 'default' => true, 'help' => __('admin.help.has_page')],
            ['name' => 'is_president', 'type' => 'toggle', 'side' => true, 'default' => false, 'help' => __('admin.help.is_president')],
            ['name' => 'photo', 'type' => 'image', 'side' => true, 'help' => __('admin.help.member_photo')],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0],
        ]);
    }

    protected function rules(?Model $item): array
    {
        $rules = [
            'name.ar' => 'required|string|max:191',
            'slug' => ['nullable', 'string', 'max:180', $this->uniqueSlug($item)],
            'website' => 'nullable|url|max:500',
            'sort' => 'nullable|integer',
        ];
        foreach (array_keys(Member::SOCIALS) as $platform) {
            $rules['social_'.$platform] = ['nullable', 'string', 'max:500', 'regex:#^(https?://|mailto:|tel:)#i'];
        }

        return $rules;
    }

    protected function beforeSave(Model $item, Request $request): void
    {
        // A profile page needs an address; members without one show as plain cards.
        if ($item->has_page) {
            $this->slugFrom($item, $request, 'name');
        } elseif (! $request->filled('slug')) {
            $item->slug = null;
        }

        $socials = [];
        foreach (array_keys(Member::SOCIALS) as $platform) {
            foreach (preg_split('/\s+/', trim((string) $request->input('social_'.$platform))) as $url) {
                if ($url !== '') {
                    $socials[] = ['icon' => $platform, 'url' => $url];
                }
            }
        }
        // Keep the order the links already had; new ones go last.
        $old = array_column((array) $item->getOriginal('socials'), 'url');
        usort($socials, fn ($a, $b) => (array_search($a['url'], $old, true) === false ? PHP_INT_MAX : array_search($a['url'], $old, true))
            <=> (array_search($b['url'], $old, true) === false ? PHP_INT_MAX : array_search($b['url'], $old, true)));
        $item->socials = $socials;
    }

    protected function afterSave(Model $item, Request $request): void
    {
        // Only one president.
        if ($item->is_president) {
            Member::query()->whereKeyNot($item->getKey())->where('is_president', true)->update(['is_president' => false]);
        }
    }

    protected function cannotDelete(Model $item): ?string
    {
        return $item->posts()->exists() ? __('admin.member_has_posts') : null;
    }
}
