<?php
/**
 * GET /tutubakes/api/health.php
 * Memeriksa status PHP dan koneksi database MySQL/MariaDB.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/db.php';

try {
    $pdo = get_db();
    $stmt = $pdo->query('SELECT COUNT(*) AS total FROM products');
    $row = $stmt->fetch();

    json_response([
        'ok'             => true,
        'app'            => APP_NAME,
        'base_url'       => BASE_URL,
        'php_version'    => PHP_VERSION,
        'db_connected'   => true,
        'db_name'        => DB_NAME,
        'products_count' => (int) ($row['total'] ?? 0),
        'timestamp'      => date('c'),
    ]);
} catch (Throwable $e) {
    json_response([
        'ok'           => false,
        'app'          => APP_NAME,
        'php_version'  => PHP_VERSION,
        'db_connected' => false,
        'message'      => 'Gagal terhubung ke database. Pastikan MySQL berjalan dan schema.sql sudah diimpor.',
        'timestamp'    => date('c'),
    ], 500);
}
