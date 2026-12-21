<?php snippet('header') ?>
<?php /** @var Kirby\Cms\Page $page */ ?>
<article>
  <h1 class="font-serif text-4xl leading-tight"><?= esc($page->title()) ?></h1>
  <div class="prose mt-6"><?= $page->text()->kirbytext() ?></div>
</article>
<?php snippet('footer') ?>
