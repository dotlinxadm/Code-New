-- Moving Bazaar SCHEMA ONLY: generated during migration from db/moving_bazaar.sql.
-- All data rows (INSERT statements) and AUTO_INCREMENT counters were removed.

-- Adminer 4.8.1 MySQL 10.4.32-MariaDB dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `addon`;
CREATE TABLE `addon` (
  `addon_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `addon_name` varchar(100) DEFAULT NULL,
  `addon_price` int(11) DEFAULT 0,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `addon_status` int(11) DEFAULT 0,
  PRIMARY KEY (`addon_id`),
  KEY `addon_login_id_foreign` (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `admin_access`;
CREATE TABLE `admin_access` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `access_name` text DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `admin_access_users`;
CREATE TABLE `admin_access_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_access_id` int(11) DEFAULT 0,
  `login_id` int(11) DEFAULT 0,
  `control` int(11) DEFAULT 0,
  `control_name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `access_login_id_index` (`login_id`),
  KEY `admin_access_id_index` (`admin_access_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `app_control`;
CREATE TABLE `app_control` (
  `app_control_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cipher_key` varchar(20) DEFAULT NULL,
  `fcm_key` text DEFAULT NULL,
  `order_hash` text DEFAULT NULL,
  `jwt_secret` text DEFAULT NULL,
  `api_key` text DEFAULT NULL,
  `telr_auth_key` text DEFAULT NULL,
  `telr_store_id` text DEFAULT NULL,
  `telr_test_mode` int(11) DEFAULT 0,
  `maximum_distance` int(11) DEFAULT 0,
  `pick_delivery_charge` int(11) DEFAULT 0,
  `upto_km` int(11) DEFAULT NULL,
  `extra_charge` int(11) DEFAULT NULL,
  `first_mile_charge` int(11) DEFAULT 0,
  `last_mile_charge` int(11) DEFAULT 0,
  `whatsapp` varchar(20) DEFAULT NULL,
  `mobile_number` varchar(20) DEFAULT NULL,
  `facebook` text DEFAULT NULL,
  `instagram` text DEFAULT NULL,
  `contact_us` text DEFAULT NULL,
  `privacy_policy` text DEFAULT NULL,
  `about_us` text DEFAULT NULL,
  `terms_conditions` text DEFAULT NULL,
  `refund_policy` text DEFAULT NULL,
  `deal_of_the_day_banner` text DEFAULT NULL,
  `razorpay_merchant_id` text DEFAULT NULL,
  `razorpay_merchant_key` text DEFAULT NULL,
  `paytm_merchant_key` text DEFAULT NULL,
  `paytm_merchant_id` text DEFAULT NULL,
  `pickup_drop_image` text DEFAULT NULL,
  `map_key` text DEFAULT NULL,
  `upi_qr_code` text DEFAULT NULL,
  `pickndelivery_banner` text DEFAULT NULL,
  `notification_type` tinyint(4) DEFAULT 0,
  `qr_link` text DEFAULT NULL,
  `otp_message` text DEFAULT NULL,
  `referal_wallet_amount` int(11) DEFAULT 0,
  `refered_wallet_amount` int(11) DEFAULT 0,
  `deliver_referral_amount` int(11) DEFAULT 0,
  `deliver_referred_amount` int(11) DEFAULT 0,
  `opt_msg` text DEFAULT NULL,
  `referral_content` text DEFAULT NULL,
  `task_amount` int(11) DEFAULT 0,
  `mql` int(11) DEFAULT 0,
  `mbv` int(11) DEFAULT 0,
  `minimum_wallet_order` int(11) DEFAULT 0,
  `header_image` text DEFAULT NULL,
  `minimum_amount_to_convert_redeem_points` int(11) DEFAULT 0,
  `redeem_points` int(11) DEFAULT 0,
  `andriod_latest_version` text DEFAULT NULL,
  `andriod_app_feature_latest` text DEFAULT NULL,
  `ios_latest_version` text DEFAULT NULL,
  `ios_app_feature_latest` text DEFAULT NULL,
  `medical_whatsapp_number` varchar(25) DEFAULT NULL,
  `developer_website` text DEFAULT NULL,
  PRIMARY KEY (`app_control_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `area`;
CREATE TABLE `area` (
  `area_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `area_name` text DEFAULT NULL,
  `control_radius` varchar(10) DEFAULT NULL,
  `area_latitude` varchar(100) DEFAULT NULL,
  `area_longitude` varchar(100) DEFAULT NULL,
  `delivery_charge` int(11) DEFAULT 0,
  `minimum_distance` int(11) DEFAULT 0,
  `increment` int(11) DEFAULT 0,
  `area_status` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`area_id`),
  KEY `area_login_id_foreign` (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `banner`;
CREATE TABLE `banner` (
  `banner_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `banner_image` text DEFAULT NULL,
  `banner_location` int(11) DEFAULT 0,
  `shop_id` bigint(20) unsigned DEFAULT 0,
  `city_id` bigint(20) unsigned DEFAULT 0,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`banner_id`),
  KEY `banner_city_id_foreign` (`city_id`),
  KEY `banner_shop_id_foreign` (`shop_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;



DROP TABLE IF EXISTS `banner_shop`;
CREATE TABLE `banner_shop` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `banner_id` bigint(20) unsigned DEFAULT 0,
  `shop_id` bigint(20) unsigned DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `banner_shop_banner_id_foreign` (`banner_id`),
  KEY `banner_shop_shop_id_foreign` (`shop_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `batch_orders`;
CREATE TABLE `batch_orders` (
  `batch_orders_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `batch_order_string` varchar(30) DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT 0,
  `delivery_partner_id` bigint(20) unsigned DEFAULT 0,
  `delivery_type` int(11) DEFAULT 0,
  `category_id` bigint(20) unsigned DEFAULT 0,
  `froms` int(11) DEFAULT 0,
  `no_contact_delivery` int(11) DEFAULT 0,
  `payment_method` int(11) DEFAULT 0,
  `delivery_tip` int(11) DEFAULT 0,
  `peak_charges` int(11) DEFAULT 0,
  `delivery_charge` int(11) DEFAULT 0,
  `total_amount` int(11) DEFAULT 0,
  `wallet_status` int(11) DEFAULT 0,
  `wallet_amount` int(11) DEFAULT 0,
  `delivery_instructions` text DEFAULT NULL,
  `pickup_location_id` bigint(20) unsigned DEFAULT 0,
  `pickup_location_name` varchar(50) DEFAULT NULL,
  `pickup_mobile_number` text DEFAULT NULL,
  `pickup_location_address` text DEFAULT NULL,
  `pickup_location_latitude` text DEFAULT NULL,
  `pickup_location_longitude` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `accepted_time` time DEFAULT NULL,
  `rider_assigned_time` time DEFAULT NULL,
  `pickedup_time` time DEFAULT NULL,
  `delivered_time` time DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  `trip_type` int(11) DEFAULT 0,
  `delivery_partner_latitude` text DEFAULT NULL,
  `delivery_partner_longitude` text DEFAULT NULL,
  `total_km_travelled` double DEFAULT 0,
  `paid_or_not` varchar(15) DEFAULT NULL,
  `bill_value` varchar(50) DEFAULT NULL,
  `order_description` text DEFAULT NULL,
  `bill_number` varchar(50) DEFAULT NULL,
  `shop_name` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`batch_orders_id`),
  KEY `batch_orders_user_id_foreign` (`user_id`),
  KEY `batch_orders_category_id_foreign` (`category_id`),
  KEY `batch_orders_delivery_partner_id_foreign` (`delivery_partner_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `batch_task`;
CREATE TABLE `batch_task` (
  `batch_task_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `batch_orders_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `item` text NOT NULL,
  `delivery_location_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `delivery_location_name` varchar(50) NOT NULL,
  `delivery_location_address` text NOT NULL,
  `delivery_location_mobile_number` varchar(20) NOT NULL,
  `delivery_location_latitude` text NOT NULL,
  `delivery_location_longitude` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`batch_task_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `cart`;
CREATE TABLE `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT NULL,
  `variation_id` int(11) DEFAULT NULL,
  `shop_id` int(11) DEFAULT NULL,
  `city_id` int(11) NOT NULL DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `cart_history`;
CREATE TABLE `cart_history` (
  `cart_history_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT 0,
  `cart_data` text DEFAULT NULL,
  `timestamp` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`cart_history_id`),
  KEY `cart_history_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `cash_in_hand_history`;
CREATE TABLE `cash_in_hand_history` (
  `cash_in_hand_history_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `order_amount` int(11) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`cash_in_hand_history_id`),
  KEY `cash_in_hand_history_order_id_foreign` (`order_id`),
  KEY `cash_in_hand_history_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `cash_in_hand_history_shop`;
CREATE TABLE `cash_in_hand_history_shop` (
  `cash_in_hand_history_shop_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL DEFAULT 0,
  `order_amount` int(11) NOT NULL DEFAULT 0,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `shop_id` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`cash_in_hand_history_shop_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


DROP TABLE IF EXISTS `category`;
CREATE TABLE `category` (
  `category_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `category_name` varchar(100) DEFAULT NULL,
  `category_image` text DEFAULT NULL,
  `category_status` int(11) DEFAULT 0,
  `category_arrangement` int(11) DEFAULT 0,
  `demo` int(11) DEFAULT 0,
  PRIMARY KEY (`category_id`),
  KEY `category_login_id_foreign` (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `city`;
CREATE TABLE `city` (
  `city_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `city_name` varchar(50) DEFAULT NULL,
  `peack_charge` int(11) DEFAULT 0,
  `peack_commend` text DEFAULT NULL,
  `city_latitude` varchar(100) DEFAULT NULL,
  `city_longitude` varchar(100) DEFAULT NULL,
  `cod_payment_limit` int(11) DEFAULT 0,
  `out_of_service_msg` text DEFAULT NULL,
  `delivery_charge` decimal(10,2) DEFAULT 0.00,
  `single_shop_delivery_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `city_status` int(11) DEFAULT 1,
  PRIMARY KEY (`city_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `combos`;
CREATE TABLE `combos` (
  `combo_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `combo_name` varchar(100) DEFAULT NULL,
  `combo_image` text DEFAULT NULL,
  `combo_price` int(11) DEFAULT 0,
  `combo_status` int(11) DEFAULT 0,
  `packing_charge` int(11) DEFAULT 0,
  PRIMARY KEY (`combo_id`),
  KEY `combos_login_id_foreign` (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `combo_products`;
CREATE TABLE `combo_products` (
  `combo_products_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `combo_id` bigint(20) unsigned DEFAULT 0,
  `combo_product_id` bigint(20) unsigned DEFAULT 0,
  `variation_id` bigint(20) unsigned DEFAULT 0,
  `combo_status` int(11) DEFAULT 0,
  PRIMARY KEY (`combo_products_id`),
  KEY `combo_products_combo_id_foreign` (`combo_id`),
  KEY `combo_products_product_id_foreign` (`combo_products_id`),
  KEY `combo_products_product_variation_id_foreign` (`variation_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `cuisine`;
CREATE TABLE `cuisine` (
  `cuisine_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cuisine_name` varchar(50) DEFAULT NULL,
  `cuisine_image` text DEFAULT NULL,
  `arrange` int(11) DEFAULT 0,
  PRIMARY KEY (`cuisine_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


DROP TABLE IF EXISTS `cuisine_shop`;
CREATE TABLE `cuisine_shop` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `cuisine_id` bigint(20) unsigned DEFAULT NULL,
  `login_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cuisine_shop_login_id_foreign` (`login_id`),
  KEY `cuisine_shop_cuisine_id_foreign` (`cuisine_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `delivery_partner`;
CREATE TABLE `delivery_partner` (
  `delivery_partner_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `city_id` bigint(20) unsigned DEFAULT 0,
  `area_id` bigint(20) unsigned DEFAULT 0,
  `delivery_partner_name` varchar(50) DEFAULT NULL,
  `delivery_partner_address` text DEFAULT NULL,
  `delivery_partner_alternate_mobile` varchar(20) DEFAULT NULL,
  `delivery_partner_blood_group` varchar(50) DEFAULT NULL,
  `delivery_partner_date_of_birth` varchar(10) DEFAULT NULL,
  `delivery_partner_email` varchar(100) DEFAULT NULL,
  `delivery_partner_gender` varchar(10) DEFAULT NULL,
  `delivery_partner_image` text DEFAULT NULL,
  `delivery_partner_vehicle_name` varchar(50) DEFAULT NULL,
  `delivery_partner_vehicle_number` varchar(15) DEFAULT NULL,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `fcm_key` text DEFAULT NULL,
  `delivery_partner_latitude` text DEFAULT NULL,
  `delivery_partner_longitude` text DEFAULT NULL,
  `delivery_partner_online_status` varchar(50) DEFAULT '0',
  `delivery_partner_status` int(11) DEFAULT 0,
  `wallet` int(11) DEFAULT 0,
  `tip_amt` int(11) DEFAULT 0,
  `zone_close` int(11) DEFAULT 0,
  `referral_name` varchar(30) DEFAULT NULL,
  `referral_mobile` varchar(30) DEFAULT NULL,
  `referral_address` text DEFAULT NULL,
  `permanent_address` text DEFAULT NULL,
  `driving_license` varchar(30) DEFAULT NULL,
  `order_assign` int(11) DEFAULT 0,
  PRIMARY KEY (`delivery_partner_id`),
  KEY `delivery_partner_city_id_foreign` (`city_id`),
  KEY `delivery_partner_area_id_foreign` (`area_id`),
  KEY `delivery_partner_login_id_foreign` (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `delivery_partner_order_reject_log`;
CREATE TABLE `delivery_partner_order_reject_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `delivery_partner_id` int(11) DEFAULT 0,
  `order_id` int(11) DEFAULT 0,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `delivery_partner_payment`;
CREATE TABLE `delivery_partner_payment` (
  `payment_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `amount` int(11) DEFAULT 0,
  `delivery_partner_id` bigint(20) unsigned DEFAULT 0,
  `mode` int(11) DEFAULT 0,
  PRIMARY KEY (`payment_id`),
  KEY `delivery_partner_payment_delivery_partner_id_foreign` (`delivery_partner_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


DROP TABLE IF EXISTS `delivery_partner_rating`;
CREATE TABLE `delivery_partner_rating` (
  `rating_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `delivery_partner_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned NOT NULL,
  `rating_value` varchar(10) NOT NULL,
  `comment` text NOT NULL,
  PRIMARY KEY (`rating_id`),
  KEY `delivery_partner_rating_delivery_partner_id_foreign` (`delivery_partner_id`),
  KEY `delivery_partner_rating_user_id_foreign` (`user_id`),
  KEY `delivery_partner_rating_order_id_foreign` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `instruction`;
CREATE TABLE `instruction` (
  `instruction_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `instruction` text NOT NULL,
  PRIMARY KEY (`instruction_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `login`;
CREATE TABLE `login` (
  `login_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `login_name` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `cipher` varchar(20) DEFAULT NULL,
  `login_phone_number` varchar(20) DEFAULT NULL,
  `control` int(11) DEFAULT 0,
  `login_otp` int(11) DEFAULT 0,
  `address` text DEFAULT NULL,
  `city_id` bigint(20) unsigned DEFAULT 0,
  `area_id` bigint(20) unsigned DEFAULT 0,
  `fcm_key` text DEFAULT NULL,
  `device_name` varchar(100) DEFAULT NULL,
  `login_status` int(11) DEFAULT 0,
  PRIMARY KEY (`login_id`),
  KEY `login_city_id_foreign` (`city_id`),
  KEY `login_area_id_foreign` (`area_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `map_timing`;
CREATE TABLE `map_timing` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `timing_slab_id` int(11) DEFAULT 0,
  `timing_id` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `timing_slab_id` (`timing_slab_id`),
  KEY `timing_id` (`timing_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `news_feeds`;
CREATE TABLE `news_feeds` (
  `news_feeds_id` int(11) NOT NULL AUTO_INCREMENT,
  `news_feeds_body` text DEFAULT NULL,
  `news_feeds_image` text DEFAULT NULL,
  PRIMARY KEY (`news_feeds_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


DROP TABLE IF EXISTS `notification`;
CREATE TABLE `notification` (
  `notification_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `message` text DEFAULT NULL,
  `notification_type` varchar(20) DEFAULT NULL,
  `promotion_type` varchar(20) DEFAULT NULL,
  `shop_id` bigint(20) unsigned DEFAULT 0,
  `category_id` bigint(20) unsigned DEFAULT 0,
  `combo_id` bigint(20) unsigned DEFAULT 0,
  `coupon_id` bigint(20) unsigned DEFAULT 0,
  `linkUrl` text DEFAULT NULL,
  `type` int(11) DEFAULT 0,
  `city_id` bigint(20) unsigned DEFAULT 0,
  PRIMARY KEY (`notification_id`),
  KEY `notification_shop_id_foreign` (`shop_id`),
  KEY `notification_category_id_foreign` (`category_id`),
  KEY `notification_combo_id_foreign` (`combo_id`),
  KEY `notification_city_id_foreign` (`city_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


DROP TABLE IF EXISTS `notify`;
CREATE TABLE `notify` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `notification_message` text DEFAULT NULL,
  `notification_image` text DEFAULT NULL,
  `notification_control` int(11) DEFAULT 0,
  `city_id` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `notify_area_details`;
CREATE TABLE `notify_area_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `notify_id` int(11) DEFAULT 0,
  `area_id` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `notify_shop_and_rider_details`;
CREATE TABLE `notify_shop_and_rider_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `notify_id` int(11) DEFAULT 0,
  `login_id` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `offer`;
CREATE TABLE `offer` (
  `offer_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `offer_coupon_code` varchar(50) DEFAULT NULL,
  `minimum_order_amount` int(11) DEFAULT 0,
  `percentage` int(11) DEFAULT 0,
  `maximum_discount_amount` int(11) DEFAULT 0,
  `flat_amount` int(11) DEFAULT 0,
  `first_order_limit` int(11) DEFAULT 0,
  `terms` text DEFAULT NULL,
  `offer_shop` varchar(20) DEFAULT NULL,
  `for_shop` int(11) DEFAULT 0,
  `offer_status` int(11) DEFAULT 0,
  `offer_inapp_status` int(11) DEFAULT 0,
  `image` text DEFAULT NULL,
  `first_order_status` int(11) DEFAULT 0,
  `delivery_charge_status` int(11) DEFAULT 0,
  `order_limit` int(11) DEFAULT 0,
  `validity` date DEFAULT NULL,
  PRIMARY KEY (`offer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `offer_details`;
CREATE TABLE `offer_details` (
  `offer_details` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `offer_id` bigint(20) unsigned DEFAULT 0,
  `city_id` bigint(20) unsigned DEFAULT 0,
  `login_id` bigint(20) unsigned DEFAULT 0,
  PRIMARY KEY (`offer_details`),
  KEY `offer_details_offer_id_foreign` (`offer_id`),
  KEY `offer_details_city_id_foreign` (`city_id`),
  KEY `offer_details_login_id_foreign` (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `online_status_history`;
CREATE TABLE `online_status_history` (
  `online_status_history_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `delivery_partner_id` bigint(20) unsigned NOT NULL,
  `status` varchar(50) NOT NULL,
  `latitude` varchar(100) NOT NULL,
  `longitude` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `time` varchar(50) NOT NULL,
  PRIMARY KEY (`online_status_history_id`),
  KEY `online_status_history_delivery_partner_id_foreign` (`delivery_partner_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `order_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_string` varchar(25) DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `shop_id` bigint(20) unsigned DEFAULT NULL,
  `delivery_partner_id` bigint(20) unsigned DEFAULT 0,
  `city_id` bigint(20) unsigned DEFAULT NULL,
  `area_id` bigint(20) unsigned DEFAULT NULL,
  `user_address_id` bigint(20) unsigned DEFAULT NULL,
  `delivery_location_name` text DEFAULT NULL,
  `delivery_location_mobile_number` varchar(20) DEFAULT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `user_address_details` text DEFAULT NULL,
  `user_latitude` varchar(20) DEFAULT NULL,
  `user_longitude` varchar(20) DEFAULT NULL,
  `user_current_latitude` varchar(30) DEFAULT NULL,
  `user_current_longitude` varchar(30) DEFAULT NULL,
  `user_phone_number` varchar(15) DEFAULT NULL,
  `user_alternate_number` varchar(30) DEFAULT NULL,
  `pickup_location_name` text DEFAULT NULL,
  `pickup_location_mobile_number` varchar(20) DEFAULT NULL,
  `pickup_location_latitude` varchar(100) DEFAULT NULL,
  `pickup_location_longitude` varchar(100) DEFAULT NULL,
  `pickup_location_address` text DEFAULT NULL,
  `dpickup_location_id` bigint(20) unsigned DEFAULT NULL,
  `order_date` date DEFAULT NULL,
  `order_time` time DEFAULT NULL,
  `cancelled_by` varchar(50) DEFAULT NULL,
  `order_type` int(11) DEFAULT 0,
  `time_slot` varchar(20) DEFAULT NULL,
  `delivery_type` int(11) DEFAULT 0,
  `overall_earn` int(11) DEFAULT 0,
  `payment_type` int(11) DEFAULT 0,
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `product_total` decimal(10,2) DEFAULT 0.00,
  `product_purchase_total` decimal(10,2) DEFAULT 0.00,
  `addon_total` decimal(10,2) DEFAULT 0.00,
  `delivery_charge` decimal(10,2) DEFAULT 0.00,
  `packing_charge` decimal(10,2) DEFAULT 0.00,
  `peak_charge` decimal(10,2) DEFAULT 0.00,
  `tax_amount` decimal(10,2) DEFAULT 0.00,
  `tip_amount` decimal(10,2) DEFAULT 0.00,
  `delivery_balance` decimal(10,2) DEFAULT 0.00,
  `offer_id` bigint(20) unsigned DEFAULT NULL,
  `offer_code` varchar(100) DEFAULT 'NIL',
  `offer_amount` int(11) DEFAULT 0,
  `offer_for_shop` int(11) DEFAULT 0,
  `shop_discount_amount` int(11) DEFAULT 0,
  `cancel_reason` text DEFAULT NULL,
  `razorpay_refund_status` text DEFAULT NULL,
  `order_status` int(11) DEFAULT 0,
  `ready_status` int(11) DEFAULT 0,
  `payment_status` int(11) DEFAULT 0,
  `wallet_amount` int(11) DEFAULT 0,
  `wallet_status` int(11) DEFAULT 0,
  `payment_method` bigint(20) unsigned DEFAULT NULL,
  `no_contact_delivery` int(11) DEFAULT 0,
  `instructions` text DEFAULT NULL,
  `os` int(11) DEFAULT 0,
  `hash` text DEFAULT NULL,
  `failed_msg` text DEFAULT NULL,
  `items` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `shop_distance` varchar(20) DEFAULT '0',
  `delivery_distance` varchar(20) DEFAULT '0',
  `tip_amt` int(11) DEFAULT 0,
  `delivery_date` varchar(20) DEFAULT NULL,
  `delivery_time` varchar(50) DEFAULT NULL,
  `accepted_time` time DEFAULT NULL,
  `ready_time` time DEFAULT NULL,
  `rider_assigned_time` time DEFAULT NULL,
  `pickup_time` time DEFAULT NULL,
  `pickup_shop_reached_time` time DEFAULT NULL,
  `delivery_location_reached_time` time DEFAULT NULL,
  `to_pay` float DEFAULT 0,
  `preparation_time` int(11) DEFAULT 0,
  `elapsed_time` int(11) DEFAULT 0,
  `delivery_boy_amount` int(11) DEFAULT 0,
  `delivery_boy_tips` int(11) DEFAULT 0,
  `super_admin_notification` int(11) DEFAULT 0,
  `city_admin_notification` int(11) DEFAULT 0,
  `area_admin_notification` int(11) DEFAULT 0,
  `shop_notification` int(11) DEFAULT 0,
  `delivery_admin_notification` int(11) DEFAULT 0,
  `order_admin_notification` int(11) DEFAULT 0,
  `delivery_notification_count` int(11) DEFAULT 0,
  `nearby_delivery_partners` text DEFAULT NULL,
  `order_accept_shop_notification` int(11) DEFAULT 0,
  `wallet_refund` int(11) DEFAULT 0,
  `razorpay_refund` int(11) DEFAULT 0,
  `refund_description` text DEFAULT NULL,
  `refund_status` int(11) DEFAULT 0,
  `razorpay_order_id` text DEFAULT NULL,
  `razorpay_payment_id` text DEFAULT NULL,
  `cod_status` int(11) DEFAULT 0,
  `cooking_instructions` text DEFAULT NULL,
  `select_offer` int(11) DEFAULT 0,
  `surge_charge` int(11) DEFAULT 0,
  `cancel_comment` text DEFAULT NULL,
  `connect_paid_or_not` varchar(15) DEFAULT NULL,
  `connect_bill_value` varchar(50) DEFAULT NULL,
  `connect_order_description` text DEFAULT NULL,
  `connect_bill_number` varchar(50) DEFAULT NULL,
  `connect_shop_name` text DEFAULT NULL,
  `tomorrow_timeslot_id` int(11) DEFAULT 0,
  `tomorrow_timeslot` text DEFAULT NULL,
  `telr_order_ref` text DEFAULT NULL,
  `telr_status` text DEFAULT NULL,
  PRIMARY KEY (`order_id`),
  KEY `orders_shop_id_foreign` (`shop_id`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_payment_method_foreign` (`payment_method`),
  KEY `orders_delivery_partner_id_foreign` (`delivery_partner_id`),
  KEY `orders_city_id_foreign` (`city_id`),
  KEY `orders_area_id_foreign` (`area_id`),
  KEY `orders_user_address_id_foreign` (`user_address_id`),
  KEY `orders_dpickup_location_id_foreign` (`dpickup_location_id`),
  KEY `orders_offer_id_foreign` (`offer_id`),
  KEY `orders_category_id_foreign` (`category_id`),
  KEY `order_status_index` (`order_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `order_detail`;
CREATE TABLE `order_detail` (
  `order_detail_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned DEFAULT 0,
  `shop_id` int(11) DEFAULT NULL,
  `shop_name` text DEFAULT NULL,
  `city_id` int(11) NOT NULL DEFAULT 0,
  `city_name` varchar(100) DEFAULT NULL,
  `product_id` bigint(20) unsigned DEFAULT 0,
  `combo_id` bigint(20) unsigned DEFAULT 0,
  `variation_id` bigint(20) unsigned DEFAULT 0,
  `name` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `product_variation_name` varchar(50) DEFAULT NULL,
  `product_price` decimal(10,2) DEFAULT 0.00,
  `purchasing_amount` decimal(10,2) DEFAULT 0.00,
  `quantity` int(11) DEFAULT 0,
  `addon_id` text DEFAULT NULL,
  `addon_name` text DEFAULT NULL,
  `addon_price` decimal(10,2) DEFAULT NULL,
  `order_date` date DEFAULT NULL,
  PRIMARY KEY (`order_detail_id`),
  KEY `order_detail_order_id_foreign` (`order_id`),
  KEY `order_detail_product_id_foreign` (`product_id`),
  KEY `order_detail_combo_id_foreign` (`combo_id`),
  KEY `order_detail_variation_id_foreign` (`variation_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `order_rating`;
CREATE TABLE `order_rating` (
  `order_rating_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT 0,
  `order_id` bigint(20) unsigned DEFAULT 0,
  `shop_id` bigint(20) unsigned DEFAULT 0,
  `rating_value` varchar(10) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  PRIMARY KEY (`order_rating_id`),
  KEY `order_rating_user_id_foreign` (`user_id`),
  KEY `order_rating_order_id_foreign` (`order_id`),
  KEY `order_rating_shop_id_foreign` (`shop_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


DROP TABLE IF EXISTS `other_orders`;
CREATE TABLE `other_orders` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_string` varchar(1000) DEFAULT NULL,
  `user_id` int(11) DEFAULT 0,
  `city_id` int(11) DEFAULT 0,
  `delivery_partner_id` int(11) DEFAULT 0,
  `pickup_address_details` text DEFAULT NULL,
  `pickup_latitude` text DEFAULT NULL,
  `pickup_longitude` text DEFAULT NULL,
  `delivery_address_details` text DEFAULT NULL,
  `delivery_latitude` text DEFAULT NULL,
  `delivery_longitude` text DEFAULT NULL,
  `order_date` date DEFAULT NULL,
  `order_time` time DEFAULT NULL,
  `delivery_type` int(11) DEFAULT 0,
  `total_amount` int(11) DEFAULT 0,
  `product_total` int(11) DEFAULT 0,
  `delivery_charge` int(11) DEFAULT 0,
  `packing_charge` int(11) DEFAULT 0,
  `peak_charge` int(11) DEFAULT 0,
  `surge_charge` int(11) DEFAULT 0,
  `order_status` int(11) DEFAULT 0,
  `payment_status` int(11) DEFAULT 0,
  `payment_method` int(11) DEFAULT 0,
  `os` int(11) DEFAULT 0,
  `payment_msg` varchar(50) DEFAULT NULL,
  `cancelled_time` time DEFAULT NULL,
  `accepted_time` time DEFAULT NULL,
  `rider_assigned_time` time DEFAULT NULL,
  `pickup_time` time DEFAULT NULL,
  `delivery_time` time DEFAULT NULL,
  PRIMARY KEY (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `other_order_detail`;
CREATE TABLE `other_order_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT 0,
  `name` text DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `product_price` int(11) DEFAULT 0,
  `order_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `payment_mode`;
CREATE TABLE `payment_mode` (
  `payment_mode_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `payment_mode_name` text DEFAULT NULL,
  `payment_mode_status` int(11) DEFAULT 0,
  `payment_description` text DEFAULT NULL,
  PRIMARY KEY (`payment_mode_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `peak_charge`;
CREATE TABLE `peak_charge` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `charge` int(11) DEFAULT 0,
  `comment` text DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `peak_charge_login_id_foreign` (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `pickn_category`;
CREATE TABLE `pickn_category` (
  `pickn_category_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pickn_category_name` varchar(50) NOT NULL,
  PRIMARY KEY (`pickn_category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


DROP TABLE IF EXISTS `preorder_product_variation`;
CREATE TABLE `preorder_product_variation` (
  `preorder_product_variation_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pre_orders_product_id` bigint(20) unsigned NOT NULL,
  `variation` varchar(50) NOT NULL,
  `amount` int(11) NOT NULL,
  PRIMARY KEY (`preorder_product_variation_id`),
  KEY `preorder_product_variation_pre_orders_product_id_foreign` (`pre_orders_product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `preorder_shop`;
CREATE TABLE `preorder_shop` (
  `preorder_shop_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pre_order_id` bigint(20) unsigned NOT NULL,
  `shop_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`preorder_shop_id`),
  KEY `preorder_shop_pre_order_id_foreign` (`pre_order_id`),
  KEY `preorder_shop_shop_id_foreign` (`shop_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `pre_orders`;
CREATE TABLE `pre_orders` (
  `pre_order_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pre_order_name` text DEFAULT NULL,
  `city_id` bigint(20) unsigned DEFAULT NULL,
  `booking_start_date` date DEFAULT NULL,
  `booking_end_date` date DEFAULT NULL,
  `banner_image` text DEFAULT NULL,
  `service_id` bigint(20) unsigned DEFAULT NULL,
  `delivery_start_time` time DEFAULT NULL,
  `delivery_end_time` time DEFAULT NULL,
  `pre_order_status` int(11) DEFAULT 0,
  PRIMARY KEY (`pre_order_id`),
  KEY `pre_order_city_id_foreign` (`city_id`),
  KEY `pre_order_service_id_foreign` (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `pre_orders_product`;
CREATE TABLE `pre_orders_product` (
  `pre_orders_product_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pre_order_id` bigint(20) unsigned NOT NULL,
  `preorder_shop_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `description` text NOT NULL,
  PRIMARY KEY (`pre_orders_product_id`),
  KEY `pre_orders_product_pre_order_id_foreign` (`pre_order_id`),
  KEY `pre_orders_product_preorder_shop_id_foreign` (`preorder_shop_id`),
  KEY `pre_orders_product_product_id_foreign` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `pre_order_delivery_date`;
CREATE TABLE `pre_order_delivery_date` (
  `delivery_date_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `pre_order_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`delivery_date_id`),
  KEY `pre_order_delivery_date_pre_order_id_foreign` (`pre_order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `pre_order_delivery_time`;
CREATE TABLE `pre_order_delivery_time` (
  `pre_order_delivery_time_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `pre_order_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`pre_order_delivery_time_id`),
  KEY `pre_order_delivery_time_pre_order_id_foreign` (`pre_order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `product`;
CREATE TABLE `product` (
  `product_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `service_id` bigint(20) unsigned DEFAULT 0,
  `product_name` text DEFAULT NULL,
  `category_id` bigint(20) unsigned DEFAULT 0,
  `product_image` text DEFAULT NULL,
  `product_type` varchar(11) DEFAULT NULL,
  `percentage` varchar(20) DEFAULT NULL,
  `product_description` text DEFAULT NULL,
  `product_recommended` int(11) DEFAULT 0,
  `product_status` int(11) DEFAULT 0,
  `product_disable` int(11) DEFAULT 0,
  `buy1_get1_status` int(11) DEFAULT 0,
  `deal_of_the_day` int(11) DEFAULT 0,
  `packing_charge` int(11) DEFAULT 0,
  `tomorrow_delivery_status` int(11) DEFAULT 0,
  PRIMARY KEY (`product_id`),
  KEY `product_login_id_foreign` (`login_id`),
  KEY `product_service_id_foreign` (`service_id`),
  KEY `product_category_id_foreign` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `product_addon`;
CREATE TABLE `product_addon` (
  `product_addon_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `addon_id` bigint(20) unsigned DEFAULT 0,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `product_id` bigint(20) unsigned DEFAULT 0,
  PRIMARY KEY (`product_addon_id`),
  KEY `product_addon_addon_id_foreign` (`addon_id`),
  KEY `product_addon_login_id_foreign` (`login_id`),
  KEY `product_addon_product_id_foreign` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `product_map_timing`;
CREATE TABLE `product_map_timing` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `timing_slab_id` int(11) DEFAULT 0,
  `login_id` int(11) DEFAULT 0,
  `product_id` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `timing_slab_id` (`timing_slab_id`),
  KEY `login_id` (`login_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `product_timing`;
CREATE TABLE `product_timing` (
  `product_timing_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `timing_id` bigint(20) unsigned DEFAULT 0,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `product_id` bigint(20) unsigned DEFAULT 0,
  PRIMARY KEY (`product_timing_id`),
  KEY `product_timing_id_foreign` (`timing_id`),
  KEY `product_timing_login_id_foreign` (`login_id`),
  KEY `product_product_id_foreign` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `product_variation`;
CREATE TABLE `product_variation` (
  `product_variation_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_variation_name` varchar(100) DEFAULT NULL,
  `product_variation_unit_id` bigint(20) unsigned DEFAULT 0,
  `variation_demo_amount` float DEFAULT 0,
  `variation_purchasing_amount` decimal(10,2) DEFAULT 0.00,
  `variation_selling_amt` decimal(10,2) DEFAULT 0.00,
  `availability` int(11) NOT NULL DEFAULT 0,
  `product_id` bigint(20) unsigned DEFAULT 0,
  `login_id` bigint(20) unsigned DEFAULT 0,
  PRIMARY KEY (`product_variation_id`),
  KEY `product_variation_unit_id` (`product_variation_unit_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `redeem_points_offer`;
CREATE TABLE `redeem_points_offer` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `minimum_redeem_points` int(11) DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `redeem_points_request`;
CREATE TABLE `redeem_points_request` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `redeem_offer_name` varchar(100) DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT 0,
  `redeem_points` int(11) DEFAULT 0,
  `status` int(11) DEFAULT 1,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `redeem_points_request_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `redeem_points_request_log`;
CREATE TABLE `redeem_points_request_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `redeem_offer_name` varchar(100) DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT 0,
  `redeem_points` int(11) DEFAULT 0,
  `status` int(11) DEFAULT 0,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `redeem_points_request_log_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `scratch_cards`;
CREATE TABLE `scratch_cards` (
  `scratch_cards_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(25) DEFAULT NULL,
  `exp_date` date DEFAULT NULL,
  `percentage` int(11) DEFAULT 0,
  `min_amount` int(11) DEFAULT 0,
  `max_amount` int(11) DEFAULT 0,
  `img` text DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`scratch_cards_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `service`;
CREATE TABLE `service` (
  `service_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `service_name` varchar(50) DEFAULT NULL,
  `service_image` text DEFAULT NULL,
  `service_arrangement` int(11) DEFAULT 0,
  PRIMARY KEY (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `service_status`;
CREATE TABLE `service_status` (
  `service_status_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `city_id` bigint(20) unsigned DEFAULT 0,
  `service_id` bigint(20) unsigned DEFAULT 0,
  PRIMARY KEY (`service_status_id`),
  KEY `service_status_city_id_foreign` (`city_id`),
  KEY `service_status_service_id_foreign` (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `shop`;
CREATE TABLE `shop` (
  `shop_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` varchar(30) DEFAULT NULL,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `city_id` bigint(20) unsigned DEFAULT 0,
  `area_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `service_id` bigint(20) unsigned DEFAULT 0,
  `owner_id` int(11) DEFAULT 0,
  `shop_image` text DEFAULT NULL,
  `banner_image` text DEFAULT NULL,
  `open_time` time DEFAULT NULL,
  `close_time` time DEFAULT NULL,
  `minimum_order` int(11) DEFAULT 0,
  `packing_charge` int(11) DEFAULT 0,
  `packing_check` int(11) DEFAULT 0,
  `product_packing_check` int(11) DEFAULT 0,
  `tax` int(11) DEFAULT 0,
  `for_two` int(11) DEFAULT 0,
  `tax_check` int(11) DEFAULT 0,
  `preparation_time` int(11) DEFAULT 0,
  `latitude` varchar(100) DEFAULT NULL,
  `longitude` varchar(100) DEFAULT NULL,
  `shop_address` text DEFAULT NULL,
  `shop_location` text DEFAULT NULL,
  `shop_description` text DEFAULT NULL,
  `license` varchar(100) DEFAULT NULL,
  `delivery_charge` int(11) DEFAULT 0,
  `minimum_distance` int(11) DEFAULT 0,
  `increment` int(11) DEFAULT 0,
  `delivery_type` int(11) DEFAULT 0,
  `free_delivery` int(11) DEFAULT 0,
  `percentage` int(11) DEFAULT 0,
  `amount` int(11) DEFAULT 0,
  `top_brand` int(11) DEFAULT 0,
  `exclusive` int(11) DEFAULT 0,
  `popular` int(11) DEFAULT 0,
  `serviceable_range` int(11) DEFAULT 0,
  `self_pickup_status` int(11) DEFAULT 0,
  `shop_no_delivery_charge_status` int(11) NOT NULL DEFAULT 0,
  `shop_status` int(11) DEFAULT 0,
  `deactivate_status` int(11) DEFAULT 0,
  `cuisine_id` varchar(50) DEFAULT '0',
  `top_brand_id` bigint(20) unsigned DEFAULT 0,
  `max_preparation_time` int(11) DEFAULT 0,
  `deal` text DEFAULT NULL,
  `title_web` text DEFAULT NULL,
  `keyword_web` text DEFAULT NULL,
  `tag_web` text DEFAULT NULL,
  `schema_web` text DEFAULT NULL,
  `url_web` text DEFAULT NULL,
  `wallet` int(11) DEFAULT 0,
  `total_wallet_earn` int(11) DEFAULT 0,
  `shop_on_notification` int(11) DEFAULT 0,
  `shop_discount` int(11) DEFAULT 0,
  `shop_discount_valid_upto` date DEFAULT NULL,
  PRIMARY KEY (`shop_id`),
  KEY `shop_login_id_foreign` (`login_id`),
  KEY `shop_city_id_foreign` (`city_id`),
  KEY `shop_area_id_foreign` (`area_id`),
  KEY `shop_service_id_foreign` (`service_id`),
  KEY `shop_top_brand_id_foreign` (`top_brand_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `shop_payment`;
CREATE TABLE `shop_payment` (
  `payment_id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `amount` int(11) DEFAULT 0,
  `shop_id` int(11) DEFAULT 0,
  `mode` int(11) DEFAULT 0,
  PRIMARY KEY (`payment_id`),
  KEY `shop_payment_shop_id_index` (`shop_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `shop_status_history`;
CREATE TABLE `shop_status_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `login_id` int(11) DEFAULT 0,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `shop_timing`;
CREATE TABLE `shop_timing` (
  `timing_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `shop_id` bigint(20) unsigned NOT NULL,
  `day_name` varchar(20) NOT NULL,
  `opening_time` time NOT NULL,
  `closing_time` time NOT NULL,
  PRIMARY KEY (`timing_id`),
  KEY `shop_shop_timing_id_foreign` (`shop_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `splash_banner`;
CREATE TABLE `splash_banner` (
  `splash_banner_id` int(11) NOT NULL AUTO_INCREMENT,
  `splash_banner_image` text DEFAULT NULL,
  `splash_banner_content` text DEFAULT NULL,
  `splash_banner_desc` text DEFAULT NULL,
  `splash_banner_status` int(11) DEFAULT 0,
  PRIMARY KEY (`splash_banner_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `surge_charge`;
CREATE TABLE `surge_charge` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `login_id` bigint(20) unsigned DEFAULT NULL,
  `charge` int(11) DEFAULT 0,
  `comment` text DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `surge_charge_login_id_foreign` (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `timer_control`;
CREATE TABLE `timer_control` (
  `timer_control_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `image` text DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`timer_control_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `timeslot`;
CREATE TABLE `timeslot` (
  `timeslot_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `intime` time NOT NULL,
  `outtime` time NOT NULL,
  PRIMARY KEY (`timeslot_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


DROP TABLE IF EXISTS `timing`;
CREATE TABLE `timing` (
  `timing_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `timing_name` varchar(100) DEFAULT NULL,
  `intime` time DEFAULT NULL,
  `outtime` time DEFAULT NULL,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `microgenn_id` text DEFAULT NULL,
  `bluekode_id` text DEFAULT NULL,
  PRIMARY KEY (`timing_id`),
  KEY `timing_login_id_foreign` (`login_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `timing_slab`;
CREATE TABLE `timing_slab` (
  `timing_slab_id` int(11) NOT NULL AUTO_INCREMENT,
  `timing_name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`timing_slab_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `tip_amount`;
CREATE TABLE `tip_amount` (
  `tip_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tip_amount` int(11) DEFAULT 0,
  PRIMARY KEY (`tip_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `tommorrow_timeslot`;
CREATE TABLE `tommorrow_timeslot` (
  `timeslot_id` int(11) NOT NULL AUTO_INCREMENT,
  `intime` time DEFAULT NULL,
  `outtime` time DEFAULT NULL,
  PRIMARY KEY (`timeslot_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


DROP TABLE IF EXISTS `top_brands`;
CREATE TABLE `top_brands` (
  `brand_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `brand_name` varchar(100) DEFAULT NULL,
  `brand_image` text DEFAULT NULL,
  `arrange` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`brand_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `unit`;
CREATE TABLE `unit` (
  `unit_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `unit_name` varchar(30) DEFAULT NULL,
  `unit_status` int(11) DEFAULT 0,
  PRIMARY KEY (`unit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `updated_by`;
CREATE TABLE `updated_by` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `updated_by` text DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `control` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `user_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_name` varchar(20) DEFAULT NULL,
  `shop_name` varchar(30) DEFAULT NULL,
  `user_phone_number` varchar(20) DEFAULT NULL,
  `user_alternate_phone_number` varchar(20) DEFAULT NULL,
  `user_email` varchar(50) DEFAULT NULL,
  `user_fcm_token` text DEFAULT NULL,
  `user_registration_date` date DEFAULT NULL,
  `user_otp` int(11) DEFAULT 0,
  `image` text DEFAULT NULL,
  `area_id` bigint(20) unsigned DEFAULT 0,
  `wallet` int(11) DEFAULT 0,
  `user_redeem_points` int(11) DEFAULT 0,
  `refresh_token` text DEFAULT NULL,
  `my_referal` varchar(25) DEFAULT NULL,
  `referal` varchar(25) DEFAULT NULL,
  `device` text DEFAULT NULL,
  `version_code` text DEFAULT NULL,
  `version_name` text DEFAULT NULL,
  `os` int(11) DEFAULT 0,
  `user_latitude` varchar(30) DEFAULT NULL,
  `user_longitude` varchar(30) DEFAULT NULL,
  `user_login_status` int(11) DEFAULT 1,
  PRIMARY KEY (`user_id`),
  KEY `user_area_id_foreign` (`area_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `user_address`;
CREATE TABLE `user_address` (
  `user_address_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT 0,
  `user_address_name` varchar(100) DEFAULT NULL,
  `user_address_details` text DEFAULT NULL,
  `user_address_landmark` text DEFAULT NULL,
  `user_address_latitude` text DEFAULT NULL,
  `user_address_longitude` text DEFAULT NULL,
  `user_mobile` varchar(50) DEFAULT NULL,
  `user_alternate_number` text DEFAULT NULL,
  `city_id` int(11) DEFAULT 0,
  PRIMARY KEY (`user_address_id`),
  KEY `user_address_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `user_scratch_list`;
CREATE TABLE `user_scratch_list` (
  `user_scratch_list` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT 0,
  `scratch_cards_id` bigint(20) unsigned DEFAULT 0,
  `delivered_order_id` bigint(20) unsigned DEFAULT 0,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  PRIMARY KEY (`user_scratch_list`),
  KEY `user_scratch_list_user_id_foreign` (`user_id`),
  KEY `user_scratch_list_scratch_cards_id_foreign` (`scratch_cards_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `wallet_history`;
CREATE TABLE `wallet_history` (
  `wallet_history_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT 0,
  `amount` int(11) DEFAULT 0,
  `commend` varchar(50) DEFAULT NULL,
  `type` int(11) DEFAULT 0,
  `status` int(11) DEFAULT 0,
  `order_id` bigint(20) unsigned DEFAULT 0,
  `refundComment` text DEFAULT NULL,
  `login_id` bigint(20) unsigned DEFAULT 0,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  PRIMARY KEY (`wallet_history_id`),
  KEY `wallet_history_user_id_foreign` (`user_id`),
  KEY `wallet_history_login_id_foreign` (`login_id`),
  KEY `wallet_history_order_id_foreign` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `webhook_log`;
CREATE TABLE `webhook_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `header` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


-- 2025-08-06 13:48:54
