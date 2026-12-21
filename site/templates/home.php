<?php snippet('header') ?>
<?php
/** @var Kirby\Cms\Page $page */
/** @var Kirby\Cms\Pages $articles */
?>
<article>
  <h1 class="font-serif text-4xl leading-tight"><?= esc($page->headline()->or($page->title())) ?></h1>
  <div class="prose mt-6"><?= $page->text()->kirbytext() ?></div>
</article>

<?php if ($articles->isNotEmpty()): ?>
<section class="mt-14" aria-labelledby="neueste">
  <div class="flex items-baseline justify-between gap-4">
    <h2 id="neueste" class="font-serif text-2xl"><?= esc(t('latest')) ?></h2>
    <a href="<?= esc(page('blog')?->url() ?? url('blog')) ?>"><?= esc(t('all.posts')) ?></a>
  </div>
  <ul class="mt-6 grid gap-6">
    <?php foreach ($articles as $article): ?>
    <li>
      <?php snippet('article-card', ['article' => $article]) ?>
    </li>
    <?php endforeach ?>
  </ul>
</section>
<?php endif ?>
<?php snippet('footer') ?>
