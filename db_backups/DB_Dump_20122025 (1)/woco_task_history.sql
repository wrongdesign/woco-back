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
-- Table structure for table `task_history`
--

DROP TABLE IF EXISTS `task_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `task_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `task_id` varchar(36) NOT NULL,
  `title` mediumtext,
  `operation` longtext NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_history`
--

LOCK TABLES `task_history` WRITE;
/*!40000 ALTER TABLE `task_history` DISABLE KEYS */;
INSERT INTO `task_history` VALUES (1,'11','Создание задачи','Artyom Nazyuta создал задачу №11 - 123','2025-12-19 02:36:22'),(2,'11','Редактирование задачи','Задача успешно отредактирована','2025-12-19 02:50:35'),(3,'11','Редактирование задачи','Задача успешно отредактирована','2025-12-19 02:51:15'),(4,'12','Создание задачи','Artyom Nazyuta создал задачу №12 - testing','2025-12-19 03:31:43'),(5,'12','Редактирование задачи','Задача успешно отредактирована','2025-12-19 03:31:58'),(6,'13','Создание задачи','Artyom Nazyuta создал задачу №13 - Test','2025-12-19 03:33:21'),(7,'13','Редактирование задачи','Задача успешно отредактирована','2025-12-19 03:33:33'),(8,'12','Редактирование задачи','Задача закрывается','2025-12-19 22:20:12'),(9,'12','Редактирование задачи','Задача закрывается','2025-12-19 22:20:27'),(10,'12','Редактирование задачи','Задача закрывается','2025-12-19 22:20:37'),(11,'12','Редактирование задачи','Задача закрывается','2025-12-19 22:25:07'),(12,'12','Редактирование задачи','Задача закрывается','2025-12-19 22:25:42'),(13,'12','Редактирование задачи','Задача закрывается','2025-12-19 22:26:33'),(14,'12','Редактирование задачи','Задача возвращается в работу','2025-12-19 22:42:26'),(15,'12','Редактирование задачи','Задача закрывается','2025-12-19 22:42:39'),(16,'12','Редактирование задачи','Задача возвращается в работу','2025-12-19 22:43:41'),(17,'13','Редактирование задачи','Задача успешно отредактирована','2025-12-20 00:55:33'),(18,'12','Добавление трудозатрат','Пользователь - Artyom Nazyuta. Трудозатрата - 23 часов 2 минут.Действия - 2','2025-12-20 01:20:42'),(19,'12','Редактирование задачи','Задача закрывается','2025-12-20 02:43:53'),(20,'12','Редактирование задачи','Задача возвращается в работу','2025-12-20 02:44:04'),(21,'12','Редактирование задачи','Задача успешно отредактирована','2025-12-20 03:02:15'),(22,'12','Редактирование задачи','Задача закрывается','2025-12-20 03:05:50'),(23,'12','Редактирование задачи','Задача возвращается в работу','2025-12-20 03:06:17'),(24,'12','Редактирование задачи','Задача успешно отредактирована','2025-12-20 03:06:23'),(25,'12','Редактирование задачи','Задача закрывается','2025-12-20 03:06:26');
/*!40000 ALTER TABLE `task_history` ENABLE KEYS */;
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
