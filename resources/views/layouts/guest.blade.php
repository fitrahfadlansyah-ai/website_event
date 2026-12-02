<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#6366F1">
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">

    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('brand.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=archivo-black&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    <div class="guest-theme relative flex min-h-screen items-center justify-center overflow-hidden bg-[#6366F1] px-4 py-12">
        <div class="landing-halftone absolute inset-0 opacity-70"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(250,204,21,0.32),_transparent_38%),radial-gradient(circle_at_bottom_right,_rgba(236,72,153,0.34),_transparent_42%)]"></div>
        <div class="absolute inset-x-0 top-0 h-3 border-b-2 border-[#0A0A0A] bg-[#FACC15]"></div>

        <div class="relative w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-3 text-[#0A0A0A]">
                <x-brand-mark size="h-14 w-14" />
                <span class="text-left">
                    <span class="block font-display text-2xl uppercase leading-none tracking-tight">{{ config('brand.name') }}</span>
                    <span class="mt-1 block text-[10px] font-extrabold uppercase tracking-[0.22em] text-[#0A0A0A]">{{ config('brand.tagline') }}</span>
                </span>
            </a>

            <div class="page-enter rounded-xl border-2 border-[#0A0A0A] bg-white p-6 shadow-brutal-lg sm:p-8">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center text-xs font-bold uppercase tracking-[0.16em] text-white">Portal aman untuk admin dan petugas event.</p>
        </div>

        <div class="toast-stack" aria-live="polite" aria-atomic="true">
            @if (session('success'))
                <x-toast type="success" :message="session('success')" />
            @endif
            @if (session('error'))
                <x-toast type="error" :message="session('error')" />
            @endif
        </div>
    </div>
</body>
</html>
