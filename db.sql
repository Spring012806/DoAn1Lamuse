-- Lược đồ và dữ liệu khởi tạo database mà các luồng cửa hàng và quản trị sử dụng.
-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 21, 2026 at 02:40 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lamuse`
--

-- --------------------------------------------------------

--
-- Table structure for table `bien_the_sanpham`
--

DROP TABLE IF EXISTS `bien_the_sanpham`;
CREATE TABLE IF NOT EXISTS `bien_the_sanpham` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `san_pham_id` int UNSIGNED NOT NULL,
  `mau_sac_id` int UNSIGNED NOT NULL,
  `kich_thuoc_id` int UNSIGNED NOT NULL,
  `sku` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gia_ban` decimal(12,2) DEFAULT NULL,
  `so_luong_ton` int UNSIGNED NOT NULL DEFAULT '0',
  `trang_thai` tinyint(1) NOT NULL DEFAULT '1',
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  UNIQUE KEY `uq_bienthe` (`san_pham_id`,`mau_sac_id`,`kich_thuoc_id`),
  KEY `fk_bienthe_mausac` (`mau_sac_id`),
  KEY `fk_bienthe_kichthuoc` (`kich_thuoc_id`),
  KEY `idx_bienthe_sanpham` (`san_pham_id`),
  KEY `idx_bienthe_tonkho` (`so_luong_ton`)
) ;

--
-- Dumping data for table `bien_the_sanpham`
--

INSERT INTO `bien_the_sanpham` (`id`, `san_pham_id`, `mau_sac_id`, `kich_thuoc_id`, `sku`, `gia_ban`, `so_luong_ton`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 1, 1, 3, 'LM-VHN-001-1-3', NULL, 5, 1, '2026-10-14 04:16:14', '2026-10-14 04:16:14'),
(2, 1, 2, 3, 'LM-VHN-001-2-3', NULL, 4, 1, '2026-10-14 04:16:14', '2026-10-27 02:42:54'),
(3, 1, 1, 2, 'LM-VHN-001-1-2', NULL, 4, 1, '2026-10-14 04:16:14', '2026-10-27 02:08:23'),
(4, 1, 2, 2, 'LM-VHN-001-2-2', NULL, 5, 1, '2026-10-14 04:16:14', '2026-10-14 04:16:14'),
(5, 1, 1, 1, 'LM-VHN-001-1-1', NULL, 5, 1, '2026-10-14 04:16:14', '2026-10-14 04:16:14'),
(6, 1, 2, 1, 'LM-VHN-001-2-1', NULL, 5, 1, '2026-10-14 04:16:14', '2026-10-14 04:16:14'),
(8, 2, 1, 1, 'LM-SP-000001-TR-S', NULL, 1, 1, '2026-10-15 14:02:38', '2026-10-27 02:39:19'),
(11, 5, 1, 3, 'LM-SP-000002-TR-L', NULL, 1, 1, '2026-10-19 03:27:39', '2026-10-27 02:50:14'),
(12, 6, 1, 1, 'LM-SP-000003-TR-S', NULL, 1, 1, '2026-10-19 03:32:50', '2026-10-19 03:32:50'),
(13, 6, 2, 3, 'LM-SP-000003-HN-L', NULL, 2, 1, '2026-10-19 03:33:14', '2026-10-19 03:33:14'),
(14, 6, 2, 2, 'LM-SP-000003-HN-M', NULL, 6, 1, '2026-10-19 03:33:30', '2026-10-19 03:33:30'),
(15, 6, 1, 2, 'LM-SP-000003-TR-M', NULL, 1, 1, '2026-10-19 03:34:43', '2026-10-19 03:34:43'),
(16, 7, 2, 1, 'LM-SP-000004-HN-S', NULL, 5, 1, '2026-11-17 07:44:19', '2026-11-17 07:44:19');

-- --------------------------------------------------------

--
-- Table structure for table `chi_tiet_don_hang`
--

