<?php
/**
 * Halaman Detail Produk Tutu Bakes.
 * Menampilkan foto besar, deskripsi lengkap, harga, ukuran/isi,
 * varian rasa, daya tahan, status stok otomatis (Habis tidak bisa dipesan),
 * produk terkait, serta tombol tambah ke keranjang / tanya via WhatsApp.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/db.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$idParam = (int) ($_GET['id'] ?? 0);

$product = null;
$siblings = [];
$related = [];

try {
    $pdo = get_db();

    if ($slug !== '') {
        $stmt = $pdo->prepare(
            'SELECT * FROM products WHERE slug = :slug AND is_active = 1 LIMIT 1'
        );
        $stmt->execute([':slug' => $slug]);
        $product = $stmt->fetch() ?: null;
    } elseif ($idParam > 0) {
        $stmt = $pdo->prepare(
            'SELECT * FROM products WHERE id = :id AND is_active = 1 LIMIT 1'
        );
        $stmt->execute([':id' => $idParam]);
        $product = $stmt->fetch() ?: null;
    }

    if ($product) {
        // Varian lain dalam kategori sama (misal semua varian Brownies)
        $sibStmt = $pdo->prepare(
            'SELECT id, slug, name, price, stock, image_path, category_label
             FROM products
             WHERE is_active = 1 AND category = :cat AND id <> :id
             ORDER BY sort_order ASC, id ASC
             LIMIT 6'
        );
        $sibStmt->execute([
            ':cat' => (string) $product['category'],
            ':id'  => (int) $product['id'],
        ]);
        $siblings = $sibStmt->fetchAll();

        // Menu rekomendasi lain
        $relStmt = $pdo->prepare(
            'SELECT id, slug, name, category, category_label, description, serving_info,
                    price, stock, badge, image_path
             FROM products
             WHERE is_active = 1 AND id <> :id
             ORDER BY (category = :cat) DESC, sort_order ASC, id ASC
             LIMIT 3'
        );
        $relStmt->execute([
            ':id'  => (int) $product['id'],
            ':cat' => (string) $product['category'],
        ]);
        $related = $relStmt->fetchAll();
    }
} catch (Throwable $e) {
    $product = null;
}

if (!$product) {
    http_response_code(404);
    $pageTitle = 'Menu Tidak Ditemukan — ' . APP_NAME;
    $activeNav = 'home';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <section class="section">
      <div class="container">
        <div class="empty-state" style="max-width:560px;margin:0 auto;">
          <span class="eyebrow">404</span>
          <h1 class="section-title" style="margin-top:12px;">Menu Tidak Ditemukan</h1>
          <p class="mt-2">Maaf, menu yang Anda cari mungkin sudah tidak aktif atau tautannya berubah.</p>
          <a href="<?= e(base_url('index.php#katalog')) ?>" class="btn btn-primary mt-3">Kembali ke Katalog Menu</a>
        </div>
      </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$stock = (int) $product['stock'];
$isOut = $stock <= 0;
$imgUrl = product_image_url((string) $product['image_path']);
$badge = $product['badge'] !== null ? (string) $product['badge'] : '';
$badgeClass = ($badge !== '' && preg_match('/baru|hemat/i', $badge)) ? 'product-badge is-sage' : 'product-badge';
$stockLabel = $isOut ? 'Habis — tidak dapat dipesan saat ini' : ($stock <= 5 ? "Stok menipis (tersisa $stock)" : "Tersedia ($stock)");
$stockClass = $isOut ? 'is-empty' : ($stock <= 5 ? 'is-low' : 'is-ok');

$waProductUrl = build_whatsapp_url(
    'Halo ' . APP_NAME . ', saya tertarik dengan menu *' . $product['name'] . '* (' . format_rupiah((int) $product['price']) . '). Apakah masih tersedia?'
);

$productPayload = [
    'id'        => (int) $product['id'],
    'name'      => (string) $product['name'],
    'price'     => (int) $product['price'],
    'stock'     => $stock,
    'image_url' => $imgUrl,
];

$pageTitle = $product['name'] . ' — ' . APP_NAME;
$pageDescription = (string) $product['description'];
$activeNav = 'home';

require_once __DIR__ . '/includes/header.php';
?>

<section class="section" style="padding-top:32px;">
  <div class="container">
    <!-- Breadcrumb -->
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= e(base_url('index.php')) ?>">Beranda</a>
      <span aria-hidden="true">/</span>
      <a href="<?= e(base_url('index.php#katalog')) ?>">Katalog</a>
      <span aria-hidden="true">/</span>
      <span><?= e((string) $product['category_label']) ?></span>
      <span aria-hidden="true">/</span>
      <strong><?= e((string) $product['name']) ?></strong>
    </nav>

    <!-- Main Detail Grid -->
    <div class="detail-grid" id="productDetailRoot" data-detail-product='<?= e(json_encode($productPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>'>
      <!-- Left: Large Photo -->
      <div class="detail-media-card">
        <div class="detail-media-frame<?= $isOut ? ' is-out' : '' ?>">
          <img src="<?= e($imgUrl) ?>" alt="<?= e((string) $product['name']) ?>" width="620" height="620">
          <?php if ($isOut): ?>
            <span class="product-badge is-out" style="font-size:13px;padding:7px 16px;">Habis</span>
          <?php elseif ($badge !== ''): ?>
            <span class="<?= e($badgeClass) ?>" style="font-size:13px;padding:7px 16px;"><?= e($badge) ?></span>
          <?php endif; ?>
        </div>
      </div>

      <!-- Right: Info & Order Controls -->
      <div class="detail-info">
        <span class="eyebrow"><?= e((string) $product['category_label']) ?></span>
        <h1 class="detail-title"><?= e((string) $product['name']) ?></h1>

        <div class="detail-price-row">
          <span class="detail-price"><?= e(format_rupiah((int) $product['price'])) ?></span>
          <span class="detail-stock-chip <?= e($stockClass) ?>"><?= e($stockLabel) ?></span>
        </div>

        <p class="detail-desc"><?= e((string) $product['description']) ?></p>

        <!-- Structured Product Information Table -->
        <div class="detail-specs">
          <h2>Informasi Produk</h2>
          <dl class="specs-list">
            <div>
              <dt>Ukuran / Isi</dt>
              <dd><?= e($product['serving_info'] ?: 'Standar kemasan bakery') ?></dd>
            </div>
            <div>
              <dt>Varian Rasa</dt>
              <dd><?= e(($product['flavor_info'] ?? '') ?: 'Original khas Tutu Bakes') ?></dd>
            </div>
            <div>
              <dt>Daya Tahan</dt>
              <dd><?= e(($product['shelf_life'] ?? '') ?: '4–5 hari suhu ruang, 10 hari kulkas') ?></dd>
            </div>
            <div>
              <dt>Kategori</dt>
              <dd><?= e((string) $product['category_label']) ?></dd>
            </div>
            <div>
              <dt>Pengambilan</dt>
              <dd>Ambil Sendiri (Gratis) / Delivery (<?= e(format_rupiah(DELIVERY_FEE)) ?>)</dd>
            </div>
            <div>
              <dt>Catatan Bahan</dt>
              <dd>Fresh made-by-order · Tanpa pengawet</dd>
            </div>
          </dl>
        </div>

        <!-- Varian Sejenis -->
        <?php if (count($siblings) > 0): ?>
          <div class="detail-variants">
            <span class="detail-variants-label">Varian <?= e((string) $product['category_label']) ?> Lainnya:</span>
            <div class="variant-chips">
              <?php foreach ($siblings as $sib):
                $sibOut = (int) $sib['stock'] <= 0;
              ?>
                <a href="<?= e(base_url('produk.php?slug=' . urlencode((string) $sib['slug']))) ?>" class="variant-chip<?= $sibOut ? ' is-out' : '' ?>">
                  <span><?= e((string) $sib['name']) ?></span>
                  <small><?= $sibOut ? 'Habis' : e(format_rupiah((int) $sib['price'])) ?></small>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Order Actions -->
        <div class="detail-actions">
          <?php if ($isOut): ?>
            <div class="alert alert-error" style="width:100%;">
              Stok produk ini sedang <strong>Habis</strong> dan belum dapat dipesan. Silakan pilih varian lain atau hubungi kami via WhatsApp untuk jadwal panggang berikutnya.
            </div>
            <button type="button" class="btn btn-secondary btn-lg" disabled>Stok Habis</button>
          <?php else: ?>
            <div class="detail-qty-row">
              <div class="qty-stepper qty-stepper-lg" aria-label="Pilih jumlah pesanan">
                <button type="button" class="qty-btn" id="detailQtyDec" aria-label="Kurangi jumlah">&minus;</button>
                <span class="qty-value" id="detailQtyValue">1</span>
                <button type="button" class="qty-btn" id="detailQtyInc" data-cart-action="inc" aria-label="Tambah jumlah">+</button>
              </div>
              <button type="button" class="btn btn-primary btn-lg" id="detailAddBtn" style="flex:1;">
                + Tambah ke Pesanan
              </button>
            </div>
          <?php endif; ?>

          <div class="detail-secondary-actions">
            <a href="<?= e(base_url('form-pesanan.php')) ?>" class="btn btn-secondary">Lihat Keranjang &amp; Checkout</a>
            <a href="<?= e($waProductUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa">Tanya via WhatsApp</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Related Products -->
    <?php if (count($related) > 0): ?>
      <section class="mt-6" style="padding-top:44px;border-top:1.5px solid var(--cream-200);">
        <div class="section-header" style="margin-bottom:22px;">
          <div>
            <span class="eyebrow">Rekomendasi</span>
            <h2 class="section-title">Menu Lainnya yang Mungkin Kamu Suka</h2>
          </div>
          <a href="<?= e(base_url('index.php#katalog')) ?>" class="btn btn-secondary btn-sm">Lihat Semua Menu &rarr;</a>
        </div>

        <div class="product-grid">
          <?php foreach ($related as $rel):
            $rStock = (int) $rel['stock'];
            $rOut = $rStock <= 0;
            $rImg = product_image_url((string) $rel['image_path']);
            $rUrl = base_url('produk.php?slug=' . urlencode((string) $rel['slug']));
          ?>
            <article class="product-card<?= $rOut ? ' is-out' : '' ?>">
              <a href="<?= e($rUrl) ?>" class="product-media">
                <img src="<?= e($rImg) ?>" alt="<?= e((string) $rel['name']) ?>" loading="lazy" width="400" height="400">
                <?php if ($rOut): ?>
                  <span class="product-badge is-out">Habis</span>
                <?php elseif (!empty($rel['badge'])): ?>
                  <span class="product-badge"><?= e((string) $rel['badge']) ?></span>
                <?php endif; ?>
                <span class="stock-pill<?= $rOut ? ' is-empty' : ($rStock <= 5 ? ' is-low' : '') ?>"><?= $rOut ? 'Habis' : 'Stok ' . $rStock ?></span>
              </a>
              <div class="product-body">
                <span class="product-category"><?= e((string) $rel['category_label']) ?></span>
                <h3 class="product-name"><a href="<?= e($rUrl) ?>"><?= e((string) $rel['name']) ?></a></h3>
                <p class="product-desc"><?= e((string) $rel['description']) ?></p>
                <div class="product-footer">
                  <span class="product-price"><?= e(format_rupiah((int) $rel['price'])) ?></span>
                  <a href="<?= e($rUrl) ?>" class="btn btn-secondary btn-sm">Lihat Detail</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  </div>
</section>

<!-- Floating Cart Summary Bar -->
<div class="floating-cart-bar" id="floatingCartBar" role="region" aria-label="Ringkasan keranjang">
  <div class="floating-cart-info">
    <strong id="floatingCartQty">0 item di keranjang</strong>
    <span id="floatingCartTotal">Rp 0</span>
  </div>
  <a href="<?= e(base_url('form-pesanan.php')) ?>" class="btn btn-sage btn-sm">Checkout &rarr;</a>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
