Halo {{ $attendee->name }},

Tiket Anda untuk {{ $event->name }} ({{ $event->game->name }}) sudah siap.

Waktu: {{ $event->starts_at->format('d M Y, H:i') }}
Lokasi: {{ $event->venue ?: 'Lokasi akan diinformasikan' }}
Gamer tag: {{ $attendee->gamer_tag ?: '—' }}

Buka tiket web:
{{ $ticketUrl }}

QR Code PNG juga terlampir pada email ini. Tunjukkan QR kepada petugas saat check-in.
