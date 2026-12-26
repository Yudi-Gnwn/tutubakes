<?php
/**
 * Halaman Jam Buka, Panduan Pesan, FAQ & Kontak Tutu Bakes.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Jam Buka & Kontak — ' . APP_NAME;
$activeNav = 'contact';
$waContactUrl = build_whatsapp_url('Halo ' . APP_NAME . ', saya ingin bertanya seputar pemesanan.');

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="eyebrow">Hubungi Kami</span>
    <h1>Jam Buka &amp; Informasi <?= e(APP_NAME) ?></h1>
    <p>Kami melayani pemesanan kue rumahan fresh made-by-order dengan penuh kehangatan. Ada pertanyaan atau pesanan khusus hampers/acara? Hubungi kami lewat WhatsApp.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <!-- WhatsApp Card -->
      <div class="info-card">
        <div class="info-card-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
        </div>
        <h3>WhatsApp Pemesanan</h3>
        <p class="text-muted">Respon cepat selama jam operasional untuk konfirmasi pesanan, custom box, dan pengiriman.</p>
        <p style="font-size:1.25rem;font-weight:800;color:var(--choco-800);"><?= e(WHATSAPP_DISPLAY) ?></p>
        <div class="mt-2">
          <a href="<?= e($waContactUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa btn-sm">Chat WhatsApp Sekarang</a>
        </div>
      </div>

      <!-- Jam Buka -->
      <div class="info-card">
        <div class="info-card-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <h3>Jam Operasional Dapur</h3>
        <table class="hours-table">
          <tr>
            <td>Selasa – Jumat</td>
            <td>09.00 – 19.00 WIB</td>
          </tr>
          <tr>
            <td>Sabtu – Minggu</td>
            <td>09.00 – 19.00 WIB</td>
          </tr>
          <tr>
            <td>Senin</td>
            <td style="color:var(--danger);">Tutup (Istirahat)</td>
          </tr>
        </table>
      </div>

      <!-- Lokasi / Sistem -->
      <div class="info-card">
        <div class="info-card-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        <h3>Dapur Rumahan</h3>
        <p class="text-muted">Alamat lengkap titik pickup akan dibagikan melalui WhatsApp setelah pesanan dikonfirmasi demi keamanan dan kenyamanan bersama.</p>
        <p class="text-sm" style="font-weight:700;color:var(--sage-700);">Instagram: <a href="<?= e(APP_INSTAGRAM_URL) ?>" target="_blank" rel="noopener noreferrer" style="text-decoration:underline;"><?= e(APP_INSTAGRAM) ?></a></p>
      </div>
    </div>

    <!-- Cara Pemesanan -->
    <div class="mt-6">
      <span class="eyebrow">Mudah &amp; Cepat</span>
      <h2 class="section-title mb-4">Cara Memesan di <?= e(APP_NAME) ?></h2>
      <div class="steps-grid">
        <div class="step-card">
          <span class="step-num">1</span>
          <h3>Pilih Menu Favorit</h3>
          <p>Telusuri katalog brownies, soft cookies, cheesecake, dan dessert box lalu klik <strong>+ Tambah</strong> ke keranjang.</p>
        </div>
        <div class="step-card">
          <span class="step-num">2</span>
          <h3>Isi Form &amp; Simpan Kode</h3>
          <p>Lengkapi nama, nomor WhatsApp, dan metode ambil sendiri atau kirim. Anda akan menerima kode pesanan unik.</p>
        </div>
        <div class="step-card">
          <span class="step-num">3</span>
          <h3>Konfirmasi via WhatsApp</h3>
          <p>Klik tombol kirim pesan ke WhatsApp agar kami segera mengonfirmasi jadwal panggang dan pembayaran.</p>
        </div>
      </div>
    </div>

    <!-- FAQ -->
    <div class="mt-6">
      <span class="eyebrow">Tanya Jawab</span>
      <h2 class="section-title mb-4">Pertanyaan yang Sering Diajukan</h2>
      <div class="faq-list">
        <details class="faq-item" open>
          <summary>Apakah semua kue dipanggang fresh?</summary>
          <p>Ya! Semua brownies, cookies, dan cheesecake dipanggang fresh berdasarkan pesanan masuk (made-by-order) tanpa bahan pengawet.</p>
        </details>
        <details class="faq-item">
          <summary>Berapa lama daya tahan fudgy brownies dan soft cookies?</summary>
          <p>Fudgy brownies tahan 5–7 hari di suhu ruang dalam wadah tertutup rapat, atau hingga 10–14 hari di kulkas. Soft cookies tahan 5–6 hari di suhu ruang dan sangat nikmat jika dihangatkan sebentar.</p>
        </details>
        <details class="faq-item">
          <summary>Apakah bisa memesan untuk acara, kado, atau hampers?</summary>
          <p>Tentu bisa! Untuk pesanan jumlah banyak atau hampers khusus, disarankan menghubungi kami minimal H-2 melalui WhatsApp <?= e(WHATSAPP_DISPLAY) ?>.</p>
        </details>
        <details class="faq-item">
          <summary>Bagaimana cara mengecek status pesanan saya?</summary>
          <p>Buka menu <strong>Cek Pesanan</strong> di navigasi atas, lalu cukup masukkan nomor WhatsApp yang Anda gunakan saat memesan.</p>
        </details>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
