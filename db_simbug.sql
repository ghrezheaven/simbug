/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-13.0.2-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: db_simbug
-- ------------------------------------------------------
-- Server version	13.0.2-MariaDB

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
-- Current Database: `db_simbug`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_simbug` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `db_simbug`;

--
-- Table structure for table `kunjungan`
--

DROP TABLE IF EXISTS `kunjungan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `kunjungan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `waktu_masuk` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `waktu_masuk` (`waktu_masuk`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=149 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kunjungan`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `kunjungan` WRITE;
/*!40000 ALTER TABLE `kunjungan` DISABLE KEYS */;
INSERT INTO `kunjungan` VALUES
(1,4,'2026-11-07 14:03:00'),
(2,8,'2026-11-07 19:13:00'),
(3,2,'2026-11-07 06:27:00'),
(4,3,'2026-11-07 15:15:00'),
(5,10,'2026-11-07 07:27:00'),
(6,11,'2026-11-09 17:37:00'),
(7,3,'2026-11-09 20:36:00'),
(8,5,'2026-11-09 17:03:00'),
(9,2,'2026-11-10 15:34:00'),
(10,10,'2026-11-10 08:19:00'),
(11,4,'2026-11-10 17:43:00'),
(12,6,'2026-11-10 10:37:00'),
(13,12,'2026-11-11 17:31:00'),
(14,5,'2026-11-11 18:27:00'),
(15,7,'2026-11-11 18:29:00'),
(16,3,'2026-11-11 17:29:00'),
(17,10,'2026-11-11 14:15:00'),
(18,6,'2026-11-11 18:44:00'),
(19,2,'2026-11-11 18:05:00'),
(20,6,'2026-11-12 21:07:00'),
(21,10,'2026-11-12 17:10:00'),
(22,9,'2026-11-12 18:09:00'),
(23,7,'2026-11-12 20:26:00'),
(24,11,'2026-11-12 06:42:00'),
(25,4,'2026-11-12 07:35:00'),
(26,13,'2026-11-12 17:56:00'),
(27,7,'2026-11-13 07:05:00'),
(28,13,'2026-11-13 20:30:00'),
(29,11,'2026-11-13 18:04:00'),
(30,9,'2026-11-13 07:44:00'),
(31,10,'2026-11-13 12:36:00'),
(32,9,'2026-11-14 17:31:00'),
(33,6,'2026-11-14 07:49:00'),
(34,8,'2026-11-14 12:47:00'),
(35,7,'2026-11-14 12:25:00'),
(36,2,'2026-11-14 20:31:00'),
(37,5,'2026-11-14 07:28:00'),
(38,4,'2026-11-14 15:17:00'),
(39,3,'2026-11-14 19:52:00'),
(40,10,'2026-11-16 08:11:00'),
(41,6,'2026-11-16 08:42:00'),
(42,8,'2026-11-16 11:31:00'),
(43,7,'2026-11-16 19:11:00'),
(44,11,'2026-11-16 12:00:00'),
(45,3,'2026-11-16 08:34:00'),
(46,11,'2026-11-17 16:55:00'),
(47,13,'2026-11-17 18:55:00'),
(48,7,'2026-11-17 18:35:00'),
(49,4,'2026-11-17 15:25:00'),
(50,2,'2026-11-17 15:30:00'),
(51,8,'2026-11-18 13:03:00'),
(52,2,'2026-11-18 07:36:00'),
(53,5,'2026-11-18 08:06:00'),
(54,3,'2026-11-18 20:39:00'),
(55,11,'2026-11-18 06:55:00'),
(56,9,'2026-11-18 11:24:00'),
(57,10,'2026-11-18 08:16:00'),
(58,12,'2026-11-18 20:38:00'),
(59,9,'2026-11-19 16:19:00'),
(60,3,'2026-11-19 07:06:00'),
(61,12,'2026-11-19 18:47:00'),
(62,13,'2026-11-19 12:53:00'),
(63,10,'2026-11-19 18:33:00'),
(64,5,'2026-11-20 08:34:00'),
(65,10,'2026-11-20 20:48:00'),
(66,7,'2026-11-20 17:41:00'),
(67,13,'2026-11-21 14:10:00'),
(68,6,'2026-11-21 14:14:00'),
(69,10,'2026-11-21 17:49:00'),
(70,7,'2026-11-23 18:14:00'),
(71,12,'2026-11-23 10:31:00'),
(72,5,'2026-11-23 14:01:00'),
(73,11,'2026-11-23 21:50:00'),
(74,10,'2026-11-23 12:16:00'),
(75,8,'2026-11-23 10:38:00'),
(76,9,'2026-11-23 20:28:00'),
(77,7,'2026-11-24 13:30:00'),
(78,13,'2026-11-24 17:57:00'),
(79,3,'2026-11-24 17:00:00'),
(80,5,'2026-11-24 16:41:00'),
(81,11,'2026-11-24 13:41:00'),
(82,9,'2026-11-24 07:42:00'),
(83,10,'2026-11-24 08:24:00'),
(84,8,'2026-11-24 18:48:00'),
(85,9,'2026-11-25 07:46:00'),
(86,4,'2026-11-25 15:25:00'),
(87,8,'2026-11-25 18:05:00'),
(88,7,'2026-11-25 18:10:00'),
(89,2,'2026-11-26 19:09:00'),
(90,4,'2026-11-26 17:38:00'),
(91,11,'2026-11-26 21:42:00'),
(92,9,'2026-11-26 20:09:00'),
(93,10,'2026-11-27 20:27:00'),
(94,4,'2026-11-27 21:12:00'),
(95,2,'2026-11-27 19:13:00'),
(96,11,'2026-11-27 06:13:00'),
(97,3,'2026-11-27 12:15:00'),
(98,6,'2026-11-27 18:20:00'),
(99,7,'2026-11-27 12:26:00'),
(100,2,'2026-11-28 15:58:00'),
(101,7,'2026-11-28 19:08:00'),
(102,9,'2026-11-28 17:33:00'),
(103,10,'2026-11-28 16:55:00'),
(104,4,'2026-11-30 16:46:00'),
(105,11,'2026-11-30 08:03:00'),
(106,2,'2026-11-30 13:33:00'),
(107,13,'2026-11-30 17:30:00'),
(108,10,'2026-11-30 18:06:00'),
(109,3,'2026-11-30 19:03:00'),
(110,5,'2026-12-01 16:35:00'),
(111,6,'2026-12-01 06:57:00'),
(112,2,'2026-12-01 20:28:00'),
(113,3,'2026-12-01 13:32:00'),
(114,10,'2026-12-02 18:56:00'),
(115,5,'2026-12-02 19:59:00'),
(116,6,'2026-12-02 12:35:00'),
(117,9,'2026-12-02 19:12:00'),
(118,13,'2026-12-02 19:08:00'),
(119,11,'2026-12-02 15:25:00'),
(120,3,'2026-12-02 16:04:00'),
(121,5,'2026-12-03 20:41:00'),
(122,8,'2026-12-03 18:09:00'),
(123,3,'2026-12-03 12:08:00'),
(124,13,'2026-12-03 20:14:00'),
(125,6,'2026-12-03 18:06:00'),
(126,12,'2026-12-03 15:31:00'),
(127,2,'2026-12-03 09:42:00'),
(128,11,'2026-12-03 19:10:00'),
(129,8,'2026-12-04 07:23:00'),
(130,10,'2026-12-04 06:35:00'),
(131,13,'2026-12-04 16:45:00'),
(132,7,'2026-12-04 06:21:00'),
(133,11,'2026-12-04 17:18:00'),
(134,3,'2026-12-04 17:04:00'),
(135,4,'2026-12-04 08:58:00'),
(136,12,'2026-12-04 18:56:00'),
(137,3,'2026-12-05 06:49:00'),
(138,6,'2026-12-05 10:48:00'),
(139,12,'2026-12-05 08:27:00'),
(140,6,'2026-12-07 12:51:00'),
(141,8,'2026-12-07 18:27:00'),
(142,4,'2026-12-07 19:17:00'),
(143,10,'2026-12-07 20:40:00'),
(144,9,'2026-12-07 07:16:00'),
(145,7,'2026-12-07 07:54:00'),
(146,11,'2026-12-07 11:16:00'),
(147,2,'2026-12-07 19:29:00'),
(148,3,'2026-12-07 13:20:10');
/*!40000 ALTER TABLE `kunjungan` ENABLE KEYS */;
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
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` varchar(50) NOT NULL,
  `pass` char(32) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('admin','pengunjung') NOT NULL,
  `jenis` enum('mahasiswa','staf') NOT NULL DEFAULT 'mahasiswa',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user` (`user`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'admin','0192023a7bbd73250516f069df18b500','Petugas Gym','admin','staf','2026-12-07 06:10:21'),
