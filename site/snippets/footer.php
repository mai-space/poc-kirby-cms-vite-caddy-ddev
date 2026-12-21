  </main>
  <?php /** @var Kirby\Cms\Site $site */ ?>
  <footer class="border-t border-line">
    <div class="mx-auto flex w-full max-w-3xl flex-col gap-2 px-5 py-8 text-sm text-muted">
      <p><?= esc($site->copyright()->or($site->title())) ?></p>
      <p><?= esc(t('footer.note')) ?></p>
    </div>
  </footer>
</body>
</html>
