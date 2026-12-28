@extends('front.layout', ['navCurrent' => $page->template === 'default' ? $page->slug : $page->template, 'bodyClass' => $page->template])

@section('content')
@include('front.partials.page-hero', ['title' => $page->title])

<section class="section">
    <div class="container">
        @if ($page->image)
            <figure class="prose" style="margin-bottom:2rem"><img src="{{ media($page->image) }}" alt="{{ $page->title }}"></figure>
        @endif
        <div class="prose">{!! $page->content !!}</div>
    </div>
</section>
@endsection
