<?php
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(16));

$old = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $_) {
        $old[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    }
    $token = is_string($_POST['token'] ?? null) ? $_POST['token'] : '';

    if (!hash_equals($_SESSION['token'], $token)) $errors[] = 'Your session expired. Please send again.';
    if (!empty($_POST['website']))                $errors[] = 'Message rejected.'; // spam trap
    if ($old['name'] === '' || strlen($old['name']) > 100)          $errors[] = 'Enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))          $errors[] = 'Enter a valid email address.';
    if ($old['message'] === '' || strlen($old['message']) > 3000)   $errors[] = 'Enter a message of up to 3000 characters.';

    if (!$errors) {
        // The first line stops anyone reading the file through a browser.
        $file = __DIR__ . '/data/messages.php';
        if (!file_exists($file)) @file_put_contents($file, "<?php exit; ?>\n", LOCK_EX);
        $line = json_encode(['date' => date('c')] + $old, JSON_INVALID_UTF8_SUBSTITUTE) . "\n";
        if (@file_put_contents($file, $line, FILE_APPEND | LOCK_EX) !== false) {
            header('Location: contact.php?sent=1');
            exit;
        }
        $errors[] = 'We could not save your message. Please email or call us.';
    }
}

require __DIR__ . '/includes/header.php';
?>
<section class="wrap block narrow">
  <h1>Contact us</h1>
  <?php if (isset($_GET['sent'])): ?>
    <p class="notice ok" role="status">Thank you. Your message has been received.</p>
  <?php endif; ?>
  <?php foreach ($errors as $error): ?>
    <p class="notice bad" role="alert"><?= e($error) ?></p>
  <?php endforeach; ?>
  <form method="post" action="contact.php">
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <input class="trap" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
    <label>Name <input type="text" name="name" maxlength="100" required value="<?= e($old['name']) ?>"></label>
    <label>Email <input type="email" name="email" required value="<?= e($old['email']) ?>"></label>
    <label>Message <textarea name="message" rows="6" maxlength="3000" required><?= e($old['message']) ?></textarea></label>
    <button class="btn" type="submit">Send message</button>
  </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
