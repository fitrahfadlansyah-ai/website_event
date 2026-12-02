<?php

namespace App\Mail;

use App\Models\Ticket;
use App\Services\QrCodeService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;

class TicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Ticket $ticket,
        public ?int $deliveryId = null,
        public ?string $recipient = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Tiket {$this->ticket->event->name} - {$this->ticket->attendee->name}",
            to: [
                new Address(
                    $this->recipient ?? $this->ticket->attendee->email,
                    $this->ticket->attendee->name,
                ),
            ],
            using: function (Email $message): void {
                $key = $this->deliveryId !== null
                    ? "ticket-delivery-{$this->deliveryId}"
                    : "ticket-{$this->ticket->id}";

                $message->getHeaders()->addTextHeader('Resend-Idempotency-Key', $key);
            },
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.ticket',
            text: 'mail.ticket-text',
            with: [
                'ticket' => $this->ticket,
                'attendee' => $this->ticket->attendee,
                'event' => $this->ticket->event,
                'ticketUrl' => $this->ticket->publicUrl(),
                'qrDataUri' => app(QrCodeService::class)->dataUri($this->ticket->publicUrl(), 480),
            ],
        );
    }

    public function attachments(): array
    {
        $png = app(QrCodeService::class)->png($this->ticket->publicUrl());

        return [
            Attachment::fromData(fn (): string => $png, 'ticket-qr.png')->withMime('image/png'),
        ];
    }
}
