<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\TicketScan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'events' => Event::query()->count(),
            'attendees' => Attendee::query()->count(),
            'active_tickets' => Ticket::query()->where('status', TicketStatus::Active->value)->count(),
            'checked_in' => Ticket::query()->where('status', TicketStatus::CheckedIn->value)->count(),
        ];

        $events = Event::query()
            ->with('game')
            ->withCount(['attendees', 'tickets'])
            ->latest('starts_at')
            ->limit(5)
            ->get();

        $recentScans = TicketScan::query()
            ->with(['ticket.attendee', 'scanner'])
            ->where('action', 'check_in')
            ->latest('scanned_at')
            ->limit(8)
            ->get();

        return view('dashboard', compact('stats', 'events', 'recentScans'));
    }
}
