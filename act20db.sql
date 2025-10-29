-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-10-2025 a las 00:11:38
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
-- Base de datos: `act20db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viviendas`
--

CREATE TABLE `viviendas` (
  `id` int(3) NOT NULL,
  `tipo` varchar(15) DEFAULT NULL,
  `zona` varchar(15) DEFAULT NULL,
  `direccion` varchar(30) DEFAULT NULL,
  `dormitorios` int(1) DEFAULT NULL,
  `precio` float(10,2) DEFAULT NULL,
  `tamano` int(5) DEFAULT NULL,
  `extras` set('Piscina','Jardín','Garage') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `viviendas`
--

INSERT INTO `viviendas` (`id`, `tipo`, `zona`, `direccion`, `dormitorios`, `precio`, `tamano`, `extras`) VALUES
(1, 'Casa', 'Norte', 'Calle Falsa 123', 3, 120000.00, 120, 'Piscina,Jardín'),
(2, 'Departamento', 'Centro', 'Av. Principal 45', 2, 85000.00, 75, 'Garage'),
(3, 'PH', 'Sur', 'Pasaje 7 12', 1, 60000.00, 45, 'Jardín'),
(4, 'Casa', 'Norte', 'Calle Verde 11', 4, 200000.00, 200, 'Piscina,Garage'),
(5, 'Departamento', 'Norte', 'Calle Alta 2', 2, 90000.00, 80, ''),
(6, 'Casa', 'Sur', 'Camino Real 77', 3, 110000.00, 110, 'Garage'),
(7, 'PH', 'Centro', 'Pje. Central 9', 2, 70000.00, 70, 'Jardín'),
(8, 'Departamento', 'Sur', 'Av. Oceánica 200', 1, 55000.00, 40, '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `viviendas`
--
ALTER TABLE `viviendas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `viviendas`
--
ALTER TABLE `viviendas`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
