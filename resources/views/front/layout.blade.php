@php
  $navCurrent = $navCurrent ?? null;
  $siteName = tsetting('site_name', 'نادي جدة لجراحة الفتق');
  $siteJs = ['t' => ['openMenu' => __('site.open_menu'), 'closeMenu' => __('site.close_menu'), 'close' => __('site.close'), 'failed' => __('site.send_failed')]];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('front.partials.seo', ['seo' => $seo ?? []])
    <link rel="preconnect" href="https://fonts.cdnfonts.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.61.0/dist/tabler-icons.min.css">
    @if (!empty($swiper))
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.css') }}?v={{ config('app.asset_version') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}?v={{ config('app.asset_version') }}">
    @include('front.partials.tracking-head')
</head>
@php
    $animOn = (bool) setting('anim_enabled', true);
    $animStyle = in_array(setting('anim_style', 'rise'), ['rise', 'fade', 'zoom', 'slide', 'flip'], true) ? setting('anim_style', 'rise') : 'rise';
    $bodyClasses = collect([
        'page-'.($bodyClass ?? 'inner'),
        $animOn ? 'anim-on anim-'.$animStyle : null,
        $animOn && setting('anim_image_reveal', true) ? 'fx-images' : null,
        setting('anim_card_effects', true) ? 'fx-cards' : null,
    ])->filter()->implode(' ');
@endphp
<body class="{{ $bodyClasses }}" @if ($animOn) style="--anim-speed: {{ max(200, min(2500, (int) setting('anim_speed', 800))) }}ms" data-anim-stagger="{{ max(0, min(500, (int) setting('anim_stagger', 110))) }}" @endif>
@if ($animOn)
<script>{{-- before any content paints, so hidden start states never flash --}}
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && !({{ setting('anim_mobile', true) ? 'false' : 'true' }} && window.matchMedia('(max-width: 640px)').matches)) document.body.classList.add('anim-js');
</script>
@endif
@include('front.partials.tracking-body')
@include('front.partials.loader')
<a class="skip-link" href="#main">{{ __('site.skip') }}</a>
@include('front.partials.header')
<main id="main">
    @yield('content')
</main>
@include('front.partials.footer')

<button class="to-top" type="button" aria-label="{{ __('site.to_top') }}" data-to-top>{{ icon('arrow-up') }}</button>

<script>window.Site = {!! json_encode($siteJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};</script>
@if (!empty($swiper))
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
@endif
<script src="{{ asset('assets/js/app.js') }}?v={{ config('app.asset_version') }}" defer></script>
@stack('scripts')
</body>
</html>
