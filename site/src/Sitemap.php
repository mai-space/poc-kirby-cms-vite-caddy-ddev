<?php

declare(strict_types=1);

namespace Demo;

use Kirby\Cms\App;
use Kirby\Cms\Page;
use Kirby\Cms\Pages;

final class Sitemap
{
    public static function xml(App $kirby): string
    {
        $ignore = $kirby->option('sitemap.ignore', ['error']);
        if (!is_array($ignore)) {
            $ignore = ['error'];
        }

        /** @var list<string> $ignore */
        $ignore = array_values(array_filter($ignore, is_string(...)));

        $pages = $kirby->site()->index(true);
        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';

        foreach (self::entries($pages, $ignore, $kirby) as $entry) {
            $xml[] = '  <url>';
            $xml[] = '    <loc>' . Text::xml($entry['loc']) . '</loc>';
            foreach ($entry['alternates'] as $alternate) {
                $xml[] = '    <xhtml:link rel="alternate" hreflang="' . Text::xml($alternate['hreflang']) . '" href="' . Text::xml($alternate['href']) . '" />';
            }
            $xml[] = '    <lastmod>' . Text::xml($entry['lastmod']) . '</lastmod>';
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return implode("\n", $xml) . "\n";
    }

    /**
     * @param Pages<Page> $pages
     * @param list<string> $ignore
     * @return list<array{loc: string, lastmod: string, alternates: list<array{hreflang: string, href: string}>}>
     */
    private static function entries(Pages $pages, array $ignore, App $kirby): array
    {
        $entries = [];

        foreach ($pages as $page) {
            if (in_array($page->id(), $ignore, true)) {
                continue;
            }

            if ($page->isListed() === false && $page->isHomePage() === false) {
                continue;
            }

            // With date.handler = intl, format strings are ICU patterns. No format returns a timestamp.
            $modified = $page->modified();
            $lastmod = is_int($modified) ? gmdate('c', $modified) : gmdate('c');

            foreach ($kirby->languages() as $language) {
                $entries[] = [
                    'loc' => $page->url($language->code()),
                    'lastmod' => $lastmod,
                    'alternates' => Seo::alternates($page, $kirby),
                ];
            }
        }

        return $entries;
    }
}
