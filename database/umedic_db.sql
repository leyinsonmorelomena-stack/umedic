-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-11-2025 a las 15:54:11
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
-- Base de datos: `umedic_dp`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `fecha` date NOT NULL,
  `mensaje` text DEFAULT NULL,
  `estado` enum('Pendiente','Confirmada','Atendida') DEFAULT 'Pendiente',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id`, `nombre`, `email`, `fecha`, `mensaje`, `estado`, `fecha_registro`) VALUES
(1, 'Leyinson Mena', 'leyinsonmorelomena@gmail.com', '2025-11-10', 'Chequeo general anual', 'Pendiente', '2025-11-07 13:10:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudios`
--

CREATE TABLE `estudios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `categoria` enum('Ecografía General','Ecografía Especializada','Eco Doppler Color') DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estudios`
--

INSERT INTO `estudios` (`id`, `nombre`, `descripcion`, `categoria`, `fecha_registro`) VALUES
(1, 'Ecografía abdominal', 'Examen de diagnóstico por imagen para evaluar órganos internos del abdomen.', 'Ecografía General', '2025-11-07 13:10:06'),
(2, 'Ecografía pélvica', 'Permite observar el útero, ovarios y vejiga.', 'Ecografía General', '2025-11-07 13:10:06'),
(3, 'Ecografía obstétrica', 'Evalúa el desarrollo del feto durante el embarazo.', 'Ecografía Especializada', '2025-11-07 13:10:06'),
(4, 'Ecografía de tiroides', 'Estudio especializado de las glándulas del cuello.', 'Ecografía Especializada', '2025-11-07 13:10:06'),
(5, 'Eco Doppler arterial y venoso', 'Evalúa el flujo sanguíneo y posibles obstrucciones vasculares.', 'Eco Doppler Color', '2025-11-07 13:10:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `tipo` enum('General','Especializado') NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id`, `nombre`, `descripcion`, `tipo`, `fecha_registro`) VALUES
(1, 'Consulta médica general', 'Atención integral de salud para todas las edades, diagnóstico y tratamiento de enfermedades comunes.', 'General', '2025-11-07 13:10:06'),
(2, 'Control de salud preventiva', 'Chequeos periódicos y valoración médica para prevenir enfermedades.', 'General', '2025-11-07 13:10:06'),
(3, 'Cardiología', 'Diagnóstico y tratamiento de enfermedades del corazón y sistema circulatorio.', 'Especializado', '2025-11-07 13:10:06'),
(4, 'Ginecología', 'Atención integral a la salud femenina, control prenatal y planificación familiar.', 'Especializado', '2025-11-07 13:10:06'),
(5, 'Pediatría', 'Atención médica a niños y adolescentes.', 'Especializado', '2025-11-07 13:10:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','medico','recepcionista') DEFAULT 'recepcionista',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `fecha_creacion`) VALUES
(1, 'Administrador', 'admin@gmail.com', '0Admin123!', 'admin', '2025-11-07 13:10:06');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `estudios`
--
ALTER TABLE `estudios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `estudios`
--
ALTER TABLE `estudios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
