@php
    $navigation = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h14V10'],
        ['route' => 'events.index', 'label' => 'Event', 'icon' => 'M6 6h15v15H6zM3 9h3M3 13h3M3 17h3M9 3v3M13 3v3M17 3v3'],
        ['route' => 'scan.index', 'label' => 'Scan Tiket', 'icon' => 'M4 7V4h3M17 4h3v3M20 17v3h-3M7 20H4v-3M7 8h10v8H7z'],
    ];
@endphp

<aside class="fixed inset-y-0 left-0 z-40 hidden w-72 flex-col border-r-4 border-[#0A0A0A] bg-[#26143D] lg:flex">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 border-b-2 border-white/15 px-6 py-5">
        <x-brand-mark size="h-12 w-12" />
        <span class="min-w-0">
            <span class="block truncate font-display text-lg uppercase leading-none tracking-tight text-white">{{ config('brand.name') }}</span>
            <span class="mt-1 block text-[9px] font-extrabold uppercase tracking-[0.22em] text-[#A78BFA]">{{ config('brand.tagline') }}</span>
        </span>
    </a>

    <nav class="flex flex-1 flex-col justify-center gap-3 overflow-y-auto px-4 py-6" aria-label="Navigasi utama">
        @foreach ($navigation as $item)
            <a href="{{ route($item['route']) }}" @class([
                'nav-link',
                'is-active' => request()->routeIs($item['route'] === 'events.index' ? 'events.*' : $item['route']),
            ])>
                <svg class="nav-link-icon h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ $item['icon'] }}"/></svg>
                {{ $item['label'] }}
            </a>
        @endforeach

        @if (auth()->user()->isAdmin())
            <a href="{{ route('reports.index') }}" @class([
                'nav-link',
                'is-active' => request()->routeIs('reports.*'),
            ])>
                <svg class="nav-link-icon h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg>
                Laporan
            </a>
            <a href="{{ route('staff.index') }}" @class([
                'nav-link',
                'is-active' => request()->routeIs('staff.*'),
            ])>
                <svg class="nav-link-icon h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Petugas
            </a>
        @endif
    </nav>

    <div class="relative border-t-2 border-white/15 p-4">
        <button type="button" @click="userOpen = !userOpen" class="flex w-full items-center gap-3 rounded-md border-2 border-white/15 bg-white/5 p-2 text-start transition hover:border-[#0A0A0A] hover:bg-[#FACC15]" :aria-expanded="userOpen.toString()" aria-haspopup="true">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-md border-2 border-[#0A0A0A] bg-[#F472B6] text-xs font-extrabold text-[#0A0A0A]">{{ str(auth()->user()->name)->substr(0, 2)->upper() }}</span>
            <span class="min-w-0 flex-1">
                <span class="block truncate text-sm font-bold text-white">{{ auth()->user()->name }}</span>
                <span class="block truncate text-[10px] font-extrabold uppercase tracking-[0.12em] text-[#A78BFA]">{{ auth()->user()->role->label() }}</span>
            </span>
            <svg class="h-4 w-4 text-[#A78BFA]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
        </button>

        <div x-show="userOpen" @click.outside="userOpen = false" class="absolute bottom-[calc(100%-0.5rem)] left-4 right-4 z-50 overflow-hidden rounded-md border-2 border-[#0A0A0A] bg-white py-2 shadow-brutal" style="display: none;">
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm font-bold text-[#0A0A0A] transition hover:bg-[#FACC15]">Profil Saya</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="block w-full px-4 py-2.5 text-start text-sm font-bold text-[#DC2626] transition hover:bg-[#FEE2E2]">Keluar</button>
            </form>
        </div>
    </div>
</aside>

<header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b-4 border-[#0A0A0A] bg-[#FACC15] px-4 lg:hidden">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
        <x-brand-mark size="h-10 w-10" />
        <span class="font-display text-sm uppercase tracking-tight text-[#0A0A0A]">{{ config('brand.name') }}</span>
    </a>

    <button @click="open = true" class="grid h-10 w-10 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xs" aria-label="Buka menu">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
</header>

<div x-show="open" class="fixed inset-0 z-50 lg:hidden" style="display: none;">
    <div class="absolute inset-0 bg-[#26143D]/80 backdrop-blur-sm" @click="open = false"></div>
    <aside class="absolute inset-y-0 left-0 flex w-[min(88vw,21rem)] flex-col border-r-4 border-[#0A0A0A] bg-[#26143D] shadow-brutal-xl">
        <div class="flex items-center justify-between border-b-2 border-white/15 px-5 py-4">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <x-brand-mark size="h-10 w-10" />
                <span class="font-display text-sm uppercase text-white">{{ config('brand.name') }}</span>
            </a>
            <button @click="open = false" class="grid h-10 w-10 place-items-center rounded-md border-2 border-[#0A0A0A] bg-white text-[#0A0A0A] shadow-brutal-xs" aria-label="Tutup menu">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <nav class="flex-1 space-y-3 overflow-y-auto p-4" aria-label="Navigasi seluler">
            @foreach ($navigation as $item)
                <a href="{{ route($item['route']) }}" @click="open = false" @class([
                    'nav-link',
                    'is-active' => request()->routeIs($item['route'] === 'events.index' ? 'events.*' : $item['route']),
                ])>
                    <svg class="nav-link-icon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
            @endforeach

            @if (auth()->user()->isAdmin())
                <a href="{{ route('reports.index') }}" @click="open = false" @class([
                    'nav-link',
                    'is-active' => request()->routeIs('reports.*'),
                ])>
                    <svg class="nav-link-icon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg>
                    Laporan
                </a>
                <a href="{{ route('staff.index') }}" @click="open = false" @class([
                    'nav-link',
                    'is-active' => request()->routeIs('staff.*'),
                ])>
                    <svg class="nav-link-icon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Petugas
                </a>
            @endif
        </nav>

        <div class="border-t-2 border-white/15 p-4">
            <a href="{{ route('profile.edit') }}" @click="open = false" class="flex items-center gap-3 rounded-md border-2 border-white/15 bg-white/5 px-2 py-2 text-sm font-bold text-white hover:border-[#0A0A0A] hover:bg-[#FACC15] hover:text-[#0A0A0A]">
                <span class="grid h-9 w-9 place-items-center rounded-md border-2 border-[#0A0A0A] bg-[#F472B6] text-xs font-extrabold text-[#0A0A0A]">{{ str(auth()->user()->name)->substr(0, 2)->upper() }}</span>
                {{ auth()->user()->name }}
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="mt-3 w-full rounded-md border-2 border-[#0A0A0A] bg-[#EF4444] px-4 py-2.5 text-start text-sm font-extrabold uppercase tracking-wide text-white shadow-brutal-xs">Keluar</button>
            </form>
        </div>
    </aside>
</div>