(2,'user1','6ad14ba9986e3615423dfca256d04e3f','Andi Pratama','pengunjung','mahasiswa','2026-12-07 06:10:21'),
(3,'user2','6ad14ba9986e3615423dfca256d04e3f','Siti Rahma','pengunjung','mahasiswa','2026-12-07 06:10:21'),
(4,'user3','6ad14ba9986e3615423dfca256d04e3f','Budi Santoso','pengunjung','mahasiswa','2026-12-07 06:10:21'),
(5,'user4','6ad14ba9986e3615423dfca256d04e3f','Dewi Lestari','pengunjung','mahasiswa','2026-12-07 06:10:21'),
(6,'user5','6ad14ba9986e3615423dfca256d04e3f','Rizky Fauzan','pengunjung','mahasiswa','2026-12-07 06:10:21'),
(7,'user6','6ad14ba9986e3615423dfca256d04e3f','Nadia Putri','pengunjung','staf','2026-12-07 06:10:21'),
(8,'user7','6ad14ba9986e3615423dfca256d04e3f','Fajar Nugroho','pengunjung','mahasiswa','2026-12-07 06:10:21'),
(9,'user8','6ad14ba9986e3615423dfca256d04e3f','Maya Sari','pengunjung','mahasiswa','2026-12-07 06:10:21'),
(10,'user9','6ad14ba9986e3615423dfca256d04e3f','Hendra Wijaya','pengunjung','mahasiswa','2026-12-07 06:10:21'),
(11,'user10','6ad14ba9986e3615423dfca256d04e3f','Lina Marlina','pengunjung','mahasiswa','2026-12-07 06:10:21'),
(12,'user11','6ad14ba9986e3615423dfca256d04e3f','Agus Salim Hajah','pengunjung','mahasiswa','2026-12-07 06:10:21'),
(13,'user12','6ad14ba9986e3615423dfca256d04e3f','Tia Anggraeni','pengunjung','staf','2026-12-07 06:10:21');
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

-- Dump completed on 2026-12-19 10:36:51
