<?php

namespace App\Services;

use App\Enums\EventStatus;
use App\Enums\TicketStatus;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketCheckInService
{
    public function checkIn(string $value, User $staff, ?Event $event = null, ?Request $request = null): array
    {
        $token = $this->normalizeToken($value);

        if ($token === '') {
            return $this->failure('not_found', 'Tiket tidak ditemukan.');
        }

        return DB::transaction(function () use ($token, $staff, $event, $request): array {
            $ticket = Ticket::query()
                ->where('token', $token)
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                return $this->failure('not_found', 'Tiket tidak ditemukan atau token tidak valid.');
            }

            $ticket->load('attendee');
            $lockedEvent = Event::query()->lockForUpdate()->findOrFail($ticket->event_id);
            $ticket->setRelation('event', $lockedEvent);

            if ($event && $ticket->event_id !== $event->id) {
                return $this->failure(
                    'wrong_event',
                    'Tiket ini bukan untuk event yang dipilih.',
                    $ticket,
                );
            }

            if ($ticket->status === TicketStatus::Revoked) {
                return $this->failure('revoked', 'Tiket telah dicabut dan tidak dapat digunakan.', $ticket);
            }

            if ($ticket->status === TicketStatus::CheckedIn) {
                return $this->failure(
                    'already_checked_in',
                    'Tiket sudah digunakan. Waktu check-in: '.optional($ticket->checked_in_at)->translatedFormat('d M Y H:i:s'),
                    $ticket,
                );
            }

            if ($lockedEvent->status !== EventStatus::Published) {
                return $this->failure(
                    'event_inactive',
                    'Event ini tidak menerima check-in pada saat ini.',
                    $ticket,
                );
            }

            $checkedInAt = now();

            $ticket->update([
                'status' => TicketStatus::CheckedIn,
                'checked_in_at' => $checkedInAt,
            ]);

            $ticket->scans()->create([
                'scanned_by' => $staff->id,
                'action' => 'check_in',
                'scanned_at' => $checkedInAt,
                'ip_address' => $request?->ip(),
                'user_agent' => $request?->userAgent(),
            ]);

            $ticket->setRelation('attendee', $ticket->attendee);

            return [
                'status' => 'success',
                'message' => 'Check-in berhasil.',
                'ticket' => $ticket,
            ];
        });
    }

    public function reopen(Ticket $ticket, User $admin): Ticket
    {
        return DB::transaction(function () use ($ticket, $admin): Ticket {
            $lockedTicket = Ticket::query()->lockForUpdate()->findOrFail($ticket->id);
            $now = now();

            $lockedTicket->update([
                'status' => TicketStatus::Active,
                'checked_in_at' => null,
                'revoked_at' => null,
                'revoked_by' => null,
            ]);

            $lockedTicket->scans()->create([
                'scanned_by' => $admin->id,
                'action' => 'reopen',
                'scanned_at' => $now,
            ]);

            return $lockedTicket->fresh(['attendee', 'event']);
        });
    }

    public function revoke(Ticket $ticket, User $admin): Ticket
    {
        return DB::transaction(function () use ($ticket, $admin): Ticket {
            $lockedTicket = Ticket::query()->lockForUpdate()->findOrFail($ticket->id);

            $lockedTicket->update([
                'status' => TicketStatus::Revoked,
                'revoked_at' => now(),
                'revoked_by' => $admin->id,
            ]);

            $lockedTicket->scans()->create([
                'scanned_by' => $admin->id,
                'action' => 'revoke',
                'scanned_at' => now(),
            ]);

            return $lockedTicket->fresh(['attendee', 'event']);
        });
    }

    private function normalizeToken(string $value): string
    {
        $value = trim($value);

        if ($value === '') {
            return '';
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            $path = (string) parse_url($value, PHP_URL_PATH);
            $value = basename(rtrim($path, '/'));
        }

        return trim(rawurldecode($value));
    }

    private function failure(string $status, string $message, ?Ticket $ticket = null): array
    {
        return [
            'status' => $status,
            'message' => $message,
            'ticket' => $ticket,
        ];
    }
}
