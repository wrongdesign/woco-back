-- MySQL dump 10.13  Distrib 8.0.36, for Linux (x86_64)
--
-- Host: localhost    Database: woco
-- ------------------------------------------------------
-- Server version	8.4.6

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` mediumtext,
  `last_name` mediumtext,
  `email` mediumtext,
  `phone` mediumtext,
  `role` mediumtext,
  `departments` json DEFAULT NULL,
  `pwd` longtext,
  `status` varchar(45) DEFAULT 'active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Artyom','Nazyuta','test@test.by','+375298394649','admin','[\"1\", \"2\"]','f2d022fcc7b7e364de0624535bc2ccf4b1fe8f37be0c13e0ccaadb7c8798f981','active'),(2,'Kimsonentre','Tensor','tal@tal.su','+375259387744','executor','[\"3\", \"4\"]','dc9cfedf008a653d7e7fd074bd258f32b745d3902de5c7ef87cd5d229a6b4622','active'),(3,'Tim','Sally','sal@tall.ru','+375253334455','support','[\"3\", \"4\"]','017b3a423197e571435ae69df998f2007c80b33f22fe56102686d453313269bb','block'),(4,'Rim','Gasly','gas@ly.lt','+375298889977','admin','[\"1\", \"4\"]','6f7ca2f9441cd177894d1d5febf985a81c3396e8a4dda30d29f4ddc2fa989975','active'),(5,'Korty','Tash','tash@usa.com','+375298343322','admin','[\"1\", \"3\"]','c91f38db6ade836017785599d39c4d1214f53b8abd90e9cd6d3610c1dc3e6cb4','active'),(6,'Marty','Garlic','gar@tr.lt','+375442223344','admin','[\"1\", \"2\"]','350a04d6d482ffd75a42359a3d01c7f8d355ac1458db047d7552c4f15560cb05','block'),(7,'Lotus','Car','car@lotus.com','+375446667755','admin','[\"1\", \"2\"]','8dfec2b90b1c84779f1cdfacb79d836d912ce91321a75064aba259f6c30fce14','active'),(8,'testing','creation','tetete@tetete.er','+375298394649','executor','[\"1\"]',NULL,'active'),(9,'Testing','Testing','test2@test.by','+375298834444','executor','[\"1\", \"2\", \"3\"]',NULL,'active');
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

-- Dump completed on 2025-12-20  3:39:22
