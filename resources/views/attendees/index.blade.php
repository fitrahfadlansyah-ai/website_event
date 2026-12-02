<x-app-layout>
    <x-slot name="title">Tamu {{ $event->name }}</x-slot>

    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a href="{{ route('events.show', $event) }}" class="inline-flex items-center gap-1 text-xs font-extrabold uppercase tracking-wider text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">← {{ $event->name }}</a>
            <h1 class="page-title mt-3">Tamu & Tiket</h1>
            <p class="page-subtitle">{{ $event->attendees_count }} tamu terdaftar pada {{ $event->game->name }}.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('imports.create', $event) }}" class="btn-secondary">Import CSV</a>
                <form method="POST" action="{{ route('tickets.email-all', $event) }}">
                    @csrf
                    <button class="btn-accent">Kirim Email Semua</button>
                </form>
            @endif
            <a href="{{ route('attendees.create', $event) }}" class="btn-primary">+ Tambah Tamu</a>
        </div>
    </div>

    <form method="GET" class="card card-body mt-7 grid gap-3 sm:grid-cols-[1fr_210px_auto]" data-skeleton-target="attendee-table">
        <div>
            <label class="sr-only" for="q">Cari tamu</label>
            <div class="input-with-icon relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 z-10 grid w-11 place-items-center text-slate-500">
                    <svg class="input-icon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                </span>
                <input id="q" name="q" value="{{ request('q') }}" class="form-input pl-11" placeholder="Cari nama, email, atau gamer tag...">
            </div>
        </div>
        <div>
            <label class="sr-only" for="status">Status tiket</label>
            <select id="status" name="status" class="form-input">
                <option value="">Semua status tiket</option>
                @foreach (\App\Enums\TicketStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn-secondary">Filter</button>
    </form>

    <div class="table-wrap relative mt-5" data-skeleton-region="attendee-table">
        <div class="skeleton-overlay hidden" data-skeleton aria-hidden="true">
            <div class="space-y-4">
                <x-skeleton type="line-short" />
                @for ($skeletonRow = 0; $skeletonRow < 6; $skeletonRow++)
                    <x-skeleton type="table-row" />
                @endfor
            </div>
        </div>
        <div class="overflow-x-auto" data-skeleton-content>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tamu</th>
                        <th>Kontak</th>
                        <th>Asal</th>
                        <th>Status Tiket</th>
                        <th>Check-in</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendees as $attendee)
                        <tr>
                            <td>
                                <p class="font-extrabold text-slate-900">{{ $attendee->name }}</p>
                                <p class="text-xs font-medium text-slate-500">{{ $attendee->gamer_tag ?: 'Tanpa gamer tag' }}</p>
                            </td>
                            <td>
                                <p class="font-bold text-slate-700">{{ $attendee->email }}</p>
                                <p class="text-xs font-medium text-slate-500">{{ $attendee->phone ?: 'Tanpa telepon' }}</p>
                            </td>
                            <td><span class="badge-slate">{{ $attendee->source->label() }}</span></td>
                            <td>
                                @if ($attendee->ticket)
                                    <span @class([
                                        'badge-emerald' => $attendee->ticket->status->value === 'active',
                                        'badge-indigo' => $attendee->ticket->status->value === 'checked_in',
                                        'badge-rose' => $attendee->ticket->status->value === 'revoked',
                                    ])>{{ $attendee->ticket->status->label() }}</span>
                                @else
                                    <span class="badge-rose">Tiket hilang</span>
                                @endif
                            </td>
                            <td class="text-xs font-medium">{{ $attendee->ticket?->checked_in_at?->format('d M Y H:i') ?? '—' }}</td>
                            <td>
                                <div class="flex justify-end gap-3">
                                    @if ($attendee->ticket)
                                        <a href="{{ route('tickets.show', $attendee->ticket->token) }}" class="text-xs font-extrabold uppercase tracking-wide text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">Tiket</a>
                                    @endif
                                    <a href="{{ route('attendees.edit', [$event, $attendee]) }}" class="text-xs font-extrabold uppercase tracking-wide text-slate-600 hover:text-slate-900">Edit</a>
                                    @if (auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('attendees.destroy', [$event, $attendee]) }}" onsubmit="return confirm('Hapus tamu beserta tiketnya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-xs font-extrabold uppercase tracking-wide text-rose-600 hover:text-rose-800">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-14 text-center font-medium text-slate-500">Belum ada tamu yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $attendees->links() }}</div>
</x-app-layout>
