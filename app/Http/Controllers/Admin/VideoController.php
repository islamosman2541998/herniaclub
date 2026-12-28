<?php

namespace App\Http\Controllers\Admin;

use App\Models\Video;
use App\Support\Upload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Videos of the activities section on the home page (YouTube links or uploaded MP4 files). */
class VideoController extends CrudController
{
    protected string $model = Video::class;

    protected string $name = 'videos';

    protected string $icon = 'bi-camera-video';

    protected array $searchable = ['title', 'src'];

    protected bool $sortable = true;

    protected function types(): array
    {
        return ['youtube' => 'YouTube', 'file' => __('admin.video_file')];
    }

    protected function columns(): array
    {
        return [
            ['key' => 'preview', 'label' => __('admin.f.image'), 'type' => 'image', 'value' => fn ($v) => $v->type === 'youtube' ? 'https://i.ytimg.com/vi/'.$v->src.'/default.jpg' : ($v->poster ?: null)],
            ['key' => 'title', 'label' => __('admin.f.title'), 'type' => 'trans', 'link' => true, 'value' => fn ($v) => $v->title ?: basename($v->src)],
            ['key' => 'type', 'label' => __('admin.f.type'), 'type' => 'badge', 'options' => $this->types()],
            ['key' => 'src', 'label' => __('admin.f.link'), 'limit' => 50],
            ['key' => 'sort', 'label' => __('admin.f.sort'), 'sortable' => true],
            $this->activeColumn(),
        ];
    }

    protected function filters(): array
    {
        return [['name' => 'type', 'label' => __('admin.f.type'), 'options' => $this->types()], $this->activeFilter()];
    }

    protected function fields(?Model $item): array
    {
        return [
            ['name' => 'title', 'type' => 'text', 'trans' => true],
            ['name' => 'youtube', 'type' => 'text', 'label' => 'admin.f.youtube', 'dir' => 'ltr', 'virtual' => true, 'placeholder' => 'https://www.youtube.com/watch?v=…',
                'help' => __('admin.help.youtube'), 'value' => fn ($v) => $v && $v->type === 'youtube' ? 'https://www.youtube.com/watch?v='.$v->src : ''],
            ['name' => 'video_file', 'type' => 'file', 'label' => 'admin.f.video_file', 'virtual' => true, 'help' => __('admin.help.video_file'),
                'value' => fn ($v) => $v && $v->type === 'file' ? $v->src : null],
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'poster', 'type' => 'image', 'side' => true, 'help' => __('admin.help.poster')],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'youtube' => 'nullable|string|max:500',
            'video_file_file' => 'nullable|file|mimes:mp4,webm,mov|max:204800',
            'video_file' => 'nullable|string|max:500',
            'sort' => 'nullable|integer',
        ];
    }

    protected function beforeSave(Model $item, Request $request): void
    {
        $youtube = Video::parse((string) $request->input('youtube'));
        if ($youtube && $youtube['type'] === 'youtube') {
            [$item->type, $item->src] = ['youtube', $youtube['src']];
        } elseif ($request->hasFile('video_file_file')) {
            [$item->type, $item->src] = ['file', Upload::store($request->file('video_file_file'), 'videos')];
        } elseif ($request->filled('video_file') && ! $request->boolean('video_file_remove')) {
            [$item->type, $item->src] = ['file', $request->input('video_file')];
        }

        if (! $item->src) {
            throw \Illuminate\Validation\ValidationException::withMessages(['youtube' => __('admin.video_required')]);
        }
    }

    protected function frontUrl(Model $item): ?string
    {
        return $item->type === 'youtube' ? 'https://www.youtube.com/watch?v='.$item->src : media($item->src);
    }
}
