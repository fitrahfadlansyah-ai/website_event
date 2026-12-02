<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Tiket Event</title></head>
<body style="margin:0;background:#6366F1;padding:24px 12px;font-family:Arial,Helvetica,sans-serif;color:#1F1F1F;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#FFFFFF;border:2px solid #0A0A0A;border-radius:14px;overflow:hidden;box-shadow:6px 6px 0 0 #0A0A0A;">
    <tr>
        <td style="background:#26143D;border-bottom:2px solid #0A0A0A;padding:28px 32px;color:#FFFFFF;">
            <span style="display:inline-block;background:#FACC15;border:2px solid #0A0A0A;border-radius:6px;padding:4px 10px;font-size:11px;font-weight:800;letter-spacing:2px;text-transform:uppercase;color:#0A0A0A;">E-Ticket</span>
            <h1 style="margin:14px 0 0;font-size:26px;line-height:1.2;font-weight:900;text-transform:uppercase;">{{ $event->name }}</h1>
            <p style="margin:8px 0 0;font-size:14px;font-weight:700;color:#A78BFA;">{{ $event->game->name }}</p>
        </td>
    </tr>
    <tr>
        <td style="padding:30px 32px;text-align:center;">
            <p style="margin:0 0 18px;font-size:16px;color:#404040;">Halo <strong style="color:#0A0A0A;">{{ $attendee->name }}</strong>, tiket Anda sudah siap.</p>
            <img src="{{ $qrDataUri }}" alt="QR Code tiket" width="280" height="280" style="display:block;margin:0 auto;background:#FFFFFF;border:2px solid #0A0A0A;border-radius:10px;padding:16px;">
            <p style="margin:12px 0 24px;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#525252;">Tunjukkan QR ini kepada petugas saat check-in.</p>

            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;text-align:left;border-top:2px solid #0A0A0A;border-bottom:2px solid #0A0A0A;">
                <tr>
                    <td style="padding:16px 0;border-bottom:1px solid #E5E7EB;font-size:13px;color:#737373;width:130px;">Waktu</td>
                    <td style="padding:16px 0;border-bottom:1px solid #E5E7EB;font-size:14px;font-weight:700;color:#0A0A0A;">{{ $event->starts_at->format('d M Y, H:i') }}</td>
                </tr>
                <tr>
                    <td style="padding:16px 0;border-bottom:1px solid #E5E7EB;font-size:13px;color:#737373;">Lokasi</td>
                    <td style="padding:16px 0;border-bottom:1px solid #E5E7EB;font-size:14px;font-weight:700;color:#0A0A0A;">{{ $event->venue ?: 'Lokasi akan diinformasikan' }}</td>
                </tr>
                <tr>
                    <td style="padding:16px 0;border-bottom:1px solid #E5E7EB;font-size:13px;color:#737373;">Gamer tag</td>
                    <td style="padding:16px 0;border-bottom:1px solid #E5E7EB;font-size:14px;font-weight:700;color:#0A0A0A;">{{ $attendee->gamer_tag ?: '—' }}</td>
                </tr>
                <tr>
                    <td style="padding:16px 0;font-size:13px;color:#737373;">Email</td>
                    <td style="padding:16px 0;font-size:14px;font-weight:700;color:#0A0A0A;">{{ $attendee->email }}</td>
                </tr>
            </table>

            <a href="{{ $ticketUrl }}" style="display:inline-block;margin-top:24px;padding:13px 22px;background:#FACC15;border:2px solid #0A0A0A;border-radius:8px;box-shadow:4px 4px 0 0 #0A0A0A;color:#0A0A0A;text-decoration:none;font-size:14px;font-weight:800;text-transform:uppercase;letter-spacing:1px;">Buka Tiket Web</a>
            <p style="margin:20px 0 0;font-size:12px;line-height:18px;color:#737373;">Simpan email ini. QR PNG juga terlampir pada pesan untuk dicetak atau disimpan.</p>
        </td>
    </tr>
</table>
</body>
</html>
