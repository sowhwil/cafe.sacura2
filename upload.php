<?php
session_start();
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    http_response_code(403); echo "Zugriff verweigert"; exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['image'])) {
    echo "Keine Datei"; exit;
}

$up = $_FILES['image'];

if ($up['error'] !== UPLOAD_ERR_OK) {
    echo "Upload-Fehler"; exit;
}

// Sicherheitschecks
$allowed = ['image/jpeg','image/png','image/webp'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $up['tmp_name']);
finfo_close($finfo);

if (!in_array($mime, $allowed)) {
    echo "Nur JPG/PNG/WEBP erlaubt.";
    exit;
}

if ($up['size'] > 5 * 1024 * 1024) {
    echo "Datei zu groß (>5MB).";
    exit;
}

// Sicheren Dateinamen erzeugen
$ext = strtolower(pathinfo($up['name'], PATHINFO_EXTENSION));
$hash = bin2hex(random_bytes(10));
$filename = $hash . '.' . $ext;

$destDir = __DIR__ . '/uploads';
if (!is_dir($destDir)) mkdir($destDir, 0755, true);

$dest = $destDir . '/' . $filename;
if (!move_uploaded_file($up['tmp_name'], $dest)) {
    echo "Speichern fehlgeschlagen"; exit;
}

// Optional: Thumbnail erzeugen (nicht zwingend). Antwort:
echo "Erfolgreich hochgeladen: " . htmlspecialchars($filename);
?>
