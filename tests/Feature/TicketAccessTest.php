<?php

namespace Tests\Feature;

use App\Models\Attendee;
use App\Services\QrCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_ticket_page_displays_qr_and_attendee(): void
    {
        $attendee = Attendee::factory()->create(['name' => 'Budi QR']);
        $ticket = $attendee->ticket;

        $this->get(route('tickets.show', $ticket->token))
            ->assertOk()
            ->assertSee('Budi QR')
            ->assertSee('data:image/png;base64,', false);
    }

    public function test_invalid_ticket_token_returns_not_found(): void
    {
        $this->get('/tickets/not-a-real-token')->assertNotFound();
    }

    public function test_qr_service_generates_png(): void
    {
        $png = app(QrCodeService::class)->png('https://example.com/tickets/test');

        $this->assertStringStartsWith("\x89PNG", $png);
        $this->assertGreaterThan(100, strlen($png));
    }

    public function test_each_ticket_has_a_unique_token(): void
    {
        $first = Attendee::factory()->create()->ticket;
        $second = Attendee::factory()->create()->ticket;

        $this->assertNotSame($first->token, $second->token);
    }
}
