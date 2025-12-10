<?php
require __DIR__ . '/guard_admin_only.php';

header('Content-Type: application/json');

try {
    $in = json_decode(file_get_contents('php://input'), true) ?? [];

    $id           = (int)($in['id'] ?? 0);
    $slug         = trim($in['slug'] ?? '');
    $title        = trim($in['title'] ?? '');
    $category     = trim($in['category'] ?? 'cerpen');
    $excerpt      = trim($in['excerpt'] ?? '');
    $body_html    = (string)($in['body_html'] ?? '');
    $cover_url    = trim($in['cover_url'] ?? '');
    $is_published = (int)($in['is_published'] ?? 1);

    if ($slug === '' || $title === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'REQUIRED']);
        exit;
    }

    $pdo = db();

    if ($id > 0) {
        // update
        $st = $pdo->prepare("
            UPDATE articles
               SET slug = ?, title = ?, category = ?, excerpt = ?,
                   body_html = ?, cover_url = ?, is_published = ?
             WHERE id = ?
        ");
        $st->execute([
            $slug, $title, $category, $excerpt,
            $body_html, $cover_url, $is_published, $id
        ]);
    } else {
        // insert
        $st = $pdo->prepare("
            INSERT INTO articles
              (slug, title, category, excerpt, body_html, cover_url, is_published)
            VALUES (?,?,?,?,?,?,?)
        ");
        $st->execute([
            $slug, $title, $category, $excerpt,
            $body_html, $cover_url, $is_published
        ]);
        $id = (int)$pdo->lastInsertId();
    }

    // regenerate content.json untuk front-end
    global $CONTENT_JSON;

    $st = $pdo->query("
        SELECT slug, title, category, excerpt, body_html, cover_url, created_at
          FROM articles
         WHERE is_published = 1
         ORDER BY created_at DESC
    ");
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);

    $articles = [];
    foreach ($rows as $r) {
        $articles[] = [
            'slug'  => $r['slug'],
            'title' => $r['title'],
            'category' => $r['category'],
            'desc'  => $r['excerpt'],
            'img'   => $r['cover_url'] !== '' ? $r['cover_url'] : 'assets/logo.svg',
            'body'  => $r['body_html'],
            'date'  => date('c', strtotime($r['created_at'])),
        ];
    }

    // backup lama
    $backupDir = dirname(__DIR__) . '/backups';
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0775, true);
    }
    if (file_exists($CONTENT_JSON)) {
        @copy($CONTENT_JSON, $backupDir . '/content_' . date('Ymd_His') . '.json');
    }

    file_put_contents(
        $CONTENT_JSON,
        json_encode(['articles' => $articles], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );

    echo json_encode(['ok' => true, 'id' => $id]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => 'SERVER',
        'detail'=> $e->getMessage()
    ]);
}
