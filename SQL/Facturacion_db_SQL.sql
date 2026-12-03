-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.4.3 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para facturacion_db
CREATE DATABASE IF NOT EXISTS `facturacion_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `facturacion_db`;

-- Volcando estructura para tabla facturacion_db.articulo
CREATE TABLE IF NOT EXISTS `articulo` (
  `id_articulo` int NOT NULL,
  `descripcion` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio_venta` int NOT NULL,
  `precio_costo` int NOT NULL,
  `stock` int NOT NULL,
  `cod_tipo_articulo` int NOT NULL,
  `cod_proveedor` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_ingreso` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_articulo`),
  KEY `articulo_cod_tipo_articulo_foreign` (`cod_tipo_articulo`),
  KEY `articulo_cod_proveedor_foreign` (`cod_proveedor`),
  CONSTRAINT `articulo_cod_proveedor_foreign` FOREIGN KEY (`cod_proveedor`) REFERENCES `proveedor` (`no_documento`),
  CONSTRAINT `articulo_cod_tipo_articulo_foreign` FOREIGN KEY (`cod_tipo_articulo`) REFERENCES `tipo_articulo` (`id_tipoarticulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.articulo: ~0 rows (aproximadamente)
INSERT INTO `articulo` (`id_articulo`, `descripcion`, `precio_venta`, `precio_costo`, `stock`, `cod_tipo_articulo`, `cod_proveedor`, `fecha_ingreso`) VALUES
	(1, 'plastiqueria', 15, 10, 28, 3, '87542163', '2026-12-03');

-- Volcando estructura para tabla facturacion_db.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.cache: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacion_db.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.cache_locks: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacion_db.ciudad
CREATE TABLE IF NOT EXISTS `ciudad` (
  `codigo_ciudad` int NOT NULL,
  `nombre_ciudad` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`codigo_ciudad`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.ciudad: ~0 rows (aproximadamente)
INSERT INTO `ciudad` (`codigo_ciudad`, `nombre_ciudad`) VALUES
	(1, 'Arequipa'),
	(2, 'Lima'),
	(3, 'Cusco'),
	(4, 'Tacna');

-- Volcando estructura para tabla facturacion_db.cliente
CREATE TABLE IF NOT EXISTS `cliente` (
  `documento` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cod_tipo_documento` int NOT NULL,
  `nombres` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cod_ciudad` int NOT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`documento`),
  KEY `cliente_cod_tipo_documento_foreign` (`cod_tipo_documento`),
  KEY `cliente_cod_ciudad_foreign` (`cod_ciudad`),
  CONSTRAINT `cliente_cod_ciudad_foreign` FOREIGN KEY (`cod_ciudad`) REFERENCES `ciudad` (`codigo_ciudad`),
  CONSTRAINT `cliente_cod_tipo_documento_foreign` FOREIGN KEY (`cod_tipo_documento`) REFERENCES `tipo_de_documento` (`id_tipo_documento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.cliente: ~0 rows (aproximadamente)
INSERT INTO `cliente` (`documento`, `cod_tipo_documento`, `nombres`, `apellidos`, `direccion`, `cod_ciudad`, `telefono`) VALUES
	('12345678', 1, 'Juan', 'Perez', 'Av. Lima 123', 1, '999888777'),
	('85632147', 1, 'Alonso Fernando', 'Zamata Supo', 'Miraflores', 1, '982838022');

-- Volcando estructura para tabla facturacion_db.detalle_factura
CREATE TABLE IF NOT EXISTS `detalle_factura` (
  `cod_factura` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cod_articulo` int NOT NULL,
  `cantidad` int NOT NULL,
  `total` decimal(10,0) DEFAULT NULL,
  PRIMARY KEY (`cod_factura`,`cod_articulo`),
  KEY `detalle_factura_cod_articulo_foreign` (`cod_articulo`),
  CONSTRAINT `detalle_factura_cod_articulo_foreign` FOREIGN KEY (`cod_articulo`) REFERENCES `articulo` (`id_articulo`),
  CONSTRAINT `detalle_factura_cod_factura_foreign` FOREIGN KEY (`cod_factura`) REFERENCES `factura` (`num_factura`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.detalle_factura: ~0 rows (aproximadamente)
INSERT INTO `detalle_factura` (`cod_factura`, `cod_articulo`, `cantidad`, `total`) VALUES
	('000001', 1, 3, 45);

-- Volcando estructura para tabla facturacion_db.devolucion
CREATE TABLE IF NOT EXISTS `devolucion` (
  `cod_detallefactura` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cod_detallearticulo` int NOT NULL,
  `motivo` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_devolucion` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad` int NOT NULL,
  PRIMARY KEY (`cod_detallefactura`,`cod_detallearticulo`),
  CONSTRAINT `devolucion_cod_detallefactura_cod_detallearticulo_foreign` FOREIGN KEY (`cod_detallefactura`, `cod_detallearticulo`) REFERENCES `detalle_factura` (`cod_factura`, `cod_articulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.devolucion: ~0 rows (aproximadamente)
INSERT INTO `devolucion` (`cod_detallefactura`, `cod_detallearticulo`, `motivo`, `fecha_devolucion`, `cantidad`) VALUES
	('000001', 1, 'roto', '2026-12-03', 1);

-- Volcando estructura para tabla facturacion_db.factura
CREATE TABLE IF NOT EXISTS `factura` (
  `num_factura` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cod_cliente` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_empleado` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_facturacion` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cod_formapago` int NOT NULL,
  `total_factura` decimal(10,0) DEFAULT NULL,
  `iva` decimal(10,0) DEFAULT NULL,
  PRIMARY KEY (`num_factura`),
  KEY `factura_cod_cliente_foreign` (`cod_cliente`),
  KEY `factura_cod_formapago_foreign` (`cod_formapago`),
  CONSTRAINT `factura_cod_cliente_foreign` FOREIGN KEY (`cod_cliente`) REFERENCES `cliente` (`documento`),
  CONSTRAINT `factura_cod_formapago_foreign` FOREIGN KEY (`cod_formapago`) REFERENCES `forma_de_pago` (`id_formapago`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.factura: ~0 rows (aproximadamente)
INSERT INTO `factura` (`num_factura`, `cod_cliente`, `nombre_empleado`, `fecha_facturacion`, `cod_formapago`, `total_factura`, `iva`) VALUES
	('000001', '12345678', 'Alejandro', '2026-12-03', 1, 53, 8);

-- Volcando estructura para tabla facturacion_db.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.failed_jobs: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacion_db.forma_de_pago
CREATE TABLE IF NOT EXISTS `forma_de_pago` (
  `id_formapago` int NOT NULL,
  `descripcion_formapago` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_formapago`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.forma_de_pago: ~0 rows (aproximadamente)
INSERT INTO `forma_de_pago` (`id_formapago`, `descripcion_formapago`) VALUES
	(1, 'Efectivo'),
	(2, 'Tarjeta'),
	(3, 'Transferencia');

-- Volcando estructura para tabla facturacion_db.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.jobs: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacion_db.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.job_batches: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacion_db.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.migrations: ~1 rows (aproximadamente)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_12_02_225546_create_tipo_de_documento_table', 2),
	(5, '2026_12_02_225601_create_ciudad_table', 2),
	(6, '2026_12_02_225621_create_forma_de_pago_table', 2),
	(7, '2026_12_02_225636_create_tipo_articulo_table', 2),
	(8, '2026_12_02_225648_create_cliente_table', 2),
	(9, '2026_12_02_225712_create_proveedor_table', 2),
	(10, '2026_12_02_225730_create_articulo_table', 2),
	(11, '2026_12_02_225749_create_factura_table', 2),
	(12, '2026_12_02_225803_create_detalle_factura_table', 2),
	(13, '2026_12_02_225816_create_devolucion_table', 2);

-- Volcando estructura para tabla facturacion_db.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.password_reset_tokens: ~0 rows (aproximadamente)

-- Volcando estructura para tabla facturacion_db.proveedor
CREATE TABLE IF NOT EXISTS `proveedor` (
  `no_documento` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cod_tipo_documento` int NOT NULL,
  `nombre` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_comercial` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cod_ciudad` int NOT NULL,
  `telefono` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`no_documento`),
  KEY `proveedor_cod_tipo_documento_foreign` (`cod_tipo_documento`),
  KEY `proveedor_cod_ciudad_foreign` (`cod_ciudad`),
  CONSTRAINT `proveedor_cod_ciudad_foreign` FOREIGN KEY (`cod_ciudad`) REFERENCES `ciudad` (`codigo_ciudad`),
  CONSTRAINT `proveedor_cod_tipo_documento_foreign` FOREIGN KEY (`cod_tipo_documento`) REFERENCES `tipo_de_documento` (`id_tipo_documento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.proveedor: ~0 rows (aproximadamente)
INSERT INTO `proveedor` (`no_documento`, `cod_tipo_documento`, `nombre`, `apellido`, `nombre_comercial`, `direccion`, `cod_ciudad`, `telefono`) VALUES
	('87542163', 1, 'Anthony', 'Ortega', 'Plasticos A', 'Av. Independencia 41', 1, '041 245');

-- Volcando estructura para tabla facturacion_db.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.sessions: ~0 rows (aproximadamente)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('hlxgSyATWUkjlZ5CokD0n8Hrgrm95naZYXaHzveG', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJacEVhQm9UM003aWRqSWNqMGM1Tk1uOTl0SjFUbkJDbFkxOURPSGlaIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2ZhY3R1cmFjaW9uLnRlc3RcL2ZhY3R1cmFzXC8wMDAwMDFcL3BkZiIsInJvdXRlIjoiZmFjdHVyYXMucGRmIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiMDM1ZTRhZGJhNjdiMDE3N2FhOGM3MzhkZWVhOGEyYmY5OGRkNDY3MjVlZmU5OTk0OTc3ZjRhMzVjNjgzMDgxYSJ9', 1796305208),
	('Ni4hLQskxRa4FHtJm93wTLR12nlcRL5skFmYbEv9', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJLaVhsZXZacnNScWlaTHZuOG54TUNCVlFtd1J6MThibDR1VWkxcUhjIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2NhdGFsb2dvc1wvZm9ybWFzLXBhZ28iLCJyb3V0ZSI6ImNhdGFsb2dvcy5pbmRleCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiIwMzVlNGFkYmE2N2IwMTc3YWE4YzczOGRlZWE4YTJiZjk4ZGQ0NjcyNWVmZTk5OTQ5NzdmNGEzNWM2ODMwODFhIn0=', 1796267838);

-- Volcando estructura para tabla facturacion_db.tipo_articulo
CREATE TABLE IF NOT EXISTS `tipo_articulo` (
  `id_tipoarticulo` int NOT NULL,
  `descripcion_articulo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_tipoarticulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.tipo_articulo: ~0 rows (aproximadamente)
INSERT INTO `tipo_articulo` (`id_tipoarticulo`, `descripcion_articulo`) VALUES
	(1, 'Herramientas'),
	(2, 'Electrónica'),
	(3, 'Hogar');

-- Volcando estructura para tabla facturacion_db.tipo_de_documento
CREATE TABLE IF NOT EXISTS `tipo_de_documento` (
  `id_tipo_documento` int NOT NULL,
  `descripcion` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_tipo_documento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.tipo_de_documento: ~0 rows (aproximadamente)
INSERT INTO `tipo_de_documento` (`id_tipo_documento`, `descripcion`) VALUES
	(1, 'DNI'),
	(2, 'RUC'),
	(3, 'CE');

-- Volcando estructura para tabla facturacion_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla facturacion_db.users: ~0 rows (aproximadamente)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Administrador', 'admin@admin.com', NULL, '$2y$12$5Wz3lNCyPNPfTFYTci10GuhYUTnP3gQjUADDEkU5EtJgOAjG1cNpi', 'DKlJsEtuYLs24jFDpFdURJJ2qIuAq6U72JNpMY7RgBQYjJH0efqCPJnNiB84', '2026-12-03 07:17:21', '2026-12-03 07:17:21');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
