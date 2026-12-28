{{-- Site social links (SocialLink models) or member links (arrays with icon + url). --}}
@if (count($links))
<ul class="{{ $class ?? 'socials' }}">
    @foreach ($links as $link)
        @php
          if (is_array($link)) {
              $key = $link['icon'] ?? 'website';
              $iconName = \App\Models\Member::SOCIALS[$key] ?? \App\Models\SocialLink::PLATFORMS[$key] ?? 'link';
              $url = $link['url'];
          } else {
              $key = $link->platform;
              $iconName = $link->icon ?: (\App\Models\SocialLink::PLATFORMS[$key] ?? 'link');
              $url = $link->url;
          }
          $label = __('site.social.'.$key);
          $external = str_starts_with($url, 'http');
        @endphp
        <li><a href="{{ $url }}" aria-label="{{ $label }}" title="{{ $label }}" @if ($external) target="_blank" rel="noopener" @endif>{{ icon($iconName) }}</a></li>
    @endforeach
</ul>
@endif
