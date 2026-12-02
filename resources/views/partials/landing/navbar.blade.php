@php
    /**
     * Landing navbar.
     *
     * Shared by the Home page (welcome.blade.php), the dedicated Guests page
     * (guests.blade.php) and the dedicated Jadwal page (jadwal.blade.php).
     *
     * @var string $landingBase       Prefix untuk anchor section ("#" pada Home, URL Home + "#" pada halaman lain)
     * @var string $landingGuestsUrl  URL halaman Special Guests
     * @var string $landingJadwalUrl  URL halaman Jadwal
     */
    $landingBase = $landingBase ?? '#';
    $landingGuestsUrl = $landingGuestsUrl ?? route('guests');
    $landingJadwalUrl = $landingJadwalUrl ?? route('jadwal');
@endphp

<!-- ============================ TOP NAVIGATION ============================ -->
<header class="sticky top-0 z-40 border-b-4 border-[#0A0A0A] bg-[#FACC15]">
    <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ $landingBase }}home" class="flex shrink-0 items-center gap-3">
            <x-brand-mark size="h-11 w-11" />
            <span class="min-w-0">
                <span class="block truncate font-display text-lg uppercase leading-none tracking-tight text-[#0A0A0A]">{{ config('brand.name') }}</span>
                <span class="mt-1 block text-[9px] font-extrabold uppercase tracking-[0.24em] text-[#0A0A0A]">{{ config('brand.tagline') }}</span>
            </span>
        </a>

        <nav class="ml-auto hidden items-center gap-2 lg:flex" aria-label="Navigasi utama">
            <a href="{{ $landingBase }}home" @click="active = 'home'" :class="active === 'home' ? 'is-active' : ''" class="landing-nav-link">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 11.5 12 4l9 7.5"/><path d="M5 10v10h14V10M9 20v-6h6v6"/></svg>
                Home
            </a>
            <a href="{{ $landingBase }}games" @click="active = 'games'" :class="active === 'games' ? 'is-active' : ''" class="landing-nav-link">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 8h4l2-3h4l2 3h4v11H6z"/><path d="M8 11v4M6 13h4M16 12h.01M18 14h.01"/></svg>
                Games
            </a>
            <a href="{{ $landingGuestsUrl }}" @click="active = 'guests'" :class="active === 'guests' ? 'is-active' : ''" class="landing-nav-link">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1L3.2 9.5l6.1-.9L12 3z"/></svg>
                Guests
            </a>
            <a href="{{ $landingJadwalUrl }}" @click="active = 'jadwal'" :class="active === 'jadwal' ? 'is-active' : ''" @if (request()->routeIs('jadwal')) aria-current="page" @endif class="landing-nav-link">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1z"/><path d="M8 13h3v3H8z"/></svg>
                Jadwal
            </a>
            <a href="{{ $landingBase }}cek-tiket" @click="active = 'cek-tiket'" :class="active === 'cek-tiket' ? 'is-active' : ''" class="landing-nav-link">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 7V4h3M17 4h3v3M20 17v3h-3M7 20H4v-3M7 8h10v8H7z"/><path d="M9 11h6v4H9z"/></svg>
                Cek QR/Tiket
            </a>
            <a href="{{ auth()->check() ? route('scan.index') : route('login') }}" class="landing-nav-link">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 7V4h3M17 4h3v3M20 17v3h-3M7 20H4v-3M7 8h10v8H7z"/><path d="M9 12h2M13 12h2M9 16h2M13 16h2"/></svg>
                Scan QR
            </a>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="landing-nav-link border-[#0A0A0A] bg-[#6366F1] text-white">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M14 3h5a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-5"/></svg>
                {{ auth()->check() ? 'Dashboard' : 'Login' }}
            </a>
        </nav>

        <button @click="open = true" class="ml-auto grid h-11 w-11 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-sm transition-all duration-150 hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-brutal-xs lg:hidden" aria-label="Buka menu">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>
</header>

<!-- Mobile drawer -->
<div x-show="open" class="fixed inset-0 z-50 lg:hidden" style="display: none;">
    <div class="absolute inset-0 bg-[#26143D]/80 backdrop-blur-sm" @click="open = false"></div>
    <aside class="absolute inset-x-0 top-0 border-b-4 border-[#0A0A0A] bg-[#FACC15] p-5 shadow-brutal-lg">
        <div class="flex items-center justify-between">
            <span class="flex items-center gap-3">
                <x-brand-mark size="h-10 w-10" />
                <span class="font-display text-lg uppercase tracking-tight">{{ config('brand.name') }}</span>
            </span>
            <button @click="open = false" class="grid h-10 w-10 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white shadow-brutal-sm" aria-label="Tutup menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <nav class="mt-5 grid gap-3" aria-label="Navigasi seluler">
            <a href="{{ $landingBase }}home" @click="open = false; active = 'home'" class="landing-nav-link justify-center">Home</a>
            <a href="{{ $landingBase }}games" @click="open = false; active = 'games'" class="landing-nav-link justify-center">Games</a>
            <a href="{{ $landingGuestsUrl }}" @click="open = false; active = 'guests'" class="landing-nav-link justify-center">Guests / Bintang Tamu</a>
            <a href="{{ $landingJadwalUrl }}" @click="open = false; active = 'jadwal'" :class="active === 'jadwal' ? 'is-active' : ''" class="landing-nav-link justify-center">Jadwal</a>
            <a href="{{ $landingBase }}cek-tiket" @click="open = false; active = 'cek-tiket'" class="landing-nav-link justify-center">Cek QR / Tiket</a>
            <a href="{{ auth()->check() ? route('scan.index') : route('login') }}" class="landing-nav-link justify-center">Scan QR</a>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="landing-nav-link justify-center bg-[#6366F1] text-white">{{ auth()->check() ? 'Dashboard' : 'Login' }}</a>
        </nav>
        <div class="mt-5 flex items-center gap-3 border-t-2 border-[#0A0A0A] pt-4">
            <a href="mailto:{{ config('mail.from.address', 'event.game@example.com') }}" aria-label="Email Game Expo" class="grid h-10 w-10 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xs">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 5h16v14H4z"/><path d="m4 7 8 6 8-6"/></svg>
            </a>
            <a href="https://www.instagram.com/" target="_blank" rel="noreferrer" aria-label="Instagram Game Expo" class="grid h-10 w-10 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xs">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></svg>
            </a>
            <a href="https://discord.com/" target="_blank" rel="noreferrer" aria-label="Discord Game Expo" class="grid h-10 w-10 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xs">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 8a14 14 0 0 1 8 0M9 13c1.5 1 4.5 1 6 0M7.5 16c2.8 2 6.2 2 9 0M8.5 5.5 7 3.5c2.8-1 7.2-1 10 0l-1.5 2"/></svg>
            </a>
        </div>
    </aside>
</div>
