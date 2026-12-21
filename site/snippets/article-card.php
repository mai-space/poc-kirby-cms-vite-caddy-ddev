<?php
/** @var Kirby\Cms\Page $article */
$iso = $article instanceof ArticlePage ? $article->publishedIso() : '';
$label = $article instanceof ArticlePage ? $article->publishedLabel() : '';
$summary = $article instanceof ArticlePage ? $article->summary() : '';
?>
<article class="border-b border-line pb-6">
  <?php if ($iso !== ''): ?>
  <p class="text-sm text-muted"><time datetime="<?= esc($iso) ?>"><?= esc($label) ?></time></p>
  <?php endif ?>
  <h3 class="mt-1 font-serif text-2xl">
    <a class="text-ink no-underline hover:underline" href="<?= esc($article->url()) ?>"><?= esc($article->title()) ?></a>
  </h3>
  <?php if ($summary !== ''): ?>
  <p class="mt-2 text-muted"><?= esc($summary) ?></p>
  <?php endif ?>
  <p class="mt-3"><a href="<?= esc($article->url()) ?>"><?= esc(t('read')) ?></a></p>
</article>
