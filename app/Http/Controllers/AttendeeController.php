<?php

namespace App\Http\Controllers;

use App\Enums\AttendeeSource;
use App\Http\Requests\AttendeeRequest;
use App\Models\Attendee;
use App\Models\Event;
use App\Services\AttendeeRegistrationService;
use App\Services\TicketNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendeeController extends Controller
{
    public function index(Request $request, Event $event): View
    {
        $attendees = $event->attendees()
            ->with('ticket')
            ->when($request->string('q')->trim()->value(), function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('gamer_tag', 'like', "%{$search}%");
                });
            })
            ->when($request->string('status')->value(), function ($query, $status): void {
                $query->whereHas('ticket', fn ($ticket) => $ticket->where('status', $status));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('attendees.index', compact('event', 'attendees'));
    }

    public function create(Event $event): View
    {
        return view('attendees.create', compact('event'));
    }

    public function store(
        AttendeeRequest $request,
        Event $event,
        AttendeeRegistrationService $registrar,
        TicketNotificationService $notifier,
    ): RedirectResponse {
        $attendee = $registrar->create(
            $event,
            $request->validated(),
            $request->user(),
            AttendeeSource::Manual,
        );

        $attendee->load('ticket');

        if ($request->boolean('send_email')) {
            $notifier->queue($attendee->ticket, $request->user());
        }

        return redirect()->route('attendees.index', $event)->with(
            'success',
            $request->boolean('send_email')
                ? 'Tamu dan tiket berhasil ditambahkan; email masuk antrean.'
                : 'Tamu dan tiket berhasil ditambahkan.',
        );
    }

    public function edit(Event $event, Attendee $attendee): View
    {
        $this->ensureBelongsToEvent($event, $attendee);

        return view('attendees.edit', compact('event', 'attendee'));
    }

    public function update(AttendeeRequest $request, Event $event, Attendee $attendee): RedirectResponse
    {
        $this->ensureBelongsToEvent($event, $attendee);

        $attendee->update([
            ...$request->validated(),
            'email' => strtolower($request->validated('email')),
        ]);

        return redirect()->route('attendees.index', $event)->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Event $event, Attendee $attendee): RedirectResponse
    {
        $this->ensureBelongsToEvent($event, $attendee);

        $attendee->delete();

        return back()->with('success', 'Tamu dan tiketnya berhasil dihapus.');
    }

    private function ensureBelongsToEvent(Event $event, Attendee $attendee): void
    {
        abort_unless($attendee->event_id === $event->id, 404);
    }
}
