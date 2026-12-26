<?php
/**
 * Footer minimalis dengan aksen checkerboard border khas Tutu Bakes.
 */

declare(strict_types=1);

$waFooterUrl = build_whatsapp_url('Halo ' . APP_NAME . ', saya ingin memesan kue rumahan.');
?>
  </main>

  <div class="checkerboard-divider" aria-hidden="true"></div>
  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-brand">
        <a href="<?= e(base_url('index.php')) ?>" class="brand-link footer-logo-link">
          <img
            src="<?= e(base_url('assets/images/logo-tutu-bakes.png')) ?>"
            alt="Logo Tutu Bakes"
            class="brand-logo brand-logo-sm"
            width="42"
            height="42"
          >
          <span class="brand-wordmark">
            <span class="brand-tutu">Tutu</span><span class="brand-bakes">Bakes</span>
            <small class="brand-sub"><?= e(APP_TAGLINE) ?></small>
          </span>
        </a>
        <p class="footer-copy">
          Dipanggang fresh dari dapur rumahan menggunakan bahan pilihan tanpa pengawet.
          Cocok untuk teman kopi, hadiah, dan momen hangat bersama orang tersayang.
        </p>
      </div>

      <div class="footer-col">
        <h3 class="footer-heading">Navigasi</h3>
        <ul class="footer-links">
          <li><a href="<?= e(base_url('index.php')) ?>">Katalog Menu</a></li>
          <li><a href="<?= e(base_url('form-pesanan.php')) ?>">Form Pesanan</a></li>
          <li><a href="<?= e(base_url('saya.php')) ?>">Riwayat &amp; Lacak</a></li>
          <li><a href="<?= e(base_url('kontak.php')) ?>">Jam Buka &amp; Kontak</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h3 class="footer-heading">Pemesanan</h3>
        <ul class="footer-links">
          <li>
            <a href="<?= e($waFooterUrl) ?>" target="_blank" rel="noopener noreferrer" class="wa-inline">
              WhatsApp: <?= e(WHATSAPP_DISPLAY) ?>
            </a>
          </li>
          <li><?= e(APP_HOURS) ?></li>
          <li>Instagram: <a href="<?= e(APP_INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer"><?= e(APP_INSTAGRAM) ?></a></li>
          <li><a href="<?= e(base_url('admin/login.php')) ?>" class="admin-subtle-link">Area Admin</a></li>
        </ul>
      </div>
    </div>

    <div class="container footer-bottom">
      <p>&copy; <?= date('Y') ?> <strong><?= e(APP_NAME) ?></strong> · Thank you for Order</p>
      <p class="footer-meta">Fresh Home Made Bakery</p>
    </div>
  </footer>

  <!-- Toast Notification -->
  <div class="toast-container" id="toastContainer" aria-live="polite" aria-atomic="true"></div>

  <script src="<?= e(base_url('assets/js/app.js?v=14')) ?>" defer></script>
</body>
</html>
