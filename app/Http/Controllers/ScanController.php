<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Http\Requests\CheckInRequest;
use App\Models\Event;
use App\Services\TicketCheckInService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ScanController extends Controller
{
    public function index(): View
    {
        return view('scan.index', [
            'events' => Event::query()
                ->where('status', EventStatus::Published->value)
                ->with('game')
                ->orderBy('starts_at')
                ->get(),
        ]);
    }

    public function checkIn(
        CheckInRequest $request,
        TicketCheckInService $checkInService,
    ): JsonResponse {
        $event = $request->filled('event_id')
            ? Event::query()->findOrFail($request->integer('event_id'))
            : null;

        $result = $checkInService->checkIn(
            $request->string('token')->trim()->value(),
            $request->user(),
            $event,
            $request,
        );

        $status = match ($result['status']) {
            'success' => 201,
            'not_found' => 404,
            'already_checked_in' => 409,
            default => 422,
        };

        $ticket = $result['ticket'];

        return response()->json([
            'status' => $result['status'],
            'message' => $result['message'],
            'ticket' => $ticket ? [
                'id' => $ticket->id,
                'name' => $ticket->attendee->name,
                'email' => $ticket->attendee->email,
                'gamer_tag' => $ticket->attendee->gamer_tag,
                'event' => $ticket->event->name,
                'status' => $ticket->status->value,
                'checked_in_at' => $ticket->checked_in_at?->toIso8601String(),
            ] : null,
        ], $status);
    }
}
