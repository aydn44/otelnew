-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1:3306
-- Üretim Zamanı: 31 Eki 2025, 07:10:42
-- Sunucu sürümü: 11.8.3-MariaDB-log
-- PHP Sürümü: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `u226523160_marina`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `about_us_items`
--

CREATE TABLE `about_us_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_published` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `about_us_item_translations`
--

CREATE TABLE `about_us_item_translations` (
  `id` int(10) UNSIGNED NOT NULL,
  `about_us_item_id` int(10) UNSIGNED NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `booked_rooms`
--

CREATE TABLE `booked_rooms` (
  `booking_id` int(10) UNSIGNED NOT NULL,
  `room_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `bookings`
--

CREATE TABLE `bookings` (
  `id` int(10) UNSIGNED NOT NULL,
  `guest_name` varchar(100) NOT NULL,
  `guest_email` varchar(100) NOT NULL,
  `guest_phone` varchar(20) DEFAULT NULL,
  `country_code` varchar(10) DEFAULT NULL,
  `guest_nationality` varchar(100) DEFAULT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `num_adults` tinyint(3) UNSIGNED NOT NULL,
  `num_children` tinyint(3) UNSIGNED DEFAULT 0,
  `total_price` decimal(10,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'TRY' COMMENT 'Rezervasyon anındaki para birimi',
  `transfer_service` tinyint(1) NOT NULL DEFAULT 0,
  `transfer_details` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled','rejected','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `booking_services`
--

CREATE TABLE `booking_services` (
  `id` int(10) UNSIGNED NOT NULL,
  `booking_id` int(10) UNSIGNED NOT NULL,
  `service_id` int(10) UNSIGNED NOT NULL,
  `service_price_at_booking` decimal(10,2) NOT NULL COMMENT 'Rezervasyon anındaki hizmet fiyatı'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cancellation_policies`
--

CREATE TABLE `cancellation_policies` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `hours_before_checkin` int(11) NOT NULL DEFAULT 48,
  `penalty_percentage` decimal(5,2) DEFAULT 0.00,
  `is_refundable` tinyint(1) DEFAULT 1,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Tablo döküm verisi `cancellation_policies`
--

INSERT INTO `cancellation_policies` (`id`, `name`, `description`, `hours_before_checkin`, `penalty_percentage`, `is_refundable`, `is_active`, `created_at`) VALUES
(1, 'Esnek İptal', 'Check-in\'den 48 saat öncesine kadar ücretsiz iptal', 48, 0.00, 1, 1, '2025-10-30 12:21:30'),
(2, 'Orta İptal', 'Check-in\'den 7 gün öncesine kadar ücretsiz iptal', 168, 0.00, 1, 1, '2025-10-30 12:21:30'),
(3, 'Sıkı İptal', 'Check-in\'den 14 gün öncesine kadar ücretsiz iptal, sonrası %50 ceza', 336, 50.00, 1, 1, '2025-10-30 12:21:30'),
(4, 'İade Edilemez', 'Rezervasyon iptal edilemez, değiştirilemiyor', 0, 100.00, 0, 1, '2025-10-30 12:21:30');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contact_form_fields`
--

CREATE TABLE `contact_form_fields` (
  `id` int(11) NOT NULL,
  `label_tr` varchar(255) DEFAULT NULL,
  `label_en` varchar(255) DEFAULT NULL,
  `label_de` varchar(255) DEFAULT NULL,
  `label_ru` varchar(255) DEFAULT NULL,
  `label_ar` varchar(255) DEFAULT NULL,
  `label_it` varchar(255) DEFAULT NULL,
  `label_fr` varchar(255) DEFAULT NULL,
  `field_type` varchar(50) NOT NULL DEFAULT 'text',
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contact_form_fields_translations`
--

CREATE TABLE `contact_form_fields_translations` (
  `id` int(11) NOT NULL,
  `field_id` int(11) NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `label` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contact_page_settings`
--

CREATE TABLE `contact_page_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Tablo döküm verisi `contact_page_settings`
--

INSERT INTO `contact_page_settings` (`id`, `setting_key`, `setting_value`, `is_active`, `updated_at`) VALUES
(1, 'hero_enabled', '1', 1, '2025-10-14 06:31:51'),
(2, 'cards_enabled', '1', 1, '2025-10-14 06:31:51'),
(3, 'form_enabled', '1', 1, '2025-10-14 06:31:51'),
(4, 'map_enabled', '1', 1, '2025-10-14 06:31:51'),
(5, 'hero_bg_color', 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)', 1, '2025-10-14 06:31:51'),
(6, 'card_icon_phone', 'fa-phone', 1, '2025-10-14 06:31:51'),
(7, 'card_icon_email', 'fa-envelope', 1, '2025-10-14 06:31:51'),
(8, 'card_icon_address', 'fa-map-marker-alt', 1, '2025-10-14 06:31:51');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contact_page_translations`
--

CREATE TABLE `contact_page_translations` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Tablo döküm verisi `contact_page_translations`
--

INSERT INTO `contact_page_translations` (`id`, `setting_key`, `language_code`, `value`) VALUES
(1, 'hero_title', 'tr', 'İletişim'),
(2, 'hero_subtitle', 'tr', 'Size nasıl yardımcı olabiliriz?'),
(3, 'card_phone_title', 'tr', 'Telefon'),
(4, 'card_phone_desc', 'tr', 'Bizi arayın'),
(5, 'card_email_title', 'tr', 'E-posta'),
(6, 'card_email_desc', 'tr', 'Mesaj gönderin'),
(7, 'card_address_title', 'tr', 'Adres'),
(8, 'card_address_desc', 'tr', 'Ziyaret edin'),
(9, 'form_title', 'tr', 'Bize Mesaj Gönderin'),
(10, 'form_description', 'tr', 'Formu doldurun, en kısa sürede size dönüş yapalım.'),
(11, 'map_title', 'tr', 'Konum'),
(12, 'hero_title', 'en', 'Contact'),
(13, 'hero_subtitle', 'en', 'How can we help you?'),
(14, 'card_phone_title', 'en', 'Phone'),
(15, 'card_phone_desc', 'en', 'Call us'),
(16, 'card_email_title', 'en', 'Email'),
(17, 'card_email_desc', 'en', 'Send message'),
(18, 'card_address_title', 'en', 'Address'),
(19, 'card_address_desc', 'en', 'Visit us'),
(20, 'form_title', 'en', 'Send us a Message'),
(21, 'form_description', 'en', 'Fill out the form and we will get back to you as soon as possible.'),
(22, 'map_title', 'en', 'Location'),
(23, 'hero_title', 'de', 'Kontakt'),
(24, 'hero_title', 'ru', 'Контакт'),
(25, 'hero_title', 'ar', 'اتصال'),
(26, 'hero_title', 'it', 'Contatto'),
(27, 'hero_title', 'fr', 'Contact');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `currency_logs`
--

CREATE TABLE `currency_logs` (
  `id` int(11) NOT NULL,
  `currency_code` varchar(3) DEFAULT NULL,
  `rate` decimal(10,4) DEFAULT NULL,
  `action` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `currency_logs`
--

INSERT INTO `currency_logs` (`id`, `currency_code`, `rate`, `action`, `user_id`, `created_at`) VALUES
(1, 'API', 0.0000, 'API güncelleme', 1, '2025-08-11 06:43:34'),
(2, 'USD', 40.0000, 'UPDATE', 1, '2025-08-11 06:44:01'),
(3, 'API', 0.0000, 'API güncelleme', 1, '2025-08-11 06:44:14'),
(4, 'ALL', 0.0000, 'Toplu güncelleme', 1, '2025-08-11 06:44:43'),
(5, 'API', 0.0000, 'API güncelleme', 1, '2025-08-11 06:49:55'),
(6, 'ALL', 0.0000, 'Toplu güncelleme', 1, '2025-08-11 06:50:28'),
(7, 'API', 0.0000, 'API güncelleme', 1, '2025-08-11 06:56:50'),
(8, 'EUR', 37.8000, 'UPDATE', 1, '2025-08-11 06:58:07'),
(9, 'USD', 34.5000, 'UPDATE', 1, '2025-08-11 06:58:09'),
(10, 'GBP', 44.2000, 'UPDATE', 1, '2025-08-11 06:58:10'),
(11, 'CHF', 39.1000, 'UPDATE', 1, '2025-08-11 06:58:11'),
(12, 'RES', 0.0000, 'Varsayılan değerlere dönüldü', 1, '2025-08-11 06:58:14'),
(13, 'EUR', 37.8000, 'UPDATE', 1, '2025-08-11 06:58:17'),
(14, 'CHF', 39.1000, 'UPDATE', 1, '2025-08-11 06:58:19'),
(15, 'GBP', 44.2000, 'UPDATE', 1, '2025-08-11 06:58:20'),
(16, 'EUR', 37.8000, 'UPDATE', 1, '2025-08-11 06:59:37'),
(17, 'API', 0.0000, 'API güncelleme', 1, '2025-08-11 11:57:38'),
(18, 'API', 0.0000, 'API güncelleme', 1, '2025-08-11 19:43:34'),
(19, 'RES', 0.0000, 'Varsayılan değerlere dönüldü', 1, '2025-08-11 19:44:02'),
(20, 'ALL', 0.0000, 'Toplu güncelleme', 1, '2025-08-11 19:44:07'),
(21, 'API', 0.0000, 'API güncelleme', 1, '2025-08-11 19:44:13'),
(22, 'API', 0.0000, 'API güncelleme', 1, '2025-08-12 08:23:47'),
(23, 'USD', 1.0000, 'UPDATE', 1, '2025-08-12 08:34:09'),
(24, 'API', 0.0000, 'API güncelleme', 1, '2025-08-14 11:10:16'),
(25, 'API', 0.0000, 'API güncelleme', 1, '2025-08-17 16:39:06'),
(26, 'API', 0.0000, 'API güncelleme', 1, '2025-09-05 08:46:35'),
(27, 'ALL', 0.0000, 'Toplu güncelleme', 1, '2025-09-05 08:46:49'),
(28, 'API', 0.0000, 'API güncelleme', 1, '2025-09-30 10:50:14'),
(29, 'API', 0.0000, 'API güncelleme', 4, '2025-10-17 07:25:32'),
(30, 'ALL', 0.0000, 'Toplu güncelleme', 4, '2025-10-17 07:25:47');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `currency_rates`
--

CREATE TABLE `currency_rates` (
  `id` int(11) NOT NULL,
  `code` varchar(3) NOT NULL,
  `name` varchar(50) NOT NULL,
  `symbol` varchar(5) NOT NULL,
  `rate_to_base` decimal(10,4) NOT NULL DEFAULT 1.0000,
  `is_base` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `currency_rates`
--

INSERT INTO `currency_rates` (`id`, `code`, `name`, `symbol`, `rate_to_base`, `is_base`, `updated_at`, `created_at`) VALUES
(1, 'TL', 'Türk Lirası', '₺', 1.0000, 1, '2025-08-11 06:38:27', '2025-08-11 06:38:27'),
(2, 'USD', 'Amerikan Doları', '$', 41.8500, 0, '2025-10-17 07:25:47', '2025-08-11 06:38:27'),
(3, 'EUR', 'Euro', '€', 48.7800, 0, '2025-10-17 07:25:47', '2025-08-11 06:38:27'),
(4, 'GBP', 'İngiliz Sterlini', '£', 56.3000, 0, '2025-10-17 07:25:47', '2025-08-11 06:38:27'),
(5, 'CHF', 'İsviçre Frangı', 'Fr', 52.6300, 0, '2025-10-17 07:25:47', '2025-08-11 06:43:34');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `events`
--

CREATE TABLE `events` (
  `id` int(10) UNSIGNED NOT NULL,
  `type` enum('event','tour') NOT NULL DEFAULT 'event',
  `event_date` datetime NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `events`
--

INSERT INTO `events` (`id`, `type`, `event_date`, `location`, `featured_image`, `is_published`) VALUES
(7, 'event', '0000-00-00 00:00:00', NULL, '689a452629932_1754940710.jpg', 1),
(8, 'event', '0000-00-00 00:00:00', NULL, '689a4511edbec_1754940689.png', 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `event_inquiries`
--

CREATE TABLE `event_inquiries` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `event_translations`
--

CREATE TABLE `event_translations` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `event_translations`
--

INSERT INTO `event_translations` (`id`, `event_id`, `language_code`, `title`, `description`) VALUES
(7, 7, 'tr', 'TEST', 'TEST TEST'),
(8, 8, 'tr', 'TEST1', 'tes1');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `extra_services`
--

CREATE TABLE `extra_services` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `currency` varchar(3) DEFAULT 'EUR',
  `icon` varchar(50) DEFAULT 'fa-plus',
  `is_per_night` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Tablo döküm verisi `extra_services`
--

INSERT INTO `extra_services` (`id`, `name`, `description`, `price`, `currency`, `icon`, `is_per_night`, `is_active`, `display_order`, `created_at`) VALUES
(1, 'Havalimanı Transferi', 'Havalimanı - Otel transferi (tek yön)', 50.00, 'EUR', 'fa-car', 0, 1, 0, '2025-10-30 12:21:53'),
(2, 'Kahvaltı', 'Açık büfe kahvaltı', 15.00, 'EUR', 'fa-coffee', 1, 1, 0, '2025-10-30 12:21:53'),
(3, 'Otopark', 'Kapalı otopark', 10.00, 'EUR', 'fa-parking', 1, 1, 0, '2025-10-30 12:21:53'),
(4, 'Ekstra Yatak', 'Ekstra yatak', 25.00, 'EUR', 'fa-bed', 1, 1, 0, '2025-10-30 12:21:53'),
(5, 'Spa & Masaj', '60 dakika masaj', 80.00, 'EUR', 'fa-spa', 0, 1, 0, '2025-10-30 12:21:53'),
(6, 'Geç Çıkış', 'Late check-out (18:00\'e kadar)', 30.00, 'EUR', 'fa-clock', 0, 1, 0, '2025-10-30 12:21:53');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `featured_rooms`
--

CREATE TABLE `featured_rooms` (
  `id` int(11) NOT NULL,
  `room_type_id` int(10) UNSIGNED NOT NULL,
  `display_order` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `featured_rooms`
--

INSERT INTO `featured_rooms` (`id`, `room_type_id`, `display_order`) VALUES
(4, 19, 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `gallery_categories`
--

CREATE TABLE `gallery_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `gallery_categories`
--

INSERT INTO `gallery_categories` (`id`, `sort_order`, `is_published`, `created_at`) VALUES
(3, 1, 1, '2025-08-04 10:28:24'),
(4, 2, 1, '2025-08-04 10:29:05'),
(5, 3, 1, '2025-10-13 13:31:43'),
(6, 0, 1, '2025-10-22 11:34:27');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `gallery_category_translations`
--

CREATE TABLE `gallery_category_translations` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `gallery_category_translations`
--

INSERT INTO `gallery_category_translations` (`id`, `category_id`, `language_code`, `name`) VALUES
(3, 3, 'tr', 'ODALAR'),
(4, 4, 'tr', 'TERAS'),
(5, 5, 'tr', 'LOBBY'),
(6, 6, 'tr', 'KAHVALTI');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `gallery_images`
--

CREATE TABLE `gallery_images` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_published` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `gallery_images`
--

INSERT INTO `gallery_images` (`id`, `category_id`, `image_path`, `sort_order`, `is_published`) VALUES
(7, 3, '68ed0a519bd39_1760365137.jpg', 1, 1),
(12, 3, '68ed0aa3be499_1760365219.jpg', 6, 1),
(16, 3, '68f8bd2225cdf_1761131810.jpg', 0, 1),
(17, 3, '68f8bd77cba80_1761131895.jpg', 0, 1),
(18, 3, '68f8bda905714_1761131945.jpg', 0, 1),
(19, 3, '68f8bde93d8b1_1761132009.jpg', 0, 1),
(20, 3, '68f8be23bd325_1761132067.jpg', 0, 1),
(21, 4, '68f8c089baa33_1761132681.jpg', 0, 1),
(22, 4, '68f8c09ec6230_1761132702.jpg', 0, 1),
(23, 4, '68f8c0ada1960_1761132717.jpg', 0, 1),
(24, 4, '68f8c0c3ad00d_1761132739.jpg', 0, 1),
(25, 5, '68f8c1163211d_1761132822.jpg', 0, 1),
(26, 5, '68f8c12491476_1761132836.jpg', 0, 1),
(27, 6, '68f8c160c38c7_1761132896.jpg', 0, 1),
(28, 6, '68f8c1784b7cb_1761132920.jpg', 0, 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `gallery_image_translations`
--

CREATE TABLE `gallery_image_translations` (
  `id` int(10) UNSIGNED NOT NULL,
  `image_id` int(10) UNSIGNED NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `title` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `gallery_image_translations`
--

INSERT INTO `gallery_image_translations` (`id`, `image_id`, `language_code`, `title`) VALUES
(7, 7, 'tr', 'FAMİLY'),
(12, 12, 'tr', 'FAMİLY'),
(16, 16, 'tr', 'DOUBLE'),
(17, 17, 'tr', 'TWİN'),
(18, 18, 'tr', 'TRİPLE'),
(19, 19, 'tr', 'BALKONLU DOUBLE'),
(20, 20, 'tr', 'BALKONLU DOUBLE'),
(21, 21, 'tr', 'TERAS'),
(22, 22, 'tr', 'TERAS2'),
(23, 23, 'tr', 'TERAS3'),
(24, 24, 'tr', 'TERAS4'),
(25, 25, 'tr', 'LOBBY'),
(26, 26, 'tr', 'LOBBY'),
(27, 27, 'tr', 'KAHVALTI'),
(28, 28, 'tr', 'KAHVALTI');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `google_reviews_settings`
--

CREATE TABLE `google_reviews_settings` (
  `id` int(11) NOT NULL,
  `google_place_id` varchar(255) DEFAULT NULL,
  `google_api_key` varchar(255) DEFAULT NULL,
  `reviews_display` tinyint(1) DEFAULT 0,
  `reviews_count` int(11) DEFAULT 5,
  `reviews_title` varchar(255) DEFAULT 'Müşteri Yorumları',
  `reviews_subtitle` varchar(255) DEFAULT 'Misafirlerimizin deneyimleri'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `google_reviews_settings`
--

INSERT INTO `google_reviews_settings` (`id`, `google_place_id`, `google_api_key`, `reviews_display`, `reviews_count`, `reviews_title`, `reviews_subtitle`) VALUES
(1, 'ChIJBzEK44i5yhQRjsZKsefXf5E', 'AIzaSyDVRNr8RjV3G8uKlPRahoXrxk1Ep7mG1jM', 1, 5, 'Müşteri Yorumları', 'Misafirlerimizin deneyimleri'),
(2, 'ChIJBzEK44i5yhQRjsZKsefXf5E', 'AIzaSyDVRNr8RjV3G8uKlPRahoXrxk1Ep7mG1jM', 1, 5, 'Müşteri Yorumları', 'Misafirlerimizin deneyimleri'),
(3, 'ChIJBzEK44i5yhQRjsZKsefXf5E', 'AIzaSyDVRNr8RjV3G8uKlPRahoXrxk1Ep7mG1jM', 1, 10, 'Müşteri Yorumları', 'Misafirlerimizin deneyimleri'),
(4, 'ChIJBzEK44i5yhQRjsZKsefXf5E', 'AIzaSyDVRNr8RjV3G8uKlPRahoXrxk1Ep7mG1jM', 1, 10, 'Müşteri Yorumları', 'Misafirlerimizin deneyimleri'),
(5, 'ChIJBzEK44i5yhQRjsZKsefXf5E', 'AIzaSyDVRNr8RjV3G8uKlPRahoXrxk1Ep7mG1jM', 1, 3, 'Müşteri Yorumları', 'Misafirlerimizin deneyimleri'),
(6, 'ChIJBzEK44i5yhQRjsZKsefXf5E', 'AIzaSyDVRNr8RjV3G8uKlPRahoXrxk1Ep7mG1jM', 0, 5, 'Müşteri Yorumları', 'Misafirlerimizin deneyimleri'),
(7, 'ChIJBzEK44i5yhQRjsZKsefXf5E', 'AIzaSyDVRNr8RjV3G8uKlPRahoXrxk1Ep7mG1jM', 1, 5, 'Müşteri Yorumları', 'Misafirlerimizin deneyimleri');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_cta`
--

CREATE TABLE `homepage_cta` (
  `id` int(11) NOT NULL,
  `cta_title` varchar(255) NOT NULL,
  `cta_subtitle` text DEFAULT NULL,
  `cta_button_text` varchar(100) DEFAULT NULL,
  `cta_button_url` varchar(500) DEFAULT NULL,
  `cta_background_image` varchar(500) DEFAULT NULL,
  `cta_background_color` varchar(50) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `homepage_cta`
--

INSERT INTO `homepage_cta` (`id`, `cta_title`, `cta_subtitle`, `cta_button_text`, `cta_button_url`, `cta_background_image`, `cta_background_color`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Rezervasyonunuzu Yapın', 'En iyi fiyatlarla konforlu konaklama', 'Hemen Rezervasyon Yap', 'https://otelbilisim.site/rezervasyon.php', '', '#1e40af', 1, 1, '2025-08-13 06:36:41', '2025-10-21 08:54:35');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_cta_translations`
--

CREATE TABLE `homepage_cta_translations` (
  `id` int(11) NOT NULL,
  `cta_id` int(11) NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `cta_title` varchar(255) NOT NULL,
  `cta_subtitle` varchar(255) DEFAULT NULL,
  `cta_button_text` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `homepage_cta_translations`
--

INSERT INTO `homepage_cta_translations` (`id`, `cta_id`, `language_code`, `cta_title`, `cta_subtitle`, `cta_button_text`) VALUES
(1, 1, 'tr', 'Rezervasyonunuzu Yapın', 'En iyi fiyatlarla konforlu konaklama', 'Hemen Rezervasyon Yap');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_faq`
--

CREATE TABLE `homepage_faq` (
  `id` int(11) NOT NULL,
  `question` varchar(500) NOT NULL,
  `answer` text NOT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_features`
--

CREATE TABLE `homepage_features` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `homepage_features`
--

INSERT INTO `homepage_features` (`id`, `title`, `description`, `icon`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Lüks Odalar', 'Modern tasarım ve konforlu yatak odalarımız', 'fa-bed', 1, 1, '2025-08-13 06:36:41', '2025-10-20 14:44:48'),
(2, 'Ücretsiz WiFi', 'Otelin her yerinde hızlı internet erişimi', 'fa-wifi', 2, 1, '2025-08-13 06:36:41', '2025-10-20 13:16:45'),
(3, 'Spa & Wellness', 'Dinlendirici spa hizmetlerimiz ile rahatlayın', 'fa-spa', 3, 0, '2025-08-13 06:36:41', '2025-10-21 09:29:22'),
(4, '24/7 Resepsiyon', 'Her saatte hizmetinizdeyiz', 'fa-clock', 4, 1, '2025-08-13 06:36:41', '2025-10-17 14:07:55'),
(5, 'Restoran', 'Enfes lezzetler ve özel menüler', 'fa-utensils', 5, 1, '2025-08-13 06:36:41', '2025-08-13 06:36:41'),
(6, 'Otopark', 'Güvenli ve ücretsiz otopark imkanı', 'fa-car', 6, 1, '2025-08-13 06:36:41', '2025-10-06 11:02:52');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_features_translations`
--

CREATE TABLE `homepage_features_translations` (
  `id` int(11) NOT NULL,
  `feature_id` int(11) NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `homepage_features_translations`
--

INSERT INTO `homepage_features_translations` (`id`, `feature_id`, `language_code`, `title`, `description`) VALUES
(1, 1, 'tr', 'Lüks Odalar', 'Modern tasarım ve konforlu yatak odalarımız'),
(2, 2, 'tr', 'Ücretsiz WiFi', 'Otelin her yerinde hızlı internet erişimi'),
(3, 3, 'tr', 'Spa & Wellness', 'Dinlendirici spa hizmetlerimiz ile rahatlayın'),
(4, 4, 'tr', '24/7 Resepsiyon', 'Her saatte hizmetinizdeyiz'),
(5, 5, 'tr', 'Restoran', 'Enfes lezzetler ve özel menüler'),
(6, 6, 'tr', 'Otopark', 'Güvenli ve ücretsiz otopark imkanı');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_sections`
--

CREATE TABLE `homepage_sections` (
  `id` int(11) NOT NULL,
  `section_type` varchar(50) NOT NULL,
  `section_title` varchar(255) NOT NULL,
  `section_subtitle` text DEFAULT NULL,
  `section_content` longtext DEFAULT NULL,
  `section_image` varchar(500) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `homepage_sections`
--

INSERT INTO `homepage_sections` (`id`, `section_type`, `section_title`, `section_subtitle`, `section_content`, `section_image`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(15, 'rooms_preview', 'Odalarımız', '', '', '', 0, 1, '2025-10-21 09:28:15', '2025-10-21 09:28:15'),
(16, 'galeri', 'Galeri', '', '', '', 0, 1, '2025-10-21 09:28:43', '2025-10-21 09:28:43');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_sections_translations`
--

CREATE TABLE `homepage_sections_translations` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `section_title` varchar(255) DEFAULT NULL,
  `section_subtitle` varchar(255) DEFAULT NULL,
  `section_content` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_seo`
--

CREATE TABLE `homepage_seo` (
  `id` int(11) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `homepage_seo`
--

INSERT INTO `homepage_seo` (`id`, `meta_title`, `meta_description`, `meta_keywords`, `og_title`, `og_description`, `og_image`, `created_at`, `updated_at`) VALUES
(1, 'Hotel Öncü İstanbul - Lüks Konaklama', 'Konfor ve lüksün buluştuğu nokta. Modern odalar, harika manzara ve kusursuz hizmet.', 'Hotel Öncü İstanbul, lüks otel, konaklama, tatil', 'Hotel Öncü İstanbul', 'Konfor ve lüksün buluştuğu nokta', NULL, '2025-08-13 06:36:41', '2025-10-09 10:21:14');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_settings`
--

CREATE TABLE `homepage_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Tablo döküm verisi `homepage_settings`
--

INSERT INTO `homepage_settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'hero_title', 'Hoş Geldiniz'),
(2, 'hero_subtitle', 'Lüks konaklama deneyimi'),
(3, 'hero_image', ''),
(4, 'featured_section_active', '1'),
(5, 'testimonials_active', '1');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_sliders`
--

CREATE TABLE `homepage_sliders` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` text DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `button_url` varchar(500) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `homepage_sliders`
--

INSERT INTO `homepage_sliders` (`id`, `title`, `subtitle`, `image_url`, `button_text`, `button_url`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(36, '', NULL, '/uploads/slider/68f879fd0bdb6.jpg', NULL, '', 0, 1, '2025-10-22 06:30:21', '2025-10-22 06:30:21'),
(37, '', NULL, '/uploads/slider/68f87b3a3aeed.jpg', NULL, '', 0, 1, '2025-10-22 06:35:38', '2025-10-22 06:35:38'),
(38, '', NULL, '/uploads/slider/68f87b5410694.jpg', NULL, '', 0, 1, '2025-10-22 06:36:04', '2025-10-22 06:36:04');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_sliders_translations`
--

CREATE TABLE `homepage_sliders_translations` (
  `id` int(11) NOT NULL,
  `slider_id` int(11) NOT NULL,
  `language_code` varchar(5) NOT NULL COMMENT 'tr, en, de, ru, etc.',
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_stats`
--

CREATE TABLE `homepage_stats` (
  `id` int(11) NOT NULL,
  `stat_number` varchar(50) NOT NULL,
  `stat_label` varchar(255) NOT NULL,
  `stat_icon` varchar(100) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `homepage_stats`
--

INSERT INTO `homepage_stats` (`id`, `stat_number`, `stat_label`, `stat_icon`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '150', 'Lüks Oda', 'fa-bed', 1, 0, '2025-08-13 06:36:41', '2025-10-21 13:43:51'),
(2, '2500', 'Mutlu Misafir', 'fa-smile', 2, 1, '2025-08-13 06:36:41', '2025-10-20 14:44:31'),
(3, '15', 'Yıllık Deneyim', 'fa-calendar', 3, 1, '2025-08-13 06:36:41', '2025-10-21 13:43:57'),
(4, '24', 'Saat Hizmet', 'fa-clock', 4, 1, '2025-08-13 06:36:41', '2025-10-21 13:44:00');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `homepage_stats_translations`
--

CREATE TABLE `homepage_stats_translations` (
  `id` int(11) NOT NULL,
  `stat_id` int(11) NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `stat_label` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `homepage_stats_translations`
--

INSERT INTO `homepage_stats_translations` (`id`, `stat_id`, `language_code`, `stat_label`) VALUES
(1, 1, 'tr', 'Lüks Oda'),
(2, 2, 'tr', 'Mutlu Misafir'),
(3, 3, 'tr', 'Yıllık Deneyim'),
(4, 4, 'tr', 'Saat Hizmet');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `country_code` varchar(10) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `type` enum('contact','event','service') NOT NULL,
  `source_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `inquiries`
--

INSERT INTO `inquiries` (`id`, `name`, `email`, `country_code`, `phone`, `subject`, `message`, `type`, `source_id`, `is_read`, `created_at`) VALUES
(41, 'Shanice Laffer', 'domains@domainindexer.pro', '+90', '3791168190', 'otelbilisim.site', 'Hello,\r\n\r\nHave your otelbilisim.site website indexed in Google Search Index for it  to appear in Web Search Results.\r\n\r\nRegister otelbilisim.site at https://searchregister.net', 'contact', NULL, 0, '2025-10-25 19:33:13'),
(42, 'Richelle Baile', 'domain@webindexing.pro', '+90', '351932652', 'otelbilisim.site', 'Hello,\r\n\r\nFor otelbilisim.site website to be displayed in Search Results, it needs to be indexed by Google Search Index.\r\n\r\nRegister otelbilisim.site at https://searchregister.info', 'contact', NULL, 0, '2025-10-26 19:39:43'),
(43, 'Aracely Rubbo', 'join@seoreglster.pro', '+90', '7715178961', 'otelbilisim.site', 'Hello,\r\n\r\nRegister your otelbilisim.site website to SEODIRECTORY to get a better ranking in Web Searches.\r\n\r\nFree one month trial:\r\n\r\n https://seodir.pro', 'contact', NULL, 0, '2025-10-27 18:49:11');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `languages`
--

CREATE TABLE `languages` (
  `id` int(11) NOT NULL,
  `code` varchar(5) NOT NULL,
  `name` varchar(50) NOT NULL,
  `native_name` varchar(50) NOT NULL,
  `flag` varchar(10) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `display_order` int(11) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `languages`
--

INSERT INTO `languages` (`id`, `code`, `name`, `native_name`, `flag`, `is_active`, `is_default`, `display_order`, `sort_order`) VALUES
(1, 'tr', 'Turkish', 'Türkçe', '🇹🇷', 1, 1, 1, 1),
(2, 'en', 'English', 'English', '🇬🇧', 0, 0, 2, 2),
(3, 'de', 'German', 'Deutsch', '🇩🇪', 0, 0, 3, 3),
(4, 'ru', 'Russian', 'Русский', '🇷🇺', 0, 0, 4, 4),
(5, 'ar', 'Arabic', 'العربية', '🇸🇦', 0, 0, 5, 5),
(11, 'it', 'Italiano', 'Italiano', '🇮🇹', 0, 0, 6, 6),
(12, 'fr', 'Français', 'Français', '🇫🇷', 0, 0, 7, 7);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL COMMENT 'örn: iletisim, rezervasyon',
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL COMMENT 'Bildirimin ilgili olduğu sayfanın linki',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `message`, `link`, `is_read`, `created_at`) VALUES
(1, 'iletisim', '\'s\' kişisinden yeni bir iletişim mesajı var.', 'contact_messages.php', 0, '2025-07-24 08:20:18'),
(2, 'iletisim', '\'aydın dıvarcı\' kişisinden yeni bir iletişim mesajı var.', 'contact_messages.php', 0, '2025-07-24 08:20:27');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `pages`
--

CREATE TABLE `pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `slug` varchar(100) NOT NULL COMMENT 'URLde görünecek kısım (örn: hakkimizda)',
  `template` varchar(50) NOT NULL DEFAULT 'default.php',
  `is_published` tinyint(1) DEFAULT 1,
  `is_in_menu` tinyint(1) NOT NULL DEFAULT 1,
  `menu_order` int(11) NOT NULL DEFAULT 99,
  `background_type` enum('color','image','none') NOT NULL DEFAULT 'none',
  `background_value` varchar(255) DEFAULT NULL,
  `page_type` varchar(50) NOT NULL DEFAULT 'standard',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `pages`
--

INSERT INTO `pages` (`id`, `sort_order`, `slug`, `template`, `is_published`, `is_in_menu`, `menu_order`, `background_type`, `background_value`, `page_type`, `created_at`) VALUES
(11, 3, 'hizmetler', 'default.php', 0, 1, 99, 'none', '', 'standard', '2025-07-04 23:48:21'),
(12, 4, 'etkinlikler', 'default.php', 0, 1, 99, 'color', '#000000', 'standard', '2025-07-04 23:52:28'),
(13, 2, 'galeri', 'gallery.php', 1, 1, 99, 'none', '', 'standard', '2025-07-05 07:43:30'),
(41, 0, 'hakkimizda', 'default.php', 1, 1, 99, 'none', '', 'standard', '2025-10-09 08:03:04'),
(44, 5, 'iletisim', 'default.php', 1, 1, 99, 'none', '', 'standard', '2025-10-09 08:16:01');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `page_translations`
--

CREATE TABLE `page_translations` (
  `id` int(10) UNSIGNED NOT NULL,
  `page_id` int(10) UNSIGNED NOT NULL,
  `language_code` varchar(5) NOT NULL COMMENT 'örn: tr, en',
  `title` varchar(255) NOT NULL,
  `content` mediumtext DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `page_translations`
--

INSERT INTO `page_translations` (`id`, `page_id`, `language_code`, `title`, `content`, `meta_title`, `meta_description`, `meta_keywords`) VALUES
(9, 11, 'tr', 'hizmetler', '<!-- Main Header -->\r\n<div style=\"background: linear-gradient(135deg, #2a5298, #1e3c72); color: white; padding: 30px; text-align: center; margin-bottom: 20px; border-radius: 10px;\">\r\n<h1 style=\"margin: 0; font-size: 2.5em; color: white;\">🏨 Hotel Marina City Services</h1>\r\n<p style=\"margin: 10px 0 0 0; font-size: 1.3em; opacity: 0.9;\">Complete Hospitality Solutions in Istanbul</p>\r\n</div>\r\n<h2 style=\"color: #2a5298; text-align: center; font-size: 2em; margin: 30px 0;\">Our Premium Services</h2>\r\n<!-- Accommodation Services -->\r\n<div style=\"background-color: #f0f8ff; border: 3px solid #2a5298; padding: 25px; margin: 20px 0; border-radius: 10px;\">\r\n<h3 style=\"color: #2a5298; margin-top: 0; font-size: 1.5em;\">🛏️ Accommodation &amp; Room Services</h3>\r\n<p style=\"font-size: 1.1em; line-height: 1.7; margin-bottom: 15px;\">Experience comfort and luxury in our meticulously designed rooms, equipped with modern amenities to ensure your perfect stay in Istanbul.</p>\r\n<div style=\"background-color: #f8f9fa; border-left: 4px solid #2a5298; padding: 20px; margin: 15px 0;\">\r\n<h4 style=\"color: #2a5298; margin-top: 0;\">Room Features &amp; Amenities:</h4>\r\n<ul style=\"font-size: 1.1em; line-height: 1.8; margin: 10px 0; padding-left: 20px;\">\r\n<li><strong>🛏️ Premium Bedding</strong> - High-quality mattresses and luxury linens</li>\r\n<li><strong>❄️ Climate Control</strong> - Individual air conditioning systems</li>\r\n<li><strong>📺 Entertainment</strong> - 32\" LED TV with satellite channels</li>\r\n<li><strong>🍷 Minibar</strong> - Fully stocked with beverages and snacks</li>\r\n<li><strong>☕ Tea &amp; Coffee Station</strong> - Complimentary hot beverages</li>\r\n<li><strong>🔒 Electronic Safe</strong> - Secure storage for valuables</li>\r\n<li><strong>🚿 Premium Bathroom</strong> - Rain shower and luxury toiletries</li>\r\n</ul>\r\n</div>\r\n</div>\r\n<!-- 24/7 Services -->\r\n<div style=\"background: white; border: 2px solid #e0e0e0; padding: 25px; margin: 20px 0; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);\">\r\n<h3 style=\"color: #2a5298; margin-top: 0; font-size: 1.5em;\">🕒 24/7 Services</h3>\r\n<p style=\"font-size: 1.1em; line-height: 1.7; margin-bottom: 15px;\">Our dedicated staff ensures round-the-clock service to meet all your needs, any time of day or night.</p>\r\n<table style=\"width: 100%; border-collapse: collapse; margin-top: 15px;\">\r\n<tbody>\r\n<tr>\r\n<td style=\"background: white; padding: 15px; border: 1px solid #ddd; width: 50%; border-radius: 5px;\">\r\n<h4 style=\"color: #2a5298; margin: 0 0 8px 0;\">🏛️ Front Desk Services</h4>\r\n<ul style=\"margin: 5px 0; padding-left: 15px; font-size: 1em;\">\r\n<li>Check-in/Check-out assistance</li>\r\n<li>Local area information</li>\r\n<li>Tour booking services</li>\r\n<li>Currency exchange</li>\r\n</ul>\r\n</td>\r\n<td style=\"background: white; padding: 15px; border: 1px solid #ddd; width: 50%; border-radius: 5px;\">\r\n<h4 style=\"color: #2a5298; margin: 0 0 8px 0;\">🍽️ Room Service</h4>\r\n<ul style=\"margin: 5px 0; padding-left: 15px; font-size: 1em;\">\r\n<li>24-hour dining service</li>\r\n<li>Continental breakfast</li>\r\n<li>Late-night snack menu</li>\r\n<li>Special dietary options</li>\r\n</ul>\r\n</td>\r\n</tr>\r\n<tr>\r\n<td style=\"background: white; padding: 15px; border: 1px solid #ddd; border-radius: 5px;\">\r\n<h4 style=\"color: #2a5298; margin: 0 0 8px 0;\">🛡️ Security Services</h4>\r\n<ul style=\"margin: 5px 0; padding-left: 15px; font-size: 1em;\">\r\n<li>24/7 security personnel</li>\r\n<li>CCTV monitoring</li>\r\n<li>Secure key card access</li>\r\n<li>Emergency assistance</li>\r\n</ul>\r\n</td>\r\n<td style=\"background: white; padding: 15px; border: 1px solid #ddd; border-radius: 5px;\">\r\n<h4 style=\"color: #2a5298; margin: 0 0 8px 0;\">🧹 Housekeeping</h4>\r\n<ul style=\"margin: 5px 0; padding-left: 15px; font-size: 1em;\">\r\n<li>Daily room cleaning</li>\r\n<li>Fresh towel service</li>\r\n<li>Laundry &amp; dry cleaning</li>\r\n<li>Turndown service</li>\r\n</ul>\r\n</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n</div>\r\n<!-- Business Services -->\r\n<div style=\"background-color: #e8f4fd; border: 2px solid #2a5298; padding: 25px; margin: 20px 0; border-radius: 10px;\">\r\n<h3 style=\"color: #2a5298; margin-top: 0; font-size: 1.5em;\">💼 Business Services</h3>\r\n<p style=\"font-size: 1.2em; line-height: 1.7; margin-bottom: 20px;\">Professional services designed for business travelers and corporate guests visiting Istanbul.</p>\r\n<div style=\"background-color: #f8f9fa; border-left: 4px solid #2a5298; padding: 20px; margin: 15px 0;\">\r\n<h4 style=\"color: #2a5298; margin-top: 0;\">Corporate Facilities:</h4>\r\n<ul style=\"font-size: 1.1em; line-height: 1.8; margin: 10px 0; padding-left: 20px;\">\r\n<li><strong>📡 High-Speed Internet</strong> - Complimentary WiFi throughout the hotel</li>\r\n<li><strong>💻 Business Center</strong> - Computer and printing services</li>\r\n<li><strong>📄 Document Services</strong> - Printing, copying, and fax facilities</li>\r\n<li><strong>📞 Conference Calls</strong> - Meeting room with AV equipment</li>\r\n<li><strong>📧 Secretary Services</strong> - Message handling and correspondence</li>\r\n<li><strong>🚗 Airport Transfer</strong> - Professional transportation service</li>\r\n</ul>\r\n</div>\r\n</div>\r\n<!-- Transportation Services -->\r\n<div style=\"background: white; border: 2px solid #ddd; padding: 25px; margin: 20px 0; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);\">\r\n<h3 style=\"color: #2a5298; margin-top: 0; font-size: 1.5em;\">🚗 Transportation &amp; Location Services</h3>\r\n<p style=\"font-size: 1.1em; line-height: 1.7; margin-bottom: 15px;\">Navigate Istanbul with ease through our comprehensive transportation and location services.</p>\r\n<table style=\"width: 100%; margin: 20px 0; border-collapse: separate; border-spacing: 10px;\">\r\n<tbody>\r\n<tr>\r\n<td style=\"background: #2a5298; color: white; text-align: center; padding: 20px; border-radius: 8px; width: 33%;\">\r\n<h4 style=\"margin: 0; font-size: 1.2em; color: white;\">✈️ Airport Service</h4>\r\n<p style=\"margin: 8px 0 0 0; font-size: 1em;\">Private transfers available</p>\r\n<p style=\"margin: 5px 0 0 0; font-size: 0.9em; opacity: 0.9;\">Book in advance</p>\r\n</td>\r\n<td style=\"background: #2a5298; color: white; text-align: center; padding: 20px; border-radius: 8px; width: 33%;\">\r\n<h4 style=\"margin: 0; font-size: 1.2em; color: white;\">🚇 Metro Access</h4>\r\n<p style=\"margin: 8px 0 0 0; font-size: 1em;\">2 minutes to station</p>\r\n<p style=\"margin: 5px 0 0 0; font-size: 0.9em; opacity: 0.9;\">Direct airport line</p>\r\n</td>\r\n<td style=\"background: #2a5298; color: white; text-align: center; padding: 20px; border-radius: 8px; width: 33%;\">\r\n<h4 style=\"margin: 0; font-size: 1.2em; color: white;\">🚕 Taxi Service</h4>\r\n<p style=\"margin: 8px 0 0 0; font-size: 1em;\">24/7 availability</p>\r\n<p style=\"margin: 5px 0 0 0; font-size: 0.9em; opacity: 0.9;\">Front desk assistance</p>\r\n</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<div style=\"background-color: #f8f9fa; border-left: 4px solid #2a5298; padding: 20px; margin: 15px 0;\">\r\n<h4 style=\"color: #2a5298; margin-top: 0;\">Parking &amp; Vehicle Services:</h4>\r\n<ul style=\"font-size: 1.1em; line-height: 1.8; margin: 10px 0; padding-left: 20px;\">\r\n<li><strong>🅿️ Secure Parking</strong> - Covered parking available (additional fee)</li>\r\n<li><strong>🚗 Car Rental</strong> - Assistance with vehicle rental services</li>\r\n<li><strong>🗺️ Route Planning</strong> - Directions and traffic advice</li>\r\n<li><strong>🚙 Valet Service</strong> - Professional parking assistance</li>\r\n</ul>\r\n</div>\r\n</div>\r\n<!-- Concierge Services -->\r\n<div style=\"background-color: #f0f8ff; border: 3px solid #2a5298; padding: 25px; margin: 20px 0; border-radius: 10px;\">\r\n<h3 style=\"color: #2a5298; margin-top: 0; font-size: 1.5em;\">🎯 Concierge &amp; Guest Services</h3>\r\n<p style=\"font-size: 1.1em; line-height: 1.7; margin-bottom: 15px;\">Let our experienced concierge team help you discover the best of Istanbul and make your stay memorable.</p>\r\n<table style=\"width: 100%; border-collapse: collapse; margin-top: 15px;\">\r\n<tbody>\r\n<tr>\r\n<td style=\"padding: 15px; border: 1px solid #ddd; background: #f8f9fa; font-weight: bold; color: #2a5298; width: 35%;\">🗺️ City Tours</td>\r\n<td style=\"padding: 15px; border: 1px solid #ddd;\">Guided tours to Sultanahmet, Bosphorus, Grand Bazaar, and other attractions</td>\r\n</tr>\r\n<tr>\r\n<td style=\"padding: 15px; border: 1px solid #ddd; background: #f8f9fa; font-weight: bold; color: #2a5298;\">🎭 Entertainment</td>\r\n<td style=\"padding: 15px; border: 1px solid #ddd;\">Theater tickets, cultural events, and nightlife recommendations</td>\r\n</tr>\r\n<tr>\r\n<td style=\"padding: 15px; border: 1px solid #ddd; background: #f8f9fa; font-weight: bold; color: #2a5298;\">🍽️ Dining Reservations</td>\r\n<td style=\"padding: 15px; border: 1px solid #ddd;\">Restaurant bookings at finest Istanbul establishments</td>\r\n</tr>\r\n<tr>\r\n<td style=\"padding: 15px; border: 1px solid #ddd; background: #f8f9fa; font-weight: bold; color: #2a5298;\">🛍️ Shopping Assistance</td>\r\n<td style=\"padding: 15px; border: 1px solid #ddd;\">Personal shopping guide and luxury brand recommendations</td>\r\n</tr>\r\n<tr>\r\n<td style=\"padding: 15px; border: 1px solid #ddd; background: #f8f9fa; font-weight: bold; color: #2a5298;\">🎪 Special Events</td>\r\n<td style=\"padding: 15px; border: 1px solid #ddd;\">Wedding planning, corporate events, and private celebrations</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n</div>\r\n<!-- Health & Wellness -->\r\n<div style=\"background: white; border: 2px solid #e0e0e0; padding: 25px; margin: 20px 0; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);\">\r\n<h3 style=\"color: #2a5298; margin-top: 0; font-size: 1.5em;\">💆 Health &amp; Wellness Services</h3>\r\n<p style=\"font-size: 1.1em; line-height: 1.7; margin-bottom: 15px;\">Relax and rejuvenate with our wellness services designed to enhance your Istanbul experience.</p>\r\n<div style=\"background-color: #f8f9fa; border-left: 4px solid #2a5298; padding: 20px; margin: 15px 0;\">\r\n<h4 style=\"color: #2a5298; margin-top: 0;\">Wellness Facilities:</h4>\r\n<ul style=\"font-size: 1.1em; line-height: 1.8; margin: 10px 0; padding-left: 20px;\">\r\n<li><strong>💊 Medical Assistance</strong> - 24/7 medical support and pharmacy information</li>\r\n<li><strong>🏃 Fitness Guidance</strong> - Nearby gym and fitness center recommendations</li>\r\n<li><strong>🧘 Wellness Programs</strong> - Yoga and meditation session arrangements</li>\r\n<li><strong>💆 Spa Services</strong> - Traditional Turkish bath and massage bookings</li>\r\n<li><strong>🍃 Health Consultation</strong> - Dietary and wellness advice</li>\r\n</ul>\r\n</div>\r\n</div>\r\n<!-- Special Services -->\r\n<div style=\"background-color: #e8f4fd; border: 2px solid #2a5298; padding: 25px; margin: 20px 0; border-radius: 10px;\">\r\n<h3 style=\"color: #2a5298; margin-top: 0; font-size: 1.5em;\">⭐ Special &amp; Premium Services</h3>\r\n<p style=\"font-size: 1.2em; line-height: 1.7; margin-bottom: 20px;\">Exclusive services for guests seeking personalized experiences and luxury amenities.</p>\r\n<table style=\"width: 100%; margin: 20px 0; border-collapse: separate; border-spacing: 10px;\">\r\n<tbody>\r\n<tr>\r\n<td style=\"background: #ffc107; color: #000; text-align: center; padding: 20px; border-radius: 8px; width: 50%;\">\r\n<h4 style=\"margin: 0; font-size: 1.2em; color: #000;\">👑 VIP Services</h4>\r\n<p style=\"margin: 8px 0 0 0; font-size: 1em;\">Premium room upgrades</p>\r\n<p style=\"margin: 5px 0 0 0; font-size: 0.9em;\">Priority check-in/out</p>\r\n</td>\r\n<td style=\"background: #ffc107; color: #000; text-align: center; padding: 20px; border-radius: 8px; width: 50%;\">\r\n<h4 style=\"margin: 0; font-size: 1.2em; color: #000;\">🎁 Special Occasions</h4>\r\n<p style=\"margin: 8px 0 0 0; font-size: 1em;\">Birthday celebrations</p>\r\n<p style=\"margin: 5px 0 0 0; font-size: 0.9em;\">Anniversary packages</p>\r\n</td>\r\n</tr>\r\n</tbody>\r\n</table>\r\n<div style=\"background-color: #f8f9fa; border-left: 4px solid #2a5298; padding: 20px; margin: 15px 0;\">\r\n<h4 style=\"color: #2a5298; margin-top: 0;\">Premium Amenities:</h4>\r\n<ul style=\"font-size: 1.1em; line-height: 1.8; margin: 10px 0; padding-left: 20px;\">\r\n<li><strong>🌹 Welcome Amenities</strong> - Fresh flowers and welcome gifts</li>\r\n<li><strong>🍾 Celebration Packages</strong> - Champagne and special decorations</li>\r\n<li><strong>📸 Photography Services</strong> - Professional photo sessions</li>\r\n<li><strong>🚁 Helicopter Tours</strong> - Exclusive Istanbul aerial tours</li>\r\n<li><strong>⛵ Bosphorus Cruises</strong> - Private yacht charter services</li>\r\n</ul>\r\n</div>\r\n</div>\r\n<!-- Service Hours & Contact -->\r\n<div style=\"background: #fff3cd; border: 2px solid #ffc107; padding: 25px; margin: 30px 0; text-align: center; border-radius: 10px;\">\r\n<h3 style=\"color: #856404; margin-top: 0; font-size: 1.4em;\">⏰ Service Availability</h3>\r\n<p style=\"font-size: 1.2em; color: #856404; line-height: 1.6; margin: 15px 0;\"><strong>24/7 Services:</strong> Front Desk, Security, Room Service<br><strong>Business Hours (9 AM - 6 PM):</strong> Concierge, Business Center<br><strong>On Request:</strong> Special Services, Tours, Transportation</p>\r\n</div>\r\n<!-- Call to Action -->\r\n<div style=\"background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; padding: 30px; text-align: center; border-radius: 10px; margin: 30px 0;\">\r\n<h2 style=\"margin: 0 0 15px 0; font-size: 2em; color: white;\">📞 Experience Our Services</h2>\r\n<p style=\"font-size: 1.2em; margin: 15px 0; color: white;\">Contact our team to learn more about our comprehensive services</p>\r\n<div style=\"margin-top: 25px;\"><a style=\"display: inline-block; background: white; color: #2a5298; padding: 15px 30px; text-decoration: none; border-radius: 25px; font-weight: bold; font-size: 1.1em; margin: 5px;\" href=\"#\">🏨 Book Now</a> <a style=\"display: inline-block; background: #ffc107; color: #000; padding: 15px 30px; text-decoration: none; border-radius: 25px; font-weight: bold; font-size: 1.1em; margin: 5px;\" href=\"#\">📞 Call Us</a></div>\r\n</div>', NULL, NULL, NULL),
(10, 12, 'tr', 'AKTİVİTE', '', NULL, NULL, NULL),
(11, 13, 'tr', 'galeri', '<p>testgıblnklşml&ouml;&ccedil;i.,<br><br></p>', NULL, NULL, NULL),
(29, 13, 'en', 'testt', '<p>test</p>', NULL, NULL, NULL),
(32, 41, 'tr', 'hakkimizda', '<!-- Hero Section -->\r\n<div class=\"hero-image\">\r\n<div class=\"text-center\">\r\n<h1 class=\"text-4xl md:text-5xl font-bold\">Hotel &Ouml;nc&uuml; ile İstanbul&rsquo;un Kalbinde Konfor</h1>\r\n<a class=\"cta-button inline-block mt-6 bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg\" href=\"../rezervasyon\">Şimdi Rezervasyon Yap</a></div>\r\n</div>\r\n<!-- About Section -->\r\n<div class=\"container mx-auto px-4 py-12\">\r\n<div class=\"text-center mb-12\">\r\n<h2 class=\"text-3xl font-semibold text-gray-800\">Hakkımızda</h2>\r\n<div class=\"w-20 h-1 bg-blue-600 mx-auto mt-4\">&nbsp;</div>\r\n</div>\r\n<div class=\"grid grid-cols-1 md:grid-cols-2 gap-8\">\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h3 class=\"text-xl font-semibold text-gray-800 mb-2\">İstanbul&rsquo;un Tarihi Merkezinde</h3>\r\n<p class=\"text-gray-600\">Hotel &Ouml;nc&uuml;, İstanbul&rsquo;un tarihi ve k&uuml;lt&uuml;rel merkezi Fatih&rsquo;te yer alır. Sultanahmet, Kapalı&ccedil;arşı ve Ayasofya gibi turistik noktalara yakın konumumuz, metro ve tramvay hatlarına kolay erişimle birleştiğinde, şehri keşfetmek i&ccedil;in ideal bir konaklama sunar.</p>\r\n</div>\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h3 class=\"text-xl font-semibold text-gray-800 mb-2\">Modern Konfor ve Misafirperverlik</h3>\r\n<p class=\"text-gray-600\">Modern tasarımlı odalarımız, y&uuml;ksek standartlı hizmet anlayışımız ve profesyonel ekibimizle, T&uuml;rk misafirperverliğini en iyi şekilde yaşatıyoruz. Hotel &Ouml;nc&uuml;&rsquo;de konforunuz ve memnuniyetiniz her zaman &ouml;nceliğimizdir.</p>\r\n</div>\r\n</div>\r\n<div class=\"text-center mt-12\">\r\n<h3 class=\"text-2xl font-semibold text-gray-800 mb-4\">Neden Hotel &Ouml;nc&uuml;?</h3>\r\n<p class=\"text-gray-600 max-w-3xl mx-auto\">Hotel &Ouml;nc&uuml;, İstanbul&rsquo;un tarihi dokusunu modern konforla birleştirerek unutulmaz bir konaklama deneyimi sunar. Merkezi konumumuz, metro ve tramvay hatlarına yakınlığımız, temiz ve g&uuml;venli odalarımızla hem yerli hem de yabancı misafirlerimiz i&ccedil;in ideal bir se&ccedil;imdir. İstanbul&rsquo;un tarihini ve k&uuml;lt&uuml;r&uuml;n&uuml; keşfederken evinizde gibi hissedeceksiniz.</p>\r\n<a class=\"cta-button inline-block mt-6 bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg\" href=\"../rezervasyon\">Hemen Yer Ayırt</a></div>\r\n<!-- Room Descriptions Section -->\r\n<div class=\"mt-12\">\r\n<h3 class=\"text-2xl font-semibold text-gray-800 text-center mb-6\">Odalarımız</h3>\r\n<div class=\"grid grid-cols-1 md:grid-cols-3 gap-8\">\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h4 class=\"text-lg font-semibold text-gray-800 mb-2\">Family Oda</h4>\r\n<p class=\"text-gray-600\">40 m&sup2; genişliğindeki aile odalarımız, geniş aileler ve grup seyahatleri i&ccedil;in tasarlanmıştır. Bir king-size yatak ve ek tek kişilik yataklar, y&uuml;ksek hızlı Wi-Fi, minibar, &ccedil;ay/kahve seti, LCD TV, klima ve geniş bir banyo ile donatılmıştır. &Ccedil;ocuklu aileler i&ccedil;in bebek yatağı se&ccedil;eneği mevcuttur.</p>\r\n</div>\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h4 class=\"text-lg font-semibold text-gray-800 mb-2\">Double Oda</h4>\r\n<p class=\"text-gray-600\">25 m&sup2;&rsquo;lik double odalarımız, &ccedil;iftler i&ccedil;in ideal bir konfor sunar. King-size yatak, y&uuml;ksek hızlı Wi-Fi, minibar, LCD TV, klima, &ccedil;alışma masası ve modern banyo olanakları ile donatılmıştır. Sade ve şık tasarımıyla romantik bir konaklama sağlar.</p>\r\n</div>\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h4 class=\"text-lg font-semibold text-gray-800 mb-2\">Twin Oda</h4>\r\n<p class=\"text-gray-600\">25 m&sup2;&rsquo;lik twin odalarımız, iki ayrı tek kişilik yatakla donatılmıştır. Y&uuml;ksek hızlı Wi-Fi, minibar, LCD TV, klima, &ccedil;alışma masası ve &ouml;zel banyo ile iş veya tatil ama&ccedil;lı seyahat edenler i&ccedil;in uygundur. Modern ve ferah bir atmosfer sunar.</p>\r\n</div>\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h4 class=\"text-lg font-semibold text-gray-800 mb-2\">Triple Oda</h4>\r\n<p class=\"text-gray-600\">30 m&sup2;&rsquo;lik triple odalarımız, &uuml;&ccedil; kişilik konaklamalar i&ccedil;in idealdir. &Uuml;&ccedil; tek kişilik yatak veya bir king-size yatak ile ek bir yatak se&ccedil;eneği, y&uuml;ksek hızlı Wi-Fi, minibar, LCD TV, klima ve geniş banyo ile donatılmıştır. Grup seyahatleri i&ccedil;in konforlu bir se&ccedil;im.</p>\r\n</div>\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h4 class=\"text-lg font-semibold text-gray-800 mb-2\">Balkonlu Double Oda</h4>\r\n<p class=\"text-gray-600\">28 m&sup2;&rsquo;lik balkonlu double odalarımız, &ouml;zel bir balkon ile İstanbul&rsquo;un şehir manzarasını sunar. King-size yatak, y&uuml;ksek hızlı Wi-Fi, minibar, &ccedil;ay/kahve seti, LCD TV, klima ve l&uuml;ks banyo ile donatılmıştır. &Ccedil;iftler i&ccedil;in romantik ve keyifli bir deneyim.</p>\r\n</div>\r\n</div>\r\n</div>\r\n<!-- Amenities Section -->\r\n<div class=\"mt-12\">\r\n<h3 class=\"text-2xl font-semibold text-gray-800 text-center mb-6\">Otel Olanaklarımız</h3>\r\n<div class=\"grid grid-cols-1 md:grid-cols-3 gap-8\">\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h4 class=\"text-lg font-semibold text-gray-800 mb-2\">&Uuml;cretsiz Wi-Fi ve Teknoloji</h4>\r\n<p class=\"text-gray-600\">T&uuml;m odalarımızda ve ortak alanlarda y&uuml;ksek hızlı &uuml;cretsiz Wi-Fi erişimi sunuyoruz. Ayrıca, her odada d&uuml;z ekran LED TV, uluslararası kanallar ve g&uuml;venli şarj istasyonları ile konforlu bir dijital deneyim yaşayın.</p>\r\n</div>\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h4 class=\"text-lg font-semibold text-gray-800 mb-2\">24 Saat Resepsiyon ve Hizmetler</h4>\r\n<p class=\"text-gray-600\">7/24 a&ccedil;ık resepsiyonumuz ile her t&uuml;rl&uuml; ihtiyacınıza anında yanıt veriyoruz. &Ccedil;amaşırhane hizmeti, bagaj saklama, havaalanı transferi ve tur rezervasyonları gibi ek hizmetlerle konaklamanızı kolaylaştırıyoruz.</p>\r\n</div>\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h4 class=\"text-lg font-semibold text-gray-800 mb-2\">Sabah Kahvaltısı ve Restoran</h4>\r\n<p class=\"text-gray-600\">Geleneksel T&uuml;rk kahvaltısı ile g&uuml;ne başlayın. Otelimizin restoranında taze ve lezzetli se&ccedil;enekler sunulur. Vejetaryen, vegan ve glutensiz se&ccedil;enekler de mevcuttur, her damak tadına hitap ediyoruz.</p>\r\n</div>\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h4 class=\"text-lg font-semibold text-gray-800 mb-2\">Klima ve Konforlu Ortam</h4>\r\n<p class=\"text-gray-600\">T&uuml;m odalarımızda bireysel klima kontrol&uuml;, ses yalıtımlı pencereler ve ergonomik yataklar ile m&uuml;kemmel bir uyku kalitesi sağlarız. Temizlik ve hijyen standartlarımız en &uuml;st d&uuml;zeydedir.</p>\r\n</div>\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h4 class=\"text-lg font-semibold text-gray-800 mb-2\">Teras ve Dinlenme Alanı</h4>\r\n<p class=\"text-gray-600\">Otelimizin terasında İstanbul&rsquo;un eşsiz manzarasını izleyerek rahatlayabilirsiniz. G&uuml;n&uuml;n yorgunluğunu atabileceğiniz huzurlu bir alan sunuyoruz.</p>\r\n</div>\r\n<div class=\"card bg-white rounded-lg shadow-lg p-6\">\r\n<h4 class=\"text-lg font-semibold text-gray-800 mb-2\">G&uuml;venlik ve Erişilebilirlik</h4>\r\n<p class=\"text-gray-600\">24 saat CCTV g&uuml;venlik kamerası, yangın alarmı ve engelli dostu odalar ile g&uuml;venli bir konaklama sunuyoruz. Asans&ouml;rl&uuml; erişim ve geniş koridorlar, herkes i&ccedil;in konforlu bir deneyim sağlar.</p>\r\n</div>\r\n</div>\r\n<div class=\"mt-6\">\r\n<h4 class=\"text-xl font-semibold text-gray-800 text-center mb-4\">Zengin Kahvaltı Men&uuml;m&uuml;z</h4>\r\n<p class=\"text-gray-600 text-center max-w-3xl mx-auto mb-4\">Hotel &Ouml;nc&uuml;&rsquo;n&uuml;n a&ccedil;ık b&uuml;fe kahvaltısı, T&uuml;rk mutfağının en g&uuml;zel tatlarını ve uluslararası lezzetleri bir araya getiriyor. Taze ve yerel &uuml;r&uuml;nlerle hazırlanan kahvaltımız, her damak tadına hitap edecek şekilde &ouml;zenle tasarlanmıştır.</p>\r\n<div class=\"max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-6\">\r\n<ul class=\"menu-list text-gray-600\">\r\n<li><strong>Peynir &Ccedil;eşitleri:</strong> Ezine beyaz peyniri, taze kaşar, tulum peyniri, otlu peynir ve labne gibi y&ouml;resel lezzetler, taze ve organik olarak sunulur.</li>\r\n<li><strong>Zeytin &Ccedil;eşitleri:</strong> Ege b&ouml;lgesinden gelen naturel siyah ve yeşil zeytinler, &ouml;zel zeytinyağlı soslar ve baharatlarla zenginleştirilmiştir.</li>\r\n<li><strong>Taze Ekmek ve Hamur İşleri:</strong> Geleneksel T&uuml;rk simidi, taze pişmiş k&ouml;y ekmeği, poğa&ccedil;a, a&ccedil;ma ve kruvasan, her sabah fırından yeni &ccedil;ıkar.</li>\r\n<li><strong>Re&ccedil;eller ve Bal:</strong> Ev yapımı &ccedil;ilek, kayısı, vişne, portakal re&ccedil;elleri ve organik &ccedil;i&ccedil;ek balı, doğal tatlarla kahvaltınızı tatlandırır.</li>\r\n<li><strong>Sıcak Lezzetler:</strong> Taze hazırlanmış menemen, sucuklu veya pastırmalı yumurta, sigara b&ouml;reği, peynirli su b&ouml;reği ve patates kızartması.</li>\r\n<li><strong>Soğuk Tabaklar:</strong> Taze domates, salatalık, roka, nane, taze nane ve mevsim yeşillikleri ile zenginleştirilmiş salata tabağı.</li>\r\n<li><strong>İ&ccedil;ecekler:</strong> Taze sıkılmış portakal, nar ve havu&ccedil; suyu, geleneksel T&uuml;rk &ccedil;ayı, filtre kahve, bitki &ccedil;ayları ve s&uuml;t se&ccedil;enekleri.</li>\r\n<li><strong>&Ouml;zel Diyet Se&ccedil;enekleri:</strong> Glutensiz ekmek ve tatlılar, vegan peynir ve yoğurt, laktozsuz s&uuml;t, şekersiz re&ccedil;eller ve diyet m&ouml;n&uuml;ler.</li>\r\n<li><strong>Tatlılar ve Hafif Se&ccedil;enekler:</strong> Taze mevsim meyveleri, meyve salatası, tahin-pekmez, fındık ezmesi ve g&uuml;nl&uuml;k ev yapımı tatlılar (&ouml;r. s&uuml;tla&ccedil;, muhallebi).</li>\r\n<li><strong>Uluslararası Se&ccedil;enekler:</strong> Mısır gevreği &ccedil;eşitleri, granola, yoğurt, kuru meyveler ve fındık karışımları ile dengeli bir kahvaltı.</li>\r\n</ul>\r\n<p class=\"text-gray-600 mt-4\">Kahvaltımız her sabah 07:00-10:00 saatleri arasında otelimizin restoranında a&ccedil;ık b&uuml;fe olarak servis edilmektedir. &Ouml;zel diyet taleplerinizi rezervasyon sırasında bildirerek size &ouml;zel bir kahvaltı deneyimi yaşayabilirsiniz!</p>\r\n</div>\r\n<div class=\"text-center mt-6\"><a class=\"cta-button inline-block bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg\" href=\"../restoran\">Restoranımızı Keşfet</a></div>\r\n</div>\r\n</div>\r\n<!-- Location Proximity Section -->\r\n<div class=\"mt-12\">\r\n<h3 class=\"text-2xl font-semibold text-gray-800 text-center mb-6\">Turistik Noktalara Yakınlık ve Ulaşım</h3>\r\n<ul class=\"location-list max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-6\">\r\n<li class=\"flex justify-between\">Sultanahmet Camii Yaklaşık 2.5 km (10 dk ara&ccedil;la, 20 dk y&uuml;r&uuml;me, T1 Tramvay - Laleli durağından 2 durak)</li>\r\n<li class=\"flex justify-between\">Ayasofya Yaklaşık 2.7 km (10 dk ara&ccedil;la, 25 dk y&uuml;r&uuml;me, T1 Tramvay - Laleli durağından 2 durak)</li>\r\n<li class=\"flex justify-between\">Kapalı&ccedil;arşı Yaklaşık 1.8 km (8 dk ara&ccedil;la, 15 dk y&uuml;r&uuml;me, T1 Tramvay - Beyazıt durağına 1 durak)</li>\r\n<li class=\"flex justify-between\">Topkapı Sarayı Yaklaşık 3 km (12 dk ara&ccedil;la, 30 dk y&uuml;r&uuml;me, T1 Tramvay - Sultanahmet durağına 2 durak)</li>\r\n<li class=\"flex justify-between\">Yerebatan Sarnıcı Yaklaşık 2.6 km (10 dk ara&ccedil;la, 20 dk y&uuml;r&uuml;me, T1 Tramvay - Sultanahmet durağına 2 durak)</li>\r\n<li class=\"flex justify-between\">Aksaray Metro İstasyonu (M1A, M2) Yaklaşık 800 m (10 dk y&uuml;r&uuml;me, 3 dk ara&ccedil;la)</li>\r\n<li class=\"flex justify-between\">Laleli Tramvay Durağı (T1) Yaklaşık 500 m (5 dk y&uuml;r&uuml;me) test</li>\r\n</ul>\r\n<p class=\"text-gray-600 text-center mt-4\">Hotel &Ouml;nc&uuml;, T1 Tramvay hattına ve M1A/M2 metro hatlarına yakın konumuyla İstanbul&rsquo;un her noktasına kolayca ulaşmanızı sağlar.</p>\r\n<div class=\"text-center mt-6\"><a class=\"cta-button inline-block bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg\" href=\"../iletisim\">Bize Ulaşın&nbsp;&nbsp;</a></div>\r\n</div>\r\n</div>', NULL, NULL, NULL),
(43, 44, 'tr', 'İLETİŞİM', '<p>eqrwtegh</p>', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `role_key` varchar(50) NOT NULL COMMENT 'Kod içinde kullanılacak anahtar (örn: super_admin)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `role_key`) VALUES
(1, 'Süper Admin', 'super_admin');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `rooms`
--

CREATE TABLE `rooms` (
  `id` int(10) UNSIGNED NOT NULL,
  `room_type_id` int(10) UNSIGNED NOT NULL,
  `room_number` varchar(10) NOT NULL,
  `status` enum('available','occupied','blocked','maintenance') NOT NULL DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `rooms`
--

INSERT INTO `rooms` (`id`, `room_type_id`, `room_number`, `status`) VALUES
(24, 19, '108', 'available'),
(25, 20, '11111', 'available'),
(26, 21, '444', 'available');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `room_amenities`
--

CREATE TABLE `room_amenities` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT 'fa-check',
  `category` enum('basic','bathroom','entertainment','comfort','view','other') DEFAULT 'basic',
  `is_active` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Tablo döküm verisi `room_amenities`
--

INSERT INTO `room_amenities` (`id`, `name`, `icon`, `category`, `is_active`, `display_order`) VALUES
(1, 'Ücretsiz WiFi', 'fa-wifi', 'basic', 1, 1),
(2, 'Klima', 'fa-wind', 'comfort', 1, 2),
(3, 'TV', 'fa-tv', 'entertainment', 1, 3),
(4, 'Minibar', 'fa-glass-martini', 'comfort', 1, 4),
(5, 'Duş', 'fa-shower', 'bathroom', 1, 5),
(6, 'Küvet', 'fa-bath', 'bathroom', 1, 6),
(7, 'Saç Kurutma Makinesi', 'fa-wind', 'bathroom', 1, 7),
(8, 'Kasa', 'fa-lock', 'basic', 1, 8),
(9, 'Telefon', 'fa-phone', 'basic', 1, 9),
(10, 'Balkon', 'fa-tree', 'view', 1, 10),
(11, 'Deniz Manzarası', 'fa-water', 'view', 1, 11),
(12, 'Şehir Manzarası', 'fa-city', 'view', 1, 12),
(13, 'Kahve Makinesi', 'fa-coffee', 'comfort', 1, 13),
(14, 'Ütü', 'fa-tshirt', 'basic', 1, 14),
(15, 'Çalışma Masası', 'fa-desk', 'comfort', 1, 15),
(16, 'Ücretsiz WiFi', 'fa-wifi', 'basic', 1, 1),
(17, 'Klima', 'fa-wind', 'comfort', 1, 2),
(18, 'TV', 'fa-tv', 'entertainment', 1, 3),
(19, 'Minibar', 'fa-glass-martini', 'comfort', 1, 4),
(20, 'Duş', 'fa-shower', 'bathroom', 1, 5),
(21, 'Küvet', 'fa-bath', 'bathroom', 1, 6),
(22, 'Saç Kurutma Makinesi', 'fa-wind', 'bathroom', 1, 7),
(23, 'Kasa', 'fa-lock', 'basic', 1, 8),
(24, 'Telefon', 'fa-phone', 'basic', 1, 9),
(25, 'Balkon', 'fa-tree', 'view', 1, 10),
(26, 'Deniz Manzarası', 'fa-water', 'view', 1, 11),
(27, 'Şehir Manzarası', 'fa-city', 'view', 1, 12),
(28, 'Kahve Makinesi', 'fa-coffee', 'comfort', 1, 13),
(29, 'Ütü', 'fa-tshirt', 'basic', 1, 14),
(30, 'Çalışma Masası', 'fa-desk', 'comfort', 1, 15),
(31, 'Ücretsiz WiFi', 'fa-wifi', 'basic', 1, 1),
(32, 'Klima', 'fa-wind', 'comfort', 1, 2),
(33, 'TV', 'fa-tv', 'entertainment', 1, 3),
(34, 'Minibar', 'fa-glass-martini', 'comfort', 1, 4),
(35, 'Duş', 'fa-shower', 'bathroom', 1, 5),
(36, 'Küvet', 'fa-bath', 'bathroom', 1, 6),
(37, 'Saç Kurutma Makinesi', 'fa-wind', 'bathroom', 1, 7),
(38, 'Kasa', 'fa-lock', 'basic', 1, 8),
(39, 'Telefon', 'fa-phone', 'basic', 1, 9),
(40, 'Balkon', 'fa-tree', 'view', 1, 10),
(41, 'Deniz Manzarası', 'fa-water', 'view', 1, 11),
(42, 'Şehir Manzarası', 'fa-city', 'view', 1, 12),
(43, 'Kahve Makinesi', 'fa-coffee', 'comfort', 1, 13),
(44, 'Ütü', 'fa-tshirt', 'basic', 1, 14),
(45, 'Çalışma Masası', 'fa-desk', 'comfort', 1, 15);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `room_types`
--

CREATE TABLE `room_types` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT 'Oda',
  `description` text DEFAULT NULL,
  `base_price` decimal(10,2) NOT NULL COMMENT 'Gecelik taban fiyat',
  `currency` varchar(3) NOT NULL DEFAULT 'TRY',
  `featured_image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured_homepage` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Ana sayfada gösterilsin mi?',
  `homepage_display_order` int(11) NOT NULL DEFAULT 0 COMMENT 'Ana sayfadaki sıralama',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `capacity` tinyint(3) UNSIGNED NOT NULL COMMENT 'Maksimum kişi sayısı',
  `cancellation_policy_id` int(11) DEFAULT NULL,
  `min_stay` int(11) DEFAULT 1,
  `max_stay` int(11) DEFAULT NULL,
  `checkin_time` time DEFAULT '14:00:00',
  `checkout_time` time DEFAULT '12:00:00',
  `max_adults` int(11) DEFAULT 2,
  `max_children` int(11) DEFAULT 2,
  `bed_type` varchar(100) DEFAULT NULL,
  `room_size` int(11) DEFAULT NULL,
  `smoking_allowed` tinyint(1) DEFAULT 0,
  `pets_allowed` tinyint(1) DEFAULT 0,
  `breakfast_included` tinyint(1) DEFAULT 0,
  `breakfast_price` decimal(10,2) DEFAULT NULL,
  `tax_rate` decimal(5,2) DEFAULT 8.00,
  `extra_bed_price` decimal(10,2) DEFAULT NULL,
  `extra_bed_available` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `room_types`
--

INSERT INTO `room_types` (`id`, `name`, `description`, `base_price`, `currency`, `featured_image`, `is_active`, `is_featured_homepage`, `homepage_display_order`, `created_at`, `updated_at`, `capacity`, `cancellation_policy_id`, `min_stay`, `max_stay`, `checkin_time`, `checkout_time`, `max_adults`, `max_children`, `bed_type`, `room_size`, `smoking_allowed`, `pets_allowed`, `breakfast_included`, `breakfast_price`, `tax_rate`, `extra_bed_price`, `extra_bed_available`) VALUES
(19, 'Oda', NULL, 111.00, 'EUR', '1761132416_102.jpg', 1, 1, 2, '2025-10-22 09:13:48', '2025-10-30 10:50:05', 2, NULL, 1, NULL, '14:00:00', '12:00:00', 2, 2, NULL, NULL, 0, 0, 0, NULL, 8.00, NULL, 0),
(20, 'Oda', NULL, 80.00, 'EUR', '1761143574_image.jpg', 1, 1, 4, '2025-10-22 14:32:30', '2025-10-30 10:50:18', 3, NULL, 1, NULL, '14:00:00', '12:00:00', 2, 2, NULL, NULL, 0, 0, 0, NULL, 8.00, NULL, 0),
(21, 'Oda', NULL, 80.00, 'EUR', '', 1, 1, 3, '2025-10-24 09:00:06', '2025-10-30 10:49:06', 2, NULL, 1, NULL, '14:00:00', '12:00:00', 2, 2, NULL, NULL, 0, 0, 0, NULL, 8.00, NULL, 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `room_type_amenities`
--

CREATE TABLE `room_type_amenities` (
  `room_type_id` int(11) NOT NULL,
  `amenity_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `room_type_translations`
--

CREATE TABLE `room_type_translations` (
  `id` int(10) UNSIGNED NOT NULL,
  `room_type_id` int(10) UNSIGNED NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `room_type_translations`
--

INSERT INTO `room_type_translations` (`id`, `room_type_id`, `language_code`, `name`, `description`) VALUES
(2, 19, 'tr', 'Deluxe Oda', '<p>kgvcfdxz</p>'),
(3, 20, 'tr', 'Triple Room', ''),
(4, 21, 'tr', 'Single Room', '');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `seo_settings`
--

CREATE TABLE `seo_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `page_name` varchar(50) NOT NULL,
  `language_code` varchar(5) NOT NULL DEFAULT 'tr',
  `title` varchar(255) NOT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `seo_settings`
--

INSERT INTO `seo_settings` (`id`, `page_name`, `language_code`, `title`, `meta_description`, `meta_keywords`, `og_title`, `og_description`, `og_image`, `created_at`, `updated_at`) VALUES
(1, 'default', 'tr', 'Hotel Öncü İstanbul - Lüks Konaklama', 'Hotel Öncü İstanbul\'da konforlu ve lüks konaklama deneyimi yaşayın. Modern odalar, üstün hizmet kalitesi ve eşsiz manzara.', 'hotel, öncü istanbul, konaklama, lüks, rezervasyon', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:29:30'),
(2, 'anasayfa', 'tr', 'Ana Sayfa - Hotel Öncü İstanbul', 'Hotel Öncü İstanbul ana sayfası. Otelimiz hakkında bilgi alın, odalarımızı inceleyin ve rezervasyon yapın.', 'ana sayfa, hotel, Öncü İstanbul, anasayfa', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:30:02'),
(3, 'hizmetler', 'tr', 'Hizmetlerimiz - Hotel Öncü İstanbul', 'Hotel Öncü İstanbul\'un sunduğu tüm hizmetleri keşfedin. Spa, restoran, havaalanı transferi ve daha fazlası.', 'hizmetler, spa, restoran, transfer, hotel hizmetleri', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:30:29'),
(4, 'galeri', 'tr', 'Galeri - Hotel Öncü İstanbul', 'Hotel Öncü İstanbul fotoğraf galerisi. Odalarımızı, ortak alanlarımızı ve manzaralarımızı görün.', 'galeri, fotoğraflar, odalar, hotel görüntüleri', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:28:33'),
(5, 'etkinlikler', 'tr', 'Etkinlikler - Hotel Öncü İstanbul', 'Hotel Öncü İstanbul\'da düzenlenen etkinlikler ve özel organizasyonlar hakkında bilgi alın.', 'etkinlikler, organizasyon, düğün, toplantı', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:30:50'),
(6, 'iletisim', 'tr', 'İletişim - Hotel Öncü İstanbul', 'Hotel Öncü İstanbul ile iletişime geçin. Adres, telefon, e-posta bilgileri ve rezervasyon.', 'iletişim, adres, telefon, rezervasyon, contact', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:31:27'),
(7, 'rezervasyon', 'tr', 'Rezervasyon - Hotel Öncü İstanbul', 'Hotel Öncü İstanbul online rezervasyon sistemi. Hemen rezervasyon yapın, en iyi fiyatları yakalayın.', 'rezervasyon, booking, online rezervasyon, oda rezervasyonu', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:32:27'),
(8, 'default', 'en', 'Hotel Öncü İstanbul - Luxury Accommodation', 'Experience comfortable and luxurious accommodation at Hotel Hotel Öncü İstanbul. Modern rooms, superior service quality and unique views.', 'hotel, Öncü İstanbul, accommodation, luxury, reservation', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:32:08'),
(9, 'anasayfa', 'en', 'Home - Hotel Öncü İstanbul', 'Hotel Öncü İstanbul homepage. Get information about our hotel, explore our rooms and make a reservation.', 'home, hotel,  Öncü , homepage', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:33:02'),
(10, 'hizmetler', 'en', 'Services - Hotel Öncü İstanbul', 'Discover all the services offered by Hotel Marina City. Spa, restaurant, airport transfer and more.', 'services, spa, restaurant, transfer, hotel services', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:33:16'),
(11, 'galeri', 'en', 'Gallery - Hotel Öncü İstanbul', 'Hotel Öncü İstanbul photo gallery. See our rooms, common areas and views.', 'gallery, photos, rooms, hotel images', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:34:01'),
(12, 'etkinlikler', 'en', 'Events - Hotel Öncü İstanbul', 'Get information about events and special organizations held at Hotel Marina City.', 'events, organization, wedding, meeting', '', '', '', '2025-10-07 07:19:43', '2025-10-21 13:51:27'),
(13, 'iletisim', 'en', 'Contact - Hotel Öncü İstanbul', 'Contact Hotel Öncü İstanbul. Address, phone, email information and reservation.', 'contact, address, phone, reservation', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:33:36'),
(14, 'rezervasyon', 'en', 'Reservation - Hotel Öncü İstanbul', 'Hotel Öncü İstanbul online reservation system. Make a reservation now, get the best prices.', 'reservation, booking, online reservation, room booking', NULL, NULL, NULL, '2025-10-07 07:19:43', '2025-10-09 10:34:17');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `services`
--

CREATE TABLE `services` (
  `id` int(10) UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description_tr` text DEFAULT NULL,
  `icon_class` varchar(50) DEFAULT 'fas fa-star'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `services`
--

INSERT INTO `services` (`id`, `price`, `description_tr`, `icon_class`) VALUES
(1, 0.00, '<p>test</p><p>&nbsp;</p>', 'fa-solid fa-house'),
(2, 200000.00, '<p>sefsggrgsg</p>', 'fas fa-star');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `service_translations`
--

CREATE TABLE `service_translations` (
  `id` int(10) UNSIGNED NOT NULL,
  `service_id` int(10) UNSIGNED NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `service_translations`
--

INSERT INTO `service_translations` (`id`, `service_id`, `language_code`, `name`) VALUES
(1, 1, 'tr', 'Havaalanı Transferi'),
(2, 2, 'tr', 'test');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `settings`
--

CREATE TABLE `settings` (
  `id` int(11) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `header_html` text DEFAULT NULL,
  `footer_html` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `header_html`, `footer_html`) VALUES
(1, 'mail_host', 'smtp.gmail.com', NULL, NULL),
(2, 'mail_port', '465', NULL, NULL),
(3, 'mail_username', 'gaziteknik44@gmail.com', NULL, NULL),
(4, 'mail_password', 'lecl afky dfvt qhdr', NULL, NULL),
(5, 'mail_from_address', 'gaziteknik44@gmail.com', NULL, NULL),
(6, 'mail_from_name', 'Otel Adı Rezervasyon', NULL, NULL),
(7, 'mail_notification_address', 'gaziteknik44@gmail.com', NULL, NULL),
(23, 'homepage_hero_title', 'Konfor ve Zarafetin Buluştuğu Yer', NULL, NULL),
(24, 'homepage_hero_subtitle', 'Hayallerinizdeki tatil için doğru adrestesiniz.', NULL, NULL),
(25, 'homepage_hero_image', 'https://otelbilisim.site/uploads/1751486349_pexels-photo-258154.jpeg', NULL, NULL),
(26, 'homepage_about_title', 'Otelimiz Hakkında', NULL, NULL),
(27, 'homepage_about_text', 'Şehrin merkezinde, tarihi dokuyla modern mimarinin eşsiz birleşimini sunan Grand Elysium, misafirlerine birinci sınıf hizmet ve unutulmaz bir konaklama deneyimi vaat ediyor.', NULL, NULL),
(28, 'homepage_about_button_text', 'Daha Fazlasını Keşfet', NULL, NULL),
(29, 'homepage_about_button_link', 'index.php?page=hakkimizda', NULL, NULL),
(30, 'homepage_services_title', 'Öne Çıkan Hizmetlerimiz', NULL, NULL),
(38, 'contact_phone', '+90 2125196312', NULL, NULL),
(39, 'contact_address', ' Kemal Paşa, Gençtürk Cd. No:22, 34134 Fatih/İstanbul', NULL, NULL),
(40, 'contact_map_iframe', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d96347.001243128!2d28.872626362241494!3d41.006792160815!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1str!2str!4v1753190057520!5m2!1str!2str\" width=\"1200\" height=\"200\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', NULL, NULL),
(41, 'contact_recipient_email', 'info@otelbilisim.site', NULL, NULL),
(42, 'social_facebook', '', NULL, NULL),
(43, 'social_instagram', '', NULL, NULL),
(44, 'social_twitter', '', NULL, NULL),
(46, 'whatsapp_number', '+905474473434', NULL, NULL),
(55, 'site_name', 'HotelÖncüİstanbul', NULL, NULL),
(56, 'footer_bg_color', '#d3b23c', NULL, NULL),
(58, 'contact_email', 'info@hoteloncuistanbul.com', NULL, NULL),
(87, 'header_bg_color', '#374151', NULL, NULL),
(88, 'header_transparent', '1', NULL, NULL),
(90, 'footer_transparent', '1', NULL, NULL),
(110, 'site_logo', 'logo_1760433175.png', NULL, NULL),
(156, 'reservation_bar_active', '1', NULL, NULL),
(157, 'reservation_bar_transparent', '0', NULL, NULL),
(179, 'reservation_bar_bg_color', '#e51010', NULL, NULL),
(180, 'reservation_bar_text_color', '#000205', NULL, NULL),
(404, 'reservation_bar_behavior', 'always_visible', NULL, NULL),
(422, 'reservation_bar_style_mode', 'toggle_with_button', NULL, NULL),
(1548, 'footer_html', '', NULL, NULL),
(1549, 'analytics_head', '', NULL, NULL),
(1550, 'analytics_body', '', NULL, NULL),
(1735, 'header_html', '<div class=\"container mx-auto flex justify-between items-center\"><a class=\"text-xl font-bold\" href=\"index.php\">Otel Adı</a><nav class=\"space-x-4\"><a class=\"hover:text-yellow-400\" href=\"index.php\">Anasayfa</a> <a class=\"hover:text-yellow-400\" href=\"hakkimizda.php\">Hakkımızda</a> <a class=\"hover:text-yellow-400\" href=\"iletisim.php\">İletişim</a></nav></div>', NULL, NULL),
(2012, 'site_description', '', NULL, NULL),
(2013, 'site_keywords', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `gorsel_yolu` varchar(255) NOT NULL,
  `baslik` varchar(255) DEFAULT NULL,
  `alt_baslik` varchar(500) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `sira_no` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `created_at`, `updated_at`) VALUES
(1, 'base_currency', 'TL', '2025-08-11 06:38:27', '2025-08-11 06:38:27'),
(2, 'currency_decimal_places', '2', '2025-08-11 06:38:27', '2025-08-11 06:38:27'),
(3, 'currency_format', 'symbol_after', '2025-08-11 06:38:27', '2025-08-11 06:38:27');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tours`
--

CREATE TABLE `tours` (
  `id` int(11) UNSIGNED NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `tours`
--

INSERT INTO `tours` (`id`, `featured_image`, `is_published`) VALUES
(7, '687e01659fc7e_1753088357.png', 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tour_translations`
--

CREATE TABLE `tour_translations` (
  `id` int(11) UNSIGNED NOT NULL,
  `tour_id` int(11) UNSIGNED NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `tour_translations`
--

INSERT INTO `tour_translations` (`id`, `tour_id`, `language_code`, `title`, `description`) VALUES
(7, 7, 'tr', 'test', '<p>test</p>');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'Her zaman şifrelenmiş (hashed) olarak saklanmalı',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `is_active`, `created_at`) VALUES
(4, 1, 'Ana Yönetici', 'admin@otel.com', '$2y$10$YpIR7mdnowDtvQwiZhAr.O0N1166x0wg8UqsVG8xyNCFgIuRAjyFK', 1, '2025-10-08 11:22:09');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `widgets`
--

CREATE TABLE `widgets` (
  `id` int(11) NOT NULL,
  `widget_type` varchar(50) NOT NULL COMMENT 'reservation, whatsapp, announcement, etc.',
  `title` varchar(255) DEFAULT NULL COMMENT 'Widget başlığı (opsiyonel)',
  `position` varchar(20) DEFAULT 'bottom-right' COMMENT 'bottom-right, bottom-left, top-right, top-left, center',
  `display_order` int(11) DEFAULT 0 COMMENT 'Aynı konumdaki widget sıralaması',
  `is_active` tinyint(1) DEFAULT 1,
  `show_on_mobile` tinyint(1) DEFAULT 1,
  `show_on_desktop` tinyint(1) DEFAULT 1,
  `pages` text DEFAULT NULL COMMENT 'Gösterilecek sayfalar (JSON: ["all"] veya ["anasayfa","iletisim"])',
  `settings` text DEFAULT NULL COMMENT 'Widget ayarları (JSON)',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `widgets`
--

INSERT INTO `widgets` (`id`, `widget_type`, `title`, `position`, `display_order`, `is_active`, `show_on_mobile`, `show_on_desktop`, `pages`, `settings`, `created_at`, `updated_at`) VALUES
(1, 'reservation', 'Hızlı Rezervasyon', 'bottom-right', 1, 1, 1, 1, '[\"all\"]', '{\"animation\":\"slide-up\",\"auto_open\":false,\"trigger\":\"hover\",\"background_color\":\"#1e40af\",\"text_color\":\"#ffffff\"}', '2025-10-02 06:24:20', '2025-10-02 06:24:20'),
(2, 'whatsapp', 'WhatsApp İletişim', 'bottom-left', 1, 1, 1, 1, '[\"all\"]', '{\"background_color\":\"#1e40af\",\"text_color\":\"#ffffff\",\"icon_size\":\"60px\",\"animation\":\"slide-up\",\"trigger\":\"hover\",\"auto_open\":0,\"closable\":0,\"phone\":\"+905474473434\",\"message\":\"\"}', '2025-10-02 06:24:20', '2025-10-22 11:44:55'),
(3, 'announcement', 'Özel Kampanya', 'top-center', 1, 0, 1, 1, '[\"anasayfa\"]', '{\"display_duration\":5000,\"closable\":true,\"animation\":\"fade-in\",\"background_color\":\"#f59e0b\",\"text_color\":\"#ffffff\"}', '2025-10-02 06:24:20', '2025-10-20 17:33:18');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `widget_settings`
--

CREATE TABLE `widget_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `widget_settings`
--

INSERT INTO `widget_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'widget_position', 'right', '2025-08-14 07:07:10'),
(2, 'widget_accent_color', '#3b5af7', '2025-08-14 07:06:15'),
(3, 'widget_background_color', '#ffffff', '2025-08-13 20:34:24'),
(4, 'widget_font_family', 'Inter', '2025-08-13 20:34:24'),
(5, 'widget_opacity', '0.95', '2025-08-13 20:34:24'),
(6, 'widget_border_radius', '15', '2025-08-13 20:34:24'),
(7, 'widget_hover_behavior', 'auto', '2025-08-13 20:34:24'),
(8, 'widget_show_contact', '0', '2025-08-15 06:17:47'),
(9, 'widget_contact_phone', '+90 (212) 555-0123', '2025-08-13 20:34:24'),
(10, 'widget_contact_email', 'info@hotelmarina.com', '2025-08-13 20:34:24'),
(11, 'widget_glassmorphism', '0', '2025-08-13 20:34:24'),
(12, 'widget_neon_effect', '0', '2025-08-13 20:34:24'),
(13, 'widget_pulse_animation', '0', '2025-08-13 20:34:24'),
(14, 'widget_custom_css', '', '2025-08-13 20:34:24'),
(15, 'widget_enabled', '0', '2025-08-15 06:17:47'),
(16, 'widget_mobile_position', 'bottom', '2025-08-13 20:34:24');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `widget_translations`
--

CREATE TABLE `widget_translations` (
  `id` int(11) NOT NULL,
  `widget_id` int(11) NOT NULL,
  `language_code` varchar(5) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL COMMENT 'Widget içeriği (HTML destekli)',
  `button_text` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `widget_translations`
--

INSERT INTO `widget_translations` (`id`, `widget_id`, `language_code`, `title`, `content`, `button_text`) VALUES
(1, 1, 'tr', 'Hızlı Rezervasyon', NULL, 'Rezervasyon Yap'),
(2, 1, 'en', 'Quick Booking', NULL, 'Book Now'),
(3, 1, 'de', 'Schnellbuchung', NULL, 'Jetzt Buchen'),
(4, 1, 'ru', 'Быстрое бронирование', NULL, 'Забронировать'),
(5, 1, 'ar', 'حجز سريع', NULL, 'احجز الآن'),
(6, 2, 'tr', 'WhatsApp Destek', 'Size nasıl yardımcı olabiliriz?', ''),
(7, 2, 'en', 'WhatsApp Support', 'How can we help you?', NULL),
(8, 2, 'de', 'WhatsApp Support', 'Wie können wir Ihnen helfen?', NULL),
(9, 2, 'ru', 'WhatsApp Поддержка', 'Как мы можем вам помочь?', NULL),
(10, 2, 'ar', 'دعم واتساب', 'كيف يمكننا مساعدتك؟', NULL),
(11, 3, 'tr', '🎉 Yaz Kampanyası!', 'Haziran ayında %30 indirim! Kaçırmayın!', 'Detayları Gör'),
(12, 3, 'en', '🎉 Summer Campaign!', '30% discount in June! Don\'t miss out!', 'See Details'),
(13, 3, 'de', '🎉 Sommerkampagne!', '30% Rabatt im Juni! Verpassen Sie es nicht!', 'Details ansehen'),
(14, 3, 'ru', '🎉 Летняя кампания!', 'Скидка 30% в июне! Не пропустите!', 'Подробнее'),
(15, 3, 'ar', '🎉 حملة الصيف!', 'خصم 30% في يونيو! لا تفوت!', 'عرض التفاصيل'),
(16, 1, 'it', 'Prenotazione Rapida', NULL, 'Prenota Ora'),
(17, 1, 'fr', 'Réservation Rapide', NULL, 'Réserver Maintenant'),
(18, 2, 'it', 'Supporto WhatsApp', 'Come possiamo aiutarti?', NULL),
(19, 2, 'fr', 'Support WhatsApp', 'Comment pouvons-nous vous aider?', NULL),
(20, 3, 'it', '🎉 Campagna Estiva!', 'Sconto del 30% a giugno! Non perdere!', 'Vedi Dettagli'),
(21, 3, 'fr', '🎉 Campagne d\'Été!', '30% de réduction en juin! Ne manquez pas!', 'Voir Détails');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `widget_types`
--

CREATE TABLE `widget_types` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL COMMENT 'Widget tipi: reservation, whatsapp, announcement, etc.',
  `display_name` varchar(100) NOT NULL COMMENT 'Görünen isim',
  `description` text DEFAULT NULL COMMENT 'Widget açıklaması',
  `icon` varchar(50) DEFAULT 'fa-widget' COMMENT 'FontAwesome icon',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `widget_types`
--

INSERT INTO `widget_types` (`id`, `name`, `display_name`, `description`, `icon`, `is_active`, `created_at`) VALUES
(1, 'reservation', 'Rezervasyon Widget', 'Rezervasyon formu widget\'ı - Kullanıcılar hızlıca rezervasyon yapabilir', 'fa-calendar-check', 1, '2025-10-02 06:24:20'),
(2, 'whatsapp', 'WhatsApp Widget', 'WhatsApp iletişim butonu - Direkt WhatsApp\'tan mesaj', 'fa-whatsapp', 1, '2025-10-02 06:24:20'),
(3, 'announcement', 'Duyuru/Kampanya Widget', 'Önemli duyurular, kampanyalar, indirimler', 'fa-bullhorn', 1, '2025-10-02 06:24:20'),
(4, 'contact', 'Hızlı İletişim Widget', 'Telefon, email gibi hızlı iletişim bilgileri', 'fa-phone', 1, '2025-10-02 06:24:20'),
(5, 'social', 'Sosyal Medya Widget', 'Sosyal medya bağlantıları', 'fa-share-alt', 1, '2025-10-02 06:24:20');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `about_us_items`
--
ALTER TABLE `about_us_items`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `about_us_item_translations`
--
ALTER TABLE `about_us_item_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `about_us_item_id` (`about_us_item_id`,`language_code`);

--
-- Tablo için indeksler `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Tablo için indeksler `booked_rooms`
--
ALTER TABLE `booked_rooms`
  ADD PRIMARY KEY (`booking_id`,`room_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Tablo için indeksler `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_check_in_date` (`check_in_date`),
  ADD KEY `idx_check_out_date` (`check_out_date`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_guest_name` (`guest_name`);

--
-- Tablo için indeksler `booking_services`
--
ALTER TABLE `booking_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Tablo için indeksler `cancellation_policies`
--
ALTER TABLE `cancellation_policies`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `contact_form_fields`
--
ALTER TABLE `contact_form_fields`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `contact_form_fields_translations`
--
ALTER TABLE `contact_form_fields_translations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `field_id` (`field_id`);

--
-- Tablo için indeksler `contact_page_settings`
--
ALTER TABLE `contact_page_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Tablo için indeksler `contact_page_translations`
--
ALTER TABLE `contact_page_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_lang` (`setting_key`,`language_code`);

--
-- Tablo için indeksler `currency_logs`
--
ALTER TABLE `currency_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_currency` (`currency_code`),
  ADD KEY `idx_date` (`created_at`);

--
-- Tablo için indeksler `currency_rates`
--
ALTER TABLE `currency_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_code` (`code`);

--
-- Tablo için indeksler `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `event_inquiries`
--
ALTER TABLE `event_inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `event_translations`
--
ALTER TABLE `event_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `event_id` (`event_id`,`language_code`);

--
-- Tablo için indeksler `extra_services`
--
ALTER TABLE `extra_services`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `featured_rooms`
--
ALTER TABLE `featured_rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_type_id` (`room_type_id`);

--
-- Tablo için indeksler `gallery_categories`
--
ALTER TABLE `gallery_categories`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `gallery_category_translations`
--
ALTER TABLE `gallery_category_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_lang` (`category_id`,`language_code`);

--
-- Tablo için indeksler `gallery_images`
--
ALTER TABLE `gallery_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category_id` (`category_id`);

--
-- Tablo için indeksler `gallery_image_translations`
--
ALTER TABLE `gallery_image_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `image_id` (`image_id`,`language_code`);

--
-- Tablo için indeksler `google_reviews_settings`
--
ALTER TABLE `google_reviews_settings`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `homepage_cta`
--
ALTER TABLE `homepage_cta`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `homepage_cta_translations`
--
ALTER TABLE `homepage_cta_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cta_lang` (`cta_id`,`language_code`);

--
-- Tablo için indeksler `homepage_faq`
--
ALTER TABLE `homepage_faq`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `homepage_features`
--
ALTER TABLE `homepage_features`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `homepage_features_translations`
--
ALTER TABLE `homepage_features_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `feature_lang` (`feature_id`,`language_code`);

--
-- Tablo için indeksler `homepage_sections`
--
ALTER TABLE `homepage_sections`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `homepage_sections_translations`
--
ALTER TABLE `homepage_sections_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `section_lang` (`section_id`,`language_code`);

--
-- Tablo için indeksler `homepage_seo`
--
ALTER TABLE `homepage_seo`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `homepage_settings`
--
ALTER TABLE `homepage_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Tablo için indeksler `homepage_sliders`
--
ALTER TABLE `homepage_sliders`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `homepage_sliders_translations`
--
ALTER TABLE `homepage_sliders_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slider_lang` (`slider_id`,`language_code`);

--
-- Tablo için indeksler `homepage_stats`
--
ALTER TABLE `homepage_stats`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `homepage_stats_translations`
--
ALTER TABLE `homepage_stats_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stat_lang` (`stat_id`,`language_code`);

--
-- Tablo için indeksler `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Tablo için indeksler `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_pages_type` (`page_type`);

--
-- Tablo için indeksler `page_translations`
--
ALTER TABLE `page_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_id` (`page_id`,`language_code`);

--
-- Tablo için indeksler `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`),
  ADD UNIQUE KEY `role_key` (`role_key`);

--
-- Tablo için indeksler `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_number` (`room_number`),
  ADD KEY `room_type_id` (`room_type_id`);

--
-- Tablo için indeksler `room_amenities`
--
ALTER TABLE `room_amenities`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `room_types`
--
ALTER TABLE `room_types`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `room_type_amenities`
--
ALTER TABLE `room_type_amenities`
  ADD PRIMARY KEY (`room_type_id`,`amenity_id`),
  ADD KEY `amenity_id` (`amenity_id`);

--
-- Tablo için indeksler `room_type_translations`
--
ALTER TABLE `room_type_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_type_id` (`room_type_id`,`language_code`);

--
-- Tablo için indeksler `seo_settings`
--
ALTER TABLE `seo_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_language` (`page_name`,`language_code`);

--
-- Tablo için indeksler `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `service_translations`
--
ALTER TABLE `service_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_id` (`service_id`,`language_code`);

--
-- Tablo için indeksler `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Tablo için indeksler `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_key` (`setting_key`);

--
-- Tablo için indeksler `tours`
--
ALTER TABLE `tours`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `tour_translations`
--
ALTER TABLE `tour_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tour_lang` (`tour_id`,`language_code`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Tablo için indeksler `widgets`
--
ALTER TABLE `widgets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `widget_type` (`widget_type`),
  ADD KEY `is_active` (`is_active`);

--
-- Tablo için indeksler `widget_settings`
--
ALTER TABLE `widget_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Tablo için indeksler `widget_translations`
--
ALTER TABLE `widget_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `widget_lang` (`widget_id`,`language_code`);

--
-- Tablo için indeksler `widget_types`
--
ALTER TABLE `widget_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `about_us_items`
--
ALTER TABLE `about_us_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `about_us_item_translations`
--
ALTER TABLE `about_us_item_translations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Tablo için AUTO_INCREMENT değeri `booking_services`
--
ALTER TABLE `booking_services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `cancellation_policies`
--
ALTER TABLE `cancellation_policies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `contact_form_fields`
--
ALTER TABLE `contact_form_fields`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `contact_form_fields_translations`
--
ALTER TABLE `contact_form_fields_translations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `contact_page_settings`
--
ALTER TABLE `contact_page_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Tablo için AUTO_INCREMENT değeri `contact_page_translations`
--
ALTER TABLE `contact_page_translations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Tablo için AUTO_INCREMENT değeri `currency_logs`
--
ALTER TABLE `currency_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Tablo için AUTO_INCREMENT değeri `currency_rates`
--
ALTER TABLE `currency_rates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `events`
--
ALTER TABLE `events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Tablo için AUTO_INCREMENT değeri `event_inquiries`
--
ALTER TABLE `event_inquiries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `event_translations`
--
ALTER TABLE `event_translations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Tablo için AUTO_INCREMENT değeri `extra_services`
--
ALTER TABLE `extra_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Tablo için AUTO_INCREMENT değeri `featured_rooms`
--
ALTER TABLE `featured_rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `gallery_categories`
--
ALTER TABLE `gallery_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Tablo için AUTO_INCREMENT değeri `gallery_category_translations`
--
ALTER TABLE `gallery_category_translations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Tablo için AUTO_INCREMENT değeri `gallery_images`
--
ALTER TABLE `gallery_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Tablo için AUTO_INCREMENT değeri `gallery_image_translations`
--
ALTER TABLE `gallery_image_translations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Tablo için AUTO_INCREMENT değeri `google_reviews_settings`
--
ALTER TABLE `google_reviews_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_cta`
--
ALTER TABLE `homepage_cta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_cta_translations`
--
ALTER TABLE `homepage_cta_translations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_faq`
--
ALTER TABLE `homepage_faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_features`
--
ALTER TABLE `homepage_features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_features_translations`
--
ALTER TABLE `homepage_features_translations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_sections`
--
ALTER TABLE `homepage_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_sections_translations`
--
ALTER TABLE `homepage_sections_translations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_seo`
--
ALTER TABLE `homepage_seo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_settings`
--
ALTER TABLE `homepage_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_sliders`
--
ALTER TABLE `homepage_sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_sliders_translations`
--
ALTER TABLE `homepage_sliders_translations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_stats`
--
ALTER TABLE `homepage_stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `homepage_stats_translations`
--
ALTER TABLE `homepage_stats_translations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Tablo için AUTO_INCREMENT değeri `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- Tablo için AUTO_INCREMENT değeri `languages`
--
ALTER TABLE `languages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Tablo için AUTO_INCREMENT değeri `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- Tablo için AUTO_INCREMENT değeri `page_translations`
--
ALTER TABLE `page_translations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- Tablo için AUTO_INCREMENT değeri `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Tablo için AUTO_INCREMENT değeri `room_amenities`
--
ALTER TABLE `room_amenities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- Tablo için AUTO_INCREMENT değeri `room_types`
--
ALTER TABLE `room_types`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Tablo için AUTO_INCREMENT değeri `room_type_translations`
--
ALTER TABLE `room_type_translations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `seo_settings`
--
ALTER TABLE `seo_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Tablo için AUTO_INCREMENT değeri `services`
--
ALTER TABLE `services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `service_translations`
--
ALTER TABLE `service_translations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2028;

--
-- Tablo için AUTO_INCREMENT değeri `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `tours`
--
ALTER TABLE `tours`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Tablo için AUTO_INCREMENT değeri `tour_translations`
--
ALTER TABLE `tour_translations`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `widgets`
--
ALTER TABLE `widgets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `widget_settings`
--
ALTER TABLE `widget_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93778;

--
-- Tablo için AUTO_INCREMENT değeri `widget_translations`
--
ALTER TABLE `widget_translations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Tablo için AUTO_INCREMENT değeri `widget_types`
--
ALTER TABLE `widget_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `about_us_item_translations`
--
ALTER TABLE `about_us_item_translations`
  ADD CONSTRAINT `about_us_item_translations_ibfk_1` FOREIGN KEY (`about_us_item_id`) REFERENCES `about_us_items` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `booked_rooms`
--
ALTER TABLE `booked_rooms`
  ADD CONSTRAINT `booked_rooms_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booked_rooms_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `booking_services`
--
ALTER TABLE `booking_services`
  ADD CONSTRAINT `booking_services_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_services_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `contact_form_fields_translations`
--
ALTER TABLE `contact_form_fields_translations`
  ADD CONSTRAINT `contact_form_fields_translations_ibfk_1` FOREIGN KEY (`field_id`) REFERENCES `contact_form_fields` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `event_translations`
--
ALTER TABLE `event_translations`
  ADD CONSTRAINT `event_translations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `featured_rooms`
--
ALTER TABLE `featured_rooms`
  ADD CONSTRAINT `featured_rooms_ibfk_1` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `gallery_category_translations`
--
ALTER TABLE `gallery_category_translations`
  ADD CONSTRAINT `fk_category_translation` FOREIGN KEY (`category_id`) REFERENCES `gallery_categories` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `gallery_images`
--
ALTER TABLE `gallery_images`
  ADD CONSTRAINT `fk_image_category` FOREIGN KEY (`category_id`) REFERENCES `gallery_categories` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `gallery_image_translations`
--
ALTER TABLE `gallery_image_translations`
  ADD CONSTRAINT `gallery_image_translations_ibfk_1` FOREIGN KEY (`image_id`) REFERENCES `gallery_images` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `homepage_cta_translations`
--
ALTER TABLE `homepage_cta_translations`
  ADD CONSTRAINT `homepage_cta_translations_ibfk_1` FOREIGN KEY (`cta_id`) REFERENCES `homepage_cta` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `homepage_features_translations`
--
ALTER TABLE `homepage_features_translations`
  ADD CONSTRAINT `homepage_features_translations_ibfk_1` FOREIGN KEY (`feature_id`) REFERENCES `homepage_features` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `homepage_sections_translations`
--
ALTER TABLE `homepage_sections_translations`
  ADD CONSTRAINT `homepage_sections_translations_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `homepage_sections` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `homepage_sliders_translations`
--
ALTER TABLE `homepage_sliders_translations`
  ADD CONSTRAINT `homepage_sliders_translations_ibfk_1` FOREIGN KEY (`slider_id`) REFERENCES `homepage_sliders` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `homepage_stats_translations`
--
ALTER TABLE `homepage_stats_translations`
  ADD CONSTRAINT `homepage_stats_translations_ibfk_1` FOREIGN KEY (`stat_id`) REFERENCES `homepage_stats` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `page_translations`
--
ALTER TABLE `page_translations`
  ADD CONSTRAINT `page_translations_ibfk_1` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`);

--
-- Tablo kısıtlamaları `room_type_translations`
--
ALTER TABLE `room_type_translations`
  ADD CONSTRAINT `room_type_translations_ibfk_1` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `service_translations`
--
ALTER TABLE `service_translations`
  ADD CONSTRAINT `service_translations_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `tour_translations`
--
ALTER TABLE `tour_translations`
  ADD CONSTRAINT `tour_translations_ibfk_1` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Tablo kısıtlamaları `widget_translations`
--
ALTER TABLE `widget_translations`
  ADD CONSTRAINT `fk_widget_translations` FOREIGN KEY (`widget_id`) REFERENCES `widgets` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
