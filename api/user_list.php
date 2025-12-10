<?php
require __DIR__ . '/guard_admin_only.php';

header('Content-Type: application/json');

try {
    $pdo = db();

    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $q  = trim($_GET['q'] ?? '');

    if ($id > 0) {
        // ambil 1 user untuk form edit
        $st = $pdo->prepare("SELECT id, username, role, created_at FROM users WHERE id = ?");
        $st->execute([$id]);
        $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    } else {
        if ($q !== '') {
            $st = $pdo->prepare("SELECT id, username, role, created_at FROM users WHERE username LIKE ? ORDER BY id ASC");
            $st->execute(['%' . $q . '%']);
        } else {
            $st = $pdo->query("SELECT id, username, role, created_at FROM users ORDER BY id ASC");
        }
        $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    }

    echo json_encode([
        'ok'    => true,
        'items' => $rows
    ]);
} catch (Throwable $e) {
    echo json_encode([
        'ok'    => false,
        'error' => 'SERVER',
        'detail'=> $e->getMessage()
    ]);
}
