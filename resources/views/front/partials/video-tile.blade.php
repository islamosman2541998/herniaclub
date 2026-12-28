{{-- $video = ['type' => file|youtube, 'src' => …], $wide --}}
<div class="video-tile reveal{{ !empty($wide) ? ' video-tile--wide' : '' }}">
    @if ($video['type'] === 'youtube')
        <button class="video-tile__play" type="button" data-youtube="{{ $video['src'] }}" aria-label="{{ __('site.play_video') }}">
            <img src="https://i.ytimg.com/vi/{{ $video['src'] }}/hqdefault.jpg" alt="" loading="lazy">
            <span>{{ icon('player-play-filled') }}</span>
        </button>
    @else
        <video src="{{ $video['src'] }}#t=0.1" controls preload="metadata" playsinline></video>
    @endif
</div>
