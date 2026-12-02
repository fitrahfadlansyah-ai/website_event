<?php

namespace Tests\Feature;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\ImportBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AttendeeImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_manual_attendee_receives_a_ticket(): void
    {
        $petugas = User::factory()->petugas()->create();
        $event = Event::factory()->create();

        $this->actingAs($petugas)->post("/events/{$event->id}/attendees", [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '08123456789',
            'gamer_tag' => 'BudiFPS',
        ])->assertRedirect();

        $attendee = Attendee::query()->where('email', 'budi@example.com')->firstOrFail();

        $this->assertDatabaseHas('tickets', [
            'attendee_id' => $attendee->id,
            'event_id' => $event->id,
            'status' => 'active',
        ]);
        $this->assertSame(64, strlen($attendee->ticket->token));
    }

    public function test_manual_attendee_email_is_normalized_before_unique_validation(): void
    {
        $petugas = User::factory()->petugas()->create();
        $event = Event::factory()->create();
        Attendee::factory()->create([
            'event_id' => $event->id,
            'email' => 'budi@example.com',
        ]);

        $this->actingAs($petugas)->post("/events/{$event->id}/attendees", [
            'name' => 'Budi Duplikat',
            'email' => 'BUDI@EXAMPLE.COM',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('attendees', [
            'email' => 'budi@example.com',
            'name' => 'Budi Duplikat',
        ]);
    }

    public function test_manual_attendee_email_is_stored_in_lowercase(): void
    {
        $petugas = User::factory()->petugas()->create();
        $event = Event::factory()->create();

        $this->actingAs($petugas)->post("/events/{$event->id}/attendees", [
            'name' => 'Budi Santoso',
            'email' => 'BUDI.SANTOSO@EXAMPLE.COM',
        ])->assertRedirect();

        $this->assertDatabaseHas('attendees', [
            'event_id' => $event->id,
            'email' => 'budi.santoso@example.com',
        ]);
    }

    public function test_manual_attendee_cannot_exceed_event_capacity(): void
    {
        $petugas = User::factory()->petugas()->create();
        $event = Event::factory()->create(['capacity' => 1]);
        Attendee::factory()->create(['event_id' => $event->id]);

        $this->actingAs($petugas)->post("/events/{$event->id}/attendees", [
            'name' => 'Budi Kedua',
            'email' => 'budi.kedua@example.com',
        ])->assertSessionHasErrors('event');

        $this->assertSame(1, $event->attendees()->count());
        $this->assertDatabaseMissing('attendees', [
            'email' => 'budi.kedua@example.com',
        ]);
    }

    public function test_csv_import_stops_when_event_capacity_is_reached(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->create(['capacity' => 1]);
        $csv = "name,email,phone,gamer_tag\n".
            "Budi,budi@example.com,08123,BudiFPS\n".
            "Sari,sari@example.com,,SariGG\n";

        $this->actingAs($admin)->post("/events/{$event->id}/import", [
            'file' => UploadedFile::fake()->createWithContent('attendees.csv', $csv),
        ])->assertRedirect();

        $batch = ImportBatch::query()->latest('id')->firstOrFail();

        $this->assertSame(1, $batch->successful_rows);
        $this->assertSame(1, $batch->failed_rows);
        $this->assertStringContainsString('penuh', $batch->errors[0]['message']);
    }

    public function test_manual_attendee_is_rejected_after_registration_deadline(): void
    {
        $petugas = User::factory()->petugas()->create();
        $event = Event::factory()->create([
            'registration_deadline' => now()->subMinute(),
        ]);

        $this->actingAs($petugas)->post("/events/{$event->id}/attendees", [
            'name' => 'Budi Terlambat',
            'email' => 'budi.terlambat@example.com',
        ])->assertSessionHasErrors('event');

        $this->assertDatabaseMissing('attendees', [
            'email' => 'budi.terlambat@example.com',
        ]);
    }

    public function test_csv_import_reports_rows_after_registration_deadline(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->create([
            'registration_deadline' => now()->subMinute(),
        ]);
        $csv = "name,email,phone,gamer_tag\nBudi,budi.terlambat@example.com,,BudiFPS\n";

        $this->actingAs($admin)->post("/events/{$event->id}/import", [
            'file' => UploadedFile::fake()->createWithContent('attendees.csv', $csv),
        ])->assertRedirect();

        $batch = ImportBatch::query()->latest('id')->firstOrFail();

        $this->assertSame(0, $batch->successful_rows);
        $this->assertSame(1, $batch->failed_rows);
        $this->assertStringContainsString('ditutup', $batch->errors[0]['message']);
    }

    public function test_csv_import_reports_errors_per_row_and_allows_download(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->create();
        $csv = "name,email,phone,gamer_tag\n".
            "Budi,budi@example.com,08123,BudiFPS\n".
            "Budi,not-an-email,08123,Invalid\n".
            "Sari,sari@example.com,,SariGG\n";

        $response = $this->actingAs($admin)->post("/events/{$event->id}/import", [
            'file' => UploadedFile::fake()->createWithContent('attendees.csv', $csv),
        ]);

        $response->assertRedirect();
        $batch = ImportBatch::query()->latest('id')->firstOrFail();

        $this->assertSame(3, $batch->total_rows);
        $this->assertSame(2, $batch->successful_rows);
        $this->assertSame(1, $batch->failed_rows);
        $this->assertSame('completed_with_errors', $batch->status);
        $this->assertCount(1, $batch->errors);
        $this->assertSame('email', $batch->errors[0]['column']);

        $this->actingAs($admin)
            ->get("/events/{$event->id}/imports/{$batch->id}/errors")
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertSee('not-an-email');
    }

    public function test_import_error_csv_escapes_spreadsheet_formulas(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->create();
        $csv = "name,email,phone,gamer_tag\nBudi,=1+1,,BudiFPS\n";

        $this->actingAs($admin)->post("/events/{$event->id}/import", [
            'file' => UploadedFile::fake()->createWithContent('attendees.csv', $csv),
        ])->assertRedirect();

        $batch = ImportBatch::query()->latest('id')->firstOrFail();

        $response = $this->actingAs($admin)
            ->get("/events/{$event->id}/imports/{$batch->id}/errors")
            ->assertOk();

        $this->assertStringContainsString("'=1+1", $response->getContent());
    }

    public function test_csv_import_rejects_existing_email(): void
    {
        $admin = User::factory()->admin()->create();
        $event = Event::factory()->create();
        Attendee::factory()->create([
            'event_id' => $event->id,
            'email' => 'existing@example.com',
        ]);

        $csv = "name,email,phone,gamer_tag\nBudi,existing@example.com,,BudiFPS\n";

        $this->actingAs($admin)->post("/events/{$event->id}/import", [
            'file' => UploadedFile::fake()->createWithContent('attendees.csv', $csv),
        ])->assertRedirect();

        $batch = ImportBatch::query()->latest('id')->firstOrFail();

        $this->assertSame(0, $batch->successful_rows);
        $this->assertSame(1, $batch->failed_rows);
        $this->assertStringContainsString('sudah terdaftar', $batch->errors[0]['message']);
    }
}
