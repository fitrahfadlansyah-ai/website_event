<?php

namespace App\Services;

use App\Enums\EmailDeliveryStatus;
use App\Jobs\SendTicketEmail;
use App\Models\EmailDelivery;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TicketNotificationService
{
    public function queue(Ticket $ticket, User $requestedBy, bool $isResend = false): EmailDelivery
    {
        return DB::transaction(function () use ($ticket, $requestedBy, $isResend): EmailDelivery {
            $delivery = EmailDelivery::query()->create([
                'ticket_id' => $ticket->id,
                'event_id' => $ticket->event_id,
                'requested_by' => $requestedBy->id,
                'recipient' => $ticket->attendee->email,
                'status' => EmailDeliveryStatus::Queued,
                'kind' => $isResend ? 'resend' : 'ticket',
                'attempts' => 0,
                'queued_at' => now(),
            ]);

            SendTicketEmail::dispatch($delivery->id);

            return $delivery;
        });
    }
}
