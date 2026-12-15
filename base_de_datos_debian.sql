-- MySQL dump 10.13  Distrib 8.4.13, for Linux (x86_64)
--
-- Host: localhost    Database: debian
-- ------------------------------------------------------
-- Server version	8.4.13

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
-- Table structure for table `chat_mensajes`
--

DROP TABLE IF EXISTS `chat_mensajes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_mensajes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario` varchar(50) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `session_id` varchar(50) NOT NULL DEFAULT 'default',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_mensajes`
--

LOCK TABLES `chat_mensajes` WRITE;
/*!40000 ALTER TABLE `chat_mensajes` DISABLE KEYS */;
INSERT INTO `chat_mensajes` VALUES (34,'Visitante','buen dia','2026-12-09 03:28:25','sess_ku31cm8e1'),(35,'Admin','buen dia de parte del equipo de reciclatek','2026-12-09 03:29:24','sess_ku31cm8e1'),(36,'Visitante','como anda','2026-12-09 16:26:05','sess_ku31cm8e1'),(37,'Visitante','que hacen hay','2026-12-11 23:28:45','sess_w4sngywl6'),(38,'Admin','reciclamos diferentes materiales, pero nos especializamos en componentes electronicos','2026-12-11 23:29:34','sess_w4sngywl6'),(39,'Visitante','buen dia','2026-12-12 02:40:14','sess_b3t5vfphi'),(40,'Visitante','hola','2026-12-15 02:01:15','sess_b3t5vfphi'),(41,'Visitante','kjhkjhk','2026-12-15 02:28:18','sess_b3t5vfphi'),(42,'Visitante','buenas compran botes','2026-12-15 02:29:23','sess_lxz4dz0yu'),(43,'Admin','simon','2026-12-15 02:35:34','sess_lxz4dz0yu');
/*!40000 ALTER TABLE `chat_mensajes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cotizaciones`
--

DROP TABLE IF EXISTS `cotizaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cotizaciones` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ip` varchar(45) DEFAULT NULL,
  `items` text NOT NULL,
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cotizaciones`
--

LOCK TABLES `cotizaciones` WRITE;
/*!40000 ALTER TABLE `cotizaciones` DISABLE KEYS */;
INSERT INTO `cotizaciones` VALUES (1,'2026-12-15 03:29:44','192.168.100.29','[{\"material\":\"Tarjeta madre\",\"cantidad\":2,\"unidad\":\"kg\",\"precio\":85,\"subtotal\":170},{\"material\":\"Cobre\",\"cantidad\":1.5,\"unidad\":\"kg\",\"precio\":120,\"subtotal\":180}]',350.00);
/*!40000 ALTER TABLE `cotizaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_actividad`
--

DROP TABLE IF EXISTS `log_actividad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `log_actividad` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ip` varchar(45) DEFAULT NULL,
  `host` varchar(255) DEFAULT NULL,
  `metodo` varchar(10) DEFAULT NULL,
  `url` varchar(500) DEFAULT NULL,
  `navegador` text,
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=133 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_actividad`
--

