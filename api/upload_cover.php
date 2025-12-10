<?php
require __DIR__ . '/guard_admin_only.php'; 

header('Content-Type: application/json');

// Pastikan folder tujuan ada
$baseDir = dirname(__DIR__) . '/uploads/covers';
if (!is_dir($baseDir)) {
    mkdir($baseDir, 0775, true);
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['ok' => false, 'error' => 'NO_FILE']);
    exit;
}

$f = $_FILES['file'];

$allowed = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $f['tmp_name']);
finfo_close($finfo);

if (!isset($allowed[$mime])) {
    echo json_encode(['ok' => false, 'error' => 'BAD_TYPE']);
    exit;
}

// batas ukuran 3MB
if ($f['size'] > 3 * 1024 * 1024) {
    echo json_encode(['ok' => false, 'error' => 'TOO_LARGE']);
    exit;
}

$ext  = $allowed[$mime];
$name = 'cover_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$dest = $baseDir . '/' . $name;

if (!move_uploaded_file($f['tmp_name'], $dest)) {
    echo json_encode(['ok' => false, 'error' => 'MOVE_FAIL']);
    exit;
}

// URL relatif untuk dipakai di front-end
$url = 'uploads/covers/' . $name;

echo json_encode([
    'ok'  => true,
    'url' => $url
]);
