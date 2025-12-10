<?php
require __DIR__ . '/guard_admin_only.php';

header('Content-Type: application/json');

try {
    $pdo = db();

    $in = json_decode(file_get_contents('php://input'), true) ?? [];

    $id       = (int)($in['id'] ?? 0);
    $username = trim($in['username'] ?? '');
    $role     = trim($in['role'] ?? 'editor');
    $password = $in['password'] ?? '';

    if ($username === '') {
        echo json_encode(['ok' => false, 'error' => 'USERNAME_REQUIRED']);
        exit;
    }

    // kalau mau pakai viewer juga, pastikan kolom role di DB sudah ENUM('admin','editor','viewer')
    $allowedRoles = ['admin', 'editor', 'viewer'];
    if (!in_array($role, $allowedRoles, true)) {
        echo json_encode(['ok' => false, 'error' => 'ROLE_INVALID']);
        exit;
    }

    if ($id > 0) {
        // update user
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $st = $pdo->prepare("UPDATE users SET username=?, role=?, password_hash=? WHERE id=?");
            $st->execute([$username, $role, $hash, $id]);
        } else {
            $st = $pdo->prepare("UPDATE users SET username=?, role=? WHERE id=?");
            $st->execute([$username, $role, $id]);
        }
    } else {
        // insert user baru
        if ($password === '') {
            echo json_encode(['ok' => false, 'error' => 'PASSWORD_REQUIRED']);
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?,?,?)");
        $st->execute([$username, $hash, $role]);
        $id = (int)$pdo->lastInsertId();
    }

    echo json_encode(['ok' => true, 'id' => $id]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        // duplikat username (UNIQUE)
        echo json_encode(['ok' => false, 'error' => 'USERNAME_EXISTS']);
    } else {
        echo json_encode(['ok' => false, 'error' => 'DB', 'detail' => $e->getMessage()]);
    }
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'error' => 'SERVER', 'detail' => $e->getMessage()]);
}
