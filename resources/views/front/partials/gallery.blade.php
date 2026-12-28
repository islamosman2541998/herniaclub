{{-- $images = [path, …] or [[path, caption], …], $alt --}}
<div class="gallery reveal">
    <div class="swiper" data-gallery dir="{{ is_rtl() ? 'rtl' : 'ltr' }}">
        <div class="swiper-wrapper">
            @foreach ($images as $i => $image)
                @php [$src, $caption] = is_array($image) ? $image : [$image, null]; $src = media($src); @endphp
                <div class="swiper-slide">
                    <a class="gallery__item" href="{{ $src }}" data-lightbox aria-label="{{ __('site.view_image', ['n' => $i + 1]) }}">
                        <img src="{{ $src }}" alt="{{ $caption ?: ($alt ?? __('site.image_n', ['n' => ''])).' '.($i + 1) }}" loading="lazy">
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    <button class="gallery__nav gallery__nav--prev" type="button" aria-label="{{ __('site.prev') }}">{{ icon(flip_icon('chevron-right')) }}</button>
    <button class="gallery__nav gallery__nav--next" type="button" aria-label="{{ __('site.next') }}">{{ icon(flip_icon('chevron-left')) }}</button>
    <div class="swiper-pagination"></div>
</div>
