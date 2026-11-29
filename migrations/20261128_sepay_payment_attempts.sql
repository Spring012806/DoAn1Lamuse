-- Migration tạo cấu trúc lưu các lần thử thanh toán SePay, phục vụ theo dõi giao dịch.
-- Apply once to an existing La Muse database before enabling Gateway checkout.
-- This migration is intentionally not executed automatically by PHP.
CREATE TABLE IF NOT EXISTS `sepay_payment_attempts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `invoice_number` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` char(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'VND',
  `status` enum('created','paid','failed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'created',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sepay_invoice_number` (`invoice_number`),
  KEY `idx_sepay_attempt_order_status` (`order_id`,`status`),
  CONSTRAINT `fk_sepay_attempt_order` FOREIGN KEY (`order_id`) REFERENCES `don_hang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
