-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 31-01-2026 a las 04:41:56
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
-- Base de datos: `practicas_unisimon`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencia_registro`
--

CREATE TABLE `asistencia_registro` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) NOT NULL,
  `institucion_empresa` varchar(255) DEFAULT NULL,
  `programa_academico` varchar(255) DEFAULT NULL,
  `estudiante_en_practica` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `estado` enum('borrador','enviado','firmado_empresarial','firmado_completo') NOT NULL DEFAULT 'borrador',
  `enviado_en` datetime DEFAULT NULL,
  `creado_por_usuario_id` int(11) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` datetime DEFAULT NULL,
  `firmado_tutor_empresarial` tinyint(1) NOT NULL DEFAULT 0,
  `firmado_empresarial_en` datetime DEFAULT NULL,
  `firmado_empresarial_por_usuario_id` int(11) DEFAULT NULL,
  `firmado_tutor_academico` tinyint(1) NOT NULL DEFAULT 0,
  `firmado_academico_en` datetime DEFAULT NULL,
  `firmado_academico_por_usuario_id` int(11) DEFAULT NULL,
  `fecha_revision` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencia_semana`
--

CREATE TABLE `asistencia_semana` (
  `id` int(11) NOT NULL,
  `registro_id` int(11) NOT NULL,
  `numero_semana` int(11) NOT NULL,
  `fecha_desde` date DEFAULT NULL,
  `fecha_hasta` date DEFAULT NULL,
  `actividades` text DEFAULT NULL,
  `horas_cumplidas` decimal(5,2) DEFAULT NULL,
  `aprobado_tutor_empresarial` tinyint(1) NOT NULL DEFAULT 0,
  `aprobado_en` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresa`
--

