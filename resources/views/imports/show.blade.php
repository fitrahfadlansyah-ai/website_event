<x-app-layout>
    <x-slot name="title">Hasil Import CSV</x-slot>

    <div class="mb-7">
        <a href="{{ route('imports.create', $event) }}" class="inline-flex items-center gap-1 text-xs font-extrabold uppercase tracking-wider text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">← Import CSV</a>
        <h1 class="page-title mt-3">Hasil Import</h1>
        <p class="page-subtitle">{{ $batch->original_filename }} · {{ $batch->created_at->format('d M Y H:i') }}</p>
    </div>

    <div class="grid gap-5 sm:grid-cols-3">
        <div class="card card-body card-interactive animate-enter"><p class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-500">Total baris</p><p class="mt-2 font-display text-4xl leading-none text-[#0A0A0A]">{{ $batch->total_rows }}</p></div>
        <div class="card card-body card-interactive animate-enter" style="--enter-delay: 70ms"><p class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-500">Berhasil</p><p class="mt-2 font-display text-4xl leading-none text-emerald-600">{{ $batch->successful_rows }}</p></div>
        <div class="card card-body card-interactive animate-enter" style="--enter-delay: 140ms"><p class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-500">Gagal</p><p class="mt-2 font-display text-4xl leading-none text-rose-600">{{ $batch->failed_rows }}</p></div>
    </div>

    @if ($batch->failed_rows > 0)
        <section class="mt-6">
            <div class="mb-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-display text-lg uppercase text-slate-900">Laporan error</h2>
                    <p class="text-sm font-medium text-slate-500">Perbaiki data pada baris yang Tertera, lalu import ulang.</p>
                </div>
                <a href="{{ route('imports.errors', [$event, $batch]) }}" class="btn-secondary">Unduh Laporan CSV</a>
            </div>
            <div class="table-wrap">
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead><tr><th>Baris</th><th>Kolom</th><th>Nilai</th><th>Pesan</th></tr></thead>
                        <tbody>
                            @foreach ($batch->errors ?? [] as $error)
                                <tr>
                                    <td class="font-extrabold">{{ $error['row'] ?? '—' }}</td>
                                    <td><span class="badge-slate">{{ $error['column'] ?? '—' }}</span></td>
                                    <td class="font-medium">{{ $error['value'] ?? '—' }}</td>
                                    <td class="font-bold text-rose-600">{{ $error['message'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @else
        <div class="card mt-6 px-6 py-12 text-center">
            <span class="mx-auto grid h-14 w-14 place-items-center rounded-md border-2 border-[#0A0A0A] bg-[#14B8A6] text-[#0A0A0A] shadow-brutal-sm">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6L9 17l-5-5"/></svg>
            </span>
            <h2 class="mt-4 font-display text-lg uppercase text-slate-900">Semua data berhasil diimpor</h2>
            <p class="mt-1 text-sm font-medium text-slate-500">Tidak ada baris yang gagal pada file ini.</p>
        </div>
    @endif
</x-app-layout>
