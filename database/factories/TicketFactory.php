<?php

namespace Database\Factories;

use App\Enums\TicketStatus;
use App\Models\Attendee;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'attendee_id' => Attendee::factory()->withoutTicket(),
            'event_id' => fn (array $attributes) => Attendee::find($attributes['attendee_id'])?->event_id,
            'token' => Str::random(64),
            'status' => TicketStatus::Active,
            'issued_at' => now(),
        ];
    }

    public function checkedIn(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TicketStatus::CheckedIn,
            'checked_in_at' => now(),
        ]);
    }

    public function revoked(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TicketStatus::Revoked,
            'revoked_at' => now(),
        ]);
    }
}
