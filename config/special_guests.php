<?php

$guestsPath = base_path('resources/data/special-guests.json');
$payload = null;

if (is_file($guestsPath)) {
    $decoded = json_decode((string) file_get_contents($guestsPath), true);

    if (is_array($decoded)) {
        $payload = $decoded;
    }
}

$event = is_array($payload['_meta']['event'] ?? null)
    ? $payload['_meta']['event']
    : [];

return [
    'event' => array_merge([
        'name' => 'GAME EXPO',
        'edition' => '2026',
        'date' => '16-18 JAN 2026',
        'location' => 'GAME EXPO ARENA - JAKARTA',
    ], $event),

    'meta' => is_array($payload['_meta'] ?? null)
        ? $payload['_meta']
        : [],

    'guests' => is_array($payload['guests'] ?? null)
        ? $payload['guests']
        : [],
];
