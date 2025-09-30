-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-09-2025 a las 15:39:01
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `partidopolitico`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `partido_politico`
--

CREATE TABLE `partido_politico` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `eslogan` varchar(150) DEFAULT NULL,
  `presidente` varchar(100) NOT NULL,
  `secretario` varchar(100) NOT NULL,
  `tesorero` varchar(100) NOT NULL,
  `pais` varchar(50) NOT NULL,
  `num_presidentes` int(11) DEFAULT 0,
  `num_gobernadores` int(11) DEFAULT 0,
  `num_alcaldes` int(11) DEFAULT 0,
  `num_concejales` int(11) DEFAULT 0,
  `num_congresistas` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `partido_politico`
--

INSERT INTO `partido_politico` (`id`, `nombre`, `eslogan`, `presidente`, `secretario`, `tesorero`, `pais`, `num_presidentes`, `num_gobernadores`, `num_alcaldes`, `num_concejales`, `num_congresistas`, `created_at`, `updated_at`) VALUES
(14, 'thalma rosa', 'Construyendo país', 'María Gómez', 'maria', 'juan', 'México', 2, 2, 2, 2, 2, '2025-09-13 01:31:34', '2025-09-13 01:31:34'),
(16, 'thalma rosa', 'Construyendo país', 'María Gómez', 'a', 'a', 'Colombia', 0, 0, 0, 0, 0, '2025-09-15 16:27:04', '2025-09-15 16:27:04'),
(17, 'thalma rosa pardo', 'Construyendo país', 'María Gómez', 'a', 'a', 'Colombia', 0, 0, 0, 0, 0, '2025-09-15 16:27:14', '2025-09-15 17:10:58'),
(25, 'Partido Futuro', 'Construyendo país', 'María Gómez', 'Luis Torres', 'Pedro Díaz m', 'México', 0, 0, 0, 0, 0, '2025-09-17 16:56:58', '2025-09-17 16:56:58'),
(26, 'Partido Futuro', 'Construyendo país', 'gladis', 'Luis Torres', 'Pedro Díaz m', 'México', 5, 0, 5, 0, 0, '2025-09-17 16:57:25', '2025-09-17 16:57:25');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `partido_politico`
--
ALTER TABLE `partido_politico`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `partido_politico`
--
ALTER TABLE `partido_politico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
