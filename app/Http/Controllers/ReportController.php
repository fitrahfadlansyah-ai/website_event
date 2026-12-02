<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use App\Support\CsvCell;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $eventId = $request->integer('event_id');

        $events = Event::query()
            ->with('game')
            ->withCount([
                'attendees',
                'tickets',
                'tickets as checked_in_tickets' => fn ($query) => $query->where('status', 'checked_in'),
                'tickets as revoked_tickets' => fn ($query) => $query->where('status', 'revoked'),
            ])
            ->when($eventId, fn ($query) => $query->whereKey($eventId))
            ->orderBy('starts_at')
            ->get();

        $tickets = Ticket::query()->when($eventId, fn ($query) => $query->where('event_id', $eventId));

        $totals = [
            'attendees' => (clone $tickets)->distinct()->count('attendee_id'),
            'tickets' => (clone $tickets)->count(),
            'checked_in' => (clone $tickets)->where('status', 'checked_in')->count(),
            'revoked' => (clone $tickets)->where('status', 'revoked')->count(),
        ];

        $eventOptions = Event::query()->orderBy('starts_at')->get(['id', 'name']);

        return view('reports.index', compact('events', 'totals', 'eventOptions'));
    }

    public function export(Request $request): StreamedResponse
    {
        $events = Event::query()
            ->with('game')
            ->withCount([
                'attendees',
                'tickets',
                'tickets as checked_in_tickets' => fn ($query) => $query->where('status', 'checked_in'),
                'tickets as revoked_tickets' => fn ($query) => $query->where('status', 'revoked'),
            ])
            ->when($request->integer('event_id'), fn ($query, $eventId) => $query->whereKey($eventId))
            ->orderBy('starts_at')
            ->get();

        return response()->streamDownload(function () use ($events): void {
            $handle = fopen('php://output', 'wb');
            fputcsv($handle, ['event', 'game', 'mulai', 'tamu', 'tiket', 'check_in', 'dicabut'], ',', '"', '');

            foreach ($events as $event) {
                fputcsv($handle, [
                    CsvCell::safe($event->name),
                    CsvCell::safe($event->game->name),
                    $event->starts_at->format('Y-m-d H:i:s'),
                    $event->attendees_count,
                    $event->tickets_count,
                    $event->checked_in_tickets_count,
                    $event->revoked_tickets_count,
                ], ',', '"', '');
            }

            fclose($handle);
        }, 'laporan-event.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
