<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="sticker bg-[#FACC15] text-[#0A0A0A]">Command Center</span>
            <h1 class="page-title mt-4">Halo, {{ auth()->user()->name }} 👋</h1>
            <p class="page-subtitle">Ringkasan event, tiket, dan aktivitas check-in terbaru.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('scan.index') }}" class="btn-primary">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 7V4h3M17 4h3v3M20 17v3h-3M7 20H4v-3M7 8h10v8H7z"/></svg>
                Scan Tiket
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('events.create') }}" class="btn-secondary">+ Event Baru</a>
            @endif
        </div>
    </div>

    <div class="relative mt-7" data-skeleton-region="dashboard-stats">
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4" data-skeleton-content>
            @foreach ([
                ['Event', $stats['events'], 'bg-[#FACC15]'],
                ['Total Tamu', $stats['attendees'], 'bg-[#F472B6]'],
                ['Tiket Aktif', $stats['active_tickets'], 'bg-[#FB923C]'],
                ['Sudah Check-in', $stats['checked_in'], 'bg-[#14B8A6]'],
            ] as [$label, $value, $color])
                <div class="card card-body card-interactive animate-enter" style="--enter-delay: {{ $loop->index * 70 }}ms">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#525252]">{{ $label }}</p>
                        <span class="grid h-9 w-9 place-items-center rounded-md border-2 border-[#0A0A0A] font-display text-sm text-[#0A0A0A] shadow-brutal-xs {{ $color }}">{{ $value }}</span>
                    </div>
                    <p class="mt-4 font-display text-4xl leading-none text-slate-950">{{ number_format($value) }}</p>
                </div>
            @endforeach
        </div>

        <div class="absolute inset-0 z-10 hidden rounded-xl bg-white p-4" data-skeleton aria-hidden="true">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @for ($skeletonIndex = 0; $skeletonIndex < 4; $skeletonIndex++)
                    <x-skeleton type="stat" />
                @endfor
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="card card-interactive overflow-hidden xl:col-span-2">
            <div class="flex items-center justify-between border-b-2 border-[#0A0A0A] bg-[#26143D] px-5 py-4 sm:px-6">
                <div>
                    <h2 class="font-display text-sm uppercase tracking-[0.14em] text-white">Event terbaru</h2>
                    <p class="mt-1 text-xs font-medium text-[#A78BFA]">Event yang akan datang dan status terbaru</p>
                </div>
                <a href="{{ route('events.index') }}" class="rounded-md border-2 border-[#0A0A0A] bg-[#FACC15] px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-[#0A0A0A] shadow-brutal-xs">Lihat semua</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($events as $event)
                    <a href="{{ route('events.show', $event) }}" class="flex flex-col gap-3 px-5 py-4 transition hover:bg-[#F1F0FF] sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="truncate font-extrabold text-slate-900">{{ $event->name }}</p>
                                <span class="badge-indigo">{{ $event->game->name }}</span>
                            </div>
                            <p class="mt-1 text-sm font-medium text-slate-500">{{ $event->starts_at->format('d M Y, H:i') }} · {{ $event->venue ?: 'Lokasi belum ditentukan' }}</p>
                        </div>
                        <div class="flex items-center gap-4 text-sm">
                            <span class="text-slate-500"><strong class="text-slate-900">{{ $event->attendees_count }}</strong> tamu</span>
                            <span class="badge-slate">{{ $event->status->label() }}</span>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center text-sm font-medium text-slate-500">Belum ada event. Buat event pertama untuk mulai.</div>
                @endforelse
            </div>
        </section>

        <section class="card card-interactive overflow-hidden">
            <div class="border-b-2 border-[#0A0A0A] bg-[#EC4899] px-5 py-4">
                <h2 class="font-display text-sm uppercase tracking-[0.14em] text-white">Check-in terbaru</h2>
                <p class="mt-1 text-xs font-medium text-white/85">Aktivitas dari petugas di lokasi</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentScans as $scan)
                    <div class="px-5 py-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-extrabold text-slate-900">{{ $scan->ticket->attendee->name }}</p>
                                <p class="mt-1 text-xs font-medium text-slate-500">{{ $scan->ticket->event->name }}</p>
                            </div>
                            <span class="rounded-sm border-2 border-[#0A0A0A] bg-[#14B8A6] px-2 py-0.5 text-[10px] font-extrabold text-[#0A0A0A]">{{ $scan->scanned_at->format('H:i') }}</span>
                        </div>
                        <p class="mt-2 text-xs font-medium text-slate-500">oleh {{ $scan->scanner?->name ?? 'Sistem' }}</p>
                    </div>
                @empty
                    <div class="px-5 py-12 text-center text-sm font-medium text-slate-500">Belum ada aktivitas check-in.</div>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>
