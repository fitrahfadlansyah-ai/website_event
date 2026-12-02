<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Models\Event;
use App\Models\Ticket;
use App\Services\QrCodeService;
use App\Services\TicketCheckInService;
use App\Services\TicketNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TicketController extends Controller
{
    public function show(Ticket $ticket, QrCodeService $qrCodeService): Response
    {
        $ticket->load(['attendee', 'event.game']);

        return response()->view('tickets.show', [
            'ticket' => $ticket,
            'attendee' => $ticket->attendee,
            'event' => $ticket->event,
            'qrDataUri' => $qrCodeService->dataUri($ticket->publicUrl(), 560),
        ])
            ->header('Cache-Control', 'no-store, private, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Referrer-Policy', 'no-referrer')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function qr(Ticket $ticket, QrCodeService $qrCodeService): Response
    {
        return response($qrCodeService->png($ticket->publicUrl()))
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'inline; filename="ticket-qr.png"')
            ->header('Cache-Control', 'no-store, private, max-age=0')
            ->header('Referrer-Policy', 'no-referrer')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function email(
        Request $request,
        Ticket $ticket,
        TicketNotificationService $notifier,
    ): RedirectResponse {
        if ($ticket->status === TicketStatus::Revoked) {
            return back()->with('error', 'Tiket yang telah dicabut tidak dapat dikirimi ulang.');
        }

        $ticket->load('attendee');
        $notifier->queue($ticket, $request->user(), true);

        return back()->with('success', 'Email tiket masuk antrean pengiriman.');
    }

    public function emailAll(Request $request, Event $event, TicketNotificationService $notifier): RedirectResponse
    {
        $tickets = $event->tickets()
            ->with('attendee')
            ->where('status', '!=', TicketStatus::Revoked->value)
            ->get();

        foreach ($tickets as $ticket) {
            $notifier->queue($ticket, $request->user(), true);
        }

        return back()->with('success', "{$tickets->count()} email tiket masuk antrean pengiriman.");
    }

    public function revoke(
        Request $request,
        Ticket $ticket,
        TicketCheckInService $checkInService,
    ): RedirectResponse {
        $checkInService->revoke($ticket, $request->user());

        return back()->with('success', 'Tiket berhasil dicabut.');
    }

    public function reopen(
        Request $request,
        Ticket $ticket,
        TicketCheckInService $checkInService,
    ): RedirectResponse {
        $checkInService->reopen($ticket, $request->user());

        return back()->with('success', 'Check-in tiket berhasil dibuka kembali.');
    }
}
