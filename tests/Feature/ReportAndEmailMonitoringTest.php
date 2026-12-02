<?php

namespace Tests\Feature;

use App\Models\Attendee;
use App\Models\EmailDelivery;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportAndEmailMonitoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_totals_follow_the_selected_event_filter(): void
    {
        $admin = User::factory()->admin()->create();
        $firstEvent = Event::factory()->create();
        $secondEvent = Event::factory()->create();

        $firstTicket = Attendee::factory()->create([
            'event_id' => $firstEvent->id,
        ])->ticket;
        $firstTicket->update([
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ]);

        Attendee::factory()->create([
            'event_id' => $secondEvent->id,
        ]);

        $response = $this->actingAs($admin)
            ->get("/reports?event_id={$firstEvent->id}")
            ->assertOk();

        $this->assertSame([
            'attendees' => 1,
            'tickets' => 1,
            'checked_in' => 1,
            'revoked' => 0,
        ], $response->viewData('totals'));
    }

    public function test_report_export_escapes_spreadsheet_formulas(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->create([
            'name' => '=HYPERLINK("https://evil.test","click")',
        ]);

        $response = $this->actingAs($admin)
            ->get("/reports/export?event_id={$event->id}")
            ->assertOk();

        $csv = $response->streamedContent();
        $rows = array_map(
            fn (string $line): array => str_getcsv($line, ',', '"', ''),
            array_values(array_filter(explode("\n", $csv))),
        );

        $this->assertStringStartsWith("'=HYPERLINK", $rows[1][0]);
        $this->assertStringNotContainsString("\n=HYPERLINK", $csv);
    }

    public function test_admin_can_view_email_delivery_status_for_an_event(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->create();
        $ticket = Attendee::factory()->create([
            'event_id' => $event->id,
        ])->ticket;

        EmailDelivery::query()->create([
            'ticket_id' => $ticket->id,
            'event_id' => $event->id,
            'requested_by' => $admin->id,
            'recipient' => $ticket->attendee->email,
            'status' => 'queued',
            'kind' => 'ticket',
            'attempts' => 0,
            'queued_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get("/events/{$event->id}/emails")
            ->assertOk()
            ->assertSee($ticket->attendee->email)
            ->assertSee('Menunggu');
    }

    public function test_petugas_cannot_view_email_delivery_status(): void
    {
        $petugas = User::factory()->petugas()->create();
        $event = Event::factory()->create();

        $this->actingAs($petugas)
            ->get("/events/{$event->id}/emails")
            ->assertForbidden();
    }
}
