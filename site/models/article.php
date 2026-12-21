<?php

declare(strict_types=1);

use Demo\Seo;
use Kirby\Cms\Page;

class ArticlePage extends Page
{
    public function publishedIso(): string
    {
        $raw = $this->content()->get('date')->value();
        if (!is_string($raw) || $raw === '') {
            return '';
        }

        $timestamp = strtotime($raw);

        return $timestamp === false ? '' : date('Y-m-d', $timestamp);
    }

    public function publishedLabel(): string
    {
        $iso = $this->publishedIso();
        if ($iso === '') {
            return '';
        }

        $timestamp = strtotime($iso);
        if ($timestamp === false) {
            return $iso;
        }

        $locale = kirby()->language()?->code() === 'en' ? 'en_GB' : 'de_DE';
        $formatter = new IntlDateFormatter($locale, IntlDateFormatter::LONG, IntlDateFormatter::NONE);
        $formatted = $formatter->format($timestamp);

        return is_string($formatted) ? $formatted : $iso;
    }

    public function summary(): string
    {
        $intro = Seo::plain($this->content()->get('intro'));
        if ($intro !== '') {
            return $intro;
        }

        return Seo::excerpt(Seo::plain($this->content()->get('text')), 180);
    }
}
