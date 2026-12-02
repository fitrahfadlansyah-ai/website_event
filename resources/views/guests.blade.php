<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6366F1">
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">
    <meta name="description" content="Bintang tamu spesial Game Expo 2026. Kenali kreator, streamer, dan analis yang hadir membawa cerita, humor, dan momen memorable dari dunia game.">
    <title>Bintang Tamu Spesial — {{ config('brand.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=archivo-black&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    <div x-data="gameCatalog('guests')" class="flex min-h-screen flex-col bg-[#F8FAFC]">
        @include('partials.landing.navbar', [
            'landingBase' => route('home').'#',
            'landingGuestsUrl' => route('guests'),
        ])

        <main class="flex-1">
            @include('partials.special-guests', ['guestsOpenInstagram' => true])
        </main>

        @include('partials.landing.footer', [
            'landingBase' => route('home').'#',
            'gameDetails' => $gameDetails,
            'landingGameModal' => false,
        ])
    </div>
</body>
</html>
