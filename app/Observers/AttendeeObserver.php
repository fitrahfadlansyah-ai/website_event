<?php

namespace App\Observers;

use App\Models\Attendee;
use App\Models\Ticket;
use Illuminate\Support\Str;

class AttendeeObserver
{
    public function created(Attendee $attendee): void
    {
        if (! $attendee->shouldCreateTicket()) {
            return;
        }

        Ticket::query()->firstOrCreate(
            ['attendee_id' => $attendee->id],
            [
                'event_id' => $attendee->event_id,
                'token' => Str::random(64),
                'status' => 'active',
                'issued_at' => now(),
            ],
        );
    }
}
