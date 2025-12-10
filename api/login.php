<?php
require __DIR__ . '/config.php';

header('Content-Type: application/json');

try {
    start_secure_session();

    // Ambil input JSON
    $in = json_decode(file_get_contents('php://input'), true) ?? [];
    $username = trim($in['username'] ?? '');
    $password = $in['password'] ?? '';

    if ($username === '' || $password === '') {
        echo json_encode(['ok' => false, 'error' => 'REQUIRED']);
        exit;
    }

    $pdo = db();

    // (opsional) tabel login_attempts boleh kamu tambahin lagi nanti, sementara kita simple dulu
    $stmt = $pdo->prepare("SELECT id, password_hash, role FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $userRow = $stmt->fetch(PDO::FETCH_ASSOC);

    $isValid = $userRow && password_verify($password, $userRow['password_hash']);

    if (!$isValid) {
        echo json_encode(['ok' => false, 'error' => 'INVALID']);
        exit;
    }

    // set session
    $_SESSION['uid']   = (int)$userRow['id'];
    $_SESSION['uname'] = $username;
    $_SESSION['role']  = $userRow['role'];

    echo json_encode([
        'ok'   => true,
        'user' => $username,
        'role' => $userRow['role']
    ]);
} catch (Throwable $e) {
    // Biar kalau ada masalah DB kelihatan
    echo json_encode([
        'ok'    => false,
        'error' => 'SERVER',
        'detail'=> $e->getMessage()
    ]);
}
