<x-app-layout>
    <x-slot name="title">Tambah Tamu</x-slot>

    <div class="mb-7">
        <a href="{{ route('attendees.index', $event) }}" class="inline-flex items-center gap-1 text-xs font-extrabold uppercase tracking-wider text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">← Kembali ke daftar tamu</a>
        <h1 class="page-title mt-3">Tambah Tamu</h1>
        <p class="page-subtitle">Tiket QR unik dibuat otomatis setelah data tamu disimpan.</p>
    </div>

    @include('attendees.partials.form')
</x-app-layout>
