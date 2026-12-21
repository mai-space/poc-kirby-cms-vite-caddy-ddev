<?php

declare(strict_types=1);

// Behind a TLS-terminating proxy Kirby only sees HTTP and would build http:// URLs.
// DDEV provides DDEV_PRIMARY_URL. Without either variable Kirby detects the URL itself.
$url = getenv('KIRBY_URL') ?: getenv('DDEV_PRIMARY_URL') ?: null;

return [
    'url' => $url,
    'debug' => filter_var(getenv('KIRBY_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN),
    'languages' => true,
    'languages.detect' => false,
    'sitemap.ignore' => ['error'],
    'routes' => require __DIR__ . '/routes.php',
    'thumbs' => [
        'driver' => 'gd',
        'quality' => 82,
        'format' => 'webp',
    ],
];
