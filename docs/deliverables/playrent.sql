-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: playrent_test
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `identity_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `identity_type` enum('ktp','sim','kartu_pelajar','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ktp',
  `address` text COLLATE utf8mb4_unicode_ci,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_code_unique` (`code`),
  UNIQUE KEY `customers_user_id_unique` (`user_id`),
  CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,3,'CUST-202612-0001','Pelanggan PlayRent','081234567892','3201010101010001','ktp','Jl. Pelanggan Setia No. 10, Jakarta Selatan',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(2,NULL,'CUST-202612-0002','Dimas Anggara','081211112222','3171012304950002','ktp','Jl. Fatmawati No. 12, Jakarta Selatan','Pelanggan reguler akhir pekan, suka main FIFA/FC 24.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(3,NULL,'CUST-202612-0003','Rizky Ramadhan','081322223333','950412345678','sim','Jl. Margonda Raya No. 45, Depok','Peminjam langganan PS4 Pro.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(4,NULL,'CUST-202612-0004','Kevin Sanjaya','081933334444','SMA-2026-089','kartu_pelajar','Kompleks Griya Asri Blok B3, Tangerang','Pelajar SMA, biasa datang sore hari sepulang sekolah.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(5,NULL,'CUST-202612-0005','Farhan Alamsyah','085744445555','3275011108980004','ktp','Jl. Ahmad Yani No. 8, Bekasi','Penggemar game RPG dan petualangan di PS5.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(6,NULL,'CUST-202612-0006','Putra Wijaya','087855556666','980187654321','sim','Jl. Tebet Timur Dalam No. 19, Jakarta Selatan','Sering datang bersama teman kantor.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(7,NULL,'CUST-202612-0007','Ahmad Fauzi','081298761234','3174051206970001','ktp','Jl. Salemba Tengah No. 22, Jakarta Pusat','Member turnamen e-Football bulanan.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(8,NULL,'CUST-202612-0008','Bayu Pratama','085691234567','960712398456','sim','Jl. Rawamangun Muka No. 5, Jakarta Timur','Langganan sewa malam hari di akhir pekan.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(9,NULL,'CUST-202612-0009','Doni Kusuma','081389012345','3276011409960003','ktp','Jl. Cinere Raya No. 10, Depok','Sering booking konsol PS5 VIP.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(10,NULL,'CUST-202612-0010','Eko Prasetyo','087712348901','970223412567','sim','Jl. Kelapa Gading Boulevard No. 88, Jakarta Utara','Penggemar game balap Gran Turismo 7.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(11,NULL,'CUST-202612-0011','Fajar Nugraha','081809876543','SMK-2026-112','kartu_pelajar','Jl. Bendungan Hilir No. 14, Jakarta Pusat','Pelajar SMK jurusan Rekayasa Perangkat Lunak.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(12,NULL,'CUST-202612-0012','Gilang Ramadhan','082134567890','3175021803990005','ktp','Jl. Cempaka Putih Barat No. 31, Jakarta Pusat','Suka main game petualangan God of War.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(13,NULL,'CUST-202612-0013','Hendra Saputra','083890123456','940819874563','sim','Jl. Kemang Raya No. 18, Jakarta Selatan','Pelanggan VIP mingguan.','2026-12-10 01:34:51','2026-12-10 01:34:51');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_29_231302_create_permission_tables',1),(5,'2026_11_30_061938_create_customers_table',1),(6,'2026_11_30_063513_create_units_table',1),(7,'2026_11_30_064125_create_rental_packages_table',1),(8,'2026_11_30_065500_create_rentals_table',1),(9,'2026_11_30_072000_create_payments_table',1),(10,'2026_12_09_193200_add_started_at_to_rentals_table',1),(11,'2026_12_09_193500_add_tariff_snapshots_to_rentals_table',1),(12,'2026_12_10_081800_add_refund_support_to_payments_and_rentals',1),(13,'2026_12_10_082000_create_rental_status_logs_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (1,'App\\Models\\User',1),(2,'App\\Models\\User',2),(3,'App\\Models\\User',3);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `payment_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('payment','refund') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'payment',
  `rental_id` bigint unsigned NOT NULL,
  `cashier_id` bigint unsigned DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `cash_tendered` decimal(12,2) DEFAULT NULL,
  `cash_change` decimal(12,2) DEFAULT NULL,
  `payment_method` enum('cash','transfer','qris') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `payment_date` datetime NOT NULL,
  `reference_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `refund_reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_payment_code_unique` (`payment_code`),
  KEY `payments_cashier_id_foreign` (`cashier_id`),
  KEY `idx_payments_rental` (`rental_id`,`payment_date`),
  KEY `idx_payments_date` (`payment_date`),
  CONSTRAINT `payments_cashier_id_foreign` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payments_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,'PAY-20261204-0001','payment',1,2,40000.00,40000.00,0.00,'cash','2026-12-04 13:00:00',NULL,'Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(2,'PAY-20261204-0002','payment',2,2,35000.00,NULL,0.00,'transfer','2026-12-04 16:00:00','TRF-BCA-737703','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(3,'PAY-20261204-0003','payment',3,2,25000.00,NULL,0.00,'qris','2026-12-04 19:00:00','QRIS-GOPAY-377264','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(4,'PAY-20261205-0004','payment',4,2,40000.00,40000.00,0.00,'cash','2026-12-05 13:00:00',NULL,'Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(5,'PAY-20261205-0005','payment',5,2,105000.00,NULL,0.00,'transfer','2026-12-05 16:00:00','TRF-BCA-650243','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(6,'PAY-20261205-0006','payment',6,2,80000.00,NULL,0.00,'qris','2026-12-05 19:00:00','QRIS-GOPAY-603880','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(7,'PAY-20261206-0007','payment',7,2,80000.00,80000.00,0.00,'cash','2026-12-06 13:00:00',NULL,'Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(8,'PAY-20261206-0008','payment',8,2,60000.00,NULL,0.00,'transfer','2026-12-06 16:00:00','TRF-BCA-845289','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(9,'PAY-20261206-0009','payment',9,2,10000.00,NULL,0.00,'qris','2026-12-06 19:00:00','QRIS-GOPAY-996207','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(10,'PAY-20261207-0010','payment',10,2,45000.00,50000.00,5000.00,'cash','2026-12-07 13:00:00',NULL,'Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(11,'PAY-20261207-0011','payment',11,2,105000.00,NULL,0.00,'transfer','2026-12-07 16:00:00','TRF-BCA-397767','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(12,'PAY-20261207-0012','payment',12,2,80000.00,NULL,0.00,'qris','2026-12-07 19:00:00','QRIS-GOPAY-579563','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(13,'PAY-20261208-0013','payment',13,2,10000.00,10000.00,0.00,'cash','2026-12-08 13:00:00',NULL,'Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(14,'PAY-20261208-0014','payment',14,2,35000.00,NULL,0.00,'transfer','2026-12-08 16:00:00','TRF-BCA-266329','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(15,'PAY-20261208-0015','payment',15,2,15000.00,NULL,0.00,'qris','2026-12-08 19:00:00','QRIS-GOPAY-981907','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(16,'PAY-20261209-0016','payment',16,2,15000.00,20000.00,5000.00,'cash','2026-12-09 13:00:00',NULL,'Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(17,'PAY-20261209-0017','payment',17,2,25000.00,NULL,0.00,'transfer','2026-12-09 16:00:00','TRF-BCA-318600','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(18,'PAY-20261209-0018','payment',18,2,7000.00,NULL,0.00,'qris','2026-12-09 19:00:00','QRIS-GOPAY-134981','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(19,'PAY-20261210-0019','payment',19,2,15000.00,20000.00,5000.00,'cash','2026-12-10 09:00:00',NULL,'Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(20,'PAY-20261210-0020','payment',20,2,40000.00,NULL,0.00,'transfer','2026-12-10 08:04:51','TRF-BCA-527578','Pembayaran lunas terverifikasi via kasir outlet.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'users.view','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(2,'users.create','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(3,'users.edit','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(4,'users.delete','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(5,'roles.view','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(6,'roles.create','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(7,'roles.edit','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(8,'roles.delete','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(9,'permissions.manage','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(10,'units.view','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(11,'units.create','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(12,'units.edit','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(13,'units.delete','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(14,'units.status.update','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(15,'packages.view','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(16,'packages.create','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(17,'packages.edit','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(18,'packages.delete','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(19,'games.view','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(20,'games.manage','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(21,'customers.view','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(22,'customers.create','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(23,'customers.edit','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(24,'customers.delete','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(25,'rentals.view','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(26,'rentals.create','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(27,'rentals.start','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(28,'rentals.finish','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(29,'rentals.extend','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(30,'rentals.cancel','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(31,'rentals.delete','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(32,'payments.view','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(33,'payments.create','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(34,'payments.receipt','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(35,'dashboard.admin','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(36,'dashboard.cashier','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(37,'dashboard.customer','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(38,'reports.view','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(39,'reports.export','web','2026-12-10 01:34:50','2026-12-10 01:34:50');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rental_packages`
--

DROP TABLE IF EXISTS `rental_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rental_packages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `console_type` enum('PS3','PS4','PS5','all') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `duration_hours` smallint unsigned NOT NULL DEFAULT '1',
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `hourly_overdue_penalty` decimal(12,2) NOT NULL DEFAULT '0.00',
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_packages_active_type` (`is_active`,`console_type`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rental_packages`
--

LOCK TABLES `rental_packages` WRITE;
/*!40000 ALTER TABLE `rental_packages` DISABLE KEYS */;
INSERT INTO `rental_packages` VALUES (1,'Paket Reguler 1 Jam PS5','PS5',1,15000.00,20000.00,'Sewa santai konsol PS5 per 1 jam. Gratis 2 controller DualSense.',1,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(2,'Paket Mabar 3 Jam PS5','PS5',3,40000.00,20000.00,'Paket hemat main bersama 3 jam non-stop konsol PlayStation 5.',1,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(3,'Paket Reguler 1 Jam PS4','PS4',1,10000.00,15000.00,'Sewa standar konsol PlayStation 4 per jam dengan layar TV 43 inch.',1,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(4,'Paket Begadang 5 Jam PS4','PS4',5,45000.00,15000.00,'Paket panjang 5 jam untuk petualangan game cerita atau turnamen kecil.',1,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(5,'Paket Reguler 1 Jam PS3','PS3',1,7000.00,10000.00,'Sewa murah bernostalgia dengan game-game klasik PS3 terpopuler.',1,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(6,'Paket Nostalgia 4 Jam PS3','PS3',4,25000.00,10000.00,'Puas bernostalgia 4 jam main game PS3 hemat dan seru.',1,'2026-12-10 01:34:51','2026-12-10 01:34:51'),(7,'Paket Turnamen 6 Jam (Semua Konsol)','all',6,80000.00,25000.00,'Paket maraton 6 jam dapat digunakan untuk stasiun konsol mana pun.',1,'2026-12-10 01:34:51','2026-12-10 01:34:51');
/*!40000 ALTER TABLE `rental_packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rental_status_logs`
--

DROP TABLE IF EXISTS `rental_status_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rental_status_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rental_id` bigint unsigned NOT NULL,
  `from_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `rental_status_logs_user_id_foreign` (`user_id`),
  KEY `idx_rental_status_logs_rental` (`rental_id`,`created_at`),
  CONSTRAINT `rental_status_logs_rental_id_foreign` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rental_status_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rental_status_logs`
--

LOCK TABLES `rental_status_logs` WRITE;
/*!40000 ALTER TABLE `rental_status_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `rental_status_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rentals`
--

DROP TABLE IF EXISTS `rentals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rentals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rental_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `unit_id` bigint unsigned NOT NULL,
  `package_id` bigint unsigned NOT NULL,
  `cashier_id` bigint unsigned DEFAULT NULL,
  `rental_type` enum('walk_in','booking') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'walk_in',
  `start_time` datetime NOT NULL,
  `started_at` datetime DEFAULT NULL,
  `planned_end_time` datetime NOT NULL,
  `actual_end_time` datetime DEFAULT NULL,
  `package_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `package_duration_hours` smallint unsigned DEFAULT NULL,
  `hourly_overdue_penalty` decimal(12,2) DEFAULT NULL,
  `additional_hours` smallint unsigned NOT NULL DEFAULT '0',
  `additional_fee` decimal(12,2) NOT NULL DEFAULT '0.00',
  `overdue_minutes` int unsigned NOT NULL DEFAULT '0',
  `penalty_fee` decimal(12,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('booked','in_progress','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'booked',
  `payment_status` enum('unpaid','partially_paid','paid','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `cancellation_reason` text COLLATE utf8mb4_unicode_ci,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rentals_rental_code_unique` (`rental_code`),
  KEY `rentals_package_id_foreign` (`package_id`),
  KEY `rentals_cashier_id_foreign` (`cashier_id`),
  KEY `idx_rentals_schedule_conflict` (`unit_id`,`status`,`start_time`,`planned_end_time`),
  KEY `idx_rentals_customer` (`customer_id`,`status`),
  KEY `idx_rentals_status_payment` (`status`,`payment_status`),
  KEY `idx_rentals_start_time` (`start_time`),
  CONSTRAINT `rentals_cashier_id_foreign` FOREIGN KEY (`cashier_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `rentals_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `rentals_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `rental_packages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `rentals_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rentals`
--

LOCK TABLES `rentals` WRITE;
/*!40000 ALTER TABLE `rentals` DISABLE KEYS */;
INSERT INTO `rentals` VALUES (1,'TRX-20261204-0001',10,4,2,2,'walk_in','2026-12-04 13:00:00',NULL,'2026-12-04 16:00:00','2026-12-04 16:00:00',40000.00,NULL,NULL,0,0.00,0,0.00,0.00,40000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(2,'TRX-20261204-0002',2,1,1,2,'walk_in','2026-12-04 16:00:00',NULL,'2026-12-04 17:00:00','2026-12-04 18:15:00',15000.00,NULL,NULL,0,0.00,0,20000.00,0.00,35000.00,'completed','paid',NULL,'Selesai melewati batas waktu, dikenakan denda resmi 1 jam.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(3,'TRX-20261204-0003',11,9,6,2,'walk_in','2026-12-04 19:00:00',NULL,'2026-12-04 23:00:00','2026-12-04 23:00:00',25000.00,NULL,NULL,0,0.00,0,0.00,0.00,25000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(4,'TRX-20261205-0001',8,2,2,2,'walk_in','2026-12-05 13:00:00',NULL,'2026-12-05 16:00:00','2026-12-05 16:00:00',40000.00,NULL,NULL,0,0.00,0,0.00,0.00,40000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(5,'TRX-20261205-0002',12,1,7,2,'walk_in','2026-12-05 16:00:00',NULL,'2026-12-05 22:00:00','2026-12-05 23:15:00',80000.00,NULL,NULL,0,0.00,0,25000.00,0.00,105000.00,'completed','paid',NULL,'Selesai melewati batas waktu, dikenakan denda resmi 1 jam.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(6,'TRX-20261205-0003',8,1,7,2,'walk_in','2026-12-05 19:00:00',NULL,'2026-12-06 01:00:00','2026-12-06 01:00:00',80000.00,NULL,NULL,0,0.00,0,0.00,0.00,80000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(7,'TRX-20261206-0001',6,1,7,2,'walk_in','2026-12-06 13:00:00',NULL,'2026-12-06 19:00:00','2026-12-06 19:00:00',80000.00,NULL,NULL,0,0.00,0,0.00,0.00,80000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(8,'TRX-20261206-0002',10,5,4,2,'walk_in','2026-12-06 16:00:00',NULL,'2026-12-06 21:00:00','2026-12-06 22:15:00',45000.00,NULL,NULL,0,0.00,0,15000.00,0.00,60000.00,'completed','paid',NULL,'Selesai melewati batas waktu, dikenakan denda resmi 1 jam.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(9,'TRX-20261206-0003',10,6,3,2,'walk_in','2026-12-06 19:00:00',NULL,'2026-12-06 20:00:00','2026-12-06 20:00:00',10000.00,NULL,NULL,0,0.00,0,0.00,0.00,10000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(10,'TRX-20261207-0001',6,8,4,2,'walk_in','2026-12-07 13:00:00',NULL,'2026-12-07 18:00:00','2026-12-07 18:00:00',45000.00,NULL,NULL,0,0.00,0,0.00,0.00,45000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(11,'TRX-20261207-0002',8,1,7,2,'walk_in','2026-12-07 16:00:00',NULL,'2026-12-07 22:00:00','2026-12-07 23:15:00',80000.00,NULL,NULL,0,0.00,0,25000.00,0.00,105000.00,'completed','paid',NULL,'Selesai melewati batas waktu, dikenakan denda resmi 1 jam.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(12,'TRX-20261207-0003',7,1,7,2,'walk_in','2026-12-07 19:00:00',NULL,'2026-12-08 01:00:00','2026-12-08 01:00:00',80000.00,NULL,NULL,0,0.00,0,0.00,0.00,80000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(13,'TRX-20261208-0001',10,5,3,2,'walk_in','2026-12-08 13:00:00',NULL,'2026-12-08 14:00:00','2026-12-08 14:00:00',10000.00,NULL,NULL,0,0.00,0,0.00,0.00,10000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(14,'TRX-20261208-0002',12,10,6,2,'walk_in','2026-12-08 16:00:00',NULL,'2026-12-08 20:00:00','2026-12-08 21:15:00',25000.00,NULL,NULL,0,0.00,0,10000.00,0.00,35000.00,'completed','paid',NULL,'Selesai melewati batas waktu, dikenakan denda resmi 1 jam.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(15,'TRX-20261208-0003',3,4,1,2,'walk_in','2026-12-08 19:00:00',NULL,'2026-12-08 20:00:00','2026-12-08 20:00:00',15000.00,NULL,NULL,0,0.00,0,0.00,0.00,15000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(16,'TRX-20261209-0001',10,1,1,2,'walk_in','2026-12-09 13:00:00',NULL,'2026-12-09 14:00:00','2026-12-09 14:00:00',15000.00,NULL,NULL,0,0.00,0,0.00,0.00,15000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(17,'TRX-20261209-0002',10,7,3,2,'walk_in','2026-12-09 16:00:00',NULL,'2026-12-09 17:00:00','2026-12-09 18:15:00',10000.00,NULL,NULL,0,0.00,0,15000.00,0.00,25000.00,'completed','paid',NULL,'Selesai melewati batas waktu, dikenakan denda resmi 1 jam.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(18,'TRX-20261209-0003',11,9,5,2,'walk_in','2026-12-09 19:00:00',NULL,'2026-12-09 20:00:00','2026-12-09 20:00:00',7000.00,NULL,NULL,0,0.00,0,0.00,0.00,7000.00,'completed','paid',NULL,'Sesi bermain selesai tepat waktu.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(19,'TRX-20261210-0001',1,1,1,2,'walk_in','2026-12-10 09:00:00',NULL,'2026-12-10 10:00:00','2026-12-10 10:00:00',15000.00,NULL,NULL,0,0.00,0,0.00,0.00,15000.00,'completed','paid',NULL,'Sesi pagi hari selesai lancar.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(20,'TRX-20261210-0002',2,1,2,2,'walk_in','2026-12-10 08:04:51',NULL,'2026-12-10 11:04:51',NULL,40000.00,NULL,NULL,0,0.00,0,0.00,0.00,40000.00,'in_progress','paid',NULL,'Main bareng teman di ruang VIP 1.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(21,'TRX-20261210-0003',3,5,3,2,'walk_in','2026-12-10 08:19:51',NULL,'2026-12-10 09:19:51',NULL,10000.00,NULL,NULL,0,0.00,0,0.00,0.00,10000.00,'in_progress','unpaid',NULL,'Bayar saat selesai bermain.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(22,'TRX-20261210-0004',4,2,1,NULL,'booking','2026-12-10 10:34:51',NULL,'2026-12-10 11:34:51',NULL,15000.00,NULL,NULL,0,0.00,0,0.00,0.00,15000.00,'booked','unpaid',NULL,'Booking mandiri online oleh pelanggan.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(23,'TRX-20261210-0005',5,9,1,NULL,'booking','2026-12-10 11:00:00',NULL,'2026-12-10 12:00:00','2026-12-10 10:30:00',15000.00,NULL,NULL,0,0.00,0,0.00,0.00,15000.00,'cancelled','unpaid','Ada keperluan mendadak di kampus sehingga batal main.',NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51');
/*!40000 ALTER TABLE `rentals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,1),(7,1),(8,1),(9,1),(10,1),(11,1),(12,1),(13,1),(14,1),(15,1),(16,1),(17,1),(18,1),(19,1),(20,1),(21,1),(22,1),(23,1),(24,1),(25,1),(26,1),(27,1),(28,1),(29,1),(30,1),(31,1),(32,1),(33,1),(34,1),(35,1),(36,1),(37,1),(38,1),(39,1),(10,2),(14,2),(15,2),(19,2),(21,2),(22,2),(23,2),(25,2),(26,2),(27,2),(28,2),(29,2),(30,2),(32,2),(33,2),(34,2),(36,2),(25,3),(26,3),(30,3),(34,3),(37,3);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'admin','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(2,'kasir','web','2026-12-10 01:34:50','2026-12-10 01:34:50'),(3,'pelanggan','web','2026-12-10 01:34:50','2026-12-10 01:34:50');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `units`
--

DROP TABLE IF EXISTS `units`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `units` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('PS3','PS4','PS5') COLLATE utf8mb4_unicode_ci NOT NULL,
  `serial_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('available','in_use','booked','maintenance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `units_code_unique` (`code`),
  KEY `idx_units_type_status` (`type`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `units`
--

LOCK TABLES `units` WRITE;
/*!40000 ALTER TABLE `units` DISABLE KEYS */;
INSERT INTO `units` VALUES (1,'PS5-01','PlayStation 5 Disc Edition #1','PS5','CFI-1218A-001','in_use','units/ps5-disc.webp','Unit konsol PS5 Disc Edition dengan TV 4K HDR 55 inch dan 2 Controller DualSense.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(2,'PS5-02','PlayStation 5 Disc Edition #2','PS5','CFI-1218A-002','booked','units/ps5-disc.webp','Unit konsol PS5 Disc Edition ruang VIP dengan sofa empuk dan 2 Controller DualSense.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(3,'PS5-03','PlayStation 5 Slim Edition #3','PS5','CFI-2000B-003','available','units/ps5-slim.webp','Unit konsol PS5 Slim Digital dengan akun langganan PS Plus Deluxe aktif.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(4,'PS5-04','PlayStation 5 Pro VIP Room #4','PS5','CFI-7000B-004','available','units/ps5-pro.jpg','Unit konsol PlayStation 5 Pro tercanggih dengan grafis ray-tracing mutakhir di ruang VIP.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(5,'PS4-01','PlayStation 4 Pro 1TB #1','PS4','CUH-7218B-011','in_use','units/ps4-pro.webp','PS4 Pro resolusi 4K dengan 2 controller DualShock 4 dan TV 43 inch.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(6,'PS4-02','PlayStation 4 Slim 500GB #2','PS4','CUH-2218A-012','available','units/ps4-slim.jpg','PS4 Slim hemat daya, paket populer untuk main game petualangan & sepak bola.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(7,'PS4-03','PlayStation 4 Slim 1TB #3','PS4','CUH-2218B-013','maintenance','units/ps4-slim.jpg','Sedang dalam pembersihan kipas pendingin dan penggantian thermal paste berkala.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(8,'PS4-04','PlayStation 4 Pro 1TB #4','PS4','CUH-7218B-014','available','units/ps4-pro.webp','PS4 Pro stasiun reguler ke-4 dengan koleksi game multiplayer lengkap.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(9,'PS3-01','PlayStation 3 Super Slim #1','PS3','CECH-4300C-021','available','units/ps3-slim.jpg','PS3 Super Slim paket nostalgia game klasik PS3 lengkap dengan 2 controller.','2026-12-10 01:34:51','2026-12-10 01:34:51'),(10,'PS3-02','PlayStation 3 Super Slim #2','PS3','CECH-4300C-022','available','units/ps3-slim.jpg','PS3 Super Slim stasiun 2 dengan koleksi game balap dan aksi terpopuler.','2026-12-10 01:34:51','2026-12-10 01:34:51');
/*!40000 ALTER TABLE `units` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator PlayRent','admin@playrent.test','081234567890','2026-12-10 01:34:50','$2y$12$SiQwofYvoOM917ORQMBu/ubnNwYFGL8URRgLEE7hMOe5seZnSo5MS',NULL,1,NULL,'2026-12-10 01:34:50','2026-12-10 01:34:50'),(2,'Kasir PlayRent','kasir@playrent.test','081234567891','2026-12-10 01:34:50','$2y$12$P7Z3ChsrX/zF1ZeDFkWdL.g/xk77vPSIUN23v6OUPyjWNeNO0maBK',NULL,1,NULL,'2026-12-10 01:34:50','2026-12-10 01:34:50'),(3,'Pelanggan PlayRent','pelanggan@playrent.test','081234567892','2026-12-10 01:34:51','$2y$12$yVQ430OAZk6r/4iOk9AZUO2H.kxr6gAtF1v2913zNDQWKH3E45oD.',NULL,1,NULL,'2026-12-10 01:34:51','2026-12-10 01:34:51');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-10  8:34:51
