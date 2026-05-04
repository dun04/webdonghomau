-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2026 at 01:00 PM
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
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `video_path` varchar(255) DEFAULT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `image_path`, `video_path`, `alt_text`, `title`, `subtitle`, `description`, `link_url`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(4, 'intro-videos/rBJ3Rfm68U7PS6F2RZZGB70I1x9V1AxvfnmN890i.mp4', 'intro-videos/rBJ3Rfm68U7PS6F2RZZGB70I1x9V1AxvfnmN890i.mp4', NULL, 'Công nghê tương lai', 'Theo dõi sức khỏe hàng đầu', 'Hãng công nghệ đến từ Mỹ', NULL, 1, 1, '2026-04-26 01:33:21', '2026-04-26 01:49:55'),
(5, 'intro-videos/YK1w1cKZvSVgo5IQafSy6vdalUtBKiJNKUrxIyFm.mp4', 'intro-videos/YK1w1cKZvSVgo5IQafSy6vdalUtBKiJNKUrxIyFm.mp4', NULL, 'Kiệt tác thời gian', 'Bộ sưu tập đẳng cấp vượt thời gian', '', NULL, 2, 1, '2026-04-26 01:33:56', '2026-04-26 01:33:56');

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
(3, 'Apple', 'apple', 'Mỹ', 'Smart Wearables', 'Hệ sinh thái mạnh và theo dõi sức khỏe tốt.', 'brands/uuKqYEVgTMnkDTBIhvzS86I03dQLIqMPa8mOFaRt.jpg', 'published', NULL, '2026-04-09 01:00:00', '2026-04-15 23:17:57'),
(4, 'Casio', 'casio', 'Nhật Bản', 'Reliable & Functional', 'Thương hiệu quốc dân, đa dạng mẫu mã và siêu bền.', 'brands/jvdPeZcCMncejkP86CF8fm46v9BtdOSfVsljys1Q.jpg', 'published', NULL, '2026-04-15 18:00:00', '2026-04-26 01:48:42'),
(5, 'Seiko', 'seiko', 'Nhật Bản', 'Precision & Innovation', 'Tinh hoa đồng hồ cơ Nhật Bản.', 'brands/b8EVd11YvEsedhX7denuy3PwIepSPE4mabjL3r4Z.png', 'published', NULL, '2026-04-15 18:00:00', '2026-04-21 12:01:50'),
(6, 'Hublot', 'hublot', 'Thụy Sĩ', 'Fusion & Modern Luxury', 'Phong cách thể thao xa xỉ, sáng tạo.', 'brands/h5oCUnsbYwV1HGq4mpudQvVs60gSISx2HH5In04W.jpg', 'published', NULL, '2026-04-15 18:00:00', '2026-04-21 12:02:27');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'ID tài khoản đăng nhập',
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'ID thông tin khách hàng',
  `status` varchar(255) NOT NULL DEFAULT 'active' COMMENT 'Trạng thái: active, completed, abandoned',
  `note` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `customer_id`, `status`, `note`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 4, NULL, 'active', NULL, '2026-04-22 04:47:55', '2026-04-22 04:45:57', '2026-04-22 04:47:55'),
