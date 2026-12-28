@extends('front.layout', ['navCurrent' => 'contact', 'bodyClass' => 'contact'])

@section('content')
@include('front.partials.page-hero', ['title' => $page->title])

<section class="section section--soft">
    <div class="container">
        @if ($page->content)<div class="prose mb-lg">{!! $page->content !!}</div>@endif
        @include('front.partials.contact-block')
    </div>
</section>
@endsection
