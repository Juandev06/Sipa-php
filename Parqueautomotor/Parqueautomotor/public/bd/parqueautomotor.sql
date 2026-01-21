-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-12-2021 a las 18:00:05
-- Versión del servidor: 10.4.21-MariaDB
-- Versión de PHP: 8.0.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `parqueautomotor`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conductores`
--

CREATE TABLE `conductores` (
  `idconductores` int(11) NOT NULL,
  `cedula` int(11) NOT NULL,
  `nombres` varchar(200) NOT NULL,
  `apellidos` varchar(200) NOT NULL,
  `telefonos` varchar(200) NOT NULL,
  `direccion` varchar(200) NOT NULL,
  `felicencia` varchar(200) NOT NULL,
  `fvlicencia` varchar(200) NOT NULL,
  `estado` varchar(200) NOT NULL,
  `imagenlicencia` varchar(200) NOT NULL,
  `usuario` varchar(200) NOT NULL,
  `usuarioedita` varchar(200) NOT NULL,
  `fcreacion` varchar(200) NOT NULL,
  `fmodificacion` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2021-05-26-125434', 'App\\Database\\Migrations\\Usuarios', 'default', 'App', 1622045081, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(5) UNSIGNED NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `cedula` varchar(255) NOT NULL,
  `telefonos` varchar(250) NOT NULL,
  `email` text NOT NULL,
  `departamento` varchar(100) NOT NULL,
  `cargo` varchar(100) NOT NULL,
  `estado` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tipo` varchar(255) NOT NULL,
  `permisos` varchar(100) NOT NULL,
  `imagen` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombres`, `apellidos`, `cedula`, `telefonos`, `email`, `departamento`, `cargo`, `estado`, `password`, `tipo`, `permisos`, `imagen`) VALUES
(1, 'Jonnatan', 'Franco Bastidas', '9774500', '3223236635', 'apoyosistemas@serviciudad.gov.co', 'Subgerencia de Planeacion', 'Apoyo Sistemas', 'Activo', '$2y$10$oJiBBSLkBj7cnec75OksGushCgEXy2u4CBNA.WLfFcK.XNt39/sz.', 'Administrador', 'ntp', '9774500.jpg'),
(2, 'Harrison', 'González Santa', '1087987982', '3217260219', 'jefesistemas@serviciudad.gov.co', 'Subgerencia de Planeacion', 'Tecnico en Sistemas Grado 3', 'Activo', '$2y$10$SRU7i8925w7.W4UDcNq7X.pDB4gjKWtj78c.qL8Yt1rkUHJx5EpsW', 'Administrador', 'ntp', 'default.png'),
(0, 'Luis Fernando', 'Aguirre Vinasco', '10141503', '3148902054 - 3218007191', 'tecnicoparqueautomotor@serviciudad.gov.co', 'Subgerencia Tecnica y Operativa', 'Tecnico parque automotor', 'Activo', '$2y$10$Khs7.2SCGOt3XzqFgfNmN.sIRAFp9Be3Ja3wfqhhdlOU006Vu2jmm', 'Administrador', 'No tiene Permisos', '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculos`
--

CREATE TABLE `vehiculos` (
  `id` int(11) NOT NULL,
  `propietario` varchar(200) NOT NULL,
  `identificacion` text NOT NULL,
  `tpropiedad` varchar(200) NOT NULL,
  `vsoat` date NOT NULL,
  `vtmecanica` date NOT NULL,
  `vimpuesto` date NOT NULL,
  `estado` varchar(200) NOT NULL,
  `seccion` varchar(200) NOT NULL,
  `clase` varchar(200) NOT NULL,
  `placa` varchar(200) NOT NULL,
  `modelo` varchar(200) NOT NULL,
  `marca` varchar(200) NOT NULL,
  `color` varchar(200) NOT NULL,
  `capacidad` varchar(200) NOT NULL,
  `cilindraje` varchar(200) NOT NULL,
  `combustible` varchar(200) NOT NULL,
  `avaluo` varchar(200) NOT NULL,
  `tcaja` varchar(200) NOT NULL,
  `nmotor` varchar(200) NOT NULL,
  `nserie` varchar(200) NOT NULL,
  `nchasis` varchar(200) NOT NULL,
  `stp` varchar(200) NOT NULL,
  `ssoat` varchar(200) NOT NULL,
  `srt` varchar(200) NOT NULL,
  `sff` varchar(200) NOT NULL,
  `sfl` varchar(200) NOT NULL,
  `si` varchar(200) NOT NULL,
  `idconductor` int(11) NOT NULL,
  `fcreacion` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