(2, 4, NULL, 'active', NULL, '2026-04-22 05:13:58', '2026-04-22 05:13:22', '2026-04-22 05:13:58'),
(3, 4, NULL, 'active', NULL, '2026-04-22 05:22:22', '2026-04-22 05:14:16', '2026-04-22 05:22:22'),
(4, 4, NULL, 'active', NULL, '2026-04-22 06:22:48', '2026-04-22 06:22:39', '2026-04-22 06:22:48'),
(5, 4, NULL, 'active', NULL, '2026-04-25 23:33:28', '2026-04-25 23:33:03', '2026-04-25 23:33:28'),
(6, 4, NULL, 'active', NULL, '2026-04-26 02:20:32', '2026-04-26 02:20:25', '2026-04-26 02:20:32'),
(7, 4, NULL, 'active', NULL, '2026-04-26 02:27:36', '2026-04-26 02:20:37', '2026-04-26 02:27:36'),
(8, 4, NULL, 'active', NULL, '2026-04-26 02:27:46', '2026-04-26 02:27:40', '2026-04-26 02:27:46'),
(9, 4, NULL, 'active', NULL, '2026-04-26 02:27:56', '2026-04-26 02:27:50', '2026-04-26 02:27:56'),
(10, 4, NULL, 'active', NULL, '2026-04-26 02:28:27', '2026-04-26 02:28:00', '2026-04-26 02:28:27'),
(11, 4, NULL, 'active', NULL, '2026-04-26 02:34:25', '2026-04-26 02:30:11', '2026-04-26 02:34:25'),
(12, 4, NULL, 'active', NULL, '2026-04-26 02:35:27', '2026-04-26 02:34:38', '2026-04-26 02:35:27'),
(13, 4, NULL, 'active', NULL, '2026-04-26 02:38:07', '2026-04-26 02:37:57', '2026-04-26 02:38:07'),
(14, 4, NULL, 'active', NULL, '2026-04-26 02:40:24', '2026-04-26 02:40:08', '2026-04-26 02:40:24'),
(15, 4, NULL, 'active', NULL, '2026-04-26 02:46:45', '2026-04-26 02:46:35', '2026-04-26 02:46:45'),
(16, 4, NULL, 'active', NULL, '2026-04-26 02:58:06', '2026-04-26 02:53:51', '2026-04-26 02:58:06'),
(17, 4, NULL, 'active', NULL, '2026-04-26 03:05:55', '2026-04-26 03:05:17', '2026-04-26 03:05:55'),
(18, 4, NULL, 'active', NULL, '2026-04-26 03:06:22', '2026-04-26 03:06:04', '2026-04-26 03:06:22'),
(19, 4, NULL, 'active', NULL, '2026-04-26 03:18:11', '2026-04-26 03:17:52', '2026-04-26 03:18:11'),
(20, 4, NULL, 'active', NULL, NULL, '2026-04-26 03:37:23', '2026-04-26 03:37:23');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `quantity`, `unit_price`, `line_total`, `created_at`, `updated_at`) VALUES
(20, 20, 32, 1, 4200000.00, 4200000.00, '2026-04-26 03:37:23', '2026-04-26 03:37:23');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image`, `description`, `banner`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Đồng hồ nam', 'dong-ho-nam', 'categories/VILBVESKxJUpzIV9jhqRmEr2CY3M16C0YOgPXz2Z.jpg', 'Danh mục đồng hồ nam', 'categories/DQsulzBAe3LFCQNvDb22neTu8Ph3z3ZPofEI3Rke.jpg', 'published', NULL, '2026-04-09 01:00:00', '2026-04-26 01:48:55'),
(2, 'Đồng hồ nữ', 'dong-ho-nu', 'categories/wY2ullPc8p2R0Kut8JhLd5eCgJk5gAa7xDYoXO5b.jpg', 'Danh mục đồng hồ nữ', 'categories/yUmgqrvOwEqeqPWQAYPIpVQC96ininvHChizWA8p.jpg', 'published', NULL, '2026-04-09 01:00:00', '2026-04-21 11:01:36'),
(3, 'Đồng hồ thông minh', 'dong-ho-thong-minh', 'categories/SM4myRwGfnWneHYPqW6jqBpHADmYBZMxo2q5iN2B.webp', 'Danh mục smartwatch', 'categories/CSAVNcJHbTCkt6BSgXUX01mkefuHgLnCsxutZq0k.jpg', 'published', NULL, '2026-04-09 01:00:00', '2026-04-21 11:07:42');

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
(2, 2, 'Khach hang mau', 'user@watchstore.local', '0911111111', NULL, '2026-04-09 01:06:00', '2026-04-09 01:06:00'),
(3, NULL, 'user01', 'user01@gmail.com', '0383177942', NULL, '2026-04-21 12:38:45', '2026-04-21 12:38:45');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_04_21_164030_add_image_to_categories_table', 1),
(2, '2026_04_26_120000_add_intro_video_fields_to_banners_table', 2),
(3, '2026_04_26_101234_create_notifications_table', 3),
(4, '2026_04_26_101403_add_payment_status_to_orders_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `type`, `is_read`, `link`, `created_at`, `updated_at`) VALUES
(1, 4, 'Cập nhật đơn hàng', 'Đơn hàng #ORD-20260426100622-1HMO của bạn đã được cập nhật sang trạng thái: Đang xử lý.', 'success', 1, 'http://127.0.0.1:8000/orders/13', '2026-04-26 03:14:49', '2026-04-26 03:14:51'),
(2, 4, 'Cập nhật đơn hàng', 'Đơn hàng #ORD-20260426100622-1HMO của bạn đã được cập nhật sang trạng thái: Đang giao hàng.', 'success', 1, 'http://127.0.0.1:8000/orders/13', '2026-04-26 03:15:06', '2026-04-26 03:15:28'),
(3, 4, 'Cập nhật đơn hàng', 'Đơn hàng #ORD-20260426100622-1HMO của bạn đã được cập nhật sang trạng thái: Đã hoàn thành.', 'success', 1, 'http://127.0.0.1:8000/orders/13', '2026-04-26 03:16:06', '2026-04-26 03:16:18'),
(4, 4, 'Cập nhật đơn hàng', 'Đơn hàng #ORD-20260426100622-1HMO của bạn đã được cập nhật sang trạng thái: Chờ xử lý.', 'success', 1, 'http://127.0.0.1:8000/orders/13', '2026-04-26 03:16:33', '2026-04-26 03:16:44'),
(5, 4, 'Cập nhật đơn hàng', 'Đơn hàng #ORD-20260426100622-1HMO của bạn đã được cập nhật sang trạng thái: Đang xử lý.', 'success', 1, 'http://127.0.0.1:8000/orders/13', '2026-04-26 03:16:57', '2026-04-26 03:17:20'),
(6, 4, 'Cập nhật đơn hàng', 'Đơn hàng #ORD-20260426101811-WVST của bạn đã được cập nhật sang trạng thái: Đang xử lý.', 'success', 1, 'http://127.0.0.1:8000/orders/14', '2026-04-26 03:19:42', '2026-04-26 03:20:02'),
(7, 4, 'Cập nhật đơn hàng', 'Đơn hàng #ORD-20260426101811-WVST của bạn đã được cập nhật sang trạng thái: Đang giao hàng.', 'success', 1, 'http://127.0.0.1:8000/orders/14', '2026-04-26 03:22:44', '2026-04-26 03:22:46'),
(8, 1, 'Đơn hàng đã bị hủy', 'Khách hàng đã hủy đơn hàng #ORD-20260426100622-1HMO.', 'error', 0, 'http://127.0.0.1:8000/orders/13', '2026-04-26 03:23:14', '2026-04-26 03:23:14'),
(9, 3, 'Đơn hàng đã bị hủy', 'Khách hàng đã hủy đơn hàng #ORD-20260426100622-1HMO.', 'error', 1, 'http://127.0.0.1:8000/orders/13', '2026-04-26 03:23:14', '2026-04-26 03:23:21');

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
  `payment_status` varchar(255) NOT NULL DEFAULT 'unpaid',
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

INSERT INTO `orders` (`id`, `customer_id`, `order_number`, `subtotal`, `shipping_fee`, `total`, `status`, `payment_method`, `payment_status`, `shipping_method`, `shipping_city`, `shipping_ward`, `shipping_street`, `shipping_note`, `pickup_store_choice`, `other_receiver_salutation`, `other_receiver_name`, `other_receiver_phone`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'ORD-20260409081000-ABCD', 285000000.00, 0.00, 285000000.00, 'completed', 'cod', 'unpaid', 'delivery', 'ha_noi', 'Cầu Giấy', '123 Trần Duy Hưng', 'Giao giờ hành chính', NULL, NULL, NULL, NULL, NULL, '2026-04-09 01:15:00', '2026-04-09 01:15:00'),
(2, 2, 'ORD-20260409082000-EFGH', 12900000.00, 50000.00, 12950000.00, 'completed', 'bank_transfer', 'unpaid', 'pickup', NULL, NULL, NULL, NULL, '19 Đồng Khởi, Phường Sài Gòn, Thành phố Hồ Chí Minh', 'anh', 'Nguyen Van B', '0912345678', NULL, '2026-04-09 01:20:00', '2026-04-09 01:20:00'),
(3, 3, 'ORD-20260421193845-2EIT', 4200000.00, 50000.00, 4250000.00, 'completed', 'bank_transfer', 'unpaid', 'delivery', 'ha_noi', 'Phường Phú Thượng', '42 Phố Thượng Thụy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-21 12:38:45', '2026-04-21 12:39:15'),
(4, 3, 'ORD-20260421194416-4HIE', 950000.00, 50000.00, 1000000.00, 'completed', 'bank_transfer', 'unpaid', 'delivery', 'ca_mau', 'Phường Phú Thượng', '42 Phố Thượng Thụy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-21 12:44:16', '2026-04-21 12:46:13'),
(5, 3, 'ORD-20260421195155-FOGL', 2100000.00, 50000.00, 2150000.00, 'pending', 'bank_transfer', 'unpaid', 'delivery', 'dong_nai', 'Phường Phú Thượng', '42 Phố Thượng Thụy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-21 12:51:55', '2026-04-21 12:51:55'),
(6, 3, 'ORD-20260422121358-IGRI', 4200000.00, 50000.00, 4250000.00, 'pending', 'bank_transfer', 'unpaid', 'delivery', 'ha_noi', 'Phường Phú Thượng', 'Tay Ho', NULL, NULL, 'anh', 'Nguyễn Văn Dũng', '0383177944', NULL, '2026-04-22 05:13:58', '2026-04-22 05:13:58'),
(7, 3, 'ORD-20260422122222-K2PI', 1200000.00, 50000.00, 1250000.00, 'cancelled', 'bank_transfer', 'unpaid', 'delivery', 'ha_noi', 'Phường Phú Thượng', 'Tay Ho', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-22 05:22:22', '2026-04-22 05:39:44'),
(8, 3, 'ORD-20260422132248-YGJ6', 2100000.00, 50000.00, 2150000.00, 'pending', 'bank_transfer', 'unpaid', 'delivery', 'ha_noi', 'Phường Phú Thượng', 'Tay Ho', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-22 06:22:48', '2026-04-22 06:22:48'),
(9, 3, 'ORD-20260426063328-HJWR', 4200000.00, 50000.00, 4250000.00, 'pending', 'bank_transfer', 'unpaid', 'delivery', 'ha_noi', 'Phường Phú Thượng', 'Tay Ho', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-25 23:33:28', '2026-04-25 23:33:28'),
(10, 3, 'ORD-20260426094024-5AXO', 4200000.00, 50000.00, 4250000.00, 'pending', 'cod', 'unpaid', 'delivery', 'ha_noi', 'Phường Phú Thượng', '42 Phố Thượng Thụy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-26 02:40:24', '2026-04-26 02:40:24'),
(11, 3, 'ORD-20260426094645-6GSA', 2100000.00, 50000.00, 2150000.00, 'pending', 'cod', 'unpaid', 'delivery', 'ha_noi', 'Phường Phú Thượng', '42 Phố Thượng Thụy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-26 02:46:45', '2026-04-26 02:46:45'),
(12, 3, 'ORD-20260426095806-GVCS', 3500000.00, 50000.00, 3550000.00, 'processing', 'bank_transfer', 'unpaid', 'delivery', 'ha_noi', 'Phường Phú Thượng', '42 Phố Thượng Thụy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-26 02:58:06', '2026-04-26 03:02:28'),
(13, 3, 'ORD-20260426100622-1HMO', 4200000.00, 50000.00, 4250000.00, 'cancelled', 'bank_transfer', 'paid', 'delivery', 'ha_noi', 'Phường Phú Thượng', '42 Phố Thượng Thụy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-26 03:06:22', '2026-04-26 03:23:14'),
(14, 3, 'ORD-20260426101811-WVST', 3500000.00, 50000.00, 3550000.00, 'shipping', 'cod', 'unpaid', 'delivery', 'ha_noi', 'Phường Phú Thượng', '42 Phố Thượng Thụy', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-26 03:18:11', '2026-04-26 03:22:44');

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
(2, 2, 3, 1, 12900000.00, 12900000.00, '2026-04-09 01:20:00', '2026-04-09 01:20:00'),
(3, 3, 32, 1, 4200000.00, 4200000.00, '2026-04-21 12:38:45', '2026-04-21 12:38:45'),
(4, 4, 36, 1, 950000.00, 950000.00, '2026-04-21 12:44:16', '2026-04-21 12:44:16'),
(5, 5, 40, 1, 2100000.00, 2100000.00, '2026-04-21 12:51:55', '2026-04-21 12:51:55'),
(6, 6, 32, 1, 4200000.00, 4200000.00, '2026-04-22 05:13:58', '2026-04-22 05:13:58'),
(7, 7, 33, 1, 1200000.00, 1200000.00, '2026-04-22 05:22:22', '2026-04-22 05:22:22'),
(8, 8, 40, 1, 2100000.00, 2100000.00, '2026-04-22 06:22:48', '2026-04-22 06:22:48'),
(9, 9, 32, 1, 4200000.00, 4200000.00, '2026-04-25 23:33:28', '2026-04-25 23:33:28'),
(10, 10, 32, 1, 4200000.00, 4200000.00, '2026-04-26 02:40:24', '2026-04-26 02:40:24'),
(11, 11, 40, 1, 2100000.00, 2100000.00, '2026-04-26 02:46:45', '2026-04-26 02:46:45'),
(12, 12, 31, 1, 3500000.00, 3500000.00, '2026-04-26 02:58:06', '2026-04-26 02:58:06'),
(13, 13, 32, 1, 4200000.00, 4200000.00, '2026-04-26 03:06:22', '2026-04-26 03:06:22'),
(14, 14, 31, 1, 3500000.00, 3500000.00, '2026-04-26 03:18:11', '2026-04-26 03:18:11');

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
(2, 2, 2, 'Tissot Le Locle Lady', 'tissot-le-locle-lady', 'TSS-LL-002', 18500000.00, 'Thiết kế thanh lịch cho nữ', 'products/FCwZhMzK8StRHfKYWZHzJeI3tvHZMrXp4JEXdRvv.webp', 'published', 20, NULL, '2026-04-09 01:11:00', '2026-04-22 06:13:45'),
(3, 3, 3, 'Apple Watch Series 10', 'apple-watch-series-10', 'AWH-S10-003', 12900000.00, 'Smartwatch đa tính năng', 'products/jxIEyZCiAHw4JBPnSLDsqIS51c1GM1bWJLTt2meo.webp', 'published', 35, NULL, '2026-04-09 01:12:00', '2026-04-14 03:47:17'),
(4, 1, 1, 'Rolex Datejust 41', 'rolex-datejust-41', 'RLX-DJ41-004', 265000000.00, 'Mặt số cổ điển, phù hợp đi làm và sự kiện.', 'products/cVbvZD8HpHeK3OlyHYUPV1Q2bLjbCdb3TMKBPrdz.webp', 'published', 10, NULL, '2026-04-09 01:13:00', '2026-04-22 06:13:10'),
(5, 1, 1, 'Rolex Explorer II', 'rolex-explorer-ii', 'RLX-EXP2-005', 245000000.00, 'Thiết kế thể thao mạnh mẽ, kim GMT tiện dụng.', 'products/NjevjbDhBd6stMKL8TpSVM24LXN58ngCFbpcc0iE.webp', 'published', 9, NULL, '2026-04-09 01:14:00', '2026-04-22 06:12:32'),
(6, 1, 1, 'Rolex Yacht-Master 40', 'rolex-yacht-master-40', 'RLX-YM40-006', 305000000.00, 'Phong cách hàng hải cao cấp với vành bezel nổi bật.', 'products/sAnWVi1teXlwa8h7hWQHS0rbbSmoOQfLYwPWcX6E.webp', 'published', 7, NULL, '2026-04-09 01:15:00', '2026-04-21 11:59:16'),
(7, 2, 1, 'Rolex Lady-Datejust 31', 'rolex-lady-datejust-31', 'RLX-LDJ31-007', 238000000.00, 'Thiết kế thanh lịch cho cổ tay nhỏ.', 'products/jqfUphIsBneBZYdAeWuGXOKZk9kq19zBHjfPeLHS.webp', 'published', 11, NULL, '2026-04-09 01:16:00', '2026-04-22 06:12:03'),
(8, 2, 1, 'Rolex Pearlmaster 34', 'rolex-pearlmaster-34', 'RLX-PM34-008', 352000000.00, 'Dòng cao cấp với hoàn thiện tinh xảo.', 'products/PJ2xxqYohxNyyThUAhMEslEYzBnwQTZCY7frxtAM.webp', 'published', 6, NULL, '2026-04-09 01:17:00', '2026-04-22 06:11:40'),
(9, 2, 1, 'Rolex Oyster Perpetual 36', 'rolex-oyster-perpetual-36', 'RLX-OP36-009', 215000000.00, 'Tối giản, dễ phối đồ hằng ngày.', 'products/2s2zHZW72xp7YhBHXnqZ3hhP1wCogg60tV6awplU.jpg', 'published', 14, NULL, '2026-04-09 01:18:00', '2026-04-22 06:10:53'),
(10, 3, 1, 'Rolex Oysterquartz', 'rolex-oysterquartz', 'RLX-OQ-010', 198000000.00, 'Biến thể quartz hiếm, cá tính.', 'products/Ii8MmcFM3K2aTwGe2b3o7ywrVdNCnXtsiV1ZlLNu.webp', 'published', 5, NULL, '2026-04-09 01:19:00', '2026-04-22 06:10:22'),
(11, 3, 1, 'Rolex Connected Concept X', 'rolex-connected-concept-x', 'RLX-CCX-011', 165000000.00, 'Mẫu concept kết hợp tiện ích thông minh.', 'products/3SbXTu25P7bbN9gpAQ1y5mnOtf3hMyNKYuJgu9cl.webp', 'published', 8, NULL, '2026-04-09 01:20:00', '2026-04-22 06:09:57'),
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
(30, 3, 3, 'Apple Watch Ultra 3', 'apple-watch-ultra-3', 'AWH-U3-030', 22900000.00, 'Dòng Ultra thế hệ mới cho nhu cầu chuyên sâu.', 'products/BxBOMqj0EiX2cVT6rgSU0sIgsyWj7VwCn7XYwr6B.png', 'published', 16, NULL, '2026-04-09 01:39:00', '2026-04-14 03:37:14'),
(31, 1, 4, 'Casio G-Shock GA-2100', 'casio-g-shock-ga-2100', 'CAS-GS-031', 3500000.00, 'Thiết kế bát giác đặc trưng, siêu bền.', 'products/Awr8QheY7Fwl6bjVINrmI4M71BXCZiha9gRDbQ7l.jpg', 'published', 48, NULL, '2026-04-15 18:00:00', '2026-04-26 03:18:11'),
(32, 1, 4, 'Casio Edifice EFR-552', 'casio-edifice-efr-552', 'CAS-ED-032', 4200000.00, 'Phong cách thể thao, lịch lãm.', 'products/gRLIhNK5b2kl15klwO5JuL8ZyOy7GteFDTChzXTL.webp', 'published', 25, NULL, '2026-04-15 18:00:00', '2026-04-26 03:06:22'),
(33, 1, 4, 'Casio Standard AE-1200', 'casio-standard-ae-1200', 'CAS-ST-033', 1200000.00, 'Đồng hồ \"World Time\" huyền thoại.', 'products/CMU2fnKj6O09VyedsRj1TDysSERa6UMRKyvRnLYc.webp', 'published', 99, NULL, '2026-04-15 18:00:00', '2026-04-22 05:47:04'),
(34, 2, 4, 'Casio Baby-G BA-110', 'casio-baby-g-ba-110', 'CAS-BG-034', 3200000.00, 'Phiên bản nhỏ gọn cho nữ, cá tính.', 'products/67ZfsmmbUAqYEHtIGQ2cRAWuGXSZ7PcmOVYxpGai.webp', 'published', 40, NULL, '2026-04-15 18:00:00', '2026-04-22 05:47:31'),
(35, 2, 4, 'Casio Sheen SHE-3043', 'casio-sheen-she-3043', 'CAS-SH-035', 5500000.00, 'Sang trọng với đá Swarovski.', 'products/GTciCYlvqvMsEFOnnx1r9fEy72nZqevb6IVgqkLe.webp', 'published', 15, NULL, '2026-04-15 18:00:00', '2026-04-22 05:48:11'),
(36, 1, 4, 'Casio Vintage A168', 'casio-vintage-a168', 'CAS-VIN-036', 950000.00, 'Phong cách retro cổ điển.', 'products/ShDwDvPxhqAYqB0MhoMATy4ifRn37ffV66KnRjcT.webp', 'published', 79, NULL, '2026-04-15 18:00:00', '2026-04-22 05:48:54'),
(37, 3, 4, 'Casio G-Squad GBD-200', 'casio-g-squad-gbd-200', 'CAS-GSQ-037', 4800000.00, 'Kết nối Bluetooth, hỗ trợ tập luyện.', 'products/ERIswWw4Oi4eXOgAEMOl3GRdom3W76tDzWYXwtER.webp', 'published', 25, NULL, '2026-04-15 18:00:00', '2026-04-22 05:49:44'),
(38, 1, 4, 'Casio Pro Trek PRG-240', 'casio-pro-trek-prg-240', 'CAS-PT-038', 7500000.00, 'Đồng hồ leo núi chuyên dụng.', 'products/AneI5aj4Ni4NsC0KXCTm3Xc4m8qQFQy6ZGc0llYP.webp', 'published', 12, NULL, '2026-04-15 18:00:00', '2026-04-22 05:50:08'),
(39, 2, 4, 'Casio LRW-200H', 'casio-lrw-200h', 'CAS-LRW-039', 850000.00, 'Đồng hồ nữ năng động, chống nước 100m.', 'products/ZAEe34qdQ8VzinxOJaFqZGJXgY2SA5zPtYgGuUke.webp', 'published', 60, NULL, '2026-04-15 18:00:00', '2026-04-22 05:51:02'),
(40, 1, 4, 'Casio Duro MDV-106', 'casio-duro-mdv-106', 'CAS-DU-040', 2100000.00, 'Đồng hồ lặn giá rẻ cực tốt.', 'products/g7mbgOIKsdxdqC8CGshzhD5xhhF2YC56iAZuCpcW.webp', 'published', 32, NULL, '2026-04-15 18:00:00', '2026-04-26 02:46:45'),
(41, 1, 5, 'Seiko 5 Sports SRPD55K1', 'seiko-5-sports-srpd55k1', 'SEI-5S-041', 6500000.00, 'Biểu tượng mới của Seiko 5 cơ học.', 'products/fAhw2FEJlJhKE8eOFo0tuLup8OF9P41w2IKPCrQR.webp', 'published', 20, NULL, '2026-04-15 18:00:00', '2026-04-22 05:55:07'),
(42, 1, 5, 'Seiko Prospex \"Turtle\"', 'seiko-prospex-turtle', 'SEI-PR-042', 12500000.00, 'Đồng hồ lặn chuyên nghiệp.', 'products/t6XnEqyq3fQSqmM2qxHvOtMN0ilnh47AoN201hcy.jpg', 'published', 15, NULL, '2026-04-15 18:00:00', '2026-04-22 05:57:27'),
(43, 1, 5, 'Seiko Presage Cocktail', 'seiko-presage-cocktail', 'SEI-PRE-043', 14800000.00, 'Mặt số vân tia cực đẹp, lịch lãm.', 'products/Za2IWti9kNxjdpf41Y7preYgVRqi2n0cwd2vun97.webp', 'published', 10, NULL, '2026-04-15 18:00:00', '2026-04-22 05:58:49'),
(44, 2, 5, 'Seiko Lukia SSVW187', 'seiko-lukia-ssvw187', 'SEI-LUK-044', 11500000.00, 'Dành riêng cho phái nữ Nhật Bản.', 'products/T8xptCRxJv3z9Q0VVQL3pPuoHfHKbF2zLDeyPBEw.jpg', 'published', 8, NULL, '2026-04-15 18:00:00', '2026-04-22 06:01:42'),
(45, 1, 5, 'Seiko Alpinist SPB121J1', 'seiko-alpinist-spb121j1', 'SEI-ALP-045', 18500000.00, 'Huyền thoại thám hiểm với mặt xanh lục.', 'products/XYojsKCoaqpVWwUOCsiSPsFOXudeO5TinMB23ukr.webp', 'published', 12, NULL, '2026-04-15 18:00:00', '2026-04-22 06:02:23'),
(46, 1, 5, 'Seiko Solar Chronograph', 'seiko-solar-chronograph', 'SEI-SOL-046', 9500000.00, 'Chạy bằng năng lượng ánh sáng.', 'products/PcVsjDZFLLTnmPa2X56T6Qe2Jgq2Kfi6lIFwVqck.webp', 'published', 18, NULL, '2026-04-15 18:00:00', '2026-04-22 06:03:15'),
(47, 1, 5, 'Seiko Astron GPS Solar', 'seiko-astron-gps-solar', 'SEI-AST-047', 45000000.00, 'Tự động chỉnh giờ theo vệ tinh.', 'products/1Bdd4EgXgDd7q4uRys2kbLAmEwaoeqJwP4XXYZZG.webp', 'published', 5, NULL, '2026-04-15 18:00:00', '2026-04-22 06:03:39'),
(48, 2, 5, 'Seiko Ladies Quartz SXDG95', 'seiko-ladies-sxdg95', 'SEI-LQ-048', 5200000.00, 'Đơn giản và bền bỉ.', 'products/wx7LCE1YBWMGy5lGdsYZ92tR9XP0mte2lLiIdJN9.webp', 'published', 25, NULL, '2026-04-15 18:00:00', '2026-04-22 06:04:02'),
(49, 1, 5, 'Seiko Samurai SRPC93', 'seiko-samurai-srpc93', 'SEI-SAM-049', 11000000.00, 'Góc cạnh và mạnh mẽ như võ sĩ.', 'products/FbWKXE11ezts06iouenzrDiQEauxlwdhXTwHzKwq.jpg', 'published', 14, NULL, '2026-04-15 18:00:00', '2026-04-22 06:04:25'),
(50, 3, 5, 'Seiko Prospex Connected', 'seiko-prospex-conn', 'SEI-CON-050', 21000000.00, 'Đồng hồ lặn kết nối smartphone.', 'products/zOygEA3A7ksBp2cFaOJltCLpymxxYbfYPe7gvPEz.jpg', 'published', 7, NULL, '2026-04-15 18:00:00', '2026-04-22 06:04:56'),
(51, 1, 6, 'Hublot Big Bang Unico', 'hublot-big-bang-unico', 'HUB-BB-051', 450000000.00, 'Đồng hồ cơ chronograph lộ máy đỉnh cao.', 'products/6e6NPOmvlA9A8rrpwVeCacr6RbXFPww9mxSwiiun.png', 'published', 3, NULL, '2026-04-15 18:00:00', '2026-04-22 06:05:17'),
(52, 1, 6, 'Hublot Classic Fusion Titanium', 'hublot-classic-fusion-ti', 'HUB-CF-052', 185000000.00, 'Vẻ đẹp tối giản, sang trọng từ Titan.', 'products/9O0sACDOlluVNDMnRC2QKOYmpaIjoVfcOT1IwWUz.webp', 'published', 5, NULL, '2026-04-15 18:00:00', '2026-04-22 06:05:37'),
(53, 1, 6, 'Hublot Spirit of Big Bang', 'hublot-spirit-bb', 'HUB-SBB-053', 520000000.00, 'Dáng Tonneau độc đáo, bứt phá giới hạn.', 'products/59jicR7oG870kHNEyOM0xpjVcrAI7MdFbLUw3eog.jpg', 'published', 2, NULL, '2026-04-15 18:00:00', '2026-04-22 06:05:58'),
(54, 2, 6, 'Hublot Big Bang One Click', 'hublot-bb-one-click', 'HUB-OC-054', 310000000.00, 'Dành cho phái nữ với kim cương và dây thay nhanh.', 'products/Xx3n1GhA7lV8UBicrhc3WOA7T3hkFaY9a6eiNTQY.png', 'published', 4, NULL, '2026-04-15 18:00:00', '2026-04-22 06:06:19'),
(55, 1, 6, 'Hublot MP-11 Power Reserve', 'hublot-mp-11', 'HUB-MP-055', 1850000000.00, 'Kiệt tác với 14 ngày dự trữ năng lượng.', 'products/FVRLSlHNcb3GgLgkl9EmPdS3r3gKmKpqu9g79gFV.webp', 'published', 1, NULL, '2026-04-15 18:00:00', '2026-04-22 06:06:41'),
(56, 1, 6, 'Hublot Big Bang Integrated', 'hublot-bb-int', 'HUB-BBI-056', 610000000.00, 'Dây kim loại tích hợp liền khối.', 'products/r2zgtIGUkP4P2RSzUpAGZU9bGAXsYyzzfTxgKjtk.webp', 'published', 3, NULL, '2026-04-15 18:00:00', '2026-04-22 06:07:09'),
(57, 2, 6, 'Hublot Classic Fusion King Gold', 'hublot-cf-kg', 'HUB-KG-057', 420000000.00, 'Vàng King Gold độc quyền từ Hublot.', 'products/0tHbsIOhaCNtxa7WBOZhq8NqhzL1X56O1evz4EPc.webp', 'published', 2, NULL, '2026-04-15 18:00:00', '2026-04-22 06:07:31'),
(58, 1, 6, 'Hublot Sang Bleu II', 'hublot-sang-bleu-ii', 'HUB-SB-058', 750000000.00, 'Hợp tác nghệ thuật với nghệ sĩ xăm mình.', 'products/8CFLrelWWJQY7D0tGbGRehWQHwFGKzi8ukvBxxca.webp', 'published', 2, NULL, '2026-04-15 18:00:00', '2026-04-22 06:07:51'),
(59, 1, 6, 'Hublot Orlinski Titanium', 'hublot-orlinski', 'HUB-ORL-059', 290000000.00, 'Thiết kế đa diện 3D độc đáo.', 'products/OZs7rZgMqwL6f6KQ9YLaYzhmy9UrJm8MBms3bHHm.webp', 'published', 4, NULL, '2026-04-15 18:00:00', '2026-04-22 06:08:15'),
(60, 3, 6, 'Hublot Big Bang e Gen 3', 'hublot-bb-e-gen3', 'HUB-BE-060', 145000000.00, 'Đồng hồ thông minh xa xỉ nhất.', 'products/clFrbGV00AJhXcXimgDBBg0lUkOfBU2bSDani6zU.webp', 'published', 6, NULL, '2026-04-15 18:00:00', '2026-04-22 06:08:36');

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
(4, 'user01', 'user01', 'user01@gmail.com', '0383177942', 'ha_noi', NULL, NULL, NULL, '$2y$12$ys2y6lJlmbiL4iiIiqDlcOKrxSpM9b2Q4Os0TM44tylK3r6gcuM62', 'user', NULL, 'Ld6QBut26MUR80hjGlIbXRoo8yira9BfmRNtCrxGHAEhglj2jktpEp8MS0uD', NULL, '2026-04-14 03:41:40', '2026-04-22 04:46:59'),
(5, 'user02', 'user02', 'user02@gmail.com', '0383177943', NULL, NULL, NULL, NULL, '$2y$12$N6rlsTRHVY0LLPeUsgRYA.Pf151vwTCUDggqaid9PD6eGAOLvmT3.', 'user', NULL, NULL, NULL, '2026-04-21 00:49:12', '2026-04-21 00:49:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`),
  ADD KEY `brands_status_index` (`status`),
  ADD KEY `brands_deleted_at_index` (`deleted_at`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_cart_id_foreign` (`cart_id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`);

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
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
