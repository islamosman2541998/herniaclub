@php $href = $topic->url(); @endphp
<article class="card topic-card reveal">
    <div class="topic-card__icon">
        <img src="{{ media(setting('topic_icon')) }}" alt="" width="70" height="70" loading="lazy">
    </div>
    <h3 class="topic-card__title"><a class="stretched" href="{{ $href }}">{{ $topic->title }}</a></h3>
    @if ($author = $topic->authorLabel())
        <span class="topic-card__author">{{ icon('stethoscope') }}{{ $author }}</span>
    @endif
    <span class="link-arrow">{{ __('site.read_topic') }} {{ icon(flip_icon('arrow-left')) }}</span>
</article>
