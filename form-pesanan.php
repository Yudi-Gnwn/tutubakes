<?php
/**
 * Halaman Checkout & Form Pesanan WhatsApp.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Form Pesanan — ' . APP_NAME;
$activeNav = 'order';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow">Checkout Praktis</span>
    <h1>Form Pesanan <?= e(APP_NAME) ?></h1>
    <p>Periksa kembali isi keranjang Anda, lengkapi detail pengiriman atau pengambilan, lalu pilih metode pembayaran untuk menyelesaikan pesanan.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <!-- Checkout Layout -->
    <div class="checkout-grid" id="checkoutLayout">
      <!-- Ringkasan Keranjang -->
      <div class="panel">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;">
          <div>
            <h2 class="panel-title">Keranjang Belanja</h2>
            <p class="panel-subtitle" style="margin-bottom:0;">Harga final selalu dihitung ulang secara aman oleh server.</p>
          </div>
          <button type="button" class="btn btn-ghost btn-sm is-hidden" id="clearCartBtn">Kosongkan</button>
        </div>

        <div class="cart-list" id="cartItemsList"></div>
        <div class="summary-rows" id="cartSummaryRows"></div>
        <p class="form-hint mt-3">
          Butuh tambah menu? <a href="<?= e(base_url('index.php#katalog')) ?>" style="color:var(--choco-800);font-weight:700;text-decoration:underline;">Kembali ke katalog</a>.
        </p>
      </div>

      <!-- Form Data Pemesan -->
      <div class="panel">
        <h2 class="panel-title">Data Pemesan</h2>
        <p class="panel-subtitle">Pastikan nomor WhatsApp aktif agar kami dapat segera mengonfirmasi jadwal pemanggangan.</p>

        <div class="alert alert-error mb-3 is-hidden" id="orderErrorBox" role="alert"></div>

        <form id="orderForm" class="form-stack" novalidate>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="customerName">Nama Lengkap <span class="req">*</span></label>
              <input type="text" id="customerName" name="customer_name" class="form-control" placeholder="Contoh: Rina Sari" required maxlength="100">
            </div>
            <div class="form-group">
              <label class="form-label" for="customerPhone">Nomor WhatsApp <span class="req">*</span></label>
              <input type="tel" id="customerPhone" name="customer_phone" class="form-control" placeholder="Contoh: 081234567890" required maxlength="25">
            </div>
          </div>

          <div class="form-group">
            <span class="form-label">Metode Pengambilan <span class="req">*</span></span>
            <div class="radio-cards">
              <label class="radio-card">
                <input type="radio" name="fulfillment_type" value="pickup" checked>
                <div>
                  <strong>Ambil Sendiri</strong>
                  <span>Pickup di dapur · Gratis</span>
                </div>
              </label>
              <label class="radio-card">
                <input type="radio" name="fulfillment_type" value="delivery">
                <div>
                  <strong>Antar ke Alamat</strong>
                  <span>Estimasi <?= e(format_rupiah(DELIVERY_FEE)) ?></span>
                </div>
              </label>
            </div>
          </div>

          <div class="form-group is-hidden" id="deliveryAddressGroup">
            <label class="form-label" for="deliveryAddress">Alamat Pengiriman Lengkap <span class="req">*</span></label>
            <textarea id="deliveryAddress" name="delivery_address" class="form-control" placeholder="Nama jalan, nomor rumah, patokan, kecamatan..."></textarea>

            <!-- Share Live Location Card -->
            <div class="live-loc-card" id="checkoutLiveLocCard">
              <div class="live-loc-head">
                <div>
                  <strong>Share Live Location</strong>
                  <p>Opsional — bagikan titik GPS agar kurir &amp; admin mudah memantau lokasi pengantaran.</p>
                </div>
                <span class="loc-status-pill" id="checkoutLocStatus">Belum dipilih</span>
              </div>

              <div class="live-loc-actions">
                <button type="button" class="btn btn-sage btn-sm" id="btnShareCurrentLoc">
                  <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                  </svg>
                  Bagikan Lokasi Saat Ini
                </button>
                <button type="button" class="btn btn-secondary btn-sm" id="btnToggleLiveLoc" aria-pressed="false">
                  Aktifkan Live Location
                </button>
                <button type="button" class="btn btn-ghost btn-sm is-hidden" id="btnClearLoc">Hapus Titik</button>
              </div>

              <div class="live-loc-map is-hidden" id="checkoutLocMap" aria-label="Peta titik lokasi pengiriman"></div>

              <div class="live-loc-meta is-hidden" id="checkoutLocMeta">
                <span id="checkoutLocCoords">-</span>
                <a href="#" target="_blank" rel="noopener noreferrer" id="checkoutLocMapsLink">Buka di Google Maps &nearr;</a>
              </div>

              <input type="hidden" id="deliveryLat" name="delivery_lat" value="">
              <input type="hidden" id="deliveryLng" name="delivery_lng" value="">
              <input type="hidden" id="liveLocationActive" name="live_location_active" value="0">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="pickupDatetime">Tanggal &amp; Jam Diinginkan</label>
            <input type="text" id="pickupDatetime" name="pickup_datetime" class="form-control" placeholder="Contoh: Besok, 14.00 WIB (opsional)" maxlength="100">
            <span class="form-hint">Jam operasional: <?= e(APP_HOURS) ?>.</span>
          </div>

          <div class="form-group">
            <label class="form-label" for="orderNotes">Catatan Tambahan</label>
            <textarea id="orderNotes" name="notes" class="form-control" placeholder="Contoh: Request ucapan ulang tahun, tingkat kemanisan, dll. (opsional)" maxlength="1000"></textarea>
          </div>

          <div class="form-group">
            <span class="form-label">Pembayaran <span class="req">*</span></span>
            <div class="payment-cards" role="radiogroup" aria-label="Pilih metode pembayaran">
              <?php foreach (PAYMENT_METHODS as $key => $pm): ?>
                <label class="payment-card">
                  <input
                    type="radio"
                    name="payment_method"
                    value="<?= e($key) ?>"
                    data-payment-note="<?= e($pm['note']) ?>"
                    <?= $key === 'transfer' ? 'checked' : '' ?>
                  >
                  <strong><?= e($pm['label']) ?></strong>
                  <span><?= e($pm['desc']) ?></span>
                </label>
              <?php endforeach; ?>
            </div>
            <p class="form-hint" id="paymentMethodNote"><?= e(PAYMENT_METHODS['transfer']['note']) ?></p>

            <!-- Daftar Bank (muncul saat memilih Transfer bank) -->
            <div class="ewallet-panel" id="bankPanel" role="radiogroup" aria-label="Pilih Bank Transfer">
              <div class="ewallet-panel-head">
                <strong>Transfer Bank</strong>
                <span>Pilih bank tujuan transfer Anda</span>
              </div>
              <div class="ewallet-list">
                <?php foreach (BANK_PROVIDERS as $bkKey => $bk): ?>
                  <label class="ewallet-item bank-list-item">
                    <input
                      type="radio"
                      name="bank_provider"
                      value="<?= e($bkKey) ?>"
                      <?= $bkKey === 'bca' ? 'checked' : '' ?>
                    >
                    <span class="ewallet-icon bank-badge-icon" style="background:<?= e($bk['bg']) ?>;color:<?= e($bk['fg']) ?>;" aria-hidden="true">
                      <?= e($bk['badge']) ?>
                    </span>
                    <span class="ewallet-info">
                      <strong><?= e($bk['label']) ?></strong>
                      <?php if ($bkKey === 'lainnya'): ?>
                        <small><?= e($bk['desc']) ?></small>
                      <?php endif; ?>
                    </span>
                    <span class="bank-check-mark" aria-hidden="true">
                      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    </span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Daftar E-Wallet (muncul saat memilih E-Wallet) -->
            <div class="ewallet-panel is-hidden" id="ewalletPanel" role="radiogroup" aria-label="Pilih aplikasi E-Wallet">
              <div class="ewallet-panel-head">
                <strong>Pembayaran Langsung · E-Wallet</strong>
                <span>Pilih salah satu aplikasi di bawah</span>
              </div>
              <div class="ewallet-list">
                <?php $ewIdx = 0; foreach (EWALLET_PROVIDERS as $ewKey => $ew): ?>
                  <label class="ewallet-item">
                    <input
                      type="radio"
                      name="ewallet_provider"
                      value="<?= e($ewKey) ?>"
                      <?= $ewIdx === 0 ? 'checked' : '' ?>
                    >
                    <span class="ewallet-icon" style="background:<?= e($ew['bg']) ?>;color:<?= e($ew['fg']) ?>;<?= $ewKey === 'qris' ? 'border:1.5px solid #D8D0C3;' : '' ?>" aria-hidden="true">
                      <?= e($ew['badge']) ?>
                    </span>
                    <span class="ewallet-info">
                      <strong><?= e($ew['label']) ?></strong>
                      <small><?= e($ew['desc']) ?></small>
                    </span>
                    <span class="ewallet-radio-dot" aria-hidden="true"></span>
                  </label>
                <?php $ewIdx++; endforeach; ?>
              </div>
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-lg btn-block" id="submitOrderBtn">
            Buat Pesanan &amp; Lanjut Pembayaran
          </button>
          <p class="form-hint" style="text-align:center;">
            Pesanan akan disimpan otomatis ke sistem dan langsung masuk notifikasi admin.
          </p>
        </form>
      </div>
    </div>

    <!-- Order Confirmation Card (Shown after submit) -->
    <div class="panel order-success is-hidden" id="orderSuccessWrap">
      <div class="success-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
      </div>
      <span class="eyebrow">Pesanan Tersimpan</span>
      <h2 class="section-title" style="margin-top:10px;">Terima Kasih Sudah Memesan!</h2>
      <p class="section-subtitle" style="margin-inline:auto;" id="successSubtitle">
        Simpan kode pesanan di bawah ini dan lanjutkan ke halaman pembayaran transfer bank untuk mengunggah bukti transfer.
      </p>

      <div class="order-code-box">
        <span id="successOrderCode">TB-00000000-XXXX</span>
      </div>
      <p style="font-size:15px;color:var(--choco-800);">Total Pesanan: <strong id="successOrderTotal">Rp 0</strong></p>

      <div class="summary-rows" style="max-width:460px;margin:16px auto;" id="successOrderSummary"></div>

      <div class="order-success-actions">
        <a href="#" id="successPayLink" class="btn btn-primary btn-lg">
          Lanjut ke Pembayaran Transfer Bank
        </a>
        <a href="<?= e(base_url('saya.php')) ?>" id="successTrackLink" class="btn btn-secondary">
          Cek Status Pesanan
        </a>
      </div>
    </div>
  </div>
</section>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
