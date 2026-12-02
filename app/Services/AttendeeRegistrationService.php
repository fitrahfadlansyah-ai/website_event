<?php

namespace App\Services;

use App\Enums\AttendeeSource;
use App\Enums\EventStatus;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendeeRegistrationService
{
    public function create(
        Event $event,
        array $attributes,
        User $createdBy,
        AttendeeSource $source,
    ): Attendee {
        return DB::transaction(function () use ($event, $attributes, $createdBy, $source): Attendee {
            $lockedEvent = Event::query()->lockForUpdate()->findOrFail($event->id);

            if (in_array($lockedEvent->status, [EventStatus::Cancelled, EventStatus::Completed], true)) {
                throw ValidationException::withMessages([
                    'event' => 'Event yang sudah selesai atau dibatalkan tidak dapat menerima tamu baru.',
                ]);
            }

            if ($lockedEvent->registration_deadline?->isPast()) {
                throw ValidationException::withMessages([
                    'event' => 'Pendaftaran event sudah ditutup.',
                ]);
            }

            if ($lockedEvent->capacity !== null && $lockedEvent->attendees()->count() >= $lockedEvent->capacity) {
                throw ValidationException::withMessages([
                    'event' => 'Kapasitas event sudah penuh.',
                ]);
            }

            return Attendee::query()->create([
                'event_id' => $lockedEvent->id,
                'name' => $attributes['name'],
                'email' => $attributes['email'],
                'phone' => $attributes['phone'] ?? null,
                'gamer_tag' => $attributes['gamer_tag'] ?? null,
                'source' => $source,
                'created_by' => $createdBy->id,
            ]);
        });
    }
}
