<?php

require __DIR__ . '/config.php';

$products = [
    [
        'external_id' => '101',
        'name' => 'Turkuaz Yüzük 6',
        'code' => 'TRK-006',
        'barcode' => '8690000000016',
        'status' => 1,
    ],
    [
        'external_id' => '102',
        'name' => 'Turkuaz Yüzük 7',
        'code' => 'TRK-007',
        'status' => 1,
    ],
];

$result = depogram_post('/api/v1/products', ['products' => $products]);
print_json($result);

foreach ($result['data']['error_details'] ?? [] as $error) {
    echo 'Aktarılamadı: ' . $error['external_id'] . ' - ' . $error['error'] . PHP_EOL;
}
