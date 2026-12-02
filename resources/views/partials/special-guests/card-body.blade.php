@php
    $guestAccentFallback = '#EC4899';
    $guestsOpenInstagram = $guestsOpenInstagram ?? false;
@endphp

<div class="guest-card__frame guest-popart">
    <div class="guest-card__poster">
        <x-guest-portrait
            :src="$guest['image']"
            :alt="$guest['image_alt']"
            :initials="$guest['initials']"
            class="aspect-[4/5] w-full"
        />

        <div class="absolute inset-x-0 top-0 z-[3] flex items-start justify-between gap-2 p-3">
            <span class="guest-tag">{{ $guest['tag'] }}</span>
            <span class="guest-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
        </div>
    </div>

    <div class="guest-card__info">
        <h3 class="guest-card__name">{{ $guest['name'] }}</h3>
        <p class="guest-card__role">{{ $guest['role'] }}</p>
        <p class="guest-card__known">Best Known For {{ $guest['known_for'] }}</p>

        <div class="guest-card__meta">
            <span class="guest-card__logo">
                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><path d="M7 8h10v8H7z"/><path d="M9 8V5a3 3 0 0 1 6 0v3"/></svg>
                {{ $specialGuestEvent['name'] }} {{ $specialGuestEvent['edition'] }}
            </span>
            <span class="guest-card__date">{{ $specialGuestEvent['date'] }}</span>
            <span class="guest-card__location">{{ $specialGuestEvent['location'] }}</span>
        </div>
    </div>
</div>

<div class="guest-card__nameplate">
    <span class="truncate">{{ strtoupper($guest['name']) }}</span>
    @if ($guestsOpenInstagram && ! empty($guest['instagram_display']))
        <span class="guest-card__handle">{{ $guest['instagram_display'] }}</span>
    @elseif ($guest['handle'])
        <span class="guest-card__handle">{{ $guest['handle'] }}</span>
    @endif
</div>
