<?php

const DEPOGRAM_BASE_URL = 'https://depogram.com';
const DEPOGRAM_COMPANY_ID = 'DPG-XXXXXXXXXXXX';
const DEPOGRAM_API_KEY = 'API_ANAHTARINIZ';
const DEPOGRAM_WEBHOOK_SECRET = 'IMZA_ANAHTARINIZ';

function depogram_post(string $path, array $payload = []): array
{
    $ch = curl_init(rtrim(DEPOGRAM_BASE_URL, '/') . $path);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_POSTFIELDS => json_encode($payload ?: new stdClass(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json; charset=utf-8',
            'Accept: application/json',
            'Authorization: Bearer ' . DEPOGRAM_API_KEY,
            'X-Depogram-Company-Id: ' . DEPOGRAM_COMPANY_ID,
        ],
    ]);

    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);

    if ($body === false) {
        return ['success' => false, 'error' => $error, 'http_code' => 0];
    }

    $data = json_decode($body, true);
    if (!is_array($data)) {
        return ['success' => false, 'error' => 'JSON olmayan yanıt', 'http_code' => $status, 'body' => $body];
    }
    $data['http_code'] = $status;

    return $data;
}

function print_json(array $data): void
{
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . PHP_EOL;
}
