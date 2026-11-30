<?php

require __DIR__ . '/config.php';

print_json(depogram_post('/api/v1/ping'));
