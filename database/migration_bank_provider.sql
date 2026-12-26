-- =====================================================================
-- Tutu Bakes — Migrasi Aman: Pilihan Bank Transfer (SeaBank, BCA, dll.)
-- Tidak menghapus atau mengubah data lama di tutubakes_db.
-- =====================================================================

USE `tutubakes_db`;

ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `bank_provider` VARCHAR(40) DEFAULT NULL AFTER `ewallet_provider`;
