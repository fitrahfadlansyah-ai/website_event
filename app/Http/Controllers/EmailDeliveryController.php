<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class EmailDeliveryController extends Controller
{
    public function index(Event $event): View
    {
        $deliveries = $event->emailDeliveries()
            ->with(['ticket.attendee', 'requester'])
            ->latest()
            ->paginate(25);

        return view('emails.index', compact('event', 'deliveries'));
    }
}
