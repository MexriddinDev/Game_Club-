/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.6-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: cyberclub
-- ------------------------------------------------------
-- Server version	11.8.6-MariaDB-5 from Ubuntu

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `bar_sale_items`
--

DROP TABLE IF EXISTS `bar_sale_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bar_sale_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `bar_sale_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(10) unsigned NOT NULL,
  `unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `profit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bar_sale_items_bar_sale_id_foreign` (`bar_sale_id`),
  KEY `bar_sale_items_product_id_foreign` (`product_id`),
  CONSTRAINT `bar_sale_items_bar_sale_id_foreign` FOREIGN KEY (`bar_sale_id`) REFERENCES `bar_sales` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bar_sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bar_sale_items`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `bar_sale_items` WRITE;
/*!40000 ALTER TABLE `bar_sale_items` DISABLE KEYS */;
INSERT INTO `bar_sale_items` VALUES
(1,1,4,'Chips',3,7000.00,12000.00,36000.00,15000.00,'2026-06-01 00:24:07','2026-06-01 00:24:07'),
(2,2,4,'Chips',1,7000.00,12000.00,12000.00,5000.00,'2026-06-01 06:43:56','2026-06-01 06:43:56'),
(3,3,4,'Chips',1,7000.00,12000.00,12000.00,5000.00,'2026-06-01 07:47:12','2026-06-01 07:47:12'),
(4,4,4,'Chips',1,7000.00,12000.00,12000.00,5000.00,'2026-06-04 07:36:26','2026-06-04 07:36:26'),
(5,5,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-06-04 07:36:37','2026-06-04 07:36:37'),
(6,6,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-06-04 22:57:44','2026-06-04 22:57:44'),
(7,7,7,'olma',8,10000.00,20000.00,160000.00,80000.00,'2026-06-15 12:50:49','2026-06-15 12:50:49'),
(8,8,6,'ddd',1,100000.00,20000.00,20000.00,-80000.00,'2026-07-01 22:37:43','2026-07-01 22:37:43'),
(9,9,6,'ddd',1,100000.00,20000.00,20000.00,-80000.00,'2026-07-01 22:45:41','2026-07-01 22:45:41'),
(10,10,7,'olma',4,10000.00,20000.00,80000.00,40000.00,'2026-07-14 00:47:28','2026-07-14 00:47:28'),
(11,11,7,'olma',4,10000.00,20000.00,80000.00,40000.00,'2026-07-14 00:48:34','2026-07-14 00:48:34'),
(12,12,7,'olma',3,10000.00,20000.00,60000.00,30000.00,'2026-07-14 00:48:58','2026-07-14 00:48:58'),
(13,13,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-07-14 01:06:08','2026-07-14 01:06:08'),
(14,14,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-07-15 00:48:24','2026-07-15 00:48:24'),
(15,15,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-07-15 01:02:35','2026-07-15 01:02:35'),
(16,16,7,'olma',3,10000.00,20000.00,60000.00,30000.00,'2026-07-15 01:02:48','2026-07-15 01:02:48');
/*!40000 ALTER TABLE `bar_sale_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `bar_sales`
--

DROP TABLE IF EXISTS `bar_sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bar_sales` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `profit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(255) NOT NULL,
  `paid_at` datetime NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bar_sales_user_id_foreign` (`user_id`),
  KEY `bar_sales_payment_method_index` (`payment_method`),
  KEY `bar_sales_paid_at_index` (`paid_at`),
  CONSTRAINT `bar_sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bar_sales`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `bar_sales` WRITE;
/*!40000 ALTER TABLE `bar_sales` DISABLE KEYS */;
INSERT INTO `bar_sales` VALUES
(1,1,36000.00,15000.00,'cash','2026-06-01 05:24:07',NULL,'2026-06-01 00:24:07','2026-06-01 00:24:07'),
(2,2,12000.00,5000.00,'cash','2026-06-01 11:43:56',NULL,'2026-06-01 06:43:56','2026-06-01 06:43:56'),
(3,1,12000.00,5000.00,'cash','2026-06-01 12:47:12',NULL,'2026-06-01 07:47:12','2026-06-01 07:47:12'),
(4,1,12000.00,5000.00,'cash','2026-06-04 12:36:26',NULL,'2026-06-04 07:36:26','2026-06-04 07:36:26'),
(5,1,20000.00,10000.00,'cash','2026-06-04 12:36:37',NULL,'2026-06-04 07:36:37','2026-06-04 07:36:37'),
(6,1,20000.00,10000.00,'cash','2026-06-05 03:57:44',NULL,'2026-06-04 22:57:44','2026-06-04 22:57:44'),
(7,1,160000.00,80000.00,'cash','2026-06-15 17:50:49',NULL,'2026-06-15 12:50:49','2026-06-15 12:50:49'),
(8,1,20000.00,-80000.00,'cash','2026-07-02 03:37:43',NULL,'2026-07-01 22:37:43','2026-07-01 22:37:43'),
(9,1,20000.00,-80000.00,'cash','2026-07-02 03:45:41',NULL,'2026-07-01 22:45:41','2026-07-01 22:45:41'),
(10,1,80000.00,40000.00,'cash','2026-07-14 05:47:28','Computer sale: #2 PC-2','2026-07-14 00:47:28','2026-07-14 00:47:28'),
(11,1,80000.00,40000.00,'cash','2026-07-14 05:48:34','Computer sale: #12 PC-12','2026-07-14 00:48:34','2026-07-14 00:48:34'),
(12,1,60000.00,30000.00,'cash','2026-07-14 05:48:58','Computer sale: #13 PC-13','2026-07-14 00:48:58','2026-07-14 00:48:58'),
(13,2,20000.00,10000.00,'cash','2026-07-14 11:05:32','Computer sale: #1 PC-1','2026-07-14 01:06:08','2026-07-14 01:06:08'),
(14,1,20000.00,10000.00,'cash','2026-07-14 05:22:13','Computer sale: #4 PC-4','2026-07-15 00:48:24','2026-07-15 00:48:24'),
(15,1,20000.00,10000.00,'cash','2026-07-15 06:02:35',NULL,'2026-07-15 01:02:35','2026-07-15 01:02:35'),
(16,1,60000.00,30000.00,'cash','2026-07-15 06:02:45','Computer sale: #9 PC-9','2026-07-15 01:02:48','2026-07-15 01:02:48');
/*!40000 ALTER TABLE `bar_sales` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `computer_session_items`
--

DROP TABLE IF EXISTS `computer_session_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `computer_session_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `computer_session_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(10) unsigned NOT NULL,
  `unit_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `line_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `profit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `computer_session_items_computer_session_id_foreign` (`computer_session_id`),
  KEY `computer_session_items_product_id_foreign` (`product_id`),
  CONSTRAINT `computer_session_items_computer_session_id_foreign` FOREIGN KEY (`computer_session_id`) REFERENCES `computer_sessions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `computer_session_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `computer_session_items`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `computer_session_items` WRITE;
/*!40000 ALTER TABLE `computer_session_items` DISABLE KEYS */;
INSERT INTO `computer_session_items` VALUES
(1,1,4,'Chips',3,7000.00,12000.00,36000.00,15000.00,'2026-07-13 22:54:38','2026-07-13 22:54:38'),
(2,2,4,'Chips',3,7000.00,12000.00,36000.00,15000.00,'2026-07-13 22:55:21','2026-07-13 22:55:21'),
(3,1,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-07-13 23:32:09','2026-07-13 23:32:09'),
(4,3,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-07-13 23:32:38','2026-07-13 23:32:38'),
(5,3,7,'olma',2,10000.00,20000.00,40000.00,20000.00,'2026-07-13 23:32:50','2026-07-13 23:32:50'),
(6,3,7,'olma',2,10000.00,20000.00,40000.00,20000.00,'2026-07-13 23:32:59','2026-07-13 23:32:59'),
(7,3,5,'Snickers',1,8000.00,13000.00,13000.00,5000.00,'2026-07-13 23:33:06','2026-07-13 23:33:06'),
(8,2,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-07-13 23:33:21','2026-07-13 23:33:21'),
(9,5,1,'Coca-Cola 0.5L',3,6000.00,9000.00,27000.00,9000.00,'2026-07-13 23:44:30','2026-07-13 23:44:30'),
(10,4,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-07-13 23:46:01','2026-07-13 23:46:01'),
(11,4,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-07-13 23:46:15','2026-07-13 23:46:15'),
(12,4,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-07-13 23:46:21','2026-07-13 23:46:21'),
(13,2,2,'Pepsi 0.5L',1,6000.00,9000.00,9000.00,3000.00,'2026-07-13 23:46:35','2026-07-13 23:46:35'),
(14,4,2,'Pepsi 0.5L',1,6000.00,9000.00,9000.00,3000.00,'2026-07-13 23:46:46','2026-07-13 23:46:46'),
(15,4,2,'Pepsi 0.5L',1,6000.00,9000.00,9000.00,3000.00,'2026-07-13 23:46:50','2026-07-13 23:46:50'),
(16,2,2,'Pepsi 0.5L',1,6000.00,9000.00,9000.00,3000.00,'2026-07-13 23:47:01','2026-07-13 23:47:01'),
(17,2,2,'Pepsi 0.5L',1,6000.00,9000.00,9000.00,3000.00,'2026-07-13 23:47:05','2026-07-13 23:47:05'),
(18,2,4,'Chips',2,7000.00,12000.00,24000.00,10000.00,'2026-07-13 23:47:11','2026-07-13 23:47:11'),
(19,2,6,'ddd',1,100000.00,20000.00,20000.00,-80000.00,'2026-07-13 23:47:21','2026-07-13 23:47:21'),
(20,4,6,'ddd',1,100000.00,20000.00,20000.00,-80000.00,'2026-07-13 23:47:31','2026-07-13 23:47:31'),
(21,8,7,'olma',4,10000.00,20000.00,80000.00,40000.00,'2026-07-14 00:31:26','2026-07-14 00:31:26'),
(22,8,2,'Pepsi 0.5L',2,6000.00,9000.00,18000.00,6000.00,'2026-07-14 00:31:33','2026-07-14 00:31:33'),
(23,9,7,'olma',11,10000.00,20000.00,220000.00,110000.00,'2026-07-14 00:42:50','2026-07-14 00:42:50'),
(24,10,7,'olma',4,10000.00,20000.00,80000.00,40000.00,'2026-07-14 00:47:28','2026-07-14 00:47:28'),
(25,11,7,'olma',4,10000.00,20000.00,80000.00,40000.00,'2026-07-14 00:48:34','2026-07-14 00:48:34'),
(26,12,7,'olma',3,10000.00,20000.00,60000.00,30000.00,'2026-07-14 00:48:58','2026-07-14 00:48:58'),
(27,13,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-07-14 01:06:08','2026-07-14 01:06:08'),
(28,6,7,'olma',1,10000.00,20000.00,20000.00,10000.00,'2026-07-15 00:48:24','2026-07-15 00:48:24'),
(29,18,7,'olma',3,10000.00,20000.00,60000.00,30000.00,'2026-07-15 01:02:48','2026-07-15 01:02:48');
/*!40000 ALTER TABLE `computer_session_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `computer_sessions`
--

DROP TABLE IF EXISTS `computer_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `computer_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `computer_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `opened_at` datetime NOT NULL,
  `closed_at` datetime DEFAULT NULL,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `profit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `computer_sessions_computer_id_foreign` (`computer_id`),
  KEY `computer_sessions_user_id_foreign` (`user_id`),
  KEY `computer_sessions_opened_at_index` (`opened_at`),
  KEY `computer_sessions_closed_at_index` (`closed_at`),
  CONSTRAINT `computer_sessions_computer_id_foreign` FOREIGN KEY (`computer_id`) REFERENCES `computers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `computer_sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `computer_sessions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `computer_sessions` WRITE;
/*!40000 ALTER TABLE `computer_sessions` DISABLE KEYS */;
INSERT INTO `computer_sessions` VALUES
(1,1,1,'2026-07-14 03:54:23','2026-07-14 04:32:21',56000.00,25000.00,'2026-07-13 22:54:23','2026-07-13 23:32:21'),
(2,2,1,'2026-07-14 03:54:58','2026-07-14 05:47:06',127000.00,-36000.00,'2026-07-13 22:54:58','2026-07-14 00:47:06'),
(3,1,1,'2026-07-14 04:32:29','2026-07-14 04:33:11',113000.00,55000.00,'2026-07-13 23:32:29','2026-07-13 23:33:11'),
(4,3,1,'2026-07-14 04:34:16',NULL,98000.00,-44000.00,'2026-07-13 23:34:16','2026-07-13 23:47:31'),
(5,4,1,'2026-07-14 04:44:28','2026-07-14 04:44:57',27000.00,9000.00,'2026-07-13 23:44:28','2026-07-13 23:44:57'),
(6,4,1,'2026-07-14 05:22:13','2026-07-15 05:48:27',20000.00,10000.00,'2026-07-14 00:22:13','2026-07-15 00:48:27'),
(7,5,1,'2026-07-14 05:30:45','2026-07-14 05:30:47',0.00,0.00,'2026-07-14 00:30:45','2026-07-14 00:30:47'),
(8,5,1,'2026-07-14 05:31:25','2026-07-14 05:42:32',98000.00,46000.00,'2026-07-14 00:31:25','2026-07-14 00:42:32'),
(9,5,1,'2026-07-14 05:42:44','2026-07-14 05:42:53',220000.00,110000.00,'2026-07-14 00:42:44','2026-07-14 00:42:53'),
(10,2,1,'2026-07-14 05:47:23','2026-07-14 05:47:31',80000.00,40000.00,'2026-07-14 00:47:23','2026-07-14 00:47:31'),
(11,12,1,'2026-07-14 05:48:30','2026-07-14 05:48:39',80000.00,40000.00,'2026-07-14 00:48:30','2026-07-14 00:48:39'),
(12,13,1,'2026-07-14 05:48:56','2026-07-14 05:49:00',60000.00,30000.00,'2026-07-14 00:48:56','2026-07-14 00:49:00'),
(13,1,2,'2026-07-14 06:05:32','2026-07-14 06:06:12',20000.00,10000.00,'2026-07-14 01:05:32','2026-07-14 01:06:12'),
(14,2,1,'2026-07-15 05:30:18',NULL,0.00,0.00,'2026-07-15 00:30:18','2026-07-15 00:30:18'),
(15,8,1,'2026-07-15 05:38:10',NULL,0.00,0.00,'2026-07-15 00:38:10','2026-07-15 00:38:10'),
(16,4,1,'2026-07-15 05:48:34','2026-07-15 05:48:39',0.00,0.00,'2026-07-15 00:48:34','2026-07-15 00:48:39'),
(17,4,1,'2026-07-15 05:48:40',NULL,0.00,0.00,'2026-07-15 00:48:40','2026-07-15 00:48:40'),
(18,9,1,'2026-07-15 06:02:45','2026-07-15 06:02:51',60000.00,30000.00,'2026-07-15 01:02:45','2026-07-15 01:02:51'),
(19,5,1,'2026-07-15 06:11:18',NULL,0.00,0.00,'2026-07-15 01:11:18','2026-07-15 01:11:18'),
(20,10,1,'2026-07-15 06:11:28',NULL,0.00,0.00,'2026-07-15 01:11:28','2026-07-15 01:11:28'),
(21,9,1,'2026-07-15 06:11:37',NULL,0.00,0.00,'2026-07-15 01:11:37','2026-07-15 01:11:37');
/*!40000 ALTER TABLE `computer_sessions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `computers`
--

DROP TABLE IF EXISTS `computers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `computers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `desk_id` bigint(20) unsigned NOT NULL,
  `label` varchar(255) NOT NULL,
  `number` int(10) unsigned NOT NULL,
  `side` varchar(20) NOT NULL,
  `position_index` tinyint(3) unsigned NOT NULL,
  `hourly_rate` decimal(12,2) NOT NULL DEFAULT 10000.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `computers_number_unique` (`number`),
  KEY `computers_desk_id_foreign` (`desk_id`),
  KEY `computers_side_index` (`side`),
  KEY `computers_is_active_index` (`is_active`),
  CONSTRAINT `computers_desk_id_foreign` FOREIGN KEY (`desk_id`) REFERENCES `desks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `computers`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `computers` WRITE;
/*!40000 ALTER TABLE `computers` DISABLE KEYS */;
INSERT INTO `computers` VALUES
(1,1,'PC-1',1,'north',1,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(2,1,'PC-2',2,'north',2,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(3,1,'PC-3',3,'north',3,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(4,1,'PC-4',4,'north',4,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(5,1,'PC-5',5,'north',5,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(6,1,'PC-6',6,'south',1,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(7,1,'PC-7',7,'south',2,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(8,1,'PC-8',8,'south',3,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(9,1,'PC-9',9,'south',4,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(10,1,'PC-10',10,'south',5,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(11,2,'PC-11',11,'north',1,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(12,2,'PC-12',12,'north',2,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(13,2,'PC-13',13,'north',3,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(14,2,'PC-14',14,'north',4,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(15,2,'PC-15',15,'north',5,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(16,2,'PC-16',16,'south',1,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(17,2,'PC-17',17,'south',2,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(18,2,'PC-18',18,'south',3,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(19,2,'PC-19',19,'south',4,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09'),
(20,2,'PC-20',20,'south',5,10000.00,1,'2026-05-22 06:44:09','2026-05-22 06:44:09');
/*!40000 ALTER TABLE `computers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `desks`
--

DROP TABLE IF EXISTS `desks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `desks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `columns_count` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 1,
  `room_zone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `desks_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `desks`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `desks` WRITE;
/*!40000 ALTER TABLE `desks` DISABLE KEYS */;
INSERT INTO `desks` VALUES
(1,'Stol A','A',5,1,'5m × 10m xonaning chap zonasi','2026-05-22 06:44:09','2026-05-22 06:44:09'),
(2,'Stol B','B',5,2,'5m × 10m xonaning o‘ng zonasi','2026-05-22 06:44:09','2026-05-22 06:44:09');
/*!40000 ALTER TABLE `desks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_05_20_000001_add_role_phone_to_users_table',1),
(5,'2026_05_20_000002_create_desks_table',1),
(6,'2026_05_20_000003_create_computers_table',1),
(7,'2026_05_20_000004_create_reservations_table',1),
(8,'2026_05_20_000005_create_products_table',1),
(9,'2026_05_20_000006_create_bar_sales_table',1),
(10,'2026_05_20_000007_create_bar_sale_items_table',1),
(11,'2026_05_20_000008_create_settings_table',1),
(12,'2026_06_04_093929_add_image_path_to_products_table',2),
(13,'2026_06_04_095245_add_role_to_users_table',3),
(14,'2026_07_14_000001_create_computer_sessions_table',3),
(15,'2026_07_14_000002_create_computer_session_items_table',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `cost_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  KEY `products_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,'Coca-Cola 0.5L','COLA-05',NULL,NULL,6000.00,9000.00,47,1,'2026-05-22 06:44:09','2026-07-13 23:44:30'),
(2,'Pepsi 0.5L','PEPSI-05',NULL,NULL,6000.00,9000.00,43,1,'2026-05-22 06:44:09','2026-07-14 00:31:33'),
(3,'Suv 0.5L','WATER-05',NULL,NULL,2500.00,5000.00,80,1,'2026-05-22 06:44:09','2026-06-04 05:36:52'),
(4,'Chips','CHIPS-01',NULL,NULL,7000.00,12000.00,31,1,'2026-05-22 06:44:09','2026-07-13 23:47:11'),
(5,'Snickers','SNICKERS-01',NULL,NULL,8000.00,13000.00,34,1,'2026-05-22 06:44:09','2026-07-13 23:33:06'),
(6,'ddd','df',NULL,NULL,100000.00,20000.00,6,1,'2026-06-01 07:32:35','2026-07-13 23:47:31'),
(7,'olma','1',NULL,'products/rB4ITZ2zEZWdmtuSkAXmdccn1D7dkq0IRzAzOZiA.png',10000.00,20000.00,66,1,'2026-06-04 04:43:44','2026-07-15 01:02:48');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `computer_id` bigint(20) unsigned NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(255) DEFAULT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(255) DEFAULT NULL,
  `receipt_path` varchar(255) DEFAULT NULL,
  `customer_note` text DEFAULT NULL,
  `admin_note` text DEFAULT NULL,
  `created_by_id` bigint(20) unsigned DEFAULT NULL,
  `approved_by_id` bigint(20) unsigned DEFAULT NULL,
  `canceled_by_id` bigint(20) unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `canceled_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reservations_created_by_id_foreign` (`created_by_id`),
  KEY `reservations_approved_by_id_foreign` (`approved_by_id`),
  KEY `reservations_canceled_by_id_foreign` (`canceled_by_id`),
  KEY `reservations_computer_id_status_starts_at_ends_at_index` (`computer_id`,`status`,`starts_at`,`ends_at`),
  KEY `reservations_starts_at_index` (`starts_at`),
  KEY `reservations_ends_at_index` (`ends_at`),
  KEY `reservations_status_index` (`status`),
  KEY `reservations_payment_method_index` (`payment_method`),
  KEY `reservations_approved_at_index` (`approved_at`),
  CONSTRAINT `reservations_approved_by_id_foreign` FOREIGN KEY (`approved_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reservations_canceled_by_id_foreign` FOREIGN KEY (`canceled_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reservations_computer_id_foreign` FOREIGN KEY (`computer_id`) REFERENCES `computers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reservations_created_by_id_foreign` FOREIGN KEY (`created_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES
(1,4,'Mehriddin','+99898555555','2026-06-01 12:00:00','2026-06-01 13:00:00','approved',10000.00,'card_transfer','receipts/CMO88izIax7TmjdxXps5s2WlSz7HU7VGiNiwBj5g.png',NULL,NULL,NULL,2,NULL,'2026-06-01 12:31:24',NULL,'2026-06-01 07:30:07','2026-06-01 07:31:24'),
(2,1,'Mehriddin','944866308','2026-06-01 12:00:00','2026-06-01 13:00:00','approved',10000.00,'cash',NULL,NULL,NULL,1,1,NULL,'2026-06-01 12:32:47',NULL,'2026-06-01 07:32:47','2026-06-01 07:32:47'),
(3,14,'Mehriddin','944866308','2026-06-01 12:00:00','2026-06-01 13:00:00','approved',10000.00,'card_transfer','receipts/2vPta6bOUMCCFBwGMCZHfBcWK6qJHHNJ6VROFswW.png',NULL,NULL,NULL,3,NULL,'2026-06-04 10:55:52',NULL,'2026-06-01 07:52:33','2026-06-04 05:55:52');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
(1,'salon_name','ZEUS GAME CLUB'),
(2,'salon_phone','+998 94 849 26 23'),
(3,'payment_card_number','9860 1201 1746 7106');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Super Admin','Jovik995@mail.ru',NULL,'$2y$12$td13YM8tw2zIku8pEGDupuBsle1nkjjEDw/1JvStLhV/TrpN.r45q',NULL,'2026-05-22 06:44:09','2026-06-04 05:36:52','+998 90 000 00 01','super_admin'),
(2,'Admin','Admin@mail.ru',NULL,'$2y$12$8txRjQJTVvw5DJMLV2kEGekh6GIMR9PEC5Tg2XZ57vJwZ1hWAYu8e',NULL,'2026-05-22 06:44:09','2026-06-04 05:36:52','+998 90 000 00 02','admin'),
(3,'aziz','mehriddinnuriddinov12@gmail.com',NULL,'$2y$12$LJo7rThxDLUXHG60BQZBGup7G6VwybrNTDh.n78ZPE01ASrdzKW1G',NULL,'2026-06-04 05:55:21','2026-06-04 05:55:21',NULL,'admin');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-07-16  9:31:41
