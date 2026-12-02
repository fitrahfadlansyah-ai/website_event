@props([
    'src' => null,
    'alt' => '',
    'initials' => 'SG',
    'loading' => 'lazy',
])

<div
    {{ $attributes->class([
        'guest-portrait relative isolate overflow-hidden bg-[#0A0A0A]',
        'is-image-missing' => ! $src,
    ]) }}
>
    <div class="guest-portrait__fallback absolute inset-0 z-0 grid place-items-center" aria-hidden="true">
        <span class="select-none font-display text-4xl uppercase tracking-tight text-white/25">{{ $initials }}</span>
    </div>

    @if ($src)
        <img
            src="{{ asset($src) }}"
            alt="{{ $alt }}"
            loading="{{ $loading }}"
            decoding="async"
            onerror="this.style.visibility='hidden'; this.closest('.guest-portrait')?.classList.add('is-image-missing')"
            class="guest-portrait__image absolute inset-0 z-[1] h-full w-full object-cover object-top"
        >
    @endif

    <div class="guest-portrait__scanline pointer-events-none absolute inset-0 z-[2]" aria-hidden="true"></div>
</div>
