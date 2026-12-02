@props([
    'type' => 'line',
])

<div {{ $attributes->merge(['class' => "skeleton skeleton-{$type}"]) }} aria-hidden="true"></div>
