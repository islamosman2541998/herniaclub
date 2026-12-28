<?php

namespace App\Http\Controllers\Admin;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Model;

/** Slides of the home page hero. One slide shows as a still photo; two or more turn into a slider. */
class HeroSlideController extends CrudController
{
    protected string $model = HeroSlide::class;

    protected string $name = 'hero-slides';

    protected string $icon = 'bi-collection';

    protected array $searchable = ['title', 'text', 'image'];

    protected bool $sortable = true;

    protected function options(string $group, array $keys): array
    {
        return collect($keys)->mapWithKeys(fn ($k) => [$k => __("admin.hero.$group.$k")])->all();
    }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => __('admin.f.image'), 'type' => 'image'],
            ['key' => 'title', 'label' => __('admin.f.title'), 'type' => 'trans', 'link' => true, 'value' => fn ($s) => $s->title ?: basename($s->image)],
            ['key' => 'sort', 'label' => __('admin.f.sort'), 'sortable' => true],
            $this->activeColumn(),
        ];
    }

    protected function fields(?Model $item): array
    {
        $buttonStyles = $this->options('button', HeroSlide::BUTTON_STYLES);

        return [
            // photos
            ['name' => 'h_photos', 'type' => 'heading', 'virtual' => true, 'icon' => 'bi-image', 'label' => 'admin.hero.photos'],
            ['name' => 'image', 'type' => 'image', 'required' => true, 'col' => 6, 'help' => __('admin.help.slide_image')],
            ['name' => 'image_mobile', 'type' => 'image', 'col' => 6, 'help' => __('admin.help.slide_image_mobile')],

            // text
            ['name' => 'h_text', 'type' => 'heading', 'virtual' => true, 'icon' => 'bi-fonts', 'label' => 'admin.hero.text'],
            ['name' => 'title', 'type' => 'text', 'trans' => true],
            ['name' => 'text', 'type' => 'textarea', 'trans' => true, 'label' => 'admin.f.description', 'rows' => 3],
            ['name' => 'align', 'type' => 'select', 'col' => 6, 'options' => $this->options('align', HeroSlide::ALIGNS), 'default' => 'start', 'placeholder' => false],
            ['name' => 'text_color', 'type' => 'color', 'col' => 6, 'default' => '#ffffff', 'help' => __('admin.help.slide_text_color')],

            // buttons
            ['name' => 'h_buttons', 'type' => 'heading', 'virtual' => true, 'icon' => 'bi-hand-index', 'label' => 'admin.hero.buttons', 'help' => __('admin.help.slide_buttons')],
            ['name' => 'button_label', 'type' => 'text', 'trans' => true, 'col' => 5],
            ['name' => 'button_url', 'type' => 'text', 'col' => 4, 'dir' => 'ltr', 'placeholder' => '/about-us/', 'help' => __('admin.help.slide_url')],
            ['name' => 'button_style', 'type' => 'select', 'col' => 3, 'options' => $buttonStyles, 'default' => 'primary', 'placeholder' => false],
            ['name' => 'button2_label', 'type' => 'text', 'trans' => true, 'col' => 5],
            ['name' => 'button2_url', 'type' => 'text', 'col' => 4, 'dir' => 'ltr', 'placeholder' => '/contact-us/'],
            ['name' => 'button2_style', 'type' => 'select', 'col' => 3, 'options' => $buttonStyles, 'default' => 'light', 'placeholder' => false],

            // dark layer
            ['name' => 'h_layer', 'type' => 'heading', 'virtual' => true, 'icon' => 'bi-layers', 'label' => 'admin.hero.layer_title'],
            ['name' => 'overlay_color', 'type' => 'color', 'col' => 4, 'default' => '#141011'],
            ['name' => 'overlay', 'type' => 'number', 'col' => 4, 'default' => 65, 'min' => 0, 'max' => 100, 'help' => __('admin.help.slide_overlay')],
            ['name' => 'overlay_style', 'type' => 'select', 'col' => 4, 'options' => $this->options('layer', HeroSlide::OVERLAY_STYLES), 'default' => 'side', 'placeholder' => false, 'help' => __('admin.help.slide_overlay_style')],

            // side
            ['name' => 'is_active', 'type' => 'toggle', 'side' => true, 'default' => true],
            ['name' => 'focus', 'type' => 'select', 'side' => true, 'options' => $this->options('focus', array_keys(HeroSlide::FOCUS)), 'default' => 'center', 'placeholder' => false, 'help' => __('admin.help.slide_focus')],
            ['name' => 'sort', 'type' => 'number', 'side' => true, 'default' => 0],
        ];
    }

    protected function rules(?Model $item): array
    {
        $color = ['required', 'regex:/^#[0-9a-fA-F]{3}([0-9a-fA-F]{3})?$/'];

        return [
            'image' => [$item ? 'nullable' : 'required_without:image_file', 'nullable', 'string', 'max:500'],
            'image_mobile' => 'nullable|string|max:500',
            'focus' => 'required|in:'.implode(',', array_keys(HeroSlide::FOCUS)),
            'align' => 'required|in:'.implode(',', HeroSlide::ALIGNS),
            'text_color' => $color,
            'overlay_color' => $color,
            'overlay' => 'required|integer|min:0|max:100',
            'overlay_style' => 'required|in:'.implode(',', HeroSlide::OVERLAY_STYLES),
            'button_url' => 'nullable|string|max:500',
            'button2_url' => 'nullable|string|max:500',
            'button_style' => 'required|in:'.implode(',', HeroSlide::BUTTON_STYLES),
            'button2_style' => 'required|in:'.implode(',', HeroSlide::BUTTON_STYLES),
            'sort' => 'nullable|integer',
        ];
    }

    protected function frontUrl(Model $item): ?string
    {
        return lurl();
    }
}
