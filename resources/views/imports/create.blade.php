<x-app-layout>
    <x-slot name="title">Import CSV</x-slot>

    <div class="mb-7">
        <a href="{{ route('events.show', $event) }}" class="inline-flex items-center gap-1 text-xs font-extrabold uppercase tracking-wider text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">← {{ $event->name }}</a>
        <h1 class="page-title mt-3">Import Tamu CSV</h1>
        <p class="page-subtitle">Setiap baris divalidasi sendiri. Baris bermasalah dapat diperbaiki dan diunduh sebagai laporan.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card card-body lg:col-span-2">
            <form method="POST" action="{{ route('imports.store', $event) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div>
                    <label class="form-label" for="file">File CSV</label>
                    <input id="file" type="file" name="file" accept=".csv,text/csv" class="block w-full rounded-md border-2 border-[#0A0A0A] bg-white text-sm font-medium text-slate-700 file:mr-4 file:border-0 file:bg-[#FACC15] file:px-4 file:py-3 file:text-xs file:font-extrabold file:uppercase file:tracking-wider file:text-[#0A0A0A]" required>
                    @error('file') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <label class="flex items-start gap-3 rounded-md border-2 border-[#0A0A0A] bg-[#EEF0FF] p-4 shadow-brutal-xs">
                    <input type="checkbox" name="send_email" value="1" class="mt-0.5 rounded-sm border-2 border-[#0A0A0A] text-[#0A0A0A] focus:ring-[#0A0A0A]">
                    <span>
                        <span class="block text-sm font-extrabold text-slate-800">Kirim email tiket untuk semua tamu valid</span>
                        <span class="mt-0.5 block text-xs font-medium text-slate-500">Email diproses melalui antrean database.</span>
                    </span>
                </label>

                <button class="btn-primary">Proses Import</button>
            </form>
        </div>

        <aside class="card card-body h-fit">
            <span class="sticker bg-[#FB923C]">Panduan</span>
            <h2 class="mt-4 font-display text-lg uppercase text-[#0A0A0A]">Format CSV</h2>
            <p class="mt-2 text-sm font-medium text-[#525252]">Gunakan header berikut, satu tamu per baris:</p>
            <pre class="mt-4 overflow-x-auto rounded-md border-2 border-[#0A0A0A] bg-[#26143D] p-4 text-xs font-bold text-[#14B8A6] shadow-brutal-xs">name,email,phone,gamer_tag
Budi,budi@example.com,08123456789,BudiFPS
Sari,sari@example.com,,SariGG</pre>
            <ul class="mt-4 space-y-2 text-sm font-medium text-slate-600">
                <li>• <strong>name</strong> dan <strong>email</strong> wajib diisi.</li>
                <li>• <strong>phone</strong> dan <strong>gamer_tag</strong> boleh kosong.</li>
                <li>• Email duplikat dalam file atau event akan dilaporkan.</li>
                <li>• Maksimal ukuran file 5 MB.</li>
            </ul>
        </aside>
    </div>

    @if ($batches->isNotEmpty())
        <section class="mt-6">
            <h2 class="font-display text-lg uppercase text-slate-900">Riwayat import</h2>
            <div class="table-wrap mt-3">
                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead><tr><th>File</th><th>Waktu</th><th>Total</th><th>Berhasil</th><th>Gagal</th><th class="text-right">Aksi</th></tr></thead>
                        <tbody>
                            @foreach ($batches as $batch)
                                <tr>
                                    <td class="font-bold">{{ $batch->original_filename }}</td>
                                    <td class="font-medium">{{ $batch->created_at->format('d M Y H:i') }}</td>
                                    <td class="font-bold">{{ $batch->total_rows }}</td>
                                    <td class="font-extrabold text-emerald-600">{{ $batch->successful_rows }}</td>
                                    <td class="font-extrabold text-rose-600">{{ $batch->failed_rows }}</td>
                                    <td class="text-right"><a href="{{ route('imports.show', [$event, $batch]) }}" class="text-xs font-extrabold uppercase tracking-wide text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">Detail</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endif
</x-app-layout>
