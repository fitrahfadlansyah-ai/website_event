<?php

namespace App\Services;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\Game;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class GameCatalogService
{
    /**
     * Build the public game catalog from Laravel data and merge it with the
     * complete fallback catalog. Missing database columns or empty records
     * never remove required event information.
     *
     * @return array<int, array<string, mixed>>
     */
    public function details(): array
    {
        $details = config('game_catalog.games', []);

        if (! is_array($details) || $details === []) {
            return [];
        }

        try {
            $databaseGames = Game::query()
                ->with([
                    'publishedEvents' => function (HasMany $query): void {
                        $query
                            ->where('ends_at', '>=', now()->subDay())
                            ->orderBy('starts_at');
                    },
                ])
                ->get();
        } catch (Throwable $exception) {
            Log::warning('Katalog game memakai data fallback karena database tidak dapat dibaca.', [
                'exception' => $exception->getMessage(),
            ]);

            return $this->withDefaultCtas(array_values($details));
        }

        foreach ($databaseGames as $databaseGame) {
            $key = $this->resolveCatalogKey($databaseGame, $details);

            if ($key === null) {
                continue;
            }

            $details[$key]['name'] = $databaseGame->name ?: $details[$key]['name'];
            $details[$key]['slug'] = $databaseGame->slug ?: $details[$key]['slug'];

            $databaseDescription = trim((string) $databaseGame->description);

            if ($databaseDescription !== '') {
                $details[$key]['catalog_description'] = $databaseDescription;

                if (mb_strlen($databaseDescription) >= 80) {
                    $details[$key]['overview'] = $databaseDescription;
                }
            }

            $databaseEvent = $databaseGame->publishedEvents->first();

            if ($databaseEvent instanceof Event) {
                $details[$key]['event'] = $this->eventDetails($databaseEvent, $details[$key]['event']);
            }
        }

        return $this->withDefaultCtas(array_values($details));
    }

    /**
     * @param  array<string, array<string, mixed>>  $catalog
     */
    private function resolveCatalogKey(Game $game, array $catalog): ?string
    {
        $candidates = array_filter([
            $game->slug,
            $game->name,
        ]);

        foreach ($candidates as $candidate) {
            $candidateSlug = Str::slug((string) $candidate);

            foreach ($catalog as $key => $item) {
                if (Str::slug((string) ($item['name'] ?? '')) === $candidateSlug) {
                    return $key;
                }
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $fallback
     * @return array<string, mixed>
     */
    private function eventDetails(Event $event, array $fallback): array
    {
        $timezone = config('app.timezone', 'Asia/Jakarta');
        $startsAt = $event->starts_at->timezone($timezone);
        $endsAt = $event->ends_at->timezone($timezone);
        $deadline = $event->registration_deadline?->timezone($timezone);

        return [
            'name' => $event->name,
            'date' => $startsAt->translatedFormat('d M Y · H:i T')
                .' – '.$endsAt->translatedFormat('H:i T'),
            'venue' => $event->venue ?: 'Venue akan diumumkan',
            'status' => 'Event terbit',
            'capacity' => $event->capacity
                ? $event->capacity.' peserta'
                : 'Kapasitas fleksibel',
            'registration' => $deadline
                ? 'Ditutup '.$deadline->translatedFormat('d M Y · H:i T')
                : 'Sesuai ketentuan panitia',
            'description' => $event->description ?: ($fallback['description'] ?? 'Detail event belum diisi.'),
            'source' => 'database',
            'url' => route('events.show', $event),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $details
     * @return array<int, array<string, mixed>>
     */
    private function withDefaultCtas(array $details): array
    {
        foreach ($details as &$detail) {
            $hasDatabaseEvent = ($detail['event']['source'] ?? 'fallback') === 'database';

            $detail['cta'] = [
                'label' => $hasDatabaseEvent ? 'Buka Detail Event' : 'Masuk ke Portal',
                'url' => $hasDatabaseEvent
                    ? ($detail['event']['url'] ?? route('login'))
                    : route('login'),
            ];
        }

        unset($detail);

        return $details;
    }
}
