-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: practica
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
-- Current Database: `practica`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `practica` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `practica`;

--
-- Table structure for table `alumnos`
--

DROP TABLE IF EXISTS `alumnos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `alumnos` (
  `id_alumno` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `primerApellido` varchar(50) NOT NULL,
  `segundoApellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id_alumno`),
  UNIQUE KEY `UNIQ_5EC5A6ABE7927C74` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alumnos`
--

LOCK TABLES `alumnos` WRITE;
/*!40000 ALTER TABLE `alumnos` DISABLE KEYS */;
INSERT INTO `alumnos` VALUES (1,'Alumno','Alumnez','Alumnez','alumno@gmail.com','+34123456789','Calle Alumnado','','$2y$10$nGKFvH6JyBmuhspoJ1gG8e80U3mboLx6XUF36NNlas2QwlYFotB9O'),(3,'Pedro','Bordell','Bordell','alumno2@gmail.com','+34626106300','','','$2y$10$nGKFvH6JyBmuhspoJ1gG8e80U3mboLx6XUF36NNlas2QwlYFotB9O');
/*!40000 ALTER TABLE `alumnos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bonos`
--

DROP TABLE IF EXISTS `bonos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bonos` (
  `id_bono` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `num_practicas` int(11) NOT NULL,
  `precio` double NOT NULL,
  `descripcion` longtext NOT NULL,
  `activo` tinyint(4) NOT NULL,
  PRIMARY KEY (`id_bono`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bonos`
--

LOCK TABLES `bonos` WRITE;
/*!40000 ALTER TABLE `bonos` DISABLE KEYS */;
INSERT INTO `bonos` VALUES (1,'Práctica individual',1,20,'Una única práctica',1),(2,'Bono 5 prácticas',5,90,'Bono de 5 prácticas (más vendido)',1),(3,'Bono 10 prácticas',10,170,'Bono de 10 prácticas',1),(4,'Bono 25 prácticas',25,350,'Bono de 25 prácticas (recomendado)',1);
/*!40000 ALTER TABLE `bonos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coches`
--

DROP TABLE IF EXISTS `coches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coches` (
  `id_coche` int(11) NOT NULL AUTO_INCREMENT,
  `matricula` varchar(10) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `modelo` varchar(50) NOT NULL,
  `color` varchar(30) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `activo` tinyint(4) NOT NULL,
  PRIMARY KEY (`id_coche`),
  UNIQUE KEY `UNIQ_9A1141DA15DF1885` (`matricula`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coches`
--

LOCK TABLES `coches` WRITE;
/*!40000 ALTER TABLE `coches` DISABLE KEYS */;
INSERT INTO `coches` VALUES (1,'1110AAA','Dacia','Sandero','Blanco','img/6a04c051af932.png',1),(2,'1111AAA','Peugeot','208','Blanco','img/6a04c0727de83.png',1),(3,'1112AAA','Seat','Arona','Azul','img/6a04c08ea919d.png',1),(4,'1114AAA','Seat','Ibiza','Rojo','img/6a04c0ae0f7f0.png',1),(5,'1115AAA','Toyota','CHR','Rojo','img/6a04c0c3a572d.png',1),(6,'1116AAA','Toyota','Corolla','Gris','img/6a04c0d44176e.png',1),(7,'3333AAA','Ford','Fiestas','Blanco','img/6a1478f374c3b.jpeg',0),(8,'3334AAA','Ford','Fiesta','Blanco','img/6a147924111b3.jpeg',0);
/*!40000 ALTER TABLE `coches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `compras_bonos`
--

DROP TABLE IF EXISTS `compras_bonos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `compras_bonos` (
  `id_compra` int(11) NOT NULL AUTO_INCREMENT,
  `fecha_compra` datetime NOT NULL,
  `practicas_restantes` int(11) NOT NULL,
  `comprado` tinyint(4) NOT NULL,
  `id_alumno` int(11) DEFAULT NULL,
  `id_bono` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_compra`),
  KEY `IDX_80591492320260C0` (`id_alumno`),
  KEY `IDX_805914925EB34A6B` (`id_bono`),
  CONSTRAINT `FK_80591492320260C0` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id_alumno`),
  CONSTRAINT `FK_805914925EB34A6B` FOREIGN KEY (`id_bono`) REFERENCES `bonos` (`id_bono`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `compras_bonos`
--

LOCK TABLES `compras_bonos` WRITE;
/*!40000 ALTER TABLE `compras_bonos` DISABLE KEYS */;
INSERT INTO `compras_bonos` VALUES (1,'2026-05-13 20:12:02',0,1,1,1),(2,'2026-05-13 20:12:02',0,1,1,1),(5,'2026-05-25 11:52:55',0,1,1,1),(6,'2026-05-25 11:52:55',0,1,1,1),(8,'2026-05-25 18:18:08',0,1,3,1),(9,'2026-05-25 18:18:08',0,1,3,2),(10,'2026-05-26 10:40:54',0,1,1,1);
/*!40000 ALTER TABLE `compras_bonos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctrine_migration_versions`
--

DROP TABLE IF EXISTS `doctrine_migration_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int(11) DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctrine_migration_versions`
--

LOCK TABLES `doctrine_migration_versions` WRITE;
/*!40000 ALTER TABLE `doctrine_migration_versions` DISABLE KEYS */;
INSERT INTO `doctrine_migration_versions` VALUES ('DoctrineMigrations\\Version20260527161047','2026-05-27 18:16:25',188);
/*!40000 ALTER TABLE `doctrine_migration_versions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `duenos`
--

DROP TABLE IF EXISTS `duenos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `duenos` (
  `id_dueno` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `primerApellido` varchar(50) NOT NULL,
  `segundoApellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id_dueno`),
  UNIQUE KEY `UNIQ_764D35A5E7927C74` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `duenos`
--

LOCK TABLES `duenos` WRITE;
/*!40000 ALTER TABLE `duenos` DISABLE KEYS */;
INSERT INTO `duenos` VALUES (1,'Dueno','Duenez','Duenez','dueno@gmail.com','+34123456789','$2y$10$GflE85qEWwh7k2i2474vGuG2PQlhuS4lkpRJVOJeSY4ch441nIlwa');
/*!40000 ALTER TABLE `duenos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `informes`
--

DROP TABLE IF EXISTS `informes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `informes` (
  `id_informe` int(11) NOT NULL AUTO_INCREMENT,
  `valoracion` double NOT NULL,
  `comentarios` longtext NOT NULL,
  `foto` varchar(255) NOT NULL,
  `id_practica` int(11) NOT NULL,
  PRIMARY KEY (`id_informe`),
  UNIQUE KEY `UNIQ_E47FD09A285A1CC2` (`id_practica`),
  CONSTRAINT `FK_E47FD09A285A1CC2` FOREIGN KEY (`id_practica`) REFERENCES `practicas` (`id_practica`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `informes`
--

LOCK TABLES `informes` WRITE;
/*!40000 ALTER TABLE `informes` DISABLE KEYS */;
INSERT INTO `informes` VALUES (1,3,'Por poco nos matamos.','',1);
/*!40000 ALTER TABLE `informes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messenger_messages`
--

DROP TABLE IF EXISTS `messenger_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `messenger_messages` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `body` longtext NOT NULL,
  `headers` longtext NOT NULL,
  `queue_name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL,
  `available_at` datetime NOT NULL,
  `delivered_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750` (`queue_name`,`available_at`,`delivered_at`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messenger_messages`
--

LOCK TABLES `messenger_messages` WRITE;
/*!40000 ALTER TABLE `messenger_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messenger_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `practicas`
--

DROP TABLE IF EXISTS `practicas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `practicas` (
  `id_practica` int(11) NOT NULL AUTO_INCREMENT,
  `dia` date NOT NULL,
  `hora` time NOT NULL,
  `id_alumno` int(11) DEFAULT NULL,
  `id_profesor` int(11) DEFAULT NULL,
  `id_coche` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_practica`),
  KEY `IDX_EE798AAC320260C0` (`id_alumno`),
  KEY `IDX_EE798AACBAFEA4C` (`id_profesor`),
  KEY `IDX_EE798AAC4F1D5DE4` (`id_coche`),
  CONSTRAINT `FK_EE798AAC320260C0` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id_alumno`),
  CONSTRAINT `FK_EE798AAC4F1D5DE4` FOREIGN KEY (`id_coche`) REFERENCES `coches` (`id_coche`),
  CONSTRAINT `FK_EE798AACBAFEA4C` FOREIGN KEY (`id_profesor`) REFERENCES `profesores` (`id_profesor`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `practicas`
--

LOCK TABLES `practicas` WRITE;
/*!40000 ALTER TABLE `practicas` DISABLE KEYS */;
INSERT INTO `practicas` VALUES (1,'2026-05-13','12:00:00',1,1,1),(2,'2026-05-13','13:00:00',1,1,6),(3,'2026-05-18','10:00:00',1,1,1),(4,'2026-05-18','12:00:00',1,NULL,NULL),(5,'2026-05-25','18:00:00',3,1,1),(6,'2026-05-25','19:00:00',3,1,1),(7,'2026-05-25','12:00:00',1,1,6);
/*!40000 ALTER TABLE `practicas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `preguntas`
--

DROP TABLE IF EXISTS `preguntas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `preguntas` (
  `id_pregunta` int(11) NOT NULL AUTO_INCREMENT,
  `enunciado` longtext NOT NULL,
  `opcion_a` varchar(255) NOT NULL,
  `opcion_b` varchar(255) NOT NULL,
  `opcion_c` varchar(255) NOT NULL,
  `opcion_d` varchar(255) NOT NULL,
  `respuesta_correcta` varchar(1) NOT NULL,
  PRIMARY KEY (`id_pregunta`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `preguntas`
--

LOCK TABLES `preguntas` WRITE;
/*!40000 ALTER TABLE `preguntas` DISABLE KEYS */;
INSERT INTO `preguntas` VALUES (1,'¿Qué significa una línea continua longitudinal en el centro de la calzada?','Que puedes adelantar con precaución','Que no debes traspasarla ni circular sobre ella','Que existe un carril reservado para autobuses','Que la vía es de sentido único','B'),(2,'¿Cuál es la velocidad máxima a la que puede circular un turismo por autopista o autovía?','100 km/h','110 km/h','120 km/h','140 km/h','C'),(3,'¿Cuándo es obligatorio el uso del cinturón de seguridad?','Solo al circular por ciudad','Solo al circular por carretera','Siempre, para todos los ocupantes del vehículo','Solo para el conductor','C'),(4,'Al acercarte a un paso de peatones sin semáforo, ¿qué debes hacer?','Acelerar para pasar antes','Reducir la velocidad y ceder el paso a los peatones','Tocar el claxon para avisar','Mantener la velocidad','B'),(5,'Una señal de tráfico triangular con el borde rojo indica principalmente:','Una prohibición','Una obligación','Un peligro o advertencia','Una simple indicación','C'),(6,'¿Cuál es la tasa máxima de alcohol en sangre permitida para un conductor con más de dos años de carnet?','0,3 g/l','0,5 g/l','0,8 g/l','0,25 g/l','B'),(7,'De noche, por una carretera sin iluminación y sin otros vehículos cerca, ¿qué luz es la más adecuada?','Luz de posición','Luz de cruce (cortas)','Luz de carretera (largas)','Luces antiniebla traseras','C'),(8,'¿Qué significa un semáforo en ámbar (amarillo) fijo?','Acelera para cruzar cuanto antes','Detente, salvo que ya no puedas hacerlo con seguridad','Continúa sin reducir la velocidad','Indica obligación de girar a la derecha','B'),(9,'En una glorieta (rotonda), ¿quién tiene preferencia de paso?','El vehículo que va a entrar en ella','El vehículo que ya circula por dentro de la glorieta','Siempre el que viene por la derecha','El vehículo de mayor tamaño','B'),(10,'En un viaje largo, ¿cada cuánto tiempo es recomendable parar a descansar?','Cada 30 minutos','Cada 2 horas aproximadamente','Cada 6 horas','No es necesario descansar','B');
/*!40000 ALTER TABLE `preguntas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profesores`
--

DROP TABLE IF EXISTS `profesores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profesores` (
  `id_profesor` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `primerApellido` varchar(50) NOT NULL,
  `segundoApellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `activo` tinyint(4) NOT NULL,
  PRIMARY KEY (`id_profesor`),
  UNIQUE KEY `UNIQ_29C62D8CE7927C74` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profesores`
--

LOCK TABLES `profesores` WRITE;
/*!40000 ALTER TABLE `profesores` DISABLE KEYS */;
INSERT INTO `profesores` VALUES (1,'Profesor','Profesorez','Profesorez','profesor@gmail.com','+34123456789','$2y$10$RtKOHYIb59KtDc2UXT4izuh2nqECZGDts7RCtDTWiaLda1OYGCXdi',1),(2,'Marta','Gómez','Ruiz','profesor2@gmail.com','+34626106300','$2y$10$RtKOHYIb59KtDc2UXT4izuh2nqECZGDts7RCtDTWiaLda1OYGCXdi',0),(3,'Pedro','Sanz','Bordell','profesor3@gmail.com','+34626106300','$2y$10$RtKOHYIb59KtDc2UXT4izuh2nqECZGDts7RCtDTWiaLda1OYGCXdi',0);
/*!40000 ALTER TABLE `profesores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resultados_examenes`
--

DROP TABLE IF EXISTS `resultados_examenes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `resultados_examenes` (
  `id_resultado` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` datetime NOT NULL,
  `aciertos` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `nota` double NOT NULL,
  `id_alumno` int(11) NOT NULL,
  PRIMARY KEY (`id_resultado`),
  KEY `IDX_42636B3F320260C0` (`id_alumno`),
  CONSTRAINT `FK_42636B3F320260C0` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id_alumno`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resultados_examenes`
--

LOCK TABLES `resultados_examenes` WRITE;
/*!40000 ALTER TABLE `resultados_examenes` DISABLE KEYS */;
/*!40000 ALTER TABLE `resultados_examenes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tarjetas`
--

DROP TABLE IF EXISTS `tarjetas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tarjetas` (
  `id_tarjeta` int(11) NOT NULL AUTO_INCREMENT,
  `numero_tarjeta` varchar(255) NOT NULL,
  `caducidad` varchar(255) NOT NULL,
  `cvv` varchar(255) NOT NULL,
  `saldo` decimal(10,2) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `activa` tinyint(4) NOT NULL,
  PRIMARY KEY (`id_tarjeta`),
  KEY `IDX_1F7B79A9320260C0` (`id_alumno`),
  CONSTRAINT `FK_1F7B79A9320260C0` FOREIGN KEY (`id_alumno`) REFERENCES `alumnos` (`id_alumno`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tarjetas`
--

LOCK TABLES `tarjetas` WRITE;
/*!40000 ALTER TABLE `tarjetas` DISABLE KEYS */;
INSERT INTO `tarjetas` VALUES (1,'DasixSBWx28iz/+cQQwGmHgx2S+GGPqoailH4kb28wKkGzRHNOQN5a6Tee5SqA2v','kM6SQWIbNx+SOlHo2b+Cuj551EMMk6TDNxQS4k4eqJE=','CaplCNvu/Sf5riyq76oW+zVw5U8u/jvT5qjpyLs6HIY=',180.00,1,1),(2,'4yQ7TtOV8k+aluOjcWf+NMedYGXymzDUZXM0QR5EYw+TfaCufKSQdVLdVtQIFTRk','Kegy+j1MgtgSoWKWIJ/gjvx5BlP42w3y0Zn07cMpZ58=','SGfQdNmVXhOVX66wEfDgvc3uNdIv+7HvwsoLWAcf2Gk=',1160.00,1,0),(3,'wC2tngPXcD4crzq0Nony49dA+gooQfdDNM/93P12Hot703o+fbYh1DmtdZvKhPe5','KqwlPuRRH1t4uYcV91qF3g4fQHMFLF5cwnRbmLQUDag=','3s4zCoN1WkYfX7J7fv4anycwfmK5YnqptVkQn2F3QUo=',1890.00,3,1),(4,'OVzR9CgeKSgR3GScrUjcCU2mTqeapPwR+xFUmW+0+NScQaq0g/uRkm6firHSJNQx','3FQYNQKqPFF4vI32Ooc2Q4i2AvcdKTWhZpmWnEpdBx0=','VveiPT8Mn9oHirjrdYVEZSBwAwEsBbm2FVOqnks88fA=',1001.05,1,1);
/*!40000 ALTER TABLE `tarjetas` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-05  8:21:57
