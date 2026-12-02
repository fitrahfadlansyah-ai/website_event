<?php

namespace Database\Factories;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\Game;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        // Minimal +1 hari agar registration_deadline (mulai -1 hari) tidak jatuh
        // ke masa lalu secara acak dan pendaftaran tamu tetap terbuka.
        $startsAt = fake()->dateTimeBetween('+1 day', '+30 days');

        return [
            'game_id' => Game::factory(),
            'name' => fake()->unique()->sentence(3),
            'description' => fake()->paragraph(),
            'venue' => fake()->address(),
            'starts_at' => $startsAt,
            'ends_at' => (clone $startsAt)->modify('+4 hours'),
            'registration_deadline' => (clone $startsAt)->modify('-1 day'),
            'capacity' => fake()->numberBetween(50, 500),
            'status' => EventStatus::Published,
        ];
    }
}
