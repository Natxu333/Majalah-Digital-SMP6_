<?php
require __DIR__ . '/guard_admin_only.php';

header('Content-Type: application/json');

try {
    $pdo = db();

    $in = json_decode(file_get_contents('php://input'), true) ?? [];
    $id = (int)($in['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['ok' => false, 'error' => 'ID_REQUIRED']);
        exit;
    }

    // tidak boleh hapus diri sendiri
    if ($id === (int)($_SESSION['uid'] ?? 0)) {
        echo json_encode(['ok' => false, 'error' => 'CANNOT_DELETE_SELF']);
        exit;
    }

    $st = $pdo->prepare("DELETE FROM users WHERE id=?");
    $st->execute([$id]);

    echo json_encode(['ok' => true]);
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'error' => 'SERVER', 'detail' => $e->getMessage()]);
}
