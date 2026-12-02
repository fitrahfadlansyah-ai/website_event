<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">
    <title>Tiket {{ $event->name }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=archivo-black&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
<div class="min-h-screen bg-[#6366F1] py-10">
    <div class="landing-halftone fixed inset-0 opacity-60"></div>

    <div class="relative mx-auto max-w-lg px-4">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-sm uppercase tracking-tight text-[#0A0A0A]">
                <x-brand-mark size="h-10 w-10" />
                {{ config('brand.name') }}
            </a>
            @auth
                <a href="{{ route('events.show', $event) }}" class="rounded-md border-2 border-[#0A0A0A] bg-white px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-[#0A0A0A] shadow-brutal-xs">Kelola event</a>
            @endauth
        </div>

        <div class="page-enter overflow-hidden rounded-xl border-2 border-[#0A0A0A] bg-white shadow-brutal-xl">
            <div class="border-b-2 border-[#0A0A0A] bg-[#26143D] px-6 py-7 text-white">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-block -rotate-1 rounded-sm border-2 border-[#0A0A0A] bg-[#FACC15] px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#0A0A0A]">E-Ticket</span>
                        <h1 class="mt-3 font-display text-2xl uppercase leading-tight">{{ $event->name }}</h1>
                        <p class="mt-2 text-sm font-bold text-[#A78BFA]">{{ $event->game->name }}</p>
                    </div>
                    <span class="badge bg-[#F472B6] text-[#0A0A0A]">{{ $ticket->status->label() }}</span>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                @if ($ticket->status->value === 'revoked')
                    <div class="mb-5 rounded-md border-2 border-[#0A0A0A] bg-[#EF4444] px-4 py-3 text-sm font-bold text-white shadow-brutal-xs">Tiket ini telah dicabut dan tidak dapat digunakan.</div>
                @elseif ($ticket->status->value === 'checked_in')
                    <div class="mb-5 rounded-md border-2 border-[#0A0A0A] bg-[#FACC15] px-4 py-3 text-sm font-bold text-[#0A0A0A] shadow-brutal-xs">Tiket sudah digunakan pada {{ $ticket->checked_in_at->format('d M Y, H:i:s') }}.</div>
                @endif

                <div class="text-center">
                    <div class="relative mx-auto aspect-square w-full max-w-[330px]" data-skeleton-region="qr-preview">
                        <img src="{{ $qrDataUri }}" data-qr-image alt="QR Code tiket {{ $attendee->name }}" class="h-full w-full rounded-lg border-2 border-[#0A0A0A] bg-white p-6 shadow-brutal">
                        <div class="absolute inset-0 z-10 hidden skeleton skeleton-qr" data-skeleton aria-hidden="true"></div>
                    </div>
                    <p class="mt-4 text-xs font-extrabold uppercase tracking-[0.14em] text-[#525252]">Pindai QR ini di pintu masuk</p>
                </div>

                <div class="mt-6 rounded-xl border-2 border-[#0A0A0A] bg-[#F8FAFC] p-4 shadow-brutal-xs">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#525252]">Kode Tiket</p>
                            <code id="ticket-code" class="mt-1 block break-all text-sm font-bold text-[#0A0A0A]">{{ $ticket->token }}</code>
                        </div>
                        <span class="badge-indigo shrink-0">Rahasia</span>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div class="relative">
                            <button type="button" class="btn btn-secondary copy-button w-full" data-copy-value="{{ $ticket->token }}" data-copy-message="Kode tiket berhasil disalin.">
                                <span data-copy-icon aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/></svg>
                                </span>
                                <span data-copy-text>Salin Kode</span>
                            </button>
                            <span class="copy-tooltip" data-copy-tooltip role="status" aria-live="polite">Tersalin!</span>
                        </div>
                        <div class="relative">
                            <button type="button" class="btn btn-secondary copy-button w-full" data-copy-value="{{ $ticket->publicUrl() }}" data-copy-message="Link tiket berhasil disalin.">
                                <span data-copy-icon aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M10 13a5 5 0 0 0 7.1.1l2-2a5 5 0 0 0-7.1-7.1l-1.1 1.1"/><path d="M14 11a5 5 0 0 0-7.1-.1l-2 2A5 5 0 0 0 12 20l1.1-1.1"/></svg>
                                </span>
                                <span data-copy-text>Salin Link</span>
                            </button>
                            <span class="copy-tooltip" data-copy-tooltip role="status" aria-live="polite">Tersalin!</span>
                        </div>
                    </div>
                </div>

                <dl class="mt-7 grid gap-5 border-y-2 border-[#0A0A0A] py-6 sm:grid-cols-2">
                    <div class="sm:col-span-2"><dt class="text-[10px] font-extrabold uppercase tracking-wider text-[#525252]">Nama tamu</dt><dd class="mt-1 font-display text-lg uppercase text-[#0A0A0A]">{{ $attendee->name }}</dd></div>
                    <div><dt class="text-[10px] font-extrabold uppercase tracking-wider text-[#525252]">Gamer tag</dt><dd class="mt-1 font-bold text-[#262626]">{{ $attendee->gamer_tag ?: '—' }}</dd></div>
                    <div><dt class="text-[10px] font-extrabold uppercase tracking-wider text-[#525252]">Email</dt><dd class="mt-1 break-all font-bold text-[#262626]">{{ $attendee->email }}</dd></div>
                    <div><dt class="text-[10px] font-extrabold uppercase tracking-wider text-[#525252]">Waktu</dt><dd class="mt-1 font-bold text-[#262626]">{{ $event->starts_at->format('d M Y, H:i') }}</dd></div>
                    <div><dt class="text-[10px] font-extrabold uppercase tracking-wider text-[#525252]">Lokasi</dt><dd class="mt-1 font-bold text-[#262626]">{{ $event->venue ?: '—' }}</dd></div>
                </dl>

                @auth
                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        <form method="POST" action="{{ route('tickets.email', $ticket->token) }}">
                            @csrf
                            <button class="btn-primary w-full py-3">Kirim Ulang Email</button>
                        </form>
                        <a href="{{ route('tickets.qr', $ticket->token) }}" class="btn-secondary w-full py-3">Generate / Unduh QR</a>
                    </div>

                    @if (auth()->user()->isAdmin())
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            @if ($ticket->status->value === 'revoked')
                                <form method="POST" action="{{ route('tickets.reopen', $ticket->token) }}">
                                    @csrf
                                    <button class="btn-success w-full py-3">Aktifkan Tiket</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('tickets.revoke', $ticket->token) }}" onsubmit="return confirm('Cabut tiket ini?')">
                                    @csrf
                                    <button class="btn-danger w-full py-3">Cabut Tiket</button>
                                </form>
                            @endif
                            @if ($ticket->status->value === 'checked_in')
                                <form method="POST" action="{{ route('tickets.reopen', $ticket->token) }}">
                                    @csrf
                                    <button class="btn-success w-full py-3">Buka Check-in</button>
                                </form>
                            @endif
                        </div>
                    @endif
                @endauth
            </div>
        </div>

        <p class="mt-6 text-center text-xs font-bold uppercase tracking-[0.12em] text-white">Simpan tautan ini. Token tiket bersifat rahasia dan shouldn&apos;t dibagikan.</p>
    </div>

    <div class="toast-stack" aria-live="polite" aria-atomic="true">
        @if (session('success'))
            <x-toast type="success" :message="session('success')" />
        @endif
        @if (session('error'))
            <x-toast type="error" :message="session('error')" />
        @endif
    </div>
</div>
</body>
</html>
