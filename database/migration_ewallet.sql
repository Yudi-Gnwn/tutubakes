-- =====================================================================
-- Tutu Bakes — Migrasi Aman: Dukungan E-Wallet & Daftar Provider
-- Tidak menghapus atau mengubah data lama di tutubakes_db.
-- =====================================================================

USE `tutubakes_db`;

ALTER TABLE `orders`
  MODIFY COLUMN `payment_method` ENUM('cash', 'transfer', 'ewallet', 'qris') NOT NULL DEFAULT 'transfer',
  ADD COLUMN IF NOT EXISTS `ewallet_provider` VARCHAR(40) DEFAULT NULL AFTER `payment_method`;
