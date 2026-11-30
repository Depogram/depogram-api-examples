<?php

require __DIR__ . '/config.php';

$events = [];
$afterId = 0;

do {
    $request = ['action' => 'list', 'limit' => 100];
    if ($afterId > 0) {
        $request['after_id'] = $afterId;
    }

    $result = depogram_post('/api/v1/events', $request);
    if (empty($result['success'])) {
        print_json($result);
        exit(1);
    }

    $events = array_merge($events, $result['data']);
    $afterId = (int) $result['next_after_id'];
} while (!empty($result['has_more']));

foreach ($events as $event) {
    $payload = $event['payload'];
    $product = $payload['external_product_id'] ?? '-';
    echo $event['event_id'] . "\t" . $event['event_type'] . "\t" . $product . "\t" . $event['created_at'] . PHP_EOL;
}

echo count($events) . ' olay bekliyor.' . PHP_EOL;
if ($events) {
    echo 'İşledikten sonra onaylayın: php php/ack-events.php ' . implode(' ', array_column($events, 'event_id')) . PHP_EOL;
}
