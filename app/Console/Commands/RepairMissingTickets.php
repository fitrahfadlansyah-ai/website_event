<?php

namespace App\Console\Commands;

use App\Models\Attendee;
use App\Models\Ticket;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RepairMissingTickets extends Command
{
    protected $signature = 'tickets:repair-missing
        {--dry-run : Tampilkan tamu yang bermasalah tanpa membuat tiket}';

    protected $description = 'Membuat tiket yang hilang untuk tamu lama';

    public function handle(): int
    {
        $missingAttendees = Attendee::query()
            ->whereDoesntHave('ticket')
            ->orderBy('id');

        $missingCount = (clone $missingAttendees)->count();

        if ($missingCount === 0) {
            $this->info('Semua tamu sudah memiliki tiket.');

            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->warn("Mode dry-run: {$missingCount} tamu tidak memiliki tiket.");

            $missingAttendees
                ->select(['id', 'event_id'])
                ->lazyById()
                ->each(function (Attendee $attendee): void {
                    $this->line("- Attendee #{$attendee->id}, Event #{$attendee->event_id}");
                });

            return self::SUCCESS;
        }

        $created = 0;

        $missingAttendees
            ->select(['id', 'event_id'])
            ->lazyById()
            ->each(function (Attendee $attendee) use (&$created): void {
                DB::transaction(function () use ($attendee, &$created): void {
                    $ticket = Ticket::query()->firstOrCreate(
                        ['attendee_id' => $attendee->id],
                        [
                            'event_id' => $attendee->event_id,
                            'token' => Str::random(64),
                            'status' => 'active',
                            'issued_at' => now(),
                        ],
                    );

                    if ($ticket->wasRecentlyCreated) {
                        $created++;
                    }
                });
            });

        $this->info("Selesai. {$created} tiket berhasil dibuat.");

        return self::SUCCESS;
    }
}