LOCK TABLES `log_actividad` WRITE;
/*!40000 ALTER TABLE `log_actividad` DISABLE KEYS */;
INSERT INTO `log_actividad` VALUES (68,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 03:26:56'),(69,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 03:42:02'),(70,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 03:45:00'),(71,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 03:47:22'),(72,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 03:47:30'),(73,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 03:51:04'),(74,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 03:51:45'),(75,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 04:07:07'),(76,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 04:07:34'),(77,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 04:08:33'),(78,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 04:14:38'),(79,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 04:15:54'),(80,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 04:21:37'),(81,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 04:28:15'),(82,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 16:24:05'),(83,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 16:25:46'),(84,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 16:25:51'),(85,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-09 16:27:55'),(86,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','2026-12-11 20:43:14'),(87,'172.18.0.1','172.18.0.1','GET','/','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-12 01:38:22'),(88,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.19045; es-MX) PowerShell/7.6.11','2026-12-12 02:32:25'),(89,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.19045; es-MX) PowerShell/7.6.11','2026-12-12 02:32:25'),(90,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) @deepseek-ai/dsh-desktop/0.2.2-rc.1 Chrome/152.0.7977.130 Electron/44.7.0 Safari/537.36','2026-12-12 02:33:21'),(91,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) @deepseek-ai/dsh-desktop/0.2.2-rc.1 Chrome/152.0.7977.130 Electron/44.7.0 Safari/537.36','2026-12-12 02:33:57'),(92,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) @deepseek-ai/dsh-desktop/0.2.2-rc.1 Chrome/152.0.7977.130 Electron/44.7.0 Safari/537.36','2026-12-12 02:34:00'),(93,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-12 02:36:08'),(94,'172.18.0.1','172.18.0.1','GET','/','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-12 02:38:56'),(95,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-12 02:39:23'),(96,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-12 02:39:42'),(97,'192.168.100.29','192.168.100.29','GET','/index.php','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-12 02:40:00'),(98,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-12 02:42:14'),(99,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.19045; es-MX) PowerShell/7.6.11','2026-12-12 02:49:06'),(100,'172.18.0.1','172.18.0.1','GET','/','curl/8.14.1','2026-12-12 02:49:34'),(101,'172.18.0.1','172.18.0.1','GET','/','curl/8.14.1','2026-12-12 02:49:36'),(102,'192.168.100.29','192.168.100.29','GET','/','curl/8.13.0','2026-12-12 02:49:53'),(103,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-12 02:51:02'),(104,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-12 03:59:26'),(105,'172.18.0.1','172.18.0.1','GET','/index.php','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-14 17:47:54'),(106,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 01:23:35'),(107,'192.168.100.29','192.168.100.29','GET','/prueba_pdo.php','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 01:27:34'),(108,'192.168.100.29','192.168.100.29','GET','/index.php','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 01:30:41'),(109,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 01:34:46'),(110,'192.168.100.29','192.168.100.29','GET','/index.php','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 01:55:35'),(111,'192.168.100.29','192.168.100.29','GET','/index.php','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 02:01:00'),(112,'192.168.100.29','192.168.100.29','GET','/index.php','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 02:11:24'),(113,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 02:22:51'),(114,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 02:23:14'),(115,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 02:23:43'),(116,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 02:28:55'),(117,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 02:29:00'),(118,'192.168.100.29','192.168.100.29','GET','/~debian/index.php','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 02:37:20'),(119,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.19045; es-MX) PowerShell/7.6.11','2026-12-15 03:12:37'),(120,'192.168.100.29','192.168.100.29','GET','/~debian/index.php','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 03:13:28'),(121,'192.168.100.29','192.168.100.29','GET','/~debian/index.php','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 03:13:41'),(122,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 03:16:18'),(123,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.19045; es-MX) PowerShell/7.6.11','2026-12-15 03:16:25'),(124,'192.168.100.29','192.168.100.29','GET','/','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.19045; es-MX) PowerShell/7.6.11','2026-12-15 03:18:11'),(125,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 03:18:44'),(126,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 03:18:49'),(127,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.19045; es-MX) PowerShell/7.6.11','2026-12-15 03:20:33'),(128,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.19045; es-MX) PowerShell/7.6.11','2026-12-15 03:20:43'),(129,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.19045; es-MX) PowerShell/7.6.11','2026-12-15 03:21:22'),(130,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 03:21:40'),(131,'192.168.100.29','192.168.100.29','GET','/~debian/','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 03:21:43'),(132,'192.168.100.29','192.168.100.29','GET','/~debian/index.php','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36','2026-12-15 03:23:14');
/*!40000 ALTER TABLE `log_actividad` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mensajes_contacto`
--

DROP TABLE IF EXISTS `mensajes_contacto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mensajes_contacto` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensajes_contacto`
--

LOCK TABLES `mensajes_contacto` WRITE;
/*!40000 ALTER TABLE `mensajes_contacto` DISABLE KEYS */;
INSERT INTO `mensajes_contacto` VALUES (1,'nombre falso','falso@gmail.com','esto es una prueba','2026-12-08 02:35:55');
/*!40000 ALTER TABLE `mensajes_contacto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `precios`
--

DROP TABLE IF EXISTS `precios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `precios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `slug` varchar(80) NOT NULL,
  `material` varchar(120) NOT NULL,
  `descripcion` varchar(255) NOT NULL DEFAULT '',
  `categoria` varchar(80) NOT NULL DEFAULT '',
  `precio` decimal(10,2) NOT NULL DEFAULT '0.00',
  `unidad` varchar(20) NOT NULL DEFAULT 'kg',
  `imagen` varchar(255) NOT NULL DEFAULT '',
  `orden` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `precios`
--

LOCK TABLES `precios` WRITE;
/*!40000 ALTER TABLE `precios` DISABLE KEYS */;
INSERT INTO `precios` VALUES (1,'tarjeta-madre','Tarjeta madre','Tarjetas de computadora de escritorio','Electrónica',85.00,'kg','img/componentes/tarjeta-madre.svg',1),(2,'tarjeta-madre-laptop','Tarjeta madre laptop','Tarjetas de laptop','Electrónica',75.00,'kg','img/componentes/tarjeta-madre-laptop.svg',2),(3,'procesadores','Procesadores','CPU de computadora','Electrónica',120.00,'kg','img/componentes/procesadores.svg',3),(4,'ram','Memoria RAM','Módulos de memoria','Electrónica',35.00,'pieza','img/componentes/ram.svg',4),(5,'discos-duros','Discos duros','HDD / SSD','Electrónica',18.00,'pieza','img/componentes/discos-duros.svg',5),(6,'cobre','Cobre','Cable y lámina de cobre limpio','Metales',120.00,'kg','img/componentes/cobre.svg',6),(7,'bronce','Bronce','Piezas de bronce','Metales',90.00,'kg','img/componentes/bronce.svg',7),(8,'aluminio','Aluminio','Perfiles, lámina y disipadores','Metales',28.00,'kg','img/componentes/aluminio.svg',8),(9,'pet','PET','Botellas de plástico','Plásticos',8.00,'kg','img/componentes/pet.svg',9),(10,'hdpe','HDPE','Plástico rígido','Plásticos',10.00,'kg','img/componentes/hdpe.svg',10),(11,'baterias','Baterías','Baterías de equipos electrónicos','Residuos',15.00,'kg','img/componentes/baterias.svg',11),(12,'fuentes-poder','Fuentes de poder','Fuentes de computadora','Residuos',12.00,'pieza','img/componentes/fuentes-poder.svg',12);
/*!40000 ALTER TABLE `precios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-15  3:30:05
