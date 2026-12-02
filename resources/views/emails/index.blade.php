<x-app-layout>
    <x-slot name="title">Status Email {{ $event->name }}</x-slot>

    <div class="mb-7">
        <a href="{{ route('events.show', $event) }}" class="inline-flex items-center gap-1 text-xs font-extrabold uppercase tracking-wider text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">← {{ $event->name }}</a>
        <h1 class="page-title mt-3">Status Pengiriman Email</h1>
        <p class="page-subtitle">Pantau antrean, hasil pengiriman, percobaan, dan error email tiket.</p>
    </div>

    <div class="table-wrap">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Penerima</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th>Percobaan</th>
                        <th>Diantrekan</th>
                        <th>Terkirim</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($deliveries as $delivery)
                        <tr>
                            <td>
                                <p class="font-extrabold text-slate-900">{{ $delivery->ticket->attendee->name }}</p>
                                <p class="text-xs font-medium text-slate-500">{{ $delivery->recipient }}</p>
                                @if ($delivery->provider_message_id)
                                    <p class="mt-1 text-xs font-medium text-slate-400">Provider ID: {{ $delivery->provider_message_id }}</p>
                                @endif
                                @if ($delivery->error_message)
                                    <p class="mt-1 max-w-md text-xs font-bold text-rose-600">{{ $delivery->error_message }}</p>
                                @endif
                            </td>
                            <td><span class="badge-slate">{{ $delivery->kind === 'resend' ? 'Kirim ulang' : 'Tiket' }}</span></td>
                            <td>
                                <span @class([
                                    'badge-amber' => $delivery->status->value === 'queued',
                                    'badge-emerald' => $delivery->status->value === 'sent',
                                    'badge-rose' => $delivery->status->value === 'failed',
                                ])>{{ $delivery->status->label() }}</span>
                            </td>
                            <td class="font-bold">{{ $delivery->attempts }}</td>
                            <td class="text-xs font-medium">{{ $delivery->queued_at->format('d M Y H:i:s') }}</td>
                            <td class="text-xs font-medium">{{ $delivery->sent_at?->format('d M Y H:i:s') ?? '—' }}</td>
                            <td class="text-right">
                                @if ($delivery->ticket->status->value !== 'revoked')
                                    <form method="POST" action="{{ route('tickets.email', $delivery->ticket->token) }}">
                                        @csrf
                                        <button class="text-xs font-extrabold uppercase tracking-wide text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">Kirim Ulang</button>
                                    </form>
                                @else
                                    <span class="text-xs font-medium text-slate-400">Tiket dicabut</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-14 text-center font-medium text-slate-500">Belum ada email tiket untuk event ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $deliveries->links() }}</div>
</x-app-layout>
