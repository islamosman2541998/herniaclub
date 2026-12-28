{{-- Doctor profile: $person (Member), $showBio, $actions = [[label, href, class, external, icon], …] --}}
<div class="profile">
    <div class="profile-card reveal" data-reveal="start">
        <div class="profile-card__photo">
            <img src="{{ $person->photoUrl() }}" alt="{{ $person->name }}">
        </div>
        @include('front.partials.socials', ['links' => $person->socialLinks(), 'class' => 'socials socials--dark'])
    </div>

    <div class="profile__info reveal" data-reveal="end">
        <h2 class="profile__name">
            @if ($person->website)
                <a href="{{ $person->website }}" target="_blank" rel="noopener">{{ $person->name }}</a>
            @else
                {{ $person->name }}
            @endif
        </h2>
        @if ($person->role)
            <p class="profile__role">{{ $person->role }}</p>
        @endif
        <div class="profile__divider"></div>
        @if (!empty($showBio) && $person->bio)
            <div class="profile__bio">{!! $person->bio !!}</div>
        @endif
        @if (!empty($actions))
            <div class="profile__actions">
                @foreach ($actions as $a)
                    <a class="btn {{ $a[2] ?? 'btn--dark' }}" href="{{ $a[1] }}" @if (!empty($a[3])) target="_blank" rel="noopener" @endif>
                        {{ $a[0] }} {{ icon(!empty($a[4]) ? $a[4] : flip_icon('arrow-left'), 'btn__arrow') }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
