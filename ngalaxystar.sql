-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-09-2025 a las 17:41:49
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ngalaxystar`
--
CREATE DATABASE IF NOT EXISTS `ngalaxystar` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ngalaxystar`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ciudades`
--

CREATE TABLE `ciudades` (
  `id` int(11) NOT NULL,
  `ciudad` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ciudades`
--

INSERT INTO `ciudades` (`id`, `ciudad`) VALUES
(16, 'Ávila'),
(3, 'Barcelona'),
(7, 'Bilbao'),
(15, 'Burgos'),
(13, 'Ibiza'),
(14, 'León'),
(2, 'Madrid'),
(11, 'Málaga'),
(12, 'Murcia'),
(9, 'Palma de Mallorca'),
(10, 'Palmas Gran Canarias'),
(1, 'Salamanca'),
(6, 'Sevilla'),
(4, 'Valencia'),
(8, 'Valladolid'),
(5, 'Vigo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entrenadores`
--

CREATE TABLE `entrenadores` (
  `id` int(11) NOT NULL,
  `entrenador1` varchar(255) NOT NULL,
  `entrenador2` varchar(255) NOT NULL,
  `idequipo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `entrenadores`
--

INSERT INTO `entrenadores` (`id`, `entrenador1`, `entrenador2`, `idequipo`) VALUES
(1, 'Mark', 'Antonio', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos`
--

CREATE TABLE `equipos` (
  `id` int(11) NOT NULL,
  `equipo` varchar(255) NOT NULL,
  `idusuario` int(11) NOT NULL,
  `idciudad` int(11) NOT NULL,
  `escudo` mediumblob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `equipos`
--

INSERT INTO `equipos` (`id`, `equipo`, `idusuario`, `idciudad`) VALUES
(1, 'Real Madrid', 1, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(255) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `contraseña`, `admin`) VALUES
(1, 'Pedro', '$2y$10$GpLPJD3RJI/JhRvgLsbIPONv6PjYYlVLPMDvkQIdAXzUuTVex9Bge', 1),
(2, 'Jorge', '$2y$10$9LyhdFxbtx.6jKW5GqGysuCPrxZr5/dx69/VeissZb5bKqioab1o.', 0),
(3, 'Raul', '$2y$10$8BauZZOUfPYnLaMkOYBzJO2FqgnH3SV1y05AB0dZIPb8FkUK.ccNy', 0),
(4, 'prueba', '$2y$10$jbh0fXBd7IkDOU/.DGtMyej4IPwHJQ8V6tv0ZxQ2/rltWFPJ/1CZy', 0),
(5, 'Elena', '$2y$10$xGtW92fKSvA9.U.q0y/O4.IpaseewKgWU/K97pYK/kPW7vGhVJm1G', 0),
(6, 'admin', '$2y$10$kS7GZXnRXYFwpJWK7hhUWOnuuF8awSopkk1TaNwr5pRgXV.YreI16', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ciudades`
--
ALTER TABLE `ciudades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ciudad` (`ciudad`);

--
-- Indices de la tabla `entrenadores`
--
ALTER TABLE `entrenadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `entrenador1` (`entrenador1`),
  ADD UNIQUE KEY `entrenador2` (`entrenador2`),
  ADD UNIQUE KEY `idequipo_2` (`idequipo`),
  ADD KEY `idequipo` (`idequipo`);

--
-- Indices de la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `equipo` (`equipo`),
  ADD UNIQUE KEY `idusuario_2` (`idusuario`),
  ADD KEY `idusuario` (`idusuario`),
  ADD KEY `idciudad` (`idciudad`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ciudades`
--
ALTER TABLE `ciudades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `entrenadores`
--
ALTER TABLE `entrenadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `equipos`
--
ALTER TABLE `equipos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `entrenadores`
--
ALTER TABLE `entrenadores`
  ADD CONSTRAINT `entrenadores_ibfk_1` FOREIGN KEY (`idequipo`) REFERENCES `equipos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `equipos`
--
ALTER TABLE `equipos`
  ADD CONSTRAINT `equipos_ibfk_1` FOREIGN KEY (`idusuario`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `equipos_ibfk_2` FOREIGN KEY (`idciudad`) REFERENCES `ciudades` (`id`) ON UPDATE CASCADE;

--
-- Estructura de tabla para la tabla `jugadores`
--

CREATE TABLE `jugadores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `dorsal` int(11) NOT NULL,
  `idequipo` int(11) NOT NULL,
  `foto` mediumblob DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dorsal` (`idequipo`,`dorsal`),
  CONSTRAINT `jugadores_ibfk_1` FOREIGN KEY (`idequipo`) REFERENCES `equipos` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Estructura de tabla para la tabla `partidos`
--

CREATE TABLE `partidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idlocal` int(11) NOT NULL,
  `idvisitante` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `puntoslocal` int(11) DEFAULT NULL,
  `puntosvisitante` int(11) DEFAULT NULL,
  `jornada` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `partido` (`idlocal`,`idvisitante`,`fecha`),
  KEY `idvisitante` (`idvisitante`),
  CONSTRAINT `partidos_ibfk_1` FOREIGN KEY (`idlocal`) REFERENCES `equipos` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `partidos_ibfk_2` FOREIGN KEY (`idvisitante`) REFERENCES `equipos` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Estructura de tabla para la tabla `estadisticas`
--

CREATE TABLE `estadisticas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idpartido` int(11) NOT NULL,
  `idjugador` int(11) NOT NULL,
  `puntos` int(11) NOT NULL,
  `rebotes` int(11) NOT NULL,
  `asistencias` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jugadorpartido` (`idpartido`,`idjugador`),
  KEY `idjugador` (`idjugador`),
  CONSTRAINT `estadisticas_ibfk_1` FOREIGN KEY (`idpartido`) REFERENCES `partidos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `estadisticas_ibfk_2` FOREIGN KEY (`idjugador`) REFERENCES `jugadores` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
