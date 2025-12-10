<?php
require __DIR__.'/config.php';

header('Content-Type: application/json');

$in = json_decode(file_get_contents('php://input'), true) ?? [];

$name = trim($in['name'] ?? '');
$email = trim($in['email'] ?? '');
$message = trim($in['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
    echo json_encode(['ok' => false, 'error' => 'REQUIRED']);
    exit;
}

// Email tujuan kamu
$to = "aidilamal86@gmail.com";  // ← ganti ini bro!

$subject = "Pesan Baru dari Pengunjung SMP 6";
$body = "Nama: $name\nEmail: $email\nPesan:\n$message";
$headers = "From: $email\r\nReply-To: $email";

$sent = mail($to, $subject, $body, $headers);

echo json_encode(['ok' => $sent ? true : false]);
