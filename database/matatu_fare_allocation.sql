-- MariaDB dump 10.19  Distrib 10.4.28-MariaDB, for osx10.10 (x86_64)
--
-- Host: localhost    Database: matatu_fare_allocation
-- ------------------------------------------------------
-- Server version	10.4.28-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `allocations`
--

DROP TABLE IF EXISTS `allocations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `allocations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `transaction_id` bigint(20) unsigned NOT NULL,
  `party` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `allocations_transaction_id_foreign` (`transaction_id`),
  CONSTRAINT `allocations_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `allocations`
--

LOCK TABLES `allocations` WRITE;
/*!40000 ALTER TABLE `allocations` DISABLE KEYS */;
INSERT INTO `allocations` VALUES (1,1,'owner',40.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(2,1,'sacco',10.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(3,2,'owner',40.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(4,2,'sacco',10.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(5,3,'owner',40.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(6,3,'sacco',10.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(7,4,'owner',40.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(8,4,'sacco',10.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(9,5,'owner',40.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(10,5,'sacco',10.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(11,6,'owner',40.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(12,6,'sacco',10.00,'2026-11-28 08:27:40','2026-11-28 08:27:40'),(13,7,'owner',40.00,'2026-11-28 08:27:41','2026-11-28 08:27:41'),(14,7,'sacco',10.00,'2026-11-28 08:27:41','2026-11-28 08:27:41'),(15,8,'owner',40.00,'2026-11-28 08:27:41','2026-11-28 08:27:41'),(16,8,'sacco',10.00,'2026-11-28 08:27:41','2026-11-28 08:27:41'),(17,9,'owner',40.00,'2026-11-28 08:27:41','2026-11-28 08:27:41'),(18,9,'sacco',10.00,'2026-11-28 08:27:41','2026-11-28 08:27:41'),(19,10,'owner',40.00,'2026-11-28 08:27:41','2026-11-28 08:27:41'),(20,10,'sacco',10.00,'2026-11-28 08:27:41','2026-11-28 08:27:41'),(21,11,'owner',40.00,'2026-11-28 08:35:22','2026-11-28 08:35:22'),(22,11,'sacco',10.00,'2026-11-28 08:35:22','2026-11-28 08:35:22'),(23,12,'owner',40.00,'2026-11-28 08:42:08','2026-11-28 08:42:08'),(24,12,'sacco',10.00,'2026-11-28 08:42:08','2026-11-28 08:42:08'),(25,13,'owner',49.98,'2026-11-28 08:52:34','2026-11-28 08:52:34'),(26,13,'sacco',0.02,'2026-11-28 08:52:34','2026-11-28 08:52:34'),(27,14,'owner',40.00,'2026-11-28 08:59:31','2026-11-28 08:59:31'),(28,14,'sacco',10.00,'2026-11-28 08:59:31','2026-11-28 08:59:31'),(29,15,'owner',50.00,'2026-11-28 09:08:27','2026-11-28 09:08:27'),(30,15,'sacco',0.00,'2026-11-28 09:08:27','2026-11-28 09:08:27'),(31,16,'owner',0.00,'2026-11-28 09:08:53','2026-11-28 09:08:53'),(32,16,'sacco',50.00,'2026-11-28 09:08:53','2026-11-28 09:08:53'),(33,17,'owner',0.00,'2026-11-28 09:09:39','2026-11-28 09:09:39'),(34,17,'sacco',50.00,'2026-11-28 09:09:39','2026-11-28 09:09:39'),(35,18,'owner',40.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(36,18,'sacco',10.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(37,19,'owner',40.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(38,19,'sacco',10.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(39,20,'owner',40.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(40,20,'sacco',10.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(41,21,'owner',40.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(42,21,'sacco',10.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(43,22,'owner',40.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(44,22,'sacco',10.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(45,23,'owner',40.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(46,23,'sacco',10.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(47,24,'owner',40.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(48,24,'sacco',10.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(49,25,'owner',40.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(50,25,'sacco',10.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(51,26,'owner',40.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(52,26,'sacco',10.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(53,27,'owner',40.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(54,27,'sacco',10.00,'2026-11-28 11:27:41','2026-11-28 11:27:41'),(55,28,'owner',40.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(56,28,'sacco',10.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(57,29,'owner',40.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(58,29,'sacco',10.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(59,30,'owner',40.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(60,30,'sacco',10.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(61,31,'owner',40.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(62,31,'sacco',10.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(63,32,'owner',40.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(64,32,'sacco',10.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(65,33,'owner',40.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(66,33,'sacco',10.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(67,34,'owner',40.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(68,34,'sacco',10.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(69,35,'owner',40.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(70,35,'sacco',10.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(71,36,'owner',40.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(72,36,'sacco',10.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(73,37,'owner',40.00,'2026-11-29 19:39:31','2026-11-29 19:39:31'),(74,37,'sacco',10.00,'2026-11-29 19:39:31','2026-11-29 19:39:31');
/*!40000 ALTER TABLE `allocations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
-- Table structure for table `crew_members`
--

