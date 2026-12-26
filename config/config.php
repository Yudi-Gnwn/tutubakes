<?php
/**
 * Konfigurasi utama aplikasi Tutu Bakes.
 * Sesuaikan nilai database & WhatsApp di sini jika diperlukan.
 */

declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

// URL subfolder tempat aplikasi berjalan (wajib diakhiri slash)
if (!defined('BASE_URL')) {
    define('BASE_URL', '/tutubakes/');
}

// Identitas Brand
define('APP_NAME', 'Tutu Bakes');
define('APP_TAGLINE', 'Goodness You Can Taste');
define('APP_SUBTITLE', 'Home Made Bakery');
define('APP_LOCATION', 'Dapur Rumahan · Pesanan Fresh Made-by-Order');
define('APP_HOURS', 'Selasa – Minggu, 09.00 – 19.00 WIB');
define('APP_CLOSED_DAY', 'Senin (Hari Istirahat & Persiapan Bahan)');
define('APP_EMAIL', 'halo@tutubakes.local');
define('APP_INSTAGRAM', '@taaryzka');
define('APP_INSTAGRAM_URL', 'https://www.instagram.com/taaryzka/');

// WhatsApp Pemesanan (format internasional tanpa tanda + atau spasi)
define('WHATSAPP_NUMBER', '6285157559061');
define('WHATSAPP_DISPLAY', '0851-5755-9061');

// Biaya pengiriman flat untuk opsi delivery (dalam Rupiah)
define('DELIVERY_FEE', 12000);

// Rekening Bank Tujuan Transfer M-Banking (ganti sesuai rekening asli Tutu Bakes)
define('BANK_NAME', 'Bank BCA');
define('BANK_ACCOUNT_NUMBER', '1234567890');
define('BANK_ACCOUNT_NAME', 'Tutu Bakes');

// Daftar pilihan bank untuk Transfer Bank (tampil di checkout form-pesanan.php)
const BANK_PROVIDERS = [
    'seabank' => [
        'label'   => 'SeaBank',
        'desc'    => 'Transfer instan via SeaBank',
        'bg'      => '#F16522',
        'fg'      => '#FFFFFF',
        'badge'   => 'S',
        'account' => '901234567890',
        'holder'  => 'Tutu Bakes',
    ],
    'bca' => [
        'label'   => 'Bank BCA',
        'desc'    => 'Transfer via myBCA / BCA mobile',
        'bg'      => '#0060AF',
        'fg'      => '#FFFFFF',
        'badge'   => 'BCA',
        'account' => BANK_ACCOUNT_NUMBER,
        'holder'  => BANK_ACCOUNT_NAME,
    ],
    'mandiri' => [
        'label'   => 'Bank Mandiri',
        'desc'    => "Transfer via Livin' by Mandiri",
        'bg'      => '#003D79',
        'fg'      => '#F9C42D',
        'badge'   => 'MDR',
        'account' => '1230098765432',
        'holder'  => 'Tutu Bakes',
    ],
    'bni' => [
        'label'   => 'Bank BNI',
        'desc'    => 'Transfer via BNI Mobile / wondr',
        'bg'      => '#F15A24',
        'fg'      => '#FFFFFF',
        'badge'   => 'BNI',
        'account' => '0987654321',
        'holder'  => 'Tutu Bakes',
    ],
    'bri' => [
        'label'   => 'Bank BRI',
        'desc'    => 'Transfer via BRImo',
        'bg'      => '#00529C',
        'fg'      => '#FFFFFF',
        'badge'   => 'BRI',
        'account' => '123401001234500',
        'holder'  => 'Tutu Bakes',
    ],
    'bsi' => [
        'label'   => 'Bank Syariah Indonesia (BSI)',
        'desc'    => 'Transfer via BSI Mobile / BYOND',
        'bg'      => '#00A39D',
        'fg'      => '#FFFFFF',
        'badge'   => 'BSI',
        'account' => '7123456789',
        'holder'  => 'Tutu Bakes',
    ],
    'permata' => [
        'label'   => 'Bank Permata',
        'desc'    => 'Transfer via PermataME',
        'bg'      => '#0072BC',
        'fg'      => '#FFFFFF',
        'badge'   => 'PM',
        'account' => '4123456789',
        'holder'  => 'Tutu Bakes',
    ],
    'cimb' => [
        'label'   => 'Bank CIMB Niaga',
        'desc'    => 'Transfer via OCTO Mobile',
        'bg'      => '#78001A',
        'fg'      => '#FFFFFF',
        'badge'   => 'CN',
        'account' => '701234567800',
        'holder'  => 'Tutu Bakes',
    ],
    'lainnya' => [
        'label'   => 'Bank lainnya',
        'desc'    => 'Menerima transfer dari semua bank.',
        'bg'      => '#1976D2',
        'fg'      => '#FFFFFF',
        'badge'   => 'BANK',
        'account' => BANK_ACCOUNT_NUMBER,
        'holder'  => BANK_ACCOUNT_NAME . ' (' . BANK_NAME . ')',
    ],
];

