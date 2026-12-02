<?php

namespace App\Jobs;

use App\Enums\EmailDeliveryStatus;
use App\Mail\TicketMail;
use App\Models\EmailDelivery;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendTicketEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(public int $deliveryId)
    {
        $this->onQueue('emails');
    }

    public function handle(): void
    {
        $delivery = EmailDelivery::query()->with('ticket.attendee', 'ticket.event')->findOrFail($this->deliveryId);

        if ($delivery->status === EmailDeliveryStatus::Sent) {
            return;
        }

        $delivery->increment('attempts');
        $delivery->update(['status' => EmailDeliveryStatus::Queued]);

        try {
            $sentMessage = Mail::send(
                new TicketMail($delivery->ticket, $delivery->id, $delivery->recipient),
            );

            $providerMessageId = null;

            if ($sentMessage) {
                $providerMessageId = $sentMessage
                    ->getOriginalMessage()
                    ->getHeaders()
                    ->get('X-Resend-Email-ID')
                    ?->getBodyAsString();
            }
        } catch (Throwable $exception) {
            $delivery->update([
                'error_message' => $exception->getMessage(),
            ]);

            throw $exception;
        }

        $delivery->update([
            'status' => EmailDeliveryStatus::Sent,
            'sent_at' => now(),
            'error_message' => null,
            'provider_message_id' => $providerMessageId,
        ]);
    }

    public function backoff(): array
    {
        return [30, 120, 300];
    }

    public function failed(?Throwable $exception): void
    {
        EmailDelivery::query()->whereKey($this->deliveryId)->update([
            'status' => EmailDeliveryStatus::Failed,
            'error_message' => $exception?->getMessage() ?? 'Pengiriman email gagal.',
        ]);
    }
}
