{{-- Loading screen with the club logo: covers the page while it loads, and comes back when a visitor clicks a link to another page. --}}
@if (setting('preloader_enabled', true))
<div class="page-loader is-active" id="pageLoader" role="status" aria-live="polite" aria-label="{{ __('site.loading') }}"
  style="--loader-bg:{{ setting('preloader_bg', '#ffffff') }};--loader-color:{{ setting('preloader_accent', '#e3161e') }}">
  <div class="page-loader__inner">
    <span class="page-loader__ring" aria-hidden="true"></span>
    <img class="page-loader__logo" src="{{ media(setting('preloader_logo'), 'assets/img/logo-mark.png') }}" alt="" width="109" height="58">
  </div>
  @if ($loaderText = tsetting('preloader_text'))<p class="page-loader__text">{{ $loaderText }}</p>@endif
</div>
<noscript><style>.page-loader{display:none!important}</style></noscript>
<script>
(function () {
  var el = document.getElementById('pageLoader'),
      minMs = {{ (int) round((float) setting('preloader_min_seconds', 0.3) * 1000) }},
      maxMs = {{ (int) round((float) setting('preloader_max_seconds', 4) * 1000) }},
      start = Date.now(), timer;
  function hide() {
    clearTimeout(timer);
    el.classList.remove('is-active');
    document.documentElement.classList.remove('is-loading');
  }
  function show() {
    el.classList.add('is-active');
    // If the browser stays on this page (a download, a cancelled load), don't leave the screen up.
    clearTimeout(timer);
    timer = setTimeout(hide, Math.max(maxMs, 1500));
  }
  document.documentElement.classList.add('is-loading');
  window.addEventListener('load', function () { setTimeout(hide, Math.max(0, minMs - (Date.now() - start))); });
  timer = setTimeout(hide, Math.max(maxMs, minMs));
  // Back/forward from the browser cache: the page is already there.
  window.addEventListener('pageshow', function (e) { if (e.persisted) hide(); });

  // Listen on window so other click handlers (lightbox, menu) run first and can cancel.
  window.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || a.target && a.target !== '_self' || a.hasAttribute('download') || a.hasAttribute('data-no-loader') || a.hasAttribute('data-lightbox')) return;
    var url = new URL(a.href, location.href);
    if (url.origin !== location.origin || !/^https?:$/.test(url.protocol)) return;
    if (/^\/(assets|uploads|storage)\//.test(url.pathname) || /\.(pdf|zip|jpe?g|png|webp|gif|mp4|xml|txt)$/i.test(url.pathname)) return;
    if (url.pathname === location.pathname && url.search === location.search && url.hash) return; // same-page anchor
    show();
  });
})();
</script>
@endif
