@extends('front.layout', ['navCurrent' => 'topics', 'bodyClass' => 'topics'])

@section('content')
@include('front.partials.page-hero', ['title' => $page->title])

<section class="section">
    <div class="container">
        @if ($page->content)<div class="prose mb-lg">{!! $page->content !!}</div>@endif
        <div class="grid grid--3">
            @forelse ($topics as $topic)
                @include('front.cards.topic', ['topic' => $topic])
            @empty
                <p class="empty-state">{{ __('site.no_items') }}</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
