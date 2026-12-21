<?php
/** @var Kirby\Cms\App $kirby */
/** @var Kirby\Cms\Site $site */
/** @var Kirby\Cms\Page $page */

$items = [
    ['url' => $site->url(), 'label' => t('nav.home'), 'current' => $page->isHomePage()],
    ['url' => page('blog')?->url() ?? url('blog'), 'label' => t('nav.blog'), 'current' => $page->id() === 'blog' || $page->parentId() === 'blog'],
    ['url' => page('about')?->url() ?? url('about'), 'label' => t('nav.about'), 'current' => $page->id() === 'about'],
];
?>
<header class="border-b border-line bg-paper/95">
  <div class="mx-auto flex w-full max-w-3xl items-center justify-between gap-4 px-5 py-4">
    <a class="font-serif text-xl tracking-tight text-ink no-underline" href="<?= esc($site->url()) ?>">
      <?= esc($site->title()) ?>
    </a>

    <nav class="hidden items-center gap-6 md:flex" aria-label="<?= esc(t('menu')) ?>">
      <?php foreach ($items as $item): ?>
      <a
        class="text-sm no-underline hover:underline <?= $item['current'] ? 'font-semibold' : '' ?>"
        href="<?= esc($item['url']) ?>"
        <?= $item['current'] ? 'aria-current="page"' : '' ?>
      ><?= esc($item['label']) ?></a>
      <?php endforeach ?>
      <?php snippet('languages') ?>
    </nav>

    <div class="md:hidden" x-data="siteNav" @keydown.escape.window="close()">
      <button
        class="rounded border border-line px-3 py-2 text-sm"
        type="button"
        @click="toggle()"
        :aria-expanded="open.toString()"
        aria-controls="mobile-nav"
        :aria-label="open ? '<?= esc(t('menu.close'), 'attr') ?>' : '<?= esc(t('menu.open'), 'attr') ?>'"
      ><?= esc(t('menu')) ?></button>
      <div
        id="mobile-nav"
        class="absolute right-5 z-20 mt-2 w-56 rounded border border-line bg-paper p-4 shadow-sm"
        x-show="open"
        x-cloak
        x-trap.noscroll="open"
        @click.outside="close()"
      >
        <nav class="flex flex-col gap-3" aria-label="<?= esc(t('menu')) ?>">
          <?php foreach ($items as $item): ?>
          <a class="no-underline" href="<?= esc($item['url']) ?>" <?= $item['current'] ? 'aria-current="page"' : '' ?>><?= esc($item['label']) ?></a>
          <?php endforeach ?>
          <?php snippet('languages') ?>
        </nav>
      </div>
    </div>
  </div>
</header>
