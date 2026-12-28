@extends('front.layout', ['navCurrent' => 'home', 'bodyClass' => 'news', 'swiper' => !empty($news->gallery)])

@section('content')
@include('front.partials.page-hero', [
    'title' => $news->title,
    'crumbs' => [[__('site.news'), lurl().'#news']],
    'meta' => $news->published_at ? '<span>'.icon('calendar').e(ar_date($news->published_at)).'</span>' : '',
])

<article class="section">
    <div class="container">
        @if ($news->content)
            <div class="prose">{!! $news->content !!}</div>
        @endif

        @foreach ($news->videoList() as $video)
            <div class="mt-lg">@include('front.partials.video-tile', ['video' => $video, 'wide' => true])</div>
        @endforeach

        @if (!empty($news->gallery))
            <div class="mt-lg">
                @include('front.partials.gallery', ['images' => $news->gallery, 'alt' => $news->cardTitle()])
            </div>
        @endif

        <footer class="article-footer">
            <span></span>
            <a class="btn btn--outline" href="{{ lurl() }}#news">{{ __('site.all_news') }} {{ icon(flip_icon('arrow-left'), 'btn__arrow') }}</a>
        </footer>
    </div>
</article>
@endsection
