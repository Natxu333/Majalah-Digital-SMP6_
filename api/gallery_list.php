<?php
require __DIR__ . '/config.php';

header('Content-Type: application/json');

try {
    $pdo = db();

    // ambil parameter paging & pencarian
    $limit  = isset($_GET['limit'])  ? (int) $_GET['limit']  : 12;
    $offset = isset($_GET['offset']) ? (int) $_GET['offset'] : 0;
    $q      = trim($_GET['q'] ?? '');

    // batas wajar biar nggak kebanyakan
    if ($limit < 1)  $limit = 1;
    if ($limit > 50) $limit = 50;
    if ($offset < 0) $offset = 0;

    // query utama
    if ($q !== '') {
        $sql = "SELECT id, title, url, description, created_at
                FROM gallery_images
                WHERE title LIKE :q OR description LIKE :q
                ORDER BY created_at DESC
                LIMIT :limit OFFSET :offset";
        $st = $pdo->prepare($sql);
        $like = '%' . $q . '%';
        $st->bindValue(':q', $like, PDO::PARAM_STR);
    } else {
        $sql = "SELECT id, title, url, description, created_at
                FROM gallery_images
                ORDER BY created_at DESC
                LIMIT :limit OFFSET :offset";
        $st = $pdo->prepare($sql);
    }

    $st->bindValue(':limit',  $limit,  PDO::PARAM_INT);
    $st->bindValue(':offset', $offset, PDO::PARAM_INT);
    $st->execute();
    $items = $st->fetchAll(PDO::FETCH_ASSOC);

    // (opsional) hitung total untuk keperluan lain
    $total = 0;
    if ($q !== '') {
        $cst = $pdo->prepare("SELECT COUNT(*) FROM gallery_images
                              WHERE title LIKE :q OR description LIKE :q");
        $cst->bindValue(':q', $like, PDO::PARAM_STR);
        $cst->execute();
        $total = (int) $cst->fetchColumn();
    } else {
        $total = (int) $pdo->query("SELECT COUNT(*) FROM gallery_images")->fetchColumn();
    }

    echo json_encode([
        'ok'    => true,
        'items' => $items,
        'total' => $total,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => 'SERVER',
        'detail'=> $e->getMessage(), // bisa dihapus kalau nggak mau bocorin detail
    ]);
}
