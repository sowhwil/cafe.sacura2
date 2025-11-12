<?php
session_start();
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: admin_login.php'); exit;
}
?>
<!doctype html>
<html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin — Upload</title><link rel="stylesheet" href="css/styles.css"></head>
<body>
  <main class="container">
    <h1>Admin — Bilder hochladen</h1>
    <form action="upload.php" method="post" enctype="multipart/form-data">
      <label>Bild auswählen</label>
      <input type="file" name="image" accept="image/*" required>
      <button type="submit">Hochladen</button>
    </form>
    <p><a href="gallery.html">Galerie ansehen</a> | <a href="logout.php">Logout</a></p>
  </main>
</body></html>
