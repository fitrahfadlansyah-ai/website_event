<?php

$catalogPath = base_path('resources/data/game-catalog.json');
$catalog = json_decode(file_get_contents($catalogPath), true, 512, JSON_THROW_ON_ERROR);

return [
    'games' => $catalog,
];