DROP TABLE IF EXISTS `crew_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `crew_members` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `vehicle_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `crew_members_user_id_unique` (`user_id`),
  KEY `crew_members_vehicle_id_foreign` (`vehicle_id`),
  CONSTRAINT `crew_members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `crew_members_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crew_members`
--

LOCK TABLES `crew_members` WRITE;
/*!40000 ALTER TABLE `crew_members` DISABLE KEYS */;
INSERT INTO `crew_members` VALUES (1,4,1,'Crew1','0711112345','2026-11-28 07:12:24','2026-11-28 07:12:24'),(2,5,2,'crew2','0711111234','2026-11-28 07:13:32','2026-11-28 07:13:32'),(3,7,3,'June Mila','0734567890','2026-11-28 11:22:32','2026-11-28 11:22:32');
/*!40000 ALTER TABLE `crew_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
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
-- Table structure for table `fee_rules`
--

DROP TABLE IF EXISTS `fee_rules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fee_rules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sacco_id` bigint(20) unsigned NOT NULL,
  `vehicle_id` bigint(20) unsigned DEFAULT NULL,
  `rule_type` varchar(255) NOT NULL,
  `value` decimal(10,2) NOT NULL,
  `effective_from` date NOT NULL,
  `effective_to` date DEFAULT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fee_rules_sacco_id_foreign` (`sacco_id`),
  KEY `fee_rules_vehicle_id_foreign` (`vehicle_id`),
  CONSTRAINT `fee_rules_sacco_id_foreign` FOREIGN KEY (`sacco_id`) REFERENCES `saccos` (`id`),
  CONSTRAINT `fee_rules_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fee_rules`
--

LOCK TABLES `fee_rules` WRITE;
/*!40000 ALTER TABLE `fee_rules` DISABLE KEYS */;
INSERT INTO `fee_rules` VALUES (1,1,NULL,'per_passenger',10.00,'2026-11-28','2027-01-01',NULL,'2026-11-28 08:24:22','2026-11-28 08:24:22'),(5,1,1,'daily_target',100.00,'2026-11-28','2026-12-11',NULL,'2026-11-28 09:01:43','2026-11-28 09:01:43'),(6,1,1,'percentage',20.00,'2026-11-28','2026-11-29','2026-11-29 19:24:06','2026-11-28 13:01:33','2026-11-29 19:24:06'),(7,1,1,'per_passenger',30.00,'2026-11-29','2026-12-12',NULL,'2026-11-29 19:22:13','2026-11-29 19:22:13'),(8,1,1,'percentage',22.00,'2026-11-29','2026-12-12',NULL,'2026-11-29 19:22:40','2026-11-29 19:22:40');
/*!40000 ALTER TABLE `fee_rules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `held_messages`
--

