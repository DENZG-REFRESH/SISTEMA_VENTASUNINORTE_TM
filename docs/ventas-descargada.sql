-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 21-12-2026 a las 21:40:47
-- Versión del servidor: 10.11.19-MariaDB
-- Versión de PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ventas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_producto`
--

CREATE TABLE `tm_producto` (
  `prod_id` int(11) NOT NULL,
  `prod_nom` varchar(150) NOT NULL,
  `fech_crea` datetime NOT NULL,
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `tm_producto`
--

INSERT INTO `tm_producto` (`prod_id`, `prod_nom`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(1, 'leche', '2026-12-06 20:09:04', NULL, '2026-12-06 20:54:02', 0),
(2, 'leche', '2026-12-06 20:55:34', NULL, '2026-12-06 20:55:39', 0),
(3, 'leche', '2026-12-06 20:55:55', NULL, '2026-12-06 20:56:00', 0),
(4, 'gaseosa cocacola 2L', '2026-12-06 20:56:04', NULL, '2026-12-06 20:56:06', 0),
(5, 'leche', '2026-12-06 20:56:10', NULL, '2026-12-06 20:56:22', 0),
(6, 'leche', '2026-12-06 20:56:15', '2026-12-06 20:59:15', '2026-12-06 21:08:59', 0),
(7, 'huevo', '2026-12-06 20:56:19', '2026-12-06 20:59:22', '2026-12-06 21:08:55', 0),
(8, 'leche', '2026-12-06 20:56:27', NULL, '2026-12-06 20:56:30', 0),
(9, 'gaseosa cocacola 2L', '2026-12-06 21:07:18', '2026-12-06 21:10:02', '2026-12-06 21:15:31', 0),
(10, 'leche', '2026-12-06 21:11:38', NULL, '2026-12-06 21:12:14', 0),
(11, 'Agua en botella 1L', '2026-12-06 21:11:43', NULL, '2026-12-06 21:15:37', 0),
(12, 'leche', '2026-12-06 21:12:00', NULL, '2026-12-06 21:15:26', 0),
(13, 'huevo', '2026-12-06 21:12:23', NULL, '2026-12-06 21:12:29', 0),
(14, 'leche', '2026-12-06 21:14:35', NULL, '2026-12-06 21:15:28', 0),
(15, 'leche', '2026-12-06 21:15:17', NULL, '2026-12-06 21:15:23', 0),
(16, 'leche', '2026-12-06 21:15:41', NULL, '2026-12-06 21:16:45', 0),
(17, 'gaseosa cocacola 2L', '2026-12-06 21:16:26', NULL, '2026-12-06 21:16:47', 0),
(18, 'Agua en botella 1L', '2026-12-06 21:16:30', NULL, '2026-12-06 21:16:48', 0),
(19, 'leche', '2026-12-06 21:16:36', NULL, '2026-12-06 21:16:38', 0),
(20, 'leche', '2026-12-06 21:16:51', NULL, '2026-12-06 21:17:02', 0),
(21, 'leche', '2026-12-06 21:16:54', NULL, '2026-12-06 21:16:57', 0),
(22, 'leche', '2026-12-06 21:45:02', NULL, '2026-12-06 21:45:05', 0),
(23, 'leche', '2026-12-06 22:11:42', NULL, NULL, 1),
(24, 'gaseosa cocacola 2L', '2026-12-21 16:56:38', NULL, '2026-12-21 16:56:45', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_usuario`
--

CREATE TABLE `tm_usuario` (
  `usu_id` int(11) NOT NULL COMMENT 'identificador',
  `usu_nom` varchar(150) NOT NULL COMMENT 'nombre de usuario',
  `usu_sesion` varchar(150) NOT NULL COMMENT 'nombre de usuario para iniciar sesion',
  `usu_clave` varchar(150) NOT NULL COMMENT 'contraseña almacenada mediante hash',
  `fech_crea` datetime NOT NULL COMMENT 'fecha de creacion de registro',
  `fech_modi` datetime DEFAULT NULL COMMENT 'fecha de modificacion logica',
  `fech_elim` datetime DEFAULT NULL COMMENT 'fecha de eliminacion logica',
  `est` int(11) NOT NULL COMMENT 'estado de registro 1 activo y 0 inactivo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `tm_usuario`
--

INSERT INTO `tm_usuario` (`usu_id`, `usu_nom`, `usu_sesion`, `usu_clave`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(1, 'jose', 'Jose777', '$2y$10$f7TLuaTSKBx9C3ZrO2NHpOQ03P494fiBrUxuUlsNKhl0wXIz8qKt6', '2026-12-06 21:46:19', '2026-12-06 21:46:32', '2026-12-06 21:46:38', 0),
(2, 'jose', 'jose777', '$2y$10$MStw4YKplFM1JyXNbZ49l.YkXfXx.T0HcLSIkS7kzgpQP3iP4T4GS', '2026-12-06 21:46:50', NULL, NULL, 1),
(3, 'geY', 'GONZA', '$2y$10$yaI7TNJmF7uv3Z422iJ.P.q2pBa2qExS40p2s90kJBXFbI2PYLRES', '2026-12-06 21:59:30', NULL, NULL, 1),
(4, 'frfrw', 'fw4fw4', '$2y$10$EbJYRPYnuBfGCiSaCGf.Ley66ayBN6KDPnOatBFX7mYP1ChBAeYY6', '2026-12-21 16:57:22', NULL, NULL, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tm_producto`
--
ALTER TABLE `tm_producto`
  ADD PRIMARY KEY (`prod_id`);

--
-- Indices de la tabla `tm_usuario`
--
ALTER TABLE `tm_usuario`
  ADD PRIMARY KEY (`usu_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tm_producto`
--
ALTER TABLE `tm_producto`
  MODIFY `prod_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `tm_usuario`
--
ALTER TABLE `tm_usuario`
  MODIFY `usu_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'identificador', AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
