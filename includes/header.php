<?php
require_once __DIR__ . '/../config.php';
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$page = basename($_SERVER['SCRIPT_NAME']);
$nav = ['index.php' => 'Home', 'services.php' => 'Services', 'about.php' => 'About', 'contact.php' => 'Contact'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($nav[$page] ?? 'Home') ?> | <?= e($site['name']) ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="top">
  <div class="wrap bar">
    <a class="logo" href="index.php"><?= e($site['name']) ?></a>
    <nav>
      <?php foreach ($nav as $file => $label): ?>
        <a href="<?= $file ?>"<?= $page === $file ? ' class="active" aria-current="page"' : '' ?>><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main>
