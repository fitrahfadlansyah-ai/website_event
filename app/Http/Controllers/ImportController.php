<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportRequest;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\ImportBatch;
use App\Services\AttendeeRegistrationService;
use App\Services\CsvImporter;
use App\Services\TicketNotificationService;
use App\Support\CsvCell;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ImportController extends Controller
{
    public function create(Event $event): View
    {
        return view('imports.create', [
            'event' => $event,
            'batches' => $event->importBatches()->with('creator')->latest()->limit(10)->get(),
        ]);
    }

    public function store(
        ImportRequest $request,
        Event $event,
        CsvImporter $importer,
        AttendeeRegistrationService $registrar,
        TicketNotificationService $notifier,
    ): RedirectResponse {
        $file = $request->file('file');
        $result = $importer->import(
            $event,
            $file->getRealPath(),
            $file->getClientOriginalName(),
            $request->user(),
            $registrar,
        );

        if ($request->boolean('send_email')) {
            foreach (array_chunk($result['attendee_ids'], 100) as $attendeeIds) {
                Attendee::query()
                    ->with('ticket')
                    ->whereKey($attendeeIds)
                    ->get()
                    ->each(function (Attendee $attendee) use ($notifier, $request): void {
                        if ($attendee->ticket) {
                            $notifier->queue($attendee->ticket, $request->user());
                        }
                    });
            }
        }

        return redirect()->route('imports.show', [
            'event' => $event,
            'batch' => $result['batch'],
        ])->with('success', 'Import CSV selesai diproses.');
    }

    public function show(Event $event, ImportBatch $batch): View
    {
        $this->ensureBelongsToEvent($event, $batch);

        return view('imports.show', compact('event', 'batch'));
    }

    public function errors(Event $event, ImportBatch $batch): Response
    {
        $this->ensureBelongsToEvent($event, $batch);

        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, ['baris', 'kolom', 'nilai', 'pesan_error'], ',', '"', '');

        foreach ($batch->errors ?? [] as $error) {
            fputcsv($handle, [
                CsvCell::safe($error['row'] ?? ''),
                CsvCell::safe($error['column'] ?? ''),
                CsvCell::safe($error['value'] ?? ''),
                CsvCell::safe($error['message'] ?? ''),
            ], ',', '"', '');
        }

        rewind($handle);
        $content = (string) stream_get_contents($handle);
        fclose($handle);

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="import-error-'.$batch->id.'.csv"',
        ]);
    }

    private function ensureBelongsToEvent(Event $event, ImportBatch $batch): void
    {
        abort_unless($batch->event_id === $event->id, 404);
    }
}
