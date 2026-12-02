<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->with('game')
            ->withCount(['attendees', 'tickets'])
            ->when($request->string('q')->trim()->value(), function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereHas('game', fn ($game) => $game->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->string('status')->value(), fn ($query, $status) => $query->where('status', $status))
            ->latest('starts_at')
            ->paginate(12)
            ->withQueryString();

        return view('events.index', compact('events'));
    }

    public function create(): View
    {
        return view('events.create', [
            'games' => Game::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $event = Event::query()->create([
            ...$request->validated(),
            'status' => EventStatus::from($request->validated('status')),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('events.show', $event)->with('success', 'Event berhasil dibuat.');
    }

    public function show(Event $event): View
    {
        $event->load('game')->loadCount(['attendees', 'tickets']);

        $recentAttendees = $event->attendees()
            ->with('ticket')
            ->latest()
            ->limit(8)
            ->get();

        return view('events.show', compact('event', 'recentAttendees'));
    }

    public function edit(Event $event): View
    {
        return view('events.edit', [
            'event' => $event,
            'games' => Game::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update([
            ...$request->validated(),
            'status' => EventStatus::from($request->validated('status')),
        ]);

        return redirect()->route('events.show', $event)->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->attendees()->exists()) {
            return back()->with('error', 'Event yang sudah memiliki tamu tidak dapat dihapus.');
        }

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event berhasil dihapus.');
    }
}
