-- MySQL dump 10.13  Distrib 8.0.36, for Linux (x86_64)
--
-- Host: localhost    Database: api2
-- ------------------------------------------------------
-- Server version	8.0.36-0ubuntu0.20.04.1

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
-- Table structure for table `login`
--

DROP TABLE IF EXISTS `login`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `login` (
  `id` int NOT NULL AUTO_INCREMENT COMMENT 'Primary Key',
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `api_key` varchar(255) DEFAULT NULL,
  `jwt_token_refresh` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL COMMENT 'Created Time',
  PRIMARY KEY (`id`),
  UNIQUE KEY `login_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login`
--

LOCK TABLES `login` WRITE;
/*!40000 ALTER TABLE `login` DISABLE KEYS */;
INSERT INTO `login` VALUES (1,'demo','demo@example.test','$2y$10$DI/pqCuLMkj6eirm5ZHobOr5rp/UvA5pXUepwzCpB5Akqq4toZeay',NULL,NULL,'2024-06-05 12:00:00');
/*!40000 ALTER TABLE `login` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `after_api2_login_insert` AFTER INSERT ON `login` FOR EACH ROW UPDATE users SET gender=0 WHERE id=149 */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `login_attempts`
--

CREATE TABLE IF NOT EXISTS `login_attempts` (
  `email_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL COMMENT 'SHA-256 of the email',
  `attempts` tinyint unsigned NOT NULL,
  `last_attempt_at` datetime NOT NULL COMMENT 'UTC',
  PRIMARY KEY (`email_hash`),
  KEY `login_attempts_last_attempt_at_index` (`last_attempt_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Table structure for table `movies`
--

DROP TABLE IF EXISTS `movies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `movies` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `info` json DEFAULT NULL,
  `year` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `movies_UN` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movies`
--

LOCK TABLES `movies` WRITE;
/*!40000 ALTER TABLE `movies` DISABLE KEYS */;
INSERT INTO `movies` VALUES (1,'Cemetery Junction','Uganda','{\"actors\": \"Dwayne Johnson\", \"boxoffice\": \"2000000\"}','1992',NULL,NULL),(2,'Piranha II: The Spawning','United Kingdom','{\"actors\": \"Dwayne Johnson\", \"boxoffice\": \"2000000\"}','1996',NULL,NULL),(3,'Seven Brides for Seven Brothers','France','{\"actors\": \"Dwayne Johnson\", \"boxoffice\": \"2000000\"}','1993',NULL,NULL),(4,'Last Real Men, The (Die letzten Männer)','Portugal','{\"actors\": \"Dwayne Johnson\", \"boxoffice\": \"2000000\"}','2001',NULL,NULL),(5,'Anna and the King','China','{\"actors\": \"Dwayne Johnson\", \"boxoffice\": \"2000000\"}','2011',NULL,NULL),(6,'Amelie (Fabuleux destin d\'Amélie Poulain, Le)','China','{\"actors\": \"Dwayne Johnson\", \"boxoffice\": \"2000000\"}','1985',NULL,NULL),(7,'Soul Assassin','South Korea','{\"actors\": \"Dwayne Johnson\", \"boxoffice\": \"2000000\"}','1994',NULL,NULL),(8,'Legend of Suram, The (Ambavi Suramis tsikhitsa) ','South Africa','{\"actors\": \"Dwayne Johnson\", \"boxoffice\": \"2000000\"}','2004',NULL,NULL),(9,'Magic & Bird: A Courtship of Rivals','Finland','{\"actors\": \"Dwayne Johnson\", \"boxoffice\": \"2000000\"}','2009',NULL,NULL),(10,'Grown Ups','China','{\"actors\": \"Dwayne Johnson\", \"boxoffice\": \"2000000\"}','2006',NULL,NULL),(21,'Movie Dummy name','Movie Dummy country','{\"actors\": \"Silvester Stalone\", \"boxoffice\": \"99000\"}','Movie Dummy year','2023-05-04 17:16:37',NULL),(22,'dummy','Movie Dummy country','{\"actors\": \"Silvester Stalone\", \"boxoffice\": \"99000\"}','Movie Dummy year','2023-05-09 15:21:20',NULL),(24,'dummy','new X User Dummy last name','{\"actors\": \"Sun Swan\", \"boxoffice\": \"199833\"}','newXuser@example.com','2023-05-17 16:13:48','2023-05-17 16:21:29');
/*!40000 ALTER TABLE `movies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `gender` varchar(50) DEFAULT NULL,
  `ip_address` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_UN` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=152 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Baxter','Sherrington','bsherrington0@economist.com','Genderfluid','121.30.202.125',NULL,NULL),(2,'Jud','Feacham','jfeacham1@skyrock.com','Male','30.153.244.237',NULL,NULL),(3,'Ninnette','Klawi','nklawi2@surveymonkey.com','Female','237.48.246.45',NULL,NULL),(4,'Janel','McCurdy','jmccurdy3@squarespace.com','Female','74.63.19.216',NULL,NULL),(5,'Stephine','Soar','ssoar4@huffingtonpost.com','Female','235.155.224.47',NULL,NULL),(6,'Dalenna','Fillgate','dfillgate5@buzzfeed.com','Female','173.55.128.67',NULL,NULL),(7,'Elsie','Margrem','emargrem6@rakuten.co.jp','Female','213.139.3.52',NULL,NULL),(8,'Robyn','Clericoates','rclericoates7@disqus.com','Female','33.160.248.170',NULL,NULL),(9,'Silas','Wrigley','swrigley8@qq.com','Male','164.108.117.30',NULL,NULL),(10,'Sander','Curcher','scurcher9@squarespace.com','Male','28.78.157.211',NULL,NULL),(139,'new X User Dummy first name','new X User Dummy last name','newXuser@example.com','new X User dummy gender','new 12.123.1234.2','2023-05-09 15:01:48','2023-05-09 15:38:27'),(146,'new X User Dummy first name','new X User Dummy last name','newXuser@example.com','new X User dummy gender','new 12.123.1234.2','2023-05-09 15:38:48','2023-05-09 15:39:01'),(149,'trigger first name','trigger','user@example.com','0','User dummy ip 1212','2023-05-12 11:12:35',NULL);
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

-- Dump completed on 2024-06-05 16:15:36
