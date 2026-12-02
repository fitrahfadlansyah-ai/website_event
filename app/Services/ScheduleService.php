<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Builds the public "Jadwal" (schedule) dataset for the landing schedule page.
 *
 * The source of truth is resources/data/schedule.json. Every session is
 * normalised so the Blade template never has to guard against missing keys,
 * and the operating summary is derived from the session list itself so the
 * header card always stays in sync with the timetable.
 */
class ScheduleService
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function days(): array
    {
        $configured = config('schedule.days', []);

        if (! is_array($configured) || $configured === []) {
            return [];
        }

        $days = [];

        foreach ($configured as $index => $day) {
            if (! is_array($day)) {
                continue;
            }

            $label = trim((string) ($day['label'] ?? '')) ?: 'DAY '.($index + 1);
            $theme = ($day['theme'] ?? 'pink') === 'orange' ? 'orange' : 'pink';

            $sessions = [];

            foreach ((array) ($day['sessions'] ?? []) as $session) {
                if (! is_array($session)) {
                    continue;
                }

                $title = trim((string) ($session['title'] ?? ''));

                if ($title === '') {
                    continue;
                }

                $start = trim((string) ($session['start'] ?? ''));
                $end = trim((string) ($session['end'] ?? ''));

                $sessions[] = [
                    'start' => $start !== '' ? $start : '--.--',
                    'end' => $end !== '' ? $end : '--.--',
                    'title' => $title,
                    'detail' => trim((string) ($session['detail'] ?? '')) ?: 'Detail sesi menyusul.',
                    'branch' => trim((string) ($session['branch'] ?? '')),
                    'duration' => trim((string) ($session['duration'] ?? '')) ?: '45 MNT',
                    'variant' => ($session['variant'] ?? '') === 'dashed' ? 'dashed' : 'solid',
                ];
            }

            $days[] = [
                'label' => Str::upper($label),
                'date' => trim((string) ($day['date'] ?? '')),
                'theme' => $theme,
                'sessions' => $sessions,
            ];
        }

        return $days;
    }

    /**
     * Event meta information shown on the page header.
     *
     * @return array<string, mixed>
     */
    public function event(): array
    {
        $event = config('schedule.event', []);

        return array_merge([
            'name' => 'GAME EXPO',
            'edition' => '2026',
            'date' => '16-17 JAN 2026',
            'location' => 'GAME EXPO ARENA - JAKARTA',
            'timezone' => 'WIB',
        ], is_array($event) ? $event : []);
    }

    /**
     * Operational summary derived from the timetable itself.
     *
     * @param  array<int, array<string, mixed>>  $days
     * @return array<string, mixed>
     */
    public function summary(array $days): array
    {
        $sessions = 0;
        $firstStart = null;
        $lastEnd = null;
        $branches = [];

        foreach ($days as $day) {
            foreach ($day['sessions'] as $session) {
                $sessions++;

                $firstStart = $firstStart === null
                    ? $session['start']
                    : $this->earlierTime($firstStart, $session['start']);

                $lastEnd = $lastEnd === null
                    ? $session['end']
                    : $this->laterTime($lastEnd, $session['end']);

                if ($session['branch'] !== '') {
                    $branches[$session['branch']] = true;
                }
            }
        }

        return [
            'total_days' => count($days),
            'total_sessions' => $sessions,
            'first_start' => $firstStart ?? '--.--',
            'last_end' => $lastEnd ?? '--.--',
            'branches' => array_keys($branches),
            'games' => $this->games(),
        ];
    }

    /**
     * Game titles played during the event, taken from the game catalog so the
     * summary always matches the branches listed on the landing page.
     *
     * @return array<int, string>
     */
    private function games(): array
    {
        $games = [];

        foreach ((array) config('game_catalog.games', []) as $game) {
            if (! is_array($game)) {
                continue;
            }

            $name = trim((string) ($game['name'] ?? ''));

            if ($name !== '') {
                $games[] = $name;
            }
        }

        return $games;
    }

    /**
     * Optional poster image. Returns null when the file does not exist so the
     * page never renders an empty image placeholder.
     */
    public function posterUrl(): ?string
    {
        $poster = trim((string) config('schedule.meta.poster', ''));

        if ($poster === '' || ! is_file(public_path($poster))) {
            return null;
        }

        return asset($poster);
    }

    /**
     * Compare two "HH.MM" strings and return the earlier one.
     */
    private function earlierTime(string $a, string $b): string
    {
        return $this->toMinutes($a) <= $this->toMinutes($b) ? $a : $b;
    }

    /**
     * Compare two "HH.MM" strings and return the later one.
     */
    private function laterTime(string $a, string $b): string
    {
        return $this->toMinutes($a) >= $this->toMinutes($b) ? $a : $b;
    }

    private function toMinutes(string $time): int
    {
        if (! preg_match('/^(\d{1,2})[.:](\d{2})$/', $time, $matches)) {
            return PHP_INT_MAX;
        }

        return ((int) $matches[1] * 60) + (int) $matches[2];
    }
}
