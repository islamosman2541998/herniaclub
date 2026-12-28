<?php

namespace App\Http\Controllers\Admin;

use App\Models\GalleryImage;
use Illuminate\Database\Eloquent\Model;

/** Photo gallery of the activities section on the home page. */
class GalleryImageController extends CrudController
{
    protected string $model = GalleryImage::class;

    protected string $name = 'gallery-images';

    protected string $icon = 'bi-images';

    protected array $searchable = ['caption', 'image'];

    protected bool $sortable = true;

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => __('admin.f.image'), 'type' => 'image'],
            ['key' => 'caption', 'label' => __('admin.f.caption'), 'type' => 'trans', 'link' => true, 'value' => fn ($g) => $g->caption ?: basename($g->image)],
            ['key' => 'sort', 'label' => __('admin.f.sort'), 'sortable' => true],
            $this->activeColumn(),
        ];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'image', 'type' => 'image', 'required' => true],
            ['name' => 'caption', 'type' => 'text', 'trans' => true, 'help' => __('admin.help.caption')],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'image' => [$item ? 'nullable' : 'required_without:image_file', 'nullable', 'string', 'max:500'],
            'sort' => 'nullable|integer',
        ];
    }

    protected function frontUrl(Model $item): ?string
    {
        return media($item->image);
    }
}
