<?php
require __DIR__ . '/guard_admin_only.php';

header('Content-Type: application/json');

try {
    $title = trim($_POST['title'] ?? '');
    $desc  = trim($_POST['description'] ?? '');

    if ($title === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'REQUIRED']);
        exit;
    }

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'NO_FILE']);
        exit;
    }

    $uploadDir = dirname(__DIR__) . '/uploads/gallery';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $ext  = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $name = 'gal_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = $uploadDir . '/' . $name;

    if (!move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
        throw new Exception('move_failed');
    }

    $url = 'uploads/gallery/' . $name;

    $pdo = db();
    $st = $pdo->prepare("
        INSERT INTO gallery_images (title, url, description)
        VALUES (?,?,?)
    ");
    $st->execute([$title, $url, $desc]);

    echo json_encode(['ok' => true, 'url' => $url]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => 'SERVER',
        'detail'=> $e->getMessage()
    ]);
}
