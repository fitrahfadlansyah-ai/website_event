<x-app-layout>
    <x-slot name="title">Event</x-slot>

    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="sticker bg-[#FB923C]">Mission Board</span>
            <h1 class="page-title mt-4">Event</h1>
            <p class="page-subtitle">Kelola seluruh event game dalam satu tempat.</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('events.create') }}" class="btn-primary">+ Buat Event</a>
        @endif
    </div>

    <form method="GET" class="card card-body mt-7 grid gap-3 sm:grid-cols-[1fr_200px_auto]" data-skeleton-target="event-list">
        <div>
            <label class="sr-only" for="q">Cari event</label>
            <div class="input-with-icon relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 z-10 grid w-11 place-items-center text-slate-500">
                    <svg class="input-icon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                </span>
                <input id="q" name="q" value="{{ request('q') }}" class="form-input pl-11" placeholder="Cari nama event atau game...">
            </div>
        </div>
        <div>
            <label class="sr-only" for="status">Status</label>
            <select id="status" name="status" class="form-input">
                <option value="">Semua status</option>
                @foreach (\App\Enums\EventStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn-secondary">Filter</button>
    </form>

    <div class="relative mt-5" data-skeleton-region="event-list">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3" data-skeleton-content>
        @forelse ($events as $event)
            @php
                $tones = [
                    'published' => 'bg-[#14B8A6]',
                    'draft' => 'bg-white',
                    'completed' => 'bg-[#FACC15]',
                    'cancelled' => 'bg-[#F472B6]',
                ];
                $tone = $tones[$event->status->value] ?? 'bg-white';
            @endphp
            <article class="card card-interactive flex flex-col overflow-hidden animate-enter" style="--enter-delay: {{ ($loop->index ?? 0) * 70 }}ms">
                <div class="flex items-center justify-between gap-2 border-b-2 border-[#0A0A0A] px-5 py-3 {{ $tone }}">
                    <span class="badge-indigo">{{ $event->game->name }}</span>
                    <span @class([
                        'badge-emerald' => $event->status->value === 'published',
                        'badge-slate' => $event->status->value === 'draft',
                        'badge-amber' => $event->status->value === 'completed',
                        'badge-rose' => $event->status->value === 'cancelled',
                    ])>{{ $event->status->label() }}</span>
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <h2 class="font-display text-lg uppercase leading-snug text-slate-950">{{ $event->name }}</h2>
                    <p class="mt-2 line-clamp-2 text-sm font-medium text-slate-500">{{ $event->description ?: 'Tanpa deskripsi.' }}</p>

                    <dl class="mt-5 space-y-2 text-sm font-medium">
                        <div class="flex items-center gap-2 text-slate-600">
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2z"/></svg>
                            {{ $event->starts_at->format('d M Y, H:i') }}
                        </div>
                        <div class="flex items-center gap-2 text-slate-600">
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            {{ $event->venue ?: 'Lokasi belum ditentukan' }}
                        </div>
                    </dl>

                    <div class="mt-5 grid grid-cols-2 gap-3 border-t-2 border-[#0A0A0A] pt-4 text-center">
                        <div><p class="font-display text-2xl leading-none text-slate-900">{{ $event->attendees_count }}</p><p class="mt-1 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-500">Tamu</p></div>
                        <div><p class="font-display text-2xl leading-none text-slate-900">{{ $event->tickets_count }}</p><p class="mt-1 text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-500">Tiket</p></div>
                    </div>

                    <a href="{{ route('events.show', $event) }}" class="btn-secondary mt-5 w-full">Kelola Event</a>
                </div>
            </article>
        @empty
            <div class="card col-span-full px-6 py-16 text-center">
                <p class="font-extrabold text-slate-700">Event tidak ditemukan.</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Coba ubah kata kunci atau filter status.</p>
            </div>
        @endforelse
        </div>

        <div class="absolute inset-0 z-10 hidden rounded-xl bg-white p-4" data-skeleton aria-hidden="true">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @for ($skeletonCard = 0; $skeletonCard < 6; $skeletonCard++)
                    <x-skeleton type="card" />
                @endfor
            </div>
        </div>
    </div>

    <div class="mt-6">{{ $events->links() }}</div>
</x-app-layout>
