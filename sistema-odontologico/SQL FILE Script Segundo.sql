-- MySQL dump 10.13  Distrib 8.0.44, for Win64 (x86_64)
--
-- Host: localhost    Database: sistema_odontologico
-- ------------------------------------------------------
-- Server version	8.0.44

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
-- Table structure for table `archivos`
--

DROP TABLE IF EXISTS `archivos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `archivos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `paciente_id` bigint unsigned NOT NULL,
  `consulta_id` bigint unsigned DEFAULT NULL,
  `tipo_archivo_id` bigint unsigned NOT NULL,
  `nombre_original` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ruta_archivo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tamano_kb` int DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `subido_por` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_archivos_cliente` (`cliente_id`),
  KEY `fk_archivos_tipo_archivo` (`tipo_archivo_id`),
  KEY `fk_archivos_subido_por` (`subido_por`),
  KEY `idx_archivos_paciente_id` (`paciente_id`),
  KEY `idx_archivos_consulta_id` (`consulta_id`),
  CONSTRAINT `fk_archivos_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_archivos_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_archivos_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_archivos_subido_por` FOREIGN KEY (`subido_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_archivos_tipo_archivo` FOREIGN KEY (`tipo_archivo_id`) REFERENCES `tipos_archivo` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `archivos`
--

LOCK TABLES `archivos` WRITE;
/*!40000 ALTER TABLE `archivos` DISABLE KEYS */;
/*!40000 ALTER TABLE `archivos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auditoria_logs`
--

DROP TABLE IF EXISTS `auditoria_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auditoria_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `usuario_id` bigint unsigned DEFAULT NULL,
  `modulo` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tabla_afectada` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registro_id` bigint unsigned DEFAULT NULL,
  `accion` enum('crear','editar','eliminar','login','anular') COLLATE utf8mb4_unicode_ci NOT NULL,
  `valores_anteriores` json DEFAULT NULL,
  `valores_nuevos` json DEFAULT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_auditoria_logs_cliente_id` (`cliente_id`),
  KEY `idx_auditoria_logs_usuario_id` (`usuario_id`),
  KEY `idx_auditoria_logs_modulo` (`modulo`),
  CONSTRAINT `fk_auditoria_logs_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_auditoria_logs_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auditoria_logs`
--

LOCK TABLES `auditoria_logs` WRITE;
/*!40000 ALTER TABLE `auditoria_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `auditoria_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cajas_sucursal`
--

DROP TABLE IF EXISTS `cajas_sucursal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cajas_sucursal` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `sucursal_id` bigint unsigned NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cajas_sucursal_nombre` (`sucursal_id`,`nombre`),
  KEY `fk_cajas_sucursal_cliente` (`cliente_id`),
  CONSTRAINT `fk_cajas_sucursal_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cajas_sucursal_sucursal` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cajas_sucursal`
--

LOCK TABLES `cajas_sucursal` WRITE;
/*!40000 ALTER TABLE `cajas_sucursal` DISABLE KEYS */;
/*!40000 ALTER TABLE `cajas_sucursal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias_insumo`
--

DROP TABLE IF EXISTS `categorias_insumo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias_insumo` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categorias_insumo_cliente_nombre` (`cliente_id`,`nombre`),
  KEY `idx_categorias_insumo_cliente_id` (`cliente_id`),
  CONSTRAINT `fk_categorias_insumo_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias_insumo`
--

LOCK TABLES `categorias_insumo` WRITE;
/*!40000 ALTER TABLE `categorias_insumo` DISABLE KEYS */;
/*!40000 ALTER TABLE `categorias_insumo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `citas`
--

DROP TABLE IF EXISTS `citas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `citas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `sucursal_id` bigint unsigned NOT NULL,
  `paciente_id` bigint unsigned NOT NULL,
  `doctor_id` bigint unsigned DEFAULT NULL,
  `especialidad_id` bigint unsigned DEFAULT NULL,
  `estado_cita_id` bigint unsigned NOT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `motivo` text COLLATE utf8mb4_unicode_ci,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `recordatorio_enviado` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_citas_especialidad` (`especialidad_id`),
  KEY `fk_citas_estado_cita` (`estado_cita_id`),
  KEY `fk_citas_created_by` (`created_by`),
  KEY `fk_citas_updated_by` (`updated_by`),
  KEY `idx_citas_cliente_id` (`cliente_id`),
  KEY `idx_citas_sucursal_id` (`sucursal_id`),
  KEY `idx_citas_paciente_id` (`paciente_id`),
  KEY `idx_citas_doctor_id` (`doctor_id`),
  KEY `idx_citas_fecha` (`fecha`),
  CONSTRAINT `fk_citas_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_citas_created_by` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_citas_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_citas_especialidad` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_citas_estado_cita` FOREIGN KEY (`estado_cita_id`) REFERENCES `estados_cita` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_citas_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_citas_sucursal` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_citas_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `citas`
--

LOCK TABLES `citas` WRITE;
/*!40000 ALTER TABLE `citas` DISABLE KEYS */;
/*!40000 ALTER TABLE `citas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clientes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_comercial` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `razon_social` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nit` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ciudad` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pais` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('activo','inactivo','suspendido') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_clientes_codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clientes`
--

LOCK TABLES `clientes` WRITE;
/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `configuraciones_cliente`
--

DROP TABLE IF EXISTS `configuraciones_cliente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `configuraciones_cliente` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `moneda` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BOB',
  `simbolo_moneda` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Bs',
  `formato_fecha` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'd/m/Y',
  `formato_hora` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'H:i',
  `zona_horaria` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'America/La_Paz',
  `tema` enum('light','dark') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light',
  `nomenclatura_dental` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'FDI',
  `filas_por_pagina` int NOT NULL DEFAULT '10',
  `duracion_cita_default` int NOT NULL DEFAULT '30',
  `recordatorios_activos` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_configuraciones_cliente_cliente_id` (`cliente_id`),
  CONSTRAINT `fk_configuraciones_cliente_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configuraciones_cliente`
--

LOCK TABLES `configuraciones_cliente` WRITE;
/*!40000 ALTER TABLE `configuraciones_cliente` DISABLE KEYS */;
/*!40000 ALTER TABLE `configuraciones_cliente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `configuraciones_sucursal`
--

DROP TABLE IF EXISTS `configuraciones_sucursal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `configuraciones_sucursal` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sucursal_id` bigint unsigned NOT NULL,
  `hora_apertura` time DEFAULT NULL,
  `hora_cierre` time DEFAULT NULL,
  `intervalo_citas_min` int NOT NULL DEFAULT '30',
  `direccion_impresion` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono_impresion` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_configuraciones_sucursal_sucursal_id` (`sucursal_id`),
  CONSTRAINT `fk_configuraciones_sucursal_sucursal` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configuraciones_sucursal`
--

LOCK TABLES `configuraciones_sucursal` WRITE;
/*!40000 ALTER TABLE `configuraciones_sucursal` DISABLE KEYS */;
/*!40000 ALTER TABLE `configuraciones_sucursal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `consentimientos`
--

DROP TABLE IF EXISTS `consentimientos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `consentimientos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `paciente_id` bigint unsigned NOT NULL,
  `consulta_id` bigint unsigned DEFAULT NULL,
  `titulo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `fecha` date NOT NULL,
  `archivo_id` bigint unsigned DEFAULT NULL,
  `firmado` tinyint(1) NOT NULL DEFAULT '0',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_consentimientos_cliente` (`cliente_id`),
  KEY `fk_consentimientos_consulta` (`consulta_id`),
  KEY `fk_consentimientos_archivo` (`archivo_id`),
  KEY `fk_consentimientos_created_by` (`created_by`),
  KEY `idx_consentimientos_paciente_id` (`paciente_id`),
  CONSTRAINT `fk_consentimientos_archivo` FOREIGN KEY (`archivo_id`) REFERENCES `archivos` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_consentimientos_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_consentimientos_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_consentimientos_created_by` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_consentimientos_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consentimientos`
--

LOCK TABLES `consentimientos` WRITE;
/*!40000 ALTER TABLE `consentimientos` DISABLE KEYS */;
/*!40000 ALTER TABLE `consentimientos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `consulta_alteraciones_periodontales`
--

DROP TABLE IF EXISTS `consulta_alteraciones_periodontales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `consulta_alteraciones_periodontales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `consulta_id` bigint unsigned NOT NULL,
  `tipo` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `presente` tinyint(1) NOT NULL DEFAULT '0',
  `numero_diente` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_consulta_alteraciones_periodontales_consulta_id` (`consulta_id`),
  CONSTRAINT `fk_consulta_alteraciones_periodontales_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consulta_alteraciones_periodontales`
--

LOCK TABLES `consulta_alteraciones_periodontales` WRITE;
/*!40000 ALTER TABLE `consulta_alteraciones_periodontales` DISABLE KEYS */;
/*!40000 ALTER TABLE `consulta_alteraciones_periodontales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `consulta_alteraciones_pulpares`
--

DROP TABLE IF EXISTS `consulta_alteraciones_pulpares`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `consulta_alteraciones_pulpares` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `consulta_id` bigint unsigned NOT NULL,
  `pieza_dental_id` bigint unsigned NOT NULL,
  `signos_sintomas` text COLLATE utf8mb4_unicode_ci,
  `impresion_diagnostica` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_consulta_alteraciones_pulpares_pieza` (`pieza_dental_id`),
  KEY `idx_consulta_alteraciones_pulpares_consulta_id` (`consulta_id`),
  CONSTRAINT `fk_consulta_alteraciones_pulpares_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_consulta_alteraciones_pulpares_pieza` FOREIGN KEY (`pieza_dental_id`) REFERENCES `piezas_dentales` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consulta_alteraciones_pulpares`
--

LOCK TABLES `consulta_alteraciones_pulpares` WRITE;
/*!40000 ALTER TABLE `consulta_alteraciones_pulpares` DISABLE KEYS */;
/*!40000 ALTER TABLE `consulta_alteraciones_pulpares` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `consulta_examen_estomatologico`
--

DROP TABLE IF EXISTS `consulta_examen_estomatologico`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `consulta_examen_estomatologico` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `consulta_id` bigint unsigned NOT NULL,
  `estructura` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `normal` tinyint(1) NOT NULL DEFAULT '1',
  `signos_sintomas` text COLLATE utf8mb4_unicode_ci,
  `hallazgos_clinicos` text COLLATE utf8mb4_unicode_ci,
  `hallazgo_presente` tinyint(1) NOT NULL DEFAULT '0',
  `numero_diente` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_consulta_examen_estomatologico_consulta_id` (`consulta_id`),
  CONSTRAINT `fk_consulta_examen_estomatologico_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consulta_examen_estomatologico`
--

LOCK TABLES `consulta_examen_estomatologico` WRITE;
/*!40000 ALTER TABLE `consulta_examen_estomatologico` DISABLE KEYS */;
/*!40000 ALTER TABLE `consulta_examen_estomatologico` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `consulta_otros_hallazgos`
--

DROP TABLE IF EXISTS `consulta_otros_hallazgos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `consulta_otros_hallazgos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `consulta_id` bigint unsigned NOT NULL,
  `hallazgo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('bueno','malo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_consulta_otros_hallazgos_consulta_id` (`consulta_id`),
  CONSTRAINT `fk_consulta_otros_hallazgos_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consulta_otros_hallazgos`
--

LOCK TABLES `consulta_otros_hallazgos` WRITE;
/*!40000 ALTER TABLE `consulta_otros_hallazgos` DISABLE KEYS */;
/*!40000 ALTER TABLE `consulta_otros_hallazgos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `consultas`
--

DROP TABLE IF EXISTS `consultas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `consultas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `sucursal_id` bigint unsigned NOT NULL,
  `paciente_id` bigint unsigned NOT NULL,
  `historia_clinica_id` bigint unsigned NOT NULL,
  `cita_id` bigint unsigned DEFAULT NULL,
  `doctor_id` bigint unsigned DEFAULT NULL,
  `especialidad_id` bigint unsigned DEFAULT NULL,
  `fecha_consulta` datetime NOT NULL,
  `motivo_consulta` text COLLATE utf8mb4_unicode_ci,
  `anamnesis_resumen` text COLLATE utf8mb4_unicode_ci,
  `examen_clinico` text COLLATE utf8mb4_unicode_ci,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `proxima_cita_sugerida` datetime DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_consultas_doctor` (`doctor_id`),
  KEY `fk_consultas_especialidad` (`especialidad_id`),
  KEY `fk_consultas_created_by` (`created_by`),
  KEY `fk_consultas_updated_by` (`updated_by`),
  KEY `idx_consultas_cliente_id` (`cliente_id`),
  KEY `idx_consultas_sucursal_id` (`sucursal_id`),
  KEY `idx_consultas_paciente_id` (`paciente_id`),
  KEY `idx_consultas_historia_clinica_id` (`historia_clinica_id`),
  KEY `idx_consultas_cita_id` (`cita_id`),
  KEY `idx_consultas_fecha_consulta` (`fecha_consulta`),
  CONSTRAINT `fk_consultas_cita` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_consultas_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_consultas_created_by` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_consultas_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_consultas_especialidad` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_consultas_historia_clinica` FOREIGN KEY (`historia_clinica_id`) REFERENCES `historias_clinicas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_consultas_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_consultas_sucursal` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_consultas_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consultas`
--

LOCK TABLES `consultas` WRITE;
/*!40000 ALTER TABLE `consultas` DISABLE KEYS */;
/*!40000 ALTER TABLE `consultas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `diagnosticos`
--

DROP TABLE IF EXISTS `diagnosticos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `diagnosticos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `consulta_id` bigint unsigned NOT NULL,
  `paciente_id` bigint unsigned NOT NULL,
  `diagnostico_catalogo_id` bigint unsigned DEFAULT NULL,
  `pieza_dental_id` bigint unsigned DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('presuntivo','definitivo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'presuntivo',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_diagnosticos_catalogo` (`diagnostico_catalogo_id`),
  KEY `fk_diagnosticos_pieza` (`pieza_dental_id`),
  KEY `idx_diagnosticos_cliente_id` (`cliente_id`),
  KEY `idx_diagnosticos_consulta_id` (`consulta_id`),
  KEY `idx_diagnosticos_paciente_id` (`paciente_id`),
  CONSTRAINT `fk_diagnosticos_catalogo` FOREIGN KEY (`diagnostico_catalogo_id`) REFERENCES `diagnosticos_catalogo` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_diagnosticos_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_diagnosticos_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_diagnosticos_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_diagnosticos_pieza` FOREIGN KEY (`pieza_dental_id`) REFERENCES `piezas_dentales` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diagnosticos`
--

LOCK TABLES `diagnosticos` WRITE;
/*!40000 ALTER TABLE `diagnosticos` DISABLE KEYS */;
/*!40000 ALTER TABLE `diagnosticos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `diagnosticos_catalogo`
--

DROP TABLE IF EXISTS `diagnosticos_catalogo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `diagnosticos_catalogo` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_diagnosticos_catalogo_cliente_codigo` (`cliente_id`,`codigo`),
  KEY `idx_diagnosticos_catalogo_cliente_id` (`cliente_id`),
  CONSTRAINT `fk_diagnosticos_catalogo_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diagnosticos_catalogo`
--

LOCK TABLES `diagnosticos_catalogo` WRITE;
/*!40000 ALTER TABLE `diagnosticos_catalogo` DISABLE KEYS */;
/*!40000 ALTER TABLE `diagnosticos_catalogo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctor_especialidades`
--

DROP TABLE IF EXISTS `doctor_especialidades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctor_especialidades` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint unsigned NOT NULL,
  `especialidad_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_doctor_especialidad` (`doctor_id`,`especialidad_id`),
  KEY `fk_doctor_especialidades_especialidad` (`especialidad_id`),
  CONSTRAINT `fk_doctor_especialidades_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_doctor_especialidades_especialidad` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor_especialidades`
--

LOCK TABLES `doctor_especialidades` WRITE;
/*!40000 ALTER TABLE `doctor_especialidades` DISABLE KEYS */;
/*!40000 ALTER TABLE `doctor_especialidades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctores`
--

DROP TABLE IF EXISTS `doctores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctores` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `usuario_id` bigint unsigned NOT NULL,
  `registro_profesional` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firma_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_doctores_usuario` (`usuario_id`),
  KEY `idx_doctores_cliente_id` (`cliente_id`),
  CONSTRAINT `fk_doctores_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_doctores_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctores`
--

LOCK TABLES `doctores` WRITE;
/*!40000 ALTER TABLE `doctores` DISABLE KEYS */;
/*!40000 ALTER TABLE `doctores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `especialidades`
--

DROP TABLE IF EXISTS `especialidades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `especialidades` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned DEFAULT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_especialidades_cliente_id` (`cliente_id`),
  CONSTRAINT `fk_especialidades_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `especialidades`
--

LOCK TABLES `especialidades` WRITE;
/*!40000 ALTER TABLE `especialidades` DISABLE KEYS */;
/*!40000 ALTER TABLE `especialidades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estados_cita`
--

DROP TABLE IF EXISTS `estados_cita`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estados_cita` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_estados_cita_codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estados_cita`
--

LOCK TABLES `estados_cita` WRITE;
/*!40000 ALTER TABLE `estados_cita` DISABLE KEYS */;
INSERT INTO `estados_cita` VALUES (1,'Pendiente','pendiente','#f59e0b'),(2,'Confirmada','confirmada','#3b82f6'),(3,'En atencion','en_atencion','#8b5cf6'),(4,'Atendida','atendida','#10b981'),(5,'Cancelada','cancelada','#ef4444'),(6,'No asistio','no_asistio','#6b7280'),(7,'Reprogramada','reprogramada','#f97316');
/*!40000 ALTER TABLE `estados_cita` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estados_civiles`
--

DROP TABLE IF EXISTS `estados_civiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estados_civiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_estados_civiles_nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estados_civiles`
--

LOCK TABLES `estados_civiles` WRITE;
/*!40000 ALTER TABLE `estados_civiles` DISABLE KEYS */;
INSERT INTO `estados_civiles` VALUES (2,'Casado'),(3,'Divorciado'),(1,'Soltero'),(5,'Union libre'),(4,'Viudo');
/*!40000 ALTER TABLE `estados_civiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estados_odontograma`
--

DROP TABLE IF EXISTS `estados_odontograma`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estados_odontograma` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` enum('condicion','tratamiento_realizado','tratamiento_indicado') COLLATE utf8mb4_unicode_ci NOT NULL,
  `color_hex` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `simbolo` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_estados_odontograma_codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estados_odontograma`
--

LOCK TABLES `estados_odontograma` WRITE;
/*!40000 ALTER TABLE `estados_odontograma` DISABLE KEYS */;
INSERT INTO `estados_odontograma` VALUES (1,'sano','Sano','condicion','#0000FF','S',1),(2,'caries','Caries','condicion','#FF0000','C',1),(3,'obturado','Obturado','tratamiento_realizado','#0000FF','O',1),(4,'exodoncia_indicada','Exodoncia indicada','tratamiento_indicado','#FF0000','X',1),(5,'endodoncia_necesaria','Endodoncia necesaria','tratamiento_indicado','#FF0000','EN',1),(6,'endodoncia_realizada','Endodoncia realizada','tratamiento_realizado','#0000FF','ER',1),(7,'sellante','Sellante','tratamiento_realizado','#0000FF','SE',1),(8,'ausente','Ausente','condicion','#0000FF','A',1),(9,'fractura','Fractura','condicion','#FF0000','F',1),(10,'corona','Corona','tratamiento_realizado','#0000FF','CO',1);
/*!40000 ALTER TABLE `estados_odontograma` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `evoluciones_clinicas`
--

DROP TABLE IF EXISTS `evoluciones_clinicas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `evoluciones_clinicas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `consulta_id` bigint unsigned NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_evoluciones_clinicas_created_by` (`created_by`),
  KEY `idx_evoluciones_clinicas_consulta_id` (`consulta_id`),
  CONSTRAINT `fk_evoluciones_clinicas_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_evoluciones_clinicas_created_by` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `evoluciones_clinicas`
--

LOCK TABLES `evoluciones_clinicas` WRITE;
/*!40000 ALTER TABLE `evoluciones_clinicas` DISABLE KEYS */;
/*!40000 ALTER TABLE `evoluciones_clinicas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `historias_clinicas`
--

DROP TABLE IF EXISTS `historias_clinicas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `historias_clinicas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `paciente_id` bigint unsigned NOT NULL,
  `numero_historia` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_apertura` date NOT NULL,
  `motivo_consulta_inicial` text COLLATE utf8mb4_unicode_ci,
  `antecedentes_odontologicos` text COLLATE utf8mb4_unicode_ci,
  `alteraciones_atm` text COLLATE utf8mb4_unicode_ci,
  `otros_antecedentes` text COLLATE utf8mb4_unicode_ci,
  `interpretacion_radiografica_general` text COLLATE utf8mb4_unicode_ci,
  `diagnosticos_definitivos_texto` text COLLATE utf8mb4_unicode_ci,
  `observaciones_generales` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_historias_clinicas_cliente_numero` (`cliente_id`,`numero_historia`),
  UNIQUE KEY `uq_historias_clinicas_paciente` (`paciente_id`),
  KEY `fk_historias_clinicas_created_by` (`created_by`),
  KEY `fk_historias_clinicas_updated_by` (`updated_by`),
  KEY `idx_historias_clinicas_cliente_id` (`cliente_id`),
  KEY `idx_historias_clinicas_paciente_id` (`paciente_id`),
  CONSTRAINT `fk_historias_clinicas_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_historias_clinicas_created_by` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_historias_clinicas_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_historias_clinicas_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historias_clinicas`
--

LOCK TABLES `historias_clinicas` WRITE;
/*!40000 ALTER TABLE `historias_clinicas` DISABLE KEYS */;
/*!40000 ALTER TABLE `historias_clinicas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `insumo_lotes`
--

DROP TABLE IF EXISTS `insumo_lotes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `insumo_lotes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `sucursal_id` bigint unsigned NOT NULL,
  `insumo_id` bigint unsigned NOT NULL,
  `numero_lote` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `cantidad_disponible` decimal(12,2) NOT NULL DEFAULT '0.00',
  `costo_unitario` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_insumo_lotes_sucursal_lote` (`sucursal_id`,`insumo_id`,`numero_lote`),
  KEY `fk_insumo_lotes_cliente` (`cliente_id`),
  KEY `idx_insumo_lotes_insumo_id` (`insumo_id`),
  CONSTRAINT `fk_insumo_lotes_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_insumo_lotes_insumo` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_insumo_lotes_sucursal` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `insumo_lotes`
--

LOCK TABLES `insumo_lotes` WRITE;
/*!40000 ALTER TABLE `insumo_lotes` DISABLE KEYS */;
/*!40000 ALTER TABLE `insumo_lotes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `insumos`
--

DROP TABLE IF EXISTS `insumos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `insumos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `categoria_insumo_id` bigint unsigned DEFAULT NULL,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `unidad_medida_id` bigint unsigned DEFAULT NULL,
  `controla_lotes` tinyint(1) NOT NULL DEFAULT '0',
  `costo_referencial` decimal(12,2) NOT NULL DEFAULT '0.00',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_insumos_cliente_codigo` (`cliente_id`,`codigo`),
  KEY `fk_insumos_categoria` (`categoria_insumo_id`),
  KEY `fk_insumos_unidad` (`unidad_medida_id`),
  KEY `idx_insumos_cliente_id` (`cliente_id`),
  CONSTRAINT `fk_insumos_categoria` FOREIGN KEY (`categoria_insumo_id`) REFERENCES `categorias_insumo` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_insumos_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_insumos_unidad` FOREIGN KEY (`unidad_medida_id`) REFERENCES `unidades_medida` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `insumos`
--

LOCK TABLES `insumos` WRITE;
/*!40000 ALTER TABLE `insumos` DISABLE KEYS */;
/*!40000 ALTER TABLE `insumos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventario_sucursal`
--

DROP TABLE IF EXISTS `inventario_sucursal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventario_sucursal` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `sucursal_id` bigint unsigned NOT NULL,
  `insumo_id` bigint unsigned NOT NULL,
  `stock_actual` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stock_minimo` decimal(12,2) NOT NULL DEFAULT '0.00',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_inventario_sucursal` (`sucursal_id`,`insumo_id`),
  KEY `fk_inventario_sucursal_cliente` (`cliente_id`),
  KEY `idx_inventario_sucursal_insumo_id` (`insumo_id`),
  CONSTRAINT `fk_inventario_sucursal_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_inventario_sucursal_insumo` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_inventario_sucursal_sucursal` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventario_sucursal`
--

LOCK TABLES `inventario_sucursal` WRITE;
/*!40000 ALTER TABLE `inventario_sucursal` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventario_sucursal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metodos_pago`
--

DROP TABLE IF EXISTS `metodos_pago`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodos_pago` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `nombre` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_metodos_pago_cliente_nombre` (`cliente_id`,`nombre`),
  KEY `idx_metodos_pago_cliente_id` (`cliente_id`),
  CONSTRAINT `fk_metodos_pago_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metodos_pago`
--

LOCK TABLES `metodos_pago` WRITE;
/*!40000 ALTER TABLE `metodos_pago` DISABLE KEYS */;
/*!40000 ALTER TABLE `metodos_pago` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimientos_caja`
--

DROP TABLE IF EXISTS `movimientos_caja`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `movimientos_caja` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `caja_sucursal_id` bigint unsigned NOT NULL,
  `tipo` enum('ingreso','egreso','ajuste') COLLATE utf8mb4_unicode_ci NOT NULL,
  `referencia_tipo` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referencia_id` bigint unsigned DEFAULT NULL,
  `monto` decimal(12,2) NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `fecha_movimiento` datetime NOT NULL,
  `usuario_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_movimientos_caja_usuario` (`usuario_id`),
  KEY `idx_movimientos_caja_caja_sucursal_id` (`caja_sucursal_id`),
  KEY `idx_movimientos_caja_fecha_movimiento` (`fecha_movimiento`),
  CONSTRAINT `fk_movimientos_caja_caja` FOREIGN KEY (`caja_sucursal_id`) REFERENCES `cajas_sucursal` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_movimientos_caja_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimientos_caja`
--

LOCK TABLES `movimientos_caja` WRITE;
/*!40000 ALTER TABLE `movimientos_caja` DISABLE KEYS */;
/*!40000 ALTER TABLE `movimientos_caja` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimientos_inventario`
--

DROP TABLE IF EXISTS `movimientos_inventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `movimientos_inventario` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `sucursal_id` bigint unsigned NOT NULL,
  `insumo_id` bigint unsigned NOT NULL,
  `insumo_lote_id` bigint unsigned DEFAULT NULL,
  `tipo_movimiento` enum('entrada','salida','ajuste') COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad` decimal(12,2) NOT NULL,
  `stock_anterior` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stock_nuevo` decimal(12,2) NOT NULL DEFAULT '0.00',
  `motivo` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referencia_tipo` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referencia_id` bigint unsigned DEFAULT NULL,
  `fecha_movimiento` datetime NOT NULL,
  `usuario_id` bigint unsigned DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_movimientos_inventario_cliente` (`cliente_id`),
  KEY `fk_movimientos_inventario_sucursal` (`sucursal_id`),
  KEY `fk_movimientos_inventario_insumo_lote` (`insumo_lote_id`),
  KEY `fk_movimientos_inventario_usuario` (`usuario_id`),
  KEY `idx_movimientos_inventario_insumo_id` (`insumo_id`),
  KEY `idx_movimientos_inventario_fecha_movimiento` (`fecha_movimiento`),
  CONSTRAINT `fk_movimientos_inventario_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_movimientos_inventario_insumo` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_movimientos_inventario_insumo_lote` FOREIGN KEY (`insumo_lote_id`) REFERENCES `insumo_lotes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_movimientos_inventario_sucursal` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_movimientos_inventario_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimientos_inventario`
--

LOCK TABLES `movimientos_inventario` WRITE;
/*!40000 ALTER TABLE `movimientos_inventario` DISABLE KEYS */;
/*!40000 ALTER TABLE `movimientos_inventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notas_paciente`
--

DROP TABLE IF EXISTS `notas_paciente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notas_paciente` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `paciente_id` bigint unsigned NOT NULL,
  `titulo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_notas_paciente_created_by` (`created_by`),
  KEY `idx_notas_paciente_paciente_id` (`paciente_id`),
  CONSTRAINT `fk_notas_paciente_created_by` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_notas_paciente_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notas_paciente`
--

LOCK TABLES `notas_paciente` WRITE;
/*!40000 ALTER TABLE `notas_paciente` DISABLE KEYS */;
/*!40000 ALTER TABLE `notas_paciente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `odontograma_plantillas`
--

DROP TABLE IF EXISTS `odontograma_plantillas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `odontograma_plantillas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_odontograma_plantillas_cliente_id` (`cliente_id`),
  CONSTRAINT `fk_odontograma_plantillas_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `odontograma_plantillas`
--

LOCK TABLES `odontograma_plantillas` WRITE;
/*!40000 ALTER TABLE `odontograma_plantillas` DISABLE KEYS */;
/*!40000 ALTER TABLE `odontograma_plantillas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `odontograma_registros`
--

DROP TABLE IF EXISTS `odontograma_registros`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `odontograma_registros` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `paciente_id` bigint unsigned NOT NULL,
  `consulta_id` bigint unsigned NOT NULL,
  `pieza_dental_id` bigint unsigned NOT NULL,
  `superficie_dental_id` bigint unsigned DEFAULT NULL,
  `estado_odontograma_id` bigint unsigned NOT NULL,
  `tipo_registro` enum('hallazgo','diagnostico','planificado','realizado') COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `fecha_registro` datetime NOT NULL,
  `doctor_id` bigint unsigned DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_odontograma_registros_superficie` (`superficie_dental_id`),
  KEY `fk_odontograma_registros_estado` (`estado_odontograma_id`),
  KEY `fk_odontograma_registros_doctor` (`doctor_id`),
  KEY `idx_odontograma_registros_cliente_id` (`cliente_id`),
  KEY `idx_odontograma_registros_paciente_id` (`paciente_id`),
  KEY `idx_odontograma_registros_consulta_id` (`consulta_id`),
  KEY `idx_odontograma_registros_pieza_id` (`pieza_dental_id`),
  CONSTRAINT `fk_odontograma_registros_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_odontograma_registros_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_odontograma_registros_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_odontograma_registros_estado` FOREIGN KEY (`estado_odontograma_id`) REFERENCES `estados_odontograma` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_odontograma_registros_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_odontograma_registros_pieza` FOREIGN KEY (`pieza_dental_id`) REFERENCES `piezas_dentales` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_odontograma_registros_superficie` FOREIGN KEY (`superficie_dental_id`) REFERENCES `superficies_dentales` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `odontograma_registros`
--

LOCK TABLES `odontograma_registros` WRITE;
/*!40000 ALTER TABLE `odontograma_registros` DISABLE KEYS */;
/*!40000 ALTER TABLE `odontograma_registros` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paciente_alergias`
--

DROP TABLE IF EXISTS `paciente_alergias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paciente_alergias` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `paciente_id` bigint unsigned NOT NULL,
  `alergia` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `nivel_alerta` enum('bajo','medio','alto','critico') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medio',
  `activa` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_paciente_alergias_paciente_id` (`paciente_id`),
  CONSTRAINT `fk_paciente_alergias_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paciente_alergias`
--

LOCK TABLES `paciente_alergias` WRITE;
/*!40000 ALTER TABLE `paciente_alergias` DISABLE KEYS */;
/*!40000 ALTER TABLE `paciente_alergias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paciente_alertas`
--

DROP TABLE IF EXISTS `paciente_alertas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paciente_alertas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `paciente_id` bigint unsigned NOT NULL,
  `tipo` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mensaje` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nivel` enum('info','warning','danger') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `activa` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_paciente_alertas_paciente_id` (`paciente_id`),
  CONSTRAINT `fk_paciente_alertas_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paciente_alertas`
--

LOCK TABLES `paciente_alertas` WRITE;
/*!40000 ALTER TABLE `paciente_alertas` DISABLE KEYS */;
/*!40000 ALTER TABLE `paciente_alertas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paciente_antecedentes_medicos`
--

DROP TABLE IF EXISTS `paciente_antecedentes_medicos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paciente_antecedentes_medicos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `paciente_id` bigint unsigned NOT NULL,
  `tipo` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `respuesta` tinyint(1) NOT NULL DEFAULT '0',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_paciente_antecedentes_medicos_paciente_id` (`paciente_id`),
  KEY `idx_paciente_antecedentes_medicos_tipo` (`tipo`),
  CONSTRAINT `fk_paciente_antecedentes_medicos_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paciente_antecedentes_medicos`
--

LOCK TABLES `paciente_antecedentes_medicos` WRITE;
/*!40000 ALTER TABLE `paciente_antecedentes_medicos` DISABLE KEYS */;
/*!40000 ALTER TABLE `paciente_antecedentes_medicos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paciente_contactos_emergencia`
--

DROP TABLE IF EXISTS `paciente_contactos_emergencia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paciente_contactos_emergencia` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `paciente_id` bigint unsigned NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parentesco` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_paciente_contactos_emergencia_paciente_id` (`paciente_id`),
  CONSTRAINT `fk_paciente_contactos_emergencia_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paciente_contactos_emergencia`
--

LOCK TABLES `paciente_contactos_emergencia` WRITE;
/*!40000 ALTER TABLE `paciente_contactos_emergencia` DISABLE KEYS */;
/*!40000 ALTER TABLE `paciente_contactos_emergencia` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paciente_habitos_orales`
--

DROP TABLE IF EXISTS `paciente_habitos_orales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paciente_habitos_orales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `paciente_id` bigint unsigned NOT NULL,
  `respiracion_bucal` tinyint(1) NOT NULL DEFAULT '0',
  `queilofagia` tinyint(1) NOT NULL DEFAULT '0',
  `succion_digital` tinyint(1) NOT NULL DEFAULT '0',
  `lengua_protractil` tinyint(1) NOT NULL DEFAULT '0',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_paciente_habitos_orales_paciente` (`paciente_id`),
  CONSTRAINT `fk_paciente_habitos_orales_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paciente_habitos_orales`
--

LOCK TABLES `paciente_habitos_orales` WRITE;
/*!40000 ALTER TABLE `paciente_habitos_orales` DISABLE KEYS */;
/*!40000 ALTER TABLE `paciente_habitos_orales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paciente_higiene_oral`
--

DROP TABLE IF EXISTS `paciente_higiene_oral`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paciente_higiene_oral` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `paciente_id` bigint unsigned NOT NULL,
  `nivel_higiene` enum('buena','regular','mala') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'regular',
  `frecuencia_cepillado` enum('una_vez','dos_veces','tres_veces','mas_de_tres') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dos_veces',
  `usa_seda_dental` tinyint(1) NOT NULL DEFAULT '0',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_paciente_higiene_oral_paciente` (`paciente_id`),
  CONSTRAINT `fk_paciente_higiene_oral_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paciente_higiene_oral`
--

LOCK TABLES `paciente_higiene_oral` WRITE;
/*!40000 ALTER TABLE `paciente_higiene_oral` DISABLE KEYS */;
/*!40000 ALTER TABLE `paciente_higiene_oral` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paciente_indices_placa`
--

DROP TABLE IF EXISTS `paciente_indices_placa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paciente_indices_placa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `paciente_id` bigint unsigned NOT NULL,
  `consulta_id` bigint unsigned DEFAULT NULL,
  `fecha` date NOT NULL,
  `anio` int DEFAULT NULL,
  `mes` int DEFAULT NULL,
  `dia` int DEFAULT NULL,
  `superficies_tenidas` int DEFAULT NULL,
  `superficies_presentes` int DEFAULT NULL,
  `porcentaje_indice` decimal(6,2) DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_paciente_indices_placa_paciente_id` (`paciente_id`),
  KEY `idx_paciente_indices_placa_consulta_id` (`consulta_id`),
  CONSTRAINT `fk_paciente_indices_placa_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_paciente_indices_placa_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paciente_indices_placa`
--

LOCK TABLES `paciente_indices_placa` WRITE;
/*!40000 ALTER TABLE `paciente_indices_placa` DISABLE KEYS */;
/*!40000 ALTER TABLE `paciente_indices_placa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paciente_medicamentos`
--

DROP TABLE IF EXISTS `paciente_medicamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paciente_medicamentos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `paciente_id` bigint unsigned NOT NULL,
  `medicamento` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dosis` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `frecuencia` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_paciente_medicamentos_paciente_id` (`paciente_id`),
  CONSTRAINT `fk_paciente_medicamentos_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paciente_medicamentos`
--

LOCK TABLES `paciente_medicamentos` WRITE;
/*!40000 ALTER TABLE `paciente_medicamentos` DISABLE KEYS */;
/*!40000 ALTER TABLE `paciente_medicamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pacientes`
--

DROP TABLE IF EXISTS `pacientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pacientes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `codigo_paciente` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_identificacion_id` bigint unsigned DEFAULT NULL,
  `numero_identificacion` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primer_apellido` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `segundo_apellido` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombres` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `edad` int DEFAULT NULL,
  `sexo_id` bigint unsigned DEFAULT NULL,
  `estado_civil_id` bigint unsigned DEFAULT NULL,
  `direccion` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `barrio_vereda` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ciudad` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ocupacion` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regimen_salud` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `eps` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subsidio` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acompanante_nombre` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `acompanante_telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `responsable_nombre` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `responsable_telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parentesco` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pacientes_cliente_codigo` (`cliente_id`,`codigo_paciente`),
  KEY `fk_pacientes_tipo_identificacion` (`tipo_identificacion_id`),
  KEY `fk_pacientes_sexo` (`sexo_id`),
  KEY `fk_pacientes_estado_civil` (`estado_civil_id`),
  KEY `idx_pacientes_cliente_id` (`cliente_id`),
  KEY `idx_pacientes_numero_identificacion` (`numero_identificacion`),
  CONSTRAINT `fk_pacientes_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pacientes_estado_civil` FOREIGN KEY (`estado_civil_id`) REFERENCES `estados_civiles` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_pacientes_sexo` FOREIGN KEY (`sexo_id`) REFERENCES `sexos` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_pacientes_tipo_identificacion` FOREIGN KEY (`tipo_identificacion_id`) REFERENCES `tipos_identificacion` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pacientes`
--

LOCK TABLES `pacientes` WRITE;
/*!40000 ALTER TABLE `pacientes` DISABLE KEYS */;
/*!40000 ALTER TABLE `pacientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pagos`
--

DROP TABLE IF EXISTS `pagos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pagos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `sucursal_id` bigint unsigned NOT NULL,
  `paciente_id` bigint unsigned NOT NULL,
  `plan_tratamiento_id` bigint unsigned DEFAULT NULL,
  `procedimiento_realizado_id` bigint unsigned DEFAULT NULL,
  `metodo_pago_id` bigint unsigned NOT NULL,
  `fecha_pago` datetime NOT NULL,
  `monto` decimal(12,2) NOT NULL,
  `numero_comprobante` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `registrado_por` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_pagos_cliente` (`cliente_id`),
  KEY `fk_pagos_sucursal` (`sucursal_id`),
  KEY `fk_pagos_plan_tratamiento` (`plan_tratamiento_id`),
  KEY `fk_pagos_procedimiento_realizado` (`procedimiento_realizado_id`),
  KEY `fk_pagos_metodo_pago` (`metodo_pago_id`),
  KEY `fk_pagos_registrado_por` (`registrado_por`),
  KEY `idx_pagos_paciente_id` (`paciente_id`),
  KEY `idx_pagos_fecha_pago` (`fecha_pago`),
  CONSTRAINT `fk_pagos_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pagos_metodo_pago` FOREIGN KEY (`metodo_pago_id`) REFERENCES `metodos_pago` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_pagos_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pagos_plan_tratamiento` FOREIGN KEY (`plan_tratamiento_id`) REFERENCES `planes_tratamiento` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_pagos_procedimiento_realizado` FOREIGN KEY (`procedimiento_realizado_id`) REFERENCES `procedimientos_realizados` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_pagos_registrado_por` FOREIGN KEY (`registrado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_pagos_sucursal` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pagos`
--

LOCK TABLES `pagos` WRITE;
/*!40000 ALTER TABLE `pagos` DISABLE KEYS */;
/*!40000 ALTER TABLE `pagos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permisos`
--

DROP TABLE IF EXISTS `permisos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permisos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modulo` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_permisos_slug` (`slug`),
  KEY `idx_permisos_modulo` (`modulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permisos`
--

LOCK TABLES `permisos` WRITE;
/*!40000 ALTER TABLE `permisos` DISABLE KEYS */;
/*!40000 ALTER TABLE `permisos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `piezas_dentales`
--

DROP TABLE IF EXISTS `piezas_dentales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `piezas_dentales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_denticion` enum('temporal','permanente') COLLATE utf8mb4_unicode_ci NOT NULL,
  `cuadrante` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_piezas_dentales_codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `piezas_dentales`
--

LOCK TABLES `piezas_dentales` WRITE;
/*!40000 ALTER TABLE `piezas_dentales` DISABLE KEYS */;
INSERT INTO `piezas_dentales` VALUES (1,'11','Incisivo central superior derecho','permanente','1',1),(2,'12','Incisivo lateral superior derecho','permanente','1',1),(3,'13','Canino superior derecho','permanente','1',1),(4,'14','Primer premolar superior derecho','permanente','1',1),(5,'15','Segundo premolar superior derecho','permanente','1',1),(6,'16','Primer molar superior derecho','permanente','1',1),(7,'17','Segundo molar superior derecho','permanente','1',1),(8,'18','Tercer molar superior derecho','permanente','1',1),(9,'21','Incisivo central superior izquierdo','permanente','2',1),(10,'22','Incisivo lateral superior izquierdo','permanente','2',1),(11,'23','Canino superior izquierdo','permanente','2',1),(12,'24','Primer premolar superior izquierdo','permanente','2',1),(13,'25','Segundo premolar superior izquierdo','permanente','2',1),(14,'26','Primer molar superior izquierdo','permanente','2',1),(15,'27','Segundo molar superior izquierdo','permanente','2',1),(16,'28','Tercer molar superior izquierdo','permanente','2',1),(17,'31','Incisivo central inferior izquierdo','permanente','3',1),(18,'32','Incisivo lateral inferior izquierdo','permanente','3',1),(19,'33','Canino inferior izquierdo','permanente','3',1),(20,'34','Primer premolar inferior izquierdo','permanente','3',1),(21,'35','Segundo premolar inferior izquierdo','permanente','3',1),(22,'36','Primer molar inferior izquierdo','permanente','3',1),(23,'37','Segundo molar inferior izquierdo','permanente','3',1),(24,'38','Tercer molar inferior izquierdo','permanente','3',1),(25,'41','Incisivo central inferior derecho','permanente','4',1),(26,'42','Incisivo lateral inferior derecho','permanente','4',1),(27,'43','Canino inferior derecho','permanente','4',1),(28,'44','Primer premolar inferior derecho','permanente','4',1),(29,'45','Segundo premolar inferior derecho','permanente','4',1),(30,'46','Primer molar inferior derecho','permanente','4',1),(31,'47','Segundo molar inferior derecho','permanente','4',1),(32,'48','Tercer molar inferior derecho','permanente','4',1),(33,'51','Incisivo central superior derecho temporal','temporal','5',1),(34,'52','Incisivo lateral superior derecho temporal','temporal','5',1),(35,'53','Canino superior derecho temporal','temporal','5',1),(36,'54','Primer molar superior derecho temporal','temporal','5',1),(37,'55','Segundo molar superior derecho temporal','temporal','5',1),(38,'61','Incisivo central superior izquierdo temporal','temporal','6',1),(39,'62','Incisivo lateral superior izquierdo temporal','temporal','6',1),(40,'63','Canino superior izquierdo temporal','temporal','6',1),(41,'64','Primer molar superior izquierdo temporal','temporal','6',1),(42,'65','Segundo molar superior izquierdo temporal','temporal','6',1),(43,'71','Incisivo central inferior izquierdo temporal','temporal','7',1),(44,'72','Incisivo lateral inferior izquierdo temporal','temporal','7',1),(45,'73','Canino inferior izquierdo temporal','temporal','7',1),(46,'74','Primer molar inferior izquierdo temporal','temporal','7',1),(47,'75','Segundo molar inferior izquierdo temporal','temporal','7',1),(48,'81','Incisivo central inferior derecho temporal','temporal','8',1),(49,'82','Incisivo lateral inferior derecho temporal','temporal','8',1),(50,'83','Canino inferior derecho temporal','temporal','8',1),(51,'84','Primer molar inferior derecho temporal','temporal','8',1),(52,'85','Segundo molar inferior derecho temporal','temporal','8',1);
/*!40000 ALTER TABLE `piezas_dentales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `planes_tratamiento`
--

DROP TABLE IF EXISTS `planes_tratamiento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `planes_tratamiento` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `sucursal_id` bigint unsigned NOT NULL,
  `paciente_id` bigint unsigned NOT NULL,
  `consulta_id` bigint unsigned NOT NULL,
  `doctor_id` bigint unsigned DEFAULT NULL,
  `fecha` date NOT NULL,
  `estado` enum('borrador','propuesto','aprobado','en_proceso','finalizado','cancelado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'borrador',
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `descuento` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_planes_tratamiento_cliente` (`cliente_id`),
  KEY `fk_planes_tratamiento_sucursal` (`sucursal_id`),
  KEY `fk_planes_tratamiento_doctor` (`doctor_id`),
  KEY `idx_planes_tratamiento_paciente_id` (`paciente_id`),
  KEY `idx_planes_tratamiento_consulta_id` (`consulta_id`),
  CONSTRAINT `fk_planes_tratamiento_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_planes_tratamiento_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_planes_tratamiento_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_planes_tratamiento_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_planes_tratamiento_sucursal` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `planes_tratamiento`
--

LOCK TABLES `planes_tratamiento` WRITE;
/*!40000 ALTER TABLE `planes_tratamiento` DISABLE KEYS */;
/*!40000 ALTER TABLE `planes_tratamiento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `planes_tratamiento_detalle`
--

DROP TABLE IF EXISTS `planes_tratamiento_detalle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `planes_tratamiento_detalle` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `plan_tratamiento_id` bigint unsigned NOT NULL,
  `tratamiento_catalogo_id` bigint unsigned NOT NULL,
  `pieza_dental_id` bigint unsigned DEFAULT NULL,
  `superficie_dental_id` bigint unsigned DEFAULT NULL,
  `descripcion_personalizada` text COLLATE utf8mb4_unicode_ci,
  `cantidad` decimal(10,2) NOT NULL DEFAULT '1.00',
  `precio_unitario` decimal(12,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `estado` enum('pendiente','aprobado','realizado','cancelado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `prioridad` int DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_planes_tratamiento_detalle_tratamiento` (`tratamiento_catalogo_id`),
  KEY `fk_planes_tratamiento_detalle_pieza` (`pieza_dental_id`),
  KEY `fk_planes_tratamiento_detalle_superficie` (`superficie_dental_id`),
  KEY `idx_planes_tratamiento_detalle_plan_id` (`plan_tratamiento_id`),
  CONSTRAINT `fk_planes_tratamiento_detalle_pieza` FOREIGN KEY (`pieza_dental_id`) REFERENCES `piezas_dentales` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_planes_tratamiento_detalle_plan` FOREIGN KEY (`plan_tratamiento_id`) REFERENCES `planes_tratamiento` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_planes_tratamiento_detalle_superficie` FOREIGN KEY (`superficie_dental_id`) REFERENCES `superficies_dentales` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_planes_tratamiento_detalle_tratamiento` FOREIGN KEY (`tratamiento_catalogo_id`) REFERENCES `tratamientos_catalogo` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `planes_tratamiento_detalle`
--

LOCK TABLES `planes_tratamiento_detalle` WRITE;
/*!40000 ALTER TABLE `planes_tratamiento_detalle` DISABLE KEYS */;
/*!40000 ALTER TABLE `planes_tratamiento_detalle` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `procedimiento_insumos`
--

DROP TABLE IF EXISTS `procedimiento_insumos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `procedimiento_insumos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `procedimiento_realizado_id` bigint unsigned NOT NULL,
  `insumo_id` bigint unsigned NOT NULL,
  `insumo_lote_id` bigint unsigned DEFAULT NULL,
  `cantidad` decimal(12,2) NOT NULL DEFAULT '1.00',
  `costo_unitario` decimal(12,2) NOT NULL DEFAULT '0.00',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `fk_procedimiento_insumos_insumo` (`insumo_id`),
  KEY `fk_procedimiento_insumos_insumo_lote` (`insumo_lote_id`),
  KEY `idx_procedimiento_insumos_procedimiento_id` (`procedimiento_realizado_id`),
  CONSTRAINT `fk_procedimiento_insumos_insumo` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_procedimiento_insumos_insumo_lote` FOREIGN KEY (`insumo_lote_id`) REFERENCES `insumo_lotes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_procedimiento_insumos_procedimiento` FOREIGN KEY (`procedimiento_realizado_id`) REFERENCES `procedimientos_realizados` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `procedimiento_insumos`
--

LOCK TABLES `procedimiento_insumos` WRITE;
/*!40000 ALTER TABLE `procedimiento_insumos` DISABLE KEYS */;
/*!40000 ALTER TABLE `procedimiento_insumos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `procedimientos_realizados`
--

DROP TABLE IF EXISTS `procedimientos_realizados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `procedimientos_realizados` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `sucursal_id` bigint unsigned NOT NULL,
  `consulta_id` bigint unsigned NOT NULL,
  `plan_tratamiento_detalle_id` bigint unsigned DEFAULT NULL,
  `tratamiento_catalogo_id` bigint unsigned NOT NULL,
  `paciente_id` bigint unsigned NOT NULL,
  `doctor_id` bigint unsigned DEFAULT NULL,
  `pieza_dental_id` bigint unsigned DEFAULT NULL,
  `fecha` date NOT NULL,
  `descripcion_procedimiento` text COLLATE utf8mb4_unicode_ci,
  `precio_aplicado` decimal(12,2) NOT NULL DEFAULT '0.00',
  `cantidad` decimal(10,2) NOT NULL DEFAULT '1.00',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_procedimientos_realizados_cliente` (`cliente_id`),
  KEY `fk_procedimientos_realizados_sucursal` (`sucursal_id`),
  KEY `fk_procedimientos_realizados_plan_detalle` (`plan_tratamiento_detalle_id`),
  KEY `fk_procedimientos_realizados_tratamiento` (`tratamiento_catalogo_id`),
  KEY `fk_procedimientos_realizados_doctor` (`doctor_id`),
  KEY `fk_procedimientos_realizados_pieza` (`pieza_dental_id`),
  KEY `idx_procedimientos_realizados_consulta_id` (`consulta_id`),
  KEY `idx_procedimientos_realizados_paciente_id` (`paciente_id`),
  CONSTRAINT `fk_procedimientos_realizados_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_procedimientos_realizados_consulta` FOREIGN KEY (`consulta_id`) REFERENCES `consultas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_procedimientos_realizados_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctores` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_procedimientos_realizados_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_procedimientos_realizados_pieza` FOREIGN KEY (`pieza_dental_id`) REFERENCES `piezas_dentales` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_procedimientos_realizados_plan_detalle` FOREIGN KEY (`plan_tratamiento_detalle_id`) REFERENCES `planes_tratamiento_detalle` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_procedimientos_realizados_sucursal` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_procedimientos_realizados_tratamiento` FOREIGN KEY (`tratamiento_catalogo_id`) REFERENCES `tratamientos_catalogo` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `procedimientos_realizados`
--

LOCK TABLES `procedimientos_realizados` WRITE;
/*!40000 ALTER TABLE `procedimientos_realizados` DISABLE KEYS */;
/*!40000 ALTER TABLE `procedimientos_realizados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recordatorios_cita`
--

DROP TABLE IF EXISTS `recordatorios_cita`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recordatorios_cita` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cita_id` bigint unsigned NOT NULL,
  `canal` enum('sms','whatsapp','email') COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_programada` datetime NOT NULL,
  `fecha_enviada` datetime DEFAULT NULL,
  `estado` enum('pendiente','enviado','fallido') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_recordatorios_cita_cita_id` (`cita_id`),
  CONSTRAINT `fk_recordatorios_cita_cita` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recordatorios_cita`
--

LOCK TABLES `recordatorios_cita` WRITE;
/*!40000 ALTER TABLE `recordatorios_cita` DISABLE KEYS */;
/*!40000 ALTER TABLE `recordatorios_cita` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol_permiso`
--

DROP TABLE IF EXISTS `rol_permiso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rol_permiso` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rol_id` bigint unsigned NOT NULL,
  `permiso_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_rol_permiso` (`rol_id`,`permiso_id`),
  KEY `idx_rol_permiso_rol_id` (`rol_id`),
  KEY `idx_rol_permiso_permiso_id` (`permiso_id`),
  CONSTRAINT `fk_rol_permiso_permiso` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rol_permiso_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol_permiso`
--

LOCK TABLES `rol_permiso` WRITE;
/*!40000 ALTER TABLE `rol_permiso` DISABLE KEYS */;
/*!40000 ALTER TABLE `rol_permiso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `nombre` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_cliente_nombre` (`cliente_id`,`nombre`),
  KEY `idx_roles_cliente_id` (`cliente_id`),
  CONSTRAINT `fk_roles_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sexos`
--

DROP TABLE IF EXISTS `sexos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sexos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sexos_codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sexos`
--

LOCK TABLES `sexos` WRITE;
/*!40000 ALTER TABLE `sexos` DISABLE KEYS */;
INSERT INTO `sexos` VALUES (1,'Masculino','M'),(2,'Femenino','F'),(3,'Otro','O');
/*!40000 ALTER TABLE `sexos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sucursales`
--

DROP TABLE IF EXISTS `sucursales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sucursales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ciudad` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `responsable` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hora_apertura` time DEFAULT NULL,
  `hora_cierre` time DEFAULT NULL,
  `estado` enum('activa','inactiva') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activa',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sucursales_cliente_codigo` (`cliente_id`,`codigo`),
  KEY `idx_sucursales_cliente_id` (`cliente_id`),
  CONSTRAINT `fk_sucursales_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sucursales`
--

LOCK TABLES `sucursales` WRITE;
/*!40000 ALTER TABLE `sucursales` DISABLE KEYS */;
/*!40000 ALTER TABLE `sucursales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `superficies_dentales`
--

DROP TABLE IF EXISTS `superficies_dentales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `superficies_dentales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_superficies_dentales_codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `superficies_dentales`
--

LOCK TABLES `superficies_dentales` WRITE;
/*!40000 ALTER TABLE `superficies_dentales` DISABLE KEYS */;
INSERT INTO `superficies_dentales` VALUES (1,'M','Mesial',1),(2,'D','Distal',1),(3,'V','Vestibular',1),(4,'L','Lingual',1),(5,'P','Palatina',1),(6,'O','Oclusal',1),(7,'I','Incisal',1);
/*!40000 ALTER TABLE `superficies_dentales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipos_archivo`
--

DROP TABLE IF EXISTS `tipos_archivo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipos_archivo` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tipos_archivo_codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipos_archivo`
--

LOCK TABLES `tipos_archivo` WRITE;
/*!40000 ALTER TABLE `tipos_archivo` DISABLE KEYS */;
INSERT INTO `tipos_archivo` VALUES (1,'Radiografia','radiografia'),(2,'Fotografia','fotografia'),(3,'Consentimiento','consentimiento'),(4,'Receta','receta'),(5,'Documento','documento'),(6,'PDF','pdf');
/*!40000 ALTER TABLE `tipos_archivo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipos_identificacion`
--

DROP TABLE IF EXISTS `tipos_identificacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipos_identificacion` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tipos_identificacion_codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipos_identificacion`
--

LOCK TABLES `tipos_identificacion` WRITE;
/*!40000 ALTER TABLE `tipos_identificacion` DISABLE KEYS */;
INSERT INTO `tipos_identificacion` VALUES (1,'Cedula de identidad','CI'),(2,'NIT','NIT'),(3,'Pasaporte','PAS'),(4,'Otro','OTRO');
/*!40000 ALTER TABLE `tipos_identificacion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tratamiento_insumos`
--

DROP TABLE IF EXISTS `tratamiento_insumos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tratamiento_insumos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tratamiento_catalogo_id` bigint unsigned NOT NULL,
  `insumo_id` bigint unsigned NOT NULL,
  `cantidad_requerida` decimal(12,2) NOT NULL DEFAULT '1.00',
  `observaciones` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tratamiento_insumo` (`tratamiento_catalogo_id`,`insumo_id`),
  KEY `fk_tratamiento_insumos_insumo` (`insumo_id`),
  CONSTRAINT `fk_tratamiento_insumos_insumo` FOREIGN KEY (`insumo_id`) REFERENCES `insumos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tratamiento_insumos_tratamiento` FOREIGN KEY (`tratamiento_catalogo_id`) REFERENCES `tratamientos_catalogo` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tratamiento_insumos`
--

LOCK TABLES `tratamiento_insumos` WRITE;
/*!40000 ALTER TABLE `tratamiento_insumos` DISABLE KEYS */;
/*!40000 ALTER TABLE `tratamiento_insumos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tratamientos_catalogo`
--

DROP TABLE IF EXISTS `tratamientos_catalogo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tratamientos_catalogo` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `especialidad_id` bigint unsigned DEFAULT NULL,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `precio_base` decimal(12,2) NOT NULL DEFAULT '0.00',
  `duracion_estimada_min` int DEFAULT NULL,
  `requiere_pieza_dental` tinyint(1) NOT NULL DEFAULT '0',
  `requiere_superficie_dental` tinyint(1) NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tratamientos_catalogo_cliente_codigo` (`cliente_id`,`codigo`),
  KEY `idx_tratamientos_catalogo_cliente_id` (`cliente_id`),
  KEY `idx_tratamientos_catalogo_especialidad_id` (`especialidad_id`),
  CONSTRAINT `fk_tratamientos_catalogo_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tratamientos_catalogo_especialidad` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tratamientos_catalogo`
--

LOCK TABLES `tratamientos_catalogo` WRITE;
/*!40000 ALTER TABLE `tratamientos_catalogo` DISABLE KEYS */;
/*!40000 ALTER TABLE `tratamientos_catalogo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `unidades_medida`
--

DROP TABLE IF EXISTS `unidades_medida`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `unidades_medida` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abreviatura` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_unidades_medida_abreviatura` (`abreviatura`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `unidades_medida`
--

LOCK TABLES `unidades_medida` WRITE;
/*!40000 ALTER TABLE `unidades_medida` DISABLE KEYS */;
INSERT INTO `unidades_medida` VALUES (1,'Unidad','u'),(2,'Caja','caja'),(3,'Mililitro','ml'),(4,'Gramo','g'),(5,'Par','par'),(6,'Paquete','paq');
/*!40000 ALTER TABLE `unidades_medida` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario_rol`
--

DROP TABLE IF EXISTS `usuario_rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario_rol` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint unsigned NOT NULL,
  `rol_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuario_rol` (`usuario_id`,`rol_id`),
  KEY `idx_usuario_rol_usuario_id` (`usuario_id`),
  KEY `idx_usuario_rol_rol_id` (`rol_id`),
  CONSTRAINT `fk_usuario_rol_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_usuario_rol_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario_rol`
--

LOCK TABLES `usuario_rol` WRITE;
/*!40000 ALTER TABLE `usuario_rol` DISABLE KEYS */;
/*!40000 ALTER TABLE `usuario_rol` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario_sucursales`
--

DROP TABLE IF EXISTS `usuario_sucursales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario_sucursales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint unsigned NOT NULL,
  `sucursal_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuario_sucursal` (`usuario_id`,`sucursal_id`),
  KEY `idx_usuario_sucursales_usuario_id` (`usuario_id`),
  KEY `idx_usuario_sucursales_sucursal_id` (`sucursal_id`),
  CONSTRAINT `fk_usuario_sucursales_sucursal` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_usuario_sucursales_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario_sucursales`
--

LOCK TABLES `usuario_sucursales` WRITE;
/*!40000 ALTER TABLE `usuario_sucursales` DISABLE KEYS */;
/*!40000 ALTER TABLE `usuario_sucursales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cliente_id` bigint unsigned NOT NULL,
  `nombres` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `ultimo_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuarios_cliente_username` (`cliente_id`,`username`),
  UNIQUE KEY `uq_usuarios_cliente_email` (`cliente_id`,`email`),
  KEY `idx_usuarios_cliente_id` (`cliente_id`),
  CONSTRAINT `fk_usuarios_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-03-10 20:30:42
