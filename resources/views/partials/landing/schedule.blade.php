@php
    /**
     * Jadwal (schedule) content.
     *
     * Shared by the dedicated /jadwal page. Mirrors the visual structure of the
     * Rundown reference: dark purple dotted header, Neo-Brutalist title box,
     * operational summary card and a two column Day 1 / Day 2 timetable.
     *
     * @var array<int, array<string, mixed>>  $scheduleDays
     * @var array<string, mixed>              $scheduleEvent
     * @var array<string, mixed>              $scheduleSummary
     * @var string|null                       $schedulePoster
     */
    $scheduleDays = $scheduleDays ?? [];
    $scheduleEvent = $scheduleEvent ?? [];
    $scheduleSummary = $scheduleSummary ?? [];
    $schedulePoster = $schedulePoster ?? null;
@endphp

<!-- ============================ JADWAL HEADER ============================ -->
<section class="schedule-surface border-b-4 border-[#0A0A0A] px-4 py-14 sm:px-8 lg:px-12">
    <div class="mx-auto max-w-7xl">
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] lg:items-start">
            <!-- Title block -->
            <div class="page-enter">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="schedule-badge bg-[#14B8A6]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        {{ $scheduleEvent['location'] ?? 'GAME EXPO ARENA - JAKARTA' }}
                    </span>
                    <span class="schedule-badge bg-[#FACC15]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1z"/></svg>
                        {{ $scheduleEvent['date'] ?? '16-17 JAN 2026' }}
                    </span>
                </div>

                <div class="mt-6 inline-block max-w-full border-[3px] border-[#0A0A0A] bg-white px-6 py-5 shadow-brutal sm:px-8 sm:py-6">
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.32em] text-[#EC4899]">{{ $scheduleEvent['name'] ?? 'GAME EXPO' }} {{ $scheduleEvent['edition'] ?? '2026' }}</p>
                    <h1 class="mt-3 font-display text-3xl uppercase leading-[0.92] tracking-[-0.02em] text-[#0A0A0A] sm:text-5xl">
                        JADWAL LENGKAP EVENT
                    </h1>
                    <p class="mt-4 border-t-2 border-[#0A0A0A] pt-3 text-[11px] font-extrabold uppercase tracking-[0.24em] text-[#525252]">
                        Semua Waktu Dalam {{ strtoupper($scheduleEvent['timezone'] ?? 'WIB') }}
                    </p>
                </div>
            </div>

            <!-- Operational summary card -->
            <aside class="border-[3px] border-[#0A0A0A] bg-white shadow-brutal-lg">
                <div class="flex items-center justify-between gap-3 border-b-[3px] border-[#0A0A0A] bg-[#FACC15] px-5 py-3">
                    <h2 class="font-display text-sm uppercase tracking-[0.14em] text-[#0A0A0A]">Ringkasan Jadwal</h2>
                    <span class="grid h-9 w-9 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-[#0A0A0A]" aria-hidden="true">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1z"/><path d="M8 13h3v3H8z"/></svg>
                    </span>
                </div>

                @if ($schedulePoster)
                    <img
                        src="{{ $schedulePoster }}"
                        alt="Poster {{ $scheduleEvent['name'] ?? 'Game Expo' }} {{ $scheduleEvent['edition'] ?? '2026' }}"
                        class="h-44 w-full border-b-[3px] border-[#0A0A0A] object-cover"
                    >
                @endif

                <dl class="divide-y-2 divide-[#0A0A0A]">
                    <div class="flex items-center justify-between gap-4 px-5 py-3">
                        <dt class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#737373]">Durasi Event</dt>
                        <dd class="font-display text-sm uppercase text-[#0A0A0A]">{{ $scheduleSummary['total_days'] ?? 0 }} Hari</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 px-5 py-3">
                        <dt class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#737373]">Jam Operasional</dt>
                        <dd class="font-display text-sm uppercase text-[#0A0A0A]">
                            {{ $scheduleSummary['first_start'] ?? '--.--' }} &ndash; {{ $scheduleSummary['last_end'] ?? '--.--' }} {{ strtoupper($scheduleEvent['timezone'] ?? 'WIB') }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 px-5 py-3">
                        <dt class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#737373]">Total Sesi</dt>
                        <dd class="font-display text-sm uppercase text-[#0A0A0A]">{{ $scheduleSummary['total_sessions'] ?? 0 }} Sesi</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 px-5 py-3">
                        <dt class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#737373]">Cabang Game</dt>
                        <dd class="text-right text-xs font-extrabold uppercase tracking-wide text-[#0A0A0A]">
                            {{ implode(' · ', $scheduleSummary['games'] ?? []) ?: 'Valorant · Mobile Legends · PUBG · CS:GO' }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 px-5 py-3">
                        <dt class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#737373]">Zona Waktu</dt>
                        <dd class="font-display text-sm uppercase text-[#0A0A0A]">{{ strtoupper($scheduleEvent['timezone'] ?? 'WIB') }}</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </div>
</section>

<!-- ============================ JADWAL TIMETABLE ============================ -->
<section class="schedule-surface px-4 py-16 sm:px-8 lg:px-12">
    <div class="mx-auto max-w-7xl">
        <div class="grid gap-12 lg:grid-cols-2 lg:gap-10">
            @foreach ($scheduleDays as $day)
                @php
                    $isDayOne = $day['theme'] !== 'orange';
                    $daySlug = \Illuminate\Support\Str::slug($day['label']);
                @endphp

                <section aria-labelledby="jadwal-{{ $daySlug }}">
                    <!-- Day header -->
                    <header class="schedule-day-header {{ $isDayOne ? 'schedule-day-header--pink' : 'schedule-day-header--orange' }}">
                        <div class="min-w-0">
                            <h2 id="jadwal-{{ $daySlug }}" class="font-display text-2xl uppercase leading-none tracking-tight text-[#0A0A0A] sm:text-3xl">
                                {{ $day['label'] }}
                            </h2>
                            <p class="mt-2 text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#0A0A0A]/70">{{ $day['date'] }}</p>
                        </div>

                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-md border-[3px] border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xs" aria-hidden="true">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1z"/><path d="M8 13h3v3H8z"/></svg>
                        </span>
                    </header>

                    <!-- Session list -->
                    <ol class="mt-8 space-y-5">
                        @foreach ($day['sessions'] as $session)
                            @php
                                $isDashed = $session['variant'] === 'dashed';
                                $chipTone = $isDayOne ? 'bg-[#F472B6]' : 'bg-[#FB923C]';
                            @endphp

                            <li class="flex items-stretch gap-3 sm:gap-4">
                                <!-- Time block -->
                                <div class="schedule-time">
                                    <span class="font-display text-lg leading-none text-white">{{ $session['start'] }}</span>
                                    <span class="mt-1.5 text-[9px] font-extrabold uppercase tracking-[0.12em] text-[#A78BFA]">s/d {{ $session['end'] }}</span>
                                </div>

                                <!-- Session card -->
                                <div class="schedule-card {{ $isDashed ? 'schedule-card--dashed' : ($isDayOne ? 'schedule-card--day1' : 'schedule-card--day2') }}">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <h3 class="font-display text-sm uppercase leading-tight tracking-tight {{ $isDashed ? 'text-[#0A0A0A]' : 'text-white' }} sm:text-base">
                                            {{ $session['title'] }}
                                        </h3>
                                        <span class="shrink-0 rounded-sm border-2 border-[#0A0A0A] {{ $isDashed ? 'bg-[#FACC15]' : 'bg-white' }} px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-[0.12em] text-[#0A0A0A]">
                                            {{ $session['duration'] }}
                                        </span>
                                    </div>

                                    <p class="mt-2 text-[11px] font-medium leading-5 {{ $isDashed ? 'text-[#525252]' : 'text-white/80' }} sm:text-xs">
                                        {{ $session['detail'] }}
                                    </p>

                                    @if ($session['branch'] !== '')
                                        <span class="mt-3 inline-flex items-center rounded-sm border-2 border-[#0A0A0A] {{ $chipTone }} px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-[0.14em] text-[#0A0A0A]">
                                            {{ $session['branch'] }}
                                        </span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endforeach
        </div>

        <p class="mt-14 text-center text-[10px] font-extrabold uppercase tracking-[0.24em] text-[#A78BFA]">
            Jadwal dapat berubah sewaktu-waktu.
        </p>
    </div>
</section>
