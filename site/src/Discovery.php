<?php

declare(strict_types=1);

namespace Demo;

use Kirby\Cms\App;
use Kirby\Cms\Page;
use Kirby\Cms\Response;

final class Discovery
{
    public static function robots(App $kirby): Response
    {
        $sitemap = $kirby->site()->url() . '/sitemap.xml';
        $body = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /panel',
            'Disallow: /panel/',
            '',
            'Sitemap: ' . $sitemap,
            '',
        ]);

        return new Response($body, 'text/plain');
    }

    public static function llms(App $kirby): Response
    {
        $site = $kirby->site();
        $lines = [
            '# ' . Seo::plain($site->content()->get('title')),
            '',
            '> ' . Seo::plain($site->content()->get('description')),
            '',
            'Sprachen / Languages: Deutsch (Standard), English.',
            '',
            '## Seiten',
            '',
        ];

        foreach ($kirby->languages() as $language) {
            $code = $language->code();
            $lines[] = '### ' . $language->name();
            $lines[] = '';

            $home = $site->homePage();
            if ($home instanceof \Kirby\Cms\Page) {
                $lines[] = '- [' . self::title($home, $code) . '](' . $home->url($code) . ')';
            }

            foreach ($site->children()->listed() as $page) {
                $lines[] = '- [' . self::title($page, $code) . '](' . $page->url($code) . ')';
                foreach ($page->children()->listed() as $child) {
                    $lines[] = '  - [' . self::title($child, $code) . '](' . $child->url($code) . ')';
                }
            }

            $lines[] = '';
        }

        $lines[] = '## Optional';
        $lines[] = '';
        $lines[] = '- [Sitemap](' . $site->url() . '/sitemap.xml)';
        $lines[] = '';

        return new Response(implode("\n", $lines), 'text/plain');
    }

    public static function securityTxt(App $kirby): Response
    {
        $contact = Seo::plain($kirby->site()->content()->get('email'));
        if ($contact === '') {
            $contact = 'mailto:security@example.test';
        } elseif (!str_starts_with($contact, 'mailto:') && !str_starts_with($contact, 'https://')) {
            $contact = 'mailto:' . $contact;
        }

        $expires = gmdate('Y-m-d\TH:i:s\Z', time() + 60 * 60 * 24 * 180);
        $body = implode("\n", [
            'Contact: ' . $contact,
            'Expires: ' . $expires,
            'Preferred-Languages: de, en',
            'Canonical: ' . $kirby->site()->url() . '/.well-known/security.txt',
            '',
        ]);

        return new Response($body, 'text/plain');
    }

    public static function changePassword(): Response
    {
        return Response::redirect('/panel', 302);
    }

    private static function title(Page $page, string $language): string
    {
        $title = $page->content($language)->get('title')->value();

        return is_string($title) && $title !== '' ? $title : $page->slug($language);
    }
}
