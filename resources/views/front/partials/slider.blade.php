{{--
  A row of cards that slides (Swiper): arrows, dragging, dots and optional autoplay.
  $items     [['video' => Video::tile() array, 'title' => ?] or ['image' => path, 'title' => ?], …]
  $heading   optional heading above the row
  $perView   cards side by side on wide screens (fewer on tablets and phones)
  $autoplay  seconds per move, 0 = off · $loop = start again after the last card
  $captions  show each card's title under it · $alt = alt text for photos without a title
--}}
@php
  $perView = max(1, min(6, (int) ($perView ?? 3)));
  $captions = $captions ?? true;
  $hasCaptions = $captions && collect($items)->contains(fn ($i) => filled($i['title'] ?? null));
@endphp
<div class="gallery reveal{{ $hasCaptions ? ' gallery--captions' : '' }}">
    @if (!empty($heading))
        <h3 class="gallery__heading">{{ $heading }}</h3>
    @endif
    <div class="gallery__frame">
        <div class="swiper" data-gallery data-per-view="{{ $perView }}" data-autoplay="{{ (int) round(((float) ($autoplay ?? 0)) * 1000) }}"
             data-loop="{{ !empty($loop) ? 1 : 0 }}" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}">
            <div class="swiper-wrapper">
                @foreach ($items as $i => $item)
                    @php $title = filled($item['title'] ?? null) ? strip_tags($item['title']) : null; @endphp
                    <div class="swiper-slide">
                        <figure class="media-card">
                            @if (isset($item['video']))
                                @include('front.partials.video-tile', ['video' => $item['video'], 'noReveal' => true])
                            @else
                                @php $src = media($item['image']); @endphp
                                <a class="gallery__item" href="{{ $src }}" data-lightbox aria-label="{{ $title ?: __('site.view_image', ['n' => $i + 1]) }}">
                                    <img src="{{ $src }}" alt="{{ $title ?: ($alt ?? __('site.image_n', ['n' => ''])).' '.($i + 1) }}" loading="lazy">
                                </a>
                            @endif
                            @if ($captions && $title)
                                <figcaption class="media-card__title">{{ $title }}</figcaption>
                            @endif
                        </figure>
                    </div>
                @endforeach
            </div>
        </div>
        <button class="gallery__nav gallery__nav--prev" type="button" aria-label="{{ __('site.prev') }}">{{ icon(flip_icon('chevron-right')) }}</button>
        <button class="gallery__nav gallery__nav--next" type="button" aria-label="{{ __('site.next') }}">{{ icon(flip_icon('chevron-left')) }}</button>
    </div>
    <div class="swiper-pagination"></div>
</div>
