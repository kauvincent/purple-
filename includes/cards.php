<div class="grid">
  <?php foreach ($services as [$title, $text]): ?>
    <article class="card"><h3><?= e($title) ?></h3><p><?= e($text) ?></p></article>
  <?php endforeach; ?>
</div>
