<x-app-layout>
    <x-slot name="title">Buat Event</x-slot>

    <div class="mb-7">
        <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1 text-xs font-extrabold uppercase tracking-wider text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">← Kembali ke daftar event</a>
        <h1 class="page-title mt-3">Buat Event Baru</h1>
        <p class="page-subtitle">Tentukan game, jadwal, lokasi, dan status publikasi event.</p>
    </div>

    <form method="POST" action="{{ route('events.store') }}">
        @csrf
        @include('events.partials.form')
    </form>
</x-app-layout>
