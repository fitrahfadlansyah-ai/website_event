@props([
    'src' => null,
    'alt' => null,
    'size' => 'h-11 w-11',
    'padding' => 'p-1',
])

@php
    $src = $src ?? config('brand.logo');
    $alt = $alt ?? config('brand.logo_alt');
@endphp

{{-- Neo-Brutalist brand mark: thick black frame + hard offset shadow, image stays sharp. --}}
<span {{ $attributes->class([
    'brand-mark grid shrink-0 place-items-center overflow-hidden rounded-md border-[3px] border-[#0A0A0A] bg-white shadow-brutal-sm',
    $size,
]) }}>
    <img
        src="{{ asset($src) }}"
        alt="{{ $alt }}"
        class="h-full w-full object-contain {{ $padding }}"
        loading="eager"
        decoding="async"
    >
</span>
