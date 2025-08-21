-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: parcel_lockbox_system
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `deliveries`
--

DROP TABLE IF EXISTS `deliveries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `deliveries` (
  `id` varchar(50) NOT NULL,
  `lockbox_id` varchar(50) NOT NULL,
  `customer_id` varchar(50) NOT NULL,
  `pin` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivered_at` timestamp NULL DEFAULT NULL,
  `expected_items` int(11) NOT NULL DEFAULT 1,
  `rider_name` varchar(100) NOT NULL,
  `rider_contact` varchar(20) NOT NULL,
  `company` varchar(100) NOT NULL,
  `status` enum('pending','delivered','canceled') NOT NULL DEFAULT 'pending',
  `delivery_method` enum('cod','paid') NOT NULL DEFAULT 'paid',
  `amount` decimal(10,2) DEFAULT 0.00,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_deliveries_status` (`status`),
  KEY `idx_deliveries_lockbox` (`lockbox_id`),
  KEY `idx_deliveries_customer` (`customer_id`),
  KEY `idx_deliveries_created` (`created_at`),
  CONSTRAINT `deliveries_ibfk_1` FOREIGN KEY (`lockbox_id`) REFERENCES `lockboxes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `deliveries_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `deliveries`
--

LOCK TABLES `deliveries` WRITE;
/*!40000 ALTER TABLE `deliveries` DISABLE KEYS */;
INSERT INTO `deliveries` VALUES ('del001','lock001','cust001','123456','2025-06-10 06:49:18','2025-06-10 06:49:18',2,'Rider Mike','09171234568','SpeedyShip','delivered','paid',150.00,'2025-06-10 06:49:18'),('del002','lock001','cust001','654321','2025-06-10 06:49:18','2025-06-10 07:41:00',1,'Rider Kate','09179998888','ZoomXpress','delivered','cod',299.99,'2025-06-10 07:41:00');
/*!40000 ALTER TABLE `deliveries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery_companies`
--

DROP TABLE IF EXISTS `delivery_companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `delivery_companies` (
  `id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `avg_delivery_time_minutes` int(11) DEFAULT 0,
  `total_deliveries` int(11) DEFAULT 0,
  `on_time_percentage` decimal(5,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_companies`
--

LOCK TABLES `delivery_companies` WRITE;
/*!40000 ALTER TABLE `delivery_companies` DISABLE KEYS */;
INSERT INTO `delivery_companies` VALUES ('comp001','SpeedyShip','https://example.com/logos/speedy.png',45,100,92.50,'2025-06-10 06:49:46','2025-06-10 06:49:46'),('comp002','ZoomXpress','https://example.com/logos/zoom.png',30,50,88.00,'2025-06-10 06:49:46','2025-06-10 06:49:46');
/*!40000 ALTER TABLE `delivery_companies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery_evidence`
--

DROP TABLE IF EXISTS `delivery_evidence`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `delivery_evidence` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `delivery_id` varchar(50) NOT NULL,
  `file_url` varchar(500) NOT NULL,
  `file_type` enum('image','video') DEFAULT 'image',
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `delivery_id` (`delivery_id`),
  CONSTRAINT `delivery_evidence_ibfk_1` FOREIGN KEY (`delivery_id`) REFERENCES `deliveries` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_evidence`
--

LOCK TABLES `delivery_evidence` WRITE;
/*!40000 ALTER TABLE `delivery_evidence` DISABLE KEYS */;
INSERT INTO `delivery_evidence` VALUES (1,'del001','http://localhost/lovable/images/1.png','image','2025-06-10 06:49:35'),(2,'del001','http://localhost/lovable/images/2.png','video','2025-06-10 06:49:35'),(3,'del002','http://localhost/lovable/images/3.png','image','2025-06-10 06:49:35');
/*!40000 ALTER TABLE `delivery_evidence` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery_logs`
--

DROP TABLE IF EXISTS `delivery_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `delivery_logs` (
  `id` varchar(50) NOT NULL,
  `rider_id` varchar(50) NOT NULL,
  `rider_name` varchar(100) NOT NULL,
  `lockbox_id` varchar(50) NOT NULL,
  `lockbox_location` varchar(255) NOT NULL,
  `delivery_date` date NOT NULL,
  `delivery_time` time NOT NULL,
  `day_of_week` varchar(10) NOT NULL,
  `comments` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `lockbox_id` (`lockbox_id`),
  KEY `idx_delivery_logs_date` (`delivery_date`),
  KEY `idx_delivery_logs_rider` (`rider_id`),
  CONSTRAINT `delivery_logs_ibfk_1` FOREIGN KEY (`lockbox_id`) REFERENCES `lockboxes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_logs`
--

LOCK TABLES `delivery_logs` WRITE;
/*!40000 ALTER TABLE `delivery_logs` DISABLE KEYS */;
INSERT INTO `delivery_logs` VALUES ('log001','r001','Rider Mike','lock001','Lobby - Tower 1','2025-06-10','14:49:50','Tuesday','Delivered successfully.','2025-06-10 06:49:50'),('log002','r002','Rider Kate','lock001','Lobby - Tower 1','2025-06-10','14:49:50','Tuesday','Customer unavailable.','2025-06-10 06:49:50');
/*!40000 ALTER TABLE `delivery_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lockboxes`
--

DROP TABLE IF EXISTS `lockboxes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lockboxes` (
  `id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `status` enum('available','occupied','maintenance') NOT NULL DEFAULT 'available',
  `customer_id` varchar(50) DEFAULT NULL,
  `last_connected` timestamp NULL DEFAULT NULL,
  `serial_number` varchar(100) NOT NULL,
  `wifi_status` enum('online','offline') DEFAULT 'offline',
  `battery_level` int(11) DEFAULT 0 CHECK (`battery_level` >= 0 and `battery_level` <= 100),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `serial_number` (`serial_number`),
  KEY `idx_lockboxes_status` (`status`),
  KEY `idx_lockboxes_customer` (`customer_id`),
  CONSTRAINT `lockboxes_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lockboxes`
--

LOCK TABLES `lockboxes` WRITE;
/*!40000 ALTER TABLE `lockboxes` DISABLE KEYS */;
INSERT INTO `lockboxes` VALUES ('lock001','Lockbox A','Lobby - Tower 1','occupied','cust001','2025-06-10 06:49:13','SN-001','online',85,'2025-06-10 06:49:13','2025-06-10 06:49:13'),('lock002','Lockbox B','Basement - Zone 2','available',NULL,NULL,'SN-002','offline',55,'2025-06-10 06:49:13','2025-06-10 06:49:13'),('lock003','Lockbox C','Reception Desk','maintenance',NULL,NULL,'SN-003','offline',20,'2025-06-10 06:49:13','2025-06-10 06:49:13');
/*!40000 ALTER TABLE `lockboxes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rental_requests`
--

DROP TABLE IF EXISTS `rental_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rental_requests` (
  `id` varchar(50) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `lockbox_id` varchar(50) NOT NULL,
  `request_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_by` varchar(50) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `lockbox_id` (`lockbox_id`),
  KEY `approved_by` (`approved_by`),
  KEY `idx_rental_requests_status` (`status`),
  CONSTRAINT `rental_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rental_requests_ibfk_2` FOREIGN KEY (`lockbox_id`) REFERENCES `lockboxes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `rental_requests_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rental_requests`
--

LOCK TABLES `rental_requests` WRITE;
/*!40000 ALTER TABLE `rental_requests` DISABLE KEYS */;
INSERT INTO `rental_requests` VALUES ('req001','cust001','lock002','2025-06-10 06:49:42','approved','admin001','2025-06-10 06:49:42','Approved for 3 months'),('req002','cust001','lock003','2025-06-10 06:49:42','pending',NULL,NULL,'Waiting for maintenance to finish');
/*!40000 ALTER TABLE `rental_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `avatar` varchar(255) DEFAULT NULL,
  `rent_start` date DEFAULT NULL,
  `rent_end` date DEFAULT NULL,
  `rent_paid` tinyint(1) DEFAULT 0,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES ('admin001','Alice Admin','admin@example.com','adminpass','admin',NULL,NULL,NULL,0,'Office 9, HQ Building','09998887766','2025-06-10 06:49:07','2025-06-10 06:49:07'),('cust001','John Doe','customer@example.com','password123','customer',NULL,'2025-01-01','2025-12-31',1,'123 Elm Street','09171234567','2025-06-10 06:49:07','2025-06-10 06:49:07');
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

-- Dump completed on 2025-06-13 21:05:45
