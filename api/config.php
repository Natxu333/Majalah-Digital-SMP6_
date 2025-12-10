<?php
$DB_HOST='127.0.0.1';
$DB_NAME='smp6_magazine';
$DB_USER='root';
$DB_PASS='';

$CONTENT_JSON = dirname(__DIR__) . '/data/content.json';

function db() {
    static $pdo = null;
    global $DB_HOST,$DB_NAME,$DB_USER,$DB_PASS;

    if ($pdo === null) {
        $pdo = new PDO(
            "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
            $DB_USER,
            $DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
    return $pdo;
}

function start_secure_session(){
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }
}

function client_ip(){
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}
