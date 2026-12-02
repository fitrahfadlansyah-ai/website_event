@php
    /**
     * Landing footer.
     *
     * Shared by the Home page (welcome.blade.php) dan halaman Guests (guests.blade.php).
     *
     * @var string            $landingBase       Prefix anchor section ("#" pada Home, URL Home + "#" pada halaman lain)
     * @var array             $gameDetails       Katalog game untuk daftar "Cabang Game"
     * @var bool              $landingGameModal  Aktifkan modal detail game (hanya tersedia di Home)
     */
    $landingBase = $landingBase ?? '#';
    $gameDetails = $gameDetails ?? [];
    $landingGameModal = $landingGameModal ?? false;
@endphp

<!-- ============================ FOOTER ============================ -->
<footer class="border-t-4 border-[#0A0A0A] bg-[#26143D] px-4 py-12 sm:px-8 lg:px-12">
    <div class="mx-auto max-w-7xl">
        <div class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr_0.8fr]">
            <div>
                <span class="inline-block -rotate-2 rounded-md border-2 border-[#0A0A0A] bg-[#F472B6] px-3 py-1 font-display text-sm uppercase tracking-tight text-[#0A0A0A] shadow-brutal-sm">{{ config('brand.name') }}</span>
                <h2 class="mt-5 font-display text-3xl uppercase leading-[0.95] tracking-tight text-white sm:text-4xl">Siap Masuk Arena?</h2>
                <p class="mt-4 max-w-md font-medium leading-7 text-[#DDD6FE]">Kelola tamu, kirim tiket QR, dan jalankan check-in di satu panel yang dibuat untuk kecepatan event esports.</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-primary">Masuk Dashboard</a>
                    <a href="{{ $landingBase }}cek-tiket" class="btn-secondary">Cek Tiket / QR</a>
                </div>
            </div>

            <div>
                <h3 class="font-display text-sm uppercase tracking-[0.2em] text-[#FACC15]">Cabang Game</h3>
                <ul class="mt-5 space-y-3">
                    @foreach ($gameDetails as $game)
                        <li>
                            <a
                                href="{{ $landingBase }}games"
                                @if ($landingGameModal) @click="openGame($el.dataset.gameSlug)" @endif
                                data-game-slug="{{ $game['slug'] }}"
                                class="text-sm font-bold uppercase tracking-wide text-white transition hover:text-[#FACC15]"
                            >{{ $game['name'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="font-display text-sm uppercase tracking-[0.2em] text-[#FACC15]">Hubungi Kami</h3>
                <div class="mt-5 flex items-center gap-3">
                    <a href="mailto:{{ config('mail.from.address', 'event.game@example.com') }}" aria-label="Email Game Expo" class="grid h-11 w-11 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xs transition-all duration-150 hover:translate-x-[2px] hover:translate-y-[2px] hover:bg-[#FACC15]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 5h16v14H4z"/><path d="m4 7 8 6 8-6"/></svg>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noreferrer" aria-label="Instagram Game Expo" class="grid h-11 w-11 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xs transition-all duration-150 hover:translate-x-[2px] hover:translate-y-[2px] hover:bg-[#F472B6]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></svg>
                    </a>
                    <a href="https://discord.com/" target="_blank" rel="noreferrer" aria-label="Discord Game Expo" class="grid h-11 w-11 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xs transition-all duration-150 hover:translate-x-[2px] hover:translate-y-[2px] hover:bg-[#14B8A6]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 8a14 14 0 0 1 8 0M9 13c1.5 1 4.5 1 6 0M7.5 16c2.8 2 6.2 2 9 0M8.5 5.5 7 3.5c2.8-1 7.2-1 10 0l-1.5 2"/></svg>
                    </a>
                </div>
                <p class="mt-6 text-sm font-medium text-[#A78BFA]">Valorant · Mobile Legends · PUBG · CS:GO</p>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-3 border-t-2 border-white/15 pt-6 text-xs font-semibold text-[#A78BFA] sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ config('brand.name') }}. Semua hak dilindungi.</p>
            <p>Manajemen event & tiket QR</p>
        </div>
    </div>
</footer>
