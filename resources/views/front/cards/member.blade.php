@php $href = $member->url(); @endphp
<article class="card member-card reveal{{ $href ? '' : ' member-card--placeholder' }}">
    <div class="member-card__photo">
        <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" loading="lazy">
    </div>
    <div class="card__body">
        <h3 class="member-card__name">
            @if ($href)
                <a class="stretched" href="{{ $href }}">{{ $member->name }}</a>
            @else
                {{ $member->name }}
            @endif
        </h3>
        @if ($href)
            <span class="btn btn--outline btn--sm">{{ __('site.more_short') }} {{ icon(flip_icon('arrow-left'), 'btn__arrow') }}</span>
        @endif
    </div>
</article>
