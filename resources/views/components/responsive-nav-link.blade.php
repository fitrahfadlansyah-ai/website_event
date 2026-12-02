@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-white bg-white px-4 py-2 text-start text-base font-semibold text-[#0A0A0A] transition'
            : 'block w-full border-l-4 border-transparent px-4 py-2 text-start text-base font-medium text-slate-300 transition hover:border-white/10 hover:bg-white/5 hover:text-white';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