DROP TABLE IF EXISTS `held_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `held_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `message_text` text NOT NULL,
  `reason` varchar(255) NOT NULL,
  `review_status` varchar(255) NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `held_messages_reviewed_by_foreign` (`reviewed_by`),
  CONSTRAINT `held_messages_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `held_messages`
--

LOCK TABLES `held_messages` WRITE;
/*!40000 ALTER TABLE `held_messages` DISABLE KEYS */;
INSERT INTO `held_messages` VALUES (1,'QGH7X8Y2KL Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM. New business balance is Ksh1,250.00.\r\nQGH7X8Y2KL Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM. New business balance is Ksh1,250.00.','No fee rule is in force for vehicle KBB 123A.','pending',NULL,'2026-11-28 08:28:58','2026-11-28 08:28:58'),(2,'QGH7X8Y2KL Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM. New business balance is Ksh1,250.00.','No fee rule is in force for vehicle KBB 123A.','pending',NULL,'2026-11-28 08:29:53','2026-11-28 08:29:53'),(3,'QGH7X8Y2KL Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM. New business balance is Ksh1,250.00.','No fee rule is in force for vehicle KBB 123A.','pending',NULL,'2026-11-28 08:30:04','2026-11-28 08:30:04'),(4,'QGH7X8Y2KL Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM. New business balance is Ksh1,250.00.','No fee rule is in force for vehicle KBB 123A.','pending',NULL,'2026-11-28 08:33:56','2026-11-28 08:33:56'),(5,'ABCDE12345 Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM. New business balance is Ksh1,250.00.','The Pochi number 0799999910 is not registered to any vehicle.','pending',NULL,'2026-11-28 08:38:28','2026-11-28 08:38:28'),(6,'ABCDE12345 Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM. New business balance is Ksh1,250.00.','No fee rule is in force for vehicle KCC 123C.','dismissed',1,'2026-11-28 08:40:10','2026-11-28 08:42:56'),(7,'ABCDEFGHF Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 29/11/26 at 8:15 AM. New business balance is Ksh1,250.00.','The message could not be read (no transaction code or amount found).','dismissed',1,'2026-11-28 08:41:22','2026-11-28 08:42:57'),(8,'hello this is not a payment','The message could not be read (no transaction code or amount found).','pending',NULL,'2026-11-28 08:43:53','2026-11-28 08:43:53'),(9,'QGH7X9Y2KL Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM. New business balance is Ksh1,250.00.','No fee rule is in force for vehicle KBB 123A.','dismissed',1,'2026-11-28 09:02:17','2026-11-29 19:30:53'),(10,'QGH7X0Y2KL Confirmed. You have received Ksh50.00 from SAMPLE PASSENGER on 27/11/26 at 8:15 AM. New business balance is Ksh1,250.00.','No fee rule is in force for vehicle KBB 123A.','pending',NULL,'2026-11-28 09:07:51','2026-11-28 09:07:51');
/*!40000 ALTER TABLE `held_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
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

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_25_100001_create_saccos_table',2),(5,'2026_11_25_100002_add_sacco_and_role_to_users_table',2),(6,'2026_11_25_100003_create_owners_table',2),(7,'2026_11_25_100004_create_vehicles_table',2),(8,'2026_11_25_100005_create_crew_members_table',2),(9,'2026_11_25_100006_create_fee_rules_table',2),(10,'2026_11_25_100007_create_transactions_table',2),(11,'2026_11_25_100008_create_allocations_table',2),(12,'2026_11_25_100009_create_statements_table',2),(13,'2026_11_25_100010_create_settlements_table',2),(14,'2026_11_25_100011_create_held_messages_table',2),(15,'2026_11_27_100001_add_ended_at_to_fee_rules_table',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `owners`
--

DROP TABLE IF EXISTS `owners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `owners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `owners_user_id_unique` (`user_id`),
  CONSTRAINT `owners_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `owners`
--

LOCK TABLES `owners` WRITE;
/*!40000 ALTER TABLE `owners` DISABLE KEYS */;
INSERT INTO `owners` VALUES (1,2,'Owner 1','0711234567','2026-11-27 06:25:10','2026-11-27 06:25:10'),(2,3,'Owner2','0711123456','2026-11-27 06:25:52','2026-11-27 06:25:52'),(3,6,'Joy Mila','0789345678','2026-11-28 11:12:43','2026-11-28 11:12:43');
/*!40000 ALTER TABLE `owners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `saccos`
--

DROP TABLE IF EXISTS `saccos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `saccos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `settlement_interval` varchar(255) NOT NULL DEFAULT 'weekly',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `saccos`
--

