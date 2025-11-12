<?php
session_start();
// In Produktion: Setze HASH sicher an einem Ort außerhalb des Webroots.
// Zur Einrichtung: Erzeuge mit password_hash('DEINPASS', PASSWORD_DEFAULT) und lege den Hash hier ab.
define('ADMIN_HASH', '$2y$10$put_your_hash_here_replace_this');

// Wenn schon eingeloggt, weiter zu admin.php
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
    header('Location: admin.php'); exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw = $_POST['password'] ?? '';
    if (password_verify($pw, ADMIN_HASH)) {
        $_SESSION['is_admin'] = true;
        header('Location: admin.php'); exit;
    } else {
        $msg = 'Falsches Passwort';
    }
}
?>
<!doctype html>
<html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link rel="stylesheet" href="css/styles.css"></head>
<body>
  <main class="container">
    <h1>Admin Login</h1>
    <?php if ($msg): ?><p class="error"><?=htmlspecialchars($msg)?></p><?php endif; ?>
    <form method="post">
      <label>Passwort</label>
      <input type="password" name="password" required>
      <button type="submit">Login</button>
    </form>
    <p><a href="index.html">Zurück zur Website</a></p>
  </main>
</body></html>
