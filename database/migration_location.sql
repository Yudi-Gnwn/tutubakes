-- =====================================================================
-- Tutu Bakes — Migrasi Aman: Share Live Location Pengiriman
-- Tidak menghapus atau mengubah data lama di tutubakes_db.
-- =====================================================================

USE `tutubakes_db`;

ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `delivery_lat` DECIMAL(10, 7) DEFAULT NULL AFTER `delivery_address`,
  ADD COLUMN IF NOT EXISTS `delivery_lng` DECIMAL(10, 7) DEFAULT NULL AFTER `delivery_lat`,
  ADD COLUMN IF NOT EXISTS `live_location_active` TINYINT(1) NOT NULL DEFAULT 0 AFTER `delivery_lng`,
  ADD COLUMN IF NOT EXISTS `location_updated_at` DATETIME DEFAULT NULL AFTER `live_location_active`;
