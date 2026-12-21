<?php

declare(strict_types=1);

use Kirby\Cms\Page;

return function (Page $page): array {
    return [
        'articles' => $page->children()->listed()->sortBy('date', 'desc'),
    ];
};