DROP TABLE IF EXISTS `chi_tiet_don_hang`;
CREATE TABLE IF NOT EXISTS `chi_tiet_don_hang` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `don_hang_id` int UNSIGNED NOT NULL,
  `bien_the_id` int UNSIGNED DEFAULT NULL,
  `ten_san_pham` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ma_san_pham` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ten_mau` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ten_size` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `don_gia` decimal(12,2) NOT NULL,
  `so_luong` int UNSIGNED NOT NULL,
  `thanh_tien` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ct_don_hang` (`don_hang_id`),
  KEY `idx_ct_bien_the` (`bien_the_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chi_tiet_don_hang`
--

INSERT INTO `chi_tiet_don_hang` (`id`, `don_hang_id`, `bien_the_id`, `ten_san_pham`, `ma_san_pham`, `ten_mau`, `ten_size`, `don_gia`, `so_luong`, `thanh_tien`) VALUES
(1, 1, 3, 'Váy hoa nhí trắng hồng', 'LM-VHN-001', 'Trắng', 'M', 890000.00, 1, 890000.00),
(2, 2, 8, 'Đầm lụa hai dây thanh lịch', 'LM-SP-000001', 'Trắng', 'S', 650000.00, 1, 650000.00),
(3, 3, 2, 'Váy hoa nhí trắng hồng', 'LM-VHN-001', 'Hồng', 'L', 890000.00, 1, 890000.00),
(4, 4, 11, 'abc', 'LM-SP-000002', 'Trắng', 'L', 30000.00, 1, 30000.00),
(5, 5, 8, 'Đầm lụa hai dây thanh lịch', 'LM-SP-000001', 'Trắng', 'S', 650000.00, 1, 650000.00),
(6, 5, 2, 'Váy hoa nhí trắng hồng', 'LM-VHN-001', 'Hồng', 'L', 890000.00, 1, 890000.00),
(7, 6, 8, 'Đầm lụa hai dây thanh lịch', 'LM-SP-000001', 'Trắng', 'S', 650000.00, 1, 650000.00),
(8, 7, 3, 'Váy hoa nhí trắng hồng', 'LM-VHN-001', 'Trắng', 'M', 890000.00, 1, 890000.00),
(9, 7, 2, 'Váy hoa nhí trắng hồng', 'LM-VHN-001', 'Hồng', 'L', 890000.00, 1, 890000.00),
(10, 8, 16, 'abcd', 'LM-SP-000004', 'Hồng', 'S', 500000.00, 5, 2500000.00);

-- --------------------------------------------------------

--
-- Table structure for table `danhmuc`
--

DROP TABLE IF EXISTS `danhmuc`;
CREATE TABLE IF NOT EXISTS `danhmuc` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `ten_danh_muc` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mo_ta` text COLLATE utf8mb4_unicode_ci,
  `trang_thai` tinyint(1) NOT NULL DEFAULT '1',
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danhmuc`
--

INSERT INTO `danhmuc` (`id`, `ten_danh_muc`, `slug`, `mo_ta`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 'Váy đầm', 'vay-dam', 'Các mẫu váy đầm nữ tính, thanh lịch của La Muse', 1, '2026-10-14 04:09:22', '2026-10-14 04:09:22'),
(2, 'abc', 'abc', '', 1, '2026-11-17 07:28:41', '2026-11-17 07:28:41');

-- --------------------------------------------------------

--
-- Table structure for table `don_hang`
--

DROP TABLE IF EXISTS `don_hang`;
CREATE TABLE IF NOT EXISTS `don_hang` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `ma_don_hang` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `ten_nguoi_nhan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `so_dien_thoai` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dia_chi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phuong_xa` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quan_huyen` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tinh_thanh` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ghi_chu` text COLLATE utf8mb4_unicode_ci,
  `tong_tien` decimal(12,2) NOT NULL DEFAULT '0.00',
  `phi_van_chuyen` decimal(12,2) NOT NULL DEFAULT '0.00',
  `giam_gia` decimal(12,2) NOT NULL DEFAULT '0.00',
  `thanh_tien` decimal(12,2) NOT NULL DEFAULT '0.00',
  `phuong_thuc_thanh_toan` enum('cod','bank_transfer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `nguon_thanh_toan` enum('legacy','pending','cod','manual_bank','sepay_live','sepay_sandbox','simulation') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'legacy',
  `trang_thai_thanh_toan` enum('unpaid','paid','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `trang_thai_don_hang` enum('pending','confirmed','shipping','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `ngay_dat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ma_don_hang` (`ma_don_hang`),
  KEY `idx_don_user` (`user_id`),
  KEY `idx_don_trang_thai` (`trang_thai_don_hang`),
  KEY `idx_don_ngay_dat` (`ngay_dat`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `don_hang`
--

INSERT INTO `don_hang` (`id`, `ma_don_hang`, `user_id`, `ten_nguoi_nhan`, `so_dien_thoai`, `email`, `dia_chi`, `phuong_xa`, `quan_huyen`, `tinh_thanh`, `ghi_chu`, `tong_tien`, `phi_van_chuyen`, `giam_gia`, `thanh_tien`, `phuong_thuc_thanh_toan`, `trang_thai_thanh_toan`, `trang_thai_don_hang`, `ngay_dat`, `ngay_cap_nhat`) VALUES
(1, 'LM261027020823184', 1, 'Meo Bel', '0312456789', 'melbel@gmail.com', 'hoa quả sơn', NULL, NULL, 'Thành phố Hải Phòng', NULL, 890000.00, 30000.00, 0.00, 920000.00, 'cod', 'paid', 'delivered', '2026-10-27 09:08:23', '2026-10-27 09:09:14'),
(2, 'LM261027023919578', 1, 'Meo Bel', '0312456789', 'melbel@gmail.com', 'hoa quả sơn', NULL, NULL, 'Thành phố Hải Phòng', NULL, 650000.00, 30000.00, 0.00, 680000.00, 'cod', 'unpaid', 'pending', '2026-10-27 09:39:19', '2026-10-27 09:39:19'),
(3, 'LM261027024254403', 1, 'Meo Bel', '0312456789', 'melbel@gmail.com', 'hoa quả sơn', NULL, NULL, 'Thành phố Hải Phòng', NULL, 890000.00, 30000.00, 0.00, 920000.00, 'cod', 'unpaid', 'pending', '2026-10-27 09:42:54', '2026-10-27 09:42:54'),
(4, 'LM261027025014431', 1, 'Meo Bel', '0312456789', 'melbel@gmail.com', 'hoa quả sơn', NULL, NULL, 'Thành phố Hải Phòng', NULL, 30000.00, 30000.00, 0.00, 60000.00, 'cod', 'unpaid', 'pending', '2026-10-27 09:50:14', '2026-10-27 09:50:14'),
(5, 'LM261027070202', 1, 'chằm', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, 'có dc nhận ng mẫu k', 1540000.00, 30000.00, 0.00, 1570000.00, 'cod', 'unpaid', 'pending', '2026-10-27 10:22:35', '2026-10-27 10:22:35'),
(6, 'LM26102709C863', 1, 'chằm', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, NULL, 650000.00, 30000.00, 0.00, 680000.00, 'cod', 'unpaid', 'confirmed', '2026-10-27 10:28:36', '2026-11-14 19:42:01'),
(7, 'LM261117EED375', 1, 'abv', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, NULL, 1780000.00, 30000.00, 0.00, 1810000.00, 'bank_transfer', 'unpaid', 'cancelled', '2026-11-17 14:35:41', '2026-11-17 14:38:08'),
(8, 'LM261117C340E8', 1, 'abv', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, NULL, 2500000.00, 30000.00, 0.00, 2530000.00, 'cod', 'unpaid', 'pending', '2026-11-17 14:46:36', '2026-11-17 14:46:36');

-- --------------------------------------------------------

--
-- Payment transaction tables
--

DROP TABLE IF EXISTS `sepay_payment_attempts`;
CREATE TABLE IF NOT EXISTS `sepay_payment_attempts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` int UNSIGNED NOT NULL,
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

DROP TABLE IF EXISTS `sepay_transactions`;
CREATE TABLE IF NOT EXISTS `sepay_transactions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaction_id` varchar(100) NOT NULL COMMENT 'ID giao dịch từ SePay hoặc ID mô phỏng cũ',
  `order_id` bigint UNSIGNED DEFAULT NULL COMMENT 'ID đơn hàng La Muse',
  `order_code` varchar(50) DEFAULT NULL COMMENT 'Mã đơn hàng La Muse',
  `amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `transfer_content` varchar(255) DEFAULT NULL,
  `account_number` varchar(50) DEFAULT NULL,
  `bank_code` varchar(30) DEFAULT NULL,
  `transaction_type` varchar(30) DEFAULT NULL,
  `transaction_date` datetime DEFAULT NULL,
  `raw_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_payload`)),
  `status` enum('received','matched','unmatched','invalid') NOT NULL DEFAULT 'received',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transaction_id` (`transaction_id`),
  KEY `idx_sepay_order_id` (`order_id`),
  KEY `idx_sepay_order_code` (`order_code`),
  KEY `idx_sepay_status` (`status`),
  KEY `idx_sepay_transaction_date` (`transaction_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `payment_simulations`;
