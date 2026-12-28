@extends('front.layout', ['navCurrent' => 'members', 'bodyClass' => 'members'])

@section('content')
@include('front.partials.page-hero', ['title' => $page->title])

@if ($president)
<section class="section">
    <div class="container">
        @include('front.partials.profile', [
            'person' => $president,
            'showBio' => false,
            'actions' => $president->website ? [[__('site.more_short'), $president->website, 'btn--dark', true, 'external-link']] : [],
        ])
    </div>
</section>
@endif

<section class="section section--soft">
    <div class="container">
        @include('front.partials.section-title', ['title' => $page->heading ?: $page->title])
        @if ($page->content)<div class="prose mb-lg">{!! $page->content !!}</div>@endif
        <div class="grid grid--4">
            @foreach ($members as $member)
                @include('front.cards.member', ['member' => $member])
            @endforeach
        </div>
    </div>
</section>
@endsection
