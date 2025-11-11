-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-10-2025 a las 18:40:15
-- Versión del servidor: 8.0.39
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `montacargas1_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `tress` int UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `depto` varchar(50) DEFAULT NULL,
  `area` varchar(50) DEFAULT NULL,
  `rol` varchar(100) DEFAULT NULL,
  `status` enum('ACTIVO','INACTIVO') DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`tress`, `nombre`, `depto`, `area`, `rol`, `status`) VALUES
(1234, 'Andree Cardenas', 'ingenieria', 'mantenimiento', 'lider de mantenimiento', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inspeccion`
--

CREATE TABLE `inspeccion` (
  `id` bigint UNSIGNED NOT NULL,
  `montacargas_id` int UNSIGNED NOT NULL,
  `turno_id` tinyint UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `horimetro_inicio` bigint UNSIGNED NOT NULL,
  `horimetro_fin` bigint UNSIGNED DEFAULT NULL,
  `observaciones` text,
  `operador_reporta` varchar(100) DEFAULT NULL,
  `operador_id` int UNSIGNED DEFAULT NULL,
  `coordinador` varchar(100) DEFAULT NULL,
  `coordinador_id` int UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `inspeccion`
--

INSERT INTO `inspeccion` (`id`, `montacargas_id`, `turno_id`, `fecha`, `hora`, `horimetro_inicio`, `horimetro_fin`, `observaciones`, `operador_reporta`, `operador_id`, `coordinador`, `coordinador_id`) VALUES
(1, 1, 2, '2025-07-01', '09:35:00', 1111, 2222, 'Comentarios', 'Martinez Pablo', NULL, 'Perez Juan', NULL),
(2, 1, 1, '2025-07-01', '10:16:00', 4444, 1, 'Comentarios', 'Juan Pérez', 1, 'Perez Juan', NULL),
(3, 16, 3, '2025-07-01', '12:01:00', 321, 2222, 'Comentarios', 'Juan Pérez', 1, 'Perez Juan', NULL),
(4, 5, 1, '2025-07-01', '13:53:00', 1111, 2222, 'Comentarios', 'Juan Pérez', 1, 'Perez Juan', NULL),
(5, 2, 1, '2025-07-01', '13:53:00', 1, 2222, 'Comentarios', 'Juan Pérez', 1, 'Perez Juan', NULL),
(6, 2, 2, '2025-07-01', '14:02:00', 1, 2, '', 'Juan Pérez', 1, 'Perez Juan', NULL),
(7, 2, 3, '2025-07-01', '14:02:00', 2, 2, '', 'Juan Pérez', 1, 'Perez Juan', NULL),
(8, 1, 1, '2025-07-01', '14:08:00', 1, 2, '', 'Juan Pérez', 1, 'Perez Juan', NULL),
(9, 10, 2, '2025-07-01', '14:08:00', 2, 2, '', 'Juan Pérez', 1, 'Perez Juan', NULL),
(10, 17, 3, '2025-07-02', '09:04:00', 1111, 2222, '', 'Juan Pérez', 1, 'Perez Juan', NULL),
(11, 19, 2, '2025-07-02', '09:11:00', 1111, 2, '', 'Juan Pérez', 1, 'Perez Juan', NULL),
(12, 16, 3, '2025-07-02', '09:29:00', 1111, 2, 'Comentarios', 'Juan Pérez', 1, 'Nunez Antonio', NULL),
(13, 16, 2, '2025-07-02', '13:16:00', 1111, 2222, 'Comentarios', 'Martinez Pablo', 3, 'Nunez Antonio', NULL),
(14, 1, 1, '2025-07-03', '10:23:00', 1123, 2, '', 'Juan Pérez', 1, 'Nunez Antonio', NULL),
(15, 13, 1, '2025-07-11', '12:43:00', 1111, 2222, 'asdasdasdas', 'Martinez Pablo', 3, NULL, NULL),
(16, 2, 1, '2025-07-11', '14:01:00', 1111, 2222, '', 'Martinez Pablo', 3, NULL, NULL),
(17, 23, 3, '2025-07-14', '12:00:00', 1111, 2222, '', 'Martinez Pablo', 3, NULL, NULL),
(18, 1, 3, '2025-07-15', '10:44:00', 1111, 2222, '', 'Juan Pérez', 1, NULL, NULL),
(19, 2, 2, '2025-07-15', '10:45:00', 1111, 2222, '', 'Juan Pérez', 1, NULL, NULL),
(20, 3, 1, '2025-07-16', '11:13:00', 1111, 2222, '', 'Juan Pérez', 1, NULL, NULL),
(21, 2, 2, '2025-07-16', '11:14:00', 1111, 2222, '', 'Martinez Pablo', 3, NULL, NULL),
(22, 3, 3, '2025-07-17', '09:00:00', 1, 111, '', 'Martinez Pablo', 3, NULL, NULL),
(23, 2, 1, '2025-07-17', '09:08:00', 1, 1, '', 'Martinez Pablo', 3, NULL, NULL),
(24, 2, 1, '2025-07-17', '09:14:00', 1, 2, '', 'Martinez Pablo', 3, NULL, NULL),
(25, 2, 1, '2025-07-17', '09:14:00', 1, 111111, '', 'Martinez Pablo', 3, NULL, NULL),
(26, 2, 1, '2025-07-17', '11:23:00', 1, NULL, '', 'Martinez Pablo', 3, NULL, NULL),
(27, 2, 1, '2025-07-17', '11:50:00', 1, 88, '', 'Juan Pérez', 1, NULL, NULL),
(28, 4, 2, '2025-07-17', '11:51:00', 1, NULL, '', 'Juan Pérez', 1, NULL, NULL),
(29, 19, 1, '2025-07-17', '13:18:00', 10, NULL, '', 'Martinez Pablo', 3, 'Nunez Antonio', NULL),
(30, 2, 3, '2025-07-18', '11:26:00', 1, NULL, '', 'Martinez Pablo', 3, NULL, NULL),
(31, 4, 1, '2025-10-10', '08:33:00', 1, NULL, 'parte de arriba esta rayado', 'Juan Pérez', 1, NULL, NULL),
(32, 20, 2, '2025-10-10', '08:45:00', 111, 1, 'no hay problema', 'Martinez Pablo', 3, NULL, NULL),
(33, 1, 3, '2025-10-10', '08:48:00', 4, NULL, '', 'Martinez Pablo', 3, NULL, NULL),
(34, 1, 1, '2025-10-22', '16:35:00', 4, 2, '', 'Martinez Pablo', 3, NULL, NULL),
(35, 1, 1, '2025-10-24', '14:21:00', 3, 2, '', 'Martinez Pablo', 3, NULL, NULL),
(36, 14, 1, '2025-10-24', '14:53:00', 1256, 2788, 'carga baja', 'Martinez Pablo', 3, NULL, NULL),
(37, 5, 3, '2025-10-24', '15:51:00', 123, 2, '', 'Martinez Pablo', 3, NULL, NULL),
(38, 1, 1, '2025-10-27', '14:19:00', 1234, 62323, '', 'Martinez Pablo', 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimiento`
--

CREATE TABLE `mantenimiento` (
  `id` bigint UNSIGNED NOT NULL,
  `montacargas_id` int UNSIGNED NOT NULL,
  `turno_id` tinyint UNSIGNED NOT NULL,
  `operador_id` int UNSIGNED NOT NULL,
  `operador_recibe` varchar(100) DEFAULT NULL,
  `fecha_recibe` date NOT NULL,
  `hora_recibe` time NOT NULL,
  `responsable_entrega` varchar(100) DEFAULT NULL,
  `fecha_entrega` date DEFAULT NULL,
  `hora_entrega` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `mantenimiento`
--

INSERT INTO `mantenimiento` (`id`, `montacargas_id`, `turno_id`, `operador_id`, `operador_recibe`, `fecha_recibe`, `hora_recibe`, `responsable_entrega`, `fecha_entrega`, `hora_entrega`) VALUES
(1, 4, 2, 6, 'Tostado Jorge', '2025-07-18', '10:29:00', NULL, NULL, NULL),
(2, 15, 3, 5, 'Juarez Oscar', '2025-07-18', '10:33:00', 'Andree Cardenas', '2025-10-10', '11:59:10'),
(3, 11, 1, 6, 'Tostado Jorge', '2025-07-18', '10:38:00', NULL, NULL, NULL),
(4, 18, 2, 6, 'Tostado Jorge', '2025-07-18', '10:39:00', NULL, NULL, NULL),
(5, 1, 2, 5, 'Juarez Oscar', '2025-10-10', '11:59:00', 'Andree Cardenas', '2025-10-10', '12:00:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `montacargas`
--

CREATE TABLE `montacargas` (
  `id` int UNSIGNED NOT NULL,
  `numero` varchar(50) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `depto` varchar(50) DEFAULT NULL,
  `accesorio` varchar(30) DEFAULT NULL,
  `tipo` enum('Electrico','Gas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `montacargas`
--

INSERT INTO `montacargas` (`id`, `numero`, `marca`, `depto`, `accesorio`, `tipo`) VALUES
(1, '1', 'Crown', 'Shipping', 'Clamp', 'Electrico'),
(2, '2', 'Crown', 'Shipping', 'Picos', 'Electrico'),
(3, '3', 'Crown', 'Shipping', 'Clamp', 'Electrico'),
(4, '4', 'Crown', 'Produccion', 'Clamp', 'Electrico'),
(5, '5', 'Crown', 'Shipping', 'Clamp', 'Electrico'),
(6, '6', 'Crown', 'Shipping', 'Clamp', 'Electrico'),
(7, '7', 'Crown', 'Produccion', 'Picos', 'Electrico'),
(8, '8', 'Crown', 'Produccion', 'Picos', 'Electrico'),
(9, '9', 'Crown', 'Recibo', 'Picos', 'Electrico'),
(10, '10', 'Crown', 'Shipping', 'Picos', 'Electrico'),
(11, '11', 'Crown', 'Shipping', 'Picos', 'Electrico'),
(12, '12', 'BYD', 'Planeacion', 'Picos', 'Electrico'),
(13, '13', 'BYD', 'Recibo', 'Picos', 'Electrico'),
(14, '14', 'BYD', 'Shipping', 'Picos', 'Electrico'),
(15, '15', 'BYD', 'Shipping', 'Clamp', 'Electrico'),
(16, '16', 'Toyota', 'Taller', 'Picos', 'Gas'),
(17, '17', 'Toyota', 'Shipping', 'Picos', 'Gas'),
(18, '18', 'Toyota', 'Produccion', 'Picos', 'Gas'),
(19, '19', 'Toyota', 'Shipping', 'Clamp', 'Gas'),
(20, '20', 'BYD', 'Produccion', 'Picos', 'Electrico'),
(21, '21', 'Crown', 'Recibo', 'Picos', 'Electrico'),
(22, '22', 'Crown', 'Produccion', 'Picos', 'Electrico'),
(23, 'CAT 18000', 'CAT', 'Recibo', 'Picos', 'Gas'),
(24, 'CAT 30000', 'CAT', 'Recibo', 'Picos', 'Gas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `preguntas`
--

CREATE TABLE `preguntas` (
  `id` smallint UNSIGNED NOT NULL,
  `seccion` varchar(40) NOT NULL,
  `etiqueta` varchar(255) NOT NULL,
  `codigo` varchar(255) NOT NULL,
  `tipo` enum('checkbox','slider') NOT NULL,
  `slider_min` tinyint DEFAULT NULL,
  `slider_max` tinyint DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `preguntas`
--

INSERT INTO `preguntas` (`id`, `seccion`, `etiqueta`, `codigo`, `tipo`, `slider_min`, `slider_max`) VALUES
(1, 'Electrico', 'Nivel de carga de batería', 'carga_bateria_electrico', 'slider', 0, 100),
(2, 'Electrico', 'Funcionamiento de botón de paro de emergencia', 'boton_emergencia_electrico', 'checkbox', NULL, NULL),
(3, 'Electrico', 'Condiciones de terminales de conexión y tapas para cargador', 'terminales_electrico', 'checkbox', NULL, NULL),
(4, 'Gas', 'Nivel de gas en tanque', 'nivel_gas', 'slider', 0, 100),
(5, 'Gas', 'Condiciones de terminales de bateria', 'terminales_gas', 'checkbox', NULL, NULL),
(6, 'Gas', 'Condiciones de cables de batería', 'cables_gas', 'checkbox', NULL, NULL),
(7, 'Gas', 'Nivel de aceite de motor', 'aceite_motor_gas', 'checkbox', NULL, NULL),
(8, 'Gas', 'Nivel de agua en depósito', 'agua_deposito_gas', 'checkbox', NULL, NULL),
(9, 'Gas', 'Detección de fuga de gas', 'fuga_gas', 'checkbox', NULL, NULL),
(10, 'Gas', 'Detección de fuga de agua', 'fuga_agua_gas', 'checkbox', NULL, NULL),
(11, 'Clamp', 'Condiciones de recubrimiento interior de hule', 'recubrimientos_clamp', 'checkbox', NULL, NULL),
(12, 'Clamp', 'Daños en parte metálica, golpes, grietas, dobleces', 'daños_clamp', 'checkbox', NULL, NULL),
(13, 'Clamp', 'Tornillos, tuercas, pernos, pasadores en su lugar', 'tornillos_clamp', 'checkbox', NULL, NULL),
(14, 'Clamp', 'Marcas de referencia para toma de producto', 'marcas_clamp', 'checkbox', NULL, NULL),
(15, 'Clamp', 'Buscar exceso de juego o movimiento irregular en el mecanismo', 'juego_clamp', 'checkbox', NULL, NULL),
(16, 'Cuchillas', 'Cuchillas niveladas', 'cuchillas_nivel_cuchillas', 'checkbox', NULL, NULL),
(17, 'Cuchillas', 'Cuchillas libres de grietas, golpes, daños', 'cuchillas_daños_cuchillas', 'checkbox', NULL, NULL),
(18, 'Torre', 'Revisión de posibles fracturas en la torre', 'fracturas_torre', 'checkbox', NULL, NULL),
(19, 'Torre', 'Revisión de cadenas', 'cadenas_torre', 'checkbox', NULL, NULL),
(20, 'Torre', 'Revisión de mangueras del sistema hidráulico', 'mangueras_torre', 'checkbox', NULL, NULL),
(21, 'Torre', 'Revisión de tornillos de parrilla de carga', 'tornillos_torre', 'checkbox', NULL, NULL),
(22, 'Torre', 'Daños a la carrocería del montacargas', 'daños_torre', 'checkbox', NULL, NULL),
(23, 'Torre', 'Limpieza del equipo', 'limpieza_torre', 'checkbox', NULL, NULL),
(24, 'General', 'Estado físico y funcionamiento de tag', 'tag_general', 'checkbox', NULL, NULL),
(25, 'General', 'Funcionamiento de palancas/botones de mando de torre', 'palancas_torre_general', 'checkbox', NULL, NULL),
(26, 'General', 'Operación del freno de pedal', 'freno_general', 'checkbox', NULL, NULL),
(27, 'General', 'Funcionamiento de palanca/botón de freno de mano', 'palanca_freno_general', 'checkbox', NULL, NULL),
(28, 'General', 'Inspeccion del funcionamiento hidráulico', 'funcionamiento_hidraulico_general', 'checkbox', NULL, NULL),
(29, 'General', 'Estado fisico de las llantas', 'estado_llantas_general', 'checkbox', NULL, NULL),
(30, 'Extinguidor', 'Cincho de seguridad en buen estado', 'cincho_extinguidor', 'checkbox', NULL, NULL),
(31, 'Extinguidor', 'Pasador de seguridad en su lugar', 'pasador_extinguidor', 'checkbox', NULL, NULL),
(32, 'Extinguidor', 'Fecha de caducidad vigente', 'fecha_caducidad_extinguidor', 'checkbox', NULL, NULL),
(33, 'Extinguidor', 'Presión en zona verde', 'presion_extinguidor', 'checkbox', NULL, NULL),
(34, 'Otros', 'Espejos retrovisores', 'retrovisores_otros', 'checkbox', NULL, NULL),
(35, 'Otros', 'Condición del asiento, cinturón de seguridad', 'asiento_otros', 'checkbox', NULL, NULL),
(36, 'Otros', 'Funcionamiento de alarma de reversa', 'alarma_otros', 'checkbox', NULL, NULL),
(37, 'Otros', 'Funcionamiento de claxon de seguridad', 'claxon_otros', 'checkbox', NULL, NULL),
(38, 'Otros', 'Funcionamiento de luces de código y luz de alerta para peatones', 'luces_peatones_otros', 'checkbox', NULL, NULL),
(39, 'Otros', 'Funcionamiento de luces delanteras, traseras y direccionales', 'luces_otros', 'checkbox', NULL, NULL),
(40, 'Mantenimiento', 'Cables y conector de bateria', 'cables_bateria', 'checkbox', NULL, NULL),
(41, 'Mantenimiento', 'Desconexion de Bateria de emergencia', 'desconexion_bateria', 'checkbox', NULL, NULL),
(42, 'Mantenimiento', 'Calibrar la presion del clamp, revise la lectura de la presion al recoger la carga completa', 'calibracion_clamp', 'checkbox', NULL, NULL),
(43, 'Mantenimiento', 'Lectura de la presion del clamp', 'presion_clamp', 'checkbox', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamos`
--

CREATE TABLE `prestamos` (
  `id` bigint UNSIGNED NOT NULL,
  `inspeccion_id` bigint UNSIGNED NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `operador_id` int UNSIGNED NOT NULL,
  `montacargas_id` int UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `hora_inicio_sistema` time DEFAULT NULL,
  `hora_inicio_usuario` time DEFAULT NULL,
  `hora_final_sistema` time DEFAULT NULL,
  `hora_final_usuario` time DEFAULT NULL,
  `comentarios` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `prestamos`
--

INSERT INTO `prestamos` (`id`, `inspeccion_id`, `nombre`, `operador_id`, `montacargas_id`, `fecha`, `hora_inicio_sistema`, `hora_inicio_usuario`, `hora_final_sistema`, `hora_final_usuario`, `comentarios`) VALUES
(1, 15, 'Martinez Pablo', 3, 13, '2025-07-11', '13:35:40', NULL, '13:35:46', '13:35:45', ''),
(2, 15, 'Martinez Pablo', 3, 13, '2025-07-11', '13:38:51', NULL, '14:01:37', '14:01:36', ''),
(3, 15, 'Martinez Pablo', 3, 13, '2025-07-11', '14:02:16', NULL, '14:08:46', '14:08:44', ''),
(4, 15, 'Juan Pérez', 1, 13, '2025-07-15', '10:42:50', NULL, '10:45:24', '10:45:23', 'asdasd'),
(5, 16, 'Juan Pérez', 1, 2, '2025-07-15', '10:42:56', NULL, '10:43:41', '10:43:40', 'sdasd'),
(6, 16, 'Juan Pérez', 1, 2, '2025-07-15', '10:43:36', NULL, '10:43:45', '10:43:42', 'asdasdasd'),
(7, 19, 'Juan Pérez', 1, 2, '2025-07-15', '11:03:17', NULL, NULL, NULL, ''),
(8, 19, 'Martinez Pablo', 3, 2, '2025-07-16', '11:13:22', NULL, NULL, NULL, ''),
(9, 18, 'Martinez Pablo', 3, 1, '2025-07-16', '11:30:25', NULL, NULL, NULL, ''),
(10, 25, 'Martinez Pablo', 3, 2, '2025-07-17', '09:57:02', NULL, '10:00:49', '10:00:49', ''),
(11, 25, 'Martinez Pablo', 3, 2, '2025-07-17', '10:00:56', NULL, NULL, NULL, ''),
(12, 25, 'Martinez Pablo', 3, 2, '2025-07-17', '10:02:56', NULL, NULL, NULL, ''),
(13, 26, 'Martinez Pablo', 3, 2, '2025-07-17', '11:27:24', NULL, NULL, NULL, ''),
(14, 26, 'Martinez Pablo', 3, 2, '2025-07-17', '11:45:19', NULL, NULL, NULL, ''),
(15, 27, 'Juan Pérez', 1, 2, '2025-07-17', '12:01:35', NULL, NULL, NULL, ''),
(16, 26, 'Juan Pérez', 1, 2, '2025-07-17', '12:01:41', NULL, NULL, NULL, ''),
(17, 29, 'Martinez Pablo', 3, 19, '2025-07-17', '13:21:56', NULL, '14:15:46', '14:15:45', ''),
(18, 33, 'Juan Pérez', 1, 1, '2025-10-10', '11:02:00', NULL, NULL, NULL, ''),
(19, 34, 'Martinez Pablo', 3, 1, '2025-10-24', '14:25:02', NULL, NULL, NULL, ''),
(20, 28, 'Martinez Pablo', 3, 4, '2025-10-24', '14:58:45', NULL, NULL, NULL, ''),
(21, 36, 'Martinez Pablo', 3, 14, '2025-10-24', '15:09:23', NULL, NULL, NULL, ''),
(22, 37, 'Martinez Pablo', 3, 5, '2025-10-24', '15:51:53', NULL, NULL, NULL, ''),
(23, 38, 'Martinez Pablo', 3, 1, '2025-10-27', '14:20:44', NULL, '14:20:57', '14:20:57', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_inspeccion`
--

CREATE TABLE `respuestas_inspeccion` (
  `id` bigint UNSIGNED NOT NULL,
  `inspeccion_id` bigint UNSIGNED NOT NULL,
  `pregunta_id` smallint UNSIGNED NOT NULL,
  `valor_bool` tinyint DEFAULT NULL,
  `valor_slider` tinyint DEFAULT NULL,
  `comentario` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `respuestas_inspeccion`
--

INSERT INTO `respuestas_inspeccion` (`id`, `inspeccion_id`, `pregunta_id`, `valor_bool`, `valor_slider`, `comentario`) VALUES
(1, 1, 1, NULL, 28, NULL),
(2, 1, 2, 1, NULL, '1'),
(3, 1, 15, 1, NULL, '2'),
(4, 1, 23, 1, NULL, '3'),
(5, 1, 34, 1, NULL, '4'),
(6, 2, 1, NULL, 18, NULL),
(7, 2, 2, 1, NULL, '1'),
(8, 2, 17, 1, NULL, '2'),
(9, 3, 4, NULL, 31, NULL),
(10, 3, 5, 1, NULL, '1'),
(11, 3, 16, 1, NULL, '2'),
(12, 3, 39, 1, NULL, '3'),
(13, 4, 1, NULL, 33, NULL),
(14, 4, 2, 1, NULL, '1'),
(15, 4, 3, 1, NULL, '2'),
(16, 5, 1, NULL, 22, NULL),
(17, 5, 2, 1, NULL, '1'),
(18, 6, 1, NULL, 38, NULL),
(19, 7, 1, NULL, 50, NULL),
(20, 8, 1, NULL, 50, NULL),
(21, 9, 1, NULL, 50, NULL),
(22, 10, 4, NULL, 26, NULL),
(23, 10, 2, 1, NULL, ''),
(24, 10, 3, 1, NULL, ''),
(25, 10, 5, 1, NULL, ''),
(26, 10, 6, 1, NULL, ''),
(27, 10, 11, 1, NULL, ''),
(28, 10, 12, 1, NULL, ''),
(29, 10, 15, 1, NULL, ''),
(30, 10, 17, 1, NULL, ''),
(31, 11, 4, NULL, 50, NULL),
(32, 12, 4, NULL, 17, NULL),
(33, 12, 5, 1, NULL, ''),
(34, 12, 28, 1, NULL, ''),
(35, 13, 4, NULL, 22, NULL),
(36, 13, 5, 1, NULL, ''),
(37, 13, 29, 1, NULL, ''),
(38, 14, 1, NULL, 35, NULL),
(39, 14, 2, 1, NULL, ''),
(40, 15, 1, NULL, 47, NULL),
(41, 15, 2, 1, NULL, 'asdasd'),
(42, 15, 3, 1, NULL, 'asdasdas'),
(43, 16, 1, NULL, 50, NULL),
(44, 17, 4, NULL, 28, NULL),
(45, 17, 23, 1, NULL, ''),
(46, 18, 1, NULL, 50, NULL),
(47, 18, 2, 1, NULL, ''),
(48, 19, 1, NULL, 50, NULL),
(49, 20, 1, NULL, 50, NULL),
(50, 21, 1, NULL, 50, NULL),
(51, 22, 1, NULL, 50, NULL),
(52, 23, 1, NULL, 50, NULL),
(53, 24, 1, NULL, 50, NULL),
(54, 25, 1, NULL, 50, NULL),
(55, 26, 1, NULL, 50, NULL),
(56, 27, 1, NULL, 50, NULL),
(57, 28, 1, NULL, 50, NULL),
(58, 29, 4, NULL, 50, NULL),
(59, 29, 24, 1, NULL, ''),
(60, 30, 1, NULL, 50, NULL),
(61, 31, 1, NULL, 59, NULL),
(62, 32, 1, NULL, 100, NULL),
(63, 33, 1, NULL, 55, NULL),
(64, 34, 1, NULL, 83, NULL),
(65, 34, 16, 1, NULL, ',jf,sjfkjskfjs'),
(66, 34, 19, 1, NULL, 'falta de lubrica'),
(67, 35, 1, NULL, 100, NULL),
(68, 36, 1, NULL, 7, NULL),
(69, 37, 1, NULL, 100, NULL),
(70, 38, 1, NULL, 100, NULL),
(71, 38, 28, 1, NULL, 'gs');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_mantenimiento`
--

CREATE TABLE `respuestas_mantenimiento` (
  `id` bigint UNSIGNED NOT NULL,
  `mantenimiento_id` bigint UNSIGNED NOT NULL,
  `pregunta_id` smallint UNSIGNED NOT NULL,
  `valor_bool` tinyint DEFAULT NULL,
  `comentario` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `respuestas_mantenimiento`
--

INSERT INTO `respuestas_mantenimiento` (`id`, `mantenimiento_id`, `pregunta_id`, `valor_bool`, `comentario`) VALUES
(1, 1, 40, 1, '1'),
(2, 2, 40, 1, '1'),
(3, 2, 43, 1, '2'),
(4, 1, 40, 1, 'a');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` tinyint UNSIGNED NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `codigo`, `nombre`) VALUES
(1, 'operador', 'Operador'),
(2, 'coordinador', 'Coordinador'),
(3, 'mantenimiento', 'Mantenimiento'),
(4, 'seguridadhigiene ', 'Seguridadhigiene ');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turnos`
--

CREATE TABLE `turnos` (
  `id` tinyint UNSIGNED NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `status` enum('ACTIVO','BORRADO','SUSPENDIDO') DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `turnos`
--

INSERT INTO `turnos` (`id`, `nombre`, `status`) VALUES
(1, 'Diurno', 'ACTIVO'),
(2, 'Nocturno', 'ACTIVO'),
(3, 'L-V', 'ACTIVO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int UNSIGNED NOT NULL,
  `usuario` varchar(30) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `password` varchar(40) NOT NULL,
  `rol` varchar(100) NOT NULL,
  `status` enum('ACTIVO','INACTIVO') DEFAULT 'ACTIVO',
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datospara la tabla `usuarios`
--  se mofico esta base de datos el dia 7 noviembre para para eliminar dos tablas de roles

INSERT INTO `usuarios` (`id`, `usuario`, `nombre`, `password`, `status`, `creado_en`) VALUES
(1, 'juanp', 'Juan Pérez', '1234', 'Operador', 'ACTIVO', '2025-06-30 17:14:12'),
(2, 'perezj', 'Perez Juan', '4321', 'Operador',  'ACTIVO', '2025-06-30 20:33:47'),
(3, 'martinezp', 'Martinez Pablo', '1234', 'Coordinador', 'ACTIVO', '2025-07-01 16:05:44'),
(4, 'nuneza', 'Nunez Antonio', '1234','Coordinador',  'ACTIVO', '2025-07-02 20:18:56'),
(5, 'juarezo', 'Juarez Oscar', '1234', 'Mantenimiento', 'ACTIVO', '2025-07-11 17:57:02'),
(6, 'tostadoj', 'Tostado Jorge', '1234', 'Mantenimiento',  'ACTIVO', '2025-07-18 17:16:18'),
(7, 'dorantesA', 'Alejandro Dorantes', '1234', 'Admisnistrador', 'ACTIVO', '2025-10-09 15:23:25');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_rol`
--

CREATE TABLE `usuario_rol` (
  `usuario_id` int UNSIGNED NOT NULL,
  `rol_id` tinyint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuario_rol`
--

INSERT INTO `usuario_rol` (`usuario_id`, `rol_id`) VALUES
(1, 1),
(3, 1),
(2, 2),
(4, 2),
(5, 3),
(6, 3),
(7, 4);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`tress`);

--
-- Indices de la tabla `inspeccion`
--
ALTER TABLE `inspeccion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fecha` (`fecha`),
  ADD KEY `operador_id` (`operador_id`),
  ADD KEY `coordinador_id` (`coordinador_id`);

--
-- Indices de la tabla `mantenimiento`
--
ALTER TABLE `mantenimiento`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `montacargas`
--
ALTER TABLE `montacargas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero` (`numero`);

--
-- Indices de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_insp` (`inspeccion_id`);

--
-- Indices de la tabla `respuestas_inspeccion`
--
ALTER TABLE `respuestas_inspeccion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `respuestas_mantenimiento`
--
ALTER TABLE `respuestas_mantenimiento`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `usuario_rol`
--
ALTER TABLE `usuario_rol`
  ADD PRIMARY KEY (`usuario_id`,`rol_id`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `inspeccion`
--
ALTER TABLE `inspeccion`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `mantenimiento`
--
ALTER TABLE `mantenimiento`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `montacargas`
--
ALTER TABLE `montacargas`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  MODIFY `id` smallint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `respuestas_inspeccion`
--
ALTER TABLE `respuestas_inspeccion`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT de la tabla `respuestas_mantenimiento`
--
ALTER TABLE `respuestas_mantenimiento`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
