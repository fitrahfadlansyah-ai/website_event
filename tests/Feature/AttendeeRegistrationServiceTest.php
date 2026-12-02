<?php

namespace Tests\Feature;

use App\Enums\AttendeeSource;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use App\Services\AttendeeRegistrationService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AttendeeRegistrationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_attendee_and_ticket_are_created_atomically(): void
    {
        $staff = User::factory()->petugas()->create();
        $event = Event::factory()->create();

        DB::unprepared(<<<'SQL'
            CREATE TRIGGER reject_ticket_insert
            BEFORE INSERT ON tickets
            BEGIN
                SELECT RAISE(ABORT, 'simulated ticket failure');
            END;
        SQL);

        try {
            app(AttendeeRegistrationService::class)->create(
                $event,
                [
                    'name' => 'Budi Gagal',
                    'email' => 'budi.gagal@example.com',
                ],
                $staff,
                AttendeeSource::Manual,
            );

            $this->fail('Ticket creation should have failed.');
        } catch (QueryException) {
            $this->assertDatabaseMissing('attendees', [
                'email' => 'budi.gagal@example.com',
            ]);
        }
    }

    public function test_repair_command_creates_tickets_missing_for_legacy_attendees(): void
    {
        $attendee = Attendee::factory()->create();
        $attendee->ticket->delete();

        $this->artisan('tickets:repair-missing')
            ->expectsOutputToContain('1 tiket berhasil dibuat')
            ->assertSuccessful();

        $ticket = Ticket::query()
            ->where('attendee_id', $attendee->id)
            ->firstOrFail();

        $this->assertSame($attendee->event_id, $ticket->event_id);
        $this->assertSame('active', $ticket->status->value);
        $this->assertSame(64, strlen($ticket->token));
    }

    public function test_repair_command_dry_run_does_not_create_tickets(): void
    {
        $attendee = Attendee::factory()->create();
        $attendee->ticket->delete();

        $this->artisan('tickets:repair-missing --dry-run')
            ->expectsOutputToContain('Mode dry-run')
            ->assertSuccessful();

        $this->assertDatabaseMissing('tickets', [
            'attendee_id' => $attendee->id,
        ]);
    }
}
