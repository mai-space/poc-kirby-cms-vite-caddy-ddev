<?php

declare(strict_types=1);

use Rector\CodingStyle\Rector\Closure\ClosureDelegatingCallToFirstClassCallableRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/public',
        __DIR__ . '/site/config',
        __DIR__ . '/site/src',
        __DIR__ . '/site/models',
        __DIR__ . '/site/controllers',
        __DIR__ . '/site/templates',
        __DIR__ . '/site/snippets',
    ])
    ->withSkip([
        __DIR__ . '/site/config/vite.config.php',
        __DIR__ . '/site/plugins',
        // Kirby route actions may receive router arguments. A first-class callable
        // with no parameters then fails at request time.
        ClosureDelegatingCallToFirstClassCallableRector::class => [
            __DIR__ . '/site/config/routes.php',
        ],
    ])
    ->withPhpSets(php83: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
    );
