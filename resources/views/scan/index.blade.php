<x-app-layout>
    <x-slot name="title">Scan Tiket</x-slot>

    <div class="mb-7">
        <span class="sticker bg-[#14B8A6] text-[#0A0A0A]">Staff Station</span>
        <h1 class="page-title mt-4">Scan Tiket</h1>
        <p class="page-subtitle">Pindai QR melalui kamera HP atau masukkan token tiket secara manual.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-5">
        <div class="lg:col-span-3">
            <section id="qr-scanner" data-check-in-url="{{ route('scan.check-in') }}" class="card overflow-hidden">
                <div class="border-b-2 border-[#0A0A0A] bg-[#26143D] px-5 py-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="font-display text-sm uppercase tracking-[0.14em] text-white">Kamera pemindai</h2>
                            <p class="mt-1 text-xs font-medium text-[#A78BFA]">Gunakan kamera belakang untuk hasil terbaik.</p>
                        </div>
                        <div>
                            <label class="sr-only" for="scan-event">Event</label>
                            <select id="scan-event" class="form-input min-w-56">
                                <option value="">Semua event</option>
                                @foreach ($events as $scanEvent)
                                    <option value="{{ $scanEvent->id }}">{{ $scanEvent->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-[#FACC15] p-4 sm:p-6">
                    <div class="relative">
                        <div id="qr-reader" class="mx-auto min-h-80 overflow-hidden bg-[#0A0A0A]"></div>
                        <div class="scanner-laser" aria-hidden="true"></div>
                        <div id="scanner-placeholder" class="absolute inset-0 z-20 grid min-h-80 place-items-center rounded-lg bg-[#0A0A0A] px-6 text-center">
                            <div>
                                <span class="mx-auto grid h-16 w-16 place-items-center rounded-md border-2 border-[#0A0A0A] bg-[#FACC15] text-[#0A0A0A] shadow-brutal-sm">
                                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7V4h3M17 4h3v3M20 17v3h-3M7 20H4v-3M7 8h10v8H7z"/></svg>
                                </span>
                                <p class="mt-4 font-display text-sm uppercase tracking-[0.14em] text-white">Kamera belum aktif</p>
                                <p class="mt-1 text-xs font-medium text-[#D4D4D4]">Izinkan akses kamera saat diminta.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap justify-center gap-3 border-t-2 border-[#0A0A0A] bg-white p-4">
                    <button id="start-camera" type="button" class="btn-primary">Mulai Scan</button>
                    <button id="stop-camera" type="button" class="btn-secondary hidden">Matikan Kamera</button>
                    <button id="next-scan" type="button" class="btn-success hidden">Scan Tiket Berikutnya</button>
                </div>
            </section>

            <div class="mt-5 rounded-md border-2 border-[#0A0A0A] bg-[#EEF0FF] px-4 py-3 text-xs font-medium leading-5 text-[#404040] shadow-brutal-xs">
                Di produksi, kamera browser hanya dapat diakses melalui <strong>HTTPS</strong>. Di localhost, kamera dapat digunakan pada browser yang mendukung <code>getUserMedia</code>.
            </div>
        </div>

        <div class="space-y-6 lg:col-span-2">
            <section class="card card-body">
                <span class="sticker bg-[#FB923C]">Input Manual</span>
                <h2 class="mt-4 font-display text-lg uppercase text-[#0A0A0A]">Tempel token tiket</h2>
                <p class="mt-2 text-sm font-medium text-[#525252]">Tempel token atau URL tiket yang diterima.</p>
                <form id="manual-checkin" class="mt-4 space-y-3">
                    <div>
                        <label class="sr-only" for="manual-token">Token tiket</label>
                        <input id="manual-token" name="token" class="form-input" placeholder="Token atau URL tiket" required autocomplete="off" autocapitalize="none" spellcheck="false">
                    </div>
                    <button class="btn-primary w-full py-3">Periksa Tiket</button>
                </form>
            </section>

            <section id="scan-result" class="card overflow-hidden hidden" aria-live="polite">
                <div id="result-banner" class="px-5 py-4"></div>
                <div id="result-body" class="border-t-2 border-[#0A0A0A] px-5 py-5"></div>
            </section>

            <section class="card card-body">
                <span class="sticker bg-[#F472B6]">Aturan Check-in</span>
                <h2 class="mt-4 font-display text-lg uppercase text-[#0A0A0A]">Yang Perlu Diketahui</h2>
                <ul class="mt-4 space-y-3 text-sm font-medium text-[#404040]">
                    <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-sm border-2 border-[#0A0A0A] bg-[#22C55E] text-[10px] font-extrabold text-white">✓</span> Tiket aktif dapat digunakan satu kali.</li>
                    <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-sm border-2 border-[#0A0A0A] bg-[#EF4444] text-[10px] font-extrabold text-white">×</span> Tiket yang sudah digunakan ditolak dan menampilkan waktu check-in.</li>
                    <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-sm border-2 border-[#0A0A0A] bg-[#EF4444] text-[10px] font-extrabold text-white">×</span> Tiket dari event lain ditolak bila event dipilih.</li>
                    <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-sm border-2 border-[#0A0A0A] bg-[#FACC15] text-[10px] font-extrabold text-[#0A0A0A]">•</span> Admin dapat membuka kembali check-in dari halaman tiket.</li>
                </ul>
            </section>
        </div>
    </div>
</x-app-layout>
