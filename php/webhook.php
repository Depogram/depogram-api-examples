<?php

require __DIR__ . '/config.php';

$body = file_get_contents('php://input');
$timestamp = $_SERVER['HTTP_X_DEPOGRAM_TIMESTAMP'] ?? '';
$signature = $_SERVER['HTTP_X_DEPOGRAM_SIGNATURE'] ?? '';
$expected = 'sha256=' . hash_hmac('sha256', $timestamp . '.' . $body, DEPOGRAM_WEBHOOK_SECRET);

if (!hash_equals($expected, $signature) || abs(time() - (int) $timestamp) > 300) {
    http_response_code(401);
    exit;
}

$event = json_decode($body, true);
$payload = $event['payload'] ?? [];

switch ($event['event_type'] ?? '') {
    case 'assign_rfid':
        $line = 'Etiket: ' . $payload['external_product_id'] . ' => ' . $payload['rfid_code'];
        break;
    case 'sales':
        $line = 'Satış: ' . $payload['external_product_id'];
        break;
    case 'counts':
        $found = array_filter(array_column($payload['items'], 'external_product_id'));
        $line = 'Sayım ' . $payload['session_id'] . ' (' . $payload['part'] . '/' . $payload['parts'] . '): ' . count($found) . ' ürün';
        break;
    default:
        $line = ($event['event_type'] ?? 'bilinmeyen') . ': ' . ($payload['external_product_id'] ?? '');
}

file_put_contents(__DIR__ . '/webhook.log', date('c') . ' #' . $event['event_id'] . ' ' . $line . PHP_EOL, FILE_APPEND);

http_response_code(200);
echo 'ok';
