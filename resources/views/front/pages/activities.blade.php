@extends('front.layout', ['navCurrent' => 'activities', 'bodyClass' => 'activities'])

@section('content')
@include('front.partials.page-hero', ['title' => $page->title])

<section class="section">
    <div class="container">
        @if ($page->content && $posts->currentPage() === 1)<div class="prose mb-lg">{!! $page->content !!}</div>@endif
        <div class="blog-list">
            @forelse ($posts as $post)
                @include('front.cards.post-row', ['post' => $post])
            @empty
                <p class="empty-state">{{ __('site.no_items') }}</p>
            @endforelse
        </div>

        @if ($posts->lastPage() > 1)
            @php $pageUrl = fn ($n) => $n > 1 ? lurl($page->slug.'/page/'.$n) : $page->url(); @endphp
            <nav class="pagination" aria-label="{{ __('site.pages') }}">
                @if (! $posts->onFirstPage())
                    <a class="pagination__arrow" href="{{ $pageUrl($posts->currentPage() - 1) }}" aria-label="{{ __('site.prev') }}" rel="prev">{{ icon(flip_icon('chevron-right')) }}</a>
                @endif
                @for ($i = 1; $i <= $posts->lastPage(); $i++)
                    <a href="{{ $pageUrl($i) }}" @if ($i === $posts->currentPage()) class="is-active" aria-current="page" @endif>{{ $i }}</a>
                @endfor
                @if ($posts->hasMorePages())
                    <a class="pagination__arrow" href="{{ $pageUrl($posts->currentPage() + 1) }}" aria-label="{{ __('site.next') }}" rel="next">{{ icon(flip_icon('chevron-left')) }}</a>
                @endif
            </nav>
        @endif
    </div>
</section>
@endsection
