<?php

declare(strict_types=1);

return [
    'debug' => filter_var(getenv('KIRBY_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN),
    'languages' => true,
    'languages.detect' => false,
    'date.handler' => 'intl',
    'panel.install' => true,
    'sitemap.ignore' => ['error'],
    'routes' => require __DIR__ . '/routes.php',
    'thumbs' => [
        'driver' => 'gd',
        'quality' => 82,
        'format' => 'webp',
    ],
];
