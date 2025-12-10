<?php
require __DIR__ . '/config.php';

start_secure_session();

header('Content-Type: application/json');

$isLoggedIn = isset($_SESSION['uid']);

echo json_encode([
    'ok'   => $isLoggedIn,
    'user' => $isLoggedIn ? ($_SESSION['uname'] ?? null) : null,
    'role' => $isLoggedIn ? ($_SESSION['role'] ?? null) : null
]);
