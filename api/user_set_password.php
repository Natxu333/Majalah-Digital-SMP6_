<?php
require __DIR__ . '/guard_admin_only.php';

header('Content-Type: application/json');

try {
    $pdo = db();

    $in = json_decode(file_get_contents('php://input'), true) ?? [];
    $id = (int)($in['id'] ?? 0);
    $password = $in['password'] ?? '';

    if ($id <= 0 || $password === '') {
        echo json_encode(['ok' => false, 'error' => 'REQUIRED']);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $st = $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?");
    $st->execute([$hash, $id]);

    echo json_encode(['ok' => true]);
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'error' => 'SERVER', 'detail' => $e->getMessage()]);
}
