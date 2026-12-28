@php $href = $item->url(); @endphp
<article class="card reveal">
    <a class="card__media" href="{{ $href }}" tabindex="-1" aria-hidden="true">
        <img src="{{ $item->cardImage() }}" alt="" loading="lazy">
    </a>
    <div class="card__body">
        @if ($item->published_at)
            <span class="card__meta">{{ icon('calendar') }}{{ ar_date($item->published_at) }}</span>
        @endif
        <h3 class="card__title"><a class="stretched" href="{{ $href }}">{{ $item->cardTitle() }}</a></h3>
        <div class="card__footer">
            <span class="btn btn--outline btn--sm">{{ __('site.more') }} {{ icon(flip_icon('arrow-left'), 'btn__arrow') }}</span>
        </div>
    </div>
</article>
