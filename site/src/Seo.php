<?php

declare(strict_types=1);

namespace Demo;

use Kirby\Cms\App;
use Kirby\Cms\Page;
use Kirby\Cms\Site;
use Kirby\Content\Field;

final class Seo
{
    public static function description(Page $page, Site $site): string
    {
        foreach ([
            $page->content()->get('description'),
            $page->content()->get('intro'),
            $site->content()->get('description'),
        ] as $field) {
            $text = self::plain($field);
            if ($text !== '') {
                return self::excerpt($text, 160);
            }
        }

        return self::plain($site->content()->get('title'));
    }

    public static function plain(Field $field): string
    {
        $value = $field->value();
        if (!is_string($value)) {
            return '';
        }

        $text = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }

    public static function excerpt(string $text, int $length): string
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        $cut = mb_substr($text, 0, $length - 1);
        $cut = preg_replace('/\s+\S*$/u', '', $cut) ?? $cut;

        return rtrim($cut) . '…';
    }

    /**
     * @return list<array{hreflang: string, href: string}>
     */
    public static function alternates(Page $page, App $kirby): array
    {
        $links = [];

        foreach ($kirby->languages() as $language) {
            $links[] = [
                'hreflang' => $language->code(),
                'href' => $page->url($language->code()),
            ];
        }

        $default = $kirby->defaultLanguage();
        if ($default instanceof \Kirby\Cms\Language) {
            $links[] = [
                'hreflang' => 'x-default',
                'href' => $page->url($default->code()),
            ];
        }

        return $links;
    }

    /**
     * @return array<string, mixed>
     */
    public static function graph(Page $page, Site $site, App $kirby): array
    {
        $language = $kirby->language();
        $lang = $language?->code() ?? 'de';
        $home = $site->url($lang);
        $publisher = self::plain($site->content()->get('author'));
        if ($publisher === '') {
            $publisher = self::plain($site->content()->get('title'));
        }

        $graph = [
            [
                '@type' => 'WebSite',
                '@id' => $home . '#website',
                'url' => $home,
                'name' => self::plain($site->content()->get('title')),
                'description' => self::plain($site->content()->get('description')),
                'inLanguage' => $lang,
                'publisher' => ['@id' => $home . '#organization'],
            ],
            [
                '@type' => 'Organization',
                '@id' => $home . '#organization',
                'name' => $publisher,
                'url' => $home,
            ],
            self::breadcrumbs($page, $site, $lang),
        ];

        $template = $page->intendedTemplate()->name();

        if ($template === 'article') {
            $graph[] = self::article($page, $site, $lang, $publisher);
        }

        if ($template === 'blog') {
            $graph[] = [
                '@type' => 'Blog',
                '@id' => $page->url($lang) . '#blog',
                'name' => self::plain($page->title()),
                'description' => self::description($page, $site),
                'url' => $page->url($lang),
                'inLanguage' => $lang,
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function breadcrumbs(Page $page, Site $site, string $lang): array
    {
        $items = [];
        $position = 1;
        $parents = [];

        foreach ($page->parents() as $parent) {
            $parents[] = $parent;
        }

        foreach (array_reverse($parents) as $parent) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $position,
                'name' => self::plain($parent->title()),
                'item' => $parent->url($lang),
            ];
            $position++;
        }

        $items[] = [
            '@type' => 'ListItem',
            'position' => $position,
            'name' => $page->isHomePage() ? self::plain($site->content()->get('title')) : self::plain($page->title()),
            'item' => $page->url($lang),
        ];

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function article(Page $page, Site $site, string $lang, string $publisher): array
    {
        $rawDate = $page->content()->get('date')->value();
        $published = null;
        if (is_string($rawDate) && $rawDate !== '') {
            $timestamp = strtotime($rawDate);
            if ($timestamp !== false) {
                $published = date('c', $timestamp);
            }
        }

        // With date.handler = intl, format strings are ICU patterns. No format returns a timestamp.
        $modified = $page->modified();
        $modifiedIso = is_int($modified) ? date('c', $modified) : null;

        return [
            '@type' => 'BlogPosting',
            '@id' => $page->url($lang) . '#article',
            'headline' => self::plain($page->title()),
            'description' => self::description($page, $site),
            'datePublished' => $published,
            'dateModified' => $modifiedIso,
            'inLanguage' => $lang,
            'mainEntityOfPage' => $page->url($lang),
            'author' => [
                '@type' => 'Organization',
                'name' => $publisher,
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => self::plain($site->content()->get('title')),
            ],
        ];
    }
}
