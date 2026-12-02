<x-app-layout>
    <x-slot name="title">Edit Event</x-slot>

    <div class="mb-7">
        <a href="{{ route('events.show', $event) }}" class="inline-flex items-center gap-1 text-xs font-extrabold uppercase tracking-wider text-[#0A0A0A] underline decoration-[#0A0A0A] decoration-2 underline-offset-4">← Kembali ke event</a>
        <h1 class="page-title mt-3">Edit {{ $event->name }}</h1>
        <p class="page-subtitle">Perbarui informasi event dan pengaturan publikasinya.</p>
    </div>

    <form method="POST" action="{{ route('events.update', $event) }}">
        @csrf
        @method('PUT')
        @include('events.partials.form')
    </form>
</x-app-layout>
