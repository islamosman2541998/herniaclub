@extends('front.layout', ['navCurrent' => 'management', 'bodyClass' => 'management'])

@section('content')
@include('front.partials.page-hero', ['title' => $page->title])

@if ($page->content)
<section class="section section--tight">
    <div class="container"><div class="prose">{!! $page->content !!}</div></div>
</section>
@endif

@if ($president)
<section class="section">
    <div class="container">
        @include('front.partials.profile', [
            'person' => $president,
            'showBio' => true,
            'actions' => $president->website ? [[__('site.more_short'), $president->website, 'btn--dark', true, 'external-link']] : [],
        ])
    </div>
</section>
@endif
@endsection
