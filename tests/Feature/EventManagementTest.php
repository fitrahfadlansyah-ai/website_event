<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_update_event(): void
    {
        $admin = User::factory()->admin()->create();
        $game = Game::factory()->create();

        $this->actingAs($admin)->post('/events', [
            'game_id' => $game->id,
            'name' => 'Valorant Night Cup',
            'description' => 'Kompetisi testing event.',
            'venue' => 'Arena Jakarta',
            'starts_at' => '2026-12-10 10:00:00',
            'ends_at' => '2026-12-10 16:00:00',
            'registration_deadline' => '2026-12-09 23:59:00',
            'capacity' => 100,
            'status' => EventStatus::Published->value,
        ])->assertRedirect();

        $event = Event::query()->where('name', 'Valorant Night Cup')->firstOrFail();

        $this->actingAs($admin)->put("/events/{$event->id}", [
            'game_id' => $game->id,
            'name' => 'Valorant Night Cup Updated',
            'description' => 'Updated.',
            'venue' => 'Arena Jakarta',
            'starts_at' => '2026-12-10 10:00:00',
            'ends_at' => '2026-12-10 16:00:00',
            'registration_deadline' => '2026-12-09 23:59:00',
            'capacity' => 120,
            'status' => EventStatus::Completed->value,
        ])->assertRedirect();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'name' => 'Valorant Night Cup Updated',
            'status' => EventStatus::Completed->value,
        ]);
    }

    public function test_admin_can_open_event_detail_and_edit_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->create();

        $this->actingAs($admin)
            ->get("/events/{$event->id}")
            ->assertOk()
            ->assertSee($event->name);

        $this->actingAs($admin)
            ->get("/events/{$event->id}/edit")
            ->assertOk()
            ->assertSee('Edit Event');
    }

    public function test_petugas_cannot_open_event_edit_page(): void
    {
        $petugas = User::factory()->petugas()->create();
        $event = Event::factory()->create();

        $this->actingAs($petugas)
            ->get("/events/{$event->id}/edit")
            ->assertForbidden();
    }

    public function test_event_with_attendees_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->create();
        Attendee::factory()->create(['event_id' => $event->id]);

        $this->actingAs($admin)
            ->delete("/events/{$event->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('events', ['id' => $event->id]);
    }
}
