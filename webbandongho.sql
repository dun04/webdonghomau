-- Web ban dong ho MySQL import file

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `product_reviews`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `customers`;
DROP TABLE IF EXISTS `brands`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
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
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`),
  KEY `users_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_status_index` (`status`),
  KEY `categories_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `country` varchar(255) DEFAULT NULL,
  `line` varchar(255) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_slug_unique` (`slug`),
  KEY `brands_status_index` (`status`),
  KEY `brands_deleted_at_index` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_email_unique` (`email`),
  UNIQUE KEY `customers_user_id_unique` (`user_id`),
  KEY `customers_phone_index` (`phone`),
  KEY `customers_deleted_at_index` (`deleted_at`),
  CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `brand_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `stock` int unsigned NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_brand_id_foreign` (`brand_id`),
  KEY `products_status_index` (`status`),
  KEY `products_deleted_at_index` (`deleted_at`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_customer_id_foreign` (`customer_id`),
  KEY `orders_status_index` (`status`),
  KEY `orders_payment_method_index` (`payment_method`),
  KEY `orders_shipping_method_index` (`shipping_method`),
  KEY `orders_deleted_at_index` (`deleted_at`),
  CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  UNIQUE KEY `order_items_order_product_unique` (`order_id`,`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product_reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `order_item_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_reviews_order_item_id_unique` (`order_item_id`),
  KEY `product_reviews_order_id_foreign` (`order_id`),
  KEY `product_reviews_product_id_foreign` (`product_id`),
  KEY `product_reviews_customer_id_foreign` (`customer_id`),
  KEY `product_reviews_rating_index` (`rating`),
  CONSTRAINT `product_reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `product_reviews_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `product_reviews_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Đồng hồ nam', 'dong-ho-nam', 'Danh mục đồng hồ nam', 'published', NULL, '2026-04-09 08:00:00', '2026-04-09 08:00:00'),
(2, 'Đồng hồ nữ', 'dong-ho-nu', 'Danh mục đồng hồ nữ', 'published', NULL, '2026-04-09 08:00:00', '2026-04-09 08:00:00'),
(3, 'Đồng hồ thông minh', 'dong-ho-thong-minh', 'Danh mục smartwatch', 'published', NULL, '2026-04-09 08:00:00', '2026-04-09 08:00:00');

INSERT INTO `brands` (`id`, `name`, `slug`, `country`, `line`, `note`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Rolex', 'rolex', 'Thụy Sĩ', 'Luxury & Heritage', 'Bền bỉ, giữ giá tốt và nhận diện cao.', 'published', NULL, '2026-04-09 08:00:00', '2026-04-09 08:00:00'),
(2, 'Tissot', 'tissot', 'Thụy Sĩ', 'Classic & Everyday', 'Thiết kế thanh lịch, hợp tầm giá trung cao.', 'published', NULL, '2026-04-09 08:00:00', '2026-04-09 08:00:00'),
(3, 'Apple', 'apple', 'Mỹ', 'Smart Wearables', 'Hệ sinh thái mạnh và theo dõi sức khỏe tốt.', 'published', NULL, '2026-04-09 08:00:00', '2026-04-09 08:00:00');

INSERT INTO `users` (`id`, `name`, `username`, `email`, `phone`, `shipping_city`, `shipping_ward`, `shipping_street`, `shipping_note`, `password`, `role`, `email_verified_at`, `remember_token`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Quản trị viên', 'admin', 'admin@watchstore.local', '0900000000', NULL, NULL, NULL, NULL, '$2y$10$rFg.tLL6/KJ.uZnNitNuiuYcvrSdI7AKphClH5gx76QFUOdch8luC', 'admin', NULL, NULL, NULL, '2026-04-09 08:00:00', '2026-04-09 08:00:00'),
(2, 'Khách hàng mẫu', 'user', 'user@watchstore.local', '0911111111', 'ho_chi_minh', 'Phường An Khánh', '11 Trần Não, Thủ Đức', 'Giao giờ hành chính', '$2y$10$cxMRuiqCJiIMrXzyl7nRPeWTG.pk2w8hOBeXbHUlfWMC6OwVGVAoS', 'user', NULL, NULL, NULL, '2026-04-09 08:00:00', '2026-04-09 08:00:00');

INSERT INTO `customers` (`id`, `user_id`, `name`, `email`, `phone`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Nguyen Van A', 'a@example.com', '0900000001', NULL, '2026-04-09 08:05:00', '2026-04-09 08:05:00'),
(2, 2, 'Khach hang mau', 'user@watchstore.local', '0911111111', NULL, '2026-04-09 08:06:00', '2026-04-09 08:06:00');

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `name`, `slug`, `sku`, `price`, `description`, `image`, `status`, `stock`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Rolex Submariner', 'rolex-submariner', 'RLX-SUB-001', 285000000.00, 'Đồng hồ lặn biểu tượng', NULL, 'published', 12, NULL, '2026-04-09 08:10:00', '2026-04-09 08:10:00'),
(2, 2, 2, 'Tissot Le Locle Lady', 'tissot-le-locle-lady', 'TSS-LL-002', 18500000.00, 'Thiết kế thanh lịch cho nữ', NULL, 'published', 20, NULL, '2026-04-09 08:11:00', '2026-04-09 08:11:00'),
(3, 3, 3, 'Apple Watch Series 10', 'apple-watch-series-10', 'AWH-S10-003', 12900000.00, 'Smartwatch đa tính năng', NULL, 'published', 35, NULL, '2026-04-09 08:12:00', '2026-04-09 08:12:00');

INSERT INTO `orders` (`id`, `customer_id`, `order_number`, `subtotal`, `shipping_fee`, `total`, `status`, `payment_method`, `shipping_method`, `shipping_city`, `shipping_ward`, `shipping_street`, `shipping_note`, `pickup_store_choice`, `other_receiver_salutation`, `other_receiver_name`, `other_receiver_phone`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'ORD-20260409081000-ABCD', 285000000.00, 0.00, 285000000.00, 'completed', 'cod', 'delivery', 'ha_noi', 'Cầu Giấy', '123 Trần Duy Hưng', 'Giao giờ hành chính', NULL, NULL, NULL, NULL, NULL, '2026-04-09 08:15:00', '2026-04-09 08:15:00'),
(2, 2, 'ORD-20260409082000-EFGH', 12900000.00, 50000.00, 12950000.00, 'completed', 'bank_transfer', 'pickup', NULL, NULL, NULL, NULL, '19 Đồng Khởi, Phường Sài Gòn, Thành phố Hồ Chí Minh', 'anh', 'Nguyen Van B', '0912345678', NULL, '2026-04-09 08:20:00', '2026-04-09 08:20:00');

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 285000000.00, 285000000.00, '2026-04-09 08:15:00', '2026-04-09 08:15:00'),
(2, 2, 3, 1, 12900000.00, 12900000.00, '2026-04-09 08:20:00', '2026-04-09 08:20:00');

INSERT INTO `product_reviews` (`id`, `order_id`, `order_item_id`, `product_id`, `customer_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 4, 'Đồng hồ đẹp, đeo chắc tay.', '2026-04-09 10:00:00', '2026-04-09 10:00:00'),
(2, 2, 2, 3, 2, 5, 'Smartwatch mượt, pin ổn, rất hài lòng.', '2026-04-09 10:20:00', '2026-04-09 10:20:00');

SET FOREIGN_KEY_CHECKS = 1;