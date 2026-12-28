{{-- Inner page banner. $title, $crumbs = [[label, url], …], $meta (html) --}}
@php
    $heroImage = media(setting('page_hero_image'));
    [$r, $g, $b] = sscanf(ltrim((string) setting('page_hero_overlay', '#1c1f24'), '#'), '%02x%02x%02x') + [28, 31, 36];
    $alpha = max(0, min(100, (int) setting('page_hero_opacity', 75))) / 100;
@endphp
<section class="page-hero{{ $heroImage ? ' page-hero--image' : '' }}"
    style="--hero-rgb: {{ (int) $r }}, {{ (int) $g }}, {{ (int) $b }}; --hero-alpha: {{ $alpha }};@if ($heroImage) --hero-img: url('{{ $heroImage }}');@endif">
    <div class="container">
        <nav class="breadcrumb" aria-label="{{ __('site.breadcrumb') }}">
            <ol>
                <li><a href="{{ lurl() }}">{{ icon('home') }} {{ __('site.home') }}</a></li>
                @foreach ($crumbs ?? [] as [$label, $href])
                    <li><a href="{{ $href }}">{{ $label }}</a></li>
                @endforeach
                <li aria-current="page">{{ $title }}</li>
            </ol>
        </nav>
        <h1 class="page-hero__title">{{ $title }}</h1>
        @if (!empty($meta))
            <div class="page-hero__meta">{!! $meta !!}</div>
        @endif
    </div>
</section>
