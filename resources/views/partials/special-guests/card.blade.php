@php
    $guestAccentFallback = '#EC4899';
    $guestsOpenInstagram = $guestsOpenInstagram ?? false;
    $instagramUrl = $guest['instagram_url'] ?? null;
@endphp

@if ($guestsOpenInstagram && $instagramUrl)
    <a
        href="{{ $instagramUrl }}"
        target="_blank"
        rel="noopener noreferrer"
        data-guest-card
        data-guest-slug="{{ $guest['slug'] }}"
        data-guest-search="{{ $guest['search_index'] }}"
        data-guest-order-newest="{{ $guest['sort']['newest'] }}"
        data-guest-order-oldest="{{ $guest['sort']['oldest'] }}"
        data-guest-order-alphabetical="{{ $guest['sort']['alphabetical'] }}"
        aria-label="Buka Instagram {{ $guest['name'] }} di tab baru"
        class="guest-card animate-enter block no-underline"
        style="--guest-accent: {{ $guest['accent'] ?: $guestAccentFallback }}; --enter-delay: {{ $index * 80 }}ms"
        x-show="matches($el)"
        :style="{ order: order($el) }"
    >
        @include('partials.special-guests.card-body')
    </a>
@else
    <article
        role="button"
        tabindex="0"
        data-guest-card
        data-guest-slug="{{ $guest['slug'] }}"
        data-guest-search="{{ $guest['search_index'] }}"
        data-guest-order-newest="{{ $guest['sort']['newest'] }}"
        data-guest-order-oldest="{{ $guest['sort']['oldest'] }}"
        data-guest-order-alphabetical="{{ $guest['sort']['alphabetical'] }}"
        @click="openGuest($el.dataset.guestSlug)"
        @keydown.enter.space.prevent="openGuest($el.dataset.guestSlug)"
        aria-haspopup="dialog"
        aria-controls="guest-detail-modal"
        aria-label="Lihat detail {{ $guest['name'] }}"
        class="guest-card animate-enter"
        style="--guest-accent: {{ $guest['accent'] ?: $guestAccentFallback }}; --enter-delay: {{ $index * 80 }}ms"
        x-show="matches($el)"
        :style="{ order: order($el) }"
    >
        @include('partials.special-guests.card-body')
    </article>
@endif
