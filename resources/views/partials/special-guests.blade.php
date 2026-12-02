@php
    $guestAccentFallback = '#EC4899';
    $guestsOpenInstagram = $guestsOpenInstagram ?? false;
@endphp

<!-- ============================ SPECIAL GUESTS ============================ -->
<section id="guests" class="guest-section scroll-mt-24 border-y-4 border-[#0A0A0A] px-4 py-20 sm:px-8 lg:px-12" x-data="specialGuests" @keydown.escape.window="closeGuest()">
    <div class="mx-auto max-w-7xl">
        <!-- Header + search -->
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-xl">
                <span class="guest-label">
                    <span class="text-[#EC4899]">★</span>
                    SPECIAL GUESTS
                </span>
                <p class="mt-4 text-[11px] font-extrabold uppercase tracking-[0.32em] text-[#FACC15]">Meet The Legends</p>
                <h2 class="mt-3 font-display text-3xl uppercase leading-[0.95] tracking-tight text-white sm:text-5xl">
                    Bintang Tamu<br class="hidden sm:block"> Spesial Game Expo
                </h2>
                <p class="mt-5 max-w-lg font-medium leading-7 text-[#DDD6FE]">
                    Kenali sepuluh nama yang hadir membawa cerita, humor, dan momen memorable dari dunia game.
                </p>
            </div>

            <div class="guest-search w-full lg:max-w-xl">
                <label for="guest-search-input" class="block text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#0A0A0A]">
                    Cari Bintang Tamu
                </label>
                <div class="mt-3 flex flex-col gap-3 sm:flex-row">
                    <input
                        id="guest-search-input"
                        type="search"
                        autocomplete="off"
                        spellcheck="false"
                        placeholder="Search guests..."
                        x-model="query"
                        @input="applySearch()"
                        @keydown.enter.prevent="runSearch()"
                        class="guest-search__input flex-1"
                        aria-describedby="guest-search-status"
                    >
                    <button type="button" @click="runSearch()" class="guest-search__button shrink-0">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                        Search
                    </button>
                    <div class="relative shrink-0">
                        <label for="guest-sort-select" class="sr-only">Urutkan bintang tamu</label>
                        <select id="guest-sort-select" x-model="sort" class="guest-search__select w-full appearance-none pr-9">
                            <option value="newest">Newest First</option>
                            <option value="alphabetical">Name A-Z</option>
                            <option value="oldest">Oldest First</option>
                        </select>
                        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[#0A0A0A]" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m6 9 6 6 6-6"/></svg>
                        </span>
                    </div>
                </div>
                <p id="guest-search-status" class="mt-3 text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#525252]" aria-live="polite" x-text="resultSummary"></p>
            </div>
        </div>

        <!-- Guest grid -->
        <div
            id="guest-grid"
            data-guest-results
            tabindex="-1"
            class="mt-12 grid gap-6 outline-none sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
        >
            @forelse ($specialGuests as $guest)
                @include('partials.special-guests.card', [
                    'guest' => $guest,
                    'index' => $loop->index,
                    'guestsOpenInstagram' => $guestsOpenInstagram,
                ])
            @empty
                <div class="col-span-full rounded-xl border-[3px] border-[#0A0A0A] bg-[#F8FAFC] p-10 text-center shadow-brutal-lg">
                    <p class="font-display text-xl uppercase text-[#0A0A0A]">Bintang Tamu Segera hadir</p>
                    <p class="mt-3 text-sm font-medium text-[#525252]">Daftar bintang tamu spesial sedang disiapkan oleh panitia.</p>
                </div>
            @endforelse
        </div>

        @if (count($specialGuests) > 0)
            <p class="mt-8 text-center text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#A78BFA]">
                @if ($guestsOpenInstagram)
                    Klik kartu bintang tamu untuk membuka Instagram masing-masing tamu di tab baru.
                @else
                    Klik kartu bintang tamu untuk membuka biodata, jadwal panggung, dan aktivitas.
                @endif
            </p>
        @endif
    </div>

    <!-- Guest detail modal (hanya pada mode modal, bukan mode tautan Instagram) -->
    @unless ($guestsOpenInstagram)
        <div
            id="guest-detail-modal"
            x-show="guestSlug"
            x-cloak
            x-transition.opacity
            @click.self="closeGuest()"
            class="fixed inset-0 z-[80] flex items-center justify-center overflow-y-auto bg-[#26143D]/90 p-3 backdrop-blur-sm sm:p-6"
            aria-label="Detail bintang tamu"
        >
            <section
                x-show="guestSlug && activeGuest"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="translate-y-4 opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="translate-y-3 opacity-0"
                @keydown.tab="trapModalFocus($event)"
                role="dialog"
                aria-modal="true"
                aria-labelledby="guest-detail-title"
                class="my-auto w-full max-w-4xl overflow-hidden rounded-xl border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xl"
            >
                <header class="grid overflow-hidden border-b-2 border-[#0A0A0A] bg-white lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)]">
                    <div class="guest-popart relative min-h-[16rem] border-b-2 border-[#0A0A0A] lg:border-b-0 lg:border-r-2">
                        <div class="guest-portrait__fallback absolute inset-0 z-0 grid place-items-center" aria-hidden="true">
                            <span class="select-none font-display text-5xl uppercase tracking-tight text-white/25" x-text="activeGuest?.initials"></span>
                        </div>
                        <img
                            x-show="activeGuest?.image_url"
                            :src="activeGuest?.image_url"
                            :alt="activeGuest?.image_alt"
                            class="guest-portrait__image absolute inset-0 z-[1] h-full w-full object-cover object-top"
                        >
                        <div class="absolute inset-x-0 bottom-0 z-[3] flex items-center justify-between gap-3 bg-[#0A0A0A]/85 px-4 py-3">
                            <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-white/80">Special Guest</span>
                            <span class="font-display text-xs uppercase tracking-[0.1em] text-[#FACC15]" x-text="activeGuest?.tag"></span>
                        </div>
                    </div>

                    <div class="relative bg-white px-5 py-6 sm:px-7 sm:py-8">
                        <div class="flex items-start gap-4 pr-12">
                            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-md border-2 border-[#0A0A0A] bg-[#FACC15] font-display text-lg text-[#0A0A0A] shadow-brutal-sm" aria-hidden="true">★</span>
                            <div class="min-w-0">
                                <h2 id="guest-detail-title" class="font-display text-2xl uppercase leading-tight tracking-tight text-[#0A0A0A] sm:text-3xl" x-text="activeGuest?.name"></h2>
                                <p class="mt-2 text-xs font-extrabold uppercase tracking-[0.12em] text-[#EC4899]" x-text="activeGuest?.role"></p>
                                <p class="mt-1 text-[11px] font-extrabold uppercase leading-5 tracking-[0.1em] text-[#737373]" x-text="activeGuest?.known_for ? 'Best Known For ' + activeGuest.known_for : ''"></p>
                            </div>
                        </div>
                        <button
                            type="button"
                            data-guest-modal-close
                            @click="closeGuest()"
                            class="absolute right-4 top-4 grid h-10 w-10 cursor-pointer place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-xl font-bold text-[#0A0A0A] shadow-brutal-xs transition-all duration-150 hover:bg-[#F472B6]"
                            aria-label="Tutup detail bintang tamu"
                        >
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                </header>

                <div class="max-h-[calc(100vh-9rem)] overflow-y-auto overscroll-contain px-5 py-6 sm:px-7 sm:py-7">
                    <section class="rounded-xl border-2 border-[#0A0A0A] bg-[#EEF0FF] p-5 shadow-brutal-sm sm:p-6">
                        <span class="sticker bg-[#FB923C]">Bio Singkat</span>
                        <p class="mt-4 text-sm font-medium leading-6 text-[#404040] sm:text-base sm:leading-7" x-text="activeGuest?.bio"></p>
                    </section>

                    <section class="mt-6 rounded-xl border-2 border-[#0A0A0A] bg-white p-5 shadow-brutal-sm sm:p-6">
                        <span class="sticker bg-[#14B8A6]">Jadwal Sesi Panggung</span>
                        <ol class="mt-4 space-y-3">
                            <template x-for="session in (activeGuest?.sessions ?? [])" :key="session.time + '|' + session.title">
                                <li class="flex gap-3">
                                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded-sm border-2 border-[#0A0A0A] bg-[#EC4899] text-[10px] font-extrabold text-white">★</span>
                                    <div>
                                        <p class="text-sm font-extrabold text-[#0A0A0A]" x-text="session.title"></p>
                                        <p class="mt-1 text-[11px] font-extrabold uppercase tracking-[0.12em] text-[#737373]">
                                            <span x-text="session.time"></span>
                                            <span aria-hidden="true"> · </span>
                                            <span x-text="session.stage"></span>
                                        </p>
                                    </div>
                                </li>
                            </template>
                        </ol>
                    </section>

                    <section class="mt-6 rounded-xl border-2 border-[#0A0A0A] bg-[#26143D] p-5 text-white shadow-brutal-sm sm:p-6">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <span class="sticker bg-[#FACC15]">Aktivitas Tamu</span>
                            <span class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#A78BFA]" x-text="activeGuest?.event?.date"></span>
                        </div>
                        <div class="mt-5 grid gap-3 sm:grid-cols-3">
                            <template x-for="activity in (activeGuest?.activities ?? [])" :key="activity.label">
                                <div class="rounded-md border-2 border-[#0A0A0A] bg-white p-4 shadow-brutal-xs">
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#737373]" x-text="activity.label"></p>
                                    <p class="mt-2 text-sm font-bold leading-6 text-[#0A0A0A]" x-text="activity.detail"></p>
                                </div>
                            </template>
                        </div>
                    </section>
                </div>

                <footer class="flex flex-col-reverse gap-3 border-t-2 border-[#0A0A0A] bg-white px-5 py-5 sm:flex-row sm:items-center sm:justify-end sm:px-7">
                    <button type="button" @click="closeGuest()" class="btn-secondary cursor-pointer">Tutup</button>
                    <a href="#cek-tiket" @click="closeGuest()" class="btn-secondary">Cek Tiket / Undangan</a>
                    <a href="#guests" @click="closeGuest()" class="btn-primary">
                        Lihat Guest Lain
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </footer>
                </section>
        </div>
    @endunless

    <script type="application/json" id="special-guests-data">{!! json_encode($specialGuests, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
</section>
