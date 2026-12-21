<?php

declare(strict_types=1);

use Demo\Discovery;
use Demo\Sitemap;
use Kirby\Cms\App;
use Kirby\Cms\Response;

return [
    [
        'pattern' => 'favicon.ico',
        'method' => 'GET',
        'action' => function (): Response {
            return Response::redirect('favicon.svg', 302);
        },
    ],
    [
        'pattern' => 'robots.txt',
        'method' => 'GET',
        'action' => function (): Response {
            return Discovery::robots(kirby());
        },
    ],
    [
        'pattern' => 'llms.txt',
        'method' => 'GET',
        'action' => function (): Response {
            return Discovery::llms(kirby());
        },
    ],
    [
        'pattern' => '.well-known/security.txt',
        'method' => 'GET',
        'action' => function (): Response {
            return Discovery::securityTxt(kirby());
        },
    ],
    [
        'pattern' => '.well-known/change-password',
        'method' => 'GET',
        'action' => function (): Response {
            return Discovery::changePassword();
        },
    ],
    [
        'pattern' => 'sitemap.xml',
        'method' => 'GET',
        'action' => function (): Response {
            return new Response(Sitemap::xml(kirby()), 'application/xml');
        },
    ],
    [
        'pattern' => 'sitemap',
        'method' => 'GET',
        'action' => function (): Response {
            return Response::redirect('sitemap.xml', 301);
        },
    ],
];
