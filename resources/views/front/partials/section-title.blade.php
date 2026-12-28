<header class="section-title{{ !empty($tone) ? ' section-title--'.$tone : '' }}">
    <h2>@if (!empty($href))<a href="{{ $href }}">{{ $title }}</a>@else{{ $title }}@endif</h2>
    <span class="section-title__mark" aria-hidden="true"><i></i></span>
</header>
