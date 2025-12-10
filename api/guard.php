<?php
require __DIR__ . '/config.php';

start_secure_session();

// Jika belum login
if (!isset($_SESSION['uid'])) {
    http_response_code(401);
    header('Content-Type: application/json');

    echo json_encode([
        'ok'    => false,
        'error' => 'UNAUTHORIZED',
    ]);

    exit;
}
