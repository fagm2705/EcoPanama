/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: ecopanama
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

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
-- Current Database: `ecopanama`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `ecopanama` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `ecopanama`;

--
-- Table structure for table `asistencia`
--

DROP TABLE IF EXISTS `asistencia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `asistencia` (
  `id_asistencia` int(11) NOT NULL AUTO_INCREMENT,
  `id_inscripcion` int(11) NOT NULL,
  `presente` tinyint(1) NOT NULL DEFAULT 0,
  `horas_registradas` decimal(4,1) NOT NULL DEFAULT 0.0,
  PRIMARY KEY (`id_asistencia`),
  UNIQUE KEY `id_inscripcion` (`id_inscripcion`),
  CONSTRAINT `fk_asi_ins` FOREIGN KEY (`id_inscripcion`) REFERENCES `inscripcion` (`id_inscripcion`),
  CONSTRAINT `ck_asi_horas` CHECK (`horas_registradas` >= 0 and `horas_registradas` <= 24)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `asistencia`
--

LOCK TABLES `asistencia` WRITE;
/*!40000 ALTER TABLE `asistencia` DISABLE KEYS */;
INSERT INTO `asistencia` VALUES
(1,1,1,5.0),
(2,2,1,5.0),
(3,3,0,0.0),
(4,4,1,4.0);
/*!40000 ALTER TABLE `asistencia` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auditoria`
--

DROP TABLE IF EXISTS `auditoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `auditoria` (
  `id_auditoria` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) DEFAULT NULL,
  `accion` varchar(60) NOT NULL,
  `detalle` varchar(300) DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_auditoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auditoria`
--

