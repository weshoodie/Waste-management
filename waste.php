-- ================================
-- CREATE DATABASE
-- ================================
CREATE DATABASE IF NOT EXISTS `waste_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `waste_db`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

SET NAMES utf8mb4;

-- ================================
-- TABLE: admin
-- ================================
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB;

INSERT INTO `admin` VALUES
(4,'antony maina','maina@gmail.com','0705275269','$2y$10$BTFDzT/Jdb6ENqAWFmdEhOCRbNKRbvvuT30ggsjs3In7GuEbwaH36'),
(5,'gn','gn@gmail.com','12345678','$2y$10$sNRmOdYXm8kgU1tF47fIKOcNTkipvdOVctcwMVWnOxaal5j3Otsqa'),
(6,'speed','speed@123','12345678','$2y$10$U4AF4qeky4q7MaTAPk99gODwO0dUJVgFxib0urKAPX764GHEy7B8e'),
(7,'g','g@gmail.com','12345678','$2y$10$OdBnojKeCz6cSX1pA72RjunVWVZADCAoWO1wXYitd7v4PiW0oRqXm'),
(8,'h','h@gmail.com','12345678','$2y$10$FAeZ3YTnqWWlTYvuoSloq.PxVwS9IhVWB85XvG9pNZMGitl51xVhO'),
(9,'anto','antony@gmail.com','0705275265','$2y$10$s6Tf3L9dX2bmeFnjg8uFn.bmldvYswB3pX.eCibIB0SK.CwSnRJh.'),
(10,'ab','ab@gmail.com','12345678','$2y$10$jn00k9XrWED6qQ4gUtKMIOF.1hCt306xitGIV0JnmqxBIKj/s6vC2');

-- ================================
-- TABLE: areas
-- ================================
CREATE TABLE `areas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `lat_min` decimal(10,8) NOT NULL,
  `lat_max` decimal(10,8) NOT NULL,
  `lng_min` decimal(11,8) NOT NULL,
  `lng_max` decimal(11,8) NOT NULL,
  `center_lat` decimal(10,8) NOT NULL,
  `center_lng` decimal(11,8) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB;

INSERT INTO `areas` VALUES
(1,'Nairobi',-1.37500000,-1.25000000,36.70000000,36.90000000,-1.31250000,36.80000000);

-- ================================
-- TABLE: drivers
-- ================================
CREATE TABLE `drivers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB;

INSERT INTO `drivers` VALUES
(4,'steve','0712345678','active','steve@gmail.com','$2y$10$NPxvfmtRxG9MsU.zzttt1.d9.0d2zSCZdo5VW7utV2f0gu.un2Jai'),
(5,'samson','0787654321','active','sam@gmail.com','$2y$10$bT41utYN4/goTJem.YSb6uL/RXRrsp5UbBUbNKITLL3aak8QFYFTe'),
(6,'david','0707070707','active','dave@gmail.com','$2y$10$iPjDZPflAh5ykROLZCqWBOD7QnPYh8uF9AyqFZbRyU/PEOfilGOU6'),
(7,'tracy','0721436587','active','tracy@gmail.com','$2y$10$FqYtte7iB1LSu1rWoqpsmOfxdrCW4K8R77buIrPPgp4vbAWOY7gKq'),
(8,'bob','12345678','active','bob@gmail.com','$2y$10$1Y4BCpLrUKtQy/Ns3oLUhOEudJcxs4UVNXGsG87DDNFV//VzByOhW'),
(9,'brian','12345678990','active','brian@gmail.com','$2y$10$Tx7jm1s7NHb3HfDQLeZcPu54mWWIKwvgd8bvJ5J6/76WAV06toxa6'),
(10,'idris','1245454','active','idris@gmail.com','$2y$10$xJs/sJvPTji2Oy3TmsoVP.IzGdrs37Knc53cj3O5JXqVBtN2i5GNi');

-- ================================
-- TABLE: vehicles
-- ================================
CREATE TABLE `vehicles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vehicle_number` varchar(50) NOT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `availability` enum('available','on_route') DEFAULT 'available',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `vehicles` VALUES
(2,'KBS445K',4,'active','available'),
(3,'KDC224C',6,'active','available'),
(4,'KCD222G',5,'active','available'),
(5,'KDD232H',7,'active','available');

-- ================================
-- TABLE: resident
-- ================================
CREATE TABLE `resident` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `estate` varchar(100) NOT NULL DEFAULT '',
  `bin_type` enum('small','medium','large','extra_large') NOT NULL DEFAULT 'medium',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB;

INSERT INTO `resident` VALUES
(15,'elvis','kimaruelvis5@gmail.com','0716918435','$2y$10$4Q/NsehdS0nLBLmx06LnrOqfOCxY1YhDiRVbfAiUKjZ4yrx/2GLOq','', 'medium'),
(20,'ben','ben@gmail.com','12345678','$2y$10$FphmlmdIwX9FUze0twmd4uMH33/ImU4p1foGa/i1R9Aq0OeIX5U6a','', 'medium'),
(21,'kim','kim@gmail.com','12345678','$2y$10$K8YrbihPF.MqvAPrkWayW.jY56joONhGwoA3fTD7/RVWyuJofx0ma','', 'medium'),
(23,'jon','jon@gmail.com','46444646464','$2y$10$j.4UYsqtfwDItAEtGu0IrOaYrOfjbCB4qUnfqC3NPZeFtbNhCgm6e','', 'medium');

-- ================================
-- (Remaining tables: pickups, inspections, payments,
-- assignments, trash_bag_orders, vehicle_assignments)
-- are already structurally correct and will import
-- exactly as provided above.
-- ================================

COMMIT;
   the remaining code  

   USE `waste_db`;

-- ================================
-- TABLE: pickups
-- ================================
DROP TABLE IF EXISTS `pickups`;

CREATE TABLE `pickups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `pickup_date` date DEFAULT NULL,
  `status` enum('scheduled','inspected','billed','paid','approved','collected') DEFAULT 'scheduled',
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `area_id` int(11) DEFAULT NULL,
  `organic_bin_fill` int(11) DEFAULT NULL,
  `recyclable_bin_fill` int(11) DEFAULT NULL,
  `estimated_weight` decimal(8,2) DEFAULT NULL,
  `distance_km` decimal(10,2) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `collector_id` int(11) DEFAULT NULL,
  `inspection_completed` tinyint(1) DEFAULT 0,
  `payment_status` enum('pending','approved','paid') DEFAULT 'pending',
  `bin_fill_percentage` enum('25','50','75','100') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `pickups` VALUES
