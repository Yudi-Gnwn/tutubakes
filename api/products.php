<?php
/**
 * GET /tutubakes/api/products.php
 * Mengambil katalog produk aktif dengan filter ?category= dan ?search=
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['ok' => false, 'message' => 'Metode tidak diizinkan.'], 405);
}

try {
    $pdo = get_db();

    $category = trim((string) ($_GET['category'] ?? ''));
    $search   = trim((string) ($_GET['search'] ?? ''));

    $sql = 'SELECT id, slug, name, category, category_label, description, serving_info,
                   flavor_info, shelf_life, price, stock, badge, image_path, is_active
            FROM products
            WHERE is_active = 1';
    $params = [];

    if ($category !== '' && strtolower($category) !== 'all' && strtolower($category) !== 'semua') {
        $sql .= ' AND category = :category';
        $params[':category'] = $category;
    }

    if ($search !== '') {
        $sql .= ' AND (name LIKE :search_name OR description LIKE :search_desc OR category_label LIKE :search_cat)';
        $like = '%' . $search . '%';
        $params[':search_name'] = $like;
        $params[':search_desc'] = $like;
        $params[':search_cat']  = $like;
    }

    $sql .= ' ORDER BY sort_order ASC, id ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $products = array_map(static function (array $row): array {
        return [
            'id'              => (int) $row['id'],
            'slug'            => (string) $row['slug'],
            'name'            => (string) $row['name'],
            'category'        => (string) $row['category'],
            'category_label'  => (string) $row['category_label'],
            'description'     => (string) $row['description'],
            'serving_info'    => (string) $row['serving_info'],
            'flavor_info'     => (string) ($row['flavor_info'] ?? ''),
            'shelf_life'      => (string) ($row['shelf_life'] ?? ''),
            'price'           => (int) $row['price'],
            'formatted_price' => format_rupiah((int) $row['price']),
            'stock'           => (int) $row['stock'],
            'badge'           => $row['badge'] !== null ? (string) $row['badge'] : null,
            'image_path'      => (string) $row['image_path'],
            'image_url'       => product_image_url((string) $row['image_path']),
            'available'       => ((int) $row['stock']) > 0,
        ];
    }, $rows);

    json_response([
        'ok'       => true,
        'count'    => count($products),
        'products' => $products,
    ]);
} catch (Throwable $e) {
    json_response([
        'ok'      => false,
        'message' => 'Gagal memuat katalog produk.',
    ], 500);
}
