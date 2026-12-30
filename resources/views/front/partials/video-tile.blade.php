{{-- $video = ['type' => file|youtube, 'src' => …, 'poster' => ?, 'title' => ?], $wide, $noReveal (inside a slider) --}}
@php
  $poster = !empty($video['poster']) ? media($video['poster'])
      : ($video['type'] === 'youtube' ? 'https://i.ytimg.com/vi/'.$video['src'].'/hqdefault.jpg' : null);
  $label = __('site.play_video').(!empty($video['title']) ? ': '.strip_tags($video['title']) : '');
@endphp
<div class="video-tile{{ empty($noReveal) ? ' reveal' : '' }}{{ !empty($wide) ? ' video-tile--wide' : '' }}">
    @if ($video['type'] === 'youtube')
        <button class="video-tile__play" type="button" data-youtube="{{ $video['src'] }}" aria-label="{{ $label }}">
            <img src="{{ $poster }}" alt="" loading="lazy">
            <span>{{ icon('player-play-filled') }}</span>
        </button>
    @elseif ($poster)
        {{-- the file is only loaded once the visitor presses play --}}
        <button class="video-tile__play" type="button" data-video="{{ $video['src'] }}" aria-label="{{ $label }}">
            <img src="{{ $poster }}" alt="" loading="lazy">
            <span>{{ icon('player-play-filled') }}</span>
        </button>
    @else
        <video src="{{ $video['src'] }}#t=0.1" controls preload="metadata" playsinline></video>
    @endif
</div>
