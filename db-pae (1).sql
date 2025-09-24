-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-09-2025 a las 13:29:48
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
-- Base de datos: `db-pae`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comidas`
--

CREATE TABLE `comidas` (
  `id_comida` int(11) NOT NULL,
  `nom_comida` varchar(100) DEFAULT NULL,
  `ingre_comida` date DEFAULT NULL,
  `img_comida` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiante`
--

CREATE TABLE `estudiante` (
  `id_estudiante` int(11) NOT NULL,
  `doc_estudiante` varchar(20) DEFAULT NULL,
  `nom_estudiante` varchar(100) DEFAULT NULL,
  `tel_estudiante` varchar(20) DEFAULT NULL,
  `corr_estudiante` varchar(100) DEFAULT NULL,
  `gra_estudiante` varchar(20) DEFAULT NULL,
  `qr_estudiante` varchar(255) DEFAULT NULL,
  `fecha_servicio` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estudiante`
--

INSERT INTO `estudiante` (`id_estudiante`, `doc_estudiante`, `nom_estudiante`, `tel_estudiante`, `corr_estudiante`, `gra_estudiante`, `qr_estudiante`, `fecha_servicio`) VALUES
(1, '1144627206', 'Kevin Andres Parra Rodriguez', '3125586557', 'Parrarodriguezkevin192@gmail.com', '1003', 'qrcodes/estudiante_1144627206.png', NULL),
(2, '1018432542', 'Juan Manuel losada chiguachi', '3102299656', 'juanlosadachiguachi@gmail.com', '1002', 'qrcodes/estudiante_1018432542.png', NULL),
(3, '1138274727', 'Julian David Polania Olaya', '3202580953', 'Julianpolania7@gmail.com', '1103', 'qrcodes/estudiante_1138274727.png', NULL),
(4, '1054548697', 'Juliana Bolivar Cruz', '3053952886', 'Julianabolivarcruz@gmail.com', '1008', 'qrcodes/estudiante_1054548697.png', NULL),
(5, '1013266500', 'Juan Diego Yaquive Morales', '3232387601', 'juandiegoyaquive2013@gmail.com', '1102', 'qrcodes/estudiante_1013266500.png', NULL),
(6, '1075795095', 'Martin Julian Torres Fierro', '3204356626', 'demonkiller0500@gmail.com', '1102', 'qrcodes/estudiante_1075795095.png', NULL),
(7, '1034782042', 'Camilo Andrés falla céspedes', '3125512987', 'shadowuwu32@gmail.com', '1102', 'qrcodes/estudiante_1034782042.png', NULL),
(8, '1075796380', 'Juan José Roncancio Álvarez', '3005299764', 'juanjoseroncancio14@gmail.gmail.com', '1102', 'qrcodes/estudiante_1075796380.png', NULL),
(9, '1072662379', 'Danna Lutbleidys Chinchia Quintanilla', '3196143930', 'dchinchiaquintanilla.05@gmail.com', '1102', 'qrcodes/estudiante_1072662379.png', NULL),
(10, '1077725490', 'Nicole Stefania Valenzuela Gutiérrez', '3144233982', 'nicolevalenzuela432@gmail.com', '1102', 'qrcodes/estudiante_1077725490.png', NULL),
(11, '1076505887', 'Darwin Sebastián Sánchez urbano', '3214883160', 'sanchezurbanosebas@gmail.com', '1008', 'qrcodes/estudiante_1076505887.png', NULL),
(12, '1077233367', 'Andrés Felipe Angulo Vargas', '3053715137', '20andresfelipe10@gmail.com', '1001', 'qrcodes/estudiante_1077233367.png', NULL),
(13, '1025064174', 'Ángel Samuel Dussan Forero', '3153133085', 'realpesamuel84@gmail.com', '1001', 'qrcodes/estudiante_1025064174.png', NULL),
(14, '1028841644', 'Kevin Santiago Saavedra Chantris', '3169006699', 'ksaavedrachantris@gmail.com', '1102', 'qrcodes/estudiante_1028841644.png', NULL),
(15, '1076506866', 'Zahira Valeria Perdomo Campos', '3214727772', 'perdomocamposzahiravaleria@gmail.com', '1102', 'qrcodes/estudiante_1076506866.png', NULL),
(16, '1076506480', 'Cesar Santiago Escobar Gomez', '3158532191', 'Cesarsantiagoescobargomez@gmail.com', '1102', 'qrcodes/estudiante_1076506480.png', NULL),
(17, '1077229021', 'Chacón Barragán Juan Pablo', '3150489683', 'juanpablochacon708j.t@gmail.com', '1101', 'qrcodes/estudiante_1077229021.png', NULL),
(18, '1075249230', 'Joseph Enrique Paramo Rojas', '3202832036', 'lejorisu22@gmail.com', '1001', 'qrcodes/estudiante_1075249230.png', NULL),
(19, '1076505804', 'Emmanuel José Correa Durán', '3249262681', 'correaduranemmanueljose07@gmail.com', '1001', 'qrcodes/estudiante_1076505804.png', NULL),
(20, '1076506022', 'Juan Felipe Ávila Murcia', '3158063726', 'avilamurciajuanfelipe606@gmail.com', '1101', 'qrcodes/estudiante_1076506022.png', NULL),
(21, '1075247775', 'Isabel Sofía Quintero Torres', '3236390042', 'sofiquinterotorres0919@gmail.com', '1103', 'qrcodes/estudiante_1075247775.png', NULL),
(22, '1032014138', 'Diego Alejandro campos sanchez', '3006057363', 'alejandrocampossanchez062@gmail.com', '1002', 'qrcodes/estudiante_1032014138.png', NULL),
(23, '1089290978', 'Nelson David Sanchez Diaz', '3188076790', 'nelsondavidsanchezdiaz933@gmail.com', '1005', 'qrcodes/estudiante_1089290978.png', NULL),
(24, '1029884359', 'Jhosep fernando veru Perdomo', '3142005722', 'Veruperdomojhosepfernando604jt@gmail.com', '1103', 'qrcodes/estudiante_1029884359.png', NULL),
(26, '1117814581', 'Azucena Sánchez guiza', '3208108145', 'azucenaguiza707@gmail.com', '1106', 'qrcodes/estudiante_1117814581.png', NULL),
(27, '1075796498', 'Danna Valentina Romero Novoa', '3214659566', 'd.valentina.romero08@gmail.com', '1101', 'qrcodes/estudiante_1075796498.png', NULL),
(28, '1077230788', 'Maria Del Mar Mahecha Suaza', '3053539958', 'mariadelmarmahechasuaza706@gmail.com', '1102', 'qrcodes/estudiante_1077230788.png', NULL),
(29, '1077231292', 'Sergio Andrés ipuz saavedra', '3213386504', 'g46113026@gmail.com', '1001', 'qrcodes/estudiante_1077231292.png', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pae`
--

CREATE TABLE `pae` (
  `id_pae` int(11) NOT NULL,
  `id_estudiante` int(11) DEFAULT NULL,
  `asistencia` int(1) NOT NULL,
  `fecha_pae` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pae`
--

INSERT INTO `pae` (`id_pae`, `id_estudiante`, `asistencia`, `fecha_pae`) VALUES
(11, 5, 1, '2025-09-23'),
(12, 5, 1, '2025-09-23');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `comidas`
--
ALTER TABLE `comidas`
  ADD PRIMARY KEY (`id_comida`);

--
-- Indices de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD PRIMARY KEY (`id_estudiante`);

--
-- Indices de la tabla `pae`
--
ALTER TABLE `pae`
  ADD PRIMARY KEY (`id_pae`),
  ADD KEY `id_estudiante` (`id_estudiante`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `comidas`
--
ALTER TABLE `comidas`
  MODIFY `id_comida` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  MODIFY `id_estudiante` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `pae`
--
ALTER TABLE `pae`
  MODIFY `id_pae` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `pae`
--
ALTER TABLE `pae`
  ADD CONSTRAINT `pae_ibfk_1` FOREIGN KEY (`id_estudiante`) REFERENCES `estudiante` (`id_estudiante`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
