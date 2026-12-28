@extends('front.layout', ['navCurrent' => 'about', 'bodyClass' => 'about'])

@section('content')
@include('front.partials.page-hero', ['title' => $page->title])

<section class="section">
    <div class="container home-about__grid">
        <div class="reveal">
            @include('front.partials.section-title', ['title' => $page->heading ?: $page->title, 'tone' => 'start'])
            <div class="home-about__text">{!! $page->content !!}</div>
        </div>
        @if ($page->image)
            <div class="home-about__logo reveal" data-reveal="zoom">
                <img src="{{ media($page->image) }}" alt="{{ tsetting('site_name') }}">
            </div>
        @endif
    </div>
</section>
@endsection
