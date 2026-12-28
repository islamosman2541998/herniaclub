@php
    $siteName = tsetting('site_name', 'نادي جدة لجراحة الفتق');
    $contactSlug = \App\Support\SiteData::pageSlugs()['contact'] ?? null;
    $phone = setting('contact_phone');
    $email = setting('contact_email');
    $city = tsetting('address_city');
    // only this language's own text: an empty one falls back to the translated default, not to Arabic
    $own = fn ($key) => trim((string) ((array) setting($key, []))[app()->getLocale()] ?? '');
    $about = $own('footer_about') ?: tsetting('site_tagline');
    $linksTitle = $own('footer_links_title') ?: __('site.quick_links');
    $links = \App\Support\SiteData::menu('footer');
    $topicsCount = max(1, min(8, (int) setting('footer_topics_count', 4)));
    $topics = setting('footer_topics_enabled', true)
        ? \App\Support\SiteCache::remember('site.footer_topics', fn () => \App\Models\Post::published()->orderByDesc('published_at')->take(8)->get(['id', 'title', 'slug', 'published_at']))->take($topicsCount)
        : collect();
    $showContact = setting('footer_contact_enabled', true) && ($phone || $email || $city);
    $ctaUrl = trim((string) setting('footer_cta_url'));
    $ctaHref = $ctaUrl === '' ? ($contactSlug ? lurl($contactSlug) : null)
        : (preg_match('#^(https?:|mailto:|tel:|\#)#', $ctaUrl) ? $ctaUrl : lurl(ltrim($ctaUrl, '/')));
    $showCta = setting('footer_cta_enabled', true) && tsetting('footer_cta_title');
    $arrow = flip_icon('chevron-left');
@endphp
<footer class="site-footer{{ setting('footer_watermark', true) ? ' site-footer--mark' : '' }}">
    @if ($showCta)
        <div class="container">
            <div class="footer-cta reveal">
                <div class="footer-cta__text">
                    <h2 class="footer-cta__title">{{ tsetting('footer_cta_title') }}</h2>
                    @if ($ctaText = tsetting('footer_cta_text'))<p>{{ $ctaText }}</p>@endif
                </div>
                <div class="footer-cta__actions">
                    @if ($ctaHref && ($ctaButton = tsetting('footer_cta_button')))
                        <a class="btn btn--white" href="{{ $ctaHref }}">{{ $ctaButton }} {{ icon(flip_icon('arrow-left'), 'btn__arrow') }}</a>
                    @endif
                    @if ($phone && setting('footer_cta_phone', true))
                        <a class="btn btn--light" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" dir="ltr">{{ icon('phone') }} {{ $phone }}</a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="container site-footer__grid">
        <div class="site-footer__col site-footer__col--brand">
            <a class="site-footer__brand" href="{{ lurl() }}" aria-label="{{ $siteName }}">
                <img src="{{ media(setting('footer_logo', setting('logo'))) }}" alt="{{ $siteName }}" width="150" height="150" loading="lazy">
            </a>
            @if ($about)<p class="site-footer__about">{{ $about }}</p>@endif
            @include('front.partials.socials', ['links' => \App\Support\SiteData::socials('in_footer'), 'class' => 'socials socials--footer'])
        </div>

        @if ($links->isNotEmpty())
            <nav class="site-footer__col" aria-label="{{ $linksTitle }}">
                <h3 class="site-footer__heading">{{ $linksTitle }}</h3>
                <ul class="site-footer__links">
                    @foreach ($links as $item)
                        <li><a href="{{ $item->href() }}" @if ($item->new_tab) target="_blank" rel="noopener" @endif>{{ icon($arrow) }}<span>{{ $item->label }}</span></a></li>
                    @endforeach
                </ul>
            </nav>
        @endif

        @if ($topics->isNotEmpty())
            <div class="site-footer__col">
                <h3 class="site-footer__heading">{{ $own('footer_topics_title') ?: __('site.latest_topics') }}</h3>
                <ul class="site-footer__links site-footer__links--topics">
                    @foreach ($topics as $topic)
                        <li><a href="{{ $topic->url() }}">{{ icon($arrow) }}<span>{{ $topic->title }}</span></a></li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($showContact)
            <div class="site-footer__col">
                <h3 class="site-footer__heading">{{ $own('footer_contact_title') ?: __('site.contact_us') }}</h3>
                <ul class="site-footer__contact">
                    @if ($phone)
                        <li><span class="site-footer__icon">{{ icon('phone') }}</span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" dir="ltr">{{ $phone }}</a></li>
                    @endif
                    @if ($email)
                        <li><span class="site-footer__icon">{{ icon('mail') }}</span><a href="mailto:{{ $email }}" dir="ltr">{{ $email }}</a></li>
                    @endif
                    @if ($city)
                        <li><span class="site-footer__icon">{{ icon('map-pin') }}</span><span>{{ $city }}{{ app()->getLocale() === 'ar' ? '، ' : ', ' }}{{ __('site.country') }}</span></li>
                    @endif
                </ul>
            </div>
        @endif
    </div>

    <div class="site-footer__bottom">
        <div class="container">
            <p>{{ tsetting('copyright') }} &copy; {{ date('Y') }}</p>
            <div class="site-footer__legal">
                @if ($privacy = \App\Support\SiteData::pages()->firstWhere('slug', 'privacy-policy'))
                    <a href="{{ $privacy->url() }}">{{ $privacy->title }}</a>
                @endif
                @if ($contactSlug)
                    <a href="{{ lurl($contactSlug) }}">{{ __('site.contact_us') }}</a>
                @endif
            </div>
        </div>
    </div>
</footer>
