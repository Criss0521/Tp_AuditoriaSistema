-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-12-2026 a las 19:34:46
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `veterinaria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria`
--

CREATE TABLE `auditoria` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `cliente_id` int(11) NOT NULL,
  `accion` enum('INSERT','UPDATE','SOFT_DELETE') NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `detalles` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `auditoria`
--

INSERT INTO `auditoria` (`id`, `usuario_id`, `cliente_id`, `accion`, `fecha_hora`, `detalles`) VALUES
(1, NULL, 14, 'UPDATE', '2026-12-04 18:10:17', '{\"antes\":{\"id\":\"14\",\"apellido\":\"Ri\",\"nombre\":\"Cristian\",\"telefono\":null,\"domicilio\":null,\"email\":\"cristianrisoglio05@gmail.com\",\"cuenta\":\"0\",\"fecha_registro\":null,\"fecha_borrado\":null,\"fecha_edicion\":null,\"hash_integridad\":\"3067260ee42d52d0a3b0b6bcda28a051d0d2e746552e25df25832f697a1b23a7\"},\"despues\":{\"id\":\"14\",\"apellido\":\"Risoglio\",\"nombre\":\"Cristian\",\"telefono\":\"3436614895\",\"domicilio\":\"Barrio Don Gregorio \",\"email\":\"cristianrisoglio05@gmail.com\",\"cuenta\":\"1\",\"fecha_registro\":null,\"fecha_borrado\":null,\"fecha_edicion\":\"2026-12-04 18:10:17\",\"hash_integridad\":\"3067260ee42d52d0a3b0b6bcda28a051d0d2e746552e25df25832f697a1b23a7\"}}'),
(2, NULL, 22, 'INSERT', '2026-12-04 18:19:30', 'Se registró un nuevo cliente.'),
(3, NULL, 20, 'SOFT_DELETE', '2026-12-04 18:19:57', 'Se realizó la eliminación lógica del cliente.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `apellido` varchar(200) DEFAULT NULL,
  `nombre` varchar(200) DEFAULT NULL,
  `telefono` varchar(100) DEFAULT NULL,
  `domicilio` varchar(200) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `cuenta` tinyint(1) DEFAULT 0,
  `fecha_registro` datetime DEFAULT NULL,
  `fecha_borrado` datetime DEFAULT NULL,
  `fecha_edicion` datetime DEFAULT NULL,
  `hash_integridad` char(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `apellido`, `nombre`, `telefono`, `domicilio`, `email`, `cuenta`, `fecha_registro`, `fecha_borrado`, `fecha_edicion`, `hash_integridad`) VALUES
(14, 'Risoglio', 'Cristian', '3436614895', 'Barrio Don Gregorio ', 'cristianrisoglio05@gmail.com', 1, NULL, NULL, '2026-12-04 18:10:17', '53d59ee3a66b73f919219beff08e8a04f1e96a6a5379d69b6ab628492ca65a1b'),
(16, 'Risoglio', 'Cristian', NULL, NULL, 'cristianrisoglio05@gmail.com', 0, NULL, NULL, NULL, 'd0725dc8a3885753ec05bd9f11cbbecaa26b229a93526f0a8ee51c4bcac0f9af'),
(17, 'Risoglio', 'Cristian', NULL, NULL, 'cristianrisoglio05@gmail.com', 0, NULL, NULL, NULL, 'e7f5bf5514b263ed5e0707b5079caa4957c197300721bf358d7de51435ee7008'),
(18, 'Risoglio', 'Cristian', NULL, NULL, 'cristianrisoglio05@gmail.com', 0, NULL, NULL, NULL, '47bb26f1bc5a09efa573cab37f7e0ae325e6ec653f905a448de860aff18ea7bb'),
(19, 'Risoglio', 'Cristian', NULL, NULL, 'cristianrisoglio05@gmail.com', 0, NULL, NULL, NULL, '9737571395a6c144fb9099d34f3c4e9e0381eb8d773a7f56701bb77bb120ae5d'),
(20, 'Risoglio', 'Cristian', '3436614895', 'Barrio Lujan', 'cristianrisoglio05@gmail.com', 0, NULL, '2026-12-04 18:19:57', '2026-12-04 18:19:57', '28c812e775af3ca30c38705514ef6c995456a166b26454293379b55820ec8138'),
(22, 'Risoglio', 'Lucas', '3436465910', 'Barrio Don Gregorio ', 'LucasRisoglio5@gmail.com', 1, '2026-12-04 18:19:30', NULL, NULL, 'c005046f09ff83f62b4d6572a592f94379be86753902adf7faa6ffdae6fbe8c1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `condiciones`
--

CREATE TABLE `condiciones` (
  `id` int(10) UNSIGNED NOT NULL,
  `denominacion` varchar(60) NOT NULL,
  `fecha_registro` int(11) NOT NULL,
  `fecha_borrado` int(11) NOT NULL,
  `fecha_edicion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `negocio`
--

CREATE TABLE `negocio` (
  `id` int(11) NOT NULL,
  `denominacion` varchar(200) DEFAULT NULL,
  `telefono` varchar(100) DEFAULT NULL,
  `email` varchar(400) DEFAULT NULL,
  `domicilio` varchar(400) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `user` varchar(50) NOT NULL,
  `pss` varchar(50) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_alta` datetime DEFAULT NULL,
  `fecha_edicion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_auditoria_usuario` (`usuario_id`),
  ADD KEY `idx_auditoria_cliente` (`cliente_id`),
  ADD KEY `idx_auditoria_fecha` (`fecha_hora`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `condiciones`
--
ALTER TABLE `condiciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `negocio`
--
ALTER TABLE `negocio`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `auditoria`
--
ALTER TABLE `auditoria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `negocio`
--
ALTER TABLE `negocio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