LOCK TABLES `auditoria` WRITE;
/*!40000 ALTER TABLE `auditoria` DISABLE KEYS */;
/*!40000 ALTER TABLE `auditoria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `certificado`
--

DROP TABLE IF EXISTS `certificado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `certificado` (
  `id_certificado` int(11) NOT NULL AUTO_INCREMENT,
  `id_asistencia` int(11) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `fecha_emision` date NOT NULL,
  `horas_acreditadas` decimal(4,1) NOT NULL,
  PRIMARY KEY (`id_certificado`),
  UNIQUE KEY `id_asistencia` (`id_asistencia`),
  UNIQUE KEY `codigo` (`codigo`),
  CONSTRAINT `fk_cer_asi` FOREIGN KEY (`id_asistencia`) REFERENCES `asistencia` (`id_asistencia`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificado`
--

LOCK TABLES `certificado` WRITE;
/*!40000 ALTER TABLE `certificado` DISABLE KEYS */;
INSERT INTO `certificado` VALUES
(1,1,'CERT-2026-0001','2026-10-18',5.0),
(2,2,'CERT-2026-0002','2026-10-18',5.0),
(3,4,'CERT-2026-0003','2026-11-01',4.0);
/*!40000 ALTER TABLE `certificado` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donacion`
--

DROP TABLE IF EXISTS `donacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `donacion` (
  `id_donacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_donante` int(11) NOT NULL,
  `id_moneda` int(11) NOT NULL,
  `id_metodo_pago` int(11) NOT NULL,
  `tipo_donacion` varchar(15) NOT NULL,
  `monto` decimal(14,2) NOT NULL,
  `descripcion` varchar(200) DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` varchar(15) NOT NULL DEFAULT 'REGISTRADA',
  PRIMARY KEY (`id_donacion`),
  KEY `fk_dn_donante` (`id_donante`),
  KEY `fk_dn_moneda` (`id_moneda`),
  KEY `fk_dn_metodo` (`id_metodo_pago`),
  KEY `ix_don_fecha` (`fecha`),
  CONSTRAINT `fk_dn_donante` FOREIGN KEY (`id_donante`) REFERENCES `donante` (`id_donante`),
  CONSTRAINT `fk_dn_metodo` FOREIGN KEY (`id_metodo_pago`) REFERENCES `metodo_pago` (`id_metodo_pago`),
  CONSTRAINT `fk_dn_moneda` FOREIGN KEY (`id_moneda`) REFERENCES `moneda` (`id_moneda`),
  CONSTRAINT `ck_dn_monto` CHECK (`monto` > 0),
  CONSTRAINT `ck_dn_tipo` CHECK (`tipo_donacion` in ('MONETARIA','EN_ESPECIE')),
  CONSTRAINT `ck_dn_estado` CHECK (`estado` in ('REGISTRADA','ANULADA'))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donacion`
--

LOCK TABLES `donacion` WRITE;
/*!40000 ALTER TABLE `donacion` DISABLE KEYS */;
INSERT INTO `donacion` VALUES
(1,1,3,2,'MONETARIA',1500.00,NULL,'2026-10-05 10:00:00','REGISTRADA'),
(2,2,2,1,'MONETARIA',200.00,NULL,'2026-10-20 14:20:00','REGISTRADA'),
(3,2,1,1,'MONETARIA',75.50,NULL,'2026-11-03 09:15:00','REGISTRADA'),
(4,1,3,4,'EN_ESPECIE',300.00,'Plántulas y herramientas','2026-11-08 16:00:00','ANULADA');
/*!40000 ALTER TABLE `donacion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `donante`
--

DROP TABLE IF EXISTS `donante`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `donante` (
  `id_donante` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `tipo_donante` varchar(20) NOT NULL DEFAULT 'PERSONA',
  `pais` varchar(40) NOT NULL,
  PRIMARY KEY (`id_donante`),
  UNIQUE KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `fk_don_usr` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`),
  CONSTRAINT `ck_don_tipo` CHECK (`tipo_donante` in ('PERSONA','ORGANIZACION'))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donante`
--

LOCK TABLES `donante` WRITE;
/*!40000 ALTER TABLE `donante` DISABLE KEYS */;
INSERT INTO `donante` VALUES
(1,7,'ORGANIZACION','Panamá'),
(2,8,'PERSONA','Estados Unidos');
/*!40000 ALTER TABLE `donante` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `idioma`
--

DROP TABLE IF EXISTS `idioma`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `idioma` (
  `id_idioma` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` char(5) NOT NULL,
  `nombre` varchar(40) NOT NULL,
  PRIMARY KEY (`id_idioma`),
  UNIQUE KEY `codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `idioma`
--

LOCK TABLES `idioma` WRITE;
/*!40000 ALTER TABLE `idioma` DISABLE KEYS */;
INSERT INTO `idioma` VALUES
(1,'es','Español'),
(2,'en','English');
/*!40000 ALTER TABLE `idioma` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `incidencia`
--

DROP TABLE IF EXISTS `incidencia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `incidencia` (
  `id_incidencia` int(11) NOT NULL AUTO_INCREMENT,
  `id_jornada` int(11) NOT NULL,
  `descripcion` varchar(300) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `gravedad` varchar(10) NOT NULL,
  PRIMARY KEY (`id_incidencia`),
  KEY `fk_inc_jor` (`id_jornada`),
  CONSTRAINT `fk_inc_jor` FOREIGN KEY (`id_jornada`) REFERENCES `jornada` (`id_jornada`) ON DELETE CASCADE,
  CONSTRAINT `ck_inc_grav` CHECK (`gravedad` in ('BAJA','MEDIA','ALTA'))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `incidencia`
--

LOCK TABLES `incidencia` WRITE;
/*!40000 ALTER TABLE `incidencia` DISABLE KEYS */;
INSERT INTO `incidencia` VALUES
(1,1,'Lluvia fuerte retrasó la siembra 40 minutos.','2026-10-17 09:30:00','BAJA');
/*!40000 ALTER TABLE `incidencia` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inscripcion`
--

DROP TABLE IF EXISTS `inscripcion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `inscripcion` (
  `id_inscripcion` int(11) NOT NULL AUTO_INCREMENT,
  `id_voluntario` int(11) NOT NULL,
  `id_jornada` int(11) NOT NULL,
  `fecha_inscripcion` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` varchar(15) NOT NULL DEFAULT 'CONFIRMADA',
  PRIMARY KEY (`id_inscripcion`),
  KEY `fk_ins_vol` (`id_voluntario`),
  KEY `ix_ins_jornada` (`id_jornada`,`estado`),
  CONSTRAINT `fk_ins_jor` FOREIGN KEY (`id_jornada`) REFERENCES `jornada` (`id_jornada`),
  CONSTRAINT `fk_ins_vol` FOREIGN KEY (`id_voluntario`) REFERENCES `voluntario` (`id_voluntario`),
  CONSTRAINT `ck_ins_estado` CHECK (`estado` in ('CONFIRMADA','CANCELADA'))
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inscripcion`
--

LOCK TABLES `inscripcion` WRITE;
/*!40000 ALTER TABLE `inscripcion` DISABLE KEYS */;
INSERT INTO `inscripcion` VALUES
(1,1,1,'2026-10-01 10:00:00','CONFIRMADA'),
(2,2,1,'2026-10-02 09:30:00','CONFIRMADA'),
(3,3,1,'2026-10-03 15:10:00','CONFIRMADA'),
(4,1,2,'2026-10-15 11:00:00','CONFIRMADA'),
(5,2,2,'2026-10-16 08:45:00','CANCELADA'),
(6,3,4,'2026-11-05 10:00:00','CONFIRMADA');
/*!40000 ALTER TABLE `inscripcion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jornada`
--

DROP TABLE IF EXISTS `jornada`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jornada` (
  `id_jornada` int(11) NOT NULL AUTO_INCREMENT,
  `id_tipo_jornada` int(11) NOT NULL,
  `id_coordinador` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `ubicacion` varchar(150) NOT NULL,
  `recursos` varchar(250) DEFAULT NULL,
  `cupo_maximo` int(11) NOT NULL,
  `estado` varchar(15) NOT NULL DEFAULT 'PUBLICADA',
  PRIMARY KEY (`id_jornada`),
  KEY `fk_jor_tipo` (`id_tipo_jornada`),
  KEY `fk_jor_coord` (`id_coordinador`),
  CONSTRAINT `fk_jor_coord` FOREIGN KEY (`id_coordinador`) REFERENCES `usuario` (`id_usuario`),
  CONSTRAINT `fk_jor_tipo` FOREIGN KEY (`id_tipo_jornada`) REFERENCES `tipo_jornada` (`id_tipo_jornada`),
  CONSTRAINT `ck_jor_cupo` CHECK (`cupo_maximo` > 0),
  CONSTRAINT `ck_jor_horas` CHECK (`hora_fin` > `hora_inicio`),
  CONSTRAINT `ck_jor_estado` CHECK (`estado` in ('PUBLICADA','CERRADA','CANCELADA'))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jornada`
--

LOCK TABLES `jornada` WRITE;
/*!40000 ALTER TABLE `jornada` DISABLE KEYS */;
INSERT INTO `jornada` VALUES
(1,1,2,'Reforestación Cerro Azul','2026-10-17','07:00:00','12:00:00','Cerro Azul, Panamá','200 plántulas, 20 palas',30,'CERRADA'),
(2,2,2,'Reciclaje comunitario San Miguelito','2026-10-31','08:00:00','12:00:00','San Miguelito, Panamá','Bolsas, guantes, balanza',20,'CERRADA'),
(3,1,2,'Reforestación Cuenca del Canal','2026-11-28','07:00:00','13:00:00','Gamboa, Colón','300 plántulas, 25 palas',25,'PUBLICADA'),
(4,2,2,'Jornada de reciclaje Costa del Este','2026-12-05','08:00:00','11:00:00','Costa del Este, Panamá','Contenedores, guantes',2,'PUBLICADA'),
(5,1,2,'Reforestación Cerro Ancón','2026-12-12','07:30:00','12:30:00','Cerro Ancón, Panamá','150 plántulas',40,'PUBLICADA');
/*!40000 ALTER TABLE `jornada` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metodo_pago`
--

DROP TABLE IF EXISTS `metodo_pago`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodo_pago` (
  `id_metodo_pago` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(40) NOT NULL,
  PRIMARY KEY (`id_metodo_pago`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metodo_pago`
--

LOCK TABLES `metodo_pago` WRITE;
/*!40000 ALTER TABLE `metodo_pago` DISABLE KEYS */;
INSERT INTO `metodo_pago` VALUES
(3,'Efectivo'),
(4,'Especie'),
(1,'Tarjeta'),
(2,'Transferencia');
/*!40000 ALTER TABLE `metodo_pago` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `moneda`
--

DROP TABLE IF EXISTS `moneda`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `moneda` (
  `id_moneda` int(11) NOT NULL AUTO_INCREMENT,
  `codigo_iso` char(3) NOT NULL,
  `nombre` varchar(40) NOT NULL,
  `simbolo` varchar(5) NOT NULL,
  PRIMARY KEY (`id_moneda`),
  UNIQUE KEY `codigo_iso` (`codigo_iso`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `moneda`
--

LOCK TABLES `moneda` WRITE;
/*!40000 ALTER TABLE `moneda` DISABLE KEYS */;
INSERT INTO `moneda` VALUES
(1,'USD','Dólar estadounidense','$'),
(2,'EUR','Euro','€'),
(3,'PAB','Balboa panameño','B/.'),
(4,'GBP','Libra esterlina','£');
/*!40000 ALTER TABLE `moneda` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notificacion`
--

DROP TABLE IF EXISTS `notificacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notificacion` (
  `id_notificacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `asunto` varchar(120) NOT NULL,
  `mensaje` varchar(500) NOT NULL,
  `canal` varchar(10) NOT NULL DEFAULT 'SISTEMA',
  `fecha_envio` datetime NOT NULL DEFAULT current_timestamp(),
  `leida` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_notificacion`),
  KEY `fk_not_usr` (`id_usuario`),
  CONSTRAINT `fk_not_usr` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notificacion`
--

LOCK TABLES `notificacion` WRITE;
/*!40000 ALTER TABLE `notificacion` DISABLE KEYS */;
INSERT INTO `notificacion` VALUES
(1,4,'Inscripción confirmada','Su inscripción en Reforestación Cerro Azul fue confirmada.','SISTEMA','2026-11-13 09:38:21',0);
/*!40000 ALTER TABLE `notificacion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recibo`
--

DROP TABLE IF EXISTS `recibo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `recibo` (
  `id_recibo` int(11) NOT NULL AUTO_INCREMENT,
  `id_donacion` int(11) NOT NULL,
  `numero` varchar(20) NOT NULL,
  `fecha_emision` date NOT NULL,
  `monto_total` decimal(14,2) NOT NULL,
  PRIMARY KEY (`id_recibo`),
  UNIQUE KEY `id_donacion` (`id_donacion`),
  UNIQUE KEY `numero` (`numero`),
  CONSTRAINT `fk_rec_don` FOREIGN KEY (`id_donacion`) REFERENCES `donacion` (`id_donacion`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recibo`
--

LOCK TABLES `recibo` WRITE;
/*!40000 ALTER TABLE `recibo` DISABLE KEYS */;
INSERT INTO `recibo` VALUES
(1,1,'REC-2026-0001','2026-10-05',1500.00),
(2,2,'REC-2026-0002','2026-10-20',200.00),
(3,3,'REC-2026-0003','2026-11-03',75.50);
/*!40000 ALTER TABLE `recibo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reporte_impacto`
--

DROP TABLE IF EXISTS `reporte_impacto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reporte_impacto` (
  `id_reporte` int(11) NOT NULL AUTO_INCREMENT,
  `id_resultado` int(11) NOT NULL,
  `fecha_generacion` datetime NOT NULL DEFAULT current_timestamp(),
  `periodo` varchar(20) NOT NULL,
  PRIMARY KEY (`id_reporte`),
  KEY `fk_rep_res` (`id_resultado`),
  CONSTRAINT `fk_rep_res` FOREIGN KEY (`id_resultado`) REFERENCES `resultado_jornada` (`id_resultado`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reporte_impacto`
--

LOCK TABLES `reporte_impacto` WRITE;
/*!40000 ALTER TABLE `reporte_impacto` DISABLE KEYS */;
INSERT INTO `reporte_impacto` VALUES
(1,1,'2026-10-20 09:00:00','2026-10'),
(2,2,'2026-11-02 09:00:00','2026-10');
/*!40000 ALTER TABLE `reporte_impacto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resultado_jornada`
--

DROP TABLE IF EXISTS `resultado_jornada`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `resultado_jornada` (
  `id_resultado` int(11) NOT NULL AUTO_INCREMENT,
  `id_jornada` int(11) NOT NULL,
  `arboles_sembrados` int(11) NOT NULL DEFAULT 0,
  `kg_reciclados` decimal(10,2) NOT NULL DEFAULT 0.00,
  `participantes` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_resultado`),
  UNIQUE KEY `id_jornada` (`id_jornada`),
  CONSTRAINT `fk_res_jor` FOREIGN KEY (`id_jornada`) REFERENCES `jornada` (`id_jornada`),
  CONSTRAINT `ck_res_pos` CHECK (`arboles_sembrados` >= 0 and `kg_reciclados` >= 0 and `participantes` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resultado_jornada`
--

LOCK TABLES `resultado_jornada` WRITE;
/*!40000 ALTER TABLE `resultado_jornada` DISABLE KEYS */;
INSERT INTO `resultado_jornada` VALUES
(1,1,180,0.00,2),
(2,2,0,350.50,1);
/*!40000 ALTER TABLE `resultado_jornada` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol`
--

DROP TABLE IF EXISTS `rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(30) NOT NULL,
  PRIMARY KEY (`id_rol`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol`
--

LOCK TABLES `rol` WRITE;
/*!40000 ALTER TABLE `rol` DISABLE KEYS */;
INSERT INTO `rol` VALUES
(1,'ADMINISTRADOR'),
(5,'COORD_PROYECTOS'),
(4,'COORD_VOLUNTARIADO'),
(3,'DONANTE'),
(2,'VOLUNTARIO');
/*!40000 ALTER TABLE `rol` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipo_cambio`
--

DROP TABLE IF EXISTS `tipo_cambio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipo_cambio` (
  `id_tipo_cambio` int(11) NOT NULL AUTO_INCREMENT,
  `id_moneda` int(11) NOT NULL,
  `tasa_usd` decimal(14,6) NOT NULL COMMENT 'Unidades de USD por 1 unidad de la moneda',
  `fecha` date NOT NULL,
  PRIMARY KEY (`id_tipo_cambio`),
  KEY `fk_tc_moneda` (`id_moneda`),
  CONSTRAINT `fk_tc_moneda` FOREIGN KEY (`id_moneda`) REFERENCES `moneda` (`id_moneda`),
  CONSTRAINT `ck_tc_tasa` CHECK (`tasa_usd` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipo_cambio`
--

LOCK TABLES `tipo_cambio` WRITE;
/*!40000 ALTER TABLE `tipo_cambio` DISABLE KEYS */;
INSERT INTO `tipo_cambio` VALUES
(1,1,1.000000,'2026-11-01'),
(2,2,1.080000,'2026-11-01'),
(3,3,1.000000,'2026-11-01'),
(4,4,1.270000,'2026-11-01');
/*!40000 ALTER TABLE `tipo_cambio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipo_jornada`
--

DROP TABLE IF EXISTS `tipo_jornada`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipo_jornada` (
  `id_tipo_jornada` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(40) NOT NULL,
  PRIMARY KEY (`id_tipo_jornada`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipo_jornada`
--

LOCK TABLES `tipo_jornada` WRITE;
/*!40000 ALTER TABLE `tipo_jornada` DISABLE KEYS */;
INSERT INTO `tipo_jornada` VALUES
(2,'Reciclaje'),
(1,'Reforestación');
/*!40000 ALTER TABLE `tipo_jornada` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `id_rol` int(11) NOT NULL,
  `id_idioma` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `apellido` varchar(60) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `contrasena_hash` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `estado` varchar(15) NOT NULL DEFAULT 'ACTIVO',
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `correo` (`correo`),
  KEY `fk_usr_rol` (`id_rol`),
  KEY `fk_usr_idioma` (`id_idioma`),
  CONSTRAINT `fk_usr_idioma` FOREIGN KEY (`id_idioma`) REFERENCES `idioma` (`id_idioma`),
  CONSTRAINT `fk_usr_rol` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`),
  CONSTRAINT `ck_usr_estado` CHECK (`estado` in ('ACTIVO','INACTIVO'))
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES
(1,1,1,'Ana','Administradora','admin@ecopanama.org','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0001','ACTIVO','2026-11-13 09:38:21'),
(2,5,1,'Carlos','Mendoza','proyectos@ecopanama.org','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0002','ACTIVO','2026-11-13 09:38:21'),
(3,4,1,'Lucía','Ríos','voluntariado@ecopanama.org','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0003','ACTIVO','2026-11-13 09:38:21'),
(4,2,1,'María','Pérez','maria@correo.com','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0004','ACTIVO','2026-11-13 09:38:21'),
(5,2,1,'José','Batista','jose@correo.com','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0005','ACTIVO','2026-11-13 09:38:21'),
(6,2,2,'Emily','Clark','emily@correo.com','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0006','ACTIVO','2026-11-13 09:38:21'),
(7,3,1,'Fundación','Verde S.A.','donante@verde.com','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0007','ACTIVO','2026-11-13 09:38:21'),
(8,3,2,'John','Smith','john@correo.com','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','+1-555-0100','ACTIVO','2026-11-13 09:38:21');
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary table structure for view `v_jornada_cupos`
--

DROP TABLE IF EXISTS `v_jornada_cupos`;
/*!50001 DROP VIEW IF EXISTS `v_jornada_cupos`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8mb4;
/*!50001 CREATE VIEW `v_jornada_cupos` AS SELECT
 1 AS `id_jornada`,
  1 AS `nombre`,
  1 AS `fecha`,
  1 AS `cupo_maximo`,
  1 AS `cupos_disponibles` */;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `voluntario`
