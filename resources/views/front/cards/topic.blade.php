@php $href = $topic->url(); $photo = $topic->featured_image; @endphp
<article class="card topic-card reveal{{ $photo ? ' topic-card--photo' : '' }}">
    @if ($photo)
        {{-- the topic's featured image (Medical topics → edit the topic → Featured image) --}}
        <div class="topic-card__photo">
            <img src="{{ media($photo) }}" alt="{{ $topic->title }}" width="600" height="400" loading="lazy">
        </div>
        <span class="topic-card__badge">{{ icon('stethoscope') }}</span>
    @else
        <div class="topic-card__icon">
            <img src="{{ media(setting('topic_icon')) }}" alt="" width="70" height="70" loading="lazy">
        </div>
    @endif
    <div class="topic-card__body">
        <h3 class="topic-card__title"><a class="stretched" href="{{ $href }}">{{ $topic->title }}</a></h3>
        @if ($author = $topic->authorLabel())
            <span class="topic-card__author">{{ icon('stethoscope') }}{{ $author }}</span>
        @endif
        <span class="link-arrow">{{ __('site.read_topic') }} {{ icon(flip_icon('arrow-left')) }}</span>
    </div>
</article>
