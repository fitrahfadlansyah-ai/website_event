<?php

namespace Database\Factories;

use App\Enums\AttendeeSource;
use App\Models\Attendee;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendee>
 */
class AttendeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'gamer_tag' => fake()->userName(),
            'source' => AttendeeSource::Manual,
        ];
    }

    public function withoutTicket(): static
    {
        return $this->afterMaking(function (Attendee $attendee): void {
            $attendee->suppressTicketCreation();
        });
    }
}
