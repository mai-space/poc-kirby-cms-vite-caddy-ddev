<?php /** @var Kirby\Cms\App $kirby */ ?>
<nav class="flex items-center gap-2" aria-label="<?= esc(t('language')) ?>">
  <?php foreach ($kirby->languages() as $language): ?>
  <a
    class="text-sm no-underline <?= $kirby->language()?->code() === $language->code() ? 'font-semibold underline' : 'hover:underline' ?>"
    href="<?= esc($kirby->page()?->url($language->code()) ?? $language->url()) ?>"
    hreflang="<?= esc($language->code()) ?>"
    lang="<?= esc($language->code()) ?>"
    <?= $kirby->language()?->code() === $language->code() ? 'aria-current="true"' : '' ?>
  ><?= esc($language->name()) ?></a>
  <?php endforeach ?>
</nav>
