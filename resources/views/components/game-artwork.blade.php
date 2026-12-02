@props([
    'src' => null,
    'alt' => '',
    'icon' => '?',
    'variant' => 'card',
    'loading' => 'lazy',
])

<div
    {{ $attributes->class([
        'game-artwork relative isolate overflow-hidden bg-[#0A0A0A]',
        'game-artwork--card' => $variant === 'card',
        'game-artwork--modal' => $variant === 'modal',
        'is-image-missing' => ! $src,
        'aspect-[4/3]' => $variant === 'card',
        'aspect-[4/3] lg:aspect-auto lg:h-full lg:min-h-[22rem]' => $variant === 'modal',
    ]) }}
>
    <div class="game-artwork__fallback absolute inset-0 z-0 grid place-items-center" aria-hidden="true">
        <span class="select-none text-5xl font-black tracking-tight text-white/20">{{ $icon }}</span>
    </div>

    @if ($src)
        <img
            src="{{ asset($src) }}"
            alt="{{ $alt }}"
            loading="{{ $loading }}"
            decoding="async"
            onload="this.closest('.game-artwork')?.classList.add('is-loaded')"
            onerror="this.style.visibility='hidden'; this.closest('.game-artwork')?.classList.add('is-image-missing')"
            class="game-artwork__image absolute inset-0 z-[1] h-full w-full object-contain"
        >
    @endif

    <div class="game-artwork__overlay pointer-events-none absolute inset-0 z-[2]" aria-hidden="true"></div>
</div>
