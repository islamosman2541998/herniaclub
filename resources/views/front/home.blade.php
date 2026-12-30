@extends('front.layout', ['navCurrent' => 'home', 'bodyClass' => 'index', 'swiper' => (in_array('activities', $sections, true) && ($gallery->isNotEmpty() || $videos->isNotEmpty())) || (in_array('hero', $sections, true) && $slides->count() > 1)])

@section('content')
@foreach ($sections as $section)
    @switch($section)
        @case('hero')
            @if ($slides->isNotEmpty())
            @php
                $heroMulti = $slides->count() > 1;
                $heroFlag = fn ($key) => (bool) setting('home_hero_'.$key, true);
                $heroClasses = collect([
                    'home-hero',
                    $heroMulti ? 'home-hero--slider' : null,
                    $heroFlag('zoom') ? null : 'home-hero--no-zoom',
                    $heroFlag('text_animation') ? null : 'home-hero--no-anim',
                    $heroFlag('title_line') ? null : 'home-hero--no-title-line',
                    $heroFlag('bottom_line') ? null : 'home-hero--no-bottom-line',
                ])->filter()->implode(' ');
                $heroVars = sprintf('--hero-h: %dvh; --hero-h-m: %dpx; --hero-title: %dpx;',
                    max(40, min(100, (int) setting('home_hero_height', 82))),
                    max(360, min(900, (int) setting('home_hero_height_mobile', 560))),
                    max(28, min(90, (int) setting('home_hero_title_size', 58))));
            @endphp
            <section class="{{ $heroClasses }}" style="{{ $heroVars }}" aria-label="{{ tsetting('site_name') }}">
                <div class="swiper home-hero__swiper"
                    @if ($heroMulti)
                        data-hero
                        data-autoplay="{{ $heroFlag('autoplay') ? max(3, (int) setting('home_hero_interval', 7)) * 1000 : 0 }}"
                        data-effect="{{ setting('home_hero_effect', 'fade') === 'slide' ? 'slide' : 'fade' }}"
                        data-speed="{{ max(200, min(3000, (int) setting('home_hero_speed', 1100))) }}"
                        data-pause="{{ $heroFlag('pause_hover') ? 1 : 0 }}"
                        data-loop="{{ $heroFlag('loop') ? 1 : 0 }}"
                    @endif>
                    <div class="swiper-wrapper">
                        @foreach ($slides as $i => $slide)
                            <div class="swiper-slide home-hero__slide {{ $slide->classes() }}" style="{{ $slide->styleVars() }}">
                                <picture>
                                    @if ($slide->image_mobile)<source media="(max-width: 640px)" srcset="{{ media($slide->image_mobile) }}">@endif
                                    <img class="home-hero__img" src="{{ media($slide->image) }}" alt="" style="object-position: {{ $slide->position() }}"
                                        @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                                </picture>
                                <div class="container home-hero__content">
                                    @if ($slide->title)
                                        @if ($i === 0)<h1 class="home-hero__title">{{ $slide->title }}</h1>@else<h2 class="home-hero__title">{{ $slide->title }}</h2>@endif
                                    @endif
                                    @if ($slide->text)<p class="home-hero__text">{{ $slide->text }}</p>@endif
                                    @if ($buttons = $slide->buttons())
                                        <div class="home-hero__actions">
                                            @foreach ($buttons as $button)
                                                <a href="{{ $button['url'] }}" class="btn btn--{{ $button['style'] }}" @if ($button['external']) target="_blank" rel="noopener" @endif>
                                                    {{ $button['label'] }} @if ($button['style'] === 'primary')<i class="ti ti-arrow-left btn__arrow" aria-hidden="true"></i>@endif
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if ($heroMulti && ($heroFlag('dots') || $heroFlag('arrows')))
                        <div class="container home-hero__controls">
                            @if ($heroFlag('dots'))<div class="swiper-pagination home-hero__dots"></div>@endif
                            @if ($heroFlag('arrows'))
                                <button type="button" class="home-hero__nav home-hero__nav--prev" aria-label="{{ __('site.prev') }}"><i class="ti ti-chevron-right" aria-hidden="true"></i></button>
                                <button type="button" class="home-hero__nav home-hero__nav--next" aria-label="{{ __('site.next') }}"><i class="ti ti-chevron-left" aria-hidden="true"></i></button>
                            @endif
                        </div>
                    @endif
                </div>
            </section>
            @endif
            @break

        @case('about')
            <section class="section home-about" @if (setting('home_about_bg')) style="background-image:url('{{ media(setting('home_about_bg')) }}')" @endif>
                <div class="container home-about__grid">
                    <div class="reveal">
                        @include('front.partials.section-title', ['title' => tsetting('home_about_title', $about?->title), 'href' => $about?->url(), 'tone' => 'start'])
                        <div class="home-about__text">{!! $about?->content !!}</div>
                    </div>
                    @if ($about?->image)
                        <div class="home-about__logo reveal" data-reveal="zoom">
                            <img src="{{ media($about->image) }}" alt="{{ tsetting('site_name') }}" loading="lazy">
                        </div>
                    @endif
                </div>
            </section>
            @break

        @case('news')
            @if ($news->isNotEmpty())
            <section class="section" id="news">
                <div class="container">
                    @include('front.partials.section-title', ['title' => tsetting('home_news_title', __('site.news'))])
                    <div class="grid grid--3">
                        @foreach ($news as $item)
                            @include('front.cards.news', ['item' => $item])
                        @endforeach
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('activities')
            @if ($videos->isNotEmpty() || $gallery->isNotEmpty())
            <section class="section home-activities">
                <div class="container">
                    @include('front.partials.section-title', ['title' => tsetting('home_activities_title', \App\Models\Page::titleFor('activities')), 'href' => \App\Models\Page::urlFor('activities')])
                    {{-- Settings → Home page → Activities sliders --}}
                    @if ($videos->isNotEmpty() && setting('home_videos_enabled', true))
                        @include('front.partials.slider', [
                            'items' => $videos->map(fn ($v) => ['video' => $v->tile(), 'title' => $v->title])->all(),
                            'heading' => tsetting('home_videos_title'),
                            'perView' => setting('home_videos_per_view', 4),
                            'autoplay' => setting('home_videos_autoplay', true) ? setting('home_videos_interval', 5) : 0,
                            'loop' => setting('home_videos_loop', true),
                            'captions' => setting('home_videos_captions', true),
                        ])
                    @endif
                    @if ($gallery->isNotEmpty() && setting('home_gallery_enabled', true))
                        <div class="{{ $videos->isNotEmpty() && setting('home_videos_enabled', true) ? 'mt-lg' : '' }}">
                            @include('front.partials.gallery', [
                                'images' => $gallery->map(fn ($g) => [$g->image, $g->caption])->all(),
                                'alt' => __('site.activities_gallery'),
                                'heading' => tsetting('home_gallery_title'),
                                'perView' => setting('home_gallery_per_view', 3),
                                'autoplay' => setting('home_gallery_autoplay', true) ? setting('home_gallery_interval', 4) : 0,
                                'loop' => setting('home_gallery_loop', true),
                                'captions' => setting('home_gallery_captions', true),
                            ])
                        </div>
                    @endif
                    <div class="text-center mt-lg">
                        <a class="btn btn--primary" href="{{ \App\Models\Page::urlFor('activities') }}">{{ __('site.more') }} {{ icon(flip_icon('arrow-left'), 'btn__arrow') }}</a>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('topics')
            @if ($topics->isNotEmpty())
            <section class="section">
                <div class="container">
                    @include('front.partials.section-title', ['title' => tsetting('home_topics_title', \App\Models\Page::titleFor('topics')), 'href' => \App\Models\Page::urlFor('topics')])
                    <div class="grid grid--3">
                        @foreach ($topics as $topic)
                            @include('front.cards.topic', ['topic' => $topic])
                        @endforeach
                    </div>
                    <div class="text-center mt-lg">
                        <a class="btn btn--outline" href="{{ \App\Models\Page::urlFor('topics') }}">{{ __('site.more') }} {{ icon(flip_icon('arrow-left'), 'btn__arrow') }}</a>
                    </div>
                </div>
            </section>
            @endif
            @break

        @case('contact')
            <section class="section home-contact" @if (setting('home_contact_bg')) style="background-image:url('{{ media(setting('home_contact_bg')) }}')" @endif>
                <div class="container">
                    @include('front.partials.section-title', ['title' => tsetting('home_contact_title', \App\Models\Page::titleFor('contact'))])
                    @include('front.partials.contact-block')
                </div>
            </section>
            @break
    @endswitch
@endforeach
@endsection