--

DROP TABLE IF EXISTS `voluntario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `voluntario` (
  `id_voluntario` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `cedula` varchar(15) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `habilidades` varchar(200) DEFAULT NULL,
  `estado` varchar(15) NOT NULL DEFAULT 'ACTIVO',
  PRIMARY KEY (`id_voluntario`),
  UNIQUE KEY `id_usuario` (`id_usuario`),
  UNIQUE KEY `cedula` (`cedula`),
  CONSTRAINT `fk_vol_usr` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `voluntario`
--

LOCK TABLES `voluntario` WRITE;
/*!40000 ALTER TABLE `voluntario` DISABLE KEYS */;
INSERT INTO `voluntario` VALUES
(1,4,'8-912-2026','1999-03-14','Siembra, logística','ACTIVO'),
(2,5,'7-713-558','1998-07-02','Primeros auxilios','ACTIVO'),
(3,6,'PE-1-2345','2001-11-20','Traducción, fotografía','ACTIVO');
/*!40000 ALTER TABLE `voluntario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'ecopanama'
--

--
-- Current Database: `ecopanama`
--

USE `ecopanama`;

--
-- Final view structure for view `v_jornada_cupos`
--

/*!50001 DROP VIEW IF EXISTS `v_jornada_cupos`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_jornada_cupos` AS select `j`.`id_jornada` AS `id_jornada`,`j`.`nombre` AS `nombre`,`j`.`fecha` AS `fecha`,`j`.`cupo_maximo` AS `cupo_maximo`,`j`.`cupo_maximo` - coalesce(sum(`i`.`estado` = 'CONFIRMADA'),0) AS `cupos_disponibles` from (`jornada` `j` left join `inscripcion` `i` on(`i`.`id_jornada` = `j`.`id_jornada`)) group by `j`.`id_jornada`,`j`.`nombre`,`j`.`fecha`,`j`.`cupo_maximo` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-13  9:38:21
