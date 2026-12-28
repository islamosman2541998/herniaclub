@php
  $siteName = tsetting('site_name', 'نادي جدة لجراحة الفتق');
  $headerSocials = \App\Support\SiteData::socials('in_header');
  $showSwitcher = setting('english_enabled', true) && setting('show_language_switcher', true);
  $otherLocale = is_rtl() ? 'en' : 'ar';
@endphp
<header class="site-header" data-header>
    <div class="container site-header__inner">
        <a class="brand" href="{{ lurl() }}" aria-label="{{ $siteName }}">
            <img src="{{ media(setting('logo')) }}" alt="{{ $siteName }}" width="150" height="150">
        </a>

        <nav class="main-nav" id="main-nav" aria-label="{{ __('site.main_menu') }}" data-nav>
            <ul class="main-nav__list">
                @foreach (\App\Support\SiteData::menu('header') as $item)
                    <li><a href="{{ $item->href() }}" @if ($item->new_tab) target="_blank" rel="noopener" @endif @if ($item->isCurrent($navCurrent ?? null)) class="is-active" aria-current="page" @endif>{{ $item->label }}</a></li>
                @endforeach
            </ul>
            @include('front.partials.socials', ['links' => $headerSocials, 'class' => 'socials socials--nav'])
            @if ($showSwitcher)
                <a class="lang-switch" href="{{ switch_locale_url($otherLocale) }}" hreflang="{{ $otherLocale }}" lang="{{ $otherLocale }}">{{ icon('world') }} {{ __('site.switch_language') }}</a>
            @endif
        </nav>

        <div class="site-header__aside">
            @include('front.partials.socials', ['links' => $headerSocials, 'class' => 'socials socials--header'])
            @if ($showSwitcher)
                <a class="lang-switch" href="{{ switch_locale_url($otherLocale) }}" hreflang="{{ $otherLocale }}" lang="{{ $otherLocale }}" title="{{ __('site.switch_language') }}">{{ icon('world') }} {{ __('site.switch_language_short') }}</a>
            @endif
            <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false" aria-label="{{ __('site.open_menu') }}" data-nav-toggle>
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
<div class="nav-backdrop" data-nav-backdrop></div>
