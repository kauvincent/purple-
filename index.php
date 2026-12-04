<?php require __DIR__ . '/includes/header.php'; ?>
<section class="hero">
  <div class="wrap">
    <h1><?= e($site['tagline']) ?></h1>
    <p><?= e($site['intro']) ?></p>
    <a class="btn" href="contact.php">Get started</a>
    <a class="btn ghost" href="services.php">Our services</a>
  </div>
</section>
<section class="wrap block">
  <h2>What we offer</h2>
  <?php require __DIR__ . '/includes/cards.php'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
