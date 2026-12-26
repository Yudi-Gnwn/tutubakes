<?php
/**
 * Header & Sticky Navbar konsisten Tutu Bakes.
 * Variabel opsional sebelum include:
 *   $pageTitle       (string)
 *   $pageDescription (string)
 *   $activeNav       ('home'|'order'|'track'|'contact'|'admin')
 */

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

$pageTitle       = $pageTitle ?? (APP_NAME . ' — ' . APP_TAGLINE);
$pageDescription = $pageDescription ?? 'Bakery rumahan Tutu Bakes: fudgy brownies, soft cookies, cheesecake, dan dessert box fresh made-by-order.';
$activeNav       = $activeNav ?? 'home';
$waIntroUrl      = build_whatsapp_url('Halo ' . APP_NAME . ', saya ingin bertanya mengenai menu hari ini.');
$isAdminNav      = is_admin_logged_in();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="theme-color" content="#3B2114">
  <link rel="icon" type="image/png" href="<?= e(base_url('assets/images/logo-tutu-bakes.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css?v=14')) ?>">
  <script>
    window.TUTUBAKES = {
      baseUrl: <?= json_encode(BASE_URL) ?>,
      waNumber: <?= json_encode(WHATSAPP_NUMBER) ?>,
      deliveryFee: <?= json_encode(DELIVERY_FEE) ?>
    };
  </script>
</head>
<body data-page="<?= e($activeNav) ?>">
  <header class="site-header" id="siteHeader">
    <div class="container nav-inner">
      <a href="<?= e(base_url('index.php')) ?>" class="brand-link" aria-label="Beranda Tutu Bakes">
        <img
          src="<?= e(base_url('assets/images/logo-tutu-bakes.png')) ?>"
          alt="Logo Tutu Bakes"
          class="brand-logo"
          width="46"
          height="46"
        >
        <span class="brand-wordmark">
          <span class="brand-tutu">Tutu</span><span class="brand-bakes">Bakes</span>
          <small class="brand-sub">Home Made</small>
        </span>
      </a>

      <nav class="main-nav" id="mainNav" aria-label="Navigasi utama">
        <a href="<?= e(base_url('index.php')) ?>" class="nav-link<?= $activeNav === 'home' ? ' is-active' : '' ?>">Menu</a>
        <a href="<?= e(base_url('form-pesanan.php')) ?>" class="nav-link<?= $activeNav === 'order' ? ' is-active' : '' ?>">Pesan</a>
        <a href="<?= e(base_url('saya.php')) ?>" class="nav-link<?= $activeNav === 'track' ? ' is-active' : '' ?>">Cek Pesanan</a>
        <a href="<?= e(base_url('kontak.php')) ?>" class="nav-link<?= $activeNav === 'contact' ? ' is-active' : '' ?>">Kontak</a>
        <a href="<?= e(base_url($isAdminNav ? 'admin/index.php' : 'admin/login.php')) ?>" class="nav-link nav-link-admin-mobile"><?= $isAdminNav ? 'Dashboard Admin' : 'Login Admin' ?></a>
      </nav>

      <div class="nav-actions">
        <a href="<?= e(base_url($isAdminNav ? 'admin/index.php' : 'admin/login.php')) ?>" class="admin-nav-btn" aria-label="<?= $isAdminNav ? 'Buka Dashboard Admin' : 'Login Admin' ?>">
          <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
          </svg>
          <span><?= $isAdminNav ? 'Dashboard' : 'Login Admin' ?></span>
        </a>
        <a href="<?= e(base_url('form-pesanan.php')) ?>" class="cart-chip" id="navCartLink" aria-label="Lihat keranjang pesanan">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
            <path d="M3 6h18"></path>
            <path d="M16 10a4 4 0 0 1-8 0"></path>
          </svg>
          <span class="cart-chip-label">Keranjang</span>
          <span class="cart-badge" id="navCartCount">0</span>
        </a>
        <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mainNav">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>
  <main class="site-main">
