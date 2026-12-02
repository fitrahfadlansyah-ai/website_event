<x-app-layout>
    <x-slot name="title">Laporan</x-slot>

    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="sticker bg-[#6366F1] text-white">Statistik</span>
            <h1 class="page-title mt-4">Laporan & Statistik</h1>
            <p class="page-subtitle">Ringkasan jumlah tamu, tiket, check-in, dan pencabutan per event.</p>
        </div>
        <a href="{{ route('reports.export', request()->query()) }}" class="btn-secondary">Unduh Laporan CSV</a>
    </div>

    <form method="GET" class="card card-body mt-7 flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label class="form-label" for="event_id">Event</label>
            <select id="event_id" name="event_id" class="form-input">
                <option value="">Semua event</option>
                @foreach ($eventOptions as $eventOption)
                    <option value="{{ $eventOption->id }}" @selected((int) request('event_id') === $eventOption->id)>{{ $eventOption->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn-secondary">Terapkan Filter</button>
        @if (request()->integer('event_id'))
            <a href="{{ route('reports.index') }}" class="btn-secondary">Reset</a>
        @endif
    </form>

    <div class="mt-7 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Tamu', $totals['attendees'], 'bg-[#FACC15]'],
            ['Tiket', $totals['tickets'], 'bg-[#F472B6]'],
            ['Check-in', $totals['checked_in'], 'bg-[#14B8A6]'],
            ['Dicabut', $totals['revoked'], 'bg-[#FB923C]'],
        ] as [$label, $value, $color])
            <div class="card card-body card-interactive animate-enter" style="--enter-delay: {{ $loop->index * 70 }}ms">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-500">{{ $label }}</p>
                <p class="mt-2 font-display text-4xl leading-none text-[#0A0A0A]">{{ number_format($value) }}</p>
                <span class="mt-4 inline-block h-2 w-16 rounded-sm border-2 border-[#0A0A0A] {{ $color }}"></span>
            </div>
        @endforeach
    </div>

    <div class="table-wrap mt-6">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead><tr><th>Event</th><th>Waktu</th><th>Tamu</th><th>Tiket</th><th>Check-in</th><th>Dicabut</th><th>Kehadiran</th></tr></thead>
                <tbody>
                    @forelse ($events as $event)
                        @php
                            $attendance = $event->tickets_count > 0 ? round(($event->checked_in_tickets_count / $event->tickets_count) * 100) : 0;
                        @endphp
                        <tr>
                            <td><a href="{{ route('events.show', $event) }}" class="font-extrabold text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">{{ $event->name }}</a><p class="text-xs font-medium text-slate-500">{{ $event->game->name }}</p></td>
                            <td class="font-medium">{{ $event->starts_at->format('d M Y H:i') }}</td>
                            <td class="font-extrabold">{{ $event->attendees_count }}</td>
                            <td class="font-medium">{{ $event->tickets_count }}</td>
                            <td class="font-extrabold text-slate-900">{{ $event->checked_in_tickets_count }}</td>
                            <td class="font-extrabold text-rose-600">{{ $event->revoked_tickets_count }}</td>
                            <td>
                                <div class="flex items-center gap-2"><div class="h-4 w-24 overflow-hidden rounded-sm border-2 border-[#0A0A0A] bg-white"><div class="h-full bg-[#14B8A6]" style="width: {{ $attendance }}%"></div></div><span class="text-xs font-extrabold">{{ $attendance }}%</span></div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-14 text-center font-medium text-slate-500">Belum ada data laporan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
