<?php
require __DIR__ . '/config.php';

start_secure_session();

// Jika belum login
if (!isset($_SESSION['uid'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode([
        'ok'    => false,
        'error' => 'UNAUTHORIZED'
    ]);
    exit;
}

// Ambil role user
$pdo = db();
$st = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$st->execute([$_SESSION['uid']]);
$role = $st->fetchColumn();

// Jika role bukan admin/editor → tolak
if (!in_array($role, ['admin', 'editor'], true)) {
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode([
        'ok'    => false,
        'error' => 'FORBIDDEN'
    ]);
    exit;
}