CREATE TABLE IF NOT EXISTS `payment_simulations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaction_code` varchar(100) NOT NULL,
  `order_id` int UNSIGNED NOT NULL,
  `order_code` varchar(30) NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('success','failed') NOT NULL DEFAULT 'success',
  `payment_method` varchar(30) NOT NULL DEFAULT 'simulation',
  `simulated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `note` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_simulation_transaction_code` (`transaction_code`),
  KEY `idx_simulation_order_id` (`order_id`),
  KEY `idx_simulation_user_id` (`user_id`),
  KEY `idx_simulation_status` (`status`),
  KEY `idx_simulation_time` (`simulated_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hinhanh_sanpham`
--

DROP TABLE IF EXISTS `hinhanh_sanpham`;
CREATE TABLE IF NOT EXISTS `hinhanh_sanpham` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `san_pham_id` int UNSIGNED NOT NULL,
  `duong_dan` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mo_ta_anh` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thu_tu` int UNSIGNED NOT NULL DEFAULT '0',
  `anh_chinh` tinyint(1) NOT NULL DEFAULT '0',
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_hinhanh_sanpham` (`san_pham_id`),
  KEY `idx_hinhanh_thutu` (`san_pham_id`,`thu_tu`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hinhanh_sanpham`
--

INSERT INTO `hinhanh_sanpham` (`id`, `san_pham_id`, `duong_dan`, `mo_ta_anh`, `thu_tu`, `anh_chinh`, `ngay_tao`) VALUES
(1, 1, 'uploads/products/0ffc8d9da2c5830c6c86ad217125277c.jpg', 'Váy hoa nhí trắng hồng', 1, 0, '2026-11-14 11:42:40');

-- --------------------------------------------------------

--
-- Table structure for table `kichthuoc`
--

DROP TABLE IF EXISTS `kichthuoc`;
CREATE TABLE IF NOT EXISTS `kichthuoc` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `ten_size` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thu_tu` smallint NOT NULL DEFAULT '0',
  `trang_thai` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `ten_size` (`ten_size`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kichthuoc`
--

INSERT INTO `kichthuoc` (`id`, `ten_size`, `thu_tu`, `trang_thai`) VALUES
(1, 'S', 2, 1),
(2, 'M', 3, 1),
(3, 'L', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `mausac`
--

DROP TABLE IF EXISTS `mausac`;
CREATE TABLE IF NOT EXISTS `mausac` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `ten_mau` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ma_hex` char(7) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trang_thai` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `ten_mau` (`ten_mau`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mausac`
--

INSERT INTO `mausac` (`id`, `ten_mau`, `ma_hex`, `trang_thai`) VALUES
(1, 'Trắng', '#FFFFFF', 1),
(2, 'Hồng', '#F4A7BB', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sanpham`
--

DROP TABLE IF EXISTS `sanpham`;
CREATE TABLE IF NOT EXISTS `sanpham` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `danh_muc_id` int UNSIGNED NOT NULL,
  `ma_san_pham` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ten_san_pham` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(220) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mo_ta` text COLLATE utf8mb4_unicode_ci,
  `chat_lieu` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gia_niem_yet` decimal(12,2) NOT NULL DEFAULT '0.00',
  `gia_khuyen_mai` decimal(12,2) DEFAULT NULL,
  `anh_dai_dien` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `noi_bat` tinyint(1) NOT NULL DEFAULT '0',
  `trang_thai` enum('dang_ban','an','ngung_kinh_doanh') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dang_ban',
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ma_san_pham` (`ma_san_pham`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_sanpham_danhmuc` (`danh_muc_id`),
  KEY `idx_sanpham_trangthai` (`trang_thai`),
  KEY `idx_sanpham_noibat` (`noi_bat`),
  KEY `idx_sanpham_ten` (`ten_san_pham`)
) ;

--
-- Dumping data for table `sanpham`
--

INSERT INTO `sanpham` (`id`, `danh_muc_id`, `ma_san_pham`, `ten_san_pham`, `slug`, `mo_ta`, `chat_lieu`, `gia_niem_yet`, `gia_khuyen_mai`, `anh_dai_dien`, `noi_bat`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 1, 'LM-VHN-001', 'Váy hoa nhí trắng hồng', 'vay-hoa-nhi-trang-hong', 'Váy hoa nhí nhẹ nhàng với hai màu trắng và hồng.', 'Voan', 890000.00, NULL, 'images/vay-hoa-nhi.jpg', 1, 'dang_ban', '2026-10-14 04:11:21', '2026-10-14 04:11:21'),
(2, 1, 'LM-SP-000001', 'Đầm lụa hai dây thanh lịch', 'đầm-lụa-hai-dây-thanh-lịch', 'Khi vẻ đẹp cổ điển hòa quyện cùng tinh thần hiện đại, chiếc đầm dạ hội tone màu Trắng Kemchính là tuyệt tác thời trang dành riêng cho những quý cô yêu thích sự thanh lịch và sang trọng.', 'Lụa Satin', 850000.00, 650000.00, 'uploads/products/bbf8dfd76c50c143fdd38e05d3a02619.jpg', 0, 'dang_ban', '2026-10-15 13:45:19', '2026-10-15 13:45:19'),
(5, 1, 'LM-SP-000002', 'abc', 'abc', '', 'Nilon', 50000.00, 30000.00, NULL, 0, 'dang_ban', '2026-10-19 03:27:17', '2026-10-19 03:28:16'),
(6, 1, 'LM-SP-000003', 'bcd', 'bcd', '', 'Nilon', 2000.00, NULL, NULL, 0, 'dang_ban', '2026-10-19 03:32:31', '2026-10-19 03:32:31'),
(7, 2, 'LM-SP-000004', 'abcd', 'abcd', 'aaaa', 'Lụa Satin', 500000.00, NULL, 'uploads/products/9a52443480bc017435fa0099e1fe5aae.jpg', 0, 'dang_ban', '2026-11-17 07:41:56', '2026-11-17 07:41:56');

-- --------------------------------------------------------

--
-- Table structure for table `thong_bao`
--

DROP TABLE IF EXISTS `thong_bao`;
CREATE TABLE IF NOT EXISTS `thong_bao` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nguoi_nhan_id` int UNSIGNED NOT NULL,
  `vai_tro_nhan` enum('customer','admin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tieu_de` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `noi_dung` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `loai` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `lien_ket` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `da_doc` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tb_nguoi_nhan` (`nguoi_nhan_id`,`vai_tro_nhan`),
  KEY `idx_tb_chua_doc` (`nguoi_nhan_id`,`vai_tro_nhan`,`da_doc`),
  KEY `idx_tb_thoi_gian` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `thong_bao`
--

INSERT INTO `thong_bao` (`id`, `nguoi_nhan_id`, `vai_tro_nhan`, `tieu_de`, `noi_dung`, `loai`, `lien_ket`, `da_doc`, `created_at`) VALUES
(1, 1, 'customer', 'Cập nhật đơn hàng LM261027020823184', 'Trạng thái đơn hàng: Chờ xác nhận → Đã giao. Thanh toán: Chưa thanh toán → Đã thanh toán.', 'order_update', 'thanhtoan.php?order=1', 1, '2026-10-27 02:09:14'),
(2, 3, 'admin', 'TEST thông báo', 'Đây là thông báo kiểm tra hệ thống.', 'test', NULL, 1, '2026-10-27 02:36:00'),
(3, 3, 'admin', 'Có đơn hàng mới', 'Đơn hàng LM261027070202 vừa được đặt. Tổng thanh toán: 1.570.000đ.', 'new_order', 'orders.php?view=5', 0, '2026-10-27 03:22:36'),
(4, 3, 'admin', 'Có đơn hàng mới', 'Đơn hàng LM26102709C863 vừa được đặt. Tổng thanh toán: 680.000đ.', 'new_order', 'orders.php?view=6', 0, '2026-10-27 03:28:36'),
(5, 1, 'customer', 'Đơn hàng được xác nhận · LM26102709C863', 'Trạng thái đơn hàng: Chờ xác nhận → Đã xác nhận.', 'order_update', 'thanhtoan.php?order=6', 0, '2026-11-14 12:42:01'),
(6, 3, 'admin', 'Có đơn hàng mới', 'Đơn hàng LM261117EED375 vừa được đặt. Tổng thanh toán: 1.810.000đ.', 'new_order', 'orders.php?view=7', 0, '2026-11-17 07:35:41'),
(7, 1, 'customer', 'Đặt hàng thành công', 'La Muse đã tiếp nhận đơn hàng LM261117EED375. Đơn hàng hiện đang chờ xác nhận. Cảm ơn bạn đã lựa chọn La Muse!', 'order_placed', 'thanhtoan.php?order=7', 0, '2026-11-17 07:35:41'),
(8, 1, 'customer', 'Đơn hàng bị hủy · LM261117EED375', 'Trạng thái đơn hàng: Chờ xác nhận → Đã hủy.', 'order_update', 'thanhtoan.php?order=7', 0, '2026-11-17 07:38:08'),
(9, 3, 'admin', 'Có đơn hàng mới', 'Đơn hàng LM261117C340E8 vừa được đặt. Tổng thanh toán: 2.530.000đ.', 'new_order', 'orders.php?view=8', 0, '2026-11-17 07:46:36'),
(10, 1, 'customer', 'Đặt hàng thành công', 'La Muse đã tiếp nhận đơn hàng LM261117C340E8. Đơn hàng hiện đang chờ xác nhận. Cảm ơn bạn đã lựa chọn La Muse!', 'order_placed', 'thanhtoan.php?order=8', 0, '2026-11-17 07:46:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','locked') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `dia_chi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phuong_xa` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tinh_thanh` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('customer','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `phone`, `status`, `created_at`, `dia_chi`, `phuong_xa`, `tinh_thanh`, `role`) VALUES
(1, 'Meo Bel', 'melbel@gmail.com', '$2y$10$mRXgMsY3QkJ0fXblKdyjye8NMQ3R4aobySV92mrTeNrffQ6BGHoI.', '0312456789', 'active', '2026-10-17 08:03:13', NULL, NULL, 'Thành phố Hải Phòng', 'customer'),
(2, 'abc', 'avc@gmail.com', '$2y$10$RJ5q19K5bunhzprLB01//uCJZGAII3emLBPEsSYyzNBS0/qVpttBm', NULL, 'active', '2026-10-18 10:42:18', NULL, NULL, NULL, 'customer'),
(3, 'Admin', 'admin@gmail.com', '$2y$10$ckh.GL1llw4OcjNtbMiwBuhU/QPJbepg3.ljBc/l/Xz4vqIwcmZK6', NULL, 'active', '2026-10-19 02:41:42', NULL, NULL, NULL, 'admin');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bien_the_sanpham`
--
ALTER TABLE `bien_the_sanpham`
  ADD CONSTRAINT `fk_bienthe_kichthuoc` FOREIGN KEY (`kich_thuoc_id`) REFERENCES `kichthuoc` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bienthe_mausac` FOREIGN KEY (`mau_sac_id`) REFERENCES `mausac` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bienthe_sanpham` FOREIGN KEY (`san_pham_id`) REFERENCES `sanpham` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD CONSTRAINT `fk_ct_bien_the` FOREIGN KEY (`bien_the_id`) REFERENCES `bien_the_sanpham` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ct_don_hang` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `don_hang`
--
ALTER TABLE `don_hang`
  ADD CONSTRAINT `fk_don_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `hinhanh_sanpham`
--
ALTER TABLE `hinhanh_sanpham`
  ADD CONSTRAINT `fk_hinhanh_sanpham` FOREIGN KEY (`san_pham_id`) REFERENCES `sanpham` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sanpham`
--
ALTER TABLE `sanpham`
  ADD CONSTRAINT `fk_sanpham_danhmuc` FOREIGN KEY (`danh_muc_id`) REFERENCES `danhmuc` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD CONSTRAINT `fk_tb_users` FOREIGN KEY (`nguoi_nhan_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


-- La Muse: bổ sung quản lý khu vực và lựa chọn nội dung trang chủ.
-- Chạy trong database lamuse sau khi đã chạy SQL trang_chu_noi_dung trước đó.

CREATE TABLE IF NOT EXISTS trang_chu_khu_vuc (
    ma_khu_vuc VARCHAR(40) NOT NULL,
    hien_thi TINYINT(1) NOT NULL DEFAULT 1,
    thu_tu INT NOT NULL DEFAULT 0,
    PRIMARY KEY (ma_khu_vuc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS trang_chu_san_pham (
    san_pham_id INT NOT NULL,
    thu_tu INT NOT NULL DEFAULT 0,
    PRIMARY KEY (san_pham_id),
    KEY idx_trang_chu_san_pham_order (thu_tu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS trang_chu_danh_muc (
    danh_muc_id INT NOT NULL,
    thu_tu INT NOT NULL DEFAULT 0,
    PRIMARY KEY (danh_muc_id),
    KEY idx_trang_chu_danh_muc_order (thu_tu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO trang_chu_khu_vuc (ma_khu_vuc,hien_thi,thu_tu) VALUES
('collections',1,1),('story',1,2),('categories',1,3),
('featured',1,4),('new',1,5),('sale',1,6)
ON DUPLICATE KEY UPDATE ma_khu_vuc=VALUES(ma_khu_vuc);



-- La Muse: đánh dấu đơn hàng đã trừ tồn kho hay chưa.
-- Đơn hàng cũ mặc định = 0 để khi hủy không tự động cộng kho sai.
ALTER TABLE `don_hang`
    ADD COLUMN `ton_kho_da_tru` TINYINT(1) NOT NULL DEFAULT 0
    COMMENT '1: tồn kho đã được trừ; 0: chưa trừ hoặc đã hoàn kho';




-- Chạy một lần trong phpMyAdmin, chọn CSDL lamuse.
-- Không thay đổi hoặc xóa dữ liệu trong các bảng sản phẩm/biến thể hiện có.
CREATE TABLE IF NOT EXISTS `lich_su_bien_the` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `bien_the_id` INT NULL,
  `sku_snapshot` VARCHAR(60) NOT NULL,
  `hanh_dong` ENUM('create','update','delete') NOT NULL,
  `du_lieu_cu` JSON NULL,
  `du_lieu_moi` JSON NULL,
  `nguoi_thuc_hien` INT NULL,
  `thoi_gian` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lich_su_bien_the_id` (`bien_the_id`),
  KEY `idx_lich_su_bien_the_time` (`thoi_gian`),
  KEY `idx_lich_su_bien_the_actor` (`nguoi_thuc_hien`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
