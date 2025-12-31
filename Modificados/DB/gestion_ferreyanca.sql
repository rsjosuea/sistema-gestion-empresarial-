-- phpMyAdmin SQL Dump
-- version 5.2.1deb1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 28-03-2025 a las 06:56:46
-- Versión del servidor: 10.11.11-MariaDB-0+deb12u1
-- Versión de PHP: 8.3.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `gestion_ferreyanca`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `abonoscpp`
--

CREATE TABLE `abonoscpp` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cuenta_por_pagar_id` bigint(20) UNSIGNED NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  `metodo_pago` enum('efectivo','transferencia') NOT NULL,
  `notas` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `abonoscpp`
--

INSERT INTO `abonoscpp` (`id`, `cuenta_por_pagar_id`, `monto`, `fecha`, `metodo_pago`, `notas`, `created_at`, `updated_at`) VALUES
(1, 2, 10.00, '2025-03-22', 'efectivo', 'Pago inicial al crear compra', '2025-03-23 00:32:16', '2025-03-23 00:32:16'),
(2, 3, 12.00, '2025-03-25', 'efectivo', 'Pago inicial al crear compra', '2025-03-26 05:20:08', '2025-03-26 05:20:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `abonos_cxc`
--

CREATE TABLE `abonos_cxc` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cuenta_por_cobrar_id` bigint(20) UNSIGNED NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  `metodo_pago` varchar(255) NOT NULL,
  `notas` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `arqueos`
--

CREATE TABLE `arqueos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `monto_inicial` decimal(10,2) NOT NULL DEFAULT 0.00,
  `ingresos` decimal(10,2) NOT NULL DEFAULT 0.00,
  `egresos` decimal(10,2) NOT NULL DEFAULT 0.00,
  `saldo_final` decimal(10,2) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `arqueo_de_cajas`
--

CREATE TABLE `arqueo_de_cajas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `monto_inicial` decimal(10,2) NOT NULL,
  `monto_final` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Cortagramas', '2025-03-22 14:33:47', '2025-03-22 14:34:03'),
