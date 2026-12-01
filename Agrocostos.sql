-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307
-- Tiempo de generación: 01-12-2026 a las 18:25:30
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
-- Base de datos: `agrocostos_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `aplicaciones_insumo`
--

CREATE TABLE `aplicaciones_insumo` (
  `id_aplicacion` int(11) NOT NULL,
  `id_parcela` int(11) NOT NULL,
  `id_insumo` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `cantidad_aplicada` decimal(10,2) NOT NULL,
  `costo_total` decimal(10,2) NOT NULL,
  `fecha_aplicacion` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `costos_indirectos`
--

CREATE TABLE `costos_indirectos` (
  `id_costo_indirecto` int(11) NOT NULL,
  `id_parcela` int(11) NOT NULL,
  `descripcion_costo` varchar(200) NOT NULL,
  `monto_costo` decimal(10,2) NOT NULL,
  `fecha_costo` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cultivos`
--

CREATE TABLE `cultivos` (
  `id_cultivo` int(11) NOT NULL,
  `nombre_cultivo` varchar(100) NOT NULL,
  `variedad` varchar(100) DEFAULT NULL,
  `ciclo_produccion` varchar(50) DEFAULT NULL,
  `rendimiento_esperado_ton_ha` decimal(8,2) DEFAULT NULL,
  `precio_estimado_ton` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `insumos_cat`
--

CREATE TABLE `insumos_cat` (
  `id_insumo` int(11) NOT NULL,
  `tipo_insumo` enum('Fertilizante','Semilla','Agroquimico','Otro') NOT NULL,
  `nombre_comercial` varchar(100) NOT NULL,
  `unidad_medida` varchar(20) NOT NULL,
  `costo_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jornales`
--

CREATE TABLE `jornales` (
  `id_jornal` int(11) NOT NULL,
  `id_parcela` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `tarea_realizada` varchar(150) NOT NULL,
  `fecha_trabajo` date NOT NULL,
  `horas_trabajadas` decimal(5,2) NOT NULL,
  `tarifa_hora` decimal(8,2) NOT NULL,
  `costo_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parcelas`
--

CREATE TABLE `parcelas` (
  `id_parcela` int(11) NOT NULL,
  `id_cultivo` int(11) DEFAULT NULL,
  `nombre_parcela` varchar(100) NOT NULL,
  `superficie_ha` decimal(8,2) NOT NULL,
  `tipo_riego` varchar(50) DEFAULT NULL,
  `ubicacion_geo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`, `descripcion`) VALUES
(1, 'Administrador', NULL),
(2, 'Generador', NULL),
(3, 'Visualizador', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `nombre_completo` varchar(120) NOT NULL,
  `correo_electronico` varchar(100) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `nombre_completo`, `correo_electronico`, `nombre_usuario`, `password_hash`, `activo`, `fecha_creacion`) VALUES
(1, 1, 'admin', 'admin@agrocostos.itcg.mx', 'admin', '$2y$10$m/862s5ETR0c74FBvgI./eBOd2pelrgD6tWBoUyP1DWW0TocnUYna', 1, '2026-11-04 04:47:25'),
(2, 2, 'generador', 'generador@agrocostositcg.com', 'generador', '$2y$10$Pgdds3HWzAEDWDF3OdGHUOn/zuFWad/X1nJp8YqGQ0MLw/ewfjLX2', 1, '2026-12-01 17:20:06'),
(3, 3, 'visualizador', 'visializador@agrocostositcg.com', 'visualizador', '$2y$10$ZCLFJrmhVGzTC7u2dOo2BeViz7dpitpf1Ct4nIH8L..TctiAs19h2', 1, '2026-12-01 17:20:48');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `aplicaciones_insumo`
--
ALTER TABLE `aplicaciones_insumo`
  ADD PRIMARY KEY (`id_aplicacion`),
  ADD KEY `id_parcela` (`id_parcela`),
  ADD KEY `id_insumo` (`id_insumo`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `costos_indirectos`
--
ALTER TABLE `costos_indirectos`
  ADD PRIMARY KEY (`id_costo_indirecto`),
  ADD KEY `id_parcela` (`id_parcela`);

--
-- Indices de la tabla `cultivos`
--
ALTER TABLE `cultivos`
  ADD PRIMARY KEY (`id_cultivo`);

--
-- Indices de la tabla `insumos_cat`
--
ALTER TABLE `insumos_cat`
  ADD PRIMARY KEY (`id_insumo`);

--
-- Indices de la tabla `jornales`
--
ALTER TABLE `jornales`
  ADD PRIMARY KEY (`id_jornal`),
  ADD KEY `id_parcela` (`id_parcela`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `parcelas`
--
ALTER TABLE `parcelas`
  ADD PRIMARY KEY (`id_parcela`),
  ADD KEY `id_cultivo` (`id_cultivo`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `nombre_rol` (`nombre_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo_electronico` (`correo_electronico`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`),
  ADD KEY `id_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `aplicaciones_insumo`
--
ALTER TABLE `aplicaciones_insumo`
  MODIFY `id_aplicacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `costos_indirectos`
--
ALTER TABLE `costos_indirectos`
  MODIFY `id_costo_indirecto` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cultivos`
--
ALTER TABLE `cultivos`
  MODIFY `id_cultivo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `insumos_cat`
--
ALTER TABLE `insumos_cat`
  MODIFY `id_insumo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jornales`
--
ALTER TABLE `jornales`
  MODIFY `id_jornal` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `parcelas`
--
ALTER TABLE `parcelas`
  MODIFY `id_parcela` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `aplicaciones_insumo`
--
ALTER TABLE `aplicaciones_insumo`
  ADD CONSTRAINT `aplicaciones_insumo_ibfk_1` FOREIGN KEY (`id_parcela`) REFERENCES `parcelas` (`id_parcela`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `aplicaciones_insumo_ibfk_2` FOREIGN KEY (`id_insumo`) REFERENCES `insumos_cat` (`id_insumo`) ON UPDATE CASCADE,
  ADD CONSTRAINT `aplicaciones_insumo_ibfk_3` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `costos_indirectos`
--
ALTER TABLE `costos_indirectos`
  ADD CONSTRAINT `costos_indirectos_ibfk_1` FOREIGN KEY (`id_parcela`) REFERENCES `parcelas` (`id_parcela`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `jornales`
--
ALTER TABLE `jornales`
  ADD CONSTRAINT `jornales_ibfk_1` FOREIGN KEY (`id_parcela`) REFERENCES `parcelas` (`id_parcela`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `jornales_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `parcelas`
--
ALTER TABLE `parcelas`
  ADD CONSTRAINT `parcelas_ibfk_1` FOREIGN KEY (`id_cultivo`) REFERENCES `cultivos` (`id_cultivo`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
