-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3306
-- Thời gian đã tạo: Th12 10, 2026 lúc 05:54 AM
-- Phiên bản máy phục vụ: 8.4.7
-- Phiên bản PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `lamuse`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bien_the_sanpham`
--

DROP TABLE IF EXISTS `bien_the_sanpham`;
CREATE TABLE IF NOT EXISTS `bien_the_sanpham` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `san_pham_id` int UNSIGNED NOT NULL,
  `mau_sac_id` int UNSIGNED NOT NULL,
  `kich_thuoc_id` int UNSIGNED NOT NULL,
  `sku` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `bien_the_sanpham`
--

INSERT INTO `bien_the_sanpham` (`id`, `san_pham_id`, `mau_sac_id`, `kich_thuoc_id`, `sku`, `gia_ban`, `so_luong_ton`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 1, 1, 3, 'LM-VHN-001-1-3', NULL, 5, 1, '2026-10-14 04:16:14', '2026-10-14 04:16:14'),
(2, 1, 2, 3, 'LM-VHN-001-2-3', NULL, 4, 1, '2026-10-14 04:16:14', '2026-10-27 02:42:54'),
(3, 1, 1, 2, 'LM-VHN-001-1-2', NULL, 4, 1, '2026-10-14 04:16:14', '2026-10-27 02:08:23'),
(4, 1, 2, 2, 'LM-VHN-001-2-2', NULL, 3, 1, '2026-10-14 04:16:14', '2026-11-30 05:08:07'),
(5, 1, 1, 1, 'LM-VHN-001-1-1', NULL, 3, 1, '2026-10-14 04:16:14', '2026-11-30 05:47:00'),
(6, 1, 2, 1, 'LM-VHN-001-2-1', NULL, 5, 1, '2026-10-14 04:16:14', '2026-10-14 04:16:14'),
(8, 2, 1, 1, 'LM-SP-000001-TR-S', NULL, 0, 1, '2026-10-15 14:02:38', '2026-11-30 04:42:52'),
(11, 5, 1, 3, 'LM-SP-000002-TR-L', NULL, 1, 1, '2026-10-19 03:27:39', '2026-10-27 02:50:14'),
(12, 6, 1, 1, 'LM-SP-000003-TR-S', NULL, 0, 1, '2026-10-19 03:32:50', '2026-12-05 04:04:23'),
(13, 6, 2, 3, 'LM-SP-000003-HN-L', NULL, 2, 1, '2026-10-19 03:33:14', '2026-10-19 03:33:14'),
(14, 6, 2, 2, 'LM-SP-000003-HN-M', NULL, 6, 1, '2026-10-19 03:33:30', '2026-10-19 03:33:30'),
(15, 6, 1, 2, 'LM-SP-000003-TR-M', NULL, 1, 1, '2026-10-19 03:34:43', '2026-10-19 03:34:43'),
(16, 7, 2, 1, 'LM-SP-000004-HN-S', NULL, 5, 1, '2026-11-17 07:44:19', '2026-11-17 07:44:19'),
(17, 8, 2, 2, 'LM-SP-000005-HN-M', NULL, 1, 1, '2026-12-04 03:42:00', '2026-12-08 11:53:05'),
(18, 8, 1, 3, 'LM-SP-000005-TR-L', NULL, 2, 1, '2026-12-04 03:42:00', '2026-12-04 03:42:00'),
(19, 9, 2, 2, 'LM-SP-000006-HN-M', NULL, 4, 1, '2026-12-08 11:54:42', '2026-12-09 18:26:28'),
(20, 9, 1, 3, 'LM-SP-000006-TR-L', NULL, 4, 1, '2026-12-08 11:54:42', '2026-12-08 11:54:42'),
(21, 10, 3, 1, 'LM-SP-000007-XA-S', NULL, 5, 1, '2026-12-10 05:28:29', '2026-12-10 05:28:29'),
(22, 10, 3, 2, 'LM-SP-000007-XA-M', NULL, 4, 1, '2026-12-10 05:28:29', '2026-12-10 05:28:29'),
(23, 11, 6, 3, 'LM-SP-000008-D-L', NULL, 6, 1, '2026-12-10 05:44:52', '2026-12-10 05:44:52'),
(24, 11, 6, 1, 'LM-SP-000008-D-S', NULL, 5, 1, '2026-12-10 05:44:52', '2026-12-10 05:44:52'),
(25, 11, 6, 2, 'LM-SP-000008-D-M', NULL, 7, 1, '2026-12-10 05:44:52', '2026-12-10 05:44:52'),
(26, 12, 3, 2, 'LM-SP-000009-XA-M', NULL, 5, 1, '2026-12-10 05:47:49', '2026-12-10 05:47:49'),
(27, 13, 1, 1, 'LM-SP-000010-TR-S', NULL, 3, 1, '2026-12-10 05:49:18', '2026-12-10 05:49:18'),
(28, 14, 4, 2, 'LM-SP-000011-XA-M', NULL, 3, 1, '2026-12-10 05:51:35', '2026-12-10 05:51:35');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_don_hang`
--

