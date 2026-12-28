@php(app()->setLocale(request()->segment(1) === 'en' ? 'en' : 'ar'))
@extends('front.layout', ['bodyClass' => 'error404', 'seo' => ['title' => __('site.not_found'), 'noindex' => true, 'no_alternates' => true]])

@section('content')
<section class="section">
    <div class="container empty-state">
        {{ icon('mood-empty') }}
        <h1>{{ __('site.not_found') }}</h1>
        <p>{{ __('site.not_found_text') }}</p>
        <a class="btn btn--primary" href="{{ lurl() }}">{{ __('site.back_home') }} {{ icon(flip_icon('arrow-left'), 'btn__arrow') }}</a>
    </div>
</section>
@endsection
