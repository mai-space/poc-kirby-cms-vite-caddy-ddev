<?php snippet('header') ?>
<article>
  <h1 class="font-serif text-4xl leading-tight"><?= esc(t('error.title')) ?></h1>
  <p class="mt-4"><?= esc(t('error.text')) ?></p>
  <p class="mt-6"><a href="<?= esc(site()->url()) ?>"><?= esc(t('nav.home')) ?></a></p>
</article>
<?php snippet('footer') ?>