DROP TABLE IF EXISTS `chi_tiet_don_hang`;
CREATE TABLE IF NOT EXISTS `chi_tiet_don_hang` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `don_hang_id` int UNSIGNED NOT NULL,
  `bien_the_id` int UNSIGNED DEFAULT NULL,
  `ten_san_pham` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ma_san_pham` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ten_mau` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ten_size` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `don_gia` decimal(12,2) NOT NULL,
  `so_luong` int UNSIGNED NOT NULL,
  `thanh_tien` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ct_don_hang` (`don_hang_id`),
  KEY `idx_ct_bien_the` (`bien_the_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_don_hang`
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
(10, 8, 16, 'abcd', 'LM-SP-000004', 'Hồng', 'S', 500000.00, 5, 2500000.00),
(13, 11, 5, 'Váy hoa nhí trắng hồng', 'LM-VHN-001', 'Trắng', 'S', 890000.00, 1, 890000.00),
(14, 12, 12, 'bcd', 'LM-SP-000003', 'Trắng', 'S', 2000.00, 1, 2000.00),
(15, 13, 17, 'Đầm công chúa', 'LM-SP-000005', 'Hồng', 'M', 450180.00, 1, 450180.00),
(16, 14, 19, 'váy', 'LM-SP-000006', 'Hồng', 'M', 2000.00, 1, 2000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danhmuc`
--

DROP TABLE IF EXISTS `danhmuc`;
CREATE TABLE IF NOT EXISTS `danhmuc` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `ten_danh_muc` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mo_ta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `trang_thai` tinyint(1) NOT NULL DEFAULT '1',
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danhmuc`
--

INSERT INTO `danhmuc` (`id`, `ten_danh_muc`, `slug`, `mo_ta`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 'Váy đầm', 'vay-dam', 'Các mẫu váy đầm nữ tính, thanh lịch của La Muse', 1, '2026-10-14 04:09:22', '2026-10-14 04:09:22'),
(2, 'abc', 'abc', '', 1, '2026-11-17 07:28:41', '2026-11-17 07:28:41'),
(3, 'Chân váy', 'chân-váy', '', 1, '2026-12-10 05:21:17', '2026-12-10 05:21:17');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hang`
--

DROP TABLE IF EXISTS `don_hang`;
CREATE TABLE IF NOT EXISTS `don_hang` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `ma_don_hang` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `ten_nguoi_nhan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `so_dien_thoai` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dia_chi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phuong_xa` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quan_huyen` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tinh_thanh` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ghi_chu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `tong_tien` decimal(12,2) NOT NULL DEFAULT '0.00',
  `phi_van_chuyen` decimal(12,2) NOT NULL DEFAULT '0.00',
  `giam_gia` decimal(12,2) NOT NULL DEFAULT '0.00',
  `thanh_tien` decimal(12,2) NOT NULL DEFAULT '0.00',
  `phuong_thuc_thanh_toan` enum('cod','bank_transfer') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `nguon_thanh_toan` enum('legacy','pending','cod','manual_bank','sepay_live','sepay_sandbox','simulation') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'legacy',
  `trang_thai_thanh_toan` enum('unpaid','paid','refunded') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `trang_thai_don_hang` enum('pending','confirmed','shipping','delivered','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `ngay_dat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `ton_kho_da_tru` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1: tồn kho đã được trừ; 0: chưa trừ hoặc đã hoàn kho',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ma_don_hang` (`ma_don_hang`),
  KEY `idx_don_user` (`user_id`),
  KEY `idx_don_trang_thai` (`trang_thai_don_hang`),
  KEY `idx_don_ngay_dat` (`ngay_dat`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `don_hang`
--

INSERT INTO `don_hang` (`id`, `ma_don_hang`, `user_id`, `ten_nguoi_nhan`, `so_dien_thoai`, `email`, `dia_chi`, `phuong_xa`, `quan_huyen`, `tinh_thanh`, `ghi_chu`, `tong_tien`, `phi_van_chuyen`, `giam_gia`, `thanh_tien`, `phuong_thuc_thanh_toan`, `nguon_thanh_toan`, `trang_thai_thanh_toan`, `trang_thai_don_hang`, `ngay_dat`, `ngay_cap_nhat`, `ton_kho_da_tru`) VALUES
(1, 'LM261027020823184', 1, 'Meo Bel', '0312456789', 'melbel@gmail.com', 'hoa quả sơn', NULL, NULL, 'Thành phố Hải Phòng', NULL, 890000.00, 30000.00, 0.00, 920000.00, 'cod', 'legacy', 'paid', 'delivered', '2026-10-27 09:08:23', '2026-10-27 09:09:14', 0),
(2, 'LM261027023919578', 1, 'Meo Bel', '0312456789', 'melbel@gmail.com', 'hoa quả sơn', NULL, NULL, 'Thành phố Hải Phòng', NULL, 650000.00, 30000.00, 0.00, 680000.00, 'cod', 'legacy', 'unpaid', 'pending', '2026-10-27 09:39:19', '2026-10-27 09:39:19', 0),
(3, 'LM261027024254403', 1, 'Meo Bel', '0312456789', 'melbel@gmail.com', 'hoa quả sơn', NULL, NULL, 'Thành phố Hải Phòng', NULL, 890000.00, 30000.00, 0.00, 920000.00, 'cod', 'legacy', 'unpaid', 'pending', '2026-10-27 09:42:54', '2026-10-27 09:42:54', 0),
(4, 'LM261027025014431', 1, 'Meo Bel', '0312456789', 'melbel@gmail.com', 'hoa quả sơn', NULL, NULL, 'Thành phố Hải Phòng', NULL, 30000.00, 30000.00, 0.00, 60000.00, 'cod', 'legacy', 'unpaid', 'pending', '2026-10-27 09:50:14', '2026-10-27 09:50:14', 0),
(5, 'LM261027070202', 1, 'chằm', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, 'có dc nhận ng mẫu k', 1540000.00, 30000.00, 0.00, 1570000.00, 'cod', 'legacy', 'unpaid', 'pending', '2026-10-27 10:22:35', '2026-10-27 10:22:35', 0),
(6, 'LM26102709C863', 1, 'chằm', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, NULL, 650000.00, 30000.00, 0.00, 680000.00, 'cod', 'legacy', 'unpaid', 'confirmed', '2026-10-27 10:28:36', '2026-11-14 19:42:01', 0),
(7, 'LM261117EED375', 1, 'abv', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, NULL, 1780000.00, 30000.00, 0.00, 1810000.00, 'bank_transfer', 'legacy', 'unpaid', 'cancelled', '2026-11-17 14:35:41', '2026-11-17 14:38:08', 0),
(8, 'LM261117C340E8', 1, 'abv', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, NULL, 2500000.00, 30000.00, 0.00, 2530000.00, 'cod', 'legacy', 'unpaid', 'pending', '2026-11-17 14:46:36', '2026-11-17 14:46:36', 0),
(11, 'LM2611308518EA', 1, 'abv', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, NULL, 890000.00, 30000.00, 0.00, 920000.00, 'bank_transfer', 'pending', 'unpaid', 'pending', '2026-11-30 12:47:00', '2026-11-30 12:47:00', 1),
(12, 'LM261205AD2CC5', 1, 'chằm', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, NULL, 2000.00, 30000.00, 0.00, 32000.00, 'bank_transfer', 'pending', 'unpaid', 'pending', '2026-12-05 11:04:23', '2026-12-05 11:04:23', 1),
(13, 'LM2612075812EC', 1, 'chằm', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, NULL, 450180.00, 30000.00, 0.00, 480180.00, 'bank_transfer', 'pending', 'unpaid', 'cancelled', '2026-12-08 00:32:47', '2026-12-08 18:53:05', 0),
(14, 'LM2612091EC469', 1, 'chằm', '0312456789', 'melbel@gmail.com', '123', NULL, NULL, NULL, NULL, 2000.00, 30000.00, 0.00, 32000.00, 'bank_transfer', 'pending', 'unpaid', 'pending', '2026-12-10 01:26:28', '2026-12-10 01:26:28', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hinhanh_sanpham`
--

DROP TABLE IF EXISTS `hinhanh_sanpham`;
CREATE TABLE IF NOT EXISTS `hinhanh_sanpham` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `san_pham_id` int UNSIGNED NOT NULL,
  `duong_dan` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mo_ta_anh` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thu_tu` int UNSIGNED NOT NULL DEFAULT '0',
  `anh_chinh` tinyint(1) NOT NULL DEFAULT '0',
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_hinhanh_sanpham` (`san_pham_id`),
  KEY `idx_hinhanh_thutu` (`san_pham_id`,`thu_tu`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `hinhanh_sanpham`
--

INSERT INTO `hinhanh_sanpham` (`id`, `san_pham_id`, `duong_dan`, `mo_ta_anh`, `thu_tu`, `anh_chinh`, `ngay_tao`) VALUES
(1, 1, 'uploads/products/0ffc8d9da2c5830c6c86ad217125277c.jpg', 'Váy hoa nhí trắng hồng', 1, 0, '2026-11-14 11:42:40');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `kichthuoc`
--

DROP TABLE IF EXISTS `kichthuoc`;
CREATE TABLE IF NOT EXISTS `kichthuoc` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `ten_size` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `thu_tu` smallint NOT NULL DEFAULT '0',
  `trang_thai` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `ten_size` (`ten_size`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `kichthuoc`
--

INSERT INTO `kichthuoc` (`id`, `ten_size`, `thu_tu`, `trang_thai`) VALUES
(1, 'S', 2, 1),
(2, 'M', 3, 1),
(3, 'L', 4, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_bien_the`
--

DROP TABLE IF EXISTS `lich_su_bien_the`;
CREATE TABLE IF NOT EXISTS `lich_su_bien_the` (
  `id` int NOT NULL AUTO_INCREMENT,
  `bien_the_id` int DEFAULT NULL,
  `sku_snapshot` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hanh_dong` enum('create','update','delete') COLLATE utf8mb4_unicode_ci NOT NULL,
  `du_lieu_cu` json DEFAULT NULL,
  `du_lieu_moi` json DEFAULT NULL,
  `nguoi_thuc_hien` int DEFAULT NULL,
  `thoi_gian` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_bien_the_id` (`bien_the_id`),
  KEY `idx_nguoi_thuc_hien` (`nguoi_thuc_hien`),
  KEY `idx_thoi_gian` (`thoi_gian`),
  KEY `idx_hanh_dong` (`hanh_dong`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lich_su_bien_the`
--

INSERT INTO `lich_su_bien_the` (`id`, `bien_the_id`, `sku_snapshot`, `hanh_dong`, `du_lieu_cu`, `du_lieu_moi`, `nguoi_thuc_hien`, `thoi_gian`) VALUES
(1, 17, 'LM-SP-000005-HN-M', 'create', NULL, '{\"sku\": \"LM-SP-000005-HN-M\", \"gia_ban\": null, \"mau_sac_id\": 2, \"trang_thai\": 1, \"san_pham_id\": 8, \"so_luong_ton\": 1, \"kich_thuoc_id\": 2}', 3, '2026-12-04 10:42:00'),
(2, 18, 'LM-SP-000005-TR-L', 'create', NULL, '{\"sku\": \"LM-SP-000005-TR-L\", \"gia_ban\": null, \"mau_sac_id\": 1, \"trang_thai\": 1, \"san_pham_id\": 8, \"so_luong_ton\": 2, \"kich_thuoc_id\": 3}', 3, '2026-12-04 10:42:00'),
(3, 19, 'LM-SP-000006-HN-M', 'create', NULL, '{\"sku\": \"LM-SP-000006-HN-M\", \"gia_ban\": null, \"mau_sac_id\": 2, \"trang_thai\": 1, \"san_pham_id\": 9, \"so_luong_ton\": 5, \"kich_thuoc_id\": 2}', 3, '2026-12-08 18:54:42'),
(4, 20, 'LM-SP-000006-TR-L', 'create', NULL, '{\"sku\": \"LM-SP-000006-TR-L\", \"gia_ban\": null, \"mau_sac_id\": 1, \"trang_thai\": 1, \"san_pham_id\": 9, \"so_luong_ton\": 4, \"kich_thuoc_id\": 3}', 3, '2026-12-08 18:54:42'),
(5, 21, 'LM-SP-000007-XA-S', 'create', NULL, '{\"sku\": \"LM-SP-000007-XA-S\", \"gia_ban\": null, \"mau_sac_id\": 3, \"trang_thai\": 1, \"san_pham_id\": 10, \"so_luong_ton\": 5, \"kich_thuoc_id\": 1}', 3, '2026-12-10 12:28:29'),
(6, 22, 'LM-SP-000007-XA-M', 'create', NULL, '{\"sku\": \"LM-SP-000007-XA-M\", \"gia_ban\": null, \"mau_sac_id\": 3, \"trang_thai\": 1, \"san_pham_id\": 10, \"so_luong_ton\": 4, \"kich_thuoc_id\": 2}', 3, '2026-12-10 12:28:29'),
(7, 23, 'LM-SP-000008-D-L', 'create', NULL, '{\"sku\": \"LM-SP-000008-D-L\", \"gia_ban\": null, \"mau_sac_id\": 6, \"trang_thai\": 1, \"san_pham_id\": 11, \"so_luong_ton\": 6, \"kich_thuoc_id\": 3}', 3, '2026-12-10 12:44:52'),
(8, 24, 'LM-SP-000008-D-S', 'create', NULL, '{\"sku\": \"LM-SP-000008-D-S\", \"gia_ban\": null, \"mau_sac_id\": 6, \"trang_thai\": 1, \"san_pham_id\": 11, \"so_luong_ton\": 5, \"kich_thuoc_id\": 1}', 3, '2026-12-10 12:44:52'),
(9, 25, 'LM-SP-000008-D-M', 'create', NULL, '{\"sku\": \"LM-SP-000008-D-M\", \"gia_ban\": null, \"mau_sac_id\": 6, \"trang_thai\": 1, \"san_pham_id\": 11, \"so_luong_ton\": 7, \"kich_thuoc_id\": 2}', 3, '2026-12-10 12:44:52'),
(10, 26, 'LM-SP-000009-XA-M', 'create', NULL, '{\"sku\": \"LM-SP-000009-XA-M\", \"gia_ban\": null, \"mau_sac_id\": 3, \"trang_thai\": 1, \"san_pham_id\": 12, \"so_luong_ton\": 5, \"kich_thuoc_id\": 2}', 3, '2026-12-10 12:47:49'),
(11, 27, 'LM-SP-000010-TR-S', 'create', NULL, '{\"sku\": \"LM-SP-000010-TR-S\", \"gia_ban\": null, \"mau_sac_id\": 1, \"trang_thai\": 1, \"san_pham_id\": 13, \"so_luong_ton\": 3, \"kich_thuoc_id\": 1}', 3, '2026-12-10 12:49:18'),
(12, 28, 'LM-SP-000011-XA-M', 'create', NULL, '{\"sku\": \"LM-SP-000011-XA-M\", \"gia_ban\": null, \"mau_sac_id\": 4, \"trang_thai\": 1, \"san_pham_id\": 14, \"so_luong_ton\": 3, \"kich_thuoc_id\": 2}', 3, '2026-12-10 12:51:35');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lich_su_gia_sanpham`
--

DROP TABLE IF EXISTS `lich_su_gia_sanpham`;
CREATE TABLE IF NOT EXISTS `lich_su_gia_sanpham` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `san_pham_id` int NOT NULL,
  `hanh_dong` enum('price_change','discount_change') COLLATE utf8mb4_unicode_ci NOT NULL,
  `du_lieu_cu` json DEFAULT NULL,
  `du_lieu_moi` json DEFAULT NULL,
  `nguoi_thuc_hien` int DEFAULT NULL,
  `thoi_gian` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lich_su_gia_sanpham` (`san_pham_id`,`thoi_gian`),
  KEY `idx_lich_su_gia_user` (`nguoi_thuc_hien`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lich_su_gia_sanpham`
--

INSERT INTO `lich_su_gia_sanpham` (`id`, `san_pham_id`, `hanh_dong`, `du_lieu_cu`, `du_lieu_moi`, `nguoi_thuc_hien`, `thoi_gian`) VALUES
(1, 8, 'discount_change', '{\"gia_niem_yet\": 500000, \"gia_khuyen_mai\": 400000, \"phan_tram_giam\": 20}', '{\"gia_niem_yet\": 520000, \"gia_khuyen_mai\": 421200, \"phan_tram_giam\": 19}', 3, '2026-12-04 10:44:18'),
(2, 8, 'discount_change', '{\"gia_niem_yet\": 520000, \"gia_khuyen_mai\": 421200, \"phan_tram_giam\": 19}', '{\"gia_niem_yet\": 549000, \"gia_khuyen_mai\": 450180, \"phan_tram_giam\": 18}', 3, '2026-12-04 10:48:40'),
(3, 10, 'discount_change', '{\"gia_niem_yet\": 10000, \"gia_khuyen_mai\": 0, \"phan_tram_giam\": 100}', '{\"gia_niem_yet\": 9000, \"gia_khuyen_mai\": null, \"phan_tram_giam\": null}', 3, '2026-12-10 12:29:03'),
(4, 11, 'discount_change', '{\"gia_niem_yet\": 1000, \"gia_khuyen_mai\": 0, \"phan_tram_giam\": 100}', '{\"gia_niem_yet\": 1000, \"gia_khuyen_mai\": null, \"phan_tram_giam\": null}', 3, '2026-12-10 12:45:20');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `mausac`
--

DROP TABLE IF EXISTS `mausac`;
CREATE TABLE IF NOT EXISTS `mausac` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `ten_mau` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ma_hex` char(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trang_thai` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `ten_mau` (`ten_mau`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `mausac`
--

INSERT INTO `mausac` (`id`, `ten_mau`, `ma_hex`, `trang_thai`) VALUES
(1, 'Trắng', '#FFFFFF', 1),
(2, 'Hồng', '#F4A7BB', 1),
(3, 'Xám', '#C0C0C0', 1),
(4, 'Xanh dương', '#6CB8F0', 1),
(5, 'Vàng', '#FFF44F', 1),
(6, 'Đỏ', '#EB2315', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `payment_simulations`
--

DROP TABLE IF EXISTS `payment_simulations`;
CREATE TABLE IF NOT EXISTS `payment_simulations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaction_code` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_id` int UNSIGNED NOT NULL,
  `order_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('success','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'success',
  `payment_method` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'simulation',
  `simulated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_simulation_transaction_code` (`transaction_code`),
  KEY `idx_simulation_order_id` (`order_id`),
  KEY `idx_simulation_user_id` (`user_id`),
  KEY `idx_simulation_status` (`status`),
  KEY `idx_simulation_time` (`simulated_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sanpham`
--

DROP TABLE IF EXISTS `sanpham`;
CREATE TABLE IF NOT EXISTS `sanpham` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `danh_muc_id` int UNSIGNED NOT NULL,
  `ma_san_pham` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ten_san_pham` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(220) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mo_ta` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `chat_lieu` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gia_niem_yet` decimal(12,2) NOT NULL DEFAULT '0.00',
  `gia_khuyen_mai` decimal(12,2) DEFAULT NULL,
  `anh_dai_dien` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `noi_bat` tinyint(1) NOT NULL DEFAULT '0',
  `trang_thai` enum('dang_ban','an','ngung_kinh_doanh') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dang_ban',
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ma_san_pham` (`ma_san_pham`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_sanpham_danhmuc` (`danh_muc_id`),
  KEY `idx_sanpham_trangthai` (`trang_thai`),
  KEY `idx_sanpham_noibat` (`noi_bat`),
  KEY `idx_sanpham_ten` (`ten_san_pham`)
) ENGINE=InnoDB AUTO_INCREMENT=15
DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sanpham`
--

INSERT INTO `sanpham` (`id`, `danh_muc_id`, `ma_san_pham`, `ten_san_pham`, `slug`, `mo_ta`, `chat_lieu`, `gia_niem_yet`, `gia_khuyen_mai`, `anh_dai_dien`, `noi_bat`, `trang_thai`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(1, 1, 'LM-VHN-001', 'Váy hoa nhí trắng hồng', 'vay-hoa-nhi-trang-hong', 'Váy hoa nhí nhẹ nhàng với hai màu trắng và hồng.', 'Voan', 890000.00, NULL, 'images/vay-hoa-nhi.jpg', 1, 'dang_ban', '2026-10-14 04:11:21', '2026-10-14 04:11:21'),
(2, 1, 'LM-SP-000001', 'Đầm lụa hai dây thanh lịch', 'đầm-lụa-hai-dây-thanh-lịch', 'Khi vẻ đẹp cổ điển hòa quyện cùng tinh thần hiện đại, chiếc đầm dạ hội tone màu Trắng Kemchính là tuyệt tác thời trang dành riêng cho những quý cô yêu thích sự thanh lịch và sang trọng.', 'Lụa Satin', 850000.00, 650000.00, 'uploads/products/bbf8dfd76c50c143fdd38e05d3a02619.jpg', 0, 'dang_ban', '2026-10-15 13:45:19', '2026-10-15 13:45:19'),
(5, 1, 'LM-SP-000002', 'abc', 'abc', '', 'Nilon', 50000.00, 30000.00, 'uploads/products/f4033787fff454600c2eefcd18aea574.jpg', 0, 'dang_ban', '2026-10-19 03:27:17', '2026-12-10 05:41:43'),
(6, 1, 'LM-SP-000003', 'bcd', 'bcd', '', 'Nilon', 2000.00, 0.00, 'uploads/products/81b2c633a597e8163eafc8cdc469797e.webp', 0, 'dang_ban', '2026-10-19 03:32:31', '2026-12-10 05:40:35'),
(7, 2, 'LM-SP-000004', 'abcd', 'abcd', 'aaaa', 'Lụa Satin', 500000.00, 0.00, 'uploads/products/665e8d0183540b217910b2ed09518559.jpg', 0, 'dang_ban', '2026-11-17 07:41:56', '2026-12-10 05:40:20'),
(8, 1, 'LM-SP-000005', 'Đầm công chúa', 'đầm-công-chúa', '', 'Lụa Satin', 549000.00, 450180.00, 'uploads/products/d091d3646e1ffcbc546e02885d92475b.webp', 1, 'dang_ban', '2026-12-04 03:42:00', '2026-12-04 03:48:40'),
(9, 1, 'LM-SP-000006', 'váy', 'váy', '', '', 2000.00, NULL, 'uploads/products/63d774675504a40df114370d25e47c67.webp', 0, 'dang_ban', '2026-12-08 11:54:42', '2026-12-10 05:38:44'),
(10, 3, 'LM-SP-000007', 'Chân váy nữ kẻ caro đen trắng xếp ly', 'chân-váy-nữ-kẻ-caro-đen-trắng-xếp-ly', 'Váy ngắn xếp ly kẻ caro đen trắng có khóa kéo đơn giản phong cách đại học thường ngày cho nữ, mùa xuân/hè', 'Vải', 9000.00, NULL, 'uploads/products/bc3f1e26bfbe6a4649daf4d6e6145f4e.jpg', 0, 'dang_ban', '2026-12-10 05:28:29', '2026-12-10 05:38:44'),
(11, 1, 'LM-SP-000008', 'Đầm ôm sát dài tay hở vai', 'đầm-ôm-sát-dài-tay-hở-vai', 'Đầm ôm sát dài tay hở vai, thắt nơ phía trước, màu đỏ đuôi cá, chất liệu ren, thích hợp cho tiệc tùng, ngày Valentine, đám cưới, Giáng sinh, năm mới.', 'Ren', 1000.00, 0.00, 'uploads/products/2e20089400857661328d5e385ba88bcb.jpg', 0, 'dang_ban', '2026-12-10 05:44:52', '2026-12-10 05:45:20'),
(12, 1, 'LM-SP-000009', 'Váy ngắn', 'váy-ngắn', ' Váy ngắn màu tương phản, eo nhún Bardot phong cách đại học thu/đông cho nữ, tôn dáng', 'Vải', 2000.00, 0.00, 'uploads/products/f70d5f4ed6eacb17505005532641d4c4.webp', 0, 'dang_ban', '2026-12-10 05:47:49', '2026-12-10 05:47:49'),
(13, 1, 'LM-SP-000010', 'váy đi biển', 'váy-đi-biển', '', 'Vải', 1000.00, 0.00, 'uploads/products/36d53714247dbefbb1d857a8793456ea.jpg', 0, 'dang_ban', '2026-12-10 05:49:18', '2026-12-10 05:49:18'),
(14, 1, 'LM-SP-000011', 'váy đi chơi', 'váy-đi-chơi', '', 'Lụa Satin', 4000.00, 0.00, 'uploads/products/6a9aabbc0992408bec7551126a673207.jpg', 1, 'dang_ban', '2026-12-10 05:51:35', '2026-12-10 05:51:35');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sepay_payment_attempts`
--

DROP TABLE IF EXISTS `sepay_payment_attempts`;
CREATE TABLE IF NOT EXISTS `sepay_payment_attempts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` int UNSIGNED NOT NULL,
  `invoice_number` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'VND',
  `environment` enum('sandbox','live') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sandbox',
  `status` enum('created','paid','failed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'created',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sepay_invoice_number` (`invoice_number`),
  KEY `idx_sepay_attempt_order_status` (`order_id`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `sepay_payment_attempts`
--

INSERT INTO `sepay_payment_attempts` (`id`, `order_id`, `invoice_number`, `amount`, `currency`, `environment`, `status`, `created_at`, `updated_at`) VALUES
(1, 13, 'LM13-A3722A1407EA43C6', 480180.00, 'VND', 'sandbox', 'created', '2026-12-08 00:39:36', '2026-12-08 00:39:36'),
(2, 14, 'LM14-D66FDB9188274A81', 32000.00, 'VND', 'sandbox', 'created', '2026-12-10 01:26:35', '2026-12-10 01:26:35');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sepay_transactions`
--

DROP TABLE IF EXISTS `sepay_transactions`;
CREATE TABLE IF NOT EXISTS `sepay_transactions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ID giao dịch từ SePay hoặc ID mô phỏng cũ',
  `order_id` bigint UNSIGNED DEFAULT NULL COMMENT 'ID đơn hàng La Muse',
  `order_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Mã đơn hàng La Muse',
  `amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `transfer_content` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_code` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_type` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_date` datetime DEFAULT NULL,
  `raw_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `status` enum('received','matched','unmatched','invalid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'received',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transaction_id` (`transaction_id`),
  KEY `idx_sepay_order_id` (`order_id`),
  KEY `idx_sepay_order_code` (`order_code`),
  KEY `idx_sepay_status` (`status`),
  KEY `idx_sepay_transaction_date` (`transaction_date`)
) ;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thong_bao`
--

DROP TABLE IF EXISTS `thong_bao`;
CREATE TABLE IF NOT EXISTS `thong_bao` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nguoi_nhan_id` int UNSIGNED NOT NULL,
  `vai_tro_nhan` enum('customer','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tieu_de` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `noi_dung` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `loai` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `lien_ket` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `da_doc` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tb_nguoi_nhan` (`nguoi_nhan_id`,`vai_tro_nhan`),
  KEY `idx_tb_chua_doc` (`nguoi_nhan_id`,`vai_tro_nhan`,`da_doc`),
  KEY `idx_tb_thoi_gian` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `thong_bao`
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
(10, 1, 'customer', 'Đặt hàng thành công', 'La Muse đã tiếp nhận đơn hàng LM261117C340E8. Đơn hàng hiện đang chờ xác nhận. Cảm ơn bạn đã lựa chọn La Muse!', 'order_placed', 'thanhtoan.php?order=8', 0, '2026-11-17 07:46:36'),
(11, 3, 'admin', 'Có đơn hàng mới', 'Đơn hàng LM2611308518EA vừa được đặt. Tổng thanh toán: 920.000đ.', 'new_order', 'orders.php?view=11', 0, '2026-11-30 05:47:00'),
(12, 1, 'customer', 'Đặt hàng thành công', 'La Muse đã tiếp nhận đơn hàng LM2611308518EA. Đơn hàng hiện đang chờ xác nhận. Cảm ơn bạn đã lựa chọn La Muse!', 'order_placed', 'thanhtoan.php?order=11', 0, '2026-11-30 05:47:00'),
(13, 1, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm Đầm công chúa. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=8', 0, '2026-12-04 03:42:00'),
(14, 2, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm Đầm công chúa. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=8', 0, '2026-12-04 03:42:00'),
(15, 1, 'customer', 'Ưu đãi mới dành cho bạn', 'Sản phẩm Đầm công chúa hiện có giá ưu đãi 450.180đ. Khám phá ngay tại La Muse.', 'marketing_discount', 'chitietsanpham.php?id=8', 0, '2026-12-04 03:48:40'),
(16, 2, 'customer', 'Ưu đãi mới dành cho bạn', 'Sản phẩm Đầm công chúa hiện có giá ưu đãi 450.180đ. Khám phá ngay tại La Muse.', 'marketing_discount', 'chitietsanpham.php?id=8', 0, '2026-12-04 03:48:40'),
(17, 3, 'admin', 'Có đơn hàng mới', 'Đơn hàng LM261205AD2CC5 vừa được đặt. Tổng thanh toán: 32.000đ.', 'new_order', 'orders.php?view=12', 0, '2026-12-05 04:04:23'),
(18, 1, 'customer', 'Đặt hàng thành công', 'La Muse đã tiếp nhận đơn hàng LM261205AD2CC5. Đơn hàng hiện đang chờ xác nhận. Cảm ơn bạn đã lựa chọn La Muse!', 'order_placed', 'thanhtoan.php?order=12', 0, '2026-12-05 04:04:23'),
(19, 3, 'admin', 'Có đơn hàng mới', 'Đơn hàng LM2612075812EC vừa được đặt. Tổng thanh toán: 480.180đ.', 'new_order', 'orders.php?view=13', 0, '2026-12-07 17:32:47'),
(20, 1, 'customer', 'Đặt hàng thành công', 'La Muse đã tiếp nhận đơn hàng LM2612075812EC. Đơn hàng hiện đang chờ xác nhận. Cảm ơn bạn đã lựa chọn La Muse!', 'order_placed', 'thanhtoan.php?order=13', 0, '2026-12-07 17:32:47'),
(21, 1, 'customer', 'Đơn hàng đã được hủy · LM2612075812EC', 'Nàng đã hủy đơn hàng thành công.', 'order_update', 'account.php#order-history', 0, '2026-12-08 11:53:05'),
(22, 1, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm váy. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=9', 0, '2026-12-08 11:54:42'),
(23, 2, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm váy. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=9', 0, '2026-12-08 11:54:42'),
(24, 3, 'admin', 'Có đơn hàng mới', 'Đơn hàng LM2612091EC469 vừa được đặt. Tổng thanh toán: 32.000đ.', 'new_order', 'orders.php?view=14', 0, '2026-12-09 18:26:28'),
(25, 1, 'customer', 'Đặt hàng thành công', 'La Muse đã tiếp nhận đơn hàng LM2612091EC469. Đơn hàng hiện đang chờ xác nhận. Cảm ơn bạn đã lựa chọn La Muse!', 'order_placed', 'thanhtoan.php?order=14', 0, '2026-12-09 18:26:28'),
(26, 1, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm Chân váy nữ kẻ caro đen trắng xếp ly. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=10', 0, '2026-12-10 05:28:29'),
(27, 2, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm Chân váy nữ kẻ caro đen trắng xếp ly. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=10', 0, '2026-12-10 05:28:29'),
(28, 1, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm Đầm ôm sát dài tay hở vai. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=11', 0, '2026-12-10 05:44:52'),
(29, 2, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm Đầm ôm sát dài tay hở vai. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=11', 0, '2026-12-10 05:44:52'),
(30, 1, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm Váy ngắn. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=12', 0, '2026-12-10 05:47:49'),
(31, 2, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm Váy ngắn. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=12', 0, '2026-12-10 05:47:49'),
(32, 1, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm váy đi biển. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=13', 0, '2026-12-10 05:49:18'),
(33, 2, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm váy đi biển. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=13', 0, '2026-12-10 05:49:18'),
(34, 1, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm váy đi chơi. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=14', 0, '2026-12-10 05:51:35'),
(35, 2, 'customer', 'Sản phẩm mới tại La Muse', 'La Muse vừa giới thiệu sản phẩm váy đi chơi. Ghé xem bộ sưu tập mới nhất của chúng tôi nhé.', 'marketing_new_product', 'chitietsanpham.php?id=14', 0, '2026-12-10 05:51:35');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `trang_chu_danh_muc`
--

DROP TABLE IF EXISTS `trang_chu_danh_muc`;
CREATE TABLE IF NOT EXISTS `trang_chu_danh_muc` (
  `danh_muc_id` int NOT NULL,
  `thu_tu` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`danh_muc_id`),
  KEY `idx_trang_chu_danh_muc_order` (`thu_tu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `trang_chu_khu_vuc`
--

DROP TABLE IF EXISTS `trang_chu_khu_vuc`;
CREATE TABLE IF NOT EXISTS `trang_chu_khu_vuc` (
  `ma_khu_vuc` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hien_thi` tinyint(1) NOT NULL DEFAULT '1',
  `thu_tu` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`ma_khu_vuc`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `trang_chu_khu_vuc`
--

INSERT INTO `trang_chu_khu_vuc` (`ma_khu_vuc`, `hien_thi`, `thu_tu`) VALUES
('categories', 1, 3),
('collections', 1, 1),
('featured', 1, 4),
('new', 1, 5),
('sale', 1, 6),
('story', 1, 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `trang_chu_noi_dung`
--

DROP TABLE IF EXISTS `trang_chu_noi_dung`;
CREATE TABLE IF NOT EXISTS `trang_chu_noi_dung` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `loai` enum('banner','bo_suu_tap','cau_chuyen') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tieu_de` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phu_de` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mo_ta` text COLLATE utf8mb4_unicode_ci,
  `anh` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lien_ket` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thu_tu` int NOT NULL DEFAULT '0',
  `hien_thi` tinyint(1) NOT NULL DEFAULT '1',
  `ngay_tao` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ngay_cap_nhat` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_trang_chu_loai_hien_thi` (`loai`,`hien_thi`,`thu_tu`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `trang_chu_noi_dung`
--

INSERT INTO `trang_chu_noi_dung` (`id`, `loai`, `tieu_de`, `phu_de`, `mo_ta`, `anh`, `lien_ket`, `thu_tu`, `hien_thi`, `ngay_tao`, `ngay_cap_nhat`) VALUES
(2, 'banner', 'La Muse', 'Tisseuse de Rêves', 'Người dệt những giấc mơ', 'images/wallpaper2.jpg', 'products.php', 2, 1, '2026-11-26 15:34:57', '2026-11-26 15:34:57'),
(3, 'banner', 'La Muse', 'Tisseuse de Rêves', 'Người dệt những giấc mơ', 'images/wallpaper3.jpg', 'products.php', 3, 1, '2026-11-26 15:34:57', '2026-11-26 15:34:57'),
(4, 'bo_suu_tap', 'The Spring Whispers', '01 — PRINTEMPS', NULL, 'images/spring.jpg', 'products.php', 1, 1, '2026-11-26 15:34:57', '2026-11-26 15:34:57'),
(5, 'bo_suu_tap', 'Midsummer Dream', '02 — L’Été Luminous', NULL, 'images/summer.jpg', 'products.php', 2, 1, '2026-11-26 15:34:57', '2026-11-26 15:34:57'),
(6, 'bo_suu_tap', 'Letters & Fallen Leaves', '03 — L’Automne Poétique', NULL, 'images/autumn.jpg', 'products.php', 3, 1, '2026-11-26 15:34:57', '2026-11-26 15:34:57'),
(7, 'bo_suu_tap', 'Winter Waltz', '04 — L’Hiver Élégant', NULL, 'images/winter.jpg', 'products.php', 4, 1, '2026-11-26 15:34:57', '2026-11-26 15:34:57'),
(8, 'cau_chuyen', 'La Muse — Không gian thương hiệu', NULL, NULL, 'images/muse.jpg', 'gioithieu.php', 1, 1, '2026-11-26 15:34:57', '2026-11-26 15:34:57'),
(9, 'cau_chuyen', 'La Muse — Chi tiết nghệ thuật', NULL, NULL, 'images/hoa.png', 'gioithieu.php', 2, 1, '2026-11-26 15:34:58', '2026-11-26 15:34:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `trang_chu_san_pham`
--

DROP TABLE IF EXISTS `trang_chu_san_pham`;
CREATE TABLE IF NOT EXISTS `trang_chu_san_pham` (
  `san_pham_id` int NOT NULL,
  `thu_tu` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`san_pham_id`),
  KEY `idx_trang_chu_san_pham_order` (`thu_tu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','locked') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `dia_chi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phuong_xa` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tinh_thanh` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('customer','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `phone`, `status`, `created_at`, `dia_chi`, `phuong_xa`, `tinh_thanh`, `role`) VALUES
(1, 'Meo Bel', 'melbel@gmail.com', '$2y$10$mRXgMsY3QkJ0fXblKdyjye8NMQ3R4aobySV92mrTeNrffQ6BGHoI.', '0312456789', 'active', '2026-10-17 08:03:13', NULL, NULL, 'Thành phố Hải Phòng', 'customer'),
(2, 'abc', 'avc@gmail.com', '$2y$10$RJ5q19K5bunhzprLB01//uCJZGAII3emLBPEsSYyzNBS0/qVpttBm', NULL, 'active', '2026-10-18 10:42:18', NULL, NULL, NULL, 'customer'),
(3, 'Admin', 'admin@gmail.com', '$2y$10$ckh.GL1llw4OcjNtbMiwBuhU/QPJbepg3.ljBc/l/Xz4vqIwcmZK6', NULL, 'active', '2026-10-19 02:41:42', NULL, NULL, NULL, 'admin');

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD CONSTRAINT `fk_ct_bien_the` FOREIGN KEY (`bien_the_id`) REFERENCES `bien_the_sanpham` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ct_don_hang` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD CONSTRAINT `fk_don_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `hinhanh_sanpham`
--
ALTER TABLE `hinhanh_sanpham`
  ADD CONSTRAINT `fk_hinhanh_sanpham` FOREIGN KEY (`san_pham_id`) REFERENCES `sanpham` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `sepay_payment_attempts`
--
ALTER TABLE `sepay_payment_attempts`
  ADD CONSTRAINT `fk_sepay_attempt_order` FOREIGN KEY (`order_id`) REFERENCES `don_hang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ràng buộc cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD CONSTRAINT `fk_tb_users` FOREIGN KEY (`nguoi_nhan_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
