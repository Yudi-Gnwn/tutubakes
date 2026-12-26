<?php
/**
 * Ekspor Laporan Penjualan Tutu Bakes ke Excel (.xls) atau tampilan cetak/PDF.
 * Wajib login admin (require_admin()).
 *
 * Parameter GET:
 *   ?period=daily|weekly|monthly|all
 *   ?format=excel|pdf
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/report_helper.php';
require_once __DIR__ . '/../config/db.php';

require_admin();

$period = (string) ($_GET['period'] ?? 'daily');
$format = strtolower((string) ($_GET['format'] ?? 'pdf'));
if (!in_array($format, ['excel', 'pdf'], true)) {
    $format = 'pdf';
}

$pdo = get_db();
$report = build_sales_report($pdo, $period);
$summary = $report['summary'];
$periodLabel = $report['period']['label'];
$filenameBase = 'laporan-tutubakes-' . $report['period']['key'] . '-' . date('Ymd-His');

if ($format === 'excel') {
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filenameBase . '.xls"');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    // UTF-8 BOM agar Excel Windows membaca aksen/simbol dengan benar
    echo "\xEF\xBB\xBF";
    ?>
    <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
    <head>
      <meta charset="UTF-8">
      <style>
        body { font-family: Calibri, Arial, sans-serif; font-size: 11pt; }
        h1 { color: #3B2114; font-size: 16pt; margin-bottom: 4px; }
        h2 { color: #3B2114; font-size: 12pt; margin-top: 18px; margin-bottom: 6px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 12px; }
        th { background-color: #3B2114; color: #FFFFFF; font-weight: bold; border: 1px solid #C8C0B4; padding: 6px 8px; text-align: left; }
        td { border: 1px solid #D5CEC2; padding: 5px 8px; }
        .num { text-align: right; }
        .muted { color: #666666; font-size: 10pt; }
      </style>
    </head>
    <body>
      <h1>Laporan Penjualan <?= e(APP_NAME) ?></h1>
      <p class="muted">Periode: <?= e($periodLabel) ?> &nbsp;|&nbsp; Dicetak: <?= e($report['generated_at']) ?></p>

      <h2>Ringkasan KPI</h2>
      <table>
        <tr>
          <th>Total Pendapatan (Aktif)</th>
          <th>Pendapatan (Selesai)</th>
          <th>Total Pesanan Selesai</th>
          <th>Total Pesanan Aktif</th>
          <th>Rata-rata / Pesanan</th>
          <th>Dibatalkan</th>
        </tr>
        <tr>
          <td class="num"><?= $summary['total_revenue'] ?></td>
          <td class="num"><?= $summary['completed_revenue'] ?></td>
          <td class="num"><?= $summary['completed_orders'] ?></td>
          <td class="num"><?= $summary['active_orders'] ?></td>
          <td class="num"><?= $summary['avg_order_value'] ?></td>
          <td class="num"><?= $summary['cancelled_orders'] ?></td>
        </tr>
      </table>

      <h2>Produk Paling Laris</h2>
      <table>
        <tr>
          <th>Peringkat</th>
          <th>Nama Menu</th>
          <th>Kategori</th>
          <th>Qty Terjual</th>
          <th>Total Omzet (Rp)</th>
        </tr>
        <?php if (count($report['top_products']) === 0): ?>
          <tr><td colspan="5">Belum ada data penjualan pada periode ini.</td></tr>
        <?php else: ?>
          <?php foreach ($report['top_products'] as $i => $tp): ?>
            <tr>
              <td class="num"><?= $i + 1 ?></td>
              <td><?= e((string) $tp['product_name']) ?></td>
              <td><?= e((string) $tp['category_label']) ?></td>
              <td class="num"><?= (int) $tp['qty_sold'] ?></td>
              <td class="num"><?= (int) $tp['revenue'] ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </table>

      <h2>Ringkasan per <?= e($report['period']['short']) ?></h2>
      <table>
        <tr>
          <th>Periode</th>
          <th>Pesanan Aktif</th>
          <th>Pesanan Selesai</th>
          <th>Pendapatan (Rp)</th>
        </tr>
        <?php if (count($report['series']) === 0): ?>
          <tr><td colspan="4">Belum ada data pada periode ini.</td></tr>
        <?php else: ?>
          <?php foreach ($report['series'] as $row): ?>
            <tr>
              <td><?= e((string) $row['bucket_label']) ?></td>
              <td class="num"><?= (int) $row['orders_count'] ?></td>
              <td class="num"><?= (int) $row['completed_count'] ?></td>
              <td class="num"><?= (int) $row['revenue'] ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </table>

      <h2>Daftar Transaksi Pesanan</h2>
      <table>
        <tr>
          <th>Kode Pesanan</th>
          <th>Tanggal</th>
          <th>Pelanggan</th>
          <th>No. WhatsApp</th>
          <th>Metode</th>
          <th>Pembayaran</th>
          <th>Item</th>
          <th>Total (Rp)</th>
          <th>Status</th>
        </tr>
        <?php if (count($report['orders']) === 0): ?>
          <tr><td colspan="9">Belum ada transaksi pada periode ini.</td></tr>
        <?php else: ?>
          <?php foreach ($report['orders'] as $ord): ?>
            <tr>
              <td><?= e((string) $ord['order_code']) ?></td>
              <td><?= e(format_datetime_id((string) $ord['created_at'])) ?></td>
              <td><?= e((string) $ord['customer_name']) ?></td>
              <td style="mso-number-format:'\@';"><?= e((string) $ord['customer_phone']) ?></td>
              <td><?= $ord['fulfillment_type'] === 'delivery' ? 'Delivery' : 'Pickup' ?></td>
              <td><?= e(payment_meta((string) ($ord['payment_method'] ?? 'transfer'))['label']) ?></td>
              <td class="num"><?= (int) $ord['total_items'] ?></td>
              <td class="num"><?= (int) $ord['total_amount'] ?></td>
              <td><?= e(status_meta((string) $ord['status'])['label']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </table>
    </body>
    </html>
    <?php
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Penjualan <?= e(APP_NAME) ?> — <?= e($periodLabel) ?></title>
  <style>
    :root { --choco: #3B2114; --sage: #50623A; --cream: #F4F1EA; --border: #D9D1C3; }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: 28px;
      font-family: 'Segoe UI', Arial, sans-serif;
      color: #2A1910;
      background: #F4F1EA;
      font-size: 13px;
      line-height: 1.5;
    }
    .sheet {
      max-width: 960px;
      margin: 0 auto;
      background: #FFFFFF;
      border: 1px solid var(--border);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(42, 21, 11, 0.08);
    }
    .toolbar {
      max-width: 960px;
      margin: 0 auto 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 9px 18px;
      border-radius: 999px;
      border: 1px solid var(--choco);
      background: var(--choco);
      color: #fff;
      font-weight: 700;
      font-size: 13px;
      cursor: pointer;
      text-decoration: none;
    }
    .btn-outline { background: #fff; color: var(--choco); }
    .checker {
      height: 16px;
      background-image:
        linear-gradient(45deg, #3B2114 25%, transparent 25%),
        linear-gradient(-45deg, #3B2114 25%, transparent 25%),
        linear-gradient(45deg, transparent 75%, #3B2114 75%),
        linear-gradient(-45deg, transparent 75%, #3B2114 75%);
      background-size: 16px 16px;
      background-position: 0 0, 0 8px, 8px -8px, -8px 0;
    }
    .sheet-body { padding: 28px 32px; }
    .report-head {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 16px;
      padding-bottom: 18px;
      border-bottom: 2px solid var(--choco);
      margin-bottom: 22px;
    }
    .report-head h1 { margin: 0; font-size: 22px; color: var(--choco); }
    .report-head p { margin: 4px 0 0; color: #665145; font-size: 12.5px; }
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-bottom: 24px;
    }
    .kpi-box {
      background: #FBF9F5;
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 12px 14px;
    }
    .kpi-box span { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 0.04em; color: #7C6659; font-weight: 700; }
    .kpi-box strong { display: block; font-size: 18px; color: var(--choco); margin-top: 4px; }
    h2 { font-size: 14.5px; color: var(--choco); margin: 22px 0 10px; border-left: 4px solid var(--sage); padding-left: 10px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 12px; }
    th { background: #F4F1EA; color: var(--choco); text-align: left; padding: 8px 10px; border: 1px solid var(--border); font-weight: 700; }
    td { padding: 7px 10px; border: 1px solid #E5DFD3; }
    .num { text-align: right; white-space: nowrap; }
    .footer-note { margin-top: 24px; padding-top: 12px; border-top: 1px dashed var(--border); font-size: 11.5px; color: #7C6659; display: flex; justify-content: space-between; }
    @media print {
      body { padding: 0; background: #fff; }
      .toolbar { display: none; }
      .sheet { border: none; box-shadow: none; border-radius: 0; max-width: 100%; }
      .sheet-body { padding: 18px 20px; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="<?= e(base_url('admin/index.php?tab=reports&period=' . urlencode($period))) ?>" class="btn btn-outline">&larr; Kembali ke Dashboard</a>
    <div style="display:flex;gap:8px;">
      <a href="<?= e(base_url('admin/export_report.php?period=' . urlencode($period) . '&format=excel')) ?>" class="btn btn-outline">Unduh Excel (.xls)</a>
      <button type="button" class="btn" onclick="window.print()">Simpan sebagai PDF / Cetak</button>
    </div>
  </div>

  <div class="sheet">
    <div class="checker"></div>
    <div class="sheet-body">
      <div class="report-head">
        <div>
          <h1>Laporan Penjualan <?= e(APP_NAME) ?></h1>
          <p><?= e(APP_TAGLINE) ?> · WhatsApp: <?= e(WHATSAPP_DISPLAY) ?></p>
        </div>
        <div style="text-align:right;">
          <strong style="color:var(--sage);font-size:13px;"><?= e($periodLabel) ?></strong>
          <p>Dicetak: <?= e($report['generated_at']) ?></p>
        </div>
      </div>

      <div class="kpi-grid">
        <div class="kpi-box">
          <span>Total Pendapatan</span>
          <strong><?= e(format_rupiah($summary['total_revenue'])) ?></strong>
        </div>
        <div class="kpi-box">
          <span>Pesanan Selesai</span>
          <strong><?= $summary['completed_orders'] ?></strong>
        </div>
        <div class="kpi-box">
          <span>Pesanan Aktif</span>
          <strong><?= $summary['active_orders'] ?></strong>
        </div>
        <div class="kpi-box">
          <span>Rata-rata / Pesanan</span>
          <strong><?= e(format_rupiah($summary['avg_order_value'])) ?></strong>
        </div>
      </div>

      <h2>Produk Paling Laris</h2>
      <table>
        <thead>
          <tr>
            <th style="width:48px;">#</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th class="num">Qty Terjual</th>
            <th class="num">Total Omzet</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($report['top_products']) === 0): ?>
            <tr><td colspan="5" style="text-align:center;color:#7C6659;">Belum ada penjualan pada periode ini.</td></tr>
          <?php else: ?>
            <?php foreach ($report['top_products'] as $i => $tp): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><strong><?= e((string) $tp['product_name']) ?></strong></td>
                <td><?= e((string) $tp['category_label']) ?></td>
                <td class="num"><?= (int) $tp['qty_sold'] ?></td>
                <td class="num"><?= e(format_rupiah((int) $tp['revenue'])) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

      <h2>Ringkasan Penjualan (<?= e($report['period']['short']) ?>)</h2>
      <table>
        <thead>
          <tr>
            <th>Periode</th>
            <th class="num">Pesanan Aktif</th>
            <th class="num">Pesanan Selesai</th>
            <th class="num">Pendapatan</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($report['series']) === 0): ?>
            <tr><td colspan="4" style="text-align:center;color:#7C6659;">Belum ada transaksi pada periode ini.</td></tr>
          <?php else: ?>
            <?php foreach ($report['series'] as $row): ?>
              <tr>
                <td><?= e((string) $row['bucket_label']) ?></td>
                <td class="num"><?= (int) $row['orders_count'] ?></td>
                <td class="num"><?= (int) $row['completed_count'] ?></td>
                <td class="num"><?= e(format_rupiah((int) $row['revenue'])) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

      <h2>Rincian Transaksi</h2>
      <table>
        <thead>
          <tr>
            <th>Kode</th>
            <th>Waktu</th>
            <th>Pelanggan</th>
            <th>Pembayaran</th>
            <th class="num">Item</th>
            <th class="num">Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($report['orders']) === 0): ?>
            <tr><td colspan="7" style="text-align:center;color:#7C6659;">Belum ada transaksi pada periode ini.</td></tr>
          <?php else: ?>
            <?php foreach ($report['orders'] as $ord): ?>
              <tr>
                <td><strong><?= e((string) $ord['order_code']) ?></strong></td>
                <td><?= e(format_datetime_id((string) $ord['created_at'])) ?></td>
                <td><?= e((string) $ord['customer_name']) ?></td>
                <td><?= e(payment_meta((string) ($ord['payment_method'] ?? 'transfer'))['label']) ?></td>
                <td class="num"><?= (int) $ord['total_items'] ?></td>
                <td class="num"><?= e(format_rupiah((int) $ord['total_amount'])) ?></td>
                <td><?= e(status_meta((string) $ord['status'])['label']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>

      <div class="footer-note">
        <span>Dokumen internal admin · <?= e(APP_NAME) ?></span>
        <span>Catatan: Total Pendapatan dihitung dari pesanan non-batal.</span>
      </div>
    </div>
    <div class="checker"></div>
  </div>
</body>
</html>
