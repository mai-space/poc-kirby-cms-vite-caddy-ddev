<?php
/** @var Kirby\Cms\App $kirby */
/** @var Kirby\Cms\Page $page */
/** @var Kirby\Cms\Site $site */

$language = $kirby->language();
$lang = $language?->code() ?? 'de';
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>" dir="<?= esc($language?->direction() ?? 'ltr') ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($page->isHomePage() ? $site->title() : $page->title() . ' · ' . $site->title()) ?></title>
  <meta name="description" content="<?= esc(\Demo\Seo::description($page, $site)) ?>">
  <link rel="icon" href="<?= esc(url('favicon.svg')) ?>" type="image/svg+xml">
  <link rel="canonical" href="<?= esc($page->url($lang)) ?>">
  <?php foreach (\Demo\Seo::alternates($page, $kirby) as $alternate): ?>
  <link rel="alternate" hreflang="<?= esc($alternate['hreflang']) ?>" href="<?= esc($alternate['href']) ?>">
  <?php endforeach ?>
  <meta property="og:type" content="<?= $page->intendedTemplate()->name() === 'article' ? 'article' : 'website' ?>">
  <meta property="og:title" content="<?= esc($page->isHomePage() ? $site->title() : $page->title()) ?>">
  <meta property="og:description" content="<?= esc(\Demo\Seo::description($page, $site)) ?>">
  <meta property="og:url" content="<?= esc($page->url($lang)) ?>">
  <meta property="og:locale" content="<?= esc($lang === 'en' ? 'en_GB' : 'de_DE') ?>">
  <meta name="twitter:card" content="summary">
  <meta name="theme-color" content="#1c1915">
  <?= vite()->css('resources/js/app.js') ?>
  <?= vite()->js('resources/js/app.js') ?>
  <script type="application/ld+json"><?= \Demo\Text::json(\Demo\Seo::graph($page, $site, $kirby)) ?></script>
</head>
<body class="min-h-screen bg-paper text-ink antialiased">
  <a class="skip-link" href="#inhalt"><?= esc(t('skip')) ?></a>
  <?php snippet('nav') ?>
  <main id="inhalt" class="mx-auto w-full max-w-3xl px-5 py-10" tabindex="-1">