// Konfigurasi Database MySQL / MariaDB
define('DB_HOST', getenv('TB_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('TB_DB_PORT') ?: '3306');
define('DB_NAME', getenv('TB_DB_NAME') ?: 'tutubakes_db');
define('DB_USER', getenv('TB_DB_USER') ?: 'root');
define('DB_PASS', getenv('TB_DB_PASS') !== false ? getenv('TB_DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

// Pengaturan sesi PHP
define('SESSION_NAME', 'tutubakes_session');
define('ADMIN_SESSION_KEY', 'tutubakes_admin');

// Daftar kategori produk resmi
const PRODUCT_CATEGORIES = [
    'brownies'    => 'Brownies',
    'cookies'     => 'Cookies',
    'cake'        => 'Cake',
    'dessert-box' => 'Dessert Box',
];

// Daftar metode pembayaran resmi (tampil di checkout form-pesanan.php)
const PAYMENT_METHODS = [
    'cash'     => ['label' => 'Tunai',         'desc' => 'Bayar saat terima',           'note' => 'Siapkan uang tunai saat mengambil pesanan atau ketika pesanan tiba.'],
    'transfer' => ['label' => 'Transfer bank', 'desc' => 'Transfer m-Banking & upload', 'note' => 'Setelah membuat pesanan, Anda langsung diarahkan ke halaman transfer bank & upload bukti bayar.'],
    'ewallet'  => ['label' => 'E-Wallet',      'desc' => 'QRIS, GoPay, OVO, DANA, dll', 'note' => 'Pilih aplikasi e-wallet favorit Anda di bawah, lalu lanjut ke halaman pembayaran & upload bukti.'],
];

// Daftar provider E-Wallet (ganti nomor tujuan/catatan sesuai akun resmi Tutu Bakes)
const EWALLET_PROVIDERS = [
    'qris' => [
        'label'   => 'QRIS',
        'desc'    => 'Simpan QR dan bayar',
        'bg'      => '#F4F1EA',
        'fg'      => '#2A150B',
        'badge'   => 'QR',
        'account' => 'NMID: ID1020304050607 (Tutu Bakes)',
        'holder'  => 'Tutu Bakes',
    ],
    'blu' => [
        'label'   => 'blu by BCA Digital',
        'desc'    => 'Bayar di aplikasi blu',
        'bg'      => '#1BC4C9',
        'fg'      => '#FFFFFF',
        'badge'   => 'blu',
        'account' => '001234567890',
        'holder'  => 'Tutu Bakes',
    ],
    'gopay' => [
        'label'   => 'GoPay',
        'desc'    => 'Bayar di aplikasi Gojek',
        'bg'      => '#00AED6',
        'fg'      => '#FFFFFF',
        'badge'   => 'GP',
        'account' => '085157559061',
        'holder'  => 'Tutu Bakes',
    ],
    'shopeepay' => [
        'label'   => 'ShopeePay',
        'desc'    => 'Bayar dengan ShopeePay',
        'bg'      => '#EE4D2D',
        'fg'      => '#FFFFFF',
        'badge'   => 'SP',
        'account' => '085157559061',
        'holder'  => 'Tutu Bakes',
    ],
    'ovo' => [
        'label'   => 'OVO',
        'desc'    => 'Bayar di aplikasi OVO',
        'bg'      => '#4C3494',
        'fg'      => '#FFFFFF',
        'badge'   => 'OVO',
        'account' => '085157559061',
        'holder'  => 'Tutu Bakes',
    ],
    'dana' => [
        'label'   => 'DANA',
        'desc'    => 'Bayar di aplikasi DANA',
        'bg'      => '#118EEA',
        'fg'      => '#FFFFFF',
        'badge'   => 'DN',
        'account' => '085157559061',
        'holder'  => 'Tutu Bakes',
    ],
    'jenius' => [
        'label'   => 'Jenius Pay',
        'desc'    => 'Bayar di aplikasi Jenius',
        'bg'      => '#00A3E0',
        'fg'      => '#FFFFFF',
        'badge'   => 'JP',
        'account' => '$tutubakes',
        'holder'  => 'Tutu Bakes',
    ],
    'gopaylater' => [
        'label'   => 'GoPayLater',
        'desc'    => 'Bayar di aplikasi Gojek',
        'bg'      => '#48B3E3',
        'fg'      => '#FFFFFF',
        'badge'   => 'GL',
        'account' => '085157559061',
        'holder'  => 'Tutu Bakes',
    ],
];

// Status verifikasi pembayaran
const PAYMENT_STATUSES = [
    'unpaid'               => ['label' => 'Belum Bayar',         'badge' => 'status-pending'],
    'pending_verification' => ['label' => 'Menunggu Verifikasi', 'badge' => 'status-baking'],
    'verified'             => ['label' => 'Terverifikasi',       'badge' => 'status-completed'],
    'rejected'             => ['label' => 'Ditolak',             'badge' => 'status-cancelled'],
];

// Daftar status pesanan & label bahasa Indonesia
const ORDER_STATUSES = [
    'pending'   => ['label' => 'Menunggu Konfirmasi', 'badge' => 'status-pending',   'desc' => 'Pesanan masuk dan menunggu konfirmasi melalui WhatsApp.'],
    'confirmed' => ['label' => 'Dikonfirmasi',        'badge' => 'status-confirmed', 'desc' => 'Pesanan telah dikonfirmasi dan masuk antrean produksi.'],
    'baking'    => ['label' => 'Sedang Dipanggang',   'badge' => 'status-baking',    'desc' => 'Adonan sedang dipanggang fresh di dapur Tutu Bakes.'],
    'ready'     => ['label' => 'Siap Diambil / Kirim','badge' => 'status-ready',     'desc' => 'Pesanan sudah dikemas rapi dan siap diambil atau diantar.'],
    'completed' => ['label' => 'Selesai',             'badge' => 'status-completed', 'desc' => 'Pesanan telah diterima pelanggan. Terima kasih!'],
    'cancelled' => ['label' => 'Dibatalkan',          'badge' => 'status-cancelled', 'desc' => 'Pesanan dibatalkan. Hubungi kami jika ada pertanyaan.'],
];

// Inisialisasi sesi aman
if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_URL,
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}
