/*
SQLyog Ultimate v10.00 Beta1
MySQL - 5.5.5-10.4.28-MariaDB : Database - dbissp
*********************************************************************
*/


/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`dbissp` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `dbissp`;

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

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

/*Data for the table `failed_jobs` */

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_reset_tokens` */

insert  into `password_reset_tokens`(`email`,`token`,`created_at`) values ('admin@gmail.com','$2y$10$MQmuzfksrEc3M6ZmG945seToks0oaXkhDWq1QNaLtJTWMKhedh9DW','2025-02-18 22:12:41'),('sjjcaraan@dost.gov.ph','$2y$10$hSSn55y9i6awOYhslzytfu90UwxlamTBuwmqWhbMAKaN1yn1TFqgy','2025-01-07 19:08:43');

/*Table structure for table `sessions` */

DROP TABLE IF EXISTS `sessions`;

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

/*Data for the table `sessions` */

insert  into `sessions`(`id`,`user_id`,`ip_address`,`user_agent`,`payload`,`last_activity`) values ('7JHevLCJmOwrdxAynZs0HZSQa3NRjKtZQQyY9eUY',18,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiY2w4eDNiellXYllRNzFlZ0ltbGt3TVRNYnVmcDc1dWVnRVo5N2JYeSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nZXQtYWdlbmNpZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxODtzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMCR6dkxKQzBYS0ROU2RvcFNhalkvWHBlZVpVbXREUnZLcnBlTy83OGpMbU0uTU1HVlhlTFdaeSI7fQ==',1749611452);

/*Table structure for table `tbl_library_funding_source` */

DROP TABLE IF EXISTS `tbl_library_funding_source`;

CREATE TABLE `tbl_library_funding_source` (
  `fnd_id` int(11) NOT NULL AUTO_INCREMENT,
  `fnd_code` varchar(255) NOT NULL,
  `fnd_name` varchar(255) NOT NULL,
  `fnd_datetime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`fnd_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tbl_library_funding_source` */

insert  into `tbl_library_funding_source`(`fnd_id`,`fnd_code`,`fnd_name`,`fnd_datetime`) values (1,'GAA','General Appropriations Act','2024-12-03 15:17:09'),(2,'EXT','Externally Funded','2024-12-03 15:17:34'),(3,'FF','Foreign Funded','2025-02-13 13:16:53');

/*Table structure for table `tbl_library_is_classifications` */

DROP TABLE IF EXISTS `tbl_library_is_classifications`;

