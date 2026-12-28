@php
  $phone = setting('contact_phone');
  $email = setting('contact_email');
  $contactSocials = \App\Support\SiteData::socials('in_contact');
@endphp
<div class="contact-grid">
    @if (setting('contact_form_enabled', true))
    <form class="form-card reveal" data-reveal="end" method="post" action="{{ lurl('contact', null, false) }}" data-contact-form novalidate>
        <div class="form-alert" data-form-alert role="status" aria-live="polite" @if (!session('site_success') && !$errors->any()) hidden @endif>
            @if (session('site_success'))
                {{ icon('circle-check') }}<span>{{ session('site_success') }}</span>
                {{-- sent without the Ajax script: count the lead on the page it lands on --}}
                <script>window.dtTrack && window.dtTrack('lead', { form: 'contact' });</script>
            @elseif ($errors->any())
                {{ icon('alert-circle') }}<span>{{ $errors->first() }}</span>
            @endif
        </div>
        <div class="form-grid">
            <div class="field">
                <label for="cf-name">{{ __('site.name') }}</label>
                <input id="cf-name" name="name" type="text" value="{{ old('name') }}" placeholder="{{ __('site.name_placeholder') }}" autocomplete="name" required maxlength="120">
            </div>
            <div class="field">
                <label for="cf-phone">{{ __('site.phone') }}</label>
                <input id="cf-phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="05xxxxxxxx" autocomplete="tel" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}" maxlength="30">
            </div>
            <div class="field field--full">
                <label for="cf-email">{{ __('site.email') }}</label>
                <input id="cf-email" name="email" type="email" value="{{ old('email') }}" placeholder="name@example.com" autocomplete="email" required maxlength="150">
            </div>
            <div class="field field--full">
                <label for="cf-message">{{ __('site.message') }}</label>
                <textarea id="cf-message" name="message" placeholder="{{ __('site.message_placeholder') }}" required maxlength="3000">{{ old('message') }}</textarea>
            </div>
            <div class="hp-field" aria-hidden="true">
                <label for="cf-website">Website</label>
                <input id="cf-website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="source_url" value="{{ url()->current() }}">
        </div>
        <button class="btn btn--primary" type="submit">{{ __('site.send') }} {{ icon('send', 'btn__arrow') }}</button>
    </form>
    @endif

    <div class="contact-info">
        @if ($phone)
        <a class="info-card reveal" data-reveal="start" href="tel:{{ $phone }}">
            <span class="info-card__icon">{{ icon('phone') }}</span>
            <span>
                <span class="info-card__label">{{ __('site.by_phone') }}</span>
                <span class="info-card__value" dir="ltr">{{ $phone }}</span>
            </span>
        </a>
        @endif
        @if ($email)
        <a class="info-card reveal" data-reveal="start" href="mailto:{{ $email }}">
            <span class="info-card__icon">{{ icon('mail') }}</span>
            <span>
                <span class="info-card__label">{{ __('site.email') }}</span>
                <span class="info-card__value">{{ $email }}</span>
            </span>
        </a>
        @endif
        @if ($contactSocials->isNotEmpty())
        <div class="info-card reveal" data-reveal="start">
            <span class="info-card__icon">{{ icon('share') }}</span>
            <span>
                <span class="info-card__label">{{ __('site.follow_us') }}</span>
                @include('front.partials.socials', ['links' => $contactSocials, 'class' => 'socials'])
            </span>
        </div>
        @endif
    </div>
</div>
