/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-12.3.2-MariaDB, for Android (aarch64)
--
-- Host: 127.0.0.1    Database: morad_mis
-- ------------------------------------------------------
-- Server version	12.3.2-MariaDB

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
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(100) NOT NULL,
  `reference_type` varchar(100) DEFAULT NULL,
  `reference_id` bigint(20) unsigned DEFAULT NULL,
  `old_values` longtext DEFAULT NULL,
  `new_values` longtext DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_activity_user` (`user_id`),
  KEY `idx_activity_module` (`module`),
  KEY `idx_activity_date` (`created_at`),
  CONSTRAINT `fk_activity_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `business_whatsapp_accounts`
--

DROP TABLE IF EXISTS `business_whatsapp_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `business_whatsapp_accounts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `account_name` varchar(150) DEFAULT NULL,
  `phone_number` varchar(30) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_whatsapp_employee` (`employee_id`),
  CONSTRAINT `fk_whatsapp_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_whatsapp_accounts`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `business_whatsapp_accounts` WRITE;
/*!40000 ALTER TABLE `business_whatsapp_accounts` DISABLE KEYS */;
/*!40000 ALTER TABLE `business_whatsapp_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `commission_records`
--

DROP TABLE IF EXISTS `commission_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `commission_records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `order_id` bigint(20) unsigned NOT NULL,
  `commission_type` enum('fixed_per_order','percentage_profit') NOT NULL,
  `calculation_base` decimal(15,2) NOT NULL DEFAULT 0.00,
  `percentage` decimal(8,2) NOT NULL DEFAULT 0.00,
  `commission_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','approved','paid','cancelled') NOT NULL DEFAULT 'pending',
  `calculated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_order_commission` (`employee_id`,`order_id`,`commission_type`),
  KEY `idx_commission_status` (`status`),
  KEY `fk_commission_order` (`order_id`),
  KEY `fk_commission_approved_by` (`approved_by`),
  CONSTRAINT `fk_commission_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_commission_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `fk_commission_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commission_records`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `commission_records` WRITE;
