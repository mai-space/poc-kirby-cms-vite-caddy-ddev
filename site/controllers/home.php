<?php

declare(strict_types=1);

use Kirby\Cms\App;
use Kirby\Cms\Page;

return function (App $kirby, Page $page): array {
    $blog = $page->children()->listed()->findBy('intendedTemplate', 'blog')
        ?? $kirby->site()->find('blog');

    $articles = $blog instanceof Page
        ? $blog->children()->listed()->sortBy('date', 'desc')->limit(3)
        : $kirby->site()->index()->filterBy('intendedTemplate', 'blog');

    return [
        'articles' => $articles,
    ];
};
