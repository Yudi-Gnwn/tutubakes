<?php
/**
 * Helper agregasi Laporan Penjualan Tutu Bakes (harian, mingguan, bulanan, semua waktu).
 * Digunakan bersama oleh admin/index.php?tab=reports dan admin/export_report.php.
 */

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

/**
 * Mengembalikan konfigurasi rentang & label periode laporan.
 */
function report_period_config(string $period): array
{
    return match ($period) {
        'daily' => [
            'key'        => 'daily',
            'label'      => 'Harian (7 Hari Terakhir)',
            'short'      => 'Harian',
            'where'      => "o.created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)",
            'group_expr' => "DATE_FORMAT(o.created_at, '%Y-%m-%d')",
            'label_expr' => "DATE_FORMAT(o.created_at, '%d %b %Y')",
        ],
        'weekly' => [
            'key'        => 'weekly',
            'label'      => 'Mingguan (8 Minggu Terakhir)',
            'short'      => 'Mingguan',
            'where'      => "o.created_at >= DATE_SUB(CURDATE(), INTERVAL 55 DAY)",
            'group_expr' => "YEARWEEK(o.created_at, 1)",
            'label_expr' => "CONCAT('Minggu ', DATE_FORMAT(DATE_SUB(o.created_at, INTERVAL WEEKDAY(o.created_at) DAY), '%d %b %Y'))",
        ],
        'monthly' => [
            'key'        => 'monthly',
            'label'      => 'Bulanan (12 Bulan Terakhir)',
            'short'      => 'Bulanan',
            'where'      => "o.created_at >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 11 MONTH)",
            'group_expr' => "DATE_FORMAT(o.created_at, '%Y-%m')",
            'label_expr' => "DATE_FORMAT(o.created_at, '%b %Y')",
        ],
        default => [
            'key'        => 'all',
            'label'      => 'Semua Waktu',
            'short'      => 'Semua',
            'where'      => '1 = 1',
            'group_expr' => "DATE_FORMAT(o.created_at, '%Y-%m')",
            'label_expr' => "DATE_FORMAT(o.created_at, '%b %Y')",
        ],
    };
}

/**
 * Mengambil data lengkap laporan penjualan dari MySQL.
 */
function build_sales_report(PDO $pdo, string $period = 'daily'): array
{
    $cfg = report_period_config($period);
    $where = $cfg['where'];

    // 1. Ringkasan KPI
    $kpiSql = "
        SELECT
            COUNT(*) AS total_all_orders,
            SUM(CASE WHEN o.status <> 'cancelled' THEN 1 ELSE 0 END) AS active_orders,
            SUM(CASE WHEN o.status = 'completed' THEN 1 ELSE 0 END) AS completed_orders,
            SUM(CASE WHEN o.status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_orders,
            COALESCE(SUM(CASE WHEN o.status <> 'cancelled' THEN o.total_amount ELSE 0 END), 0) AS total_revenue,
            COALESCE(SUM(CASE WHEN o.status = 'completed' THEN o.total_amount ELSE 0 END), 0) AS completed_revenue
        FROM orders o
        WHERE $where
    ";
    $kpiRow = $pdo->query($kpiSql)->fetch() ?: [];
    $activeOrders = (int) ($kpiRow['active_orders'] ?? 0);
    $totalRevenue = (int) ($kpiRow['total_revenue'] ?? 0);

    $summary = [
        'total_all_orders'  => (int) ($kpiRow['total_all_orders'] ?? 0),
        'active_orders'     => $activeOrders,
        'completed_orders'  => (int) ($kpiRow['completed_orders'] ?? 0),
        'cancelled_orders'  => (int) ($kpiRow['cancelled_orders'] ?? 0),
        'total_revenue'     => $totalRevenue,
        'completed_revenue' => (int) ($kpiRow['completed_revenue'] ?? 0),
        'avg_order_value'   => $activeOrders > 0 ? (int) round($totalRevenue / $activeOrders) : 0,
    ];

    // 2. Tren per periode (harian/mingguan/bulanan)
    $trendSql = "
        SELECT
            {$cfg['group_expr']} AS bucket_key,
            {$cfg['label_expr']} AS bucket_label,
            SUM(CASE WHEN o.status <> 'cancelled' THEN 1 ELSE 0 END) AS orders_count,
            SUM(CASE WHEN o.status = 'completed' THEN 1 ELSE 0 END) AS completed_count,
            COALESCE(SUM(CASE WHEN o.status <> 'cancelled' THEN o.total_amount ELSE 0 END), 0) AS revenue
        FROM orders o
        WHERE $where
        GROUP BY bucket_key, bucket_label
        ORDER BY bucket_key ASC
    ";
    $series = $pdo->query($trendSql)->fetchAll();

    // 3. Produk paling laris (berdasarkan order non-cancelled)
    $topSql = "
        SELECT
            oi.product_id,
            oi.product_name,
            COALESCE(p.image_path, 'assets/images/logo-tutu-bakes.png') AS image_path,
            COALESCE(p.category_label, '-') AS category_label,
            SUM(oi.quantity) AS qty_sold,
            SUM(oi.line_total) AS revenue
        FROM order_items oi
        INNER JOIN orders o ON o.id = oi.order_id
        LEFT JOIN products p ON p.id = oi.product_id
        WHERE o.status <> 'cancelled' AND $where
        GROUP BY oi.product_id, oi.product_name, p.image_path, p.category_label
        ORDER BY qty_sold DESC, revenue DESC
        LIMIT 10
    ";
    $topProducts = $pdo->query($topSql)->fetchAll();

    // 4. Rincian transaksi dalam periode
    $ordersSql = "
        SELECT
            o.id, o.order_code, o.customer_name, o.customer_phone,
            o.fulfillment_type, o.payment_method, o.total_amount,
            o.status, o.created_at,
            (SELECT COALESCE(SUM(oi2.quantity), 0) FROM order_items oi2 WHERE oi2.order_id = o.id) AS total_items
        FROM orders o
        WHERE $where
        ORDER BY o.created_at DESC, o.id DESC
        LIMIT 200
    ";
    $orders = $pdo->query($ordersSql)->fetchAll();

    return [
        'period'       => $cfg,
        'summary'      => $summary,
        'series'       => $series,
        'top_products' => $topProducts,
        'orders'       => $orders,
        'generated_at' => format_datetime_id(date('Y-m-d H:i:s')),
    ];
}