/*!40000 ALTER TABLE `commission_records` DISABLE KEYS */;
/*!40000 ALTER TABLE `commission_records` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `currencies`
--

DROP TABLE IF EXISTS `currencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `currencies` (
  `code` varchar(10) NOT NULL,
  `name` varchar(80) NOT NULL,
  `symbol` varchar(10) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `currencies`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `currencies` WRITE;
/*!40000 ALTER TABLE `currencies` DISABLE KEYS */;
INSERT INTO `currencies` VALUES
('AFN','Afghan Afghani','؋',1,1),
('USD','United States Dollar','$',0,1);
/*!40000 ALTER TABLE `currencies` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `whatsapp` varchar(30) DEFAULT NULL,
  `province_id` bigint(20) unsigned DEFAULT NULL,
  `district_id` bigint(20) unsigned DEFAULT NULL,
  `address` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_customer_name` (`full_name`),
  KEY `idx_customer_phone` (`phone`),
  KEY `idx_customer_province` (`province_id`),
  KEY `fk_customer_district` (`district_id`),
  KEY `fk_customer_created_by` (`created_by`),
  CONSTRAINT `fk_customer_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_customer_district` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_customer_province` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES
(1,'Mohammad Rahimi','0770111222',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-07 21:07:20','2026-12-07 21:07:20'),
(2,'Sara Ahmadi','0770333444',NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-07 21:07:20','2026-12-07 21:07:20'),
(3,'احمد','0799232005','0799232005',22,123,'سرک سه',NULL,1,'2026-12-10 12:36:29','2026-12-10 12:36:29'),
(4,'احمد','0799232005','0799232005',NULL,NULL,'سرک سه',NULL,1,'2026-12-10 12:37:00','2026-12-10 12:37:00'),
(5,'Hdhshs','0786636357','0799232005',5,28,'Kabul 8th District',NULL,1,'2026-12-10 12:37:34','2026-12-10 12:37:34'),
(6,'Hdhshs','0786636357','0799232005',4,23,'Kabul 8th District',NULL,1,'2026-12-10 12:43:40','2026-12-10 12:43:40'),
(7,'احمد','0707530616',NULL,22,123,'مرکز',NULL,1,'2026-12-10 13:09:17','2026-12-10 13:09:17'),
(8,'Edrees Amin Aryan','0786636357','0799232005',34,190,'Kabul 8th District',NULL,1,'2026-12-12 08:48:53','2026-12-12 08:48:53'),
(9,'Edrees Amin Aryan','1234567890','1234567890',1,1,'Kabul 8th District',NULL,1,'2026-12-12 08:55:41','2026-12-12 08:55:41'),
(10,'Ali','1234567899','1234567899',1,2,'Hhhhhhh',NULL,1,'2026-12-12 09:15:45','2026-12-12 09:15:45'),
(11,'سهیل','0787665544','0789876566',1,NULL,'mazar','Uuuu',1,'2026-12-12 10:11:22','2026-12-12 10:11:22'),
(12,'Edrees Amin Aryan','0786636357','0799232005',1,2,'Kabul 8th District',NULL,1,'2026-12-12 12:25:54','2026-12-12 12:25:54'),
(13,'Edrees Amin Aryan','0786636357','0799232005',1,1,'Kabul 8th District',NULL,1,'2026-12-12 12:29:37','2026-12-12 12:29:37');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `delivery_companies`
--

DROP TABLE IF EXISTS `delivery_companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `delivery_companies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `contact_person` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `whatsapp` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_companies`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `delivery_companies` WRITE;
/*!40000 ALTER TABLE `delivery_companies` DISABLE KEYS */;
INSERT INTO `delivery_companies` VALUES
(1,'Tanvir','0789789789','0789789789','0789789789','Kabul dawoodzai business center','active','تنویر ','2026-12-09 05:55:18','2026-12-09 05:55:18');
/*!40000 ALTER TABLE `delivery_companies` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `delivery_company_rates`
--

DROP TABLE IF EXISTS `delivery_company_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `delivery_company_rates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `delivery_company_id` bigint(20) unsigned NOT NULL,
  `province_id` bigint(20) unsigned NOT NULL,
  `delivery_cost` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency_code` varchar(10) NOT NULL DEFAULT 'AFN',
  `effective_from` date DEFAULT NULL,
  `effective_until` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_delivery_rate_province` (`province_id`),
  KEY `fk_rate_company` (`delivery_company_id`),
  CONSTRAINT `fk_rate_company` FOREIGN KEY (`delivery_company_id`) REFERENCES `delivery_companies` (`id`),
  CONSTRAINT `fk_rate_province` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_company_rates`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `delivery_company_rates` WRITE;
/*!40000 ALTER TABLE `delivery_company_rates` DISABLE KEYS */;
/*!40000 ALTER TABLE `delivery_company_rates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `delivery_status_updates`
--

DROP TABLE IF EXISTS `delivery_status_updates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `delivery_status_updates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_delivery_id` bigint(20) unsigned NOT NULL,
  `reported_status` enum('submitted','in_transit','delivered','not_delivered','returned') NOT NULL,
  `company_reference` varchar(100) DEFAULT NULL,
  `report_notes` text DEFAULT NULL,
  `report_date` datetime DEFAULT NULL,
  `recorded_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_delivery_updates` (`order_delivery_id`),
  KEY `fk_delivery_update_user` (`recorded_by`),
  CONSTRAINT `fk_delivery_update_delivery` FOREIGN KEY (`order_delivery_id`) REFERENCES `order_deliveries` (`id`),
  CONSTRAINT `fk_delivery_update_user` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_status_updates`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `delivery_status_updates` WRITE;
/*!40000 ALTER TABLE `delivery_status_updates` DISABLE KEYS */;
/*!40000 ALTER TABLE `delivery_status_updates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `districts`
--

DROP TABLE IF EXISTS `districts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `districts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `province_id` bigint(20) unsigned NOT NULL,
  `code` varchar(15) DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `name_fa` varchar(120) DEFAULT NULL,
  `name_ps` varchar(120) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_district_province` (`province_id`),
  CONSTRAINT `fk_district_province` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=195 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `districts`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `districts` WRITE;
/*!40000 ALTER TABLE `districts` DISABLE KEYS */;
INSERT INTO `districts` VALUES
(1,1,'BAD-FAI','Faizabad','فیض‌آباد','فیض آباد','2026-12-10 11:53:42'),
(2,1,'BAD-ARB','Argo','ارگو','ارګو','2026-12-10 11:53:42'),
(3,1,'BAD-BAH','Baharak','بهارک','بهارک','2026-12-10 11:53:42'),
(4,1,'BAD-DAR','Darwaz','درواز','درواز','2026-12-10 11:53:42'),
(5,1,'BAD-ISH','Ishkashim','اشکاشم','اشکاشم','2026-12-10 11:53:42'),
(6,1,'BAD-JUR','Jurm','جرم','جرم','2026-12-10 11:53:42'),
(7,1,'BAD-KHA','Khash','خاش','خاش','2026-12-10 11:53:42'),
(8,1,'BAD-SHA','Shahr-e-Bozorg','شهر بزرگ','شهر بزرگ','2026-12-10 11:53:42'),
(9,2,'BDG-QAL','Qala-e-Naw','قلعه‌نو','قلعه نو','2026-12-10 11:53:42'),
(10,2,'BDG-ABK','Ab Kamari','آب کمری','آب کمری','2026-12-10 11:53:42'),
(11,2,'BDG-GHO','Ghormach','غورماچ','غورماچ','2026-12-10 11:53:42'),
(12,2,'BDG-MUR','Muqur','مقر','مقر','2026-12-10 11:53:42'),
(13,2,'BDG-QAD','Qadis','قادس','قادس','2026-12-10 11:53:42'),
(14,3,'BGL-PUL','Puli Khumri','پل خمری','پل خمري','2026-12-10 11:53:42'),
(15,3,'BGL-BAG','Baghlan','بغلان','بغلان','2026-12-10 11:53:42'),
(16,3,'BGL-AND','Andarab','اندراب','اندراب','2026-12-10 11:53:42'),
(17,3,'BGL-DAH','Dahana-e-Ghori','دهنه غوری','دهنه غوري','2026-12-10 11:53:42'),
(18,3,'BGL-DAN','Dand-e-Ghori','دند غوری','دند غوري','2026-12-10 11:53:42'),
(19,3,'BGL-KHN','Khenjan','خنجان','خنجان','2026-12-10 11:53:42'),
(20,4,'BAL-MAZ','Mazar-e-Sharif','مزار شریف','مزار شریف','2026-12-10 11:53:42'),
(21,4,'BAL-BAL','Balkh','بلخ','بلخ','2026-12-10 11:53:42'),
(22,4,'BAL-CHM','Chimtal','چمتال','چمتال','2026-12-10 11:53:42'),
(23,4,'BAL-DAW','Dawlatabad','دولت‌آباد','دولت آباد','2026-12-10 11:53:42'),
(24,4,'BAL-KHO','Khulm','خلم','خلم','2026-12-10 11:53:42'),
(25,4,'BAL-SHO','Sholgara','شولگره','شولګره','2026-12-10 11:53:42'),
(26,5,'BAM-BAM','Bamyan','بامیان','بامیان','2026-12-10 11:53:42'),
(27,5,'BAM-PAN','Panjab','پنجاب','پنجاب','2026-12-10 11:53:42'),
(28,5,'BAM-SHI','Shibar','شیبر','شیبر','2026-12-10 11:53:42'),
(29,5,'BAM-YAK','Yakawlang','یکاولنگ','یکه وولنګ','2026-12-10 11:53:42'),
(30,5,'BAM-WAR','Waras','ورس','ورس','2026-12-10 11:53:42'),
(31,6,'DAY-NIL','Nili','نیلی','نیلي','2026-12-10 11:53:42'),
(32,6,'DAY-ASH','Ashtarlay','اشترلی','اشترلي','2026-12-10 11:53:42'),
(33,6,'DAY-GIZ','Gizab','گیزاب','ګیزاب','2026-12-10 11:53:42'),
(34,6,'DAY-KAJ','Kajran','کجران','کجران','2026-12-10 11:53:42'),
(35,6,'DAY-KHD','Khedir','خدیر','خدیر','2026-12-10 11:53:42'),
(36,7,'FAR-FAR','Farah','فراه','فراه','2026-12-10 11:53:42'),
(37,7,'FAR-ANR','Anar Dara','اناردره','اناردره','2026-12-10 11:53:42'),
(38,7,'FAR-BAK','Bakwa','بکواه','بکواه','2026-12-10 11:53:42'),
(39,7,'FAR-GUL','Gulistan','گلستان','ګلستان','2026-12-10 11:53:42'),
(40,7,'FAR-KHA','Khaki Safed','خاک سفید','خاک سفید','2026-12-10 11:53:42'),
(41,7,'FAR-PUS','Push Rod','پشترود','پشترود','2026-12-10 11:53:42'),
(42,8,'FYB-MAY','Maymana','میمنه','میمنه','2026-12-10 11:53:42'),
(43,8,'FYB-AND','Andkhoy','اندخوی','اندخوی','2026-12-10 11:53:42'),
(44,8,'FYB-BAL','Balcheragh','بالا مرغاب','بالا مرغاب','2026-12-10 11:53:42'),
(45,8,'FYB-DAW','Dawlatabad','دولت‌آباد','دولت آباد','2026-12-10 11:53:42'),
(46,8,'FYB-GHO','Ghorziwan','غورزیوان','غورزیوان','2026-12-10 11:53:42'),
(47,8,'FYB-KHA','Khwaja Sabz Posh','خواجه سبزپوش','خواجه سبزپوش','2026-12-10 11:53:42'),
(48,9,'GAZ-GAZ','Ghazni','غزنی','غزني','2026-12-10 11:53:42'),
(49,9,'GAZ-AND','Andar','اندر','اندر','2026-12-10 11:53:42'),
(50,9,'GAZ-GIR','Giro','گیرو','ګیرو','2026-12-10 11:53:42'),
(51,9,'GAZ-JAG','Jaghori','جاغوری','جاغوري','2026-12-10 11:53:42'),
(52,9,'GAZ-MAL','Malistan','مالستان','مالستان','2026-12-10 11:53:42'),
(53,9,'GAZ-QAR','Qarabagh','قره‌باغ','قره باغ','2026-12-10 11:53:42'),
(54,10,'GHO-FIR','Firozkoh','فیروزکوه','فیروزکوه','2026-12-10 11:53:42'),
(55,10,'GHO-DUL','Dulaina','دولینه','دولینه','2026-12-10 11:53:42'),
(56,10,'GHO-LAL','Lal wa Sarjangal','لال و سرجنگل','لال و سرجنگل','2026-12-10 11:53:42'),
(57,10,'GHO-SHA','Shahrak','شهرک','شهرک','2026-12-10 11:53:42'),
(58,10,'GHO-TAY','Taywara','تیوره','تیوره','2026-12-10 11:53:42'),
(59,11,'HEL-LAS','Lashkargah','لشکرگاه','لښکرګاه','2026-12-10 11:53:42'),
(60,11,'HEL-GER','Gereshk','گرشک','ګرشک','2026-12-10 11:53:42'),
(61,11,'HEL-KAJ','Kajaki','کجکی','کجکي','2026-12-10 11:53:42'),
(62,11,'HEL-MUS','Musa Qala','موسی قلعه','موسی کلا','2026-12-10 11:53:42'),
(63,11,'HEL-NAD','Nad Ali','نادعلی','نادعلي','2026-12-10 11:53:42'),
(64,11,'HEL-SAN','Sangin','سنگین','سنجین','2026-12-10 11:53:42'),
(65,12,'HER-HER','Herat','هرات','هرات','2026-12-10 11:53:42'),
(66,12,'HER-GUZ','Guzara','گزاره','ګزاره','2026-12-10 11:53:42'),
(67,12,'HER-INJ','Injil','انجیل','انجیل','2026-12-10 11:53:42'),
(68,12,'HER-KAR','Karukh','کرخ','کرخ','2026-12-10 11:53:42'),
(69,12,'HER-KUS','Kushk','کشک','کشک','2026-12-10 11:53:42'),
(70,12,'HER-SHI','Shindand','شین‌دند','شیندند','2026-12-10 11:53:42'),
(71,12,'HER-ZIN','Zinda Jan','زنده‌جان','ژنده جان','2026-12-10 11:53:42'),
(72,13,'JAW-SHE','Sheberghan','شبرغان','شبرغان','2026-12-10 11:53:42'),
(73,13,'JAW-AQB','Aqcha','آقچه','آقچه','2026-12-10 11:53:42'),
(74,13,'JAW-DAR','Darzab','درزآب','درزآب','2026-12-10 11:53:42'),
(75,13,'JAW-FAI','Fayzabad','فیض‌آباد','فیض آباد','2026-12-10 11:53:42'),
(76,13,'JAW-KHA','Khanaqa','خانقاه','خانقاه','2026-12-10 11:53:42'),
(77,14,'KAB-CEN','Kabul Center','مرکز کابل','د کابل مرکز','2026-12-10 11:53:42'),
(78,14,'KAB-BAG','Bagrami','بگرامی','بګرامي','2026-12-10 11:53:42'),
(79,14,'KAB-CHA','Chahar Asyab','چهار آسیاب','څلور آسیاب','2026-12-10 11:53:42'),
(80,14,'KAB-DAS','Dasht-e-Barchi','دشت برچی','دشت برچي','2026-12-10 11:53:42'),
(81,14,'KAB-KHA','Khak-e-Jabar','خاک جبار','خاک جبار','2026-12-10 11:53:42'),
(82,14,'KAB-MUS','Musayi','موسیی','موسیي','2026-12-10 11:53:42'),
(83,14,'KAB-PAG','Paghman','پغمان','پغمان','2026-12-10 11:53:42'),
(84,14,'KAB-SUR','Surobi','سروبی','سروبي','2026-12-10 11:53:42'),
(85,15,'KAN-KAN','Kandahar','کندهار','کندهار','2026-12-10 11:53:42'),
(86,15,'KAN-ARG','Arghandab','ارغنداب','ارغنداب','2026-12-10 11:53:42'),
(87,15,'KAN-DAM','Daman','دامان','دامان','2026-12-10 11:53:42'),
(88,15,'KAN-MAY','Maywand','میوند','میوند','2026-12-10 11:53:42'),
(89,15,'KAN-PAN','Panjwayi','پنجوایی','پنجوایي','2026-12-10 11:53:42'),
(90,15,'KAN-SHA','Shah Wali Kot','شاه ولی کوت','شاه ولي کوت','2026-12-10 11:53:42'),
(91,15,'KAN-ZHE','Zheray','ژیری','ژېرې','2026-12-10 11:53:42'),
(92,16,'KAP-MAH','Mahmud-e-Raqi','محمود راقی','محمود راقي','2026-12-10 11:53:42'),
(93,16,'KAP-ALA','Alasay','الاسای','الاسای','2026-12-10 11:53:42'),
(94,16,'KAP-HES','Hesa Awal Kohistan','حصه اول کوهستان','حصه اول کوهستان','2026-12-10 11:53:42'),
(95,16,'KAP-KOH','Koh Band','کوه بند','کوه بند','2026-12-10 11:53:42'),
(96,16,'KAP-NIJ','Nijrab','نجراب','نجراب','2026-12-10 11:53:42'),
(97,17,'KHO-KHO','Khost','خوست','خوست','2026-12-10 11:53:42'),
(98,17,'KHO-BAK','Bak','باک','باک','2026-12-10 11:53:42'),
(99,17,'KHO-GUR','Gurbuz','گربز','ګربز','2026-12-10 11:53:42'),
(100,17,'KHO-JAJ','Jaji Maidan','جاجی میدان','جاجي میدان','2026-12-10 11:53:42'),
(101,17,'KHO-MAN','Mandozai','مندوزی','مندوزي','2026-12-10 11:53:42'),
(102,17,'KHO-SAB','Sabari','صبري','صبري','2026-12-10 11:53:42'),
(103,18,'KNR-ASA','Asadabad','اسعدآباد','اسعد آباد','2026-12-10 11:53:42'),
(104,18,'KNR-ASA2','Asmar','اسمار','اسمار','2026-12-10 11:53:42'),
(105,18,'KNR-CHA','Chapa Dara','چپه دره','چپه دره','2026-12-10 11:53:42'),
(106,18,'KNR-DAN','Dangam','دانگام','دانګام','2026-12-10 11:53:42'),
(107,18,'KNR-GHA','Ghazi Abad','غازی‌آباد','غازي آباد','2026-12-10 11:53:42'),
(108,19,'KUND-KUN','Kunduz','کندز','کندز','2026-12-10 11:53:42'),
(109,19,'KUND-IMA','Imam Sahib','امام صاحب','امام صاحب','2026-12-10 11:53:42'),
(110,19,'KUND-KHA','Khanabad','خان‌آباد','خان آباد','2026-12-10 11:53:42'),
(111,19,'KUND-ALI','Ali Abad','علی‌آباد','علي آباد','2026-12-10 11:53:42'),
(112,19,'KUND-CHA','Chahar Dara','چهاردره','څلور دره','2026-12-10 11:53:42'),
(113,20,'LAG-MEH','Mihtarlam','مهترلام','مهترلام','2026-12-10 11:53:42'),
(114,20,'LAG-ALI','Alingar','علی‌نگار','علی نګار','2026-12-10 11:53:42'),
(115,20,'LAG-ALISH','Alishang','علیشنگ','علیشنگ','2026-12-10 11:53:42'),
(116,20,'LAG-DAW','Dawlat Shah','دولت‌شاه','دولت شاه','2026-12-10 11:53:42'),
(117,20,'LAG-QAR','Qarghayi','قرغه‌یی','قرغه یي','2026-12-10 11:53:42'),
(118,21,'LOG-PUL','Puli Alam','پل علم','پل علم','2026-12-10 11:53:42'),
(119,21,'LOG-BAR','Baraki Barak','برکی برک','برکي برک','2026-12-10 11:53:42'),
(120,21,'LOG-CHR','Charkh','چرخ','چرخ','2026-12-10 11:53:42'),
(121,21,'LOG-KHA','Kharwar','خروار','خروار','2026-12-10 11:53:42'),
(122,21,'LOG-MUH','Mohammad Agha','محمد آغه','محمد آغه','2026-12-10 11:53:42'),
(123,22,'NAN-JAL','Jalalabad','جلال‌آباد','جلال آباد','2026-12-10 11:53:42'),
(124,22,'NAN-BEH','Behsud','بهسود','بهسود','2026-12-10 11:53:42'),
(125,22,'NAN-CHP','Chaparhar','چپرهار','چپرهر','2026-12-10 11:53:42'),
(126,22,'NAN-GOS','Goshta','گوشته','ګوشته','2026-12-10 11:53:42'),
(127,22,'NAN-KHO','Khogyani','خوگیانی','خوګیاني','2026-12-10 11:53:42'),
(128,22,'NAN-KOT','Kot','کوت','کوت','2026-12-10 11:53:42'),
(129,22,'NAN-MOH','Mohmand Dara','مهمنددره','مهمند دره','2026-12-10 11:53:42'),
(130,22,'NAN-ROD','Rodat','رودات','رودات','2026-12-10 11:53:43'),
(131,23,'NIM-ZAR','Zaranj','زرنج','زرنج','2026-12-10 11:53:43'),
(132,23,'NIM-CHA','Chahar Burjak','چهاربرجک','چهاربرجک','2026-12-10 11:53:43'),
(133,23,'NIM-KAN','Kang','کنگ','کنګ','2026-12-10 11:53:43'),
(134,23,'NIM-KHA','Khashrod','خاشرود','خاشرود','2026-12-10 11:53:43'),
(135,24,'NUR-PAR','Parun','پارون','پارون','2026-12-10 11:53:43'),
(136,24,'NUR-BAR','Bargi Matal','برگی مټال','برګي مټال','2026-12-10 11:53:43'),
(137,24,'NUR-DUA','Du Ab','دوآب','دو آب','2026-12-10 11:53:43'),
(138,24,'NUR-KAM','Kamdesh','کامدیش','کامدیش','2026-12-10 11:53:43'),
(139,24,'NUR-WAM','Wama','وامه','وامه','2026-12-10 11:53:43'),
(140,25,'PIA-GAR','Gardez','گردیز','ګردیز','2026-12-10 11:53:43'),
(141,25,'PIA-AHM','Ahmad Aba','احمدآباد','احمد آباد','2026-12-10 11:53:43'),
(142,25,'PIA-CHM','Chamkani','چمکنی','چمکني','2026-12-10 11:53:43'),
(143,25,'PIA-DAN','Dand Patan','دند پتان','دند پتان','2026-12-10 11:53:43'),
(144,25,'PIA-JAJ','Jaji','جاجی','جاجي','2026-12-10 11:53:43'),
(145,26,'PKA-SHA','Sharana','شرن','شرن','2026-12-10 11:53:43'),
(146,26,'PKA-BAR','Barmal','برمل','برمل','2026-12-10 11:53:43'),
(147,26,'PKA-GAY','Gayan','گیان','ګیان','2026-12-10 11:53:43'),
(148,26,'PKA-ORG','Orgun','ارگون','ارګون','2026-12-10 11:53:43'),
(149,26,'PKA-WAZ','Wazikhwa','وازه خوا','وازه خوا','2026-12-10 11:53:43'),
(150,27,'PAN-BAZ','Bazarak','بازارک','بازارک','2026-12-10 11:53:43'),
(151,27,'PAN-ABS','Abshar','آبشار','آبشار','2026-12-10 11:53:43'),
(152,27,'PAN-ANE','Anaba','انابه','انابه','2026-12-10 11:53:43'),
(153,27,'PAN-KHE','Khenj','خنج','خنج','2026-12-10 11:53:43'),
(154,27,'PAN-PAR','Paryan','پریان','پریان','2026-12-10 11:53:43'),
(155,28,'PAR-CHA','Charikar','چاریکار','چاریکار','2026-12-10 11:53:43'),
(156,28,'PAR-BAG','Bagram','بگرام','بګرام','2026-12-10 11:53:43'),
(157,28,'PAR-JAB','Jabal Saraj','جبل سراج','جبل سراج','2026-12-10 11:53:43'),
(158,28,'PAR-KOH','Koh Safi','کوه صافی','کوه صافي','2026-12-10 11:53:43'),
(159,28,'PAR-SAL','Salang','سالنگ','سالنګ','2026-12-10 11:53:43'),
(160,28,'PAR-SHI','Shinwari','شینواری','شینواري','2026-12-10 11:53:43'),
(161,28,'PAR-SIA','Siah Gerd','سیاه‌گرد','سیاه ګرد','2026-12-10 11:53:43'),
(162,29,'SAM-AYB','Aybak','ایبک','ایبک','2026-12-10 11:53:43'),
(163,29,'SAM-DAR','Darah Sof Balla','دره صوف بالا','دره صوف بالا','2026-12-10 11:53:43'),
(164,29,'SAM-DARP','Darah Sof Payan','دره صوف پایین','دره صوف پائین','2026-12-10 11:53:43'),
(165,29,'SAM-FIR','Feroz Nakhchir','فیروز نخچیر','فیروز نخچیر','2026-12-10 11:53:43'),
(166,29,'SAM-HAZ','Hazrat Sultan','حضرت سلطان','حضرت سلطان','2026-12-10 11:53:43'),
(167,30,'SAR-SAR','Sar-e-Pol','سرپل','سرپل','2026-12-10 11:53:43'),
(168,30,'SAR-BAL','Balkhab','بلخاب','بلخاب','2026-12-10 11:53:43'),
(169,30,'SAR-GOS','Gosfandi','گوسفندی','ګوسفندي','2026-12-10 11:53:43'),
(170,30,'SAR-KOH','Kohistanat','کوهستانات','کوهستانات','2026-12-10 11:53:43'),
(171,30,'SAR-SAN','Sangcharak','سنگچارک','سنګچارک','2026-12-10 11:53:43'),
(172,30,'SAR-SAY','Sayyad','سید','سید','2026-12-10 11:53:43'),
(173,31,'TAK-TAL','Taloqan','تالقان','تالقان','2026-12-10 11:53:43'),
(174,31,'TAK-BAN','Bangi','بنگي','بنګي','2026-12-10 11:53:43'),
(175,31,'TAK-CHA','Chal','چال','چال','2026-12-10 11:53:43'),
(176,31,'TAK-DAS','Dasht-e-Qala','دشت قلعه','دشت کلا','2026-12-10 11:53:43'),
(177,31,'TAK-FAR','Farkhar','فرخار','فرخار','2026-12-10 11:53:43'),
(178,31,'TAK-HAZ','Hazar Sumuch','هزارسموچ','هزار سموچ','2026-12-10 11:53:43'),
(179,32,'URU-TAR','Tarinkot','ترین‌کوت','ترینکوټ','2026-12-10 11:53:43'),
(180,32,'URU-CHA','Chora','چوره','چوره','2026-12-10 11:53:43'),
(181,32,'URU-DEH','Dehrawud','دهراود','دهراود','2026-12-10 11:53:43'),
(182,32,'URU-GIZ','Gizab','گیزاب','ګیزاب','2026-12-10 11:53:43'),
(183,32,'URU-KHA','Khas Uruzgan','خاص ارزگان','خاص ارزګان','2026-12-10 11:53:43'),
(184,33,'WAR-MAI','Maidan Shahr','میدان شهر','میدان ښار','2026-12-10 11:53:43'),
(185,33,'WAR-CHK','Chak-e-Wardak','چک وردک','چک وردګ','2026-12-10 11:53:43'),
(186,33,'WAR-DAY','Day Mirdad','دای میرداد','دای میرداد','2026-12-10 11:53:43'),
(187,33,'WAR-HES','Hesa-ye-Awal Behsud','حصه اول بهسود','حصه اول بهسود','2026-12-10 11:53:43'),
(188,33,'WAR-JAG','Jaghatu','جغتو','جغتو','2026-12-10 11:53:43'),
(189,33,'WAR-NER','Nerkh','نرخ','نرخ','2026-12-10 11:53:43'),
(190,34,'ZAB-QAL','Qalat','قلات','کلات','2026-12-10 11:53:43'),
(191,34,'ZAB-ARG','Arghandab','ارغنداب','ارغنداب','2026-12-10 11:53:43'),
(192,34,'ZAB-DAY','Daychopan','دایچوپان','دایچوپان','2026-12-10 11:53:43'),
(193,34,'ZAB-SHA','Shah Joy','شاه‌جوی','شاه جوي','2026-12-10 11:53:43'),
(194,34,'ZAB-SHU','Shinkay','شینکی','شینکي','2026-12-10 11:53:43');
/*!40000 ALTER TABLE `districts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `employee_contracts`
--

DROP TABLE IF EXISTS `employee_contracts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `employee_contracts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `contract_start_date` date NOT NULL,
  `contract_end_date` date DEFAULT NULL,
  `base_monthly_salary` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency_code` varchar(10) NOT NULL DEFAULT 'AFN',
  `contract_type` enum('salary','commission','percentage','combined') NOT NULL DEFAULT 'salary',
  `status` enum('active','expired','terminated') NOT NULL DEFAULT 'active',
  `document_path` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_contract_employee` (`employee_id`),
  KEY `idx_contract_dates` (`contract_start_date`,`contract_end_date`),
  KEY `fk_contract_created_by` (`created_by`),
  CONSTRAINT `fk_contract_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_contract_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employee_contracts`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `employee_contracts` WRITE;
/*!40000 ALTER TABLE `employee_contracts` DISABLE KEYS */;
INSERT INTO `employee_contracts` VALUES
(1,2,'2026-12-08','2027-12-08',0.00,'AFN','salary','active',NULL,NULL,1,'2026-12-08 11:15:12','2026-12-08 11:15:12'),
(2,3,'2026-12-10','2027-12-10',0.00,'AFN','commission','active',NULL,NULL,1,'2026-12-10 08:00:58','2026-12-10 08:00:58'),
(3,1,'2026-12-10',NULL,0.00,'AFN','salary','active',NULL,NULL,1,'2026-12-10 09:06:16','2026-12-10 09:06:16'),
(4,4,'2026-12-10','2027-12-10',0.00,'AFN','commission','active',NULL,NULL,3,'2026-12-10 10:00:34','2026-12-10 10:00:34'),
(5,5,'2026-12-10',NULL,0.00,'AFN','commission','active',NULL,NULL,1,'2026-12-10 10:38:18','2026-12-10 10:38:18');
/*!40000 ALTER TABLE `employee_contracts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `employee_salary_settings`
--

DROP TABLE IF EXISTS `employee_salary_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `employee_salary_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `salary_type` enum('monthly','commission','percentage_profit','combined') NOT NULL DEFAULT 'monthly',
  `monthly_salary` decimal(15,2) NOT NULL DEFAULT 0.00,
  `fixed_per_order` decimal(15,2) NOT NULL DEFAULT 0.00,
  `profit_percentage` decimal(8,2) NOT NULL DEFAULT 0.00,
  `effective_from` date NOT NULL,
  `effective_until` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_salary_employee` (`employee_id`),
  KEY `fk_salary_created_by` (`created_by`),
  CONSTRAINT `fk_salary_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_salary_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employee_salary_settings`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `employee_salary_settings` WRITE;
/*!40000 ALTER TABLE `employee_salary_settings` DISABLE KEYS */;
INSERT INTO `employee_salary_settings` VALUES
(1,2,'commission',0.00,100.00,0.00,'2026-12-08','2027-12-08',1,1,'2026-12-08 11:15:12'),
(2,3,'commission',0.00,100.00,0.00,'2026-12-10',NULL,1,1,'2026-12-10 08:00:58'),
(3,1,'monthly',0.00,0.00,0.00,'2026-12-12',NULL,1,1,'2026-12-10 09:06:16'),
(4,4,'commission',0.00,100.00,0.00,'2026-12-10',NULL,1,3,'2026-12-10 10:00:34'),
(5,5,'commission',0.00,100.00,0.00,'2026-12-10',NULL,1,1,'2026-12-10 10:38:18');
/*!40000 ALTER TABLE `employee_salary_settings` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `employees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `employee_code` varchar(50) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `employee_type` varchar(50) NOT NULL DEFAULT 'seller',
  `father_name` varchar(150) DEFAULT NULL,
  `national_id` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `phone` varchar(30) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `whatsapp` varchar(30) DEFAULT NULL,
  `facebook_page_name` varchar(150) DEFAULT NULL,
  `facebook_page_url` varchar(255) DEFAULT NULL,
  `facebook_image` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `employment_status` enum('active','inactive','suspended','terminated') NOT NULL DEFAULT 'active',
  `description` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `employee_code` (`employee_code`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `idx_employees_name` (`full_name`),
  KEY `idx_employees_status` (`employment_status`),
  KEY `fk_employees_created_by` (`created_by`),
  KEY `fk_employees_updated_by` (`updated_by`),
  KEY `idx_employees_email` (`email`),
  CONSTRAINT `fk_employees_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_employees_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_employees_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
INSERT INTO `employees` VALUES
(1,NULL,'EMP-00001','Esmat','seller','Multan',NULL,'employees/f6057404a8d4f7f1.jpg','0780164299',NULL,'0780164299','Naseri','Facebook.com/naseri',NULL,'Kabul karte Now','active','دا مدیر دي',1,2,'2026-12-08 09:23:05','2026-12-12 14:17:56'),
(2,NULL,'EMP-20261208-6351','Edrees','seller','Amin','1399-1203-36366','employees/02399287f75f9747.jpeg','0786161053',NULL,'0749479605','SehatMart','Facebook.com/sehatmart',NULL,'Kabul 8th District','active','ادریس امین آرین',1,NULL,'2026-12-08 11:15:12','2026-12-08 11:15:12'),
(3,NULL,'EMP-20261210-9926','Edrees Amin Aryan','manager','Ibne Amin','1399-1203-36366','employees/f0d8e36be0fa20a8.jpg','0786636357',NULL,'0799232005','SehatMart','Facebook.com/sehatmart','employees/fb/6da21c1ec94c8b22.jpg','Kabul 8th District','active','منیجر عمومی است',1,1,'2026-12-10 08:00:57','2026-12-10 09:14:22'),
(4,NULL,'EMP-20261210-3285','Mustafa','seller','M. Arif','12345','employees/f116112fe2d0a285.jpg','0764387063',NULL,'0789748865','Nasra Beauty','Facebook.com/nasra','employees/fb/963b9a25179746a1.jpg','Kabul 8th District','active','دا زما نانی دي',3,1,'2026-12-10 10:00:34','2026-12-10 10:27:07'),
(5,NULL,'EMP-20261210-7153','Abrar','seller','M shapoor','1399-1203-36222','employees/863c201cbcc1e60b.jpg','0786636357',NULL,'0780164299','Live Beauty','Facebook.com/livebeaity',NULL,'Kabul 8th District','active','Broooo',1,NULL,'2026-12-10 10:38:18','2026-12-10 10:38:18');
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `exchange_rates`
--

DROP TABLE IF EXISTS `exchange_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `exchange_rates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `from_currency` varchar(10) NOT NULL,
  `to_currency` varchar(10) NOT NULL,
  `exchange_rate` decimal(18,6) NOT NULL,
  `effective_date` date NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_exchange_date` (`effective_date`),
  KEY `fk_exchange_from` (`from_currency`),
  KEY `fk_exchange_to` (`to_currency`),
  KEY `fk_exchange_user` (`created_by`),
  CONSTRAINT `fk_exchange_from` FOREIGN KEY (`from_currency`) REFERENCES `currencies` (`code`),
  CONSTRAINT `fk_exchange_to` FOREIGN KEY (`to_currency`) REFERENCES `currencies` (`code`),
  CONSTRAINT `fk_exchange_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exchange_rates`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `exchange_rates` WRITE;
/*!40000 ALTER TABLE `exchange_rates` DISABLE KEYS */;
/*!40000 ALTER TABLE `exchange_rates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `expense_categories`
--

DROP TABLE IF EXISTS `expense_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `expense_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expense_categories`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `expense_categories` WRITE;
/*!40000 ALTER TABLE `expense_categories` DISABLE KEYS */;
INSERT INTO `expense_categories` VALUES
(1,'Office Expenses','General office expenses','2026-12-06 12:29:21'),
(2,'Transportation','Transportation and travel costs','2026-12-06 12:29:21'),
(3,'Marketing','Marketing and advertising expenses','2026-12-06 12:29:21'),
(4,'Utilities','Electricity, internet and utilities','2026-12-06 12:29:21'),
(5,'Other','Other business expenses','2026-12-06 12:29:21'),
(6,'Rent',NULL,'2026-12-07 21:07:20'),
(7,'Salaries',NULL,'2026-12-07 21:07:20'),
(8,'Delivery',NULL,'2026-12-07 21:07:20'),
(9,'Sponsorship',NULL,'2026-12-07 21:07:20'),
(10,'Purchases',NULL,'2026-12-07 21:07:20');
/*!40000 ALTER TABLE `expense_categories` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency_code` varchar(10) NOT NULL DEFAULT 'AFN',
  `expense_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `receipt_path` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_expense_date` (`expense_date`),
  KEY `fk_expense_category` (`category_id`),
  KEY `fk_expense_user` (`created_by`),
  CONSTRAINT `fk_expense_category` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_expense_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expenses`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
INSERT INTO `expenses` VALUES
(1,8,'به ارزان قیمت',150.00,'AFN','2026-12-09','به حساب حاجی مراد',NULL,1,'2026-12-09 06:23:41');
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `facebook_pages`
--

DROP TABLE IF EXISTS `facebook_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `facebook_pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint(20) unsigned NOT NULL,
  `page_name` varchar(150) NOT NULL,
  `page_url` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_facebook_employee` (`employee_id`),
  CONSTRAINT `fk_facebook_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facebook_pages`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `facebook_pages` WRITE;
/*!40000 ALTER TABLE `facebook_pages` DISABLE KEYS */;
/*!40000 ALTER TABLE `facebook_pages` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `inventory_balances`
--

DROP TABLE IF EXISTS `inventory_balances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory_balances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `warehouse_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `quantity` decimal(15,3) NOT NULL DEFAULT 0.000,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_warehouse_product` (`warehouse_id`,`product_id`),
  KEY `fk_inventory_product` (`product_id`),
  CONSTRAINT `fk_inventory_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `fk_inventory_warehouse` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_balances`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `inventory_balances` WRITE;
/*!40000 ALTER TABLE `inventory_balances` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventory_balances` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `login_history`
--

DROP TABLE IF EXISTS `login_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `login_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `result` enum('success','failure') NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_login_user` (`user_id`,`created_at`),
  CONSTRAINT `1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_history`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `login_history` WRITE;
/*!40000 ALTER TABLE `login_history` DISABLE KEYS */;
INSERT INTO `login_history` VALUES
(1,1,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','success',NULL,'2026-12-07 20:54:04'),
(2,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-07 20:56:00'),
(3,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','failure','bad_credentials','2026-12-07 21:18:43'),
(4,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','failure','bad_credentials','2026-12-07 21:18:54'),
(5,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','failure','bad_credentials','2026-12-07 21:19:04'),
(6,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','failure','bad_credentials','2026-12-07 21:19:35'),
(7,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-07 21:20:43'),
(8,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-07 21:40:03'),
(9,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-07 22:02:25'),
(10,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-08 06:53:23'),
(11,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-08 09:16:06'),
(12,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-08 09:54:35'),
(13,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-08 10:16:31'),
(14,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-08 10:16:45'),
(15,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-08 11:57:52'),
(16,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-09 04:47:33'),
(17,1,'192.168.0.101','Mozilla/5.0 (iPhone; CPU iPhone OS 26_6_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/158.0.8127.86 Mobile/15E148 Safari/604.1','failure','bad_credentials','2026-12-09 05:23:44'),
(18,1,'192.168.0.101','Mozilla/5.0 (iPhone; CPU iPhone OS 26_6_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/158.0.8127.86 Mobile/15E148 Safari/604.1','failure','bad_credentials','2026-12-09 05:24:09'),
(19,1,'192.168.0.100','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','failure','bad_credentials','2026-12-09 05:24:42'),
(20,1,'192.168.0.100','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','failure','bad_credentials','2026-12-09 05:25:19'),
(21,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-09 08:02:38'),
(22,3,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','failure','bad_credentials','2026-12-10 09:54:34'),
(23,3,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-10 09:54:41'),
(24,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-10 10:13:55'),
(25,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-10 10:26:25'),
(26,1,'127.0.0.1','Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36','success',NULL,'2026-12-10 11:56:57');
/*!40000 ALTER TABLE `login_history` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `notification_type` varchar(80) DEFAULT NULL,
  `reference_type` varchar(80) DEFAULT NULL,
  `reference_id` bigint(20) unsigned DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `type` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_notification_user_read` (`user_id`,`is_read`),
  CONSTRAINT `fk_notification_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `order_campaign_attributions`
--

DROP TABLE IF EXISTS `order_campaign_attributions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_campaign_attributions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `campaign_id` bigint(20) unsigned NOT NULL,
  `attribution_percentage` decimal(8,2) NOT NULL DEFAULT 100.00,
  `attributed_revenue` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_order_campaign` (`order_id`,`campaign_id`),
  KEY `fk_attribution_campaign` (`campaign_id`),
  CONSTRAINT `fk_attribution_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `sponsorship_campaigns` (`id`),
  CONSTRAINT `fk_attribution_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_campaign_attributions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `order_campaign_attributions` WRITE;
/*!40000 ALTER TABLE `order_campaign_attributions` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_campaign_attributions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `order_deliveries`
--

DROP TABLE IF EXISTS `order_deliveries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_deliveries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `delivery_company_id` bigint(20) unsigned NOT NULL,
  `province_id` bigint(20) unsigned DEFAULT NULL,
  `district_id` bigint(20) unsigned DEFAULT NULL,
  `tracking_number` varchar(100) DEFAULT NULL,
  `actual_delivery_cost` decimal(15,2) NOT NULL DEFAULT 0.00,
  `customer_delivery_charge` decimal(15,2) NOT NULL DEFAULT 0.00,
  `delivery_status` enum('pending','submitted_to_company','in_transit','delivered','not_delivered','returned') NOT NULL DEFAULT 'pending',
  `sent_to_company_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_order_delivery_order` (`order_id`),
  KEY `idx_order_delivery_status` (`delivery_status`),
  KEY `fk_order_delivery_company` (`delivery_company_id`),
  KEY `fk_order_delivery_province` (`province_id`),
  KEY `fk_order_delivery_district` (`district_id`),
  KEY `fk_order_delivery_created_by` (`created_by`),
  CONSTRAINT `fk_order_delivery_company` FOREIGN KEY (`delivery_company_id`) REFERENCES `delivery_companies` (`id`),
  CONSTRAINT `fk_order_delivery_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_order_delivery_district` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_order_delivery_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  CONSTRAINT `fk_order_delivery_province` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_deliveries`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `order_deliveries` WRITE;
/*!40000 ALTER TABLE `order_deliveries` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_deliveries` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `sku` varchar(80) DEFAULT NULL,
  `quantity` decimal(15,3) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `unit_cost` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `line_total` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_item_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES
(1,1,4,'Spray white tag','SPRAY-WHIT-8731',1.000,1000.00,100.00,0.00,1000.00,'2026-12-10 12:36:29'),
(2,1,4,'Spray white tag','SPRAY-WHIT-8731',1.000,1000.00,100.00,0.00,1000.00,'2026-12-10 12:36:29'),
(3,2,4,'Spray white tag','SPRAY-WHIT-8731',1.000,1000.00,100.00,0.00,1000.00,'2026-12-10 12:37:34'),
(4,2,4,'Spray white tag','SPRAY-WHIT-8731',1.000,1000.00,100.00,0.00,1000.00,'2026-12-10 12:37:34'),
(5,3,4,'Spray white tag','SPRAY-WHIT-8731',1.000,1000.00,100.00,0.00,1000.00,'2026-12-10 12:43:40'),
(6,3,4,'Spray white tag','SPRAY-WHIT-8731',1.000,1000.00,100.00,0.00,1000.00,'2026-12-10 12:43:40'),
(7,4,4,'Spray white tag','SPRAY-WHIT-8731',1.000,1000.00,100.00,0.00,1000.00,'2026-12-10 13:09:17'),
(8,4,2,'Gluta max','G001',1.000,1000.00,100.00,0.00,1000.00,'2026-12-10 13:09:17'),
(9,4,4,'Spray white tag','SPRAY-WHIT-8731',3.000,800.00,100.00,0.00,2400.00,'2026-12-10 13:09:17'),
(10,4,2,'Gluta max','G001',2.000,500.00,100.00,0.00,1000.00,'2026-12-10 13:09:17'),
(11,5,2,'Gluta max','G001',2.000,1200.00,100.00,0.00,2400.00,'2026-12-12 08:48:53'),
(12,5,1,'Psoriasis','P001',2.000,1000.00,100.00,0.00,2000.00,'2026-12-12 08:48:53'),
(13,6,1,'Psoriasis','P001',1.000,1000.00,100.00,0.00,1000.00,'2026-12-12 08:55:41'),
(14,7,4,'Spray white tag','SPRAY-WHIT-8731',1.000,1000.00,100.00,0.00,1000.00,'2026-12-12 09:15:45'),
(15,8,3,'Spray white tag','SPRAY-WHIT-1339',2.000,1000.00,150.00,0.00,2000.00,'2026-12-12 12:25:54'),
(16,8,4,'Spray white tag','SPRAY-WHIT-8731',3.000,1000.00,100.00,0.00,3000.00,'2026-12-12 12:25:54'),
(17,9,1,'Psoriasis','P001',1.000,1000.00,100.00,0.00,1000.00,'2026-12-12 12:29:37');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `order_return_items`
--

DROP TABLE IF EXISTS `order_return_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_return_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `return_id` bigint(20) unsigned NOT NULL,
  `order_item_id` bigint(20) unsigned NOT NULL,
  `quantity` decimal(15,3) NOT NULL,
  `condition_status` enum('resalable','damaged','unusable') NOT NULL DEFAULT 'resalable',
  `refund_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_return_item_return` (`return_id`),
  KEY `fk_return_item_order_item` (`order_item_id`),
  CONSTRAINT `fk_return_item_order_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`),
  CONSTRAINT `fk_return_item_return` FOREIGN KEY (`return_id`) REFERENCES `order_returns` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_return_items`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `order_return_items` WRITE;
/*!40000 ALTER TABLE `order_return_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_return_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `order_returns`
--

DROP TABLE IF EXISTS `order_returns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_returns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `return_number` varchar(50) NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('requested','approved','rejected','received','inspected','completed') NOT NULL DEFAULT 'requested',
  `refund_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `requested_by` bigint(20) unsigned DEFAULT NULL,
  `inspected_by` bigint(20) unsigned DEFAULT NULL,
  `requested_at` datetime NOT NULL DEFAULT current_timestamp(),
  `completed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `return_number` (`return_number`),
  KEY `idx_return_order` (`order_id`),
  KEY `idx_return_status` (`status`),
  KEY `fk_return_requested_by` (`requested_by`),
  KEY `fk_return_inspected_by` (`inspected_by`),
  CONSTRAINT `fk_return_inspected_by` FOREIGN KEY (`inspected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_return_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  CONSTRAINT `fk_return_requested_by` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_returns`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `order_returns` WRITE;
/*!40000 ALTER TABLE `order_returns` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_returns` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `order_status_history`
--

DROP TABLE IF EXISTS `order_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_status_history` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `old_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL,
  `changed_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_order_history` (`order_id`),
  KEY `fk_order_history_user` (`changed_by`),
  CONSTRAINT `fk_order_history_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_history_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_history`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `order_status_history` WRITE;
/*!40000 ALTER TABLE `order_status_history` DISABLE KEYS */;
INSERT INTO `order_status_history` VALUES
(1,1,NULL,'pending_review',NULL,1,'2026-12-10 12:36:29'),
(2,2,NULL,'pending_review',NULL,1,'2026-12-10 12:37:34'),
(3,3,NULL,'pending_review',NULL,1,'2026-12-10 12:43:40'),
(4,4,NULL,'pending_review',NULL,1,'2026-12-10 13:09:17'),
(5,5,NULL,'pending_review',NULL,1,'2026-12-12 08:48:53'),
(6,6,NULL,'pending_review',NULL,1,'2026-12-12 08:55:41'),
(7,7,NULL,'pending_review',NULL,1,'2026-12-12 09:15:45'),
(8,8,NULL,'pending_review',NULL,1,'2026-12-12 12:25:54'),
(9,9,NULL,'pending_review',NULL,1,'2026-12-12 12:29:37'),
(10,9,'pending_review','delivered','',1,'2026-12-12 12:34:35'),
(11,9,'delivered','delivered','',1,'2026-12-12 15:09:17');
/*!40000 ALTER TABLE `order_status_history` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(50) NOT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `employee_id` bigint(20) unsigned DEFAULT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending_review','confirmed','preparing','dispatched','in_transit','delivered','completed','cancelled','return_requested','returned') NOT NULL DEFAULT 'pending_review',
  `subtotal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency_code` varchar(10) NOT NULL DEFAULT 'AFN',
  `delivery_cost` decimal(15,2) NOT NULL DEFAULT 0.00,
  `delivery_customer_charge` decimal(15,2) NOT NULL DEFAULT 0.00,
  `delivery_payer` enum('customer','business','shared') NOT NULL DEFAULT 'customer',
  `notes` text DEFAULT NULL,
  `confirmed_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `idx_order_customer` (`customer_id`),
  KEY `idx_order_employee` (`employee_id`),
  KEY `idx_order_status` (`status`),
  KEY `idx_order_date` (`order_date`),
  KEY `fk_order_created_by` (`created_by`),
  KEY `fk_order_updated_by` (`updated_by`),
  CONSTRAINT `fk_order_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_order_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `fk_order_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `fk_order_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,'ORD-20261210-3148',3,NULL,'2026-12-10 17:06:29','pending_review',2000.00,0.00,2000.00,'AFN',0.00,0.00,'customer','ساعت ١٢ تسلیم شود',NULL,NULL,NULL,1,NULL,'2026-12-10 12:36:29','2026-12-10 12:36:29'),
(2,'ORD-20261210-4583',5,NULL,'2026-12-10 17:07:34','pending_review',2000.00,0.00,2000.00,'AFN',0.00,0.00,'customer','Jsjsje',NULL,NULL,NULL,1,NULL,'2026-12-10 12:37:34','2026-12-10 12:37:34'),
(3,'ORD-20261210-3209',6,NULL,'2026-12-10 17:13:40','pending_review',2000.00,0.00,2000.00,'AFN',0.00,0.00,'customer','Jsjsje',NULL,NULL,NULL,1,NULL,'2026-12-10 12:43:40','2026-12-10 12:43:40'),
(4,'ORD-20261210-1351',7,NULL,'2026-12-10 17:39:17','pending_review',5400.00,0.00,5400.00,'AFN',0.00,0.00,'customer','تا ١٢ تسلیم شوه',NULL,NULL,NULL,1,NULL,'2026-12-10 13:09:17','2026-12-10 13:09:17'),
(5,'ORD-20261212-9730',8,NULL,'2026-12-12 13:18:53','pending_review',4400.00,0.00,4400.00,'AFN',0.00,0.00,'customer','',NULL,NULL,NULL,1,NULL,'2026-12-12 08:48:53','2026-12-12 08:48:53'),
(6,'ORD-20261212-5414',9,NULL,'2026-12-12 13:25:41','pending_review',1000.00,0.00,1000.00,'AFN',0.00,0.00,'customer','ساعت ١٢ تسلیم شود',NULL,NULL,NULL,1,NULL,'2026-12-12 08:55:41','2026-12-12 08:55:41'),
(7,'ORD-20261212-2684',10,NULL,'2026-12-12 13:45:45','pending_review',1000.00,0.00,1000.00,'AFN',0.00,0.00,'customer','ساعت ١٢ تسلیم شود',NULL,NULL,NULL,1,NULL,'2026-12-12 09:15:45','2026-12-12 09:15:45'),
(8,'ORD-20261212-1574',12,NULL,'2026-12-12 16:55:54','pending_review',5000.00,0.00,5000.00,'AFN',0.00,0.00,'customer','ساعت ١٢ تسلیم شود',NULL,NULL,NULL,1,NULL,'2026-12-12 12:25:54','2026-12-12 12:25:54'),
(9,'ORD-20261212-1617',13,NULL,'2026-12-12 16:59:37','delivered',1000.00,0.00,1000.00,'AFN',0.00,0.00,'customer','ساعت ١٢ تسلیم شود',NULL,NULL,NULL,1,NULL,'2026-12-12 12:29:37','2026-12-12 12:34:35');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `payment_type` enum('customer_payment','refund') NOT NULL DEFAULT 'customer_payment',
  `amount` decimal(15,2) NOT NULL,
  `currency_code` varchar(10) NOT NULL DEFAULT 'AFN',
  `payment_method` enum('cash','bank_transfer','mobile_money','other') NOT NULL DEFAULT 'cash',
  `reference_number` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `received_by` bigint(20) unsigned DEFAULT NULL,
  `payment_date` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_payment_order` (`order_id`),
  KEY `idx_payment_date` (`payment_date`),
  KEY `fk_payment_user` (`received_by`),
  CONSTRAINT `fk_payment_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  CONSTRAINT `fk_payment_user` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `payroll_adjustments`
--

DROP TABLE IF EXISTS `payroll_adjustments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll_adjustments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `payroll_record_id` bigint(20) unsigned NOT NULL,
  `adjustment_type` enum('bonus','deduction') NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `reason` text NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_adjustment_payroll` (`payroll_record_id`),
  KEY `fk_adjustment_user` (`created_by`),
  CONSTRAINT `fk_adjustment_payroll` FOREIGN KEY (`payroll_record_id`) REFERENCES `payroll_records` (`id`),
  CONSTRAINT `fk_adjustment_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payroll_adjustments`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `payroll_adjustments` WRITE;
/*!40000 ALTER TABLE `payroll_adjustments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payroll_adjustments` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `payroll_periods`
--

DROP TABLE IF EXISTS `payroll_periods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll_periods` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `period_name` varchar(100) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('draft','approved','paid','closed') NOT NULL DEFAULT 'draft',
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_payroll_period` (`start_date`,`end_date`),
  KEY `fk_payroll_period_created_by` (`created_by`),
  KEY `fk_payroll_period_approved_by` (`approved_by`),
  CONSTRAINT `fk_payroll_period_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_payroll_period_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payroll_periods`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `payroll_periods` WRITE;
/*!40000 ALTER TABLE `payroll_periods` DISABLE KEYS */;
/*!40000 ALTER TABLE `payroll_periods` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `payroll_records`
--

DROP TABLE IF EXISTS `payroll_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payroll_records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `payroll_period_id` bigint(20) unsigned NOT NULL,
  `employee_id` bigint(20) unsigned NOT NULL,
  `base_salary` decimal(15,2) NOT NULL DEFAULT 0.00,
  `fixed_commission` decimal(15,2) NOT NULL DEFAULT 0.00,
  `percentage_commission` decimal(15,2) NOT NULL DEFAULT 0.00,
  `bonuses` decimal(15,2) NOT NULL DEFAULT 0.00,
  `deductions` decimal(15,2) NOT NULL DEFAULT 0.00,
  `net_salary` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency_code` varchar(10) NOT NULL DEFAULT 'AFN',
  `status` enum('pending','approved','paid') NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_employee_payroll` (`payroll_period_id`,`employee_id`),
  KEY `fk_payroll_record_employee` (`employee_id`),
  CONSTRAINT `fk_payroll_record_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `fk_payroll_record_period` FOREIGN KEY (`payroll_period_id`) REFERENCES `payroll_periods` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payroll_records`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `payroll_records` WRITE;
/*!40000 ALTER TABLE `payroll_records` DISABLE KEYS */;
/*!40000 ALTER TABLE `payroll_records` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `display_name` varchar(150) NOT NULL,
  `module` varchar(80) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `product_categories`
--

DROP TABLE IF EXISTS `product_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `name_fa` varchar(150) DEFAULT NULL,
  `name_ps` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_category_parent` (`parent_id`),
  CONSTRAINT `fk_category_parent` FOREIGN KEY (`parent_id`) REFERENCES `product_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_categories`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `product_categories` WRITE;
/*!40000 ALTER TABLE `product_categories` DISABLE KEYS */;
INSERT INTO `product_categories` VALUES
(1,NULL,'Apparel',NULL,NULL,NULL,NULL,'active','2026-12-07 21:07:20','2026-12-07 21:07:20'),
(2,NULL,'Electronics',NULL,NULL,NULL,NULL,'active','2026-12-07 21:07:20','2026-12-07 21:07:20'),
(3,NULL,'Home',NULL,NULL,NULL,NULL,'active','2026-12-07 21:07:20','2026-12-07 21:07:20'),
(4,NULL,'Beauty',NULL,NULL,NULL,NULL,'active','2026-12-07 21:07:20','2026-12-07 21:07:20'),
(5,NULL,'Other',NULL,NULL,NULL,NULL,'active','2026-12-07 21:07:20','2026-12-07 21:07:20');
/*!40000 ALTER TABLE `product_categories` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_product_images` (`product_id`),
  CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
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
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `sku` varchar(80) NOT NULL,
  `name` varchar(200) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `name_fa` varchar(200) DEFAULT NULL,
  `name_ps` varchar(200) DEFAULT NULL,
  `product_type` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `introduction` text DEFAULT NULL,
  `description_fa` text DEFAULT NULL,
  `description_ps` text DEFAULT NULL,
  `real_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `limit_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency_code` varchar(10) NOT NULL DEFAULT 'AFN',
  `quantity` decimal(15,3) NOT NULL DEFAULT 0.000,
  `stock_alert_amount` decimal(15,3) NOT NULL DEFAULT 5.000,
  `size_weight` varchar(100) DEFAULT NULL,
  `use_for` text DEFAULT NULL,
  `status` enum('active','inactive','discontinued') NOT NULL DEFAULT 'active',
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  KEY `idx_product_name` (`name`),
  KEY `idx_product_category` (`category_id`),
  KEY `idx_product_status` (`status`),
  KEY `fk_product_created_by` (`created_by`),
  KEY `fk_product_updated_by` (`updated_by`),
  CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_product_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_product_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,4,'P001','Psoriasis','products/prod_6adec61cf542b83d.jpg','پیسوریازیس','پیسوریازیس',NULL,'محصول پیسوریازیس برای درمان امراز خوشکی جلد',NULL,NULL,NULL,100.00,1000.00,0.00,'AFN',150.000,5.000,'100','برای امراز خوشکی استفاده میشود','active',1,1,'2026-12-08 07:15:21','2026-12-10 07:31:23'),
(2,4,'G001','Gluta max','products/prod_4794a6b9d7c9b84c.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,100.00,1000.00,0.00,'AFN',80.000,5.000,'100','برای درمان لکه و جوش و تیرگی سورت استفاده میشود','active',1,1,'2026-12-08 11:00:20','2026-12-12 09:05:23'),
(3,4,'SPRAY-WHIT-1339','Spray white tag','products/prod_f3cb4685a460f5c2.jpg','سپری وایتگ','وایتگ سپری',NULL,'چوشیده نمیشه','السلام علیکم! د صحت مارت Sehat Mart ته ښه راغلاست! ستاسو پیغام زموږ لپاره ارزښت لري. څنګه درسره مرسته کولی شو؟\r\n\r\n\r\nسلام و خوش آمدید به صحت مورد Sehat Mart! پیام شما برای ما ارزشمند است. چطور می‌توانیم به شما کمک کنیم؟\r\n\r\n\r\nHello and welcome to Sehat Mart! Thank you for contacting us. How can we assist you today?',NULL,NULL,150.00,1000.00,0.00,'AFN',150.000,15.000,'100','برای امراز خوشکی استفاده میشود همچنان برای هر نوع خشکی','active',1,1,'2026-12-10 07:13:08','2026-12-10 07:30:19'),
(4,4,'SPRAY-WHIT-8731','Spray white tag','products/prod_528e0fafda390731.jpg','سپری وایتگ','وایتگ سپری',NULL,'Kaksbwlsbsmsn','Hsjslsvswlb',NULL,NULL,100.00,1000.00,0.00,'AFN',150.000,15.000,'100','برای امراز خوشکی استفاده میشود همچنان برای هر نوع خشکی','active',1,NULL,'2026-12-10 07:19:02','2026-12-10 07:19:02'),
(5,2,'MOBILE-3903','Mobile','products/prod_22c3deb5ca34fd1e.jpg',NULL,NULL,NULL,'Vsbs was slz s','Hels slsvss ss',NULL,NULL,500.00,1500.00,1000.00,'AFN',50.000,5.000,'3 inch','Calling','active',1,NULL,'2026-12-10 07:41:22','2026-12-10 07:41:22');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `provinces`
--

DROP TABLE IF EXISTS `provinces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `provinces` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(10) DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `name_fa` varchar(120) DEFAULT NULL,
  `name_ps` varchar(120) DEFAULT NULL,
  `delivery_rate` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `provinces`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `provinces` WRITE;
/*!40000 ALTER TABLE `provinces` DISABLE KEYS */;
INSERT INTO `provinces` VALUES
(1,'BAD','Badakhshan','بدخشان','بدخشان',0.00,'2026-12-10 11:53:42'),
(2,'BDG','Badghis','بادغیس','بادغیس',0.00,'2026-12-10 11:53:42'),
(3,'BGL','Baghlan','بغلان','بغلان',0.00,'2026-12-10 11:53:42'),
(4,'BAL','Balkh','بلخ','بلخ',0.00,'2026-12-10 11:53:42'),
(5,'BAM','Bamyan','بامیان','بامیان',0.00,'2026-12-10 11:53:42'),
(6,'DAY','Daykundi','دایکندی','دایکندي',0.00,'2026-12-10 11:53:42'),
(7,'FAR','Farah','فراه','فراه',0.00,'2026-12-10 11:53:42'),
(8,'FYB','Faryab','فاریاب','فاریاب',0.00,'2026-12-10 11:53:42'),
(9,'GAZ','Ghazni','غزنی','غزني',0.00,'2026-12-10 11:53:42'),
(10,'GHO','Ghor','غور','غور',0.00,'2026-12-10 11:53:42'),
(11,'HEL','Helmand','هلمند','هلمند',0.00,'2026-12-10 11:53:42'),
(12,'HER','Herat','هرات','هرات',0.00,'2026-12-10 11:53:42'),
(13,'JAW','Jowzjan','جوزجان','جوزجان',0.00,'2026-12-10 11:53:42'),
(14,'KAB','Kabul','کابل','کابل',100.00,'2026-12-10 11:53:42'),
(15,'KAN','Kandahar','کندهار','کندهار',0.00,'2026-12-10 11:53:42'),
(16,'KAP','Kapisa','کاپیسا','کاپیسا',0.00,'2026-12-10 11:53:42'),
(17,'KHO','Khost','خوست','خوست',0.00,'2026-12-10 11:53:42'),
(18,'KNR','Kunar','کنر','کنر',0.00,'2026-12-10 11:53:42'),
(19,'KUND','Kunduz','کندز','کندز',0.00,'2026-12-10 11:53:42'),
(20,'LAG','Laghman','لغمان','لغمان',0.00,'2026-12-10 11:53:42'),
(21,'LOG','Logar','لوگر','لوګر',0.00,'2026-12-10 11:53:42'),
(22,'NAN','Nangarhar','ننگرهار','ننګرهار',0.00,'2026-12-10 11:53:42'),
(23,'NIM','Nimroz','نیمروز','نیمروز',0.00,'2026-12-10 11:53:43'),
(24,'NUR','Nuristan','نورستان','نورستان',0.00,'2026-12-10 11:53:43'),
(25,'PIA','Paktia','پکتیا','پکتیا',0.00,'2026-12-10 11:53:43'),
(26,'PKA','Paktika','پکتیکا','پکتیکا',0.00,'2026-12-10 11:53:43'),
(27,'PAN','Panjshir','پنجشیر','پنجشیر',0.00,'2026-12-10 11:53:43'),
(28,'PAR','Parwan','پروان','پروان',0.00,'2026-12-10 11:53:43'),
(29,'SAM','Samangan','سمنگان','سمنګان',0.00,'2026-12-10 11:53:43'),
(30,'SAR','Sar-e-Pol','سرپل','سرپل',0.00,'2026-12-10 11:53:43'),
(31,'TAK','Takhar','تخار','تخار',0.00,'2026-12-10 11:53:43'),
(32,'URU','Uruzgan','ارزگان','ارزګان',0.00,'2026-12-10 11:53:43'),
(33,'WAR','Wardak','میدان وردک','میدان وردګ',0.00,'2026-12-10 11:53:43'),
(34,'ZAB','Zabul','زابل','زابل',0.00,'2026-12-10 11:53:43');
/*!40000 ALTER TABLE `provinces` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `remember_tokens`
--

DROP TABLE IF EXISTS `remember_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `remember_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `selector` char(24) NOT NULL,
  `validator_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `selector` (`selector`),
  KEY `idx_rt_user` (`user_id`),
  KEY `idx_rt_selector` (`selector`),
  CONSTRAINT `1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `remember_tokens`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `remember_tokens` WRITE;
/*!40000 ALTER TABLE `remember_tokens` DISABLE KEYS */;
INSERT INTO `remember_tokens` VALUES
(18,1,'46451200dc32a7bb76d9088b','65df57aa2d83f6befdddffed75a62eeb7e06b62cc43cb3652568a3534fc02299','2027-01-11 14:52:52','2026-12-12 10:22:52');
/*!40000 ALTER TABLE `remember_tokens` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_permissions` (
  `role_id` bigint(20) unsigned NOT NULL,
  `permission_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `fk_role_permissions_permission` (`permission_id`),
  CONSTRAINT `fk_role_permissions_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_role_permissions_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permissions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `display_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES
(1,'super_admin','Super Admin','Full system access',1,'2026-12-06 12:29:21','2026-12-06 12:29:21'),
(2,'admin','Admin','Administrative access',1,'2026-12-06 12:29:21','2026-12-06 12:29:21'),
(3,'manager','Manager','Operational and employee management',1,'2026-12-06 12:29:21','2026-12-06 12:29:21'),
(4,'employee','Employee','Order and assigned operational access',1,'2026-12-06 12:29:21','2026-12-06 12:29:21');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `sponsorship_campaigns`
--

DROP TABLE IF EXISTS `sponsorship_campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sponsorship_campaigns` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `campaign_name` varchar(200) NOT NULL,
  `employee_id` bigint(20) unsigned NOT NULL,
  `facebook_page_id` bigint(20) unsigned DEFAULT NULL,
  `page_name` varchar(200) DEFAULT NULL,
  `page_url` varchar(500) DEFAULT NULL,
  `whatsapp_account_id` bigint(20) unsigned DEFAULT NULL,
  `wa_number` varchar(30) DEFAULT NULL,
  `campaign_start` date DEFAULT NULL,
  `campaign_end` date DEFAULT NULL,
  `budget` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency_code` varchar(10) NOT NULL DEFAULT 'AFN',
  `status` enum('planned','active','paused','completed','cancelled') NOT NULL DEFAULT 'planned',
  `description` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_campaign_employee` (`employee_id`),
  KEY `idx_campaign_status` (`status`),
  KEY `fk_campaign_facebook` (`facebook_page_id`),
  KEY `fk_campaign_whatsapp` (`whatsapp_account_id`),
  KEY `fk_campaign_created_by` (`created_by`),
  CONSTRAINT `fk_campaign_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_campaign_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `fk_campaign_facebook` FOREIGN KEY (`facebook_page_id`) REFERENCES `facebook_pages` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_campaign_whatsapp` FOREIGN KEY (`whatsapp_account_id`) REFERENCES `business_whatsapp_accounts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sponsorship_campaigns`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `sponsorship_campaigns` WRITE;
/*!40000 ALTER TABLE `sponsorship_campaigns` DISABLE KEYS */;
INSERT INTO `sponsorship_campaigns` VALUES
(1,'Psoriasis',5,NULL,NULL,NULL,NULL,NULL,'2026-12-12','2026-12-15',500.00,'AFN','active','اولین سپانسر فیسبوک ',1,'2026-12-12 12:00:07','2026-12-12 12:00:07'),
(2,'شمشمک',5,NULL,'','',NULL,NULL,'2026-12-12','2026-12-15',500.00,'AFN','active','نو جدید',1,'2026-12-12 12:18:48','2026-12-12 12:22:50'),
(3,'شمشمک',5,NULL,'Live Beauty','https://Facebook.com/livebeaity',NULL,NULL,'2026-12-12','2026-12-15',500.00,'AFN','active','Hjvytf',1,'2026-12-12 13:23:08','2026-12-12 13:23:08');
/*!40000 ALTER TABLE `sponsorship_campaigns` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `sponsorship_expenses`
--

DROP TABLE IF EXISTS `sponsorship_expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sponsorship_expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `campaign_id` bigint(20) unsigned NOT NULL,
  `expense_title` varchar(200) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency_code` varchar(10) NOT NULL DEFAULT 'AFN',
  `expense_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `receipt_path` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_sponsorship_expense_campaign` (`campaign_id`),
  KEY `fk_sponsorship_expense_user` (`created_by`),
  CONSTRAINT `fk_sponsorship_expense_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `sponsorship_campaigns` (`id`),
  CONSTRAINT `fk_sponsorship_expense_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sponsorship_expenses`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `sponsorship_expenses` WRITE;
/*!40000 ALTER TABLE `sponsorship_expenses` DISABLE KEYS */;
/*!40000 ALTER TABLE `sponsorship_expenses` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `sponsorship_products`
--

DROP TABLE IF EXISTS `sponsorship_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sponsorship_products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `campaign_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_campaign_product` (`campaign_id`,`product_id`),
  KEY `fk_sponsorship_product_product` (`product_id`),
  CONSTRAINT `fk_sponsorship_product_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `sponsorship_campaigns` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sponsorship_product_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sponsorship_products`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `sponsorship_products` WRITE;
/*!40000 ALTER TABLE `sponsorship_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `sponsorship_products` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `stock_transactions`
--

DROP TABLE IF EXISTS `stock_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `warehouse_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `transaction_type` enum('opening','purchase','sale','sale_reversal','return','return_reversal','adjustment','damaged','transfer_in','transfer_out') NOT NULL,
  `quantity` decimal(15,3) NOT NULL,
  `reference_type` varchar(50) DEFAULT NULL,
  `reference_id` bigint(20) unsigned DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_stock_product` (`product_id`),
  KEY `idx_stock_reference` (`reference_type`,`reference_id`),
  KEY `idx_stock_date` (`created_at`),
  KEY `fk_stock_warehouse` (`warehouse_id`),
  KEY `fk_stock_created_by` (`created_by`),
  CONSTRAINT `fk_stock_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_stock_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `fk_stock_warehouse` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_transactions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `stock_transactions` WRITE;
/*!40000 ALTER TABLE `stock_transactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_transactions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `system_settings`
--

DROP TABLE IF EXISTS `system_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `system_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(150) NOT NULL,
  `setting_value` longtext DEFAULT NULL,
  `setting_group` varchar(100) NOT NULL DEFAULT 'general',
  `description` text DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`),
  KEY `fk_setting_user` (`updated_by`),
  CONSTRAINT `fk_setting_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_settings`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `system_settings` WRITE;
/*!40000 ALTER TABLE `system_settings` DISABLE KEYS */;
INSERT INTO `system_settings` VALUES
(1,'app_name','Morad MIS','general','Application name',1,'2026-12-06 12:29:21','2026-12-12 11:46:15'),
(2,'default_currency','AFN','currency','Default business currency',1,'2026-12-06 12:29:21','2026-12-12 11:46:15'),
(3,'default_language','en','localization','Default application language',1,'2026-12-06 12:29:21','2026-12-12 11:46:27'),
(4,'timezone','Asia/Kabul','general','Application timezone',1,'2026-12-06 12:29:21','2026-12-12 11:46:15'),
(5,'date_format','Y-m-d','localization','Application date format',1,'2026-12-06 12:29:21','2026-12-12 11:46:15'),
(6,'stock_deduction_status','confirmed','inventory','Deduct inventory when an order is confirmed',1,'2026-12-06 12:29:21','2026-12-12 11:46:15'),
(7,'primary_currency','AFN','general',NULL,1,'2026-12-07 21:07:20','2026-12-12 11:46:15'),
(8,'usd_exchange_rate','70','general',NULL,1,'2026-12-07 21:07:20','2026-12-12 11:46:15'),
(9,'low_stock_default_alert','5','general',NULL,1,'2026-12-07 21:07:20','2026-12-12 11:46:15'),
(10,'company_name','Morad MIS','general',NULL,1,'2026-12-07 21:07:20','2026-12-12 11:46:15'),
(11,'app_logo',NULL,'branding',NULL,NULL,'2026-12-13 08:17:30','2026-12-13 08:17:30'),
(12,'app_favicon',NULL,'branding',NULL,NULL,'2026-12-13 08:17:30','2026-12-13 08:17:30'),
(13,'business_phone','','business',NULL,NULL,'2026-12-13 08:17:30','2026-12-13 08:17:30'),
(14,'business_email','','business',NULL,NULL,'2026-12-13 08:17:30','2026-12-13 08:17:30'),
(15,'business_address','','business',NULL,NULL,'2026-12-13 08:17:30','2026-12-13 08:17:30');
/*!40000 ALTER TABLE `system_settings` ENABLE KEYS */;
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
  `role_id` bigint(20) unsigned NOT NULL,
  `username` varchar(80) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `last_login_at` datetime DEFAULT NULL,
  `password_changed_at` datetime DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `photo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_role` (`role_id`),
  KEY `idx_users_status` (`status`),
  KEY `fk_users_created_by` (`created_by`),
  KEY `fk_users_updated_by` (`updated_by`),
  CONSTRAINT `fk_users_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `fk_users_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,1,'superadmin','superadmin@morad.local','$2y$12$waF.moTdkQ/8S7M/vy4BVuu2//GPhb7llKnnKyQfO5hQA2mI.MVie','active','2026-12-13 12:24:35',NULL,NULL,NULL,'2026-12-07 20:48:46','2026-12-13 07:54:35','users/838251123a1f1f75.png'),
(2,3,'idress.amin',NULL,'$2y$12$QlBLyrZZpmf71mfZsO3Wt.oziC9MpEOlG1B5ackRh404yNEymcXuy','active','2026-12-12 18:47:17',NULL,1,NULL,'2026-12-10 08:00:58','2026-12-12 14:17:17',NULL),
(3,2,'edrees',NULL,'$2y$12$8RVMw5tQKVWcjve1uqKFm.HwWf4Wd/0vK9E/boXRGWSy0HjZ6MI9a','active','2026-12-12 18:46:02',NULL,1,NULL,'2026-12-10 09:54:12','2026-12-12 14:16:02',NULL),
(4,4,'mustafa',NULL,'$2y$12$jh5kEJlmfiOqFXvKAazpge1jruxT5kjKafeZGHdnhk4uk9HQ.Qarm','active',NULL,NULL,3,NULL,'2026-12-10 10:00:34','2026-12-10 10:00:34',NULL),
(5,4,'abrar',NULL,'$2y$12$ZcfyxelLYqCNS0Dy27o5Q.SMju6Sm0nonvR7HYiFiTMzjcwazizaq','active',NULL,NULL,1,NULL,'2026-12-10 10:38:18','2026-12-10 10:38:18',NULL),
(6,4,'Esmat',NULL,'$2y$12$lvpsjyFo8NE1u4aey7Lh5e2OKrmq2kDtgnVS3ZHwBKZZOxNpjlTvy','active','2026-12-12 18:48:06',NULL,2,NULL,'2026-12-12 14:17:56','2026-12-12 14:18:06',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `warehouses`
--

DROP TABLE IF EXISTS `warehouses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `warehouses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `address` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warehouses`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `warehouses` WRITE;
/*!40000 ALTER TABLE `warehouses` DISABLE KEYS */;
INSERT INTO `warehouses` VALUES
(1,'Main Warehouse','Main inventory location',NULL,1,'active','2026-12-06 12:29:21'),
(2,'Central Warehouse',NULL,NULL,0,'active','2026-12-07 21:07:20');
/*!40000 ALTER TABLE `warehouses` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Dumping routines for database 'morad_mis'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-13 13:24:30
