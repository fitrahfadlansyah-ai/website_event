<?php

namespace Tests\Feature;

use App\Jobs\SendTicketEmail;
use App\Mail\TicketMail;
use App\Models\Attendee;
use App\Models\EmailDelivery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use RuntimeException;
use Tests\TestCase;

class TicketEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_email_is_queued_and_tracked(): void
    {
        Queue::fake();
        $admin = User::factory()->admin()->create();
        $ticket = Attendee::factory()->create()->ticket;

        $this->actingAs($admin)
            ->post("/tickets/{$ticket->token}/email")
            ->assertRedirect();

        Queue::assertPushed(SendTicketEmail::class, fn (SendTicketEmail $job): bool => $job->deliveryId > 0);
        $this->assertDatabaseHas('email_deliveries', [
            'ticket_id' => $ticket->id,
            'recipient' => $ticket->attendee->email,
            'status' => 'queued',
            'kind' => 'resend',
        ]);
    }

    public function test_ticket_mail_uses_a_stable_resend_idempotency_key(): void
    {
        $ticket = Attendee::factory()->create()->ticket;

        $sentMessage = Mail::send(new TicketMail($ticket, 42));
        $header = $sentMessage
            ->getOriginalMessage()
            ->getHeaders()
            ->get('Resend-Idempotency-Key');

        $this->assertNotNull($header);
        $this->assertSame('ticket-delivery-42', $header->getBodyAsString());
        $this->assertSame(
            $ticket->attendee->email,
            $sentMessage->getOriginalMessage()->getTo()[0]->getAddress(),
        );
    }

    public function test_email_job_marks_delivery_as_sent_after_successful_delivery(): void
    {
        $admin = User::factory()->admin()->create();
        $ticket = Attendee::factory()->create()->ticket;
        $delivery = EmailDelivery::query()->create([
            'ticket_id' => $ticket->id,
            'event_id' => $ticket->event_id,
            'requested_by' => $admin->id,
            'recipient' => $ticket->attendee->email,
            'status' => 'queued',
            'kind' => 'ticket',
            'attempts' => 0,
            'queued_at' => now(),
        ]);

        (new SendTicketEmail($delivery->id))->handle();

        $delivery->refresh();

        $this->assertSame('sent', $delivery->status->value);
        $this->assertSame(1, $delivery->attempts);
        $this->assertNotNull($delivery->sent_at);
        $this->assertNull($delivery->error_message);
    }

    public function test_email_job_uses_the_recipient_snapshot_from_the_delivery(): void
    {
        $admin = User::factory()->admin()->create();
        $ticket = Attendee::factory()->create([
            'email' => 'snapshot@example.com',
        ])->ticket;
        $delivery = EmailDelivery::query()->create([
            'ticket_id' => $ticket->id,
            'event_id' => $ticket->event_id,
            'requested_by' => $admin->id,
            'recipient' => 'snapshot@example.com',
            'status' => 'queued',
            'kind' => 'ticket',
            'attempts' => 0,
            'queued_at' => now(),
        ]);

        $ticket->attendee->update([
            'email' => 'updated@example.com',
        ]);

        (new SendTicketEmail($delivery->id))->handle();

        $transport = app('mailer')->getSymfonyTransport();
        $message = $transport->messages()->last()?->getOriginalMessage();

        $this->assertNotNull($message);
        $this->assertCount(1, $message->getTo());
        $this->assertSame('snapshot@example.com', $message->getTo()[0]->getAddress());
    }

    public function test_delivery_remains_queued_during_retry_and_failed_only_after_final_failure(): void
    {
        $admin = User::factory()->admin()->create();
        $ticket = Attendee::factory()->create()->ticket;
        $delivery = EmailDelivery::query()->create([
            'ticket_id' => $ticket->id,
            'event_id' => $ticket->event_id,
            'requested_by' => $admin->id,
            'recipient' => $ticket->attendee->email,
            'status' => 'queued',
            'kind' => 'ticket',
            'attempts' => 0,
            'queued_at' => now(),
        ]);

        Mail::shouldReceive('send')
            ->once()
            ->andThrow(new RuntimeException('Provider sedang bermasalah.'));

        $job = new SendTicketEmail($delivery->id);
        $exception = null;

        try {
            $job->handle();
        } catch (RuntimeException $caught) {
            $exception = $caught;
        }

        $this->assertNotNull($exception);
        $this->assertSame('queued', $delivery->fresh()->status->value);
        $this->assertSame(1, $delivery->fresh()->attempts);
        $this->assertStringContainsString('Provider sedang bermasalah', $delivery->fresh()->error_message);

        $job->failed($exception);

        $this->assertSame('failed', $delivery->fresh()->status->value);
    }

    public function test_ticket_mailable_can_be_rendered_with_qr_attachment(): void
    {
        Mail::fake();
        $ticket = Attendee::factory()->create()->ticket;

        Mail::send(new TicketMail($ticket));

        Mail::assertSent(TicketMail::class);
    }
}