LOCK TABLES `saccos` WRITE;
/*!40000 ALTER TABLE `saccos` DISABLE KEYS */;
INSERT INTO `saccos` VALUES (1,'Demo Sacco','weekly','2026-11-27 05:18:00','2026-11-27 05:18:00');
/*!40000 ALTER TABLE `saccos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('cHdgqcigiYosnizNZRjsO5vUTwxuNXJZbnH8m5o9',3,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.2 Safari/605.1.15','eyJfdG9rZW4iOiJQZkR2QkZxOGpYVjY4TDZhaUVMNFlCbzNLT09ZOEFmc09EVnRKN3k2IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC92ZWhpY2xlcyIsInJvdXRlIjoiYWRtaW4udmVoaWNsZXMuaW5kZXgifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjMsInBhc3N3b3JkX2hhc2hfd2ViIjoiOTBhMjRjN2Y4YjFmMGU2NTQ0YTRlMDE0NTI1ZDhiNDllNGM2NmQwMjk3NmY2NDFmNTZlOGE4MDJmOGQ5MzE3ZSJ9',1795993484);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settlements`
--

DROP TABLE IF EXISTS `settlements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settlements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `statement_id` bigint(20) unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `mpesa_code` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `recorded_by` bigint(20) unsigned NOT NULL,
  `confirmed_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `settlements_statement_id_foreign` (`statement_id`),
  KEY `settlements_recorded_by_foreign` (`recorded_by`),
  KEY `settlements_confirmed_by_foreign` (`confirmed_by`),
  CONSTRAINT `settlements_confirmed_by_foreign` FOREIGN KEY (`confirmed_by`) REFERENCES `users` (`id`),
  CONSTRAINT `settlements_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`),
  CONSTRAINT `settlements_statement_id_foreign` FOREIGN KEY (`statement_id`) REFERENCES `statements` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settlements`
--

LOCK TABLES `settlements` WRITE;
/*!40000 ALTER TABLE `settlements` DISABLE KEYS */;
INSERT INTO `settlements` VALUES (1,1,110.02,'ABCDE12345','confirmed',2,1,'2026-11-28 09:48:18','2026-11-28 09:49:47'),(2,2,4.00,'PARTIAL123','confirmed',3,1,'2026-11-28 09:51:33','2026-11-28 09:52:03'),(3,4,100.00,'QWUTY67KHY','pending',6,NULL,'2026-11-29 19:41:53','2026-11-29 19:41:53');
/*!40000 ALTER TABLE `settlements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `statements`
--

DROP TABLE IF EXISTS `statements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `statements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` bigint(20) unsigned NOT NULL,
  `period_start` date NOT NULL,
  `period_end` date NOT NULL,
  `total_owed` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `statements_vehicle_id_foreign` (`vehicle_id`),
  CONSTRAINT `statements_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `statements`
--

LOCK TABLES `statements` WRITE;
/*!40000 ALTER TABLE `statements` DISABLE KEYS */;
INSERT INTO `statements` VALUES (1,1,'2026-11-22','2026-11-28',110.02,'unpaid','2026-11-28 09:37:05','2026-11-28 09:49:47'),(2,2,'2026-11-04','2026-11-14',10.00,'overdue','2026-11-28 09:37:05','2026-11-28 10:33:21'),(3,2,'2026-11-23','2026-11-29',20.00,'unpaid','2026-11-29 15:55:36','2026-11-29 15:55:36'),(4,3,'2026-11-23','2026-11-29',100.00,'unpaid','2026-11-29 15:55:36','2026-11-29 15:55:36');
/*!40000 ALTER TABLE `statements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` bigint(20) unsigned NOT NULL,
  `mpesa_code` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `transaction_time` datetime NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'processed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transactions_mpesa_code_unique` (`mpesa_code`),
  KEY `transactions_vehicle_id_foreign` (`vehicle_id`),
  CONSTRAINT `transactions_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
INSERT INTO `transactions` VALUES (1,1,'NRM6PWFMHL',50.00,'2026-11-28 10:52:00','processed','2026-11-28 08:27:40','2026-11-28 08:27:40'),(2,1,'LYN69KIAWR',50.00,'2026-11-28 09:10:00','processed','2026-11-28 08:27:40','2026-11-28 08:27:40'),(3,1,'2SN1HRFBM8',50.00,'2026-11-28 19:57:00','processed','2026-11-28 08:27:40','2026-11-28 08:27:40'),(4,1,'6HTYJXH9SI',50.00,'2026-11-28 06:26:00','processed','2026-11-28 08:27:40','2026-11-28 08:27:40'),(5,1,'8EO7XF5600',50.00,'2026-11-28 05:05:00','processed','2026-11-28 08:27:40','2026-11-28 08:27:40'),(6,1,'0CKNQ9H04Y',50.00,'2026-11-28 10:21:00','processed','2026-11-28 08:27:40','2026-11-28 08:27:40'),(7,1,'N5DYONTSRJ',50.00,'2026-11-28 07:34:00','processed','2026-11-28 08:27:41','2026-11-28 08:27:41'),(8,1,'VRT2OJPNAU',50.00,'2026-11-28 09:57:00','processed','2026-11-28 08:27:41','2026-11-28 08:27:41'),(9,1,'M8K6LGP6LM',50.00,'2026-11-28 20:02:00','processed','2026-11-28 08:27:41','2026-11-28 08:27:41'),(10,1,'WXHHIQY2GS',50.00,'2026-11-28 12:25:00','processed','2026-11-28 08:27:41','2026-11-28 08:27:41'),(11,1,'QGH7X8Y2KL',50.00,'2026-11-28 08:15:00','processed','2026-11-28 08:35:22','2026-11-28 08:35:22'),(12,2,'ABCDE12345',50.00,'2026-11-29 08:15:00','processed','2026-11-28 08:42:08','2026-11-28 08:42:08'),(13,1,'9IK1A1AMDC',50.00,'2026-11-28 14:24:00','processed','2026-11-28 08:52:34','2026-11-28 08:52:34'),(14,2,'YY8E9ZY1KA',50.00,'2026-11-28 16:19:00','processed','2026-11-28 08:59:31','2026-11-28 08:59:31'),(15,1,'QGH7X7Y2KL',50.00,'2026-11-28 08:15:00','processed','2026-11-28 09:08:27','2026-11-28 09:08:27'),(16,1,'QGH7X6Y2KL',50.00,'2026-11-29 08:15:00','processed','2026-11-28 09:08:53','2026-11-28 09:08:53'),(17,1,'QGH7X9Y2KL',50.00,'2026-11-29 08:16:00','processed','2026-11-28 09:09:39','2026-11-28 09:09:39'),(18,3,'CPNE9NTQ3J',50.00,'2026-11-28 15:35:00','processed','2026-11-28 11:27:41','2026-11-28 11:27:41'),(19,3,'1TVAQ1LUYM',50.00,'2026-11-28 20:18:00','processed','2026-11-28 11:27:41','2026-11-28 11:27:41'),(20,3,'W8LVVF9TG0',50.00,'2026-11-28 16:35:00','processed','2026-11-28 11:27:41','2026-11-28 11:27:41'),(21,3,'W6AASIZ6GF',50.00,'2026-11-28 13:34:00','processed','2026-11-28 11:27:41','2026-11-28 11:27:41'),(22,3,'QF56BVXW6Z',50.00,'2026-11-28 16:27:00','processed','2026-11-28 11:27:41','2026-11-28 11:27:41'),(23,3,'TVT8MN0BXL',50.00,'2026-11-28 10:38:00','processed','2026-11-28 11:27:41','2026-11-28 11:27:41'),(24,3,'D20YBXKAZQ',50.00,'2026-11-28 10:42:00','processed','2026-11-28 11:27:41','2026-11-28 11:27:41'),(25,3,'HKTQMA2N6N',50.00,'2026-11-28 09:49:00','processed','2026-11-28 11:27:41','2026-11-28 11:27:41'),(26,3,'OTN5NV91FF',50.00,'2026-11-28 11:15:00','processed','2026-11-28 11:27:41','2026-11-28 11:27:41'),(27,3,'FG6NRVHLPV',50.00,'2026-11-28 20:39:00','processed','2026-11-28 11:27:41','2026-11-28 11:27:41'),(28,3,'AP0LXPDWBM',50.00,'2026-11-29 17:00:00','processed','2026-11-29 19:39:31','2026-11-29 19:39:31'),(29,3,'UU0NQ93RLB',50.00,'2026-11-29 12:06:00','processed','2026-11-29 19:39:31','2026-11-29 19:39:31'),(30,3,'G9KQQ3XMQJ',50.00,'2026-11-29 07:56:00','processed','2026-11-29 19:39:31','2026-11-29 19:39:31'),(31,3,'6MUUYV2PJK',50.00,'2026-11-29 05:37:00','processed','2026-11-29 19:39:31','2026-11-29 19:39:31'),(32,3,'A8SQPTQB4B',50.00,'2026-11-29 11:05:00','processed','2026-11-29 19:39:31','2026-11-29 19:39:31'),(33,3,'8TNNH9RGEN',50.00,'2026-11-29 15:41:00','processed','2026-11-29 19:39:31','2026-11-29 19:39:31'),(34,3,'AT7NUBTULA',50.00,'2026-11-29 17:03:00','processed','2026-11-29 19:39:31','2026-11-29 19:39:31'),(35,3,'DNIYVO1LRM',50.00,'2026-11-29 19:39:00','processed','2026-11-29 19:39:31','2026-11-29 19:39:31'),(36,3,'VTN496SE5Y',50.00,'2026-11-29 08:51:00','processed','2026-11-29 19:39:31','2026-11-29 19:39:31'),(37,3,'ZKRA4Z28ZU',50.00,'2026-11-29 09:27:00','processed','2026-11-29 19:39:31','2026-11-29 19:39:31');
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sacco_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'owner',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_sacco_id_foreign` (`sacco_id`),
  CONSTRAINT `users_sacco_id_foreign` FOREIGN KEY (`sacco_id`) REFERENCES `saccos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'Sacco Administrator','admin@sacco.test',NULL,'$2y$12$iQSWYtuhnTwyoSSz8Nso8OtJc11RsTmXLb/E9x15NmPn1x6yA0MnW','admin',NULL,'2026-11-27 05:18:01','2026-11-27 05:18:01'),(2,1,'Owner 1','owner1@test.com',NULL,'$2y$12$kOnznsQQRORtywn8L3OasumfCW/v3CIA5MUgv5UQsJa2fPGVUL7gS','owner',NULL,'2026-11-27 06:25:10','2026-11-27 06:25:10'),(3,1,'Owner2','Owner2@test.com',NULL,'$2y$12$F3DWHHR2gTEY8s7aw4mlF.UaONTj/HZWdWAyeGuaQh9tjQbI9Naw6','owner',NULL,'2026-11-27 06:25:52','2026-11-27 06:25:52'),(4,1,'Crew1','crew1@test.com',NULL,'$2y$12$hbT1YkGc5etJyLzDZLCQpOwbSbK1gBpPEvmOK1AqznBHxcorcWZ5K','crew',NULL,'2026-11-28 07:12:24','2026-11-28 07:12:24'),(5,1,'crew2','crew2@test.com',NULL,'$2y$12$q9tBrl1PtamKUVt4YrlDnezFK1RwQ.JarzITRfg9wCK6nCvbVEF8W','crew',NULL,'2026-11-28 07:13:32','2026-11-28 07:13:32'),(6,1,'Joy Mila','Joy@gmail.com',NULL,'$2y$12$2CNuwNV7KXPJyljfPg.zqeuE69u8tqZGNxXyF6bSfgPrJ.L.doXj6','owner',NULL,'2026-11-28 11:12:43','2026-11-28 11:12:43'),(7,1,'June Mila','June@gmail.com',NULL,'$2y$12$A55VNLncJQb4wDU82AaTXuHSj7QXClrX3FV3y5jvaKm5ft7SbIlC.','crew',NULL,'2026-11-28 11:22:32','2026-11-28 11:22:32');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicles`
--

DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vehicles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sacco_id` bigint(20) unsigned NOT NULL,
  `owner_id` bigint(20) unsigned NOT NULL,
  `plate_number` varchar(255) NOT NULL,
  `pochi_number` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vehicles_plate_number_unique` (`plate_number`),
  UNIQUE KEY `vehicles_pochi_number_unique` (`pochi_number`),
  KEY `vehicles_sacco_id_foreign` (`sacco_id`),
  KEY `vehicles_owner_id_foreign` (`owner_id`),
  CONSTRAINT `vehicles_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `owners` (`id`),
  CONSTRAINT `vehicles_sacco_id_foreign` FOREIGN KEY (`sacco_id`) REFERENCES `saccos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicles`
--

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;
INSERT INTO `vehicles` VALUES (1,1,1,'KBB 123A','0711234567','2026-11-27 06:35:58','2026-11-27 06:35:58'),(2,1,2,'KCC 123C','0711123456','2026-11-27 06:36:39','2026-11-27 06:36:39'),(3,1,3,'KJJ 234Q','0723456789','2026-11-28 11:16:58','2026-11-28 11:16:58');
/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-30  4:28:22
