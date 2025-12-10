<?php
require __DIR__ . '/config.php';

start_secure_session();

// cek sudah login atau belum
if (!isset($_SESSION['uid'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'error' => 'UNAUTHORIZED']);
    exit;
}

// cek role user di database
$st = db()->prepare('SELECT role FROM users WHERE id = ?');
$st->execute([$_SESSION['uid']]);
$role = $st->fetchColumn();

// kalau bukan admin → tolak
if ($role !== 'admin') {
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'error' => 'FORBIDDEN']);
    exit;
}
