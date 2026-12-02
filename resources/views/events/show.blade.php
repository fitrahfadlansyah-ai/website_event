<x-app-layout>
    <x-slot name="title">{{ $event->name }}</x-slot>

    <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1 text-xs font-extrabold uppercase tracking-wider text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">← Semua event</a>
            <div class="mt-3 flex flex-wrap items-center gap-2">
                <span class="badge-indigo">{{ $event->game->name }}</span>
                <span @class([
                    'badge-emerald' => $event->status->value === 'published',
                    'badge-slate' => $event->status->value === 'draft',
                    'badge-amber' => $event->status->value === 'completed',
                    'badge-rose' => $event->status->value === 'cancelled',
                ])>{{ $event->status->label() }}</span>
            </div>
            <h1 class="page-title mt-3">{{ $event->name }}</h1>
            <p class="page-subtitle">{{ $event->starts_at->format('d M Y, H:i') }} — {{ $event->ends_at->format('d M Y, H:i') }}</p>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('events.edit', $event) }}" class="btn-secondary">Edit Event</a>
                <a href="{{ route('imports.create', $event) }}" class="btn-secondary">Import CSV</a>
                <a href="{{ route('emails.index', $event) }}" class="btn-secondary">Status Email</a>
                <form method="POST" action="{{ route('tickets.email-all', $event) }}">
                    @csrf
                    <button class="btn-accent">Kirim Email Massal</button>
                </form>
            </div>
        @endif
    </div>

    <div class="mt-7 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Total Tamu', $event->attendees_count, 'bg-[#FACC15]'],
            ['Tiket', $event->tickets_count, 'bg-[#F472B6]'],
            ['Kapasitas', $event->capacity ?: '∞', 'bg-[#FB923C]'],
            ['Lokasi', $event->venue ?: '—', 'bg-[#14B8A6]'],
        ] as [$label, $value, $color])
            <div class="card card-body card-interactive animate-enter" style="--enter-delay: {{ $loop->index * 70 }}ms">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">{{ $label }}</p>
                <p class="mt-2 truncate rounded-md border-2 border-[#0A0A0A] px-3 py-2 font-display text-xl uppercase leading-none text-[#0A0A0A] shadow-brutal-xs {{ $color }}">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="card overflow-hidden xl:col-span-2">
            <div class="flex flex-col gap-3 border-b-2 border-[#0A0A0A] bg-[#26143D] px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="font-display text-sm uppercase tracking-[0.14em] text-white">Tamu & tiket</h2>
                    <p class="mt-1 text-xs font-medium text-[#A78BFA]">Data tamu terbaru pada event ini</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('attendees.create', $event) }}" class="btn-primary">+ Tamu</a>
                    <a href="{{ route('attendees.index', $event) }}" class="btn-secondary">Lihat semua</a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead><tr><th>Tamu</th><th>Email</th><th>Status Tiket</th><th class="text-right">Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($recentAttendees as $attendee)
                            <tr>
                                <td>
                                    <p class="font-extrabold text-slate-900">{{ $attendee->name }}</p>
                                    <p class="text-xs font-medium text-slate-500">{{ $attendee->gamer_tag ?: 'Tanpa gamer tag' }}</p>
                                </td>
                                <td class="font-medium">{{ $attendee->email }}</td>
                                <td>
                                    @if ($attendee->ticket)
                                        <span @class([
                                            'badge-emerald' => $attendee->ticket->status->value === 'active',
                                            'badge-indigo' => $attendee->ticket->status->value === 'checked_in',
                                            'badge-rose' => $attendee->ticket->status->value === 'revoked',
                                        ])>{{ $attendee->ticket->status->label() }}</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('tickets.show', $attendee->ticket->token) }}" class="text-xs font-extrabold uppercase tracking-wide text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">Buka tiket</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-12 text-center font-medium text-slate-500">Belum ada tamu pada event ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="card card-body h-fit">
            <span class="sticker bg-[#6366F1] text-white">Info Event</span>
            <h2 class="mt-4 font-display text-lg uppercase text-[#0A0A0A]">Informasi event</h2>
            <dl class="mt-4 space-y-4 text-sm">
                <div><dt class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Lokasi</dt><dd class="mt-1 font-bold text-slate-700">{{ $event->venue ?: 'Belum ditentukan' }}</dd></div>
                <div><dt class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Batas pendaftaran</dt><dd class="mt-1 font-bold text-slate-700">{{ $event->registration_deadline?->format('d M Y, H:i') ?? 'Tidak dibatasi' }}</dd></div>
                <div><dt class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Dibuat oleh</dt><dd class="mt-1 font-bold text-slate-700">{{ $event->creator?->name ?? 'Sistem' }}</dd></div>
            </dl>
            @if ($event->description)
                <div class="mt-5 border-t-2 border-[#0A0A0A] pt-5">
                    <p class="text-sm font-medium leading-6 text-slate-600">{{ $event->description }}</p>
                </div>
            @endif
            @if (auth()->user()->isAdmin() && $event->attendees_count === 0)
                <form method="POST" action="{{ route('events.destroy', $event) }}" class="mt-6 border-t-2 border-[#0A0A0A] pt-5" onsubmit="return confirm('Hapus event ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn-danger w-full">Hapus Event</button>
                </form>
            @endif
        </aside>
    </div>
</x-app-layout>