CREATE TABLE `tbl_library_is_classifications` (
  `cls_id` tinyint(4) NOT NULL AUTO_INCREMENT,
  `cls_desc` varchar(255) NOT NULL,
  `cls_datetime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`cls_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_library_is_classifications` */

insert  into `tbl_library_is_classifications`(`cls_id`,`cls_desc`,`cls_datetime`) values (1,'Transaction Processing Systems - TPS','2024-12-03 15:47:50'),(2,'Management Information Systems - MIS','2024-12-03 15:48:01'),(3,'Executive Information Systems - EIS','2024-12-03 15:48:10'),(4,'Knowledge Management Systems - KMS','2024-12-03 15:48:21'),(5,'Customer Relation System -  CRS','2025-02-13 13:20:19');

/*Table structure for table `tbl_library_item_category` */

DROP TABLE IF EXISTS `tbl_library_item_category`;

CREATE TABLE `tbl_library_item_category` (
  `cat_id` tinyint(4) NOT NULL AUTO_INCREMENT,
  `cat_name` varchar(255) NOT NULL,
  `cat_datetime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`cat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_library_item_category` */

insert  into `tbl_library_item_category`(`cat_id`,`cat_name`,`cat_datetime`) values (1,'ICT MACHINERIES AND EQUIPMENT','2024-12-03 15:19:23'),(2,'PRINTING EQUIPMENT','2024-12-03 15:19:40'),(3,'ICT SOFTWARE','2024-12-03 15:19:54'),(4,'ICT SUPPLIES AND MATERIALS','2024-12-03 15:20:10'),(5,'SUBSCRIPTION EXPENSES','2024-12-03 15:20:24'),(6,'ICT SOFTWARE SUBSCRIPTION','2024-12-03 15:20:36'),(7,'COMMUNICATION EXPENSES','2024-12-03 15:20:54'),(8,'ICT TRAINING','2024-12-03 15:21:03'),(9,'ICT Seminar','2025-02-13 13:17:53');

/*Table structure for table `tbl_library_services_category` */

DROP TABLE IF EXISTS `tbl_library_services_category`;

CREATE TABLE `tbl_library_services_category` (
  `type_id` int(11) NOT NULL AUTO_INCREMENT,
  `type_code` varchar(5) NOT NULL,
  `type_name` varchar(100) NOT NULL,
  `type_datetime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbl_library_services_category` */

/*Table structure for table `tblagency_fund_sources` */

DROP TABLE IF EXISTS `tblagency_fund_sources`;

CREATE TABLE `tblagency_fund_sources` (
  `fnd_ssp_id` int(10) unsigned NOT NULL COMMENT 'Related ISSP ID.',
  `fnd_time` datetime(3) NOT NULL,
  `fnd_source` char(3) NOT NULL COMMENT 'Source of fund. [GAA-General Appropiration, GIA-Grant in Aids, OTH-Other funding]',
  `fnd_amount` decimal(14,2) NOT NULL COMMENT 'Total budget amount.',
  PRIMARY KEY (`fnd_ssp_id`,`fnd_time`),
  CONSTRAINT `tblagency_fund_sources_ibfk_1` FOREIGN KEY (`fnd_ssp_id`) REFERENCES `tblissps` (`ssp_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Agency''s total budget according to sources.';

/*Data for the table `tblagency_fund_sources` */

insert  into `tblagency_fund_sources`(`fnd_ssp_id`,`fnd_time`,`fnd_source`,`fnd_amount`) values (1,'2025-03-26 10:35:00.014','1','8888888.00'),(1,'2025-03-26 13:25:12.019','2','123123.00'),(2,'2025-05-06 15:00:21.793','1','8888888.00'),(2,'2025-05-06 15:00:21.838','2','123123.00'),(7,'2025-05-06 16:04:28.095','1','8888888.00'),(7,'2025-05-06 16:04:28.466','2','123123.00');

/*Table structure for table `tblagency_mfo_concerns` */

DROP TABLE IF EXISTS `tblagency_mfo_concerns`;

CREATE TABLE `tblagency_mfo_concerns` (
  `con_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Agency Concern ID.',
  `con_ops_id` int(10) unsigned NOT NULL COMMENT 'Related MFO/organizational operations outcome.',
  `con_desc` text NOT NULL COMMENT 'Description of concern/problem.',
  PRIMARY KEY (`con_id`),
  KEY `con_ops_id` (`con_ops_id`),
  CONSTRAINT `tblagency_mfo_concerns_ibfk_1` FOREIGN KEY (`con_ops_id`) REFERENCES `tblagency_mfo_operations` (`ops_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=385 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Strategic concerns for ICT use. Refers to barriers/obstacles that hinder in the performance of the MFO.';

/*Data for the table `tblagency_mfo_concerns` */

insert  into `tblagency_mfo_concerns`(`con_id`,`con_ops_id`,`con_desc`) values (1,1,'test1'),(2,2,'test2'),(3,3,'test3'),(4,4,'test1'),(5,5,'test2'),(6,6,'test3'),(7,7,'test1'),(8,8,'test2'),(9,9,'test3'),(10,10,'test1'),(11,11,'test2'),(12,12,'test3'),(13,13,'test1'),(14,14,'test2'),(15,15,'test3'),(16,16,'test1'),(17,17,'test2'),(18,18,'test3'),(19,19,'test1'),(20,20,'test2'),(21,21,'test3'),(22,22,'test1'),(23,23,'test2'),(24,24,'test3'),(25,25,'test1'),(26,26,'test2'),(27,27,'test3'),(28,28,'test1'),(29,29,'test2'),(30,30,'test3'),(31,31,'test1'),(32,32,'test2'),(33,33,'test3'),(34,34,'test1'),(35,35,'test2'),(36,36,'test3'),(37,37,'test1'),(38,38,'test2'),(39,39,'test3'),(40,40,'test1'),(41,41,'test2'),(42,42,'test3'),(43,43,'test1'),(44,44,'test2'),(45,45,'test3'),(46,46,'test1'),(47,47,'test2'),(48,48,'test3'),(49,49,'test1'),(50,50,'test2'),(51,51,'test3'),(52,52,'test1'),(53,53,'test2'),(54,54,'test3'),(55,55,'test1'),(56,56,'test2'),(57,57,'test3'),(58,58,'test1'),(59,59,'test2'),(60,60,'test3'),(61,61,'test1'),(62,62,'test2'),(63,63,'test3'),(64,64,'test1'),(65,65,'test2'),(66,66,'test3'),(67,67,'test1'),(68,68,'test2'),(69,69,'test3'),(70,70,'test1'),(71,71,'test2'),(72,72,'test3'),(73,73,'test1'),(74,74,'test2'),(75,75,'test3'),(76,76,'test1'),(77,77,'test2'),(78,78,'test3'),(79,79,'test1'),(80,80,'test2'),(81,81,'test3'),(82,82,'test1'),(83,83,'test2'),(84,84,'test3'),(85,85,'test1'),(86,86,'test2'),(87,87,'test3'),(88,88,'test1'),(89,89,'test2'),(90,90,'test3'),(91,91,'test1'),(92,92,'test2'),(93,93,'test3'),(94,94,'test1'),(95,95,'test2'),(96,96,'test3'),(97,97,'test1'),(98,98,'test2'),(99,99,'test3'),(100,100,'test1'),(101,101,'test2'),(102,102,'test3'),(103,103,'test1'),(104,104,'test2'),(105,105,'test3'),(106,106,'test1'),(107,107,'test2'),(108,108,'test3'),(109,109,'test1'),(110,110,'test2'),(111,111,'test3'),(112,112,'test1'),(113,113,'test2'),(114,114,'test3'),(115,115,'test1'),(116,116,'test2'),(117,117,'test3'),(118,118,'test1'),(119,119,'test2'),(120,120,'test3'),(121,121,'test1'),(122,122,'test2'),(123,123,'test3'),(124,124,'test1'),(125,125,'test2'),(126,126,'test3'),(127,127,'test1'),(128,128,'test2'),(129,129,'test3'),(130,130,'test1'),(131,131,'test2'),(132,132,'test3'),(133,133,'test1'),(134,134,'test2'),(135,135,'test3'),(136,136,'test1'),(137,137,'test2'),(138,138,'test3'),(139,139,'test1'),(140,140,'test2'),(141,141,'test3'),(142,142,'test1'),(143,143,'test2'),(144,144,'test3'),(145,145,'test1'),(146,146,'test2'),(147,147,'test3'),(148,148,'test1'),(149,149,'test2'),(150,150,'test3'),(151,151,'test1'),(152,152,'test2'),(153,153,'test3'),(154,154,'test1'),(155,155,'test2'),(156,156,'test3'),(157,157,'test1'),(158,158,'test2'),(159,159,'test3'),(160,160,'test1'),(161,161,'test2'),(162,162,'test3'),(163,163,'test1'),(164,164,'test2'),(165,165,'test3'),(166,166,'test1'),(167,167,'test2'),(168,168,'test3'),(169,169,'test1'),(170,170,'test2'),(171,171,'test3'),(172,172,'test1'),(173,173,'test2'),(174,174,'test3'),(175,175,'test1'),(176,176,'test2'),(177,177,'test3'),(178,178,'test1'),(179,179,'test2'),(180,180,'test3'),(181,181,'test1'),(182,182,'test2'),(183,183,'test3'),(184,184,'test1'),(185,185,'test2'),(186,186,'test3'),(187,187,'test1'),(188,188,'test2'),(189,189,'test3'),(190,190,'test1'),(191,191,'test2'),(192,192,'test3'),(193,193,'test1'),(194,194,'test2'),(195,195,'test3'),(196,196,'test1'),(197,197,'test2'),(198,198,'test3'),(199,199,'test1'),(200,200,'test2'),(201,201,'test3'),(202,202,'test1'),(203,203,'test2'),(204,204,'test3'),(205,205,'test1'),(206,206,'test2'),(207,207,'test3'),(208,208,'test1'),(209,209,'test2'),(210,210,'test3'),(211,211,'test1'),(212,212,'test2'),(213,213,'test3'),(214,214,'test1'),(215,215,'test2'),(216,216,'test3'),(217,217,'test1'),(218,218,'test2'),(219,219,'test3'),(220,220,'test1'),(221,221,'test2'),(222,222,'test3'),(223,223,'test1'),(224,224,'test2'),(225,225,'test3'),(226,226,'test1'),(227,227,'test2'),(228,228,'test3'),(229,229,'test1'),(230,230,'test2'),(231,231,'test3'),(232,232,'test1'),(233,233,'test2'),(234,234,'test3'),(235,235,'test1'),(236,236,'test2'),(237,237,'test3'),(238,238,'test1'),(239,239,'test2'),(240,240,'test3'),(241,241,'test1'),(242,242,'test2'),(243,243,'test3'),(244,244,'test1'),(245,245,'test2'),(246,246,'test3'),(247,247,'test1'),(248,248,'test2'),(249,249,'test3'),(250,250,'test1'),(251,251,'test2'),(252,252,'test3'),(253,253,'test1'),(254,254,'test2'),(255,255,'test3'),(256,256,'test1'),(257,257,'test2'),(258,258,'test3'),(259,259,'test1'),(260,260,'test2'),(261,261,'test3'),(262,262,'test1'),(263,263,'test2'),(264,264,'test3'),(265,265,'test1'),(266,266,'test2'),(267,267,'test3'),(268,268,'test1'),(269,269,'test2'),(270,270,'test3'),(271,271,'test1'),(272,272,'test2'),(273,273,'test3'),(274,274,'test1'),(275,275,'test2'),(276,276,'test3'),(277,277,'test1'),(278,278,'test2'),(279,279,'test3'),(280,280,'test1'),(281,281,'test2'),(282,282,'test3'),(283,283,'test1'),(284,284,'test2'),(285,285,'test3'),(286,286,'test1'),(287,287,'test2'),(288,288,'test3'),(289,289,'test1'),(290,290,'test2'),(291,291,'test3'),(292,292,'test1'),(293,293,'test2'),(294,294,'test3'),(295,295,'test1'),(296,296,'test2'),(297,297,'test3'),(298,298,'test1'),(299,299,'test2'),(300,300,'test3'),(301,301,'test1'),(302,302,'test2'),(303,303,'test3'),(304,304,'test1'),(305,305,'test2'),(306,306,'test3'),(307,307,'test1'),(308,308,'test2'),(309,309,'test3'),(310,310,'test1'),(311,311,'test2'),(312,312,'test3'),(313,313,'test1'),(314,314,'test2'),(315,315,'test3'),(316,316,'test1'),(317,317,'test2'),(318,318,'test3'),(319,319,'test1'),(320,320,'test2'),(321,321,'test3'),(322,322,'test1'),(323,323,'test2'),(324,324,'test3'),(325,325,'test1'),(326,326,'test2'),(327,327,'test3'),(328,328,'test1'),(329,329,'test2'),(330,330,'test3'),(331,331,'test1'),(332,332,'test2'),(333,333,'test3'),(334,334,'test1'),(335,335,'test2'),(336,336,'test3'),(337,337,'test1'),(338,338,'test2'),(339,339,'test3'),(340,340,'test1'),(341,341,'test2'),(342,342,'test3'),(343,343,'test1'),(344,344,'test2'),(345,345,'test3'),(346,346,'test1'),(347,347,'test2'),(348,348,'test3'),(349,349,'test1'),(350,350,'test2'),(351,351,'test3'),(352,352,'test1'),(353,353,'test2'),(354,354,'test3'),(355,355,'test1'),(356,356,'test2'),(357,357,'test3'),(358,358,'test1'),(359,359,'test2'),(360,360,'test3'),(361,361,'test1'),(362,362,'test2'),(363,363,'test3'),(364,364,'test1'),(365,365,'test2'),(366,366,'test3'),(367,367,'test1'),(368,368,'test2'),(369,369,'test3'),(370,370,'test1'),(371,371,'test2'),(372,372,'test3'),(373,373,'test1'),(374,374,'test2'),(375,375,'test3'),(376,376,'test1'),(377,377,'test2'),(378,378,'test3'),(379,379,'test1'),(380,380,'test2'),(381,381,'test3'),(382,382,'test1'),(383,383,'test2'),(384,384,'test3');

/*Table structure for table `tblagency_mfo_ict_uses` */

DROP TABLE IF EXISTS `tblagency_mfo_ict_uses`;

CREATE TABLE `tblagency_mfo_ict_uses` (
  `use_con_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `use_time` datetime(3) NOT NULL,
  `use_desc` mediumtext DEFAULT NULL,
  PRIMARY KEY (`use_con_id`,`use_time`),
  CONSTRAINT `tblagency_mfos_ict_uses_ibfk_1` FOREIGN KEY (`use_con_id`) REFERENCES `tblagency_mfo_concerns` (`con_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=385 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tblagency_mfo_ict_uses` */

insert  into `tblagency_mfo_ict_uses`(`use_con_id`,`use_time`,`use_desc`) values (1,'2025-03-26 10:53:45.537','test1'),(2,'2025-03-26 10:57:59.680','test2'),(3,'2025-03-26 10:58:20.814','test3'),(4,'2025-05-06 15:00:21.304','test1'),(5,'2025-05-06 15:00:21.562','test2'),(6,'2025-05-06 15:00:21.729','test3'),(7,'2025-05-06 15:06:12.561','test1'),(8,'2025-05-06 15:06:12.720','test2'),(9,'2025-05-06 15:06:12.820','test3'),(10,'2025-05-06 15:06:12.920','test1'),(11,'2025-05-06 15:06:13.020','test2'),(12,'2025-05-06 15:06:13.120','test3'),(13,'2025-05-06 15:07:46.952','test1'),(14,'2025-05-06 15:07:47.060','test2'),(15,'2025-05-06 15:07:47.276','test3'),(16,'2025-05-06 15:07:47.402','test1'),(17,'2025-05-06 15:07:47.502','test2'),(18,'2025-05-06 15:07:47.619','test3'),(19,'2025-05-06 15:07:47.793','test1'),(20,'2025-05-06 15:07:47.977','test2'),(21,'2025-05-06 15:07:48.094','test3'),(22,'2025-05-06 15:07:48.185','test1'),(23,'2025-05-06 15:07:48.277','test2'),(24,'2025-05-06 15:07:48.377','test3'),(25,'2025-05-06 15:55:25.617','test1'),(26,'2025-05-06 15:55:25.736','test2'),(27,'2025-05-06 15:55:25.836','test3'),(28,'2025-05-06 15:55:26.210','test1'),(29,'2025-05-06 15:55:26.611','test2'),(30,'2025-05-06 15:55:26.728','test3'),(31,'2025-05-06 15:55:26.828','test1'),(32,'2025-05-06 15:55:26.928','test2'),(33,'2025-05-06 15:55:27.192','test3'),(34,'2025-05-06 15:55:27.369','test1'),(35,'2025-05-06 15:55:27.477','test2'),(36,'2025-05-06 15:55:27.625','test3'),(37,'2025-05-06 15:55:27.752','test1'),(38,'2025-05-06 15:55:27.927','test2'),(39,'2025-05-06 15:55:28.077','test3'),(40,'2025-05-06 15:55:28.361','test1'),(41,'2025-05-06 15:55:28.786','test2'),(42,'2025-05-06 15:55:28.886','test3'),(43,'2025-05-06 15:55:29.061','test1'),(44,'2025-05-06 15:55:29.385','test2'),(45,'2025-05-06 15:55:29.527','test3'),(46,'2025-05-06 15:55:29.677','test1'),(47,'2025-05-06 15:55:29.828','test2'),(48,'2025-05-06 15:55:29.927','test3'),(49,'2025-05-06 16:00:00.100','test1'),(50,'2025-05-06 16:00:00.283','test2'),(51,'2025-05-06 16:00:00.408','test3'),(52,'2025-05-06 16:00:00.758','test1'),(53,'2025-05-06 16:00:00.858','test2'),(54,'2025-05-06 16:00:00.983','test3'),(55,'2025-05-06 16:00:01.304','test1'),(56,'2025-05-06 16:00:01.692','test2'),(57,'2025-05-06 16:00:01.831','test3'),(58,'2025-05-06 16:00:01.934','test1'),(59,'2025-05-06 16:00:02.048','test2'),(60,'2025-05-06 16:00:02.175','test3'),(61,'2025-05-06 16:00:02.300','test1'),(62,'2025-05-06 16:00:02.650','test2'),(63,'2025-05-06 16:00:03.008','test3'),(64,'2025-05-06 16:00:03.133','test1'),(65,'2025-05-06 16:00:03.250','test2'),(66,'2025-05-06 16:00:03.450','test3'),(67,'2025-05-06 16:00:03.550','test1'),(68,'2025-05-06 16:00:03.758','test2'),(69,'2025-05-06 16:00:03.858','test3'),(70,'2025-05-06 16:00:03.991','test1'),(71,'2025-05-06 16:00:04.092','test2'),(72,'2025-05-06 16:00:04.191','test3'),(73,'2025-05-06 16:00:04.291','test1'),(74,'2025-05-06 16:00:04.391','test2'),(75,'2025-05-06 16:00:04.533','test3'),(76,'2025-05-06 16:00:05.195','test1'),(77,'2025-05-06 16:00:05.416','test2'),(78,'2025-05-06 16:00:05.625','test3'),(79,'2025-05-06 16:00:05.750','test1'),(80,'2025-05-06 16:00:05.900','test2'),(81,'2025-05-06 16:00:06.050','test3'),(82,'2025-05-06 16:00:06.167','test1'),(83,'2025-05-06 16:00:06.358','test2'),(84,'2025-05-06 16:00:06.542','test3'),(85,'2025-05-06 16:00:06.683','test1'),(86,'2025-05-06 16:00:06.875','test2'),(87,'2025-05-06 16:00:07.025','test3'),(88,'2025-05-06 16:00:07.150','test1'),(89,'2025-05-06 16:00:07.508','test2'),(90,'2025-05-06 16:00:07.716','test3'),(91,'2025-05-06 16:00:07.817','test1'),(92,'2025-05-06 16:00:07.967','test2'),(93,'2025-05-06 16:00:08.225','test3'),(94,'2025-05-06 16:00:08.400','test1'),(95,'2025-05-06 16:00:08.550','test2'),(96,'2025-05-06 16:00:08.650','test3'),(97,'2025-05-06 16:00:29.906','test1'),(98,'2025-05-06 16:00:30.006','test2'),(99,'2025-05-06 16:00:30.106','test3'),(100,'2025-05-06 16:00:30.367','test1'),(101,'2025-05-06 16:00:30.796','test2'),(102,'2025-05-06 16:00:30.922','test3'),(103,'2025-05-06 16:00:31.122','test1'),(104,'2025-05-06 16:00:31.222','test2'),(105,'2025-05-06 16:00:31.397','test3'),(106,'2025-05-06 16:00:32.072','test1'),(107,'2025-05-06 16:00:32.197','test2'),(108,'2025-05-06 16:00:32.588','test3'),(109,'2025-05-06 16:00:32.805','test1'),(110,'2025-05-06 16:00:32.930','test2'),(111,'2025-05-06 16:00:33.080','test3'),(112,'2025-05-06 16:00:33.206','test1'),(113,'2025-05-06 16:00:33.347','test2'),(114,'2025-05-06 16:00:33.447','test3'),(115,'2025-05-06 16:00:33.547','test1'),(116,'2025-05-06 16:00:33.697','test2'),(117,'2025-05-06 16:00:34.156','test3'),(118,'2025-05-06 16:00:34.339','test1'),(119,'2025-05-06 16:00:34.522','test2'),(120,'2025-05-06 16:00:34.622','test3'),(121,'2025-05-06 16:00:35.089','test1'),(122,'2025-05-06 16:00:35.339','test2'),(123,'2025-05-06 16:00:35.489','test3'),(124,'2025-05-06 16:00:35.638','test1'),(125,'2025-05-06 16:00:35.797','test2'),(126,'2025-05-06 16:00:35.938','test3'),(127,'2025-05-06 16:00:36.930','test1'),(128,'2025-05-06 16:00:37.030','test2'),(129,'2025-05-06 16:00:37.189','test3'),(130,'2025-05-06 16:00:37.347','test1'),(131,'2025-05-06 16:00:37.497','test2'),(132,'2025-05-06 16:00:37.713','test3'),(133,'2025-05-06 16:00:37.888','test1'),(134,'2025-05-06 16:00:38.038','test2'),(135,'2025-05-06 16:00:38.205','test3'),(136,'2025-05-06 16:00:38.454','test1'),(137,'2025-05-06 16:00:38.930','test2'),(138,'2025-05-06 16:00:39.122','test3'),(139,'2025-05-06 16:00:39.296','test1'),(140,'2025-05-06 16:00:39.396','test2'),(141,'2025-05-06 16:00:39.555','test3'),(142,'2025-05-06 16:00:39.713','test1'),(143,'2025-05-06 16:00:40.150','test2'),(144,'2025-05-06 16:00:40.305','test3'),(145,'2025-05-06 16:00:40.438','test1'),(146,'2025-05-06 16:00:40.621','test2'),(147,'2025-05-06 16:00:40.721','test3'),(148,'2025-05-06 16:00:41.770','test1'),(149,'2025-05-06 16:00:41.980','test2'),(150,'2025-05-06 16:00:42.138','test3'),(151,'2025-05-06 16:00:42.338','test1'),(152,'2025-05-06 16:00:42.461','test2'),(153,'2025-05-06 16:00:42.613','test3'),(154,'2025-05-06 16:00:42.771','test1'),(155,'2025-05-06 16:00:42.871','test2'),(156,'2025-05-06 16:00:43.488','test3'),(157,'2025-05-06 16:00:43.688','test1'),(158,'2025-05-06 16:00:43.996','test2'),(159,'2025-05-06 16:00:44.154','test3'),(160,'2025-05-06 16:00:44.438','test1'),(161,'2025-05-06 16:00:44.553','test2'),(162,'2025-05-06 16:00:44.729','test3'),(163,'2025-05-06 16:00:44.921','test1'),(164,'2025-05-06 16:00:45.079','test2'),(165,'2025-05-06 16:00:45.229','test3'),(166,'2025-05-06 16:00:45.938','test1'),(167,'2025-05-06 16:00:46.121','test2'),(168,'2025-05-06 16:00:46.296','test3'),(169,'2025-05-06 16:00:46.396','test1'),(170,'2025-05-06 16:00:46.554','test2'),(171,'2025-05-06 16:00:46.771','test3'),(172,'2025-05-06 16:00:47.079','test1'),(173,'2025-05-06 16:00:47.205','test2'),(174,'2025-05-06 16:00:47.371','test3'),(175,'2025-05-06 16:00:48.141','test1'),(176,'2025-05-06 16:00:48.571','test2'),(177,'2025-05-06 16:00:48.745','test3'),(178,'2025-05-06 16:00:48.904','test1'),(179,'2025-05-06 16:00:49.054','test2'),(180,'2025-05-06 16:00:49.629','test3'),(181,'2025-05-06 16:00:50.004','test1'),(182,'2025-05-06 16:00:50.204','test2'),(183,'2025-05-06 16:00:50.329','test3'),(184,'2025-05-06 16:00:50.604','test1'),(185,'2025-05-06 16:00:50.771','test2'),(186,'2025-05-06 16:00:50.921','test3'),(187,'2025-05-06 16:00:51.079','test1'),(188,'2025-05-06 16:00:51.262','test2'),(189,'2025-05-06 16:00:51.362','test3'),(190,'2025-05-06 16:00:51.629','test1'),(191,'2025-05-06 16:00:51.729','test2'),(192,'2025-05-06 16:00:51.879','test3'),(193,'2025-05-06 16:03:44.495','test1'),(194,'2025-05-06 16:03:44.612','test2'),(195,'2025-05-06 16:03:44.803','test3'),(196,'2025-05-06 16:03:44.903','test1'),(197,'2025-05-06 16:03:45.045','test2'),(198,'2025-05-06 16:03:45.145','test3'),(199,'2025-05-06 16:03:45.328','test1'),(200,'2025-05-06 16:03:45.428','test2'),(201,'2025-05-06 16:03:45.528','test3'),(202,'2025-05-06 16:03:45.628','test1'),(203,'2025-05-06 16:03:46.053','test2'),(204,'2025-05-06 16:03:46.178','test3'),(205,'2025-05-06 16:03:46.386','test1'),(206,'2025-05-06 16:03:46.486','test2'),(207,'2025-05-06 16:03:46.586','test3'),(208,'2025-05-06 16:03:46.753','test1'),(209,'2025-05-06 16:03:46.853','test2'),(210,'2025-05-06 16:03:47.220','test3'),(211,'2025-05-06 16:03:47.403','test1'),(212,'2025-05-06 16:03:47.503','test2'),(213,'2025-05-06 16:03:47.661','test3'),(214,'2025-05-06 16:03:47.803','test1'),(215,'2025-05-06 16:03:48.510','test2'),(216,'2025-05-06 16:03:48.728','test3'),(217,'2025-05-06 16:03:48.902','test1'),(218,'2025-05-06 16:03:49.086','test2'),(219,'2025-05-06 16:03:49.186','test3'),(220,'2025-05-06 16:03:49.769','test1'),(221,'2025-05-06 16:03:49.936','test2'),(222,'2025-05-06 16:03:50.036','test3'),(223,'2025-05-06 16:03:50.444','test1'),(224,'2025-05-06 16:03:50.619','test2'),(225,'2025-05-06 16:03:50.794','test3'),(226,'2025-05-06 16:03:50.894','test1'),(227,'2025-05-06 16:03:51.094','test2'),(228,'2025-05-06 16:03:51.194','test3'),(229,'2025-05-06 16:03:51.344','test1'),(230,'2025-05-06 16:03:51.444','test2'),(231,'2025-05-06 16:03:51.569','test3'),(232,'2025-05-06 16:03:51.669','test1'),(233,'2025-05-06 16:03:52.014','test2'),(234,'2025-05-06 16:03:52.186','test3'),(235,'2025-05-06 16:03:52.361','test1'),(236,'2025-05-06 16:03:52.744','test2'),(237,'2025-05-06 16:03:52.869','test3'),(238,'2025-05-06 16:03:52.969','test1'),(239,'2025-05-06 16:03:53.444','test2'),(240,'2025-05-06 16:03:53.619','test3'),(241,'2025-05-06 16:03:53.769','test1'),(242,'2025-05-06 16:03:53.869','test2'),(243,'2025-05-06 16:03:54.011','test3'),(244,'2025-05-06 16:03:54.219','test1'),(245,'2025-05-06 16:03:54.511','test2'),(246,'2025-05-06 16:03:54.611','test3'),(247,'2025-05-06 16:03:55.169','test1'),(248,'2025-05-06 16:03:55.335','test2'),(249,'2025-05-06 16:03:55.560','test3'),(250,'2025-05-06 16:03:55.719','test1'),(251,'2025-05-06 16:03:55.818','test2'),(252,'2025-05-06 16:03:55.935','test3'),(253,'2025-05-06 16:03:56.210','test1'),(254,'2025-05-06 16:03:56.352','test2'),(255,'2025-05-06 16:03:56.452','test3'),(256,'2025-05-06 16:03:56.627','test1'),(257,'2025-05-06 16:03:56.777','test2'),(258,'2025-05-06 16:03:57.160','test3'),(259,'2025-05-06 16:03:57.302','test1'),(260,'2025-05-06 16:03:57.452','test2'),(261,'2025-05-06 16:03:57.627','test3'),(262,'2025-05-06 16:03:57.810','test1'),(263,'2025-05-06 16:03:57.935','test2'),(264,'2025-05-06 16:03:58.035','test3'),(265,'2025-05-06 16:03:58.135','test1'),(266,'2025-05-06 16:03:58.260','test2'),(267,'2025-05-06 16:03:58.693','test3'),(268,'2025-05-06 16:03:59.077','test1'),(269,'2025-05-06 16:03:59.552','test2'),(270,'2025-05-06 16:03:59.652','test3'),(271,'2025-05-06 16:03:59.851','test1'),(272,'2025-05-06 16:04:00.085','test2'),(273,'2025-05-06 16:04:00.260','test3'),(274,'2025-05-06 16:04:00.418','test1'),(275,'2025-05-06 16:04:00.863','test2'),(276,'2025-05-06 16:04:01.068','test3'),(277,'2025-05-06 16:04:01.218','test1'),(278,'2025-05-06 16:04:01.726','test2'),(279,'2025-05-06 16:04:01.985','test3'),(280,'2025-05-06 16:04:02.251','test1'),(281,'2025-05-06 16:04:02.410','test2'),(282,'2025-05-06 16:04:02.535','test3'),(283,'2025-05-06 16:04:02.693','test1'),(284,'2025-05-06 16:04:02.943','test2'),(285,'2025-05-06 16:04:03.160','test3'),(286,'2025-05-06 16:04:03.268','test1'),(287,'2025-05-06 16:04:03.393','test2'),(288,'2025-05-06 16:04:03.493','test3'),(289,'2025-05-06 16:04:04.041','test1'),(290,'2025-05-06 16:04:04.418','test2'),(291,'2025-05-06 16:04:04.518','test3'),(292,'2025-05-06 16:04:04.693','test1'),(293,'2025-05-06 16:04:04.864','test2'),(294,'2025-05-06 16:04:05.034','test3'),(295,'2025-05-06 16:04:05.576','test1'),(296,'2025-05-06 16:04:05.726','test2'),(297,'2025-05-06 16:04:06.185','test3'),(298,'2025-05-06 16:04:06.285','test1'),(299,'2025-05-06 16:04:06.593','test2'),(300,'2025-05-06 16:04:06.734','test3'),(301,'2025-05-06 16:04:06.885','test1'),(302,'2025-05-06 16:04:07.059','test2'),(303,'2025-05-06 16:04:07.209','test3'),(304,'2025-05-06 16:04:07.309','test1'),(305,'2025-05-06 16:04:07.876','test2'),(306,'2025-05-06 16:04:08.392','test3'),(307,'2025-05-06 16:04:08.559','test1'),(308,'2025-05-06 16:04:08.659','test2'),(309,'2025-05-06 16:04:08.959','test3'),(310,'2025-05-06 16:04:09.193','test1'),(311,'2025-05-06 16:04:09.334','test2'),(312,'2025-05-06 16:04:09.501','test3'),(313,'2025-05-06 16:04:09.601','test1'),(314,'2025-05-06 16:04:09.751','test2'),(315,'2025-05-06 16:04:09.992','test3'),(316,'2025-05-06 16:04:10.476','test1'),(317,'2025-05-06 16:04:10.651','test2'),(318,'2025-05-06 16:04:10.818','test3'),(319,'2025-05-06 16:04:11.192','test1'),(320,'2025-05-06 16:04:11.367','test2'),(321,'2025-05-06 16:04:11.467','test3'),(322,'2025-05-06 16:04:11.759','test1'),(323,'2025-05-06 16:04:11.909','test2'),(324,'2025-05-06 16:04:12.742','test3'),(325,'2025-05-06 16:04:12.909','test1'),(326,'2025-05-06 16:04:13.026','test2'),(327,'2025-05-06 16:04:13.176','test3'),(328,'2025-05-06 16:04:13.401','test1'),(329,'2025-05-06 16:04:13.967','test2'),(330,'2025-05-06 16:04:14.134','test3'),(331,'2025-05-06 16:04:14.284','test1'),(332,'2025-05-06 16:04:14.426','test2'),(333,'2025-05-06 16:04:14.584','test3'),(334,'2025-05-06 16:04:15.517','test1'),(335,'2025-05-06 16:04:15.850','test2'),(336,'2025-05-06 16:04:15.967','test3'),(337,'2025-05-06 16:04:16.159','test1'),(338,'2025-05-06 16:04:16.317','test2'),(339,'2025-05-06 16:04:16.417','test3'),(340,'2025-05-06 16:04:16.800','test1'),(341,'2025-05-06 16:04:17.326','test2'),(342,'2025-05-06 16:04:17.475','test3'),(343,'2025-05-06 16:04:17.742','test1'),(344,'2025-05-06 16:04:17.975','test2'),(345,'2025-05-06 16:04:18.150','test3'),(346,'2025-05-06 16:04:18.250','test1'),(347,'2025-05-06 16:04:18.483','test2'),(348,'2025-05-06 16:04:18.625','test3'),(349,'2025-05-06 16:04:18.825','test1'),(350,'2025-05-06 16:04:19.075','test2'),(351,'2025-05-06 16:04:19.500','test3'),(352,'2025-05-06 16:04:19.683','test1'),(353,'2025-05-06 16:04:19.900','test2'),(354,'2025-05-06 16:04:20.142','test3'),(355,'2025-05-06 16:04:20.283','test1'),(356,'2025-05-06 16:04:20.433','test2'),(357,'2025-05-06 16:04:20.608','test3'),(358,'2025-05-06 16:04:20.758','test1'),(359,'2025-05-06 16:04:21.741','test2'),(360,'2025-05-06 16:04:21.941','test3'),(361,'2025-05-06 16:04:22.233','test1'),(362,'2025-05-06 16:04:22.544','test2'),(363,'2025-05-06 16:04:22.825','test3'),(364,'2025-05-06 16:04:22.974','test1'),(365,'2025-05-06 16:04:23.299','test2'),(366,'2025-05-06 16:04:23.466','test3'),(367,'2025-05-06 16:04:24.008','test1'),(368,'2025-05-06 16:04:24.266','test2'),(369,'2025-05-06 16:04:24.366','test3'),(370,'2025-05-06 16:04:24.516','test1'),(371,'2025-05-06 16:04:24.708','test2'),(372,'2025-05-06 16:04:24.874','test3'),(373,'2025-05-06 16:04:24.999','test1'),(374,'2025-05-06 16:04:25.149','test2'),(375,'2025-05-06 16:04:25.782','test3'),(376,'2025-05-06 16:04:26.149','test1'),(377,'2025-05-06 16:04:26.340','test2'),(378,'2025-05-06 16:04:26.499','test3'),(379,'2025-05-06 16:04:26.824','test1'),(380,'2025-05-06 16:04:26.974','test2'),(381,'2025-05-06 16:04:27.099','test3'),(382,'2025-05-06 16:04:27.282','test1'),(383,'2025-05-06 16:04:27.441','test2'),(384,'2025-05-06 16:04:27.591','test3');

/*Table structure for table `tblagency_mfo_operations` */

DROP TABLE IF EXISTS `tblagency_mfo_operations`;

CREATE TABLE `tblagency_mfo_operations` (
  `ops_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `ops_mfo_id` int(10) unsigned NOT NULL,
  `ops_desc` mediumtext DEFAULT NULL,
  PRIMARY KEY (`ops_id`),
  KEY `tblagency_mfos_operations_ibfk_1` (`ops_mfo_id`),
  CONSTRAINT `tblagency_mfos_operations_ibfk_1` FOREIGN KEY (`ops_mfo_id`) REFERENCES `tblagency_mfos` (`mfo_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=385 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tblagency_mfo_operations` */

insert  into `tblagency_mfo_operations`(`ops_id`,`ops_mfo_id`,`ops_desc`) values (1,1,'test1'),(2,2,'test2'),(3,3,'test3'),(4,4,'test1'),(5,5,'test2'),(6,6,'test3'),(7,7,'test1'),(8,8,'test2'),(9,9,'test3'),(10,10,'test1'),(11,11,'test2'),(12,12,'test3'),(13,13,'test1'),(14,14,'test2'),(15,15,'test3'),(16,16,'test1'),(17,17,'test2'),(18,18,'test3'),(19,19,'test1'),(20,20,'test2'),(21,21,'test3'),(22,22,'test1'),(23,23,'test2'),(24,24,'test3'),(25,25,'test1'),(26,26,'test2'),(27,27,'test3'),(28,28,'test1'),(29,29,'test2'),(30,30,'test3'),(31,31,'test1'),(32,32,'test2'),(33,33,'test3'),(34,34,'test1'),(35,35,'test2'),(36,36,'test3'),(37,37,'test1'),(38,38,'test2'),(39,39,'test3'),(40,40,'test1'),(41,41,'test2'),(42,42,'test3'),(43,43,'test1'),(44,44,'test2'),(45,45,'test3'),(46,46,'test1'),(47,47,'test2'),(48,48,'test3'),(49,49,'test1'),(50,50,'test2'),(51,51,'test3'),(52,52,'test1'),(53,53,'test2'),(54,54,'test3'),(55,55,'test1'),(56,56,'test2'),(57,57,'test3'),(58,58,'test1'),(59,59,'test2'),(60,60,'test3'),(61,61,'test1'),(62,62,'test2'),(63,63,'test3'),(64,64,'test1'),(65,65,'test2'),(66,66,'test3'),(67,67,'test1'),(68,68,'test2'),(69,69,'test3'),(70,70,'test1'),(71,71,'test2'),(72,72,'test3'),(73,73,'test1'),(74,74,'test2'),(75,75,'test3'),(76,76,'test1'),(77,77,'test2'),(78,78,'test3'),(79,79,'test1'),(80,80,'test2'),(81,81,'test3'),(82,82,'test1'),(83,83,'test2'),(84,84,'test3'),(85,85,'test1'),(86,86,'test2'),(87,87,'test3'),(88,88,'test1'),(89,89,'test2'),(90,90,'test3'),(91,91,'test1'),(92,92,'test2'),(93,93,'test3'),(94,94,'test1'),(95,95,'test2'),(96,96,'test3'),(97,97,'test1'),(98,98,'test2'),(99,99,'test3'),(100,100,'test1'),(101,101,'test2'),(102,102,'test3'),(103,103,'test1'),(104,104,'test2'),(105,105,'test3'),(106,106,'test1'),(107,107,'test2'),(108,108,'test3'),(109,109,'test1'),(110,110,'test2'),(111,111,'test3'),(112,112,'test1'),(113,113,'test2'),(114,114,'test3'),(115,115,'test1'),(116,116,'test2'),(117,117,'test3'),(118,118,'test1'),(119,119,'test2'),(120,120,'test3'),(121,121,'test1'),(122,122,'test2'),(123,123,'test3'),(124,124,'test1'),(125,125,'test2'),(126,126,'test3'),(127,127,'test1'),(128,128,'test2'),(129,129,'test3'),(130,130,'test1'),(131,131,'test2'),(132,132,'test3'),(133,133,'test1'),(134,134,'test2'),(135,135,'test3'),(136,136,'test1'),(137,137,'test2'),(138,138,'test3'),(139,139,'test1'),(140,140,'test2'),(141,141,'test3'),(142,142,'test1'),(143,143,'test2'),(144,144,'test3'),(145,145,'test1'),(146,146,'test2'),(147,147,'test3'),(148,148,'test1'),(149,149,'test2'),(150,150,'test3'),(151,151,'test1'),(152,152,'test2'),(153,153,'test3'),(154,154,'test1'),(155,155,'test2'),(156,156,'test3'),(157,157,'test1'),(158,158,'test2'),(159,159,'test3'),(160,160,'test1'),(161,161,'test2'),(162,162,'test3'),(163,163,'test1'),(164,164,'test2'),(165,165,'test3'),(166,166,'test1'),(167,167,'test2'),(168,168,'test3'),(169,169,'test1'),(170,170,'test2'),(171,171,'test3'),(172,172,'test1'),(173,173,'test2'),(174,174,'test3'),(175,175,'test1'),(176,176,'test2'),(177,177,'test3'),(178,178,'test1'),(179,179,'test2'),(180,180,'test3'),(181,181,'test1'),(182,182,'test2'),(183,183,'test3'),(184,184,'test1'),(185,185,'test2'),(186,186,'test3'),(187,187,'test1'),(188,188,'test2'),(189,189,'test3'),(190,190,'test1'),(191,191,'test2'),(192,192,'test3'),(193,193,'test1'),(194,194,'test2'),(195,195,'test3'),(196,196,'test1'),(197,197,'test2'),(198,198,'test3'),(199,199,'test1'),(200,200,'test2'),(201,201,'test3'),(202,202,'test1'),(203,203,'test2'),(204,204,'test3'),(205,205,'test1'),(206,206,'test2'),(207,207,'test3'),(208,208,'test1'),(209,209,'test2'),(210,210,'test3'),(211,211,'test1'),(212,212,'test2'),(213,213,'test3'),(214,214,'test1'),(215,215,'test2'),(216,216,'test3'),(217,217,'test1'),(218,218,'test2'),(219,219,'test3'),(220,220,'test1'),(221,221,'test2'),(222,222,'test3'),(223,223,'test1'),(224,224,'test2'),(225,225,'test3'),(226,226,'test1'),(227,227,'test2'),(228,228,'test3'),(229,229,'test1'),(230,230,'test2'),(231,231,'test3'),(232,232,'test1'),(233,233,'test2'),(234,234,'test3'),(235,235,'test1'),(236,236,'test2'),(237,237,'test3'),(238,238,'test1'),(239,239,'test2'),(240,240,'test3'),(241,241,'test1'),(242,242,'test2'),(243,243,'test3'),(244,244,'test1'),(245,245,'test2'),(246,246,'test3'),(247,247,'test1'),(248,248,'test2'),(249,249,'test3'),(250,250,'test1'),(251,251,'test2'),(252,252,'test3'),(253,253,'test1'),(254,254,'test2'),(255,255,'test3'),(256,256,'test1'),(257,257,'test2'),(258,258,'test3'),(259,259,'test1'),(260,260,'test2'),(261,261,'test3'),(262,262,'test1'),(263,263,'test2'),(264,264,'test3'),(265,265,'test1'),(266,266,'test2'),(267,267,'test3'),(268,268,'test1'),(269,269,'test2'),(270,270,'test3'),(271,271,'test1'),(272,272,'test2'),(273,273,'test3'),(274,274,'test1'),(275,275,'test2'),(276,276,'test3'),(277,277,'test1'),(278,278,'test2'),(279,279,'test3'),(280,280,'test1'),(281,281,'test2'),(282,282,'test3'),(283,283,'test1'),(284,284,'test2'),(285,285,'test3'),(286,286,'test1'),(287,287,'test2'),(288,288,'test3'),(289,289,'test1'),(290,290,'test2'),(291,291,'test3'),(292,292,'test1'),(293,293,'test2'),(294,294,'test3'),(295,295,'test1'),(296,296,'test2'),(297,297,'test3'),(298,298,'test1'),(299,299,'test2'),(300,300,'test3'),(301,301,'test1'),(302,302,'test2'),(303,303,'test3'),(304,304,'test1'),(305,305,'test2'),(306,306,'test3'),(307,307,'test1'),(308,308,'test2'),(309,309,'test3'),(310,310,'test1'),(311,311,'test2'),(312,312,'test3'),(313,313,'test1'),(314,314,'test2'),(315,315,'test3'),(316,316,'test1'),(317,317,'test2'),(318,318,'test3'),(319,319,'test1'),(320,320,'test2'),(321,321,'test3'),(322,322,'test1'),(323,323,'test2'),(324,324,'test3'),(325,325,'test1'),(326,326,'test2'),(327,327,'test3'),(328,328,'test1'),(329,329,'test2'),(330,330,'test3'),(331,331,'test1'),(332,332,'test2'),(333,333,'test3'),(334,334,'test1'),(335,335,'test2'),(336,336,'test3'),(337,337,'test1'),(338,338,'test2'),(339,339,'test3'),(340,340,'test1'),(341,341,'test2'),(342,342,'test3'),(343,343,'test1'),(344,344,'test2'),(345,345,'test3'),(346,346,'test1'),(347,347,'test2'),(348,348,'test3'),(349,349,'test1'),(350,350,'test2'),(351,351,'test3'),(352,352,'test1'),(353,353,'test2'),(354,354,'test3'),(355,355,'test1'),(356,356,'test2'),(357,357,'test3'),(358,358,'test1'),(359,359,'test2'),(360,360,'test3'),(361,361,'test1'),(362,362,'test2'),(363,363,'test3'),(364,364,'test1'),(365,365,'test2'),(366,366,'test3'),(367,367,'test1'),(368,368,'test2'),(369,369,'test3'),(370,370,'test1'),(371,371,'test2'),(372,372,'test3'),(373,373,'test1'),(374,374,'test2'),(375,375,'test3'),(376,376,'test1'),(377,377,'test2'),(378,378,'test3'),(379,379,'test1'),(380,380,'test2'),(381,381,'test3'),(382,382,'test1'),(383,383,'test2'),(384,384,'test3');

/*Table structure for table `tblagency_mfos` */

DROP TABLE IF EXISTS `tblagency_mfos`;

CREATE TABLE `tblagency_mfos` (
  `mfo_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'MFO (or organizational outcome) ID.',
  `mfo_ssp_id` int(10) unsigned NOT NULL COMMENT 'Related ISSP ID.',
  `mfo_desc` varchar(300) NOT NULL COMMENT 'Description of the MFO/organizational outcome.',
  PRIMARY KEY (`mfo_id`),
  KEY `tblagency_mfos_ibfk_1` (`mfo_ssp_id`),
  CONSTRAINT `tblagency_mfos_ibfk_1` FOREIGN KEY (`mfo_ssp_id`) REFERENCES `tblissps` (`ssp_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=385 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Major Final Outputs or organizational outcome an agency is mandated to deliver in the implementation of programs, activities, and projects.';

/*Data for the table `tblagency_mfos` */

insert  into `tblagency_mfos`(`mfo_id`,`mfo_ssp_id`,`mfo_desc`) values (1,1,'test1'),(2,1,'test2'),(3,1,'test3'),(4,1,'test1'),(5,1,'test2'),(6,1,'test3'),(7,1,'test1'),(8,1,'test2'),(9,1,'test3'),(10,1,'test1'),(11,1,'test2'),(12,1,'test3'),(13,1,'test1'),(14,1,'test2'),(15,1,'test3'),(16,1,'test1'),(17,1,'test2'),(18,1,'test3'),(19,1,'test1'),(20,1,'test2'),(21,1,'test3'),(22,1,'test1'),(23,1,'test2'),(24,1,'test3'),(25,1,'test1'),(26,1,'test2'),(27,1,'test3'),(28,1,'test1'),(29,1,'test2'),(30,1,'test3'),(31,1,'test1'),(32,1,'test2'),(33,1,'test3'),(34,1,'test1'),(35,1,'test2'),(36,1,'test3'),(37,1,'test1'),(38,1,'test2'),(39,1,'test3'),(40,1,'test1'),(41,1,'test2'),(42,1,'test3'),(43,1,'test1'),(44,1,'test2'),(45,1,'test3'),(46,1,'test1'),(47,1,'test2'),(48,1,'test3'),(49,1,'test1'),(50,1,'test2'),(51,1,'test3'),(52,1,'test1'),(53,1,'test2'),(54,1,'test3'),(55,1,'test1'),(56,1,'test2'),(57,1,'test3'),(58,1,'test1'),(59,1,'test2'),(60,1,'test3'),(61,1,'test1'),(62,1,'test2'),(63,1,'test3'),(64,1,'test1'),(65,1,'test2'),(66,1,'test3'),(67,1,'test1'),(68,1,'test2'),(69,1,'test3'),(70,1,'test1'),(71,1,'test2'),(72,1,'test3'),(73,1,'test1'),(74,1,'test2'),(75,1,'test3'),(76,1,'test1'),(77,1,'test2'),(78,1,'test3'),(79,1,'test1'),(80,1,'test2'),(81,1,'test3'),(82,1,'test1'),(83,1,'test2'),(84,1,'test3'),(85,1,'test1'),(86,1,'test2'),(87,1,'test3'),(88,1,'test1'),(89,1,'test2'),(90,1,'test3'),(91,1,'test1'),(92,1,'test2'),(93,1,'test3'),(94,1,'test1'),(95,1,'test2'),(96,1,'test3'),(97,1,'test1'),(98,1,'test2'),(99,1,'test3'),(100,1,'test1'),(101,1,'test2'),(102,1,'test3'),(103,1,'test1'),(104,1,'test2'),(105,1,'test3'),(106,1,'test1'),(107,1,'test2'),(108,1,'test3'),(109,1,'test1'),(110,1,'test2'),(111,1,'test3'),(112,1,'test1'),(113,1,'test2'),(114,1,'test3'),(115,1,'test1'),(116,1,'test2'),(117,1,'test3'),(118,1,'test1'),(119,1,'test2'),(120,1,'test3'),(121,1,'test1'),(122,1,'test2'),(123,1,'test3'),(124,1,'test1'),(125,1,'test2'),(126,1,'test3'),(127,1,'test1'),(128,1,'test2'),(129,1,'test3'),(130,1,'test1'),(131,1,'test2'),(132,1,'test3'),(133,1,'test1'),(134,1,'test2'),(135,1,'test3'),(136,1,'test1'),(137,1,'test2'),(138,1,'test3'),(139,1,'test1'),(140,1,'test2'),(141,1,'test3'),(142,1,'test1'),(143,1,'test2'),(144,1,'test3'),(145,1,'test1'),(146,1,'test2'),(147,1,'test3'),(148,1,'test1'),(149,1,'test2'),(150,1,'test3'),(151,1,'test1'),(152,1,'test2'),(153,1,'test3'),(154,1,'test1'),(155,1,'test2'),(156,1,'test3'),(157,1,'test1'),(158,1,'test2'),(159,1,'test3'),(160,1,'test1'),(161,1,'test2'),(162,1,'test3'),(163,1,'test1'),(164,1,'test2'),(165,1,'test3'),(166,1,'test1'),(167,1,'test2'),(168,1,'test3'),(169,1,'test1'),(170,1,'test2'),(171,1,'test3'),(172,1,'test1'),(173,1,'test2'),(174,1,'test3'),(175,1,'test1'),(176,1,'test2'),(177,1,'test3'),(178,1,'test1'),(179,1,'test2'),(180,1,'test3'),(181,1,'test1'),(182,1,'test2'),(183,1,'test3'),(184,1,'test1'),(185,1,'test2'),(186,1,'test3'),(187,1,'test1'),(188,1,'test2'),(189,1,'test3'),(190,1,'test1'),(191,1,'test2'),(192,1,'test3'),(193,1,'test1'),(194,1,'test2'),(195,1,'test3'),(196,1,'test1'),(197,1,'test2'),(198,1,'test3'),(199,1,'test1'),(200,1,'test2'),(201,1,'test3'),(202,1,'test1'),(203,1,'test2'),(204,1,'test3'),(205,1,'test1'),(206,1,'test2'),(207,1,'test3'),(208,1,'test1'),(209,1,'test2'),(210,1,'test3'),(211,1,'test1'),(212,1,'test2'),(213,1,'test3'),(214,1,'test1'),(215,1,'test2'),(216,1,'test3'),(217,1,'test1'),(218,1,'test2'),(219,1,'test3'),(220,1,'test1'),(221,1,'test2'),(222,1,'test3'),(223,1,'test1'),(224,1,'test2'),(225,1,'test3'),(226,1,'test1'),(227,1,'test2'),(228,1,'test3'),(229,1,'test1'),(230,1,'test2'),(231,1,'test3'),(232,1,'test1'),(233,1,'test2'),(234,1,'test3'),(235,1,'test1'),(236,1,'test2'),(237,1,'test3'),(238,1,'test1'),(239,1,'test2'),(240,1,'test3'),(241,1,'test1'),(242,1,'test2'),(243,1,'test3'),(244,1,'test1'),(245,1,'test2'),(246,1,'test3'),(247,1,'test1'),(248,1,'test2'),(249,1,'test3'),(250,1,'test1'),(251,1,'test2'),(252,1,'test3'),(253,1,'test1'),(254,1,'test2'),(255,1,'test3'),(256,1,'test1'),(257,1,'test2'),(258,1,'test3'),(259,1,'test1'),(260,1,'test2'),(261,1,'test3'),(262,1,'test1'),(263,1,'test2'),(264,1,'test3'),(265,1,'test1'),(266,1,'test2'),(267,1,'test3'),(268,1,'test1'),(269,1,'test2'),(270,1,'test3'),(271,1,'test1'),(272,1,'test2'),(273,1,'test3'),(274,1,'test1'),(275,1,'test2'),(276,1,'test3'),(277,1,'test1'),(278,1,'test2'),(279,1,'test3'),(280,1,'test1'),(281,1,'test2'),(282,1,'test3'),(283,1,'test1'),(284,1,'test2'),(285,1,'test3'),(286,1,'test1'),(287,1,'test2'),(288,1,'test3'),(289,1,'test1'),(290,1,'test2'),(291,1,'test3'),(292,1,'test1'),(293,1,'test2'),(294,1,'test3'),(295,1,'test1'),(296,1,'test2'),(297,1,'test3'),(298,1,'test1'),(299,1,'test2'),(300,1,'test3'),(301,1,'test1'),(302,1,'test2'),(303,1,'test3'),(304,1,'test1'),(305,1,'test2'),(306,1,'test3'),(307,1,'test1'),(308,1,'test2'),(309,1,'test3'),(310,1,'test1'),(311,1,'test2'),(312,1,'test3'),(313,1,'test1'),(314,1,'test2'),(315,1,'test3'),(316,1,'test1'),(317,1,'test2'),(318,1,'test3'),(319,1,'test1'),(320,1,'test2'),(321,1,'test3'),(322,1,'test1'),(323,1,'test2'),(324,1,'test3'),(325,1,'test1'),(326,1,'test2'),(327,1,'test3'),(328,1,'test1'),(329,1,'test2'),(330,1,'test3'),(331,1,'test1'),(332,1,'test2'),(333,1,'test3'),(334,1,'test1'),(335,1,'test2'),(336,1,'test3'),(337,1,'test1'),(338,1,'test2'),(339,1,'test3'),(340,1,'test1'),(341,1,'test2'),(342,1,'test3'),(343,1,'test1'),(344,1,'test2'),(345,1,'test3'),(346,1,'test1'),(347,1,'test2'),(348,1,'test3'),(349,1,'test1'),(350,1,'test2'),(351,1,'test3'),(352,1,'test1'),(353,1,'test2'),(354,1,'test3'),(355,1,'test1'),(356,1,'test2'),(357,1,'test3'),(358,1,'test1'),(359,1,'test2'),(360,1,'test3'),(361,1,'test1'),(362,1,'test2'),(363,1,'test3'),(364,1,'test1'),(365,1,'test2'),(366,1,'test3'),(367,1,'test1'),(368,1,'test2'),(369,1,'test3'),(370,1,'test1'),(371,1,'test2'),(372,1,'test3'),(373,1,'test1'),(374,1,'test2'),(375,1,'test3'),(376,1,'test1'),(377,1,'test2'),(378,1,'test3'),(379,1,'test1'),(380,1,'test2'),(381,1,'test3'),(382,1,'test1'),(383,1,'test2'),(384,1,'test3');

/*Table structure for table `tblaltered_data` */

DROP TABLE IF EXISTS `tblaltered_data`;

CREATE TABLE `tblaltered_data` (
  `alt_id` int(11) NOT NULL AUTO_INCREMENT,
  `alt_ssp_id` int(11) NOT NULL,
  `alt_field` varchar(100) DEFAULT NULL,
  `alt_value` longtext DEFAULT NULL,
  `alt_mfo_id` int(11) DEFAULT NULL,
  `alt_ops_id` int(11) DEFAULT NULL,
  `alt_con_id` int(11) DEFAULT NULL,
  `alt_ssp_version` int(11) DEFAULT NULL,
  `alt_fnd_time` datetime(3) DEFAULT NULL,
  `alt_dt_revised` datetime NOT NULL,
  PRIMARY KEY (`alt_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tblaltered_data` */

/*Table structure for table `tblaudit_trail` */

DROP TABLE IF EXISTS `tblaudit_trail`;

CREATE TABLE `tblaudit_trail` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Unique row identifier',
  `log_usr_id` int(11) NOT NULL COMMENT 'User idnetification',
  `log_action` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `log_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`log_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tblaudit_trail` */

/*Table structure for table `tblaudit_trail_logs` */

DROP TABLE IF EXISTS `tblaudit_trail_logs`;

CREATE TABLE `tblaudit_trail_logs` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Unique row identifier',
  `log_usr_id` int(11) NOT NULL COMMENT 'User identification',
  `log_ssp_id` int(11) DEFAULT NULL COMMENT 'Related ISSP ID',
  `log_agn_id` int(11) DEFAULT NULL,
  `log_action` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Action performed',
  `log_module` varchar(255) DEFAULT NULL COMMENT 'Module name',
  `log_mod_field` varchar(100) DEFAULT NULL,
  `log_mod_id` varchar(24) DEFAULT NULL COMMENT 'ID of Affected module',
  `log_new_value` text DEFAULT NULL COMMENT 'New value of data',
  `log_old_value` text DEFAULT NULL COMMENT 'old value of data',
  `log_ssp_revision` int(11) DEFAULT NULL,
  `log_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'date & time the changes occured',
  PRIMARY KEY (`log_id`)
) ENGINE=InnoDB AUTO_INCREMENT=122 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tblaudit_trail_logs` */

insert  into `tblaudit_trail_logs`(`log_id`,`log_usr_id`,`log_ssp_id`,`log_agn_id`,`log_action`,`log_module`,`log_mod_field`,`log_mod_id`,`log_new_value`,`log_old_value`,`log_ssp_revision`,`log_date`) values (1,1,NULL,NULL,'Added New Agency/Institution Entry: Department of Science and Technology',NULL,NULL,NULL,NULL,NULL,NULL,'2025-03-26 10:28:40'),(2,1,NULL,NULL,'Updated Existing User Account: Rizza  Canon A',NULL,NULL,NULL,NULL,NULL,NULL,'2025-03-26 10:29:10'),(3,1,NULL,NULL,'Updated Existing User Account: Prince  Gideon ',NULL,NULL,NULL,NULL,NULL,NULL,'2025-03-26 10:29:15'),(4,18,1,NULL,'Updated Organization Chart','Agency / Profile','agn_org_chart',NULL,'Screenshot 2024-10-21 133330.png',NULL,0,'2025-04-21 13:34:35'),(5,18,1,NULL,'Updated No. of Regional/Extension Offices','Agency / Profile','agn_regional',NULL,'1',NULL,0,'2025-04-21 13:34:35'),(6,18,1,NULL,'Updated No. of Provincial Offices','Agency / Profile','agn_provincial',NULL,'2',NULL,0,'2025-04-21 13:34:35'),(7,18,1,NULL,'Updated No. of Other Offices','Agency / Profile','agn_other_offices',NULL,'3',NULL,0,'2025-04-21 13:34:35'),(8,18,1,NULL,'Updated No. of Actual Plantilla Positions','Agency / Profile','agn_plantilla',NULL,'4',NULL,0,'2025-04-21 13:34:35'),(9,18,1,NULL,'Updated Legal Basis','Agency / Mandate','agn_mndt_legal',NULL,'test1',NULL,0,'2025-04-21 13:34:35'),(10,18,1,NULL,'Updated Functions','Agency / Mandate','agn_mndt_func',NULL,'test1',NULL,0,'2025-04-21 13:34:35'),(11,18,1,NULL,'Updated Vision','Agency / Mandate','agn_vision',NULL,'test1',NULL,0,'2025-04-21 13:34:35'),(12,18,1,NULL,'Updated Mission','Agency / Mandate','agn_mission',NULL,'test1',NULL,0,'2025-04-21 13:34:35'),(13,18,1,NULL,'Updated Functional Interface Chart','Agency / Mandate','agn_func_chart',NULL,'Screenshot 2024-10-22 124216.png',NULL,0,'2025-04-21 13:34:35'),(14,18,1,NULL,'Updated No. of Filled-Up Actual Plantilla Positions - Male','Strategic Plan / Organizational Structure / Human Resources','ssp_prmnt_male',NULL,'1',NULL,0,'2025-03-26 10:34:35'),(15,18,1,NULL,'Updated No. of Filled-Up Actual Plantilla Positions - Female','Strategic Plan / Organizational Structure / Human Resources','ssp_prmnt_female',NULL,'2',NULL,0,'2025-03-26 10:34:43'),(16,18,1,NULL,'Updated Filled-Up Plantilla Positions - Male','Strategic Plan / Organizational Structure / Human Resources','ssp_cos_male',NULL,'1',NULL,0,'2025-03-26 10:34:51'),(17,18,1,NULL,'Updated Filled-Up Plantilla Positions - Female','Strategic Plan / Organizational Structure / Human Resources','ssp_cos_female',NULL,'2',NULL,0,'2025-03-26 10:34:52'),(18,18,1,NULL,'Updated Contractual - Male','Strategic Plan / Organizational Structure / Human Resources','ssp_nprmnt_male',NULL,'1',NULL,0,'2025-03-26 10:34:52'),(19,18,1,NULL,'Updated Contractual - Female','Strategic Plan / Organizational Structure / Human Resources','ssp_nprmnt_female',NULL,'2',NULL,0,'2025-03-26 10:34:53'),(20,18,1,NULL,'Added Fund Source:<b>General Appropriations Act(GAA)</b>, amounting to: <b>₱123,123,123.00</b>','Strategic Plan / Organizational Structure / ICT Budget',NULL,'2025-03-26 10:35:00.014',NULL,NULL,0,'2025-04-25 15:44:05'),(21,18,1,NULL,'Updated Amount','Strategic Plan / Organizational Structure / ICT Budget','fnd_amount','2025-03-26 10:35:00.014','99,999.00',NULL,0,'2025-04-28 09:55:47'),(22,18,1,NULL,'Updated Present ICT Situtation','Strategic Plan / Organizational Structure / Present ICT Situation','ssp_ict_situation',NULL,'<p>test1</p>','213',0,'2025-03-28 10:41:21'),(23,18,1,NULL,'Added Strategic Concern for ICT Use entry with MFO name: <b>test1</b>','Strategic Plan / Organizational Structure',NULL,'1',NULL,NULL,0,'2025-03-26 10:58:09'),(24,18,1,NULL,'Added Strategic Concern for ICT Use entry with MFO name: <b>test2</b>','Strategic Plan / Organizational Structure',NULL,'2',NULL,NULL,0,'2025-03-26 10:58:09'),(25,18,1,NULL,'Added Strategic Concern for ICT Use entry with MFO name: <b>test3</b>','Strategic Plan / Organizational Structure',NULL,'3',NULL,NULL,1,'2025-04-04 09:40:20'),(26,18,1,NULL,'Updated IS Interface','Strategic Plan / IS Strategy','ssp_isdiagram',NULL,'Screenshot 2024-10-28 093023.png',NULL,0,'2025-03-26 10:59:28'),(27,18,1,NULL,'Added Database Required entry with DB name:<b>test</b>, IS Served:<b></b>, Status:<b>1</b> and Database Owner:<b>test</b>','Strategic Plan / IS Strategy',NULL,'1',NULL,NULL,0,'2025-03-26 11:02:12'),(28,18,1,NULL,'Added Proposed IS entry with IS name:<b>test</b>, Status:<b>1</b>, Dev. Strategy:<b>2</b> and System Owner:<b>test</b>','Strategic Plan / IS Strategy',NULL,'1',NULL,NULL,0,'2025-04-10 14:15:29'),(29,18,1,NULL,'Added Database Required entry with DB name:<b>db2</b>, IS Served:<b></b>, Status:<b>1</b> and Database Owner:<b>db2</b>','Strategic Plan / IS Strategy',NULL,'2',NULL,NULL,0,'2025-03-26 11:03:33'),(30,18,1,NULL,'Added Database Required entry with DB name:<b>db3</b>, IS Served:<b></b>, Status:<b>3</b> and Database Owner:<b>db3</b>','Strategic Plan / IS Strategy',NULL,'3',NULL,NULL,1,'2025-04-10 14:14:06'),(31,18,1,NULL,'Updated Proposed Network Layout','Strategic Plan / IS Strategy','ssp_existing_ntwrklayout',NULL,'Screenshot 2024-10-29 104740.png',NULL,0,'2025-03-26 11:05:26'),(32,18,1,NULL,'Updated Existing Network Layout','Strategic Plan / IS Strategy','ssp_ntwrklayout',NULL,'Screenshot 2024-10-28 092907.png',NULL,0,'2025-03-26 11:05:30'),(33,18,1,NULL,'Added <b>Internal ICT Project</b> with Project name: <b>test</b>, for Cycle Year: <b>2025-2025</b>','Strategic Plan / ICT Projects',NULL,'1',NULL,NULL,0,'2025-03-26 11:07:44'),(34,18,1,NULL,'Added <b>Internal ICT Project</b> with Project name: <b>test2</b>, for Cycle Year: <b>2025-2025</b>','Strategic Plan / ICT Projects',NULL,'2',NULL,NULL,1,'2025-04-22 13:56:38'),(35,18,NULL,NULL,'Added New Office Entry: test',NULL,NULL,NULL,NULL,NULL,NULL,'2025-03-26 11:09:56'),(36,18,1,NULL,'Added ICT equipment service under Item class:<b>A. Capital Outlay</b> for Internal ICT Project: <b>test</b> with ICT Name: <b>40KW Precision Air Conditioner (CO)</b','Strategic Plan / ICT Projects / Internal Resources',NULL,'1',NULL,NULL,0,'2025-03-26 11:11:55'),(37,18,1,NULL,'Added ICT equipment service under Item class:<b>A. Capital Outlay</b> for Internal ICT Project: <b>test</b> with ICT Name: <b>Seminar on Digital Transformation</b','Strategic Plan / ICT Projects / Internal Resources',NULL,'2',NULL,NULL,0,'2025-03-26 12:36:06'),(38,18,1,NULL,'Added New PMF entry under Internal ICT Project: <b>test</b> with Hierarchy type: <b>Intermediate Outcome</b>','Strategic Plan / ICT Projects',NULL,'1',NULL,NULL,0,'2025-03-26 13:09:33'),(39,18,1,NULL,'Updated Existing ICT Organization Structure','Strategic Plan / Resource Requirements','agn_ict_orgchart',NULL,'Screenshot 2024-09-23 145331.png',NULL,0,'2025-04-11 15:58:53'),(40,18,1,NULL,'Added Existing Permanent Position, Salary Grade, and No. of Personnel','Strategic Plan / Resource Requirements / ICT Organizational Stucture','','1','','',0,'2025-04-23 10:23:15'),(41,18,1,NULL,'Added Existing Permanent Position, Salary Grade, and No. of Personnel','Strategic Plan / Resource Requirements / ICT Organizational Stucture','','2','','',0,'2025-04-23 10:23:15'),(42,18,1,NULL,'Added Existing Permanent Position, Salary Grade, and No. of Personnel','Strategic Plan / Resource Requirements / ICT Organizational Stucture','','3','','',0,'2025-04-23 10:23:15'),(43,18,1,NULL,'Added Existing Permanent Position, Salary Grade, and No. of Personnel','Strategic Plan / Resource Requirements / ICT Organizational Stucture','','4','','',0,'2025-04-23 10:23:15'),(44,18,1,NULL,'Updated Proposed ICT Organization Structure','Strategic Plan / Resource Requirements','ssp_ict_orgchart',NULL,'Screenshot 2024-10-28 092852.png',NULL,0,'2025-03-26 13:16:02'),(45,18,1,NULL,'Added Proposed Permanent Position, Salary Grade, and No. of Personnel','Strategic Plan / Resource Requirements / ICT Organizational Stucture','','5','','',0,'2025-04-23 10:23:15'),(46,18,1,NULL,'Added Proposed Contractual Position, Salary Grade, and No. of Personnel','Strategic Plan / Resource Requirements / ICT Organizational Stucture','','6','','',0,'2025-04-23 10:23:15'),(47,18,1,NULL,'Updated Placement ICT Organization Structure','Strategic Plan / Resource Requirements','ssp_ict_orgplcmnt',NULL,'images.png',NULL,0,'2025-04-11 15:58:53'),(48,18,1,NULL,'Added Resource Requirement under Item class:<b>B. Maintenance and Other Operating</b> for <b>Office Productivity Resource Requirements</b> with ICT Name: <b></b','Strategic Plan / Resource Requirements',NULL,'1',NULL,NULL,0,'2025-03-26 13:18:27'),(49,18,NULL,NULL,'Updated ISSP record Status to: 2',NULL,NULL,NULL,NULL,NULL,NULL,'2025-03-26 13:18:38'),(51,1,NULL,NULL,'Updated ISSP record Status to: 3',NULL,NULL,NULL,NULL,NULL,NULL,'2025-03-26 13:22:10'),(52,18,1,NULL,'Updated Organization Chart','Agency / Profile','agn_org_chart',NULL,'Screenshot 2024-10-21 133330.png','Screenshot 2024-10-22 124216.png',1,'2025-04-21 13:34:35'),(53,18,1,NULL,'Updated No. of Regional/Extension Offices','Agency / Profile','agn_regional',NULL,'11',NULL,1,'2025-04-21 13:34:35'),(54,18,1,NULL,'Updated No. of Provincial Offices','Agency / Profile','agn_provincial',NULL,'22',NULL,1,'2025-04-21 13:34:35'),(55,18,1,NULL,'Updated No. of Other Offices','Agency / Profile','agn_other_offices',NULL,'33',NULL,1,'2025-04-21 13:34:35'),(56,18,1,NULL,'Updated No. of Actual Plantilla Positions','Agency / Profile','agn_plantilla',NULL,'44',NULL,1,'2025-04-21 13:34:35'),(57,18,1,NULL,'Updated Legal Basis','Agency / Mandate','agn_mndt_legal',NULL,'test11',NULL,1,'2025-04-21 13:34:35'),(58,18,1,NULL,'Updated Functions','Agency / Mandate','agn_mndt_func',NULL,'test11',NULL,1,'2025-04-21 13:34:35'),(59,18,1,NULL,'Updated Vision','Agency / Mandate','agn_vision',NULL,'test11',NULL,1,'2025-04-21 13:34:35'),(60,18,1,NULL,'Updated Mission','Agency / Mandate','agn_mission',NULL,'test11',NULL,1,'2025-04-21 13:34:35'),(61,18,1,NULL,'Updated Functional Interface Chart','Agency / Mandate','agn_func_chart',NULL,'Screenshot 2024-10-21 094323.png',NULL,1,'2025-04-21 13:34:35'),(62,18,1,NULL,'Updated No. of Filled-Up Actual Plantilla Positions - Male','Strategic Plan / Organizational Structure / Human Resources','ssp_prmnt_male',NULL,'2',NULL,1,'2025-03-26 13:24:41'),(63,18,1,NULL,'Updated No. of Filled-Up Actual Plantilla Positions - Female','Strategic Plan / Organizational Structure / Human Resources','ssp_prmnt_female',NULL,'3',NULL,1,'2025-03-26 13:24:42'),(64,18,1,NULL,'Updated Filled-Up Plantilla Positions - Male','Strategic Plan / Organizational Structure / Human Resources','ssp_cos_male',NULL,'11',NULL,1,'2025-03-26 13:24:42'),(65,18,1,NULL,'Updated Filled-Up Plantilla Positions - Female','Strategic Plan / Organizational Structure / Human Resources','ssp_cos_female',NULL,'22',NULL,1,'2025-03-26 13:24:43'),(66,18,1,NULL,'Updated Contractual - Male','Strategic Plan / Organizational Structure / Human Resources','ssp_nprmnt_male',NULL,'11',NULL,1,'2025-03-26 13:24:44'),(67,18,1,NULL,'Updated Contractual - Female','Strategic Plan / Organizational Structure / Human Resources','ssp_nprmnt_female',NULL,'22',NULL,1,'2025-03-26 13:24:45'),(68,18,1,NULL,'Updated Amount','Strategic Plan / Organizational Structure / ICT Budget','fnd_amount','2025-03-26 10:35:00.014','8,888,888.00',NULL,1,'2025-04-28 09:55:47'),(69,18,1,NULL,'Added Fund Source:<b>Externally Funded(EXT)</b>, amounting to: <b>₱123,123.00</b>','Strategic Plan / Organizational Structure / ICT Budget',NULL,'2025-03-26 13:25:12.019',NULL,NULL,1,'2025-04-25 15:44:05'),(70,18,1,NULL,'Updated Present ICT Situtation','Strategic Plan / Organizational Structure / Present ICT Situation','ssp_ict_situation',NULL,'<p>test</p>','123',1,'2025-03-28 15:57:31'),(71,18,1,NULL,'Updated IS Interface','Strategic Plan / IS Strategy','ssp_isdiagram',NULL,'Screenshot 2024-10-28 093807.png',NULL,1,'2025-03-26 14:25:32'),(72,18,1,NULL,'Updated Proposed Network Layout','Strategic Plan / IS Strategy','ssp_existing_ntwrklayout',NULL,'Screenshot 2024-11-05 165844.png',NULL,1,'2025-03-26 14:25:43'),(73,18,1,NULL,'Updated Existing Network Layout','Strategic Plan / IS Strategy','ssp_ntwrklayout',NULL,'Screenshot 2024-11-13 143955.png',NULL,1,'2025-03-26 14:25:48'),(74,18,1,NULL,'Updated Existing ICT Organization Structure','Strategic Plan / Resource Requirements','agn_ict_orgchart',NULL,'Screenshot 2024-11-13 130131.png','Screenshot 2024-11-13 130131.png',1,'2025-04-11 15:50:19'),(75,18,1,NULL,'Updated Permanent Salary Grade','Strategic Plan / Resource Requirements / ICT Organizational Stucture','org_sg','1','16',NULL,1,'2025-04-24 14:41:49'),(76,18,1,NULL,'Updated No. of Permanent Personnel','Strategic Plan / Resource Requirements / ICT Organizational Stucture','org_no_personnel','1','15',NULL,1,'2025-04-24 14:36:01'),(77,18,1,NULL,'Updated No. of Permanent Personnel','Strategic Plan / Resource Requirements / ICT Organizational Stucture','org_no_personnel','2','13',NULL,1,'2025-04-23 14:40:40'),(78,18,1,NULL,'Updated Permanent Salary Grade','Strategic Plan / Resource Requirements / ICT Organizational Stucture','org_sg','3','17',NULL,1,'2025-04-24 14:41:49'),(79,18,1,NULL,'Updated Permanent Salary Grade','Strategic Plan / Resource Requirements / ICT Organizational Stucture','org_sg','4','14',NULL,1,'2025-04-24 14:35:21'),(80,18,1,NULL,'Updated No. of Permanent Personnel','Strategic Plan / Resource Requirements / ICT Organizational Stucture','org_no_personnel','4','12',NULL,1,'2025-04-23 14:40:34'),(81,18,1,NULL,'Added Existing Permanent Position, Salary Grade, and No. of Personnel','Strategic Plan / Resource Requirements / ICT Organizational Stucture','','7','','',1,'2025-04-23 10:23:15'),(82,18,1,NULL,'Updated Permanent Salary Grade','Strategic Plan / Resource Requirements / ICT Organizational Stucture','org_sg','5','18',NULL,1,'2025-04-24 14:41:49'),(83,18,1,NULL,'Updated Contractual Salary Grade','Strategic Plan / Resource Requirements / ICT Organizational Stucture','org_sg','6','19',NULL,1,'2025-04-24 14:41:49'),(84,18,1,NULL,'Updated Placement ICT Organization Structure','Strategic Plan / Resource Requirements','ssp_ict_orgplcmnt',NULL,'Screenshot 2024-10-28 092852.png','Screenshot 2024-11-13 132250.png',1,'2025-04-11 15:49:42'),(85,18,NULL,NULL,'Updated ISSP record Status to: 2',NULL,NULL,NULL,NULL,NULL,NULL,'2025-03-26 14:27:15'),(86,22,NULL,NULL,'Updated ISSP record Status to: 5',NULL,NULL,NULL,NULL,NULL,NULL,'2025-03-26 15:33:57'),(87,18,1,NULL,'Updated Amount','Strategic Plan / Organizational Structure / ICT Budget','fnd_amount','2025-03-26 10:35:00.014','2,555,555.00','8,888,888.00',0,'2025-05-06 14:16:02'),(88,18,0,NULL,'Added <b>Internal ICT Project</b> with Project name: <b>trytryr</b>, for Cycle Year: <b>2029-2030</b>','Strategic Plan / ICT Projects',NULL,'3',NULL,NULL,0,'2025-05-06 14:59:18'),(89,18,2,NULL,'Added ISSP Record for Agency:  1 as of: 2029-01-01','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 15:00:21'),(90,18,2,NULL,'Added ICT Budget under Fund Source:<b>General Appropriations Act(GAA)</b>, amounting to: <b>₱8,888,888.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 15:00:21'),(91,18,2,NULL,'Added ICT Budget under Fund Source:<b>Externally Funded(EXT)</b>, amounting to: <b>₱123,123.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 15:00:21'),(92,18,3,NULL,'Added ISSP Record for Agency:  1 as of: 2029-01-01','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 15:06:12'),(93,18,3,NULL,'Added ICT Budget under Fund Source:<b>General Appropriations Act(GAA)</b>, amounting to: <b>₱8,888,888.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 15:06:13'),(94,18,3,NULL,'Added ICT Budget under Fund Source:<b>Externally Funded(EXT)</b>, amounting to: <b>₱123,123.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 15:06:13'),(95,18,4,NULL,'Added ISSP Record for Agency:  1 as of: 2027-01-01','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 15:55:25'),(96,18,4,NULL,'Added ICT Budget under Fund Source:<b>General Appropriations Act(GAA)</b>, amounting to: <b>₱8,888,888.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 15:55:30'),(97,18,4,NULL,'Added ICT Budget under Fund Source:<b>Externally Funded(EXT)</b>, amounting to: <b>₱123,123.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 15:55:30'),(98,18,5,NULL,'Added ISSP Record for Agency:  1 as of: 2027-01-01','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 15:59:59'),(99,18,5,NULL,'Added ICT Budget under Fund Source:<b>General Appropriations Act(GAA)</b>, amounting to: <b>₱8,888,888.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 16:00:08'),(100,18,5,NULL,'Added ICT Budget under Fund Source:<b>Externally Funded(EXT)</b>, amounting to: <b>₱123,123.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 16:00:08'),(101,18,6,NULL,'Added ISSP Record for Agency:  1 as of: 2027-01-01','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 16:00:29'),(102,18,6,NULL,'Added ICT Budget under Fund Source:<b>General Appropriations Act(GAA)</b>, amounting to: <b>₱8,888,888.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 16:00:52'),(103,18,6,NULL,'Added ICT Budget under Fund Source:<b>Externally Funded(EXT)</b>, amounting to: <b>₱123,123.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 16:00:52'),(104,18,7,NULL,'Added ISSP Record for Agency:  1 as of: 2027-01-01','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 16:03:44'),(105,18,7,NULL,'Added ICT Budget under Fund Source:<b>General Appropriations Act(GAA)</b>, amounting to: <b>₱8,888,888.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 16:04:28'),(106,18,7,NULL,'Added ICT Budget under Fund Source:<b>Externally Funded(EXT)</b>, amounting to: <b>₱123,123.00</b>','Strategic Plan / Organizational Structure',NULL,NULL,NULL,NULL,NULL,'2025-05-06 16:04:28'),(107,18,1,NULL,'Updated Project name','Strategic Plan / ICT Projects / Internal Resources','prj_name','1','test-version0','test-old',0,'2025-05-07 11:13:42'),(108,18,1,NULL,'Updated deliverables','Strategic Plan / ICT Projects / Internal Resources','prj_objectives','2','objectives-version0',NULL,0,'2025-05-08 15:03:49'),(109,18,1,NULL,'Updated ict item','Strategic Plan / ICT Projects / Internal Resources / Resource Requirements','ict_itm_id','2','4',NULL,0,'2025-05-08 15:05:09'),(110,18,1,NULL,'updated dst_qty','Strategic Plan / ICT Projects / Internal Resources / Resource Requirements','dst_qty','1','2',NULL,0,'2025-05-08 14:28:16'),(111,18,1,NULL,'updated cost','Strategic Plan / ICT Projects / Internal Resources / Resource Requirements','dst_cost','1','2000000.00',NULL,0,'2025-05-08 14:41:01'),(112,18,1,NULL,'Updated PMF','Strategic Plan / ICT Projects / Internal Resources / PMF','ovi_baseline','1','pmf_version0',NULL,0,'2025-05-08 15:43:26'),(113,18,2,NULL,'Added <b>Internal ICT Project</b> with Project name: <b>Sample Project 2</b>, for Cycle Year: <b>2028-2029</b>','Strategic Plan / ICT Projects',NULL,'4',NULL,NULL,0,'2025-05-29 13:29:21'),(114,18,2,NULL,'Added <b>Internal ICT Project</b> with Project name: <b>Sample Project 3</b>, for Cycle Year: <b>2027-2029</b>','Strategic Plan / ICT Projects',NULL,'5',NULL,NULL,0,'2025-05-29 13:29:49'),(115,18,1,NULL,'Updated office prod','Strategic Plan / Resource Requirements / Continuing Costs','dst_cost','1','30000.00',NULL,0,'2025-06-03 13:39:50'),(116,18,NULL,NULL,'Added New Office Entry: Personnel Division',NULL,NULL,NULL,NULL,NULL,NULL,'2025-06-10 11:10:48'),(117,18,NULL,NULL,'Updated Existing Office Entry: Personnel Division - revised',NULL,NULL,NULL,NULL,NULL,NULL,'2025-06-10 11:12:02'),(118,18,NULL,NULL,'Added New Office Entry: sample',NULL,NULL,NULL,NULL,NULL,NULL,'2025-06-10 14:20:29'),(119,18,NULL,NULL,'Updated Existing Office Entry: sample-edited',NULL,NULL,NULL,NULL,NULL,NULL,'2025-06-10 14:20:55'),(120,18,NULL,NULL,'Added New Office Entry: Personnel Division',NULL,NULL,NULL,NULL,NULL,NULL,'2025-06-10 14:39:33'),(121,18,NULL,NULL,'Updated Existing Office Entry: Personnel Division-revised',NULL,NULL,NULL,NULL,NULL,NULL,'2025-06-10 14:40:08');

/*Table structure for table `tbldost_agencies` */

DROP TABLE IF EXISTS `tbldost_agencies`;

CREATE TABLE `tbldost_agencies` (
  `agn_id` tinyint(3) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Agency ID.',
  `agn_code` varchar(8) NOT NULL COMMENT 'Agency acronym as code.',
  `agn_name` varchar(255) NOT NULL COMMENT 'Name of agency.',
  `agn_head_fname` varchar(100) NOT NULL COMMENT 'First Name of head of agency.',
  `agn_head_mi` varchar(5) DEFAULT NULL COMMENT 'Middle Initial of head of agency.',
  `agn_head_lname` varchar(100) NOT NULL COMMENT 'Last Name of head of agency.',
  `agn_head_sfx` varchar(10) DEFAULT NULL COMMENT 'Suffix of head of agency.',
  `agn_cntct_fname` varchar(100) NOT NULL COMMENT 'First Name of agency contact person.',
  `agn_cntct_mi` varchar(5) DEFAULT NULL COMMENT 'Middle Initial of agency contact person.',
  `agn_cntct_lname` varchar(100) NOT NULL COMMENT 'Last Name of agency contact person.',
  `agn_cntct_sfx` varchar(10) DEFAULT NULL COMMENT 'Suffix of agency contact person.',
  `agn_cntct_num` tinytext NOT NULL COMMENT 'Contact number/s of the contact person',
  `agn_cntct_email` varchar(100) NOT NULL COMMENT 'Email address of the contact person',
  `agn_website` varchar(50) NOT NULL COMMENT 'Address of website.',
  `agn_group` char(2) NOT NULL COMMENT 'Grouping to identify if agency is Central Office (CO), Regional Office (RO), or Attached Agency (AA).',
  `agn_isp_fname` varchar(100) NOT NULL COMMENT 'First Name of agency''s designated IS Planner.',
  `agn_isp_mi` varchar(5) DEFAULT NULL COMMENT 'Middle Initial of agency''s designated IS Planner.',
  `agn_isp_lname` varchar(100) NOT NULL COMMENT 'Last Name of agency''s designated IS Planner.',
  `agn_isp_sfx` varchar(10) DEFAULT NULL COMMENT 'Suffix Name of agency''s designated IS Planner.',
  `agn_isp_position` varchar(70) NOT NULL COMMENT 'Position of IS Planner.',
  `agn_isp_office` varchar(100) NOT NULL COMMENT 'Organizational unit of the IS Planner.',
  `agn_isp_email` varchar(100) NOT NULL COMMENT 'Email address of the IS Planner.',
  `agn_isp_contact` tinytext NOT NULL COMMENT 'Contact number/s of the IS Planner.',
  `agn_plantilla` int(10) unsigned NOT NULL COMMENT 'Number of actual plantilla positions.',
  `agn_regional` tinyint(3) unsigned NOT NULL COMMENT 'Number of regional/extension offices',
  `agn_provincial` tinyint(3) unsigned NOT NULL COMMENT 'Number of provincial offices',
  `agn_other_offices` tinyint(3) unsigned NOT NULL COMMENT 'Number of other offices (District, Fields, etc.)',
  `agn_logo` varchar(255) DEFAULT NULL,
  `agn_dt_added` date NOT NULL COMMENT 'Date when the record is added',
  `agn_isActive` tinyint(4) NOT NULL DEFAULT 1 COMMENT 'Active = 1 , Inactive = 0',
  PRIMARY KEY (`agn_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Library of all DOST Agencies';

/*Data for the table `tbldost_agencies` */

insert  into `tbldost_agencies`(`agn_id`,`agn_code`,`agn_name`,`agn_head_fname`,`agn_head_mi`,`agn_head_lname`,`agn_head_sfx`,`agn_cntct_fname`,`agn_cntct_mi`,`agn_cntct_lname`,`agn_cntct_sfx`,`agn_cntct_num`,`agn_cntct_email`,`agn_website`,`agn_group`,`agn_isp_fname`,`agn_isp_mi`,`agn_isp_lname`,`agn_isp_sfx`,`agn_isp_position`,`agn_isp_office`,`agn_isp_email`,`agn_isp_contact`,`agn_plantilla`,`agn_regional`,`agn_provincial`,`agn_other_offices`,`agn_logo`,`agn_dt_added`,`agn_isActive`) values (1,'DOST','Department of Science and Technology','Gerard','D.','Balde','XXX','Prince','','Gideon',NULL,'09176811015','gerard_balde@yahoo.com','https://www.dost.gov.ph/','2','Rizza','','Canon','A','pts3','','gerardbalde15@gmail.com','09176811015',44,11,22,33,'Screenshot 2024-09-23 145331.png','2025-03-26',1);

/*Table structure for table `tbldost_agency_offices` */

DROP TABLE IF EXISTS `tbldost_agency_offices`;

CREATE TABLE `tbldost_agency_offices` (
  `ofc_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Office ID.',
  `ofc_agn_id` tinyint(3) unsigned NOT NULL COMMENT 'Related Agency ID.',
  `ofc_code` varchar(100) NOT NULL COMMENT 'Office Code',
  `ofc_name` varchar(150) NOT NULL COMMENT 'Name of the office/division/section/unit of the agency.',
  `ofc_head_fname` varchar(255) NOT NULL COMMENT 'Office head first name',
  `ofc_head_mi` varchar(5) DEFAULT NULL COMMENT 'Office head middle initial',
  `ofc_head_lname` varchar(255) NOT NULL COMMENT 'Office head last name',
  `ofc_head_sfx` varchar(10) DEFAULT NULL COMMENT 'Office head suffix name',
  `ofc_ofc_id` int(10) unsigned DEFAULT NULL COMMENT 'Parent Office ID.',
  `ofc_function` text DEFAULT NULL,
  PRIMARY KEY (`ofc_id`),
  KEY `ofc_agn_id` (`ofc_agn_id`),
  KEY `ofc_ofc_id` (`ofc_ofc_id`),
  CONSTRAINT `tbldost_agency_offices_ibfk_1` FOREIGN KEY (`ofc_agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tbldost_agency_offices_ibfk_2` FOREIGN KEY (`ofc_ofc_id`) REFERENCES `tbldost_agency_offices` (`ofc_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Library of all offices, divisions, sections, and/or units within an agency.';

/*Data for the table `tbldost_agency_offices` */

/*Table structure for table `tbldost_agency_profiles` */

DROP TABLE IF EXISTS `tbldost_agency_profiles`;

CREATE TABLE `tbldost_agency_profiles` (
  `agn_id` tinyint(3) unsigned NOT NULL COMMENT 'Related Agency ID',
  `agn_mndt_legal` text NOT NULL COMMENT 'Agency mandate (legal basis)',
  `agn_mndt_func` text NOT NULL COMMENT 'Agency mandate (functions)',
  `agn_vision` tinytext NOT NULL COMMENT 'Vision statement',
  `agn_mission` tinytext NOT NULL COMMENT 'Mission statement',
  `agn_func_chart` tinytext NOT NULL COMMENT 'Directory path to the functional interface chart image',
  `agn_org_chart` tinytext NOT NULL COMMENT 'Directory path to the official organizational chart image',
  `agn_ict_orgchart` tinytext NOT NULL COMMENT 'Directory path to the existing ICT Organizational Structure',
  `agn_open` tinyint(4) NOT NULL DEFAULT 0,
  KEY `agn_id` (`agn_id`),
  CONSTRAINT `tbldost_agency_profiles_ibfk_1` FOREIGN KEY (`agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Extended information profile of an agency';

/*Data for the table `tbldost_agency_profiles` */

insert  into `tbldost_agency_profiles`(`agn_id`,`agn_mndt_legal`,`agn_mndt_func`,`agn_vision`,`agn_mission`,`agn_func_chart`,`agn_org_chart`,`agn_ict_orgchart`,`agn_open`) values (1,'test11','test11','test11','test11','Screenshot 2024-10-21 094323.png','Screenshot 2024-10-22 124216.png','Screenshot 2024-11-13 130131.png',0);

/*Table structure for table `tbldost_org_outcome` */

DROP TABLE IF EXISTS `tbldost_org_outcome`;

CREATE TABLE `tbldost_org_outcome` (
  `outcome_id` int(11) NOT NULL AUTO_INCREMENT,
  `agn_id` tinyint(3) DEFAULT NULL,
  `outcome_title` text DEFAULT NULL,
  `outcome_body` text DEFAULT NULL,
  PRIMARY KEY (`outcome_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tbldost_org_outcome` */

/*Table structure for table `tblict_equipment_distributions` */

DROP TABLE IF EXISTS `tblict_equipment_distributions`;

CREATE TABLE `tblict_equipment_distributions` (
  `dst_ict_id` int(10) unsigned DEFAULT NULL,
  `dst_year` year(4) NOT NULL,
  `dst_qty` int(11) NOT NULL,
  `dst_cost` decimal(14,2) NOT NULL,
  `dst_res_id` int(10) unsigned DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tblict_equipment_distributions` */

insert  into `tblict_equipment_distributions`(`dst_ict_id`,`dst_year`,`dst_qty`,`dst_cost`,`dst_res_id`) values (1,2025,1,'1000000.00',NULL),(2,2025,1,'1000000.00',NULL),(NULL,2025,1,'10000.00',1);

/*Table structure for table `tblict_equipment_services` */

DROP TABLE IF EXISTS `tblict_equipment_services`;

CREATE TABLE `tblict_equipment_services` (
  `ict_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Equipment ID.',
  `ict_agn_id` tinyint(3) unsigned NOT NULL COMMENT 'Related Agency ID.',
  `ict_ofc_id` int(10) unsigned NOT NULL COMMENT 'Related Office ID. Refers to specific office where object/item is needed.',
  `ict_category` char(2) NOT NULL COMMENT 'Categorize if Office Productivity (OP), Internal ICT Project (IP), Grant-in-Aid (GA), Cross-Agency ICT Project (CA), or Continuing Cost (CC).',
  `ict_prj_id` int(10) unsigned NOT NULL COMMENT 'Related ICT project if IP or CA.',
  `ict_aclass` tinyint(3) unsigned NOT NULL COMMENT 'Classified into Allotment Class CO (1) or MOOE (2).',
  `ict_itm_id` int(10) unsigned NOT NULL COMMENT 'Related ICT expense item (Object of Expenditures).',
  `ict_name` varchar(150) NOT NULL COMMENT 'Name of the equipment.',
  PRIMARY KEY (`ict_id`),
  KEY `ict_agn_id` (`ict_agn_id`),
  KEY `ict_prj_id` (`ict_prj_id`),
  CONSTRAINT `tblict_equipment_services_ibfk_1` FOREIGN KEY (`ict_agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tblict_equipment_services_ibfk_2` FOREIGN KEY (`ict_prj_id`) REFERENCES `tblict_projects` (`prj_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='ICT equipment and services to be deployed (e.g. laptop, printers, etc.) that may categorized per Object of Expenditures and classified into Allotment Class.';

/*Data for the table `tblict_equipment_services` */

insert  into `tblict_equipment_services`(`ict_id`,`ict_agn_id`,`ict_ofc_id`,`ict_category`,`ict_prj_id`,`ict_aclass`,`ict_itm_id`,`ict_name`) values (1,1,1,'1',1,1,5,'40KW Precision Air Conditioner (CO)'),(2,1,1,'1',2,1,9,'Seminar on Digital Transformation');

/*Table structure for table `tblict_org_structure` */

DROP TABLE IF EXISTS `tblict_org_structure`;

CREATE TABLE `tblict_org_structure` (
  `org_id` int(11) NOT NULL AUTO_INCREMENT,
  `org_ssp_id` tinyint(4) DEFAULT NULL,
  `org_pos_type` varchar(24) DEFAULT NULL COMMENT 'permanent/cos',
  `org_position` varchar(255) DEFAULT NULL,
  `org_sg` int(11) DEFAULT NULL,
  `org_no_personnel` int(11) DEFAULT NULL,
  `org_chart_type` varchar(24) DEFAULT NULL COMMENT 'existing/proposed',
  PRIMARY KEY (`org_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tblict_org_structure` */

insert  into `tblict_org_structure`(`org_id`,`org_ssp_id`,`org_pos_type`,`org_position`,`org_sg`,`org_no_personnel`,`org_chart_type`) values (1,1,'permanent','7th NNS Research Assistant',11,11,'existing'),(2,1,'permanent','Accountant I',1,11,'existing'),(3,1,'permanent','8th NNS Research Assistant',11,1,'existing'),(4,1,'permanent','Accountant II',11,11,'existing'),(5,1,'permanent','9th NNS Research Assistant',11,1,'proposed'),(6,1,'contractual','Accountant III',11,1,'proposed'),(7,1,'permanent','10th NNS Research Assistant',1,1,'existing');

/*Table structure for table `tblict_project_measurements` */

DROP TABLE IF EXISTS `tblict_project_measurements`;

CREATE TABLE `tblict_project_measurements` (
  `msm_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Performance measurement ID.',
  `msm_prj_id` int(10) unsigned NOT NULL COMMENT 'Related ICT project.',
  `msm_hierarchy` char(2) NOT NULL COMMENT 'Cluster hierarchy of outcome or targeted results into Intermediate outcome (IN), Immediate outcome (IM), Outputs (OU).',
  `msm_outcome` text NOT NULL COMMENT 'Describe the outcome of the ICT Project.',
  `msm_method` text NOT NULL COMMENT 'Data collection method for gathering the required data.',
  `msm_rspnsble` text NOT NULL COMMENT 'The Unit, internal or external to the agency, responsible for collecting the data.',
  PRIMARY KEY (`msm_id`),
  KEY `msm_prj_id` (`msm_prj_id`),
  CONSTRAINT `tblict_project_measurements_ibfk_1` FOREIGN KEY (`msm_prj_id`) REFERENCES `tblict_projects` (`prj_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Performance Measurement Framework based on the outcome or result that the agency wants to attain per ICT project.';

/*Data for the table `tblict_project_measurements` */

insert  into `tblict_project_measurements`(`msm_id`,`msm_prj_id`,`msm_hierarchy`,`msm_outcome`,`msm_method`,`msm_rspnsble`) values (1,1,'1','test','test','test');

/*Table structure for table `tblict_project_ovis` */

DROP TABLE IF EXISTS `tblict_project_ovis`;

CREATE TABLE `tblict_project_ovis` (
  `ovi_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Objectively verifiable indicators (OVI) ID.',
  `ovi_msm_id` int(10) unsigned NOT NULL COMMENT 'Related performance measurement outcome.',
  `ovi_indicator` text NOT NULL COMMENT 'Measurable indicators that will prove that the outcomes and outputs mentioned have been achieved.',
  `ovi_baseline` text NOT NULL COMMENT 'Corresponding baseline data of the OVI prior to the implementation of the ICT project.',
  `ovi_target` text NOT NULL COMMENT 'Enumerate targets of the project for each OVI and using the information in the baseline data.',
  PRIMARY KEY (`ovi_id`),
  KEY `ovi_msm_id` (`ovi_msm_id`),
  CONSTRAINT `tblict_project_ovis_ibfk_1` FOREIGN KEY (`ovi_msm_id`) REFERENCES `tblict_project_measurements` (`msm_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Objectively verifiable indicators (OVI). List measureable indicators that will prove that the outcomes and outputs have been achieved.';

/*Data for the table `tblict_project_ovis` */

insert  into `tblict_project_ovis`(`ovi_id`,`ovi_msm_id`,`ovi_indicator`,`ovi_baseline`,`ovi_target`) values (1,1,'test','test','test');

/*Table structure for table `tblict_projects` */

DROP TABLE IF EXISTS `tblict_projects`;

CREATE TABLE `tblict_projects` (
  `prj_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Project ID.',
  `prj_agn_id` tinyint(3) unsigned NOT NULL COMMENT 'Related ISSP ID.',
  `prj_name` varchar(500) NOT NULL COMMENT 'Name/tile of project.',
  `prj_rank` tinyint(3) unsigned DEFAULT NULL COMMENT 'Ranking priority.',
  `prj_objectives` text NOT NULL COMMENT 'Specific objectives.',
  `prj_yr_start` year(4) NOT NULL COMMENT 'Start year of implementation.',
  `prj_yr_end` year(4) NOT NULL COMMENT 'End year of implementation.',
  `prj_deliverables` text NOT NULL COMMENT 'List deliverables (e.g. policies for issuance, trainings to be conducted, covered ISs and DBs identified in Part II-B and II-C, infrastructure, etc.)',
  `prj_lead_agn_id` tinyint(3) unsigned DEFAULT NULL COMMENT 'Agency ID of the lead agency.',
  `prj_implmnt_agncy` varchar(150) DEFAULT NULL COMMENT 'List of implementing agency IDs separated by tags.',
  `prj_category` char(2) NOT NULL COMMENT 'Section in ISSP if ICT project is under Internal (IP), GIA (GA), Cross-Agency (CA).',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`prj_id`),
  KEY `prj_agn_id` (`prj_agn_id`),
  CONSTRAINT `tblict_projects_ibfk_1` FOREIGN KEY (`prj_agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='List of all ICT Projects classified into internal, GIA, or cross-agency.';

/*Data for the table `tblict_projects` */

insert  into `tblict_projects`(`prj_id`,`prj_agn_id`,`prj_name`,`prj_rank`,`prj_objectives`,`prj_yr_start`,`prj_yr_end`,`prj_deliverables`,`prj_lead_agn_id`,`prj_implmnt_agncy`,`prj_category`,`created_at`,`updated_at`) values (1,1,'test',2,'test',2025,2025,'• test',0,'','1',NULL,'2025-06-11 11:08:47'),(2,1,'test2',1,'test2',2025,2025,'• test2',0,'','1',NULL,'2025-06-11 11:08:47'),(3,1,'Sample project 1',1,'yrytryt',2029,2030,'• tyryryryry',0,'','1',NULL,NULL),(4,1,'Sample Project 2',3,'dasda',2028,2029,'• dadadad',0,'','1',NULL,NULL),(5,1,'Sample Project 3',2,'dsad',2027,2029,'• dasdadada',0,'','1',NULL,NULL);

/*Table structure for table `tblinfo_system_databases` */

DROP TABLE IF EXISTS `tblinfo_system_databases`;

CREATE TABLE `tblinfo_system_databases` (
  `db_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Database ID',
  `db_agn_id` tinyint(3) unsigned NOT NULL COMMENT 'Related Agency ID.',
  `db_name` varchar(255) NOT NULL COMMENT 'Name of the database.',
  `db_desc` text NOT NULL COMMENT 'Description of the database in terms of its purpose and content in general.',
  `db_status` tinyint(3) unsigned NOT NULL COMMENT 'Identify if database is for build-up (1), for conversion (2) or for migration (3).',
  `db_storage` varchar(150) NOT NULL COMMENT 'Identify how or in what form the data is to be stored/preserved.',
  `db_int_user` varchar(255) DEFAULT NULL COMMENT 'Specific office/group/unit within the organization that specifically uses the database.',
  `db_ext_user` varchar(255) DEFAULT NULL COMMENT 'All entities that are outside of the organization but make use of the database',
  `db_owner` varchar(150) NOT NULL COMMENT 'Organizational unit that will manage the database.',
  `db_infosys` text DEFAULT NULL COMMENT 'Identify the IS that will make use of the database. It may be one or more IS ID enclosed in tags or IS name.',
  `db_yr_start` year(4) NOT NULL,
  `db_yr_end` year(4) NOT NULL,
  PRIMARY KEY (`db_id`),
  KEY `tblinfo_system_databases_ibfk_1` (`db_agn_id`),
  CONSTRAINT `tblinfo_system_databases_ibfk_1` FOREIGN KEY (`db_agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='List of all the databases to be created or enhanced.';

/*Data for the table `tblinfo_system_databases` */

insert  into `tblinfo_system_databases`(`db_id`,`db_agn_id`,`db_name`,`db_desc`,`db_status`,`db_storage`,`db_int_user`,`db_ext_user`,`db_owner`,`db_infosys`,`db_yr_start`,`db_yr_end`) values (1,1,'test','test',1,'test','test','test','test','',2025,2025),(2,1,'db2','db2',1,'db2','db2','db2','db2','',2025,2025),(3,1,'db3','db3',3,'db3','db3','db3','db3','',2025,2025);

/*Table structure for table `tblinfo_systems` */

DROP TABLE IF EXISTS `tblinfo_systems`;

CREATE TABLE `tblinfo_systems` (
  `sys_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'IS ID.',
  `sys_agn_id` tinyint(3) unsigned NOT NULL COMMENT 'Related ISSP.',
  `sys_name` varchar(255) NOT NULL COMMENT 'Name of the IS.',
  `sys_class` tinyint(4) DEFAULT NULL,
  `sys_rank` tinyint(3) unsigned DEFAULT NULL COMMENT 'Ranking of priority.',
  `sys_desc` text NOT NULL COMMENT 'Description of the IS.',
  `sys_yr_start` year(4) NOT NULL COMMENT 'Start year of implementation.',
  `sys_yr_end` year(4) NOT NULL COMMENT 'End year of implementation.',
  `sys_status` tinyint(3) unsigned NOT NULL COMMENT 'identify IS if for development (1)  or for enhancement (2).',
  `sys_strategy` tinyint(3) unsigned NOT NULL COMMENT 'Indicate whether the IS is for in-house development (1), outsourcing (2), a combination of both (3), or ready-made or off-the-\r\nshelf software (4).',
  `sys_scheme` varchar(150) NOT NULL COMMENT 'State the proposed computing scheme for the IS/SS.',
  `sys_int_user` varchar(255) DEFAULT NULL COMMENT 'specific office/group/unit within the organization that specifically use the IS.',
  `sys_ext_user` varchar(255) DEFAULT NULL COMMENT 'All entities that are outside of the organization but make use of the system.',
  `sys_owner` varchar(150) NOT NULL COMMENT 'Organizational unit for which the IS was developed and for which it is accountable for its continuous maintenance and administration.',
  `sys_dbname` text DEFAULT NULL,
  `sys_dbid` varchar(255) DEFAULT NULL,
  `sys_parent` varchar(255) DEFAULT NULL COMMENT 'Parent IS if the IS is a sub-system.',
  PRIMARY KEY (`sys_id`),
  KEY `sys_agn_id` (`sys_agn_id`),
  CONSTRAINT `tblinfo_systems_ibfk_1` FOREIGN KEY (`sys_agn_id`) REFERENCES `tbldost_agencies` (`agn_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='List of all the information systems (ISs) being proposed including its sub-systems.';

/*Data for the table `tblinfo_systems` */

insert  into `tblinfo_systems`(`sys_id`,`sys_agn_id`,`sys_name`,`sys_class`,`sys_rank`,`sys_desc`,`sys_yr_start`,`sys_yr_end`,`sys_status`,`sys_strategy`,`sys_scheme`,`sys_int_user`,`sys_ext_user`,`sys_owner`,`sys_dbname`,`sys_dbid`,`sys_parent`) values (1,1,'test',4,0,'test',2025,2025,1,2,'test','test','test','test','','1',NULL);

/*Table structure for table `tblissp_cycle_years` */

DROP TABLE IF EXISTS `tblissp_cycle_years`;

CREATE TABLE `tblissp_cycle_years` (
  `cyc_id` tinyint(3) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Cycle Year ID.',
  `cyc_name` varchar(50) NOT NULL COMMENT 'Name of the cycle year or period of reporting.',
  `cyc_yr_start` year(4) NOT NULL COMMENT 'Starting year of the cycle period.',
  `cyc_yr_end` year(4) NOT NULL COMMENT 'Ending year of the cycle period.',
  `cyc_active` tinyint(3) unsigned NOT NULL DEFAULT 0 COMMENT 'Indicator if reporting period is active (1) or inactive (0).',
  PRIMARY KEY (`cyc_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Define and manage the ISSP''s period of reporting cycle.';

/*Data for the table `tblissp_cycle_years` */

/*Table structure for table `tblissp_diagrams` */

DROP TABLE IF EXISTS `tblissp_diagrams`;

CREATE TABLE `tblissp_diagrams` (
  `ssp_id` int(10) unsigned NOT NULL COMMENT 'Related ISSP ID',
  `ssp_ict_situation` longtext NOT NULL COMMENT 'Present ICT situation in terms of mission critical/frontline services.',
  `ssp_isdiagram` tinytext NOT NULL COMMENT 'Directory path to the IS Interface Diagram image (conceptual framework for information systems).',
  `ssp_ntwrklayout` tinytext NOT NULL COMMENT 'Directory path to the proposed network layout image.',
  `ssp_ict_orgchart` tinytext NOT NULL COMMENT 'Directory path to the proposed ICT organizational chart image.',
  `ssp_ict_orgplcmnt` tinytext NOT NULL COMMENT 'Directory path to the placement of the proposed ICT organizational structure in the agency organizational chart image.',
  `ssp_existing_ntwrklayout` tinytext DEFAULT NULL COMMENT 'Directory path to the exiting network layout image.',
  PRIMARY KEY (`ssp_id`),
  CONSTRAINT `tblissp_diagrams_ibfk_1` FOREIGN KEY (`ssp_id`) REFERENCES `tblissps` (`ssp_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Narratives and diagrams of the ISSP of an agency.';

/*Data for the table `tblissp_diagrams` */

insert  into `tblissp_diagrams`(`ssp_id`,`ssp_ict_situation`,`ssp_isdiagram`,`ssp_ntwrklayout`,`ssp_ict_orgchart`,`ssp_ict_orgplcmnt`,`ssp_existing_ntwrklayout`) values (1,'<p>test</p>','Screenshot 2024-10-28 093807.png','Screenshot 2024-11-13 143955.png','Screenshot 2024-10-28 092852.png','Screenshot 2024-11-13 132250.png','Screenshot 2024-11-05 165844.png'),(2,'<p>test</p>','','','','',NULL),(7,'<p>test</p>','','','','',NULL);

/*Table structure for table `tblissp_status` */

DROP TABLE IF EXISTS `tblissp_status`;

CREATE TABLE `tblissp_status` (
  `sts_agn_id` tinyint(3) unsigned NOT NULL COMMENT 'Related Agency ID.',
  `sts_ssp_id` int(11) DEFAULT NULL,
  `sts_time` datetime NOT NULL COMMENT 'Date and time the record is created. Served as a secondary key for unique identification of the record.',
  `sts_stage` tinyint(3) unsigned NOT NULL COMMENT 'Status of the ISSP. [0-Preparation, 1-For approval, 2-For Revision, 3-Approved, 4-Submitted, 5-Reviewed, 6-Submitted to DICT, 7-Completed] ',
  `sts_remarks` text NOT NULL COMMENT 'Remarks, comments, explanations, notes, etc.',
  `sts_usr_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`sts_agn_id`,`sts_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Whole series of past and current reordings of the ISSP status and transactions.';

/*Data for the table `tblissp_status` */

insert  into `tblissp_status`(`sts_agn_id`,`sts_ssp_id`,`sts_time`,`sts_stage`,`sts_remarks`,`sts_usr_id`) values (1,0,'2025-03-26 11:06:26',1,'',18),(1,0,'2025-03-26 11:08:22',1,'',18),(1,1,'2025-03-26 11:10:17',1,'',18),(1,1,'2025-03-26 11:12:02',1,'',18),(1,0,'2025-03-26 13:09:33',1,'',18),(1,1,'2025-03-26 13:18:27',1,'',18),(1,1,'2025-03-26 13:18:38',2,'',18),(1,1,'2025-03-26 13:21:20',5,'',22),(1,1,'2025-03-26 13:22:10',3,'need revision',1),(1,1,'2025-03-26 13:22:24',1,'',18),(1,1,'2025-03-26 14:27:15',2,'',18),(1,1,'2025-03-26 15:33:57',5,'',22),(1,2,'2025-05-06 14:59:18',1,'',18),(1,7,'2025-05-06 16:04:28',1,'',NULL),(1,0,'2025-05-29 13:29:03',1,'',18),(1,0,'2025-05-29 13:29:21',1,'',18),(1,0,'2025-05-29 13:29:49',1,'',18);

/*Table structure for table `tblissp_status_list` */

DROP TABLE IF EXISTS `tblissp_status_list`;

CREATE TABLE `tblissp_status_list` (
  `stat_id` int(10) unsigned NOT NULL,
  `stat_desc` varchar(50) NOT NULL,
  PRIMARY KEY (`stat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tblissp_status_list` */

insert  into `tblissp_status_list`(`stat_id`,`stat_desc`) values (1,'In-preparation'),(2,'For Review/Approval'),(3,'For Revision'),(4,'Approved'),(5,'Submitted'),(6,'Reviewed'),(7,'Submitted to DICT'),(8,'Completed');

/*Table structure for table `tblissps` */

DROP TABLE IF EXISTS `tblissps`;

CREATE TABLE `tblissps` (
  `ssp_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'ISSP ID',
  `ssp_agn_id` tinyint(3) unsigned NOT NULL COMMENT 'Agency ID. Identify related agency.',
  `ssp_date` date NOT NULL COMMENT 'Date  of the ISSP',
  `ssp_prmnt_male` int(10) unsigned NOT NULL COMMENT 'Total number of permanent male employees',
  `ssp_prmnt_female` int(10) unsigned NOT NULL COMMENT 'Total number of permanent female employees',
  `ssp_cos_male` int(10) unsigned NOT NULL COMMENT 'Total number of contract-of-service (COS) male employees.',
  `ssp_cos_female` int(10) unsigned NOT NULL COMMENT 'Total number of contract-of-service (COS) female employees.',
  `ssp_nprmnt_male` int(10) unsigned NOT NULL COMMENT 'Total number of non-permanent male employees.',
  `ssp_nprmnt_female` int(10) unsigned NOT NULL COMMENT 'Total number of non-permanent female employees.',
  `ssp_revision` varchar(8) DEFAULT NULL,
  PRIMARY KEY (`ssp_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Provide main information of the Information System Strategic Plan (ISSP) of an agency.';

/*Data for the table `tblissps` */

insert  into `tblissps`(`ssp_id`,`ssp_agn_id`,`ssp_date`,`ssp_prmnt_male`,`ssp_prmnt_female`,`ssp_cos_male`,`ssp_cos_female`,`ssp_nprmnt_male`,`ssp_nprmnt_female`,`ssp_revision`) values (1,1,'2025-03-26',2,3,11,22,11,22,'1-done'),(2,1,'2029-01-01',2,3,11,22,11,22,''),(7,1,'2027-01-01',2,3,11,22,11,22,NULL);

/*Table structure for table `tblobject_items` */

DROP TABLE IF EXISTS `tblobject_items`;

CREATE TABLE `tblobject_items` (
  `itm_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Object Item ID.',
  `itm_name` varchar(100) NOT NULL COMMENT 'Name of the object item.',
  `itm_desc` text DEFAULT NULL COMMENT 'Brief description of the object item.',
  `itm_cost` decimal(14,2) NOT NULL COMMENT 'Unit cost of the object item.',
  `itm_cost_date` date NOT NULL,
  `itm_unit` varchar(50) NOT NULL COMMENT 'Unit of measurement of the item.',
  `itm_cat_id` tinyint(4) NOT NULL,
  `itm_class` int(11) DEFAULT NULL,
  `itm_itm_id` int(10) unsigned DEFAULT NULL COMMENT 'Parent object item ID',
  PRIMARY KEY (`itm_id`),
  KEY `obj_obj_id` (`itm_itm_id`),
  CONSTRAINT `tblobject_items_ibfk_1` FOREIGN KEY (`itm_itm_id`) REFERENCES `tblobject_items` (`itm_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Items under Objects of Expenditures.';

/*Data for the table `tblobject_items` */

insert  into `tblobject_items`(`itm_id`,`itm_name`,`itm_desc`,`itm_cost`,`itm_cost_date`,`itm_unit`,`itm_cat_id`,`itm_class`,`itm_itm_id`) values (1,'Internet Subscription Expenses','Install GFiber Prepaid now for  ,\r\ncomes with free 7 DAYS UNLI FIBER','1000000.00','2024-12-03','pc',7,1,NULL),(2,'ICT Subscription (Cloud Services)','For optimal performance with Creative Cloud apps, we recommend you keep your computer\'s or mobile device\'s operating system up to date. For desktop apps, Adobe supports our current apps and two previous major versions of each operating system. For web and mobile apps, we support only the current version of the operating system.','1500000.00','2024-12-03','pc',5,1,NULL),(3,'Highly Technical Laptop','Processor (CPU):\r\n\r\nIntel Core i7 or i9 (12th or 13th Gen) or AMD Ryzen 7 or 9.\r\n8-12 cores, 2.5 GHz or higher.\r\nGraphics Card (GPU):\r\n\r\nNVIDIA GeForce RTX 3060, 3070, or 3080.\r\n6 GB - 16 GB VRAM (for gaming and graphics-heavy tasks).\r\nMemory (RAM):\r\n\r\n16 GB to 32 GB DDR4 or DDR5.\r\nStorage:\r\n\r\n512 GB to 1 TB NVMe SSD. \r\nDisplay:\r\n\r\n15.6-inch FHD (1920 x 1080) or 4K (3840 x 2160) IPS display.\r\n60Hz - 144Hz refresh rate.\r\nBattery:\r\n\r\n50-90 Wh for 6-10 hours of use.\r\nPorts:\r\n\r\nUSB-C, USB-A, HDMI, Ethernet, and headphone jack.\r\nOperating System:\r\n\r\nWindows 11 or macOS (depending on brand).\r\n\r\n1TB RAM','100.00','2025-02-10','pc',4,1,3),(4,'UPS 5 KVA','Power Capacity:\r\nRating: 5 KVA (Kilovolt-Ampere), which is equivalent to about 4 kW for most UPS systems (assuming a power factor of 0.8).\r\n2. Input Voltage:\r\nRange: Typically, 160V to 280V (for single-phase systems).\r\nFrequency: 50/60 Hz.\r\n3. Output Voltage:\r\nSingle-phase: 220V ± 5% or 230V ± 5% (depending on region).\r\nThree-phase: 400V (if it\'s a 3-phase UPS).\r\n4. Battery Type:','40000.00','2024-12-03','pc',1,1,NULL),(5,'40KW Precision Air Conditioner','1. Cooling Capacity:\r\nRated Cooling Capacity: 40 kW (kilowatts), designed to provide efficient cooling for high-density environments.\r\n2. Cooling Type:\r\nAir-cooled or Water-cooled (depending on system design and installation needs).\r\nChilled water system (in case of water-cooled).\r\nRefrigerant: Often uses R-410A or R-134A refrigerant for efficient heat transfer and environmental compliance.\r\n3. Operating Temperature Range:\r\nAmbient Temperature: Typically between 18°C and 35°C for air-cooled systems.\r\nReturn Air Temperature: Around 18°C to 25°C, depending on the environment and set points.\r\n4. Airflow:\r\nAirflow Volume: Typically **6,000 - 8,000','1000000.00','2024-12-03','pc',1,1,NULL),(6,'Latest MS Windows Software','System Requirements:\r\nProcessor (CPU):\r\n\r\n1 GHz or faster with at least 2 cores on a compatible 64-bit processor or System on a Chip (SoC).\r\nSupported processors: Intel 8th Gen or newer, AMD Ryzen 2000 series or newer, and ARM-based chips.\r\nRAM:\r\n\r\nMinimum 4 GB of RAM.\r\nStorage:\r\n\r\nMinimum 64 GB or larger storage device (SSD recommended for faster performance).\r\nSystem Firmware:\r\n\r\nUEFI firmware with Secure Boot capability.\r\nTPM (Trusted Platform Module):\r\n\r\nTPM version 2.0 required for enhanced security features.\r\nGraphics:\r\n\r\nDirectX 12 compatible graphics / WDDM 2.x driver.\r\nDisplay:\r\n\r\n9” or larger display with at least HD resolution (720p).\r\nTouchscreen support is optional, but some features require it.\r\nInternet Connection:\r\n\r\nAn internet connection is required for updates and certain features (some editions require internet for activation).','11000.00','2024-12-03','pc',6,2,NULL),(7,'40KW Precision Air Conditioner','gsgssddsg','10000.00','2024-12-04','pc',7,2,NULL),(8,'Test','vcvv','500000.00','2024-12-11','pc',7,2,NULL),(9,'Seminar on Digital Transformation','Test','1000000.00','2025-02-13','pax',9,1,NULL);

/*Table structure for table `tblresource_requirements` */

DROP TABLE IF EXISTS `tblresource_requirements`;

CREATE TABLE `tblresource_requirements` (
  `res_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Equipment ID.',
  `res_agn_id` tinyint(3) unsigned NOT NULL COMMENT 'Related Agency ID.',
  `res_ofc_id` int(10) unsigned NOT NULL COMMENT 'Related Office ID. Refers to specific office where object/item is needed.',
  `res_category` char(2) NOT NULL COMMENT 'Categorize if Office Productivity (OP), Internal ICT Project (IP), Grant-in-Aid (GA), Cross-Agency ICT Project (CA), or Continuing Cost (CC).',
  `res_classif` int(10) unsigned DEFAULT NULL,
  `res_classif_related` int(10) unsigned DEFAULT NULL,
  `res_aclass` tinyint(3) unsigned NOT NULL COMMENT 'Classified into Allotment Class CO (1) or MOOE (2).',
  `res_itm_id` int(10) unsigned NOT NULL COMMENT 'Related ICT expense item (Object of Expenditures).',
  `res_name` varchar(150) DEFAULT NULL COMMENT 'Name of the equipment.',
  `res_classif_rel_name` varchar(255) DEFAULT NULL,
  `res_ict_ongoing` mediumtext DEFAULT NULL,
  PRIMARY KEY (`res_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='ICT equipment and services to be deployed (e.g. laptop, printers, etc.) that may categorized per Object of Expenditures and classified into Allotment Class.';

/*Data for the table `tblresource_requirements` */

insert  into `tblresource_requirements`(`res_id`,`res_agn_id`,`res_ofc_id`,`res_category`,`res_classif`,`res_classif_related`,`res_aclass`,`res_itm_id`,`res_name`,`res_classif_rel_name`,`res_ict_ongoing`) values (1,1,1,'2',NULL,NULL,2,7,'40KW Precision Air Conditioner (MOOE)',NULL,'Sample lang po itoooooooooo');

/*Table structure for table `tblrevision_history` */

DROP TABLE IF EXISTS `tblrevision_history`;

CREATE TABLE `tblrevision_history` (
  `rev_id` int(11) NOT NULL AUTO_INCREMENT,
  `rev_ssp_id` int(11) NOT NULL,
  `rev_no` tinyint(4) NOT NULL,
  `rev_date` date NOT NULL,
  PRIMARY KEY (`rev_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tblrevision_history` */

insert  into `tblrevision_history`(`rev_id`,`rev_ssp_id`,`rev_no`,`rev_date`) values (1,1,0,'2025-03-26'),(2,1,1,'2025-03-26');

/*Table structure for table `tbluser_profile` */

DROP TABLE IF EXISTS `tbluser_profile`;

CREATE TABLE `tbluser_profile` (
  `usr_id` bigint(20) unsigned NOT NULL,
  `usr_nm_first` varchar(255) NOT NULL,
  `usr_nm_middle` varchar(255) NOT NULL,
  `usr_nm_last` varchar(255) NOT NULL,
  `usr_role` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 - User; 1 - Admin',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  UNIQUE KEY `usr_id` (`usr_id`),
  CONSTRAINT `tbluser_profile_ibfk_1` FOREIGN KEY (`usr_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tbluser_profile` */

/*Table structure for table `tbluser_roles` */

DROP TABLE IF EXISTS `tbluser_roles`;

CREATE TABLE `tbluser_roles` (
  `role_id` int(11) NOT NULL AUTO_INCREMENT,
  `role_name` varchar(255) NOT NULL,
  `role_desc` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `create_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `tbluser_roles` */

insert  into `tbluser_roles`(`role_id`,`role_name`,`role_desc`,`updated_at`,`create_at`) values (0,'IT Super Administrator','has the overall access on the functions of the system and management of Libraries.','2024-09-12 10:58:12','2024-08-15 09:19:20'),(1,'ISSP Secretariat','The ISSP Secretariat (System Administrator) is responsible for the overall management of the system.','2025-03-05 16:32:30','2024-04-22 11:15:08'),(2,'IS Planner','The IS Planner (Agency Head) has the authority to view and approve submissions from their respective Agency\'s Focal Person.','2024-06-06 15:23:25','2024-04-22 11:16:11'),(3,'Agency Focal Person','Agency Focal Persons are members of the ISSP Technical Working Group in reference to the approved/signed Special Order.','2024-06-06 15:23:35','2024-04-22 11:16:19'),(4,'Office Focal Person','Office Focal Persons have limited access to the system; they can only manage the preparation of their respective office\'s resource requirements and other necessary forms.','2024-06-06 15:23:46','2024-04-22 11:16:40');

/*Table structure for table `tblusers` */

DROP TABLE IF EXISTS `tblusers`;

CREATE TABLE `tblusers` (
  `usr_id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'User ID.',
  `usr_level` tinyint(3) unsigned NOT NULL,
  `usr_fname` varchar(100) NOT NULL COMMENT 'Name of the user.',
  `usr_lname` varchar(100) DEFAULT NULL,
  `usr_mname` varchar(5) DEFAULT NULL,
  `usr_sfx` varchar(10) DEFAULT NULL,
  `usr_agn_id` tinyint(3) unsigned NOT NULL COMMENT 'Agency affiliation.',
  `usr_ofc_id` int(11) DEFAULT NULL,
  `usr_position` varchar(100) NOT NULL COMMENT 'Designation of the user.',
  `usr_contact` tinytext NOT NULL COMMENT 'Contact information of the user.',
  `email` varchar(100) NOT NULL COMMENT 'Email address of the user. Serve as username.',
  `password` varchar(60) DEFAULT NULL COMMENT 'Encrypted password of the user.',
  `usr_photo` varchar(100) DEFAULT NULL COMMENT 'Profile photo filename of the user',
  `usr_active` tinyint(3) unsigned NOT NULL DEFAULT 1 COMMENT 'Indicator if the user is active (1) or inactive (0). ',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `usr_firstLogin` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0-yes, 1=no',
  PRIMARY KEY (`usr_id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='List of authorized users of the system.';

/*Data for the table `tblusers` */

insert  into `tblusers`(`usr_id`,`usr_level`,`usr_fname`,`usr_lname`,`usr_mname`,`usr_sfx`,`usr_agn_id`,`usr_ofc_id`,`usr_position`,`usr_contact`,`email`,`password`,`usr_photo`,`usr_active`,`remember_token`,`created_at`,`updated_at`,`usr_firstLogin`) values (1,1,'Giselle','Diosano','A.',NULL,0,NULL,'System Administrator','1234-5678','admin@gmail.com','$2y$10$zvLJC0XKDNSdopSajY/XpeeZUmtDRvKrpeO/78jLmM.MMGVXeLWZy',NULL,1,'bnqchgrtpwaSLut976CuK3x8fLX85zamKUa26eBVgA2JE2UzPP4HAwyOWB9n','2024-09-11 11:13:08','2024-09-11 01:51:35',1),(22,2,'Rizza','Canon','','A',1,NULL,'pts3','09176811015','gerardbalde15@gmail.com','$2y$10$zvLJC0XKDNSdopSajY/XpeeZUmtDRvKrpeO/78jLmM.MMGVXeLWZy',NULL,1,NULL,'2025-02-25 14:14:26','2025-02-25 14:22:16',1),(18,3,'Prince','Gideon','',NULL,1,NULL,'Project Technical Specialist IV','09176811015','gerard_balde@yahoo.com','$2y$10$zvLJC0XKDNSdopSajY/XpeeZUmtDRvKrpeO/78jLmM.MMGVXeLWZy',NULL,1,NULL,'2025-02-25 10:47:42','2025-02-25 10:49:46',1);

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) unsigned DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
