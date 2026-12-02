<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#6366F1">
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">
    <meta name="description" content="Platform manajemen event esports untuk Valorant, Mobile Legends, PUBG, dan CS:GO dengan tiket QR dan check-in cepat.">
    <title>{{ config('brand.name') }} — Platform Event Esports</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=archivo-black&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    <div x-data="gameCatalog" @keydown.escape.window="closeGame(); open = false" class="min-h-screen bg-[#F8FAFC]">
        @include('partials.landing.navbar', [
            'landingBase' => '#',
            'landingGuestsUrl' => route('guests'),
        ])

        <main>
            <!-- ============================ HERO ============================ -->
            <section id="home" class="landing-hero-surface relative flex min-h-[86vh] items-center justify-center overflow-hidden px-4 py-20 sm:px-8">
                <div class="landing-hero-image absolute inset-0" style="background-image: url('{{ asset('images/hero-gaming.jpg') }}')"></div>
                <div class="landing-halftone absolute inset-0 opacity-60"></div>
                <div class="absolute inset-0 bg-[linear-gradient(120deg,rgba(99,102,241,0.92),rgba(99,102,241,0.55)_45%,rgba(236,72,153,0.45))]"></div>

                <div class="page-enter relative mx-auto max-w-5xl text-center">
                    <span class="sticker rotate-[-2deg] bg-[#FACC15] text-[#0A0A0A]">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#EC4899]"></span>
                        Platform Event Esports
                    </span>

                    <h1 class="mt-8 font-display text-5xl uppercase leading-[0.92] tracking-[-0.03em] text-white drop-shadow-[6px_6px_0_rgba(10,10,10,0.9)] sm:text-7xl lg:text-8xl">
                        Bangun Arena<br class="hidden sm:block"> Hidupkan Kompetisi
                    </h1>

                    <div class="mx-auto mt-8 flex w-fit flex-wrap items-center justify-center gap-3">
                        <span class="sticker bg-[#FACC15] text-[#0A0A0A]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1z"/></svg>
                            2026 · Musim 01
                        </span>
                        <span class="sticker bg-white text-[#0A0A0A]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            Jakarta + Online
                        </span>
                        <span class="sticker bg-[#F472B6] text-[#0A0A0A]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 8h4l2-3h4l2 3h4v11H6z"/><path d="M8 11v4M6 13h4M16 12h.01M18 14h.01"/></svg>
                            4 Arena · Tiket QR
                        </span>
                    </div>

                    <p class="mx-auto mt-8 max-w-2xl text-base font-semibold leading-8 text-white sm:text-lg">
                        Kelola tamu, kirim tiket QR otomatis, dan lakukan check-in esports tanpa proses yang rumit.
                    </p>

                    <div class="mt-10 flex flex-col items-stretch justify-center gap-4 sm:flex-row sm:items-center">
                        <a href="#cek-tiket" class="btn-primary min-w-56 px-6 py-3.5 text-sm">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 7V4h3M17 4h3v3M20 17v3h-3M7 20H4v-3M7 8h10v8H7z"/><path d="M9 11h6v4H9z"/></svg>
                            Cek Tiket / QR
                        </a>
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-secondary min-w-56 px-6 py-3.5 text-sm">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/></svg>
                            Masuk Dashboard
                        </a>
                    </div>

                    <div class="mx-auto mt-14 grid max-w-3xl grid-cols-1 gap-4 sm:grid-cols-3">
                        @foreach ([
                            ['4', 'Cabang Game', 'bg-[#FACC15]'],
                            ['QR', 'Tiket Otomatis', 'bg-white'],
                            ['1', 'Panel Terpadu', 'bg-[#F472B6]'],
                        ] as [$value, $label, $tone])
                            <div class="rounded-md border-2 border-[#0A0A0A] px-4 py-4 text-left shadow-brutal {{ $tone }}">
                                <p class="font-display text-2xl uppercase leading-none text-[#0A0A0A]">{{ $value }}</p>
                                <p class="mt-2 text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#0A0A0A]">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Marquee strip -->
            <div class="expo-marquee">
                <div class="expo-marquee__track">
                    @for ($marqueeIndex = 0; $marqueeIndex < 3; $marqueeIndex++)
                        <span class="flex items-center gap-6">
                            <span>Valorant</span><span class="text-[#EC4899]">★</span>
                            <span>Mobile Legends</span><span class="text-[#EC4899]">★</span>
                            <span>PUBG</span><span class="text-[#EC4899]">★</span>
                            <span>CS:GO</span><span class="text-[#EC4899]">★</span>
                            <span>Tiket QR</span><span class="text-[#EC4899]">★</span>
                            <span>Check-in Cepat</span><span class="text-[#EC4899]">★</span>
                        </span>
                    @endfor
                </div>
            </div>

            <!-- ============================ SPECIAL GUESTS ============================ -->
            @include('partials.special-guests')

            <!-- ============================ GAME STAGE CARDS ============================ -->
            <section id="games" class="scroll-mt-24 bg-[#F8FAFC] px-4 py-20 sm:px-8 lg:px-12">
                <div class="mx-auto max-w-7xl">
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <span class="sticker bg-[#0A0A0A] text-white">Stage Select</span>
                            <h2 class="mt-5 font-display text-3xl uppercase leading-[0.95] tracking-tight text-[#0A0A0A] sm:text-5xl">Empat Arena.<br>Satu Ekosistem.</h2>
                            <p class="mt-5 max-w-2xl font-medium leading-7 text-[#525252]">Kelola seluruh cabang game melalui alur tamu, tiket QR, dan operasional check-in yang sama.</p>
                        </div>
                        <div class="flex w-fit flex-wrap items-center gap-2 rounded-md border-2 border-[#0A0A0A] bg-white p-2 shadow-brutal" aria-label="Pilih game untuk melihat detail">
                            @foreach ($gameDetails as $game)
                                <button
                                    type="button"
                                    data-game-slug="{{ $game['slug'] }}"
                                    @click="openGame($el.dataset.gameSlug)"
                                    class="rounded-sm border-2 border-transparent px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-[#0A0A0A] transition-all duration-150 hover:border-[#0A0A0A] hover:bg-[#FACC15] focus-visible:border-[#0A0A0A] focus-visible:bg-[#FACC15]"
                                    aria-label="Buka detail {{ $game['name'] }}"
                                >
                                    {{ $game['short_name'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ($gameDetails as $game)
                            @php
                                $tones = [
                                    'bg-[#FACC15]',
                                    'bg-[#F472B6]',
                                    'bg-[#FB923C]',
                                    'bg-[#14B8A6]',
                                ];
                                $tone = $tones[$loop->index % count($tones)];
                            @endphp
                            <article
                                role="button"
                                tabindex="0"
                                data-game-slug="{{ $game['slug'] }}"
                                @click="openGame($el.dataset.gameSlug)"
                                @keydown.enter.space.prevent="openGame($el.dataset.gameSlug)"
                                aria-haspopup="dialog"
                                aria-controls="game-detail-modal"
                                aria-label="Lihat detail {{ $game['name'] }}"
                                class="game-card group animate-enter focus-visible:outline-none"
                                style="--enter-delay: {{ $loop->index * 80 }}ms"
                            >
                                <div class="relative">
                                    <x-game-artwork
                                        :src="$game['image'] ?? null"
                                        :alt="$game['image_alt'] ?? ('Ilustrasi '.$game['name'])"
                                        :icon="$game['icon']"
                                        variant="card"
                                    />

                                    <div class="absolute inset-x-0 top-0 z-[3] flex items-start justify-between gap-3 p-4">
                                        <span class="grid h-11 w-11 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white font-display text-sm text-[#0A0A0A] shadow-brutal-xs" aria-hidden="true">
                                            {{ $game['icon'] }}
                                        </span>
                                        <button
                                            type="button"
                                            data-game-slug="{{ $game['slug'] }}"
                                            @click.stop="openGame($el.dataset.gameSlug)"
                                            class="cursor-pointer rounded-md border-2 border-[#0A0A0A] bg-white px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-[#0A0A0A] shadow-brutal-xs transition-all duration-150 hover:bg-[#FACC15]"
                                            aria-label="Lihat detail kategori {{ $game['category'] }} untuk {{ $game['name'] }}"
                                        >
                                            {{ $game['category'] }}
                                        </button>
                                    </div>

                                    <div class="absolute inset-x-0 bottom-0 z-[3] flex items-end justify-between gap-3 p-4">
                                        <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-white/80">Featured Arena</span>
                                        <span class="font-display text-xs uppercase tracking-[0.1em] text-white">{{ $game['short_name'] }}</span>
                                    </div>
                                </div>

                                <div class="relative p-6">
                                    <span class="absolute -top-4 left-5 rounded-md border-2 border-[#0A0A0A] px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#0A0A0A] shadow-brutal-xs {{ $tone }}">Stage {{ str_pad($loop->index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <h3 class="mt-3 font-display text-xl uppercase leading-tight text-[#0A0A0A]">{{ $game['name'] }}</h3>
                                    <p class="mt-3 min-h-[5rem] text-sm font-medium leading-6 text-[#525252]">{{ $game['card_description'] }}</p>
                                    <div class="mt-6 flex items-center justify-between gap-3 border-t-2 border-[#0A0A0A] pt-4">
                                        <span class="rounded-sm border-2 border-[#0A0A0A] bg-[#EEF0FF] px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#0A0A0A]">{{ $game['format'] }}</span>
                                        <span class="inline-flex items-center gap-1 text-xs font-extrabold uppercase tracking-wider text-[#0A0A0A]">
                                            Lihat Detail <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- ============================ MISSION BOARD ============================ -->
            <section id="rundown" class="scroll-mt-24 border-y-4 border-[#0A0A0A] bg-white px-4 py-20 sm:px-8 lg:px-12">
                <div class="mx-auto max-w-7xl">
                    <div class="mx-auto max-w-3xl text-center">
                        <span class="sticker bg-[#EC4899] text-white">Mission Board</span>
                        <h2 class="mt-5 font-display text-3xl uppercase leading-[0.95] tracking-tight text-[#0A0A0A] sm:text-5xl">Semua Misi Dalam Satu Papan</h2>
                        <p class="mt-5 font-medium leading-7 text-[#525252]">Setiap event memiliki alur operasional yang jelas agar petugas dan tamu tahu langkah berikutnya.</p>
                    </div>

                    <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ([
                            ['Jadwal / Rundown', 'bg-[#FACC15]', 'M4 12h16M4 6h16M4 18h16', 'Jam & Tanggal',
                                'Admin membuat event, menentukan jadwal, kapasitas, venue, dan game yang dilombakan.', 'Mulai'],
                            ['Lokasi Venue', 'bg-[#F472B6]', 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0zM12 10a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5', 'Venue',
                                'Event arena dit regionally: Jakarta dan streaming online dengan layar jumbo.', 'Lihat Peta'],
                            ['Alur Check-in QR', 'bg-[#FB923C]', 'M4 7V4h3M17 4h3v3M20 17v3h-3M7 20H4v-3M7 8h10v8H7z', '3 Langkah',
                                'Tamu membuka tiket QR, petugas memindai kamera, dan status check-in langsung tercatat.', 'Scan'],
                            ['Info Event', 'bg-[#14B8A6]', 'M12 8h.01M11 12h1v4h1M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18', 'Info',
                                'Format pertandingan, jadwal SOCIAL, dan aturan dasar siap sebelum pendaftaran dibuka.', 'Detail'],
                        ] as [$title, $tone, $iconPath, $meta, $description, $action])
                            <article class="mission-card animate-enter" style="--enter-delay: {{ $loop->index * 80 }}ms">
                                <div class="mission-card__header {{ $tone }}">
                                    <span class="flex items-center gap-2">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="{{ $iconPath }}"/></svg>
                                        {{ $title }}
                                    </span>
                                    <span class="rounded-sm border-2 border-[#0A0A0A] bg-white px-2 py-0.5 text-[10px] text-[#0A0A0A]">{{ $meta }}</span>
                                </div>
                                <div class="p-6">
                                    <span class="font-display text-3xl leading-none text-[#0A0A0A]">{{ str_pad($loop->index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <p class="mt-4 text-sm font-medium leading-6 text-[#404040]">{{ $description }}</p>
                                    <span class="mt-6 inline-flex items-center gap-2 rounded-md border-2 border-[#0A0A0A] bg-[#F8FAFC] px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-[#0A0A0A] shadow-brutal-xs">{{ $action }} <span aria-hidden="true">→</span></span>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-10 grid gap-6 lg:grid-cols-3">
                        @foreach ([
                            ['01', 'Pendaftaran', 'Admin membuat event, menentukan jadwal, kapasitas, venue, dan game yang dilombakan.', 'Mulai',
                                ['M4 12h16M4 6h16M4 18h16']],
                            ['02', 'Distribusi Tiket', 'Tamu mendaftarkan diri, lalu menerima QR unik melalui email atau tautan tiket.', 'Kirim',
                                ['M4 6h16v12H4zM4 8l8 5 8-5']],
                            ['03', 'Hari Event', 'Petugas memindai QR melalui kamera, memvalidasi tiket, dan mencatat kehadiran.', 'Scan',
                                ['M4 7V4h3M17 4h3v3M20 17v3h-3M7 20H4v-3M7 8h10v8H7z']],
                        ] as [$number, $title, $description, $action, $icon])
                            <article class="card card-interactive p-6 animate-enter" style="--enter-delay: {{ $loop->index * 80 }}ms">
                                <div class="flex items-center justify-between">
                                    <span class="font-display text-2xl leading-none text-[#EC4899]">{{ $number }}</span>
                                    <span class="grid h-11 w-11 place-items-center rounded-md border-2 border-[#0A0A0A] bg-[#FACC15] text-[#0A0A0A] shadow-brutal-xs">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="{{ $icon[0] }}"/></svg>
                                    </span>
                                </div>
                                <h3 class="mt-6 font-display text-lg uppercase text-[#0A0A0A]">{{ $title }}</h3>
                                <p class="mt-3 text-sm font-medium leading-6 text-[#525252]">{{ $description }}</p>
                                <span class="mt-6 inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-[#0A0A0A]">{{ $action }} <span aria-hidden="true">→</span></span>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- ============================ CEK TIKET ============================ -->
            <section id="cek-tiket" class="scroll-mt-24 bg-[#F8FAFC] px-4 py-20 sm:px-8 lg:px-12" x-data="{ token: '' }">
                <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-2 lg:items-center">
                    <div>
                        <span class="sticker bg-[#6366F1] text-white">Cek Tiket / QR</span>
                        <h2 class="mt-5 font-display text-3xl uppercase leading-[0.95] tracking-tight text-[#0A0A0A] sm:text-5xl">Tiketmu Tetap Resmi dan Mudah Diakses.</h2>
                        <p class="mt-5 max-w-xl font-medium leading-8 text-[#525252]">Buka QR unik dari email atau tautan tiket. Kamu dapat memasukkan token tiket di sini untuk membuka halaman tiket yang valid.</p>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <span class="inline-flex items-center gap-2 rounded-md border-2 border-[#0A0A0A] bg-white px-3 py-2 text-xs font-extrabold uppercase tracking-wide text-[#0A0A0A] shadow-brutal-xs"><span class="text-[#14B8A6]">✓</span> QR putih optimal untuk scan</span>
                            <span class="inline-flex items-center gap-2 rounded-md border-2 border-[#0A0A0A] bg-white px-3 py-2 text-xs font-extrabold uppercase tracking-wide text-[#0A0A0A] shadow-brutal-xs"><span class="text-[#14B8A6]">✓</span> Validasi sekali pakai</span>
                        </div>
                    </div>

                    <form @submit.prevent="
                        const value = token.trim();
                        if (!value) return;
                        window.location.href = value.startsWith('http') || value.startsWith('/')
                            ? value
                            : '/tickets/' + encodeURIComponent(value);
                    " class="rounded-xl border-2 border-[#0A0A0A] bg-white p-6 shadow-brutal-lg sm:p-8">
                        <label for="ticket-token" class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#0A0A0A]">Token atau URL tiket</label>
                        <p class="mt-2 text-xs font-medium leading-5 text-[#525252]">Gunakan tautan tiket yang diterima dari admin atau email.</p>
                        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                            <input id="ticket-token" x-model="token" type="text" autocomplete="off" autocapitalize="none" spellcheck="false" placeholder="Tempel token / URL tiket" class="form-input flex-1">
                            <button type="submit" class="btn-primary shrink-0 px-6">Buka Tiket</button>
                        </div>
                        <div class="mt-6 flex items-center justify-between gap-4 border-t-2 border-[#0A0A0A] pt-5">
                            <p class="text-xs font-medium text-[#525252]">Petugas scan menggunakan kamera pada halaman Scan Tiket.</p>
                            <a href="{{ route('login') }}" class="shrink-0 text-xs font-extrabold uppercase tracking-wider text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">Login petugas →</a>
                        </div>
                    </form>
                </div>
            </section>

            <!-- ============================ GAME DETAIL MODAL ============================ -->
            <div
                id="game-detail-modal"
                x-show="gameSlug"
                x-cloak
                x-transition.opacity
                @click.self="closeGame()"
                class="fixed inset-0 z-[80] flex items-center justify-center overflow-y-auto bg-[#26143D]/90 p-3 backdrop-blur-sm sm:p-6"
                aria-label="Detail game"
            >
                @foreach ($gameDetails as $game)
                    <section
                        data-game-modal="{{ $game['slug'] }}"
                        x-show="gameSlug === $el.dataset.gameModal"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="translate-y-4 opacity-0"
                        x-transition:enter-end="translate-y-0 opacity-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="translate-y-0 opacity-100"
                        x-transition:leave-end="translate-y-3 opacity-0"
                        @keydown.tab="trapModalFocus($event)"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="game-detail-title-{{ $loop->index }}"
                        aria-describedby="game-detail-description-{{ $loop->index }}"
                        tabindex="-1"
                        class="my-auto w-full max-w-5xl overflow-hidden rounded-xl border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xl"
                    >
                        <header class="grid overflow-hidden border-b-2 border-[#0A0A0A] bg-white lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
                            <div class="relative min-h-0 border-b-2 border-[#0A0A0A] lg:border-b-0 lg:border-r-2">
                                <x-game-artwork
                                    :src="$game['image'] ?? null"
                                    :alt="$game['image_alt'] ?? ('Ilustrasi '.$game['name'])"
                                    :icon="$game['icon']"
                                    variant="modal"
                                    loading="eager"
                                />
                                <div class="absolute inset-x-0 bottom-0 z-[3] flex items-center justify-between gap-3 p-4 sm:p-5">
                                    <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-white/80">Arena Visual</span>
                                    <span class="font-display text-xs uppercase tracking-[0.1em] text-white">{{ $game['short_name'] }}</span>
                                </div>
                            </div>

                            <div class="relative bg-white px-5 py-6 sm:px-7 sm:py-8">
                                <div class="flex items-start gap-4 pr-12">
                                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-md border-2 border-[#0A0A0A] bg-[#FACC15] font-display text-lg text-[#0A0A0A] shadow-brutal-sm sm:h-16 sm:w-16 sm:text-xl" aria-hidden="true">
                                        {{ $game['icon'] }}
                                    </span>
                                    <div class="min-w-0">
                                        <span class="inline-flex rounded-md border-2 border-[#0A0A0A] bg-[#6366F1] px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] text-white shadow-brutal-xs">
                                            {{ $game['genre'] }}
                                        </span>
                                        <h2 id="game-detail-title-{{ $loop->index }}" class="mt-3 font-display text-2xl uppercase leading-tight tracking-tight text-[#0A0A0A] sm:text-3xl">
                                            {{ $game['name'] }}
                                        </h2>
                                        <p id="game-detail-description-{{ $loop->index }}" class="mt-2 max-w-3xl text-sm font-medium leading-6 text-[#525252] sm:text-base sm:leading-7">
                                            {{ $game['overview'] }}
                                        </p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    data-modal-close
                                    @click="closeGame()"
                                    class="absolute right-4 top-4 grid h-10 w-10 cursor-pointer place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-xl font-bold text-[#0A0A0A] shadow-brutal-xs transition-all duration-150 hover:bg-[#F472B6]"
                                    aria-label="Tutup detail {{ $game['name'] }}"
                                >
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                        </header>

                        <div class="max-h-[calc(100vh-9rem)] overflow-y-auto overscroll-contain px-5 py-6 sm:px-7 sm:py-7">
                            <div class="grid gap-6 lg:grid-cols-2">
                                <section class="rounded-xl border-2 border-[#0A0A0A] bg-white p-5 shadow-brutal-sm sm:p-6">
                                    <span class="sticker bg-[#FB923C]">Format Pertandingan</span>
                                    <h3 class="mt-4 font-display text-lg uppercase text-[#0A0A0A]">Cara pertandingan dijalankan</h3>
                                    <p class="mt-3 text-sm font-medium leading-6 text-[#404040]">{{ $game['match_format'] }}</p>

                                    <div class="mt-5 border-t-2 border-[#0A0A0A] pt-5">
                                        <h4 class="text-xs font-extrabold uppercase tracking-[0.14em] text-[#0A0A0A]">Sistem bracket / babak</h4>
                                        <p class="mt-2 text-sm font-medium leading-6 text-[#525252]">{{ $game['bracket'] }}</p>
                                    </div>
                                </section>

                                <section class="rounded-xl border-2 border-[#0A0A0A] bg-white p-5 shadow-brutal-sm sm:p-6">
                                    <span class="sticker bg-[#14B8A6]">Aturan Dasar</span>
                                    <h3 class="mt-4 font-display text-lg uppercase text-[#0A0A0A]">Ketentuan tournament</h3>
                                    <ol class="mt-4 space-y-3">
                                        @foreach ($game['rules'] as $index => $rule)
                                            <li class="flex gap-3">
                                                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-sm border-2 border-[#0A0A0A] bg-[#EC4899] text-[10px] font-extrabold text-white">{{ $index + 1 }}</span>
                                                <div>
                                                    <p class="text-sm font-extrabold text-[#0A0A0A]">{{ $rule['title'] }}</p>
                                                    <p class="mt-1 text-xs font-medium leading-5 text-[#525252]">{{ $rule['description'] }}</p>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ol>
                                </section>
                            </div>

                            <section class="mt-6 rounded-xl border-2 border-[#0A0A0A] bg-[#EEF0FF] p-5 shadow-brutal-sm sm:p-6">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                                    <div>
                                        <span class="sticker bg-white">Operasional Event</span>
                                        <h3 class="mt-4 font-display text-lg uppercase text-[#0A0A0A]">Ringkasan teknis untuk peserta</h3>
                                    </div>
                                    <span class="w-fit rounded-md border-2 border-[#0A0A0A] bg-[#FACC15] px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-[#0A0A0A] shadow-brutal-xs">QR Ready</span>
                                </div>

                                <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                                    @foreach ($game['operations'] as $operation)
                                        <div class="rounded-md border-2 border-[#0A0A0A] bg-white p-4 shadow-brutal-xs">
                                            <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#737373]">{{ $operation['label'] }}</p>
                                            <p class="mt-2 text-sm font-bold leading-6 text-[#0A0A0A]">{{ $operation['value'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </section>

                            <section class="mt-6 rounded-xl border-2 border-[#0A0A0A] bg-white p-5 shadow-brutal-sm sm:p-6">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                    <div>
                                        <span class="sticker bg-[#FACC15]">Event Terjadwal</span>
                                        <h3 class="mt-4 font-display text-xl uppercase text-[#0A0A0A]">{{ $game['event']['name'] }}</h3>
                                    </div>
                                    <span class="w-fit rounded-md border-2 border-[#0A0A0A] bg-white px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-[#0A0A0A] shadow-brutal-xs">
                                        {{ ($game['event']['source'] ?? 'fallback') === 'database' ? 'Database Laravel' : 'Fallback katalog' }}
                                    </span>
                                </div>

                                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                                    <div class="border-l-4 border-[#EC4899] pl-3">
                                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#737373]">Jadwal</p>
                                        <p class="mt-1 text-sm font-bold text-[#0A0A0A]">{{ $game['event']['date'] }}</p>
                                    </div>
                                    <div class="border-l-4 border-[#FB923C] pl-3">
                                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#737373]">Venue</p>
                                        <p class="mt-1 text-sm font-bold text-[#0A0A0A]">{{ $game['event']['venue'] }}</p>
                                    </div>
                                    <div class="border-l-4 border-[#14B8A6] pl-3">
                                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#737373]">Kapasitas</p>
                                        <p class="mt-1 text-sm font-bold text-[#0A0A0A]">{{ $game['event']['capacity'] }}</p>
                                    </div>
                                    <div class="border-l-4 border-[#6366F1] pl-3">
                                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#737373]">Batas Registrasi</p>
                                        <p class="mt-1 text-sm font-bold text-[#0A0A0A]">{{ $game['event']['registration'] }}</p>
                                    </div>
                                </div>

                                <p class="mt-5 border-t-2 border-[#0A0A0A] pt-5 text-sm font-medium leading-6 text-[#525252]">{{ $game['event']['description'] }}</p>
                            </section>
                        </div>

                        <footer class="flex flex-col-reverse gap-3 border-t-2 border-[#0A0A0A] bg-white px-5 py-5 sm:flex-row sm:items-center sm:justify-end sm:px-7">
                            <button type="button" @click="closeGame()" class="btn-secondary cursor-pointer">Tutup</button>
                            <a href="#cek-tiket" @click="closeGame()" class="btn-secondary">Cek Tiket / Undangan</a>
                            <a href="{{ $game['cta']['url'] }}" class="btn-primary">
                                {{ $game['cta']['label'] }}
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </a>
                        </footer>
                    </section>
                @endforeach
            </div>

            @include('partials.landing.footer', [
                'landingBase' => '#',
                'gameDetails' => $gameDetails,
                'landingGameModal' => true,
            ])
        </main>
    </div>
</body>
</html>
