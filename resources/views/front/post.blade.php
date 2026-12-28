@php
  $author = $post->authorLabel();
  $meta = '';
  if ($author) { $meta .= '<span>'.icon('stethoscope').e($author).'</span>'; }
  if ($post->published_at) { $meta .= '<span>'.icon('calendar').e(ar_date($post->published_at)).'</span>'; }
@endphp
@extends('front.layout', ['navCurrent' => 'topics', 'bodyClass' => 'topic'])

@section('content')
@include('front.partials.page-hero', ['title' => $post->title, 'crumbs' => [[\App\Models\Page::titleFor('topics', __('site.all_topics')), \App\Models\Page::urlFor('topics')]], 'meta' => $meta])

<article class="section">
    <div class="container">
        @if ($post->featured_image)
            <figure class="prose" style="margin-bottom:2rem">
                <img src="{{ media($post->featured_image) }}" alt="{{ $post->title }}">
            </figure>
        @endif

        <div class="prose">{!! $post->content !!}</div>

        <footer class="article-footer">
            @if ($author)
                @php $authorUrl = $post->member?->url(); @endphp
                @if ($authorUrl)
                    <a class="author-chip" href="{{ $authorUrl }}">
                @else
                    <span class="author-chip">
                @endif
                    <span class="author-chip__icon">{{ icon('stethoscope') }}</span>
                    <span><small>{{ __('site.by') }}</small>{{ $author }}</span>
                {!! $authorUrl ? '</a>' : '</span>' !!}
            @endif
            <a class="btn btn--outline" href="{{ \App\Models\Page::urlFor('topics') }}">{{ __('site.all_topics') }} {{ icon(flip_icon('arrow-left'), 'btn__arrow') }}</a>
        </footer>
    </div>
</article>
@endsection
