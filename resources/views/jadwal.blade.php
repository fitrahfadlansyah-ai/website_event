<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#26143D">
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">
    <meta name="description" content="Jadwal lengkap Game Expo 2026. Agenda dua hari incluyen VALORANT, Mobile Legends, PUBG, CS:GO, sesi tamu, dan kompetisi hiburan.">
    <title>Jadwal Lengkap — {{ config('brand.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=archivo-black&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    <div x-data="gameCatalog('jadwal')" class="flex min-h-screen flex-col bg-[#26143D]">
        @include('partials.landing.navbar', [
            'landingBase' => route('home').'#',
            'landingGuestsUrl' => route('guests'),
            'landingJadwalUrl' => route('jadwal'),
        ])

        <main class="flex-1">
            @include('partials.landing.schedule')
        </main>

        @include('partials.landing.footer', [
            'landingBase' => route('home').'#',
            'gameDetails' => $gameDetails,
            'landingGameModal' => false,
        ])
    </div>
</body>
</html>
