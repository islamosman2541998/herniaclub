<?php

namespace App\Http\Controllers\Admin;

use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SocialLinkController extends CrudController
{
    protected string $model = SocialLink::class;

    protected string $name = 'social-links';

    protected string $icon = 'bi-share';

    protected array $searchable = ['platform', 'url'];

    protected array $toggles = ['is_active', 'in_header', 'in_footer', 'in_contact'];

    protected bool $sortable = true;

    protected function platforms(): array
    {
        return collect(array_keys(SocialLink::PLATFORMS))->mapWithKeys(fn ($p) => [$p => __('site.social.'.$p)])->all();
    }

    protected function columns(): array
    {
        $cols = [
            ['key' => 'platform', 'label' => __('admin.f.platform'), 'type' => 'badge', 'options' => $this->platforms(), 'sortable' => true, 'link' => true],
            ['key' => 'url', 'label' => __('admin.f.link'), 'limit' => 50],
        ];
        foreach (SocialLink::PLACES as $place) {
            $cols[] = ['key' => $place, 'label' => __("admin.f.$place"), 'type' => 'toggle'];
        }
        $cols[] = $this->activeColumn();

        return $cols;
    }

    protected function fields(?Model $item): array
    {
        $fields = [
            ['name' => 'platform', 'type' => 'select', 'options' => $this->platforms(), 'required' => true, 'placeholder' => false],
            ['name' => 'url', 'type' => 'text', 'label' => 'admin.f.link', 'required' => true, 'dir' => 'ltr', 'help' => __('admin.help.social_url')],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
        ];
        foreach (SocialLink::PLACES as $place) {
            $fields[] = ['name' => $place, 'type' => 'toggle', 'side' => true, 'default' => true];
        }
        $fields[] = ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0];

        return $fields;
    }

    protected function rules(?Model $item): array
    {
        return [
            'platform' => 'required|in:'.implode(',', array_keys(SocialLink::PLATFORMS)),
            'url' => ['required', 'string', 'max:500', 'regex:#^(https?://|mailto:|tel:)#i'],
            'sort' => 'nullable|integer',
        ];
    }

    protected function beforeSave(Model $item, Request $request): void
    {
        $item->icon = SocialLink::PLATFORMS[$item->platform] ?? 'link';
    }

    protected function frontUrl(Model $item): ?string
    {
        return $item->url;
    }
}
