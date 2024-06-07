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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login`
--

LOCK TABLES `login` WRITE;
/*!40000 ALTER TABLE `login` DISABLE KEYS */;
INSERT INTO `login` VALUES (1,'admin@api.com',NULL,'$2y$10$XfuCK0WnjrSsJDPzpiy43OL6DKIFJ/Nk7VWdhz6BD/XBZ2qJdLb1W','7740e2647c1622a2a8a3075d60e6ae8b',NULL,'2023-05-10 15:16:43'),(21,'admin','admin@gmail.com','$2y$10$1oFA1u.hhKlGruYxiezaWOewKYejcsqajJNB9S6I16vlVoPeBBUn.','00950affd4856da488e4e65c998d3b9a','eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjIxLCJleHAiOjE2OTU5Njc4MDd9.RswWk0yojL92id_wQk7UESj0kN6Obd4pMw3CfYWrDeI','2023-05-11 10:49:39'),(22,'test','test@gmail.com','$2y$10$mg1t5DA3PA9fvuHrgZmdteamoI.bCu1lOkt65Va0kkVFh4H6ime/q','744c75a6d6cd825b50beb13fcb31b1bc',NULL,'2023-05-11 11:06:26'),(28,'admin2','admin2@gmail.com','$2y$10$eL73yzzpz1MpmJx5rR94fOSg1tR17DCNAO20OtZz4NuN0/6myKnlO','da91b7375910d73dd37428bfe57344fe',NULL,'2023-05-15 14:49:05'),(31,'admin3','admin3@gmail.com','$2y$10$1oFA1u.hhKlGruYxiezaWOewKYejcsqajJNB9S6I16vlVoPeBBUn.','34b70fe4b20c0db48e0aa1ab77ba45c7','eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjMxLCJleHAiOjE2ODQ4NzUwNTV9.aJU5vPHjxcWZ4Gq0Td34gAf3jZqLqeyT_ZcJT2hALZI','2023-05-19 16:15:56'),(36,'admin4','admin4@gmail.com','$2y$10$MZVHZx5kTpx05haSJRZBy.dyfJ.fn0ycciFCsQzerFHzAjnuLEqMS','0096f7a06d42841edfcc369de2e53250','eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjM2LCJleHAiOjE2ODU0NTI4MDV9.nKm3bFddgebT1zMrbqh8D2RYcK6c4ZQHhYXIZ_6jcaY','2023-05-30 12:48:16'),(49,'admin5','admin5@gmail.com','$2y$10$WaQ8kHV/e0T.4Exj3Wf2peEifiLUrTfS5LqD8Nrqc2AhKqP9qNQK6','5f921ab7a91b646ff83cd53aae4bd07c','eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjQ5LCJleHAiOjE2ODU3Mzg0ODR9.cjvWBeMxjcyOcPHrIin4gk_zdp3NPwkg37HR2v6cxxA','2023-06-01 13:04:46'),(51,'admin6','admin6@gmail.com','$2y$10$tCys.4/svn4WA/nPof9GV.zhLMnAy7kw24MGl7B8KY5Q9pFzoVrSK','f0717fa8cc8cb2769df099ab5777c778','eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjUxLCJleHAiOjE2ODYwNDM5NzJ9.L5auJB1HAZQ24C7NgaETVfoXgiJIGzKToVnKLRsfC48','2023-06-05 15:44:48'),(52,'admin7','admin7@gmail.com','$2y$10$ggLZ6QAPZDiZ3o0SssTVL.iZbDtUr5yNrlfaQFDuRNFXtUKoEZ4Ny','19ce14a989c6ed842d8fac1106e6ad80','eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjUyLCJleHAiOjE2ODYxMzk0OTN9.S4PRNJyD7UMJp59iIveh1yjU88gHob78YvPHNxW4b6w','2023-06-06 12:39:09'),(53,'dummy','admin77@gmail.com','$2y$10$ggLZ6QAPZDiZ3o0SssTVL.iZbDtUr5yNrlfaQFDuRNFXtUKoEZ4Ny','19ce14a989c6ed842d8fac1106e6ad80','eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOjUyLCJleHAiOjE2ODYxMzk0OTN9.S4PRNJyD7UMJp59iIveh1yjU88gHob78YvPHNxW4b6w','2023-06-06 12:39:09'),(54,'test','test@gmail.com','$2y$10$ggLZ6QAPZDiZ3o0SssTVL.iZbDtUr5yNrlfaQFDuRNFXtUKoEZ4Ny',NULL,NULL,NULL);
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
