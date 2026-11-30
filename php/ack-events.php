<?php

require __DIR__ . '/config.php';

$ids = array_map('intval', array_slice($argv, 1));
if (!$ids) {
    echo 'Kullanım: php php/ack-events.php 12 13 14' . PHP_EOL;
    exit(1);
}

foreach (array_chunk($ids, 100) as $chunk) {
    print_json(depogram_post('/api/v1/events', ['action' => 'ack', 'event_ids' => $chunk]));
}
