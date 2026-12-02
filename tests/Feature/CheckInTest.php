<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\TicketStatus;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckInTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_can_only_be_checked_in_once(): void
    {
        $petugas = User::factory()->petugas()->create();
        $attendee = Attendee::factory()->create();
        $ticket = $attendee->ticket;

        $this->actingAs($petugas)->postJson('/scan/check-in', [
            'token' => $ticket->token,
        ])->assertCreated()->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => TicketStatus::CheckedIn->value,
        ]);
        $this->assertDatabaseHas('ticket_scans', [
            'ticket_id' => $ticket->id,
            'action' => 'check_in',
        ]);

        $this->actingAs($petugas)->postJson('/scan/check-in', [
            'token' => $ticket->token,
        ])->assertStatus(409)
            ->assertJsonPath('status', 'already_checked_in')
            ->assertJsonPath('ticket.checked_in_at', $ticket->fresh()->checked_in_at->toIso8601String());
    }

    public function test_ticket_from_wrong_event_is_rejected(): void
    {
        $petugas = User::factory()->petugas()->create();
        $selectedEvent = Event::factory()->create();
        $ticket = Attendee::factory()->create()->ticket;

        $this->actingAs($petugas)->postJson('/scan/check-in', [
            'token' => $ticket->token,
            'event_id' => $selectedEvent->id,
        ])->assertStatus(422)
            ->assertJsonPath('status', 'wrong_event');
    }

    public function test_ticket_from_unpublished_event_is_rejected(): void
    {
        $petugas = User::factory()->petugas()->create();
        $event = Event::factory()->create([
            'status' => EventStatus::Draft,
        ]);
        $ticket = Attendee::factory()->create([
            'event_id' => $event->id,
        ])->ticket;

        $this->actingAs($petugas)->postJson('/scan/check-in', [
            'token' => $ticket->token,
        ])->assertStatus(422)
            ->assertJsonPath('status', 'event_inactive');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => TicketStatus::Active->value,
        ]);
    }

    public function test_scanner_event_list_only_contains_published_events(): void
    {
        $petugas = User::factory()->petugas()->create();
        $publishedEvent = Event::factory()->create([
            'status' => EventStatus::Published,
            'name' => 'Event Terbit',
        ]);
        $draftEvent = Event::factory()->create([
            'status' => EventStatus::Draft,
            'name' => 'Event Draft',
        ]);

        $response = $this->actingAs($petugas)->get('/scan')->assertOk();

        $events = $response->viewData('events');
        $this->assertTrue($events->contains('id', $publishedEvent->id));
        $this->assertFalse($events->contains('id', $draftEvent->id));
    }

    public function test_revoked_ticket_is_rejected(): void
    {
        $petugas = User::factory()->petugas()->create();
        $ticket = Attendee::factory()->create()->ticket;
        $ticket->update(['status' => TicketStatus::Revoked, 'revoked_at' => now()]);

        $this->actingAs($petugas)->postJson('/scan/check-in', [
            'token' => $ticket->token,
        ])->assertStatus(422)
            ->assertJsonPath('status', 'revoked');
    }

    public function test_admin_can_reopen_a_checked_in_ticket(): void
    {
        $admin = User::factory()->admin()->create();
        $ticket = Attendee::factory()->create()->ticket;
        $ticket->update([
            'status' => TicketStatus::CheckedIn,
            'checked_in_at' => now(),
        ]);

        $this->actingAs($admin)
            ->post("/tickets/{$ticket->token}/reopen")
            ->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => TicketStatus::Active->value,
            'checked_in_at' => null,
        ]);
        $this->assertDatabaseHas('ticket_scans', [
            'ticket_id' => $ticket->id,
            'action' => 'reopen',
        ]);
    }
}
