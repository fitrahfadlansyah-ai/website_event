<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Builds the public "Special Guests" dataset for the landing page.
 *
 * Every entry is normalised so the Blade template never has to guard
 * against missing keys. Photos that are not present on disk fall back to a
 * generated initials placeholder instead of a broken image, which keeps the
 * Neo-Brutalist card layout intact while assets are still being uploaded.
 */
class SpecialGuestService
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function guests(): array
    {
        $configured = config('special_guests.guests', []);
        $event = config('special_guests.event', []);

        if (! is_array($configured) || $configured === []) {
            return [];
        }

        $guests = [];
        $usedSlugs = [];

        foreach ($configured as $index => $guest) {
            if (! is_array($guest)) {
                continue;
            }

            $normalized = $this->normalize($guest, $index, $event, $usedSlugs);

            if ($normalized !== null) {
                $guests[] = $normalized;
            }
        }

        return $this->withSortOrders($guests);
    }

    /**
     * @return array<string, mixed>
     */
    public function event(): array
    {
        $event = config('special_guests.event', []);

        return array_merge([
            'name' => 'GAME EXPO',
            'edition' => '2026',
            'date' => '16-18 JAN 2026',
            'location' => 'GAME EXPO ARENA - JAKARTA',
        ], is_array($event) ? $event : []);
    }

    /**
     * @param  array<string, mixed>  $guest
     * @param  array<string, string>  $usedSlugs
     * @return array<string, mixed>|null
     */
    private function normalize(array $guest, int $index, array $event, array &$usedSlugs): ?array
    {
        $name = trim((string) ($guest['name'] ?? ''));

        if ($name === '') {
            return null;
        }

        $slug = Str::slug((string) ($guest['slug'] ?? '')) ?: Str::slug($name) ?: 'guest-'.($index + 1);

        if (isset($usedSlugs[$slug])) {
            $slug = $slug.'-'.($index + 1);
        }

        $usedSlugs[$slug] = true;

        $handle = trim((string) ($guest['handle'] ?? ''));
        $role = trim((string) ($guest['role'] ?? '')) ?: 'Special Guest';
        $knownFor = trim((string) ($guest['known_for'] ?? '')) ?: 'Game Expo 2026';
        $tag = trim((string) ($guest['tag'] ?? '')) ?: 'FEATURED';

        $instagramHandle = $this->instagramHandle($guest['instagram'] ?? null);
        $instagramUrl = $instagramHandle !== ''
            ? 'https://www.instagram.com/'.$instagramHandle.'/'
            : null;

        $image = trim((string) ($guest['image'] ?? ''));
        $hasImage = $image !== '' && is_file(public_path($image));

        $sessions = [];
        foreach ((array) ($guest['sessions'] ?? []) as $session) {
            if (! is_array($session)) {
                continue;
            }

            $title = trim((string) ($session['title'] ?? ''));

            if ($title === '') {
                continue;
            }

            $sessions[] = [
                'time' => trim((string) ($session['time'] ?? '')) ?: 'Waktu menyusul',
                'title' => $title,
                'stage' => trim((string) ($session['stage'] ?? '')) ?: 'Main Stage',
            ];
        }

        $activities = [];
        foreach ((array) ($guest['activities'] ?? []) as $activity) {
            if (! is_array($activity)) {
                continue;
            }

            $label = trim((string) ($activity['label'] ?? ''));

            if ($label === '') {
                continue;
            }

            $activities[] = [
                'label' => $label,
                'detail' => trim((string) ($activity['detail'] ?? '')) ?: 'Detail aktivitas diumumkan onstage.',
            ];
        }

        $bio = trim((string) ($guest['bio'] ?? '')) ?: trim((string) ($guest['short_bio'] ?? ''));
        $shortBio = trim((string) ($guest['short_bio'] ?? '')) ?: $bio;

        if ($bio === '') {
            $bio = $name.' hadir sebagai bintang tamu spesial Game Expo 2026.';
        }

        $searchIndex = Str::lower(implode(' ', [
            $name,
            $handle,
            $instagramHandle,
            $role,
            $knownFor,
            $tag,
            $shortBio,
            $bio,
            implode(' ', array_column($sessions, 'title')),
            implode(' ', array_column($sessions, 'stage')),
            implode(' ', array_column($activities, 'label')),
        ]));

        return [
            'slug' => $slug,
            'name' => $name,
            'initials' => $this->initials($name),
            'handle' => $handle,
            'instagram_handle' => $instagramHandle,
            'instagram_display' => $instagramHandle !== '' ? '@'.$instagramHandle : '',
            'instagram_url' => $instagramUrl,
            'role' => $role,
            'known_for' => $knownFor,
            'tag' => $tag,
            'accent' => $this->accent($guest['accent'] ?? null),
            'featured_at' => trim((string) ($guest['featured_at'] ?? '')) ?: '2026-01-01',
            'image' => $hasImage ? $image : null,
            'image_url' => $hasImage ? asset($image) : null,
            'image_alt' => 'Foto bintang tamu '.$name,
            'short_bio' => $shortBio,
            'bio' => $bio,
            'sessions' => $sessions,
            'activities' => $activities,
            'search_index' => $searchIndex,
            'event' => [
                'name' => (string) ($event['name'] ?? 'GAME EXPO'),
                'edition' => (string) ($event['edition'] ?? '2026'),
                'date' => (string) ($event['date'] ?? '16-18 JAN 2026'),
                'location' => (string) ($event['location'] ?? 'GAME EXPO ARENA - JAKARTA'),
            ],
        ];
    }

    /**
     * Attach the ordering keys used by the "NEWEST FIRST" / "NAME A-Z" dropdown.
     *
     * @param  array<int, array<string, mixed>>  $guests
     * @return array<int, array<string, mixed>>
     */
    private function withSortOrders(array $guests): array
    {
        $newest = $guests;
        usort($newest, fn (array $a, array $b): int => [$b['featured_at'], $a['name']] <=> [$a['featured_at'], $b['name']]);

        $oldest = array_reverse($newest);

        $alphabetical = $guests;
        usort($alphabetical, fn (array $a, array $b): int => strcmp($a['name'], $b['name']));

        $orders = [
            'newest' => [],
            'oldest' => [],
            'alphabetical' => [],
        ];

        foreach ($newest as $position => $guest) {
            $orders['newest'][$guest['slug']] = $position;
        }

        foreach ($oldest as $position => $guest) {
            $orders['oldest'][$guest['slug']] = $position;
        }

        foreach ($alphabetical as $position => $guest) {
            $orders['alphabetical'][$guest['slug']] = $position;
        }

        foreach ($guests as $index => $guest) {
            $guests[$index]['sort'] = [
                'newest' => $orders['newest'][$guest['slug']] ?? $index,
                'oldest' => $orders['oldest'][$guest['slug']] ?? $index,
                'alphabetical' => $orders['alphabetical'][$guest['slug']] ?? $index,
            ];
        }

        return $guests;
    }

    private function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $letters .= Str::upper(Str::substr($part, 0, 1));
        }

        return $letters !== '' ? $letters : 'SG';
    }

    /**
     * Normalise an Instagram handle so it can safely be used inside a profile URL.
     */
    private function instagramHandle(mixed $value): string
    {
        if (! is_string($value)) {
            return '';
        }

        $handle = strtolower(trim($value));
        $handle = preg_replace('#^https?://(www\.)?instagram\.com/#', '', $handle) ?? '';
        $handle = ltrim($handle, '@');
        $handle = trim($handle, '/');
        $handle = preg_replace('/[^a-z0-9._]/', '', $handle) ?? '';

        return $handle;
    }

    private function accent(mixed $accent): string
    {
        $accent = is_string($accent) ? trim($accent) : '';

        return preg_match('/^#[0-9A-Fa-f]{6}$/', $accent) === 1
            ? strtoupper($accent)
            : '#6366F1';
    }
}
