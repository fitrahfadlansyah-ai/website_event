<?php

$schedulePath = base_path('resources/data/schedule.json');
$payload = null;

if (is_file($schedulePath)) {
    $decoded = json_decode((string) file_get_contents($schedulePath), true);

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
        'date' => '16-17 JAN 2026',
        'location' => 'GAME EXPO ARENA - JAKARTA',
    ], $event),

    'meta' => is_array($payload['_meta'] ?? null)
        ? $payload['_meta']
        : [],

    'days' => is_array($payload['days'] ?? null)
        ? $payload['days']
        : [],
];