CREATE TABLE `empresa` (
  `nit` varchar(20) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `encuentro`
--

CREATE TABLE `encuentro` (
  `id` int(11) NOT NULL,
  `semana_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_final` time NOT NULL,
  `numero_encuentro` tinyint(4) NOT NULL,
  `nota_encuentro` decimal(5,2) DEFAULT NULL,
  `actividades` text DEFAULT NULL,
  `conclusiones` text DEFAULT NULL,
  `firmado_estudiante` tinyint(1) NOT NULL DEFAULT 0,
  `firmado_en` datetime DEFAULT NULL,
  `firmado_por_usuario_id` int(11) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiante`
--

CREATE TABLE `estudiante` (
  `cedula` int(11) NOT NULL,
  `nombres` varchar(80) NOT NULL,
  `apellidos` varchar(80) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(120) DEFAULT NULL,
  `programa_id` int(11) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluacion`
--

CREATE TABLE `evaluacion` (
  `id` int(11) NOT NULL,
  `semana_id` int(11) NOT NULL,
  `autoevaluacion_tutor_academico` tinyint(1) DEFAULT NULL,
  `certificacion_practica` tinyint(1) DEFAULT NULL,
  `evaluacion_estudiante_tutor` tinyint(1) DEFAULT NULL,
  `evaluacion_tutor_empresarial` decimal(5,2) DEFAULT NULL,
  `observacion_tutor_academico` text DEFAULT NULL,
  `observacion_tutor_empresarial` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `informe`
--

CREATE TABLE `informe` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) NOT NULL,
  `numero_informe` tinyint(4) NOT NULL,
  `entrega` tinyint(1) NOT NULL DEFAULT 0,
  `nota_evaluacion` decimal(5,2) DEFAULT NULL,
  `nota_sustentacion` decimal(5,2) DEFAULT NULL,
  `observacion_tutor_academico` text DEFAULT NULL,
  `observacion_tutor_empresarial` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `periodo`
--

CREATE TABLE `periodo` (
  `id` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `practica`
--

CREATE TABLE `practica` (
  `id` int(11) NOT NULL,
  `cedula_estudiante` int(11) NOT NULL,
  `nit_empresa` varchar(20) NOT NULL,
  `cedula_tutor_academico` int(11) NOT NULL,
  `cedula_tutor_empresarial` int(11) NOT NULL,
  `periodo_id` int(11) NOT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `estado` enum('asignada','en_curso','finalizada','cancelada') NOT NULL DEFAULT 'asignada',
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programa`
--

CREATE TABLE `programa` (
  `id` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `semana_practica`
--

CREATE TABLE `semana_practica` (
  `id` int(11) NOT NULL,
  `practica_id` int(11) NOT NULL,
  `numero_semana` varchar(10) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `horas_registradas` smallint(6) NOT NULL DEFAULT 0,
  `nota_tutor_academico` decimal(5,2) DEFAULT NULL,
  `observacion_tutor_academico` text DEFAULT NULL,
  `observacion_tutor_empresarial` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tutor_academico`
--

CREATE TABLE `tutor_academico` (
  `cedula` int(11) NOT NULL,
  `nombres` varchar(80) NOT NULL,
  `apellidos` varchar(80) NOT NULL,
  `correo` varchar(120) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tutor_empresarial`
--

CREATE TABLE `tutor_empresarial` (
  `cedula` int(11) NOT NULL,
  `nit` varchar(20) NOT NULL,
  `nombres` varchar(80) NOT NULL,
  `apellidos` varchar(80) NOT NULL,
  `correo` varchar(120) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `cedula` int(11) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('estudiante','tutor_academico','tutor_empresarial','lider_practicas','admin') NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `cedula`, `password_hash`, `rol`, `activo`, `creado_en`) VALUES
(4, 'Líder de Prácticas', 'lider.practicas@unisimon.edu.co', NULL, '$2y$12$MaB/YgNrsQdOZ/jjwRtj0OhiSaTt4enYB3pQYVVSxzwiNW4B6vArS', 'lider_practicas', 1, '2026-01-23 15:46:41'),
(5, 'Administrador Sistema', 'admin@unisimon.edu.co', NULL, '$2y$10$7agCMbOPGrNTKXzTz9nCXevOV1f1Qhwe4RV6Cq/jZkizIhcw9FuPu', 'admin', 1, '2026-01-23 15:46:41');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asistencia_registro`
--
ALTER TABLE `asistencia_registro`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_asist_reg_practica` (`practica_id`),
  ADD KEY `fk_asist_reg_creado_por` (`creado_por_usuario_id`),
  ADD KEY `fk_asist_reg_firmado_emp_por` (`firmado_empresarial_por_usuario_id`),
  ADD KEY `fk_asist_reg_firmado_acad_por` (`firmado_academico_por_usuario_id`);

--
-- Indices de la tabla `asistencia_semana`
--
ALTER TABLE `asistencia_semana`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_registro_semana` (`registro_id`,`numero_semana`);

--
-- Indices de la tabla `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`nit`);

--
-- Indices de la tabla `encuentro`
--
ALTER TABLE `encuentro`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_encuentro` (`semana_id`,`numero_encuentro`),
  ADD KEY `fk_encuentro_firmado_por_usuario` (`firmado_por_usuario_id`);

--
-- Indices de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD PRIMARY KEY (`cedula`),
  ADD KEY `fk_estudiante_programa` (`programa_id`);

--
-- Indices de la tabla `evaluacion`
--
ALTER TABLE `evaluacion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_eval_semana` (`semana_id`);

--
-- Indices de la tabla `informe`
--
ALTER TABLE `informe`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_informe` (`practica_id`,`numero_informe`);

--
-- Indices de la tabla `periodo`
--
ALTER TABLE `periodo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `practica`
--
ALTER TABLE `practica`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_practica_estudiante_periodo` (`cedula_estudiante`,`periodo_id`),
  ADD KEY `fk_practica_periodo` (`periodo_id`),
  ADD KEY `idx_practica_tutor_academico` (`cedula_tutor_academico`),
  ADD KEY `idx_practica_tutor_empresarial` (`cedula_tutor_empresarial`),
  ADD KEY `idx_practica_empresa` (`nit_empresa`);

--
-- Indices de la tabla `programa`
--
ALTER TABLE `programa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `semana_practica`
--
ALTER TABLE `semana_practica`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_semana_practica` (`practica_id`,`numero_semana`);

--
-- Indices de la tabla `tutor_academico`
--
ALTER TABLE `tutor_academico`
  ADD PRIMARY KEY (`cedula`);

--
-- Indices de la tabla `tutor_empresarial`
--
ALTER TABLE `tutor_empresarial`
  ADD PRIMARY KEY (`cedula`),
  ADD KEY `fk_tutor_empresarial_empresa` (`nit`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_usuarios_persona` (`cedula`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asistencia_registro`
--
ALTER TABLE `asistencia_registro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `asistencia_semana`
--
ALTER TABLE `asistencia_semana`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `encuentro`
--
ALTER TABLE `encuentro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `evaluacion`
--
ALTER TABLE `evaluacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `informe`
--
ALTER TABLE `informe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `periodo`
--
ALTER TABLE `periodo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `practica`
--
ALTER TABLE `practica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `programa`
--
ALTER TABLE `programa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `semana_practica`
--
ALTER TABLE `semana_practica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asistencia_registro`
--
ALTER TABLE `asistencia_registro`
  ADD CONSTRAINT `fk_asist_reg_creado_por` FOREIGN KEY (`creado_por_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asist_reg_firmado_acad_por` FOREIGN KEY (`firmado_academico_por_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asist_reg_firmado_emp_por` FOREIGN KEY (`firmado_empresarial_por_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asist_reg_practica` FOREIGN KEY (`practica_id`) REFERENCES `practica` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `asistencia_semana`
--
ALTER TABLE `asistencia_semana`
  ADD CONSTRAINT `fk_asist_sem_reg` FOREIGN KEY (`registro_id`) REFERENCES `asistencia_registro` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `encuentro`
--
ALTER TABLE `encuentro`
  ADD CONSTRAINT `fk_encuentro_firmado_por_usuario` FOREIGN KEY (`firmado_por_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_encuentro_semana` FOREIGN KEY (`semana_id`) REFERENCES `semana_practica` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD CONSTRAINT `fk_estudiante_programa` FOREIGN KEY (`programa_id`) REFERENCES `programa` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `evaluacion`
--
ALTER TABLE `evaluacion`
  ADD CONSTRAINT `fk_evaluacion_semana` FOREIGN KEY (`semana_id`) REFERENCES `semana_practica` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `informe`
--
ALTER TABLE `informe`
  ADD CONSTRAINT `fk_informe_practica` FOREIGN KEY (`practica_id`) REFERENCES `practica` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `practica`
--
ALTER TABLE `practica`
  ADD CONSTRAINT `fk_practica_empresa` FOREIGN KEY (`nit_empresa`) REFERENCES `empresa` (`nit`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_practica_estudiante` FOREIGN KEY (`cedula_estudiante`) REFERENCES `estudiante` (`cedula`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_practica_periodo` FOREIGN KEY (`periodo_id`) REFERENCES `periodo` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_practica_tutor_academico` FOREIGN KEY (`cedula_tutor_academico`) REFERENCES `tutor_academico` (`cedula`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_practica_tutor_empresarial` FOREIGN KEY (`cedula_tutor_empresarial`) REFERENCES `tutor_empresarial` (`cedula`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `semana_practica`
--
ALTER TABLE `semana_practica`
  ADD CONSTRAINT `fk_semana_practica` FOREIGN KEY (`practica_id`) REFERENCES `practica` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `tutor_empresarial`
--
ALTER TABLE `tutor_empresarial`
  ADD CONSTRAINT `fk_tutor_empresarial_empresa` FOREIGN KEY (`nit`) REFERENCES `empresa` (`nit`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuarios`
--COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
