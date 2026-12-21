<?php snippet('header') ?>
<?php
/** @var ArticlePage $page */
?>
<article>
  <p class="text-sm text-muted">
    <a href="<?= esc($page->parent()?->url() ?? url('blog')) ?>"><?= esc(t('back.blog')) ?></a>
  </p>
  <h1 class="mt-4 font-serif text-4xl leading-tight"><?= esc($page->title()) ?></h1>
  <?php if ($page->publishedIso() !== ''): ?>
  <p class="mt-3 text-sm text-muted">
    <?= esc(t('published')) ?>
    <time datetime="<?= esc($page->publishedIso()) ?>"><?= esc($page->publishedLabel()) ?></time>
  </p>
  <?php endif ?>
  <?php if ($page->intro()->isNotEmpty()): ?>
  <p class="mt-6 text-lg"><?= esc($page->intro()) ?></p>
  <?php endif ?>
  <div class="prose mt-6"><?= $page->text()->kirbytext() ?></div>
</article>
<?php snippet('footer') ?>
