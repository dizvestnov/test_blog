<?php

return [
    'debug' => getenv('APP_DEBUG') === 'true',
    'base_url' => getenv('APP_URL') ?: 'http://localhost',
    'templates_path' => __DIR__ . '/../templates',
    'cache_path' => __DIR__ . '/../storage/cache',
    'compile_path' => __DIR__ . '/../storage/compile',
];
