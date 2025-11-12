<?php
// Speichere Kontaktanfragen in ../data/messages.txt (außerhalb public)
$dataDir = __DIR__ . '/../data';
if (!is_dir($dataDir)) mkdir($dataDir, 0755, true);
$logFile = $dataDir . '/messages.txt';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); echo "Methode nicht erlaubt"; exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$msg = trim($_POST['message'] ?? '');
$gdpr = isset($_POST['gdpr']);

if (!$name || !$email || !$msg || !$gdpr || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400); echo "Bitte alle Felder korrekt ausfüllen."; exit;
}

$entry = "[" . date('c') . "]\nName: $name\nEmail: $email\nNachricht:\n$msg\n---\n";
file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);

// Optional: Mail versenden (konfiguriert via Server)
$to = 'info@cafesakura.de';
$subject = 'Kontaktformular: ' . $name;
$headers = "From: no-reply@cafesakura.de\r\nReply-To: " . $email . "\r\nContent-type: text/plain; charset=utf-8\r\n";
// @mail($to, $subject, $msg . "\n\nKontakt: $name <$email>", $headers);

echo "Danke! Ihre Nachricht wurde gespeichert und weitergeleitet (sofern konfiguriert).";
?>