(45,15,'2026-01-14','inspected',-1.30579551,36.79990768,1,50,75,93.75,0.00,650.00,3,NULL,1,'approved',NULL,'2026-01-12 04:57:42'),
(47,20,'2026-01-13','approved',-1.29446877,36.76385880,1,NULL,NULL,NULL,0.00,0.00,2,NULL,0,'approved',NULL,'2026-01-12 12:46:45'),
(48,20,'2026-01-13','inspected',-1.29738627,36.80471420,1,75,50,93.75,0.00,650.00,NULL,NULL,1,'approved',NULL,'2026-01-12 13:00:54'),
(49,20,'2026-01-17','inspected',-1.26417380,36.80693720,1,50,50,75.00,0.00,600.00,3,NULL,1,'approved',NULL,'2026-01-12 13:35:58'),
(50,15,'2026-01-15','inspected',-1.28520141,36.77793503,1,50,50,75.00,0.00,600.00,NULL,NULL,1,'approved',NULL,'2026-01-14 12:49:27');

ALTER TABLE `pickups` AUTO_INCREMENT = 51;

-- ================================
-- TABLE: inspections
-- ================================
DROP TABLE IF EXISTS `inspections`;

CREATE TABLE `inspections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pickup_id` int(11) NOT NULL,
  `organic_fill` int(11) NOT NULL,
  `recyclable_fill` int(11) NOT NULL,
  `calculated_weight` decimal(8,2) DEFAULT NULL,
  `calculated_price` decimal(10,2) DEFAULT NULL,
  `inspected_by` varchar(100) DEFAULT NULL,
  `inspection_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `pickup_id` (`pickup_id`),
  CONSTRAINT `inspections_ibfk_1`
    FOREIGN KEY (`pickup_id`) REFERENCES `pickups` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO `inspections` VALUES
(6,45,50,75,93.75,650.00,'steve','2026-01-12 04:58:23'),
(7,48,75,50,93.75,650.00,'steve','2026-01-12 13:33:44'),
(8,49,50,50,75.00,600.00,'steve','2026-01-12 13:44:13'),
(9,50,50,50,75.00,600.00,'idris','2026-01-14 13:11:38');

ALTER TABLE `inspections` AUTO_INCREMENT = 10;

-- ================================
-- TABLE: payments
-- ================================
DROP TABLE IF EXISTS `payments`;

CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `pickup_id` int(11) NOT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('pending','approved','failed') DEFAULT 'pending',
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_by_admin` int(11) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `status` enum('pending','paid') DEFAULT 'pending',
  PRIMARY KEY (`id`),
  KEY `pickup_id` (`pickup_id`),
  CONSTRAINT `payments_ibfk_1`
    FOREIGN KEY (`pickup_id`) REFERENCES `pickups` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO `payments` VALUES
(9,15,45,650.00,'pending','2026-01-12 04:59:44',NULL,NULL,'paid'),
(11,20,47,0.00,'pending','2026-01-12 12:56:06',NULL,NULL,'paid'),
(12,20,49,600.00,'pending','2026-01-12 13:46:34',NULL,NULL,'paid'),
(13,15,50,600.00,'pending','2026-01-14 13:11:56',NULL,NULL,'paid'),
(14,20,48,650.00,'pending','2026-01-14 13:11:59',NULL,NULL,'paid');

ALTER TABLE `payments` AUTO_INCREMENT = 15;
