<?php
/**
 * Halaman Utama Tutu Bakes (Hero + Katalog Menu).
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/db.php';

$pageTitle = APP_NAME . ' — ' . APP_TAGLINE . ' | Bakery Rumahan';
$activeNav = 'home';

$products = [];
$dbError = null;
try {
    $pdo = get_db();
    $stmt = $pdo->query(
        'SELECT id, slug, name, category, category_label, description, serving_info,
                price, stock, badge, image_path, is_active
         FROM products
         WHERE is_active = 1
         ORDER BY sort_order ASC, id ASC'
    );
    $products = $stmt->fetchAll();
} catch (Throwable $e) {
    $dbError = 'Database belum terhubung atau tabel belum diimpor. Silakan impor database/schema.sql.';
}

$waHeroUrl = build_whatsapp_url('Halo ' . APP_NAME . ', saya mau pesan brownies / cookies fresh hari ini.');

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-content">
      <span class="eyebrow">Home Made · Fresh Made-by-Order</span>
      <h1 class="hero-title">
        Hangatnya <span class="font-serif">Tutu</span>
        <span class="accent-script">Bakes</span>,<br>
        Goodness You Can Taste
      </h1>
      <p class="hero-lead">
        Fudgy brownies dengan shiny crackly crust, soft cookies lumer, burnt basque cheesecake,
        dan dessert box rumahan yang dipanggang setiap hari dalam jumlah terbatas agar selalu fresh.
      </p>
      <div class="hero-ctas">
        <a href="#katalog" class="btn btn-primary btn-lg">Lihat Katalog Menu</a>
      </div>
      <div class="hero-trust">
        <div class="trust-item">
          <strong>100%</strong>
          <span>Bahan pilihan</span>
        </div>
        <div class="trust-item">
          <strong>Fresh</strong>
          <span>Panggang by order</span>
        </div>
        <div class="trust-item">
          <strong><?= count($products) ?: 9 ?> Menu</strong>
          <span>Favorit pelanggan</span>
        </div>
      </div>
    </div>

    <div class="hero-visual">
      <div class="hero-showcase">
        <!-- Soft glowing backdrop -->
        <div class="hero-blob" aria-hidden="true"></div>
        <div class="hero-arch-outline" aria-hidden="true"></div>

        <!-- Delicate animated bakery toppings (cashew, choco chip, almond slice, choco chunk, walnut) -->
        <div class="hero-toppings" aria-hidden="true">
          <!-- Kacang mete (cashew) -->
          <svg class="topping tp-cashew tp-1" viewBox="0 0 36 32" fill="none">
            <path d="M27.5 6.8C23.5 3.1 16.3 2.7 11.2 6.2C5.2 10.3 3.7 18.2 7.2 24.1C9.5 28.0 13.7 29.0 16.1 26.8C18.0 25.0 16.6 22.0 15.1 19.8C13.6 17.6 14.3 14.0 17.0 12.1C19.6 10.3 23.0 11.4 25.3 12.5C28.0 13.8 30.8 9.9 27.5 6.8Z" fill="#E9CFA6" stroke="#B78A52" stroke-width="1.3"/>
            <path d="M12.3 9.4C9.5 11.8 8.3 15.8 9.4 19.6" stroke="#FAF0DE" stroke-width="1.6" stroke-linecap="round" opacity="0.75"/>
          </svg>

          <!-- Choco chip -->
          <svg class="topping tp-chip tp-2" viewBox="0 0 28 28" fill="none">
            <path d="M14 2.5C15.8 6.8 23 12.8 23 18.8C23 23.2 19 25.8 14 25.8C9 25.8 5 23.2 5 18.8C5 12.8 12.2 6.8 14 2.5Z" fill="#3B2114" stroke="#24120A" stroke-width="1.2"/>
            <path d="M10.2 16.4C9.8 19.0 10.6 21.4 12.1 22.6" stroke="#7A4C34" stroke-width="1.6" stroke-linecap="round" opacity="0.7"/>
          </svg>

          <!-- Irisan almond -->
          <svg class="topping tp-almond tp-3" viewBox="0 0 32 22" fill="none">
            <path d="M3 11C6.5 4.2 17.5 1.8 29 11C17.5 20.2 6.5 17.8 3 11Z" fill="#F4E2C1" stroke="#9A6B3E" stroke-width="1.5"/>
            <path d="M7.5 11C11 7.6 18 6.8 24 10.2" stroke="#FFF8EB" stroke-width="1.4" stroke-linecap="round" opacity="0.8"/>
          </svg>

          <!-- Potongan dark chocolate chunk -->
          <svg class="topping tp-chunk tp-4" viewBox="0 0 30 28" fill="none">
            <path d="M5 7L21 4L26 19L10 24L5 7Z" fill="#4B2A1A" stroke="#2A150B" stroke-width="1.2" stroke-linejoin="round"/>
            <path d="M5 7L10 24L15 19L11 6.5L5 7Z" fill="#321A0E" opacity="0.65"/>
            <path d="M11 6.5L21 4L24.5 14.5L14 17.5L11 6.5Z" fill="#633A26" opacity="0.55"/>
          </svg>

          <!-- Choco chip 2 -->
          <svg class="topping tp-chip tp-5" viewBox="0 0 28 28" fill="none">
            <path d="M14 2.5C15.8 6.8 23 12.8 23 18.8C23 23.2 19 25.8 14 25.8C9 25.8 5 23.2 5 18.8C5 12.8 12.2 6.8 14 2.5Z" fill="#4A2A1A" stroke="#24120A" stroke-width="1.2"/>
            <path d="M10.4 16.5C10.0 18.8 10.7 21.0 12.0 22.2" stroke="#85563D" stroke-width="1.5" stroke-linecap="round" opacity="0.7"/>
          </svg>

          <!-- Kacang mete 2 -->
          <svg class="topping tp-cashew tp-6" viewBox="0 0 36 32" fill="none">
            <path d="M27.5 6.8C23.5 3.1 16.3 2.7 11.2 6.2C5.2 10.3 3.7 18.2 7.2 24.1C9.5 28.0 13.7 29.0 16.1 26.8C18.0 25.0 16.6 22.0 15.1 19.8C13.6 17.6 14.3 14.0 17.0 12.1C19.6 10.3 23.0 11.4 25.3 12.5C28.0 13.8 30.8 9.9 27.5 6.8Z" fill="#DFBE8E" stroke="#A67843" stroke-width="1.3"/>
            <path d="M12.3 9.4C9.5 11.8 8.3 15.8 9.4 19.6" stroke="#FAF0DE" stroke-width="1.5" stroke-linecap="round" opacity="0.72"/>
          </svg>

          <!-- Kacang walnut -->
          <svg class="topping tp-walnut tp-7" viewBox="0 0 30 30" fill="none">
            <path d="M15 3C9 3 4 7.8 4 14.2C4 19.5 7.5 24 12.4 25.5C13.7 25.9 14.5 26.8 15 27C15.5 26.8 16.3 25.9 17.6 25.5C22.5 24 26 19.5 26 14.2C26 7.8 21 3 15 3Z" fill="#B9824D" stroke="#7A4F27" stroke-width="1.3"/>
            <path d="M15 4.5V25.5M10.5 8.2C8.4 10.5 8.5 14 10.6 15.6C9 17.4 9.5 20.3 11.8 22M19.5 8.2C21.6 10.5 21.5 14 19.4 15.6C21 17.4 20.5 20.3 18.2 22" stroke="#7A4F27" stroke-width="1.25" stroke-linecap="round" opacity="0.75"/>
          </svg>

          <!-- Irisan almond 2 -->
          <svg class="topping tp-almond tp-8" viewBox="0 0 32 22" fill="none">
            <path d="M3 11C6.5 4.2 17.5 1.8 29 11C17.5 20.2 6.5 17.8 3 11Z" fill="#F6E6CA" stroke="#A07142" stroke-width="1.4"/>
            <path d="M8 11C11.5 8 18 7.3 23.5 10.2" stroke="#FFF9EE" stroke-width="1.3" stroke-linecap="round" opacity="0.82"/>
          </svg>

          <!-- Potongan cokelat kecil -->
          <svg class="topping tp-chunk tp-9" viewBox="0 0 30 28" fill="none">
            <path d="M5 7L21 4L26 19L10 24L5 7Z" fill="#52301F" stroke="#2A150B" stroke-width="1.2" stroke-linejoin="round"/>
            <path d="M11 6.5L21 4L24.5 14.5L14 17.5L11 6.5Z" fill="#784A32" opacity="0.55"/>
          </svg>

          <!-- Choco chip 3 (white/caramel chip) -->
          <svg class="topping tp-chip tp-10" viewBox="0 0 28 28" fill="none">
            <path d="M14 2.5C15.8 6.8 23 12.8 23 18.8C23 23.2 19 25.8 14 25.8C9 25.8 5 23.2 5 18.8C5 12.8 12.2 6.8 14 2.5Z" fill="#C99259" stroke="#8C5D30" stroke-width="1.2"/>
            <path d="M10.4 16.5C10.0 18.8 10.7 21.0 12.0 22.2" stroke="#F5DFC2" stroke-width="1.5" stroke-linecap="round" opacity="0.72"/>
          </svg>

          <!-- Bintang olive khas logo -->
          <svg class="hero-star hero-star-1" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
            <line x1="24" y1="6" x2="24" y2="42"/><line x1="6" y1="24" x2="42" y2="24"/>
            <line x1="11" y1="11" x2="37" y2="37"/><line x1="37" y1="11" x2="11" y2="37"/>
          </svg>
          <svg class="hero-star hero-star-2" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
            <line x1="24" y1="6" x2="24" y2="42"/><line x1="6" y1="24" x2="42" y2="24"/>
            <line x1="11" y1="11" x2="37" y2="37"/><line x1="37" y1="11" x2="11" y2="37"/>
          </svg>
          <svg class="hero-star hero-star-3" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
            <line x1="24" y1="8" x2="24" y2="40"/><line x1="8" y1="24" x2="40" y2="24"/>
            <line x1="13" y1="13" x2="35" y2="35"/><line x1="35" y1="13" x2="13" y2="35"/>
          </svg>
        </div>

        <!-- Main organic arch photo -->
        <figure class="hero-arch-frame">
          <img
            src="<?= e(base_url('assets/images/products/fudgy-brownies-original.jpg')) ?>"
            alt="Signature Fudgy Original Brownies Tutu Bakes"
            width="460"
            height="540"
          >
        </figure>

        <!-- Secondary mini pastry peek -->
        <div class="hero-mini-photo" aria-hidden="true">
          <img
            src="<?= e(base_url('assets/images/products/choco-chunk-soft-cookies.jpg')) ?>"
            alt=""
            width="116"
            height="116"
          >
        </div>

        <!-- Floating caption pill (clean, non-overlapping) -->
        <div class="hero-caption-card">
          <strong>Signature Fudgy Brownies</strong>
          <span>Best Seller</span>
        </div>

        <!-- Floating open-hours badge -->
        <div class="hero-hours-pill">
          <span class="dot" aria-hidden="true"></span>
          <span>Buka Sel – Min · <?= e(WHATSAPP_DISPLAY) ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Value Strip -->
<section class="value-strip" aria-label="Keunggulan Tutu Bakes">
  <div class="container value-grid">
    <div class="value-item">
      <div class="value-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2c1 3 4 4 4 8a4 4 0 1 1-8 0c0-2 1-4 4-8Z"/><path d="M5 18h14"/><path d="M7 22h10"/></svg>
      </div>
      <div>
        <h3>Fresh Dari Oven</h3>
        <p>Dipanggang sesuai pesanan masuk, tanpa stok lama.</p>
      </div>
    </div>
    <div class="value-item">
      <div class="value-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      </div>
      <div>
        <h3>Tanpa Pengawet</h3>
        <p>Dark chocolate premium, butter murni, dan telur segar.</p>
      </div>
    </div>
    <div class="value-item">
      <div class="value-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      </div>
      <div>
        <h3>Pesan Praktis</h3>
        <p>Pilih menu, isi form, langsung terhubung ke WhatsApp.</p>
      </div>
    </div>
    <div class="value-item">
      <div class="value-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      </div>
      <div>
        <h3>Cek Status Mudah</h3>
        <p>Lacak progres pesanan kapan saja lewat kode pesanan.</p>
      </div>
    </div>
  </div>
</section>

<!-- Katalog Menu -->
<section class="section" id="katalog">
  <div class="container">
    <div class="section-header">
      <div>
        <span class="eyebrow">Katalog Pilihan</span>
        <h2 class="section-title">Menu Hangat Dari Dapur Kami</h2>
        <p class="section-subtitle">
          Klik <strong>+ Tambah</strong> untuk memasukkan menu ke keranjang, lalu lanjut ke halaman pesanan untuk konfirmasi WhatsApp.
        </p>
      </div>
      <a href="<?= e(base_url('form-pesanan.php')) ?>" class="btn btn-secondary">Lanjut ke Form Pesanan &rarr;</a>
    </div>

    <?php if ($dbError !== null): ?>
      <div class="alert alert-error mb-4">
        <?= e($dbError) ?>
      </div>
    <?php endif; ?>

    <div class="catalog-toolbar">
      <div class="filter-pills" role="tablist" aria-label="Filter kategori menu">
        <button type="button" class="filter-pill is-active" data-category="all">Semua</button>
        <?php foreach (PRODUCT_CATEGORIES as $slug => $label): ?>
          <button type="button" class="filter-pill" data-category="<?= e($slug) ?>"><?= e($label) ?></button>
        <?php endforeach; ?>
      </div>

      <div class="search-box">
        <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="11" cy="11" r="8"></circle>
          <path d="m21 21-4.3-4.3"></path>
        </svg>
        <input
          type="search"
          id="catalogSearch"
          class="search-input"
          placeholder="Cari brownies, cookies..."
          aria-label="Cari menu"
        >
      </div>
    </div>

    <p class="catalog-meta" id="catalogCount">Menampilkan <?= count($products) ?> menu pilihan</p>

    <div class="product-grid" id="productGrid">
      <?php foreach ($products as $row):
        $stock = (int) $row['stock'];
        $isOut = $stock <= 0;
        $imgUrl = product_image_url((string) $row['image_path']);
        $badge = $row['badge'] !== null ? (string) $row['badge'] : '';
        $badgeClass = ($badge !== '' && preg_match('/baru|hemat/i', $badge)) ? 'product-badge is-sage' : 'product-badge';
        $stockClass = $isOut ? 'stock-pill is-empty' : ($stock <= 5 ? 'stock-pill is-low' : 'stock-pill');
        $payload = [
            'id'              => (int) $row['id'],
            'slug'            => (string) $row['slug'],
            'name'            => (string) $row['name'],
            'category'        => (string) $row['category'],
            'category_label'  => (string) $row['category_label'],
            'description'     => (string) $row['description'],
            'serving_info'    => (string) $row['serving_info'],
            'price'           => (int) $row['price'],
            'formatted_price' => format_rupiah((int) $row['price']),
            'stock'           => $stock,
            'badge'           => $badge ?: null,
            'image_url'       => $imgUrl,
        ];
        $detailUrl = base_url('produk.php?slug=' . urlencode((string) $row['slug']));
      ?>
        <article
          class="product-card<?= $isOut ? ' is-out' : '' ?>"
          data-product-id="<?= (int) $row['id'] ?>"
          data-product-json='<?= e(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>'
        >
          <a href="<?= e($detailUrl) ?>" class="product-media" aria-label="Lihat detail <?= e((string) $row['name']) ?>">
            <img src="<?= e($imgUrl) ?>" alt="<?= e((string) $row['name']) ?>" loading="lazy" width="400" height="400">
            <?php if ($isOut): ?>
              <span class="product-badge is-out">Habis</span>
            <?php elseif ($badge !== ''): ?>
              <span class="<?= e($badgeClass) ?>"><?= e($badge) ?></span>
            <?php endif; ?>
            <span class="<?= e($stockClass) ?>"><?= $isOut ? 'Habis' : 'Stok ' . $stock ?></span>
          </a>
          <div class="product-body">
            <span class="product-category"><?= e((string) $row['category_label']) ?></span>
            <h3 class="product-name"><a href="<?= e($detailUrl) ?>"><?= e((string) $row['name']) ?></a></h3>
            <?php if (!empty($row['serving_info'])): ?>
              <span class="product-serving"><?= e((string) $row['serving_info']) ?></span>
            <?php endif; ?>
            <p class="product-desc"><?= e((string) $row['description']) ?></p>
            <div class="product-footer">
              <span class="product-price"><?= e(format_rupiah((int) $row['price'])) ?></span>
              <div class="product-action-slot" data-action-slot="<?= (int) $row['id'] ?>">
                <?php if ($isOut): ?>
                  <button type="button" class="btn btn-secondary btn-sm" disabled>Habis</button>
                <?php else: ?>
                  <button type="button" class="btn btn-primary btn-sm" data-action="add" data-id="<?= (int) $row['id'] ?>">+ Tambah ke Pesanan</button>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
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
