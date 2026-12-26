-- =====================================================================
-- Tutu Bakes — Migrasi Aman: Notifikasi Admin & Pembayaran M-Banking
-- Tidak menghapus atau mengosongkan data yang sudah ada di tutubakes_db.
-- Jalankan melalui phpMyAdmin atau CLI:
--   mysql -u root tutubakes_db < database/migration_notifications.sql
-- =====================================================================

USE `tutubakes_db`;

-- Tambah kolom kode unik & verifikasi bukti transfer pada tabel orders (aman jika sudah ada)
ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `unique_code` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `delivery_fee`,
  ADD COLUMN IF NOT EXISTS `payment_status` ENUM('unpaid', 'pending_verification', 'verified', 'rejected') NOT NULL DEFAULT 'unpaid' AFTER `payment_method`,
  ADD COLUMN IF NOT EXISTS `payment_proof` VARCHAR(255) DEFAULT NULL AFTER `payment_status`,
  ADD COLUMN IF NOT EXISTS `sender_name` VARCHAR(100) DEFAULT NULL AFTER `payment_proof`,
  ADD COLUMN IF NOT EXISTS `payment_submitted_at` DATETIME DEFAULT NULL AFTER `sender_name`,
  ADD COLUMN IF NOT EXISTS `payment_verified_at` DATETIME DEFAULT NULL AFTER `payment_submitted_at`;

-- Index untuk mempercepat hitungan pesanan Menunggu Verifikasi
ALTER TABLE `orders`
  ADD INDEX IF NOT EXISTS `idx_orders_payment_status` (`payment_status`);

-- Tabel baru: admin_notifications
CREATE TABLE IF NOT EXISTS `admin_notifications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED DEFAULT NULL,
  `type` ENUM('new_order', 'payment_proof_uploaded') NOT NULL,
  `title` VARCHAR(120) NOT NULL,
  `message` VARCHAR(255) NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_admin_notif_read_id` (`is_read`, `id`),
  KEY `idx_admin_notif_order` (`order_id`),
  CONSTRAINT `fk_admin_notif_order`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
