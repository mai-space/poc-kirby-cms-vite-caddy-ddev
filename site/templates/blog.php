<?php snippet('header') ?>
<?php
/** @var Kirby\Cms\Page $page */
/** @var Kirby\Cms\Pages $articles */
?>
<h1 class="font-serif text-4xl leading-tight"><?= esc($page->title()) ?></h1>
<?php if ($page->intro()->isNotEmpty()): ?>
<p class="mt-4 text-lg text-muted"><?= esc($page->intro()) ?></p>
<?php endif ?>

<ul class="mt-10 grid gap-6">
  <?php foreach ($articles as $article): ?>
  <li>
    <?php snippet('article-card', ['article' => $article]) ?>
  </li>
  <?php endforeach ?>
</ul>
<?php snippet('footer') ?>
