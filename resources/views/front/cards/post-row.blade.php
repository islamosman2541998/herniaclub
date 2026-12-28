@php $href = $post->url(); @endphp
<article class="card post-row reveal">
    <a class="post-row__media{{ $post->featured_image ? '' : ' post-row__media--icon' }}" href="{{ $href }}" tabindex="-1" aria-hidden="true">
        <img src="{{ media($post->featured_image ?: setting('topic_icon')) }}" alt="" loading="lazy">
    </a>
    <div class="post-row__body">
        <div class="post-row__meta">
            @if ($author = $post->authorLabel())
                <span>{{ icon('stethoscope') }}{{ $author }}</span>
            @endif
            @if ($post->published_at)
                <span>{{ icon('calendar') }}{{ ar_date($post->published_at) }}</span>
            @endif
        </div>
        <h2 class="post-row__title"><a class="stretched" href="{{ $href }}">{{ $post->title }}</a></h2>
        <p class="post-row__excerpt">{{ $post->summary(34) }}</p>
        <span class="link-arrow">{{ __('site.read_more') }} {{ icon(flip_icon('arrow-left')) }}</span>
    </div>
</article>
