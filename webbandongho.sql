-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 16, 2026 at 08:52 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webbandongho`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `country` varchar(255) DEFAULT NULL,
  `line` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `country`, `line`, `note`, `image`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Rolex', 'rolex', 'Thụy Sĩ', 'Luxury & Heritage', 'Bền bỉ, giữ giá tốt và nhận diện cao.', 'brands/O8IehwtvVrCv531BjNslWkjfarxKV0CrnSHNTg7C.webp', 'published', NULL, '2026-04-09 01:00:00', '2026-04-15 23:17:39'),
(2, 'Tissot', 'tissot', 'Thụy Sĩ', 'Classic & Everyday', 'Thiết kế thanh lịch, hợp tầm giá trung cao.', 'brands/y4XPkN5j0ELamoBAi8XyylUlS2Ea5l0tMF3zqdA3.jpg', 'published', NULL, '2026-04-09 01:00:00', '2026-04-15 23:17:50'),
(3, 'Apple', 'apple', 'Mỹ', 'Smart Wearables', 'Hệ sinh thái mạnh và theo dõi sức khỏe tốt.', 'brands/uuKqYEVgTMnkDTBIhvzS86I03dQLIqMPa8mOFaRt.jpg', 'published', NULL, '2026-04-09 01:00:00', '2026-04-15 23:17:57');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Đồng hồ nam', 'dong-ho-nam', 'Danh mục đồng hồ nam', 'published', NULL, '2026-04-09 01:00:00', '2026-04-09 01:00:00'),
(2, 'Đồng hồ nữ', 'dong-ho-nu', 'Danh mục đồng hồ nữ', 'published', NULL, '2026-04-09 01:00:00', '2026-04-09 01:00:00'),
(3, 'Đồng hồ thông minh', 'dong-ho-thong-minh', 'Danh mục smartwatch', 'published', NULL, '2026-04-09 01:00:00', '2026-04-09 01:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `name`, `email`, `phone`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Nguyen Van A', 'a@example.com', '0900000001', NULL, '2026-04-09 01:05:00', '2026-04-09 01:05:00'),
(2, 2, 'Khach hang mau', 'user@watchstore.local', '0911111111', NULL, '2026-04-09 01:06:00', '2026-04-09 01:06:00');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shipping_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) NOT NULL DEFAULT 'cod',
  `shipping_method` varchar(255) NOT NULL DEFAULT 'delivery',
  `shipping_city` varchar(255) DEFAULT NULL,
  `shipping_ward` varchar(255) DEFAULT NULL,
  `shipping_street` varchar(255) DEFAULT NULL,
  `shipping_note` varchar(500) DEFAULT NULL,
  `pickup_store_choice` varchar(255) DEFAULT NULL,
  `other_receiver_salutation` varchar(10) DEFAULT NULL,
  `other_receiver_name` varchar(255) DEFAULT NULL,
  `other_receiver_phone` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `order_number`, `subtotal`, `shipping_fee`, `total`, `status`, `payment_method`, `shipping_method`, `shipping_city`, `shipping_ward`, `shipping_street`, `shipping_note`, `pickup_store_choice`, `other_receiver_salutation`, `other_receiver_name`, `other_receiver_phone`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'ORD-20260409081000-ABCD', 285000000.00, 0.00, 285000000.00, 'completed', 'cod', 'delivery', 'ha_noi', 'Cầu Giấy', '123 Trần Duy Hưng', 'Giao giờ hành chính', NULL, NULL, NULL, NULL, NULL, '2026-04-09 01:15:00', '2026-04-09 01:15:00'),
(2, 2, 'ORD-20260409082000-EFGH', 12900000.00, 50000.00, 12950000.00, 'completed', 'bank_transfer', 'pickup', NULL, NULL, NULL, NULL, '19 Đồng Khởi, Phường Sài Gòn, Thành phố Hồ Chí Minh', 'anh', 'Nguyen Van B', '0912345678', NULL, '2026-04-09 01:20:00', '2026-04-09 01:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 285000000.00, 285000000.00, '2026-04-09 01:15:00', '2026-04-09 01:15:00'),
(2, 2, 3, 1, 12900000.00, 12900000.00, '2026-04-09 01:20:00', '2026-04-09 01:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `name`, `slug`, `sku`, `price`, `description`, `image`, `status`, `stock`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Rolex Submariner', 'rolex-submariner', 'RLX-SUB-001', 285000000.00, 'Đồng hồ lặn biểu tượng', 'products/XAjRJ4z5CRd8VV9LCierZ2DTb26VUnGFhYGSpUdg.webp', 'published', 12, NULL, '2026-04-09 01:10:00', '2026-04-14 03:46:26'),
(2, 2, 2, 'Tissot Le Locle Lady', 'tissot-le-locle-lady', 'TSS-LL-002', 18500000.00, 'Thiết kế thanh lịch cho nữ', NULL, 'published', 20, NULL, '2026-04-09 01:11:00', '2026-04-09 01:11:00'),
(3, 3, 3, 'Apple Watch Series 10', 'apple-watch-series-10', 'AWH-S10-003', 12900000.00, 'Smartwatch đa tính năng', 'products/jxIEyZCiAHw4JBPnSLDsqIS51c1GM1bWJLTt2meo.webp', 'published', 35, NULL, '2026-04-09 01:12:00', '2026-04-14 03:47:17'),
(4, 1, 1, 'Rolex Datejust 41', 'rolex-datejust-41', 'RLX-DJ41-004', 265000000.00, 'Mặt số cổ điển, phù hợp đi làm và sự kiện.', NULL, 'published', 10, NULL, '2026-04-09 01:13:00', '2026-04-09 01:13:00'),
(5, 1, 1, 'Rolex Explorer II', 'rolex-explorer-ii', 'RLX-EXP2-005', 245000000.00, 'Thiết kế thể thao mạnh mẽ, kim GMT tiện dụng.', NULL, 'published', 9, NULL, '2026-04-09 01:14:00', '2026-04-09 01:14:00'),
(6, 1, 1, 'Rolex Yacht-Master 40', 'rolex-yacht-master-40', 'RLX-YM40-006', 305000000.00, 'Phong cách hàng hải cao cấp với vành bezel nổi bật.', NULL, 'published', 7, NULL, '2026-04-09 01:15:00', '2026-04-09 01:15:00'),
(7, 2, 1, 'Rolex Lady-Datejust 31', 'rolex-lady-datejust-31', 'RLX-LDJ31-007', 238000000.00, 'Thiết kế thanh lịch cho cổ tay nhỏ.', NULL, 'published', 11, NULL, '2026-04-09 01:16:00', '2026-04-09 01:16:00'),
(8, 2, 1, 'Rolex Pearlmaster 34', 'rolex-pearlmaster-34', 'RLX-PM34-008', 352000000.00, 'Dòng cao cấp với hoàn thiện tinh xảo.', NULL, 'published', 6, NULL, '2026-04-09 01:17:00', '2026-04-09 01:17:00'),
(9, 2, 1, 'Rolex Oyster Perpetual 36', 'rolex-oyster-perpetual-36', 'RLX-OP36-009', 215000000.00, 'Tối giản, dễ phối đồ hằng ngày.', NULL, 'published', 14, NULL, '2026-04-09 01:18:00', '2026-04-09 01:18:00'),
(10, 3, 1, 'Rolex Oysterquartz', 'rolex-oysterquartz', 'RLX-OQ-010', 198000000.00, 'Biến thể quartz hiếm, cá tính.', NULL, 'published', 5, NULL, '2026-04-09 01:19:00', '2026-04-09 01:19:00'),
(11, 3, 1, 'Rolex Connected Concept X', 'rolex-connected-concept-x', 'RLX-CCX-011', 165000000.00, 'Mẫu concept kết hợp tiện ích thông minh.', NULL, 'published', 8, NULL, '2026-04-09 01:20:00', '2026-04-09 01:20:00'),
(12, 3, 1, 'Rolex Smart Travel GMT', 'rolex-smart-travel-gmt', 'RLX-STG-012', 189000000.00, 'Hỗ trợ theo dõi múi giờ cho người hay di chuyển.', 'products/GRbg0lHzESkkfavAnhEUluKy2bvEz9Dk6dmJUGzS.webp', 'published', 10, NULL, '2026-04-09 01:21:00', '2026-04-15 23:38:55'),
(13, 1, 2, 'Tissot PRX Powermatic 80', 'tissot-prx-powermatic-80', 'TSS-PRX80-013', 21500000.00, 'Mặt Tonneau hiện đại, máy cơ trữ cót dài.', 'products/jgAHQ4zqQTdXHMt13Dtiuw7eroJd1gLeTFiaDR7V.jpg', 'published', 22, NULL, '2026-04-09 01:22:00', '2026-04-15 23:37:13'),
(14, 1, 2, 'Tissot Gentleman Quartz', 'tissot-gentleman-quartz', 'TSS-GENQ-014', 13900000.00, 'Phong cách thanh lịch, dễ dùng hằng ngày.', 'products/qFvVT6Kyl9VUT2NFCtaJ8hPj9FAaOgjFlh9AkqbL.jpg', 'published', 18, NULL, '2026-04-09 01:23:00', '2026-04-15 23:36:12'),
(15, 1, 2, 'Tissot Seastar 1000', 'tissot-seastar-1000', 'TSS-SEA1000-015', 17900000.00, 'Khả năng chống nước tốt cho hoạt động thể thao.', 'products/iPl6r0tCHX3hOSnuzVbGlDzEY4koXFHPfjtiA5sG.jpg', 'published', 16, NULL, '2026-04-09 01:24:00', '2026-04-15 23:34:42'),
(16, 2, 2, 'Tissot Flamingo', 'tissot-flamingo', 'TSS-FLA-016', 11800000.00, 'Nhẹ nhàng và nữ tính cho phong cách công sở.', 'products/OM9KPxtncSWiM0QhOKhWrWceoSu9rrUL5ReBiywk.jpg', 'published', 20, NULL, '2026-04-09 01:25:00', '2026-04-15 23:34:08'),
(17, 2, 2, 'Tissot Lovely Square', 'tissot-lovely-square', 'TSS-LSQ-017', 9900000.00, 'Mặt vuông thời trang, nhỏ gọn.', 'products/o7vlAzkNYXnRxjCSZKzI9Q3pgI17jsPtO8yrFVDY.jpg', 'published', 19, NULL, '2026-04-09 01:26:00', '2026-04-15 23:33:37'),
(18, 2, 2, 'Tissot Bellissima Small Lady', 'tissot-bellissima-small-lady', 'TSS-BSL-018', 12500000.00, 'Thiết kế tinh tế dành cho cổ tay nữ.', 'products/CCoQ3aG5N888VwdiDRm4Ng3H6UM90Yfr3eK4ne38.jpg', 'published', 17, NULL, '2026-04-09 01:27:00', '2026-04-15 23:33:07'),
(19, 3, 2, 'Tissot T-Touch Connect Sport', 'tissot-t-touch-connect-sport', 'TSS-TTCS-019', 24900000.00, 'Đồng hồ lai thông minh, nhiều tiện ích thể thao.', 'products/0OuHiYu53AWltftY8k7hERfevR0UdSQar68KtSVN.webp', 'published', 12, NULL, '2026-04-09 01:28:00', '2026-04-15 23:32:33'),
(20, 3, 2, 'Tissot T-Race Touch', 'tissot-t-race-touch', 'TSS-TRT-020', 18900000.00, 'Cảm hứng đua xe với thao tác cảm ứng nhanh.', 'products/eMufLu2shQfvQG7O4itBWWna0aDJNuu0w1qDQlJa.jpg', 'published', 13, NULL, '2026-04-09 01:29:00', '2026-04-15 23:32:06'),
(21, 3, 2, 'Tissot Smart Active', 'tissot-smart-active', 'TSS-SMA-021', 15900000.00, 'Theo dõi sức khỏe và thông báo cơ bản.', 'products/OiPYXT9Z5kvbg3CMVdI5pbqd2CCH7KJvneNgbyeK.jpg', 'published', 15, NULL, '2026-04-09 01:30:00', '2026-04-15 23:31:38'),
(22, 1, 3, 'Apple Watch Hermes 45', 'apple-watch-hermes-45', 'AWH-H45-022', 32900000.00, 'Phiên bản cao cấp với dây Hermes.', 'products/IIIwpXfeXgjkCILMCwzmVzqpZQ8wVaDx56c0vAhE.jpg', 'published', 9, NULL, '2026-04-09 01:31:00', '2026-04-15 23:30:55'),
(23, 1, 3, 'Apple Watch Ultra Black', 'apple-watch-ultra-black', 'AWH-ULB-023', 24900000.00, 'Bản Ultra màu đen, bền bỉ cho vận động.', 'products/lQIjd06MqCpL56KhGeHcWErfjxB7MlEA00MI7Jel.jpg', 'published', 14, NULL, '2026-04-09 01:32:00', '2026-04-15 23:30:21'),
(24, 1, 3, 'Apple Watch Sport Gen 2', 'apple-watch-sport-gen-2', 'AWH-SPG2-024', 10900000.00, 'Dòng thể thao nhẹ, pin ổn định.', 'products/0kXzl50I0m7ZBMWUeGIRoH62Qa4cVaaZA9sLuRKF.jpg', 'published', 28, NULL, '2026-04-09 01:33:00', '2026-04-14 03:45:15'),
(25, 2, 3, 'Apple Watch Rose 41', 'apple-watch-rose-41', 'AWH-R41-025', 14900000.00, 'Tông màu thời trang, phù hợp phong cách nữ.', 'products/YVXRKXFQHkqXOBg7jlNwGMopFQOiM4jH3PH6CvgC.webp', 'published', 23, NULL, '2026-04-09 01:34:00', '2026-04-14 03:40:17'),
(26, 2, 3, 'Apple Watch Milanese 40', 'apple-watch-milanese-40', 'AWH-M40-026', 16900000.00, 'Dây lưới Milanese sang trọng.', 'products/1c8OgnSmpB28FB8nlhBExL9Ncb5m58bDlhDWD8Nu.webp', 'published', 18, NULL, '2026-04-09 01:35:00', '2026-04-14 03:39:42'),
(27, 2, 3, 'Apple Watch Classic Lady', 'apple-watch-classic-lady', 'AWH-CLL-027', 13900000.00, 'Thiết kế cổ điển dành cho nữ.', 'products/DwUkXNdyZGEKL6mMAZJuTPHN8bfhr6hcOc9bjC48.webp', 'published', 21, NULL, '2026-04-09 01:36:00', '2026-04-14 03:39:17'),
(28, 3, 3, 'Apple Watch Series 10 Nike', 'apple-watch-series-10-nike', 'AWH-S10N-028', 13900000.00, 'Bản Nike tối ưu cho luyện tập.', 'products/8tgOIabvXY4UN0WMVcTJX4KexucTWoxWNGU2ORnV.webp', 'published', 26, NULL, '2026-04-09 01:37:00', '2026-04-14 03:38:43'),
(29, 3, 3, 'Apple Watch SE 3', 'apple-watch-se-3', 'AWH-SE3-029', 8900000.00, 'Giá tốt, đủ tính năng cơ bản.', 'products/3bZ2GGpU7I5RlIkIJzcf6cRV7CcZg6Yjh7tHIGI0.webp', 'published', 32, NULL, '2026-04-09 01:38:00', '2026-04-14 03:37:49'),
(30, 3, 3, 'Apple Watch Ultra 3', 'apple-watch-ultra-3', 'AWH-U3-030', 22900000.00, 'Dòng Ultra thế hệ mới cho nhu cầu chuyên sâu.', 'products/BxBOMqj0EiX2cVT6rgSU0sIgsyWj7VwCn7XYwr6B.png', 'published', 16, NULL, '2026-04-09 01:39:00', '2026-04-14 03:37:14');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `order_id`, `order_item_id`, `product_id`, `customer_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 4, 'Đồng hồ đẹp, đeo chắc tay.', '2026-04-09 03:00:00', '2026-04-09 03:00:00'),
(2, 2, 2, 3, 2, 5, 'Smartwatch mượt, pin ổn, rất hài lòng.', '2026-04-09 03:20:00', '2026-04-09 03:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `shipping_city` varchar(255) DEFAULT NULL,
  `shipping_ward` varchar(255) DEFAULT NULL,
  `shipping_street` varchar(255) DEFAULT NULL,
  `shipping_note` varchar(500) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `phone`, `shipping_city`, `shipping_ward`, `shipping_street`, `shipping_note`, `password`, `role`, `email_verified_at`, `remember_token`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Quản trị viên', 'admin', 'admin@watchstore.local', '0900000000', NULL, NULL, NULL, NULL, '$2y$10$rFg.tLL6/KJ.uZnNitNuiuYcvrSdI7AKphClH5gx76QFUOdch8luC', 'admin', NULL, NULL, NULL, '2026-04-09 01:00:00', '2026-04-09 01:00:00'),
(2, 'Khách hàng mẫu', 'user', 'user@watchstore.local', '0911111111', 'ho_chi_minh', 'Phường An Khánh', '11 Trần Não, Thủ Đức', 'Giao giờ hành chính', '$2y$10$cxMRuiqCJiIMrXzyl7nRPeWTG.pk2w8hOBeXbHUlfWMC6OwVGVAoS', 'user', NULL, NULL, NULL, '2026-04-09 01:00:00', '2026-04-09 01:00:00'),
(3, 'admin01', 'admin01', 'admin01@gmail.com', '0383177942', NULL, NULL, NULL, NULL, '$2y$12$1zzBkFzMREAX8bv7XqQx4OPQB4Pg/e/kE9sUPnxZI6roKyOYCTJee', 'admin', NULL, NULL, NULL, '2026-04-14 03:35:33', '2026-04-14 03:35:33'),
(4, 'user01', 'user01', 'user01@gmail.com', '0383177942', NULL, NULL, NULL, NULL, '$2y$12$ys2y6lJlmbiL4iiIiqDlcOKrxSpM9b2Q4Os0TM44tylK3r6gcuM62', 'user', NULL, NULL, NULL, '2026-04-14 03:41:40', '2026-04-14 03:41:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`),
  ADD KEY `brands_status_index` (`status`),
  ADD KEY `brands_deleted_at_index` (`deleted_at`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_status_index` (`status`),
  ADD KEY `categories_deleted_at_index` (`deleted_at`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`),
  ADD UNIQUE KEY `customers_user_id_unique` (`user_id`),
  ADD KEY `customers_phone_index` (`phone`),
  ADD KEY `customers_deleted_at_index` (`deleted_at`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_status_index` (`status`),
  ADD KEY `orders_payment_method_index` (`payment_method`),
  ADD KEY `orders_shipping_method_index` (`shipping_method`),
  ADD KEY `orders_deleted_at_index` (`deleted_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_items_order_product_unique` (`order_id`,`product_id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_brand_id_foreign` (`brand_id`),
  ADD KEY `products_status_index` (`status`),
  ADD KEY `products_deleted_at_index` (`deleted_at`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_reviews_order_item_id_unique` (`order_item_id`),
  ADD KEY `product_reviews_order_id_foreign` (`order_id`),
  ADD KEY `product_reviews_product_id_foreign` (`product_id`),
  ADD KEY `product_reviews_customer_id_foreign` (`customer_id`),
  ADD KEY `product_reviews_rating_index` (`rating`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_index` (`role`),
  ADD KEY `users_deleted_at_index` (`deleted_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `product_reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `product_reviews_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