(2, 'Soldador', '2025-03-22 14:34:11', '2025-03-22 14:34:11'),
(4, 'Varios', '2025-03-22 14:34:36', '2025-03-22 14:34:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `persona_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `persona_id`, `created_at`, `updated_at`) VALUES
(1, 6, '2025-03-23 02:11:40', '2025-03-23 02:11:40'),
(2, 7, '2025-03-23 02:12:08', '2025-03-23 02:12:08'),
(3, 8, '2025-03-23 02:12:27', '2025-03-23 02:12:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `impuesto` decimal(8,2) NOT NULL,
  `numero_comprobante` varchar(255) NOT NULL,
  `total` decimal(8,2) UNSIGNED NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `tipo_pago` enum('efectivo','credito') NOT NULL,
  `comprobante_id` bigint(20) UNSIGNED DEFAULT NULL,
  `proveedor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `egreso_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cuentas_por_pagar_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id`, `fecha_hora`, `impuesto`, `numero_comprobante`, `total`, `estado`, `tipo_pago`, `comprobante_id`, `proveedor_id`, `created_at`, `updated_at`, `tienda_id`, `egreso_id`, `cuentas_por_pagar_id`) VALUES
(1, '2025-03-22 00:00:00', 1.40, '1', 21.40, 1, 'efectivo', NULL, 1, '2025-03-23 00:30:35', '2025-03-23 00:30:35', 1, NULL, NULL),
(2, '2025-03-22 00:00:00', 2.65, '2', 40.55, 1, 'credito', NULL, 2, '2025-03-23 00:32:15', '2025-03-23 00:32:16', 2, 1, NULL),
(3, '2025-03-25 00:00:00', 1.38, '99', 21.13, 1, 'efectivo', NULL, 4, '2025-03-26 05:20:08', '2025-03-26 05:20:08', 1, 2, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comprobantes`
--

CREATE TABLE `comprobantes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_comprobante` varchar(50) NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentas_por_cobrar`
--

CREATE TABLE `cuentas_por_cobrar` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `saldo_pendiente` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cuentas_por_cobrar`
--

INSERT INTO `cuentas_por_cobrar` (`id`, `venta_id`, `cliente_id`, `fecha`, `saldo_pendiente`, `created_at`, `updated_at`) VALUES
(1, 10, 3, '2025-03-27', -6.00, '2025-03-27 05:53:59', '2025-03-27 05:53:59'),
(2, 11, 2, '2025-03-27', 3.71, '2025-03-27 06:16:45', '2025-03-27 06:16:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuentas_por_pagar`
--

CREATE TABLE `cuentas_por_pagar` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `compra_id` bigint(20) UNSIGNED DEFAULT NULL,
  `proveedor_id` bigint(20) UNSIGNED NOT NULL,
  `saldo_pendiente` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cuentas_por_pagar`
--

INSERT INTO `cuentas_por_pagar` (`id`, `compra_id`, `proveedor_id`, `saldo_pendiente`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 21.40, '2025-03-23 00:30:35', '2025-03-23 00:30:35'),
(2, 2, 2, 30.55, '2025-03-23 00:32:16', '2025-03-23 00:32:16'),
(3, 3, 4, 9.13, '2025-03-26 05:20:08', '2025-03-26 05:20:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_compras`
--

CREATE TABLE `detalle_compras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `compra_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_compras`
--

INSERT INTO `detalle_compras` (`id`, `cantidad`, `precio`, `created_at`, `updated_at`, `compra_id`, `producto_id`) VALUES
(1, 8, 2.50, '2025-03-23 00:30:35', '2025-03-23 00:30:35', 1, 4),
(2, 2, 18.95, '2025-03-23 00:32:15', '2025-03-23 00:32:15', 2, 2),
(3, 5, 3.95, '2025-03-26 05:20:08', '2025-03-26 05:20:08', 3, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_proformas`
--

CREATE TABLE `detalle_proformas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `proforma_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentos`
--

CREATE TABLE `documentos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_documento` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `documentos`
--

INSERT INTO `documentos` (`id`, `tipo_documento`, `created_at`, `updated_at`) VALUES
(1, 'DNI', NULL, NULL),
(2, 'Pasaporte', NULL, NULL),
(3, 'RUC', NULL, NULL),
(4, 'Carnet Extranjería', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `egresos`
--

CREATE TABLE `egresos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `concepto` varchar(255) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `compra_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `egresos`
--

INSERT INTO `egresos` (`id`, `fecha`, `tipo`, `concepto`, `monto`, `created_at`, `updated_at`, `compra_id`) VALUES
(1, '2025-03-22', 'pago_compra', 'Pago en efectivo por Compra #2', 10.00, '2025-03-23 00:32:16', '2025-03-23 00:32:16', 2),
(2, '2025-03-25', 'pago_compra', 'Pago en efectivo por Compra #3', 12.00, '2025-03-26 05:20:08', '2025-03-26 05:20:08', 3),
(3, '2025-03-31', 'nomina', 'Nómina de Alejandro Rangel (2025-03-01 - 2025-03-31)', 500.00, '2025-03-28 05:58:39', '2025-03-28 05:58:39', NULL),
(4, '2025-03-15', 'nomina', 'Nómina de Josue Rangel (2025-03-01 - 2025-03-15)', 500.00, '2025-03-28 06:12:00', '2025-03-28 06:12:00', NULL),
(5, '2025-03-31', 'nomina', 'Nómina de Josue Rangel (2025-03-16 - 2025-03-31)', -233.33, '2025-03-28 06:21:08', '2025-03-28 06:21:08', NULL),
(6, '2025-03-31', 'nomina', 'Nómina de Alejandro Rangel (2025-03-16 - 2025-03-31)', -233.33, '2025-03-28 06:32:05', '2025-03-28 06:32:05', NULL),
(7, '2025-03-30', 'nomina', 'Nómina de Josue Rangel (2025-03-16 - 2025-03-30)', -216.67, '2025-03-28 06:52:07', '2025-03-28 06:52:07', NULL),
(8, '2025-03-15', 'nomina', 'Nómina de Alejandro Rangel (2025-03-01 - 2025-03-15)', 250.00, '2025-03-28 06:55:23', '2025-03-28 06:55:23', NULL),
(9, '2025-03-31', 'nomina', 'Nómina de Josue Rangel (2025-03-16 - 2025-03-31)', 266.67, '2025-03-28 06:55:39', '2025-03-28 06:55:39', NULL),
(10, '2025-03-27', 'hora_extra', 'Horas extras de Alejandro Rangel (2025-03-27)', 14.56, '2025-03-28 06:57:46', '2025-03-28 06:57:46', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `cedula` varchar(255) DEFAULT NULL COMMENT 'Cédula o identificación única',
  `cargo` varchar(255) DEFAULT NULL COMMENT 'Puesto o rol',
  `salario_base` decimal(10,2) NOT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_contratacion` date DEFAULT NULL COMMENT 'Fecha de inicio',
  `estado` varchar(255) NOT NULL DEFAULT 'activo' COMMENT 'activo, inactivo',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id`, `nombre`, `cedula`, `cargo`, `salario_base`, `tienda_id`, `fecha_contratacion`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Alejandro Rangel', '12321445', 'Vendedor', 500.00, 1, '2025-03-01', 'activo', '2025-03-28 05:57:27', '2025-03-28 05:57:27'),
(2, 'Josue Rangel', '5656345435', 'Vendedor', 500.00, 4, '2023-03-01', 'activo', '2025-03-28 05:58:13', '2025-03-28 05:58:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gastos`
--

CREATE TABLE `gastos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `concepto` varchar(255) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo_pago` varchar(255) DEFAULT NULL,
  `numero_documento` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `estado` varchar(255) NOT NULL DEFAULT 'pagado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horas_extras`
--

CREATE TABLE `horas_extras` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `empleado_id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL COMMENT 'Fecha de las horas extras',
  `horas` decimal(5,2) NOT NULL COMMENT 'Cantidad de horas extras',
  `tarifa_hora_extra` decimal(10,2) NOT NULL COMMENT 'Tarifa por hora extra',
  `monto` decimal(10,2) NOT NULL COMMENT 'Monto total por horas extras',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `horas_extras`
--

INSERT INTO `horas_extras` (`id`, `empleado_id`, `fecha`, `horas`, `tarifa_hora_extra`, `monto`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-03-27', 7.00, 2.08, 14.56, '2025-03-28 06:57:46', '2025-03-28 06:57:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingresos`
--

CREATE TABLE `ingresos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `concepto` varchar(255) NOT NULL DEFAULT 'Sin concepto',
  `monto` decimal(10,2) NOT NULL,
  `venta_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ingresos`
--

INSERT INTO `ingresos` (`id`, `fecha`, `tipo`, `concepto`, `monto`, `venta_id`, `created_at`, `updated_at`) VALUES
(1, '2025-03-26', 'tipo_de_ingreso', 'Sin concepto', 5.00, 8, '2025-03-26 06:09:22', '2025-03-26 06:09:22'),
(2, '2025-03-27', 'tipo_de_ingreso', 'Sin concepto', 6.00, 10, '2025-03-27 05:53:59', '2025-03-27 05:53:59'),
(3, '2025-03-27', 'tipo_de_ingreso', 'Sin concepto', 5.00, 11, '2025-03-27 06:16:45', '2025-03-27 06:16:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `marcas`
--

INSERT INTO `marcas` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Promax', '2025-03-22 14:34:51', '2025-03-22 14:34:59'),
(3, 'Stihl', '2025-03-22 14:35:16', '2025-03-22 14:35:16'),
(4, 'China', '2025-03-22 14:35:37', '2025-03-22 14:35:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_02_18_003620_create_categorias_table', 1),
(5, '2025_02_18_003620_create_documentos_table', 1),
(6, '2025_02_18_003620_create_marcas_table', 1),
(7, '2025_02_18_003620_create_personas_table', 1),
(8, '2025_02_18_003620_create_presentaciones_table', 1),
(9, '2025_02_18_003621_create_clientes_table', 1),
(10, '2025_02_18_003621_create_comprobantes_table', 1),
(11, '2025_02_18_003621_create_empleados_table', 1),
(12, '2025_02_18_003621_create_productos_table', 1),
(13, '2025_02_18_003621_create_proveedores_table_new_relation', 1),
(14, '2025_02_18_003621_create_stock_table', 1),
(15, '2025_02_18_003622_create_compras_table', 1),
(16, '2025_02_18_003622_create_detalle_compras_table', 1),
(17, '2025_02_18_003622_create_proformas_table', 1),
(18, '2025_02_18_003622_create_ventas_table', 1),
(19, '2025_02_18_003623_create_cuentas_por_cobrar_table', 1),
(20, '2025_02_18_003623_create_detalle_proformas_table', 1),
(21, '2025_02_18_003623_create_egresos_table', 1),
(22, '2025_02_18_003623_create_ingresos_table', 1),
(23, '2025_02_18_003624_create_arqueo_de_cajas_table', 1),
(24, '2025_02_18_003624_create_gastos_table', 1),
(25, '2025_02_18_003624_create_nomina_table', 1),
(26, '2025_02_18_100000_create_detalle_ventas_table', 1),
(27, '2025_02_22_013723_add_presentacion_to_productos_table', 1),
(28, '2025_02_22_022113_add_estado_to_productos_table', 1),
(29, '2025_02_22_211030_add_stock_minimo_to_stock_table', 1),
(30, '2025_02_22_211209_create_stock_movimientos_table', 1),
(31, '2025_02_22_213037_create_tiendas_table', 1),
(32, '2025_02_22_214429_add_estado_to_tiendas_table', 1),
(33, '2025_02_22_223835_modify_stock_table_add_foreign_keys', 1),
(34, '2025_02_26_005513_add_tienda_id_to_stock_movimientos_table', 1),
(35, '2025_03_01_224745_create_cuentas_por_pagar_table', 1),
(36, '2025_03_03_161930_create_compra_producto_table', 1),
(37, '2025_03_03_162027_create_producto_venta_table', 1),
(38, '2025_03_03_223330_update_stock_movimientos_table', 1),
(39, '2025_03_04_160147_modify_personas_table', 1),
(40, '2025_03_04_162421_drop_numero_documento_from_documentos_table', 1),
(41, '2025_03_04_223659_rename_proveedore_id_to_proveedor_id_in_compras_table', 1),
(42, '2025_03_04_235802_modificar_compras_table', 1),
(43, '2025_03_05_001535_modificar_detalle_compras_table_v3', 1),
(44, '2025_03_05_001823_modificar_egresos_table', 1),
(45, '2025_03_05_003149_agregar_saldo_pendiente_a_cuentas_por_pagar', 1),
(46, '2025_03_05_003515_crear_tabla_abonos_cuentas_por_pagar', 1),
(47, '2025_03_07_020942_make_tienda_id_nullable_in_stock_table', 1),
(48, '2025_03_08_023454_update_foreign_key_on_cuentas_por_pagar_table', 1),
(49, '2025_03_08_205152_add_compra_id_to_cuentas_por_pagar_table', 1),
(50, '2025_03_13_011503_create_abonoscpp_table', 1),
(51, '2025_03_18_002450_add_fields_to_ventas_table', 1),
(52, '2025_03_18_003042_adjust_detalle_ventas_foreign_keys', 1),
(53, '2025_03_18_005350_adjust_cuentas_por_cobrar_table', 1),
(54, '2025_03_18_005557_add_venta_id_to_ingresos_table', 1),
(55, '2025_03_18_005639_create_abonos_cxc_table', 1),
(56, '2025_03_18_010207_drop_detalle_ventas_table', 1),
(57, '2025_03_18_022430_add_precio_venta_to_stock_table', 1),
(58, '2025_03_20_010955_create_venta_productos_table', 1),
(59, '2025_03_21_012647_create_arqueos_table', 1),
(60, '2025_03_21_191024_update_gastos_table_add_missing_fields', 1),
(61, '2025_03_21_195516_create_hora_extras_table', 1),
(62, '2025_03_21_200924_update_empleados_table_add_missing_fields', 1),
(63, '2025_03_21_201009_update_nomina_table_add_missing_fields', 1),
(64, '2025_03_22_174133_drop_abonos_cuentas_por_pagar_table', 2),
(65, '2025_03_22_194358_drop_compra_producto_table', 3),
(66, '2025_03_26_002759_add_precio_venta_to_detalle_ventas', 4),
(67, '2025_03_26_003037_add_impuesto_to_detalle_ventas', 5),
(68, '2025_03_26_003238_add_descuento_to_detalle_ventas', 6),
(69, '2025_03_26_003449_add_default_value_to_precio_in_detalle_ventas', 7),
(70, '2025_03_26_010802_add_default_value_to_concepto_in_ingresos', 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nomina`
--

CREATE TABLE `nomina` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `empleado_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_fin` date NOT NULL,
  `salario_base` decimal(10,2) DEFAULT NULL COMMENT 'Salario base del período',
  `horas_extras` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Monto por horas extras',
  `total_pagado` decimal(10,2) NOT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL COMMENT 'Inicio del período'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `nomina`
--

INSERT INTO `nomina` (`id`, `empleado_id`, `fecha_fin`, `salario_base`, `horas_extras`, `total_pagado`, `tienda_id`, `user_id`, `created_at`, `updated_at`, `fecha_inicio`) VALUES
(1, 1, '2025-03-31', 500.00, 0.00, 500.00, 1, NULL, '2025-03-28 05:58:39', '2025-03-28 05:58:39', '2025-03-01'),
(2, 2, '2025-03-15', 500.00, 0.00, 500.00, 4, NULL, '2025-03-28 06:12:00', '2025-03-28 06:12:00', '2025-03-01'),
(3, 2, '2025-03-31', -233.33, 0.00, -233.33, 4, NULL, '2025-03-28 06:21:08', '2025-03-28 06:21:08', '2025-03-16'),
(4, 1, '2025-03-31', -233.33, 0.00, -233.33, 1, NULL, '2025-03-28 06:32:05', '2025-03-28 06:32:05', '2025-03-16'),
(5, 2, '2025-03-30', -216.67, 0.00, -216.67, 4, NULL, '2025-03-28 06:52:07', '2025-03-28 06:52:07', '2025-03-16'),
(6, 1, '2025-03-15', 250.00, 0.00, 250.00, 1, NULL, '2025-03-28 06:55:23', '2025-03-28 06:55:23', '2025-03-01'),
(7, 2, '2025-03-31', 266.67, 0.00, 266.67, 4, NULL, '2025-03-28 06:55:39', '2025-03-28 06:55:39', '2025-03-16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas`
--

CREATE TABLE `personas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `razon_social` varchar(80) NOT NULL,
  `direccion` varchar(80) NOT NULL,
  `tipo_persona` varchar(20) NOT NULL,
  `estado` varchar(255) NOT NULL DEFAULT '1',
  `documento_id` bigint(20) UNSIGNED NOT NULL,
  `numero_documento` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `personas`
--

INSERT INTO `personas` (`id`, `razon_social`, `direccion`, `tipo_persona`, `estado`, `documento_id`, `numero_documento`, `created_at`, `updated_at`) VALUES
(1, 'IMPORKAM', 'Juan Diaz', 'juridica', '1', 3, '12345678', '2025-03-22 20:51:28', '2025-03-22 20:52:55'),
(2, 'Amazón', 'Internet', 'juridica', '1', 3, '87654321', '2025-03-22 20:52:26', '2025-03-22 20:52:26'),
(3, 'Carlos Oviedo', 'Panama', 'natural', '1', 2, '76765544334', '2025-03-22 20:52:47', '2025-03-22 20:52:47'),
(4, 'CHINA', 'CHINA', 'juridica', '0', 3, '343434343', '2025-03-22 20:53:17', '2025-03-22 20:53:23'),
(6, 'Ariel Nuñez', 'Panama', 'natural', '1', 1, '124', '2025-03-23 02:11:40', '2025-03-23 02:12:39'),
(7, 'Andres Araujo Uzcategui', 'Parque Lefevre', 'natural', '1', 2, '4234324324', '2025-03-23 02:12:07', '2025-03-23 02:12:49'),
(8, 'Viral', 'Los Andes San Miguelito', 'juridica', '1', 3, '1232121321', '2025-03-23 02:12:27', '2025-03-23 02:12:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `presentaciones`
--

CREATE TABLE `presentaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `presentaciones`
--

INSERT INTO `presentaciones` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Caja', '2025-03-22 14:35:51', '2025-03-22 14:35:51'),
(3, 'Paquete', '2025-03-22 14:36:12', '2025-03-22 14:36:31'),
(4, 'Rollo', '2025-03-22 14:36:18', '2025-03-22 14:36:18'),
(5, 'Bulto', '2025-03-22 14:36:24', '2025-03-22 14:36:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `categoria_id` bigint(20) UNSIGNED NOT NULL,
  `marca_id` bigint(20) UNSIGNED NOT NULL,
  `presentacion_id` bigint(20) UNSIGNED DEFAULT NULL,
  `img_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `codigo`, `nombre`, `descripcion`, `categoria_id`, `marca_id`, `presentacion_id`, `img_path`, `created_at`, `updated_at`, `estado`) VALUES
(1, 'D004246', 'ALICATE DE PUNTA FORJADO MULTIFUNCIONAL - $3.95', NULL, 2, 1, 3, 'productos/2pWrwpXoroNpdFLYQZI6041wSQ25NpGDMjiBreJw.jpg', '2025-03-22 14:45:59', '2025-03-22 14:46:19', 1),
(2, 'C006600', 'CARBURADOR PARA HONDA GX270  - $18.95', NULL, 1, 3, 1, 'productos/h88rJI7UwsCKGEEO5g2VRHwt4mP1jmFamTsaE37A.jpg', '2025-03-22 14:46:56', '2025-03-22 14:48:12', 1),
(3, 'C004023', 'PISTOLA  MANGUERA MULTIFUNCION CON ACOPLE RAPIDO $2.25 -', NULL, 1, 4, 5, 'productos/WoAJ5Oth6aRSZBf7gNviC9blHPS4AP5TceVwzv4Z.jpg', '2025-03-22 14:47:46', '2025-03-22 15:11:46', 1),
(4, 'C006660', 'REPUESTO DE BOQUILLA PARA TANQUE DE GASOLINA RIGID - $2.50', NULL, 1, 1, 3, 'productos/XaxbH0nC38S1TzNZerOYcBXBz4tNHCubN8H07hrr.jpg', '2025-03-22 14:48:42', '2025-03-22 15:14:22', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_venta`
--

CREATE TABLE `producto_venta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  `descuento` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proformas`
--

CREATE TABLE `proformas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `persona_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `persona_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-03-22 20:51:28', '2025-03-22 20:51:28'),
(2, 2, '2025-03-22 20:52:26', '2025-03-22 20:52:26'),
(3, 3, '2025-03-22 20:52:47', '2025-03-22 20:52:47'),
(4, 4, '2025-03-22 20:53:17', '2025-03-22 20:53:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('jsbzLKZ4n3VcYk2Qa4imlP3qL1HOUwRCzFV7uZ9F', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64; rv:128.0) Gecko/20100101 Firefox/128.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia0hHU1NOTWdMZnNhQUxQaUFMSlBuYUVMQW5OS0lMNzhMTmNSaEJjcCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nYXN0b3MiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1743127193);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `stock`
--

CREATE TABLE `stock` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `tienda_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 0,
  `precio_venta` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stock_minimo` int(11) NOT NULL DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `stock`
--

INSERT INTO `stock` (`id`, `producto_id`, `tienda_id`, `cantidad`, `precio_venta`, `created_at`, `updated_at`, `stock_minimo`) VALUES
(1, 4, 1, 2, 4.75, '2025-03-23 00:30:35', '2025-03-23 02:56:03', 10),
(2, 2, 2, 2, 36.01, '2025-03-23 00:32:15', '2025-03-23 00:32:15', 10),
(3, 1, 1, 0, 7.51, '2025-03-26 05:20:08', '2025-03-27 06:16:45', 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `stock_movimientos`
--

CREATE TABLE `stock_movimientos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `tipo` enum('entrada','salida','ajuste') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_movimiento` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `stock_movimientos`
--

INSERT INTO `stock_movimientos` (`id`, `producto_id`, `tienda_id`, `cantidad`, `tipo`, `descripcion`, `fecha_movimiento`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 8, 'entrada', 'Compra #1', '2025-03-22 19:30:35', '2025-03-23 00:30:35', '2025-03-23 00:30:35'),
(2, 2, 2, 2, 'entrada', 'Compra #2', '2025-03-22 19:32:16', '2025-03-23 00:32:16', '2025-03-23 00:32:16'),
(3, 1, 1, 5, 'entrada', 'Compra #3', '2025-03-26 00:20:08', '2025-03-26 05:20:08', '2025-03-26 05:20:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiendas`
--

CREATE TABLE `tiendas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tiendas`
--

INSERT INTO `tiendas` (`id`, `nombre`, `direccion`, `created_at`, `updated_at`, `estado`) VALUES
(1, 'Deposito Apartamento', 'Parque Lefevre', '2025-03-22 15:15:28', '2025-03-22 15:15:28', 1),
(2, 'Pick Up Express', 'Plaza COnordia', '2025-03-22 15:15:39', '2025-03-22 15:15:39', 1),
(3, 'Pick Up Express 2', 'Villa Lucre', '2025-03-22 15:15:50', '2025-03-22 15:15:50', 1),
(4, 'Estacion Pan de Azucar', 'Los Andes San Miguelito', '2025-03-22 15:16:13', '2025-03-22 15:16:13', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `impuesto` decimal(8,2) NOT NULL,
  `numero_comprobante` varchar(255) NOT NULL,
  `tipo_pago` varchar(255) NOT NULL,
  `tienda_id` bigint(20) UNSIGNED NOT NULL,
  `total` decimal(8,2) NOT NULL,
  `monto_pagado` decimal(8,2) NOT NULL DEFAULT 0.00,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `cliente_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `comprobante_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `fecha_hora`, `impuesto`, `numero_comprobante`, `tipo_pago`, `tienda_id`, `total`, `monto_pagado`, `estado`, `cliente_id`, `user_id`, `comprobante_id`, `created_at`, `updated_at`) VALUES
(1, '2025-03-22 21:14:58', 0.76, '1', 'credito', 1, 5.51, 3.00, 1, 1, NULL, NULL, '2025-03-23 02:15:44', '2025-03-23 02:15:44'),
(2, '2025-03-22 21:55:27', 3.80, '2221', 'credito', 1, 27.55, 12.00, 1, 2, NULL, NULL, '2025-03-23 02:56:03', '2025-03-23 02:56:03'),
(8, '2025-03-26 00:36:11', 1.20, '11', 'contado', 1, 8.71, 5.00, 1, 1, NULL, NULL, '2025-03-26 06:09:22', '2025-03-26 06:09:22'),
(10, '2025-03-27 00:35:31', 3.60, '03113', 'credito', 1, 26.13, 6.00, 1, 3, NULL, NULL, '2025-03-27 05:53:59', '2025-03-27 05:53:59'),
(11, '2025-03-27 01:16:20', 1.20, '909', 'credito', 1, 8.71, 5.00, 1, 2, NULL, NULL, '2025-03-27 06:16:45', '2025-03-27 06:16:45');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta_productos`
--

CREATE TABLE `venta_productos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venta_id` bigint(20) UNSIGNED NOT NULL,
  `producto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `precio_venta` decimal(10,2) NOT NULL,
  `impuesto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `venta_productos`
--

INSERT INTO `venta_productos` (`id`, `venta_id`, `producto_id`, `cantidad`, `precio_venta`, `impuesto`, `descuento`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 1, 4.75, 0.76, 0.00, NULL, NULL),
(2, 2, 4, 5, 4.75, 3.80, 0.00, NULL, NULL),
(3, 10, 1, 3, 7.51, 3.60, 0.00, NULL, NULL),
(4, 11, 1, 1, 7.51, 1.20, 0.00, '2025-03-27 06:16:45', '2025-03-27 06:16:45');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `abonoscpp`
--
ALTER TABLE `abonoscpp`
  ADD PRIMARY KEY (`id`),
  ADD KEY `abonoscpp_cuenta_por_pagar_id_foreign` (`cuenta_por_pagar_id`);

--
-- Indices de la tabla `abonos_cxc`
--
ALTER TABLE `abonos_cxc`
  ADD PRIMARY KEY (`id`),
  ADD KEY `abonos_cxc_cuenta_por_cobrar_id_foreign` (`cuenta_por_cobrar_id`);

--
-- Indices de la tabla `arqueos`
--
ALTER TABLE `arqueos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `arqueos_user_id_foreign` (`user_id`),
  ADD KEY `arqueos_tienda_id_foreign` (`tienda_id`);

--
-- Indices de la tabla `arqueo_de_cajas`
--
ALTER TABLE `arqueo_de_cajas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clientes_persona_id_unique` (`persona_id`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `compras_comprobante_id_foreign` (`comprobante_id`),
  ADD KEY `compras_proveedore_id_foreign` (`proveedor_id`),
  ADD KEY `compras_tienda_id_foreign` (`tienda_id`),
  ADD KEY `compras_egreso_id_foreign` (`egreso_id`),
  ADD KEY `compras_cuentas_por_pagar_id_foreign` (`cuentas_por_pagar_id`);

--
-- Indices de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cuentas_por_cobrar`
--
ALTER TABLE `cuentas_por_cobrar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cuentas_por_cobrar_cliente_id_foreign` (`cliente_id`),
  ADD KEY `cuentas_por_cobrar_venta_id_foreign` (`venta_id`);

--
-- Indices de la tabla `cuentas_por_pagar`
--
ALTER TABLE `cuentas_por_pagar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cuentas_por_pagar_proveedor_id_foreign` (`proveedor_id`),
  ADD KEY `cuentas_por_pagar_compra_id_foreign` (`compra_id`);

--
-- Indices de la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalle_compras_compra_id_foreign` (`compra_id`),
  ADD KEY `detalle_compras_producto_id_foreign` (`producto_id`);

--
-- Indices de la tabla `detalle_proformas`
--
ALTER TABLE `detalle_proformas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalle_proformas_proforma_id_foreign` (`proforma_id`),
  ADD KEY `detalle_proformas_producto_id_foreign` (`producto_id`);

--
-- Indices de la tabla `documentos`
--
ALTER TABLE `documentos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `egresos`
--
ALTER TABLE `egresos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `egresos_compra_id_foreign` (`compra_id`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `empleados_cedula_unique` (`cedula`),
  ADD KEY `empleados_tienda_id_foreign` (`tienda_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `gastos`
--
ALTER TABLE `gastos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gastos_tienda_id_foreign` (`tienda_id`),
  ADD KEY `gastos_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `horas_extras`
--
ALTER TABLE `horas_extras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `horas_extras_empleado_id_foreign` (`empleado_id`);

--
-- Indices de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ingresos_venta_id_foreign` (`venta_id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `nomina`
--
ALTER TABLE `nomina`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nomina_empleado_id_foreign` (`empleado_id`),
  ADD KEY `nomina_tienda_id_foreign` (`tienda_id`),
  ADD KEY `nomina_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `personas`
--
ALTER TABLE `personas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personas_documento_id_foreign` (`documento_id`);

--
-- Indices de la tabla `presentaciones`
--
ALTER TABLE `presentaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `productos_categoria_id_foreign` (`categoria_id`),
  ADD KEY `productos_marca_id_foreign` (`marca_id`),
  ADD KEY `productos_presentacion_id_foreign` (`presentacion_id`);

--
-- Indices de la tabla `producto_venta`
--
ALTER TABLE `producto_venta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `producto_venta_venta_id_foreign` (`venta_id`),
  ADD KEY `producto_venta_producto_id_foreign` (`producto_id`);

--
-- Indices de la tabla `proformas`
--
ALTER TABLE `proformas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proformas_cliente_id_foreign` (`cliente_id`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `proveedores_persona_id_unique` (`persona_id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_producto_id_foreign` (`producto_id`),
  ADD KEY `stock_tienda_id_foreign` (`tienda_id`);

--
-- Indices de la tabla `stock_movimientos`
--
ALTER TABLE `stock_movimientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_stock_movimientos_producto` (`producto_id`),
  ADD KEY `fk_stock_movimientos_tienda` (`tienda_id`);

--
-- Indices de la tabla `tiendas`
--
ALTER TABLE `tiendas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ventas_cliente_id_foreign` (`cliente_id`),
  ADD KEY `ventas_user_id_foreign` (`user_id`),
  ADD KEY `ventas_comprobante_id_foreign` (`comprobante_id`),
  ADD KEY `ventas_tienda_id_foreign` (`tienda_id`);

--
-- Indices de la tabla `venta_productos`
--
ALTER TABLE `venta_productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `venta_productos_venta_id_foreign` (`venta_id`),
  ADD KEY `venta_productos_producto_id_foreign` (`producto_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `abonoscpp`
--
ALTER TABLE `abonoscpp`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `abonos_cxc`
--
ALTER TABLE `abonos_cxc`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `arqueos`
--
ALTER TABLE `arqueos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `arqueo_de_cajas`
--
ALTER TABLE `arqueo_de_cajas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cuentas_por_cobrar`
--
ALTER TABLE `cuentas_por_cobrar`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `cuentas_por_pagar`
--
ALTER TABLE `cuentas_por_pagar`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `detalle_proformas`
--
ALTER TABLE `detalle_proformas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `documentos`
--
ALTER TABLE `documentos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `egresos`
--
ALTER TABLE `egresos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `gastos`
--
ALTER TABLE `gastos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `horas_extras`
--
ALTER TABLE `horas_extras`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT de la tabla `nomina`
--
ALTER TABLE `nomina`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `personas`
--
ALTER TABLE `personas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `presentaciones`
--
ALTER TABLE `presentaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `producto_venta`
--
ALTER TABLE `producto_venta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `proformas`
--
ALTER TABLE `proformas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `stock`
--
ALTER TABLE `stock`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `stock_movimientos`
--
ALTER TABLE `stock_movimientos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tiendas`
--
ALTER TABLE `tiendas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `venta_productos`
--
ALTER TABLE `venta_productos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `abonoscpp`
--
ALTER TABLE `abonoscpp`
  ADD CONSTRAINT `abonoscpp_cuenta_por_pagar_id_foreign` FOREIGN KEY (`cuenta_por_pagar_id`) REFERENCES `cuentas_por_pagar` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `abonos_cxc`
--
ALTER TABLE `abonos_cxc`
  ADD CONSTRAINT `abonos_cxc_cuenta_por_cobrar_id_foreign` FOREIGN KEY (`cuenta_por_cobrar_id`) REFERENCES `cuentas_por_cobrar` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `arqueos`
--
ALTER TABLE `arqueos`
  ADD CONSTRAINT `arqueos_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`),
  ADD CONSTRAINT `arqueos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_persona_id_foreign` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_comprobante_id_foreign` FOREIGN KEY (`comprobante_id`) REFERENCES `comprobantes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `compras_cuentas_por_pagar_id_foreign` FOREIGN KEY (`cuentas_por_pagar_id`) REFERENCES `cuentas_por_pagar` (`id`),
  ADD CONSTRAINT `compras_egreso_id_foreign` FOREIGN KEY (`egreso_id`) REFERENCES `egresos` (`id`),
  ADD CONSTRAINT `compras_proveedore_id_foreign` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `compras_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`);

--
-- Filtros para la tabla `cuentas_por_cobrar`
--
ALTER TABLE `cuentas_por_cobrar`
  ADD CONSTRAINT `cuentas_por_cobrar_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `cuentas_por_cobrar_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `cuentas_por_pagar`
--
ALTER TABLE `cuentas_por_pagar`
  ADD CONSTRAINT `cuentas_por_pagar_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cuentas_por_pagar_proveedor_id_foreign` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD CONSTRAINT `detalle_compras_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_compras_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `detalle_proformas`
--
ALTER TABLE `detalle_proformas`
  ADD CONSTRAINT `detalle_proformas_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `detalle_proformas_proforma_id_foreign` FOREIGN KEY (`proforma_id`) REFERENCES `proformas` (`id`);

--
-- Filtros para la tabla `egresos`
--
ALTER TABLE `egresos`
  ADD CONSTRAINT `egresos_compra_id_foreign` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD CONSTRAINT `empleados_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`);

--
-- Filtros para la tabla `gastos`
--
ALTER TABLE `gastos`
  ADD CONSTRAINT `gastos_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`),
  ADD CONSTRAINT `gastos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `horas_extras`
--
ALTER TABLE `horas_extras`
  ADD CONSTRAINT `horas_extras_empleado_id_foreign` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`);

--
-- Filtros para la tabla `ingresos`
--
ALTER TABLE `ingresos`
  ADD CONSTRAINT `ingresos_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `nomina`
--
ALTER TABLE `nomina`
  ADD CONSTRAINT `nomina_empleado_id_foreign` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`),
  ADD CONSTRAINT `nomina_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`),
  ADD CONSTRAINT `nomina_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `personas`
--
ALTER TABLE `personas`
  ADD CONSTRAINT `personas_documento_id_foreign` FOREIGN KEY (`documento_id`) REFERENCES `documentos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_categoria_id_foreign` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `productos_marca_id_foreign` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`),
  ADD CONSTRAINT `productos_presentacion_id_foreign` FOREIGN KEY (`presentacion_id`) REFERENCES `presentaciones` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `producto_venta`
--
ALTER TABLE `producto_venta`
  ADD CONSTRAINT `producto_venta_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `producto_venta_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `proformas`
--
ALTER TABLE `proformas`
  ADD CONSTRAINT `proformas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`);

--
-- Filtros para la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD CONSTRAINT `proveedores_persona_id_foreign` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `stock_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `stock_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`);

--
-- Filtros para la tabla `stock_movimientos`
--
ALTER TABLE `stock_movimientos`
  ADD CONSTRAINT `fk_stock_movimientos_producto` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_stock_movimientos_tienda` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_comprobante_id_foreign` FOREIGN KEY (`comprobante_id`) REFERENCES `comprobantes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventas_tienda_id_foreign` FOREIGN KEY (`tienda_id`) REFERENCES `tiendas` (`id`),
  ADD CONSTRAINT `ventas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `venta_productos`
--
ALTER TABLE `venta_productos`
  ADD CONSTRAINT `venta_productos_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `venta_productos_venta_id_foreign` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
