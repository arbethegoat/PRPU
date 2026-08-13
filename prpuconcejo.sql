-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2026 at 04:52 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `prpuconcejo`
--

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` smallint(5) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `icono` varchar(50) DEFAULT NULL,
  `color` varchar(10) NOT NULL DEFAULT '#6c757d',
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`, `descripcion`, `icono`, `color`, `estado`, `created_at`) VALUES
(1, 'Vías y pavimento', 'Huecos, daños en calles y andenes', 'fa-road', '#dc3545', 1, '2026-05-16 02:10:16'),
(2, 'Alumbrado público', 'Postes dañados o zonas sin luz', 'fa-lightbulb', '#ffc107', 1, '2026-05-16 02:10:16'),
(3, 'Recolección de basura', 'Basura acumulada o puntos críticos', 'fa-trash', '#198754', 1, '2026-05-16 02:10:16'),
(4, 'Parques y zonas verdes', 'Daños en parques o áreas comunes', 'fa-tree', '#0d6efd', 1, '2026-05-16 02:10:16'),
(5, 'Alcantarillado', 'Taponamiento o desbordamiento de aguas', 'fa-water', '#0dcaf0', 1, '2026-05-16 02:10:16'),
(6, 'Orden público', 'Situaciones de inseguridad o ruido', 'fa-shield-alt', '#6f42c1', 1, '2026-05-16 02:10:16'),
(7, 'Infraestructura', 'Daños en muros, escaleras o estructuras', 'fa-building', '#fd7e14', 1, '2026-05-16 02:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `detalle_reportes`
--

CREATE TABLE `detalle_reportes` (
  `id_detalle` int(10) UNSIGNED NOT NULL,
  `id_reporte` int(10) UNSIGNED NOT NULL,
  `id_categoria` smallint(5) UNSIGNED NOT NULL,
  `id_funcionario` int(10) UNSIGNED DEFAULT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `estado` enum('pendiente','en_revision','en_proceso','resuelto','rechazado') NOT NULL DEFAULT 'pendiente',
  `prioridad` enum('baja','media','alta') NOT NULL DEFAULT 'media',
  `foto_principal` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detalle_reportes`
--

INSERT INTO `detalle_reportes` (`id_detalle`, `id_reporte`, `id_categoria`, `id_funcionario`, `titulo`, `descripcion`, `estado`, `prioridad`, `foto_principal`, `created_at`, `updated_at`) VALUES
(1, 1, 5, NULL, 'Alcantarilla tapada', 'Siempre que llueve se inunda la cuadra', 'rechazado', 'media', NULL, '2026-05-23 06:16:02', '2026-05-30 03:46:13'),
(2, 2, 2, 2, 'Lampara mala', 'Hay un poste de luz que no funciona', 'resuelto', 'media', NULL, '2026-05-23 06:22:06', '2026-05-29 23:48:53'),
(3, 3, 1, 1, 'Daño en la vía', 'Hay hueco en mitad de calle que no permite el paso de vehículos', 'en_proceso', 'media', NULL, '2026-05-26 02:30:41', '2026-05-30 01:20:38'),
(4, 4, 6, 6, 'Robo', 'Un grupo de jóvenes vándalos han robado en un local', 'en_revision', 'media', NULL, '2026-05-30 03:35:41', '2026-05-30 03:45:59'),
(5, 5, 7, NULL, 'Daño de una banca', 'Se ha dañado una banca', 'pendiente', 'media', NULL, '2026-05-30 13:35:15', '2026-05-30 13:35:15');

-- --------------------------------------------------------

--
-- Table structure for table `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id_notificacion` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `id_detalle` int(10) UNSIGNED DEFAULT NULL,
  `mensaje` varchar(300) NOT NULL,
  `leida` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reportes`
--

CREATE TABLE `reportes` (
  `id_reporte` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED DEFAULT NULL,
  `nombre_anonimo` varchar(100) DEFAULT NULL,
  `correo_anonimo` varchar(150) DEFAULT NULL,
  `latitud` decimal(10,7) DEFAULT NULL,
  `longitud` decimal(10,7) DEFAULT NULL,
  `direccion_ref` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reportes`
--

INSERT INTO `reportes` (`id_reporte`, `id_usuario`, `nombre_anonimo`, `correo_anonimo`, `latitud`, `longitud`, `direccion_ref`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, NULL, NULL, 'Calle 97 carrera 78b', '2026-05-23 06:16:02', '2026-05-23 06:16:02'),
(2, 1, NULL, NULL, 7.8746610, -76.6146945, NULL, '2026-05-23 06:22:06', '2026-05-23 06:22:06'),
(3, NULL, 'Genaro ', '3219872341', NULL, NULL, 'Calle 98', '2026-05-26 02:30:41', '2026-05-26 02:30:41'),
(4, NULL, 'Carlos Hurtado', '3234546776', NULL, NULL, 'Calle 99 #Carrera 78A', '2026-05-30 03:35:41', '2026-05-30 03:35:41'),
(5, NULL, 'Guillermo Hernandez', 'guille@gmail.com', 7.8742328, -76.6140746, 'Carrera 78A, Apartadó, Urabá, Antioquia, RAP del Agua y la Montaña, 057847, Colombia', '2026-05-30 13:35:15', '2026-05-30 13:35:15');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id_rol` tinyint(3) UNSIGNED NOT NULL,
  `nombre_rol` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES
(1, 'ciudadano'),
(2, 'funcionario'),
(3, 'administrador');

-- --------------------------------------------------------

--
-- Table structure for table `seguimientos`
--

CREATE TABLE `seguimientos` (
  `id_seguimiento` int(10) UNSIGNED NOT NULL,
  `id_detalle` int(10) UNSIGNED NOT NULL,
  `realizado_por` int(10) UNSIGNED NOT NULL,
  `estado_anterior` enum('pendiente','en_revision','en_proceso','resuelto','rechazado') DEFAULT NULL,
  `estado_nuevo` enum('pendiente','en_revision','en_proceso','resuelto','rechazado') NOT NULL,
  `comentario` text NOT NULL,
  `foto_evidencia` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seguimientos`
--

INSERT INTO `seguimientos` (`id_seguimiento`, `id_detalle`, `realizado_por`, `estado_anterior`, `estado_nuevo`, `comentario`, `foto_evidencia`, `created_at`) VALUES
(1, 2, 2, 'pendiente', 'resuelto', 'Se ha arreglado la lampara y está alumbrando con normalidad', NULL, '2026-05-29 23:48:53'),
(2, 3, 1, 'pendiente', 'en_proceso', 'Se ha empezado a trabajar en ello ', NULL, '2026-05-30 01:20:38'),
(3, 4, 3, 'pendiente', 'en_revision', 'Estado actualizado desde el panel administrador.', NULL, '2026-05-30 03:45:59'),
(4, 1, 3, 'pendiente', 'rechazado', 'Estado actualizado desde el panel administrador.', NULL, '2026-05-30 03:46:13');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `id_rol` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `id_categoria_asignada` smallint(5) UNSIGNED DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `token_recuperacion` varchar(100) DEFAULT NULL,
  `token_expira` datetime DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `id_categoria_asignada`, `nombre`, `apellido`, `correo`, `telefono`, `password_hash`, `token_recuperacion`, `token_expira`, `estado`, `created_at`) VALUES
(1, 2, 1, 'Johan', 'Arbelaez', 'Joh4n@gmail.com', '3205393039', '$2y$10$Ci0ofU9viM/6lLc5xSPZEOrCuyP9tpxZJV7IgzVw8Od5j24WLYFr2', NULL, NULL, 1, '2026-05-23 04:47:40'),
(2, 2, 2, 'Arbey', 'Fuentes', 'arbey@gmail.com', '', '$2y$10$OYrsZ4Fm1fCP79dc/aBpJ.VgsbHZIa7A7tf8WQ/4uTftTrSudDCgy', NULL, NULL, 1, '2026-05-23 06:38:07'),
(3, 3, NULL, 'Admin', 'Mosquera', 'admin@concejo.com', '', '$2y$10$BYylyFUGkfWIUhLUeMdaFeiZRuE9a6I8G7xS3NQ.AHLuBEXREbEF.', NULL, NULL, 1, '2026-05-29 22:45:03'),
(4, 2, 7, 'Ruperto', 'Mena', 'ruperticomena@hotmial.com', '', '$2y$10$dNxH/U3nimRkftvMBskyJuRuBJWnzkOGHzE1dRVUJBqhT7.CL/CmO', NULL, NULL, 1, '2026-05-30 01:26:34'),
(5, 1, NULL, 'Ismael', 'Rivera', 'isma@gmail.com', '', '$2y$10$E43BCL2b6rad3dMQKGyIUuYYQAWmmWBYBa6//XIC.LVTxiFfF1dcy', NULL, NULL, 0, '2026-05-30 01:28:42'),
(6, 2, 6, 'Policía', 'Nacional', 'polnac@concejo.com', '3205277862', '$2y$10$b5DwFtFZevbLCPvlGDUwG.Xg5AIW2b7hFSAiTKJXis1MuNAyoOVSm', NULL, NULL, 1, '2026-05-30 03:38:46');

-- --------------------------------------------------------

--
-- Table structure for table `valoraciones_reportes`
--

CREATE TABLE `valoraciones_reportes` (
  `id_valoracion` int(10) UNSIGNED NOT NULL,
  `id_detalle` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED DEFAULT NULL,
  `calificacion` tinyint(3) UNSIGNED NOT NULL,
  `comentario` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `valoraciones_reportes`
--

INSERT INTO `valoraciones_reportes` (`id_valoracion`, `id_detalle`, `id_usuario`, `calificacion`, `comentario`, `created_at`) VALUES
(1, 2, NULL, 4, NULL, '2026-05-30 03:19:40'),
(2, 2, NULL, 4, 'Buen trabajo', '2026-05-30 03:21:01'),
(3, 2, 4, 2, 'La lampara se volvió a apagar', '2026-05-30 03:22:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indexes for table `detalle_reportes`
--
ALTER TABLE `detalle_reportes`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_detalle_reporte` (`id_reporte`),
  ADD KEY `fk_detalle_categoria` (`id_categoria`),
  ADD KEY `fk_detalle_funcionario` (`id_funcionario`);

--
-- Indexes for table `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id_notificacion`),
  ADD KEY `fk_noti_usuario` (`id_usuario`),
  ADD KEY `fk_noti_detalle` (`id_detalle`);

--
-- Indexes for table `reportes`
--
ALTER TABLE `reportes`
  ADD PRIMARY KEY (`id_reporte`),
  ADD KEY `fk_reporte_usuario` (`id_usuario`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indexes for table `seguimientos`
--
ALTER TABLE `seguimientos`
  ADD PRIMARY KEY (`id_seguimiento`),
  ADD KEY `fk_seg_detalle` (`id_detalle`),
  ADD KEY `fk_seg_realizado` (`realizado_por`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `fk_usuario_rol` (`id_rol`),
  ADD KEY `usuarios_ibfk_2` (`id_categoria_asignada`);

--
-- Indexes for table `valoraciones_reportes`
--
ALTER TABLE `valoraciones_reportes`
  ADD PRIMARY KEY (`id_valoracion`),
  ADD KEY `fk_valoracion_detalle` (`id_detalle`),
  ADD KEY `fk_valoracion_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `detalle_reportes`
--
ALTER TABLE `detalle_reportes`
  MODIFY `id_detalle` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id_notificacion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reportes`
--
ALTER TABLE `reportes`
  MODIFY `id_reporte` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `seguimientos`
--
ALTER TABLE `seguimientos`
  MODIFY `id_seguimiento` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `valoraciones_reportes`
--
ALTER TABLE `valoraciones_reportes`
  MODIFY `id_valoracion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detalle_reportes`
--
ALTER TABLE `detalle_reportes`
  ADD CONSTRAINT `detalle_ibfk_1` FOREIGN KEY (`id_reporte`) REFERENCES `reportes` (`id_reporte`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_ibfk_2` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`),
  ADD CONSTRAINT `detalle_ibfk_3` FOREIGN KEY (`id_funcionario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL;

--
-- Constraints for table `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `notificaciones_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  ADD CONSTRAINT `notificaciones_ibfk_2` FOREIGN KEY (`id_detalle`) REFERENCES `detalle_reportes` (`id_detalle`) ON DELETE SET NULL;

--
-- Constraints for table `reportes`
--
ALTER TABLE `reportes`
  ADD CONSTRAINT `reportes_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL;

--
-- Constraints for table `seguimientos`
--
ALTER TABLE `seguimientos`
  ADD CONSTRAINT `seguimientos_ibfk_1` FOREIGN KEY (`id_detalle`) REFERENCES `detalle_reportes` (`id_detalle`) ON DELETE CASCADE,
  ADD CONSTRAINT `seguimientos_ibfk_2` FOREIGN KEY (`realizado_por`) REFERENCES `usuarios` (`id_usuario`);

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`),
  ADD CONSTRAINT `usuarios_ibfk_2` FOREIGN KEY (`id_categoria_asignada`) REFERENCES `categorias` (`id_categoria`) ON DELETE SET NULL;

--
-- Constraints for table `valoraciones_reportes`
--
ALTER TABLE `valoraciones_reportes`
  ADD CONSTRAINT `valoraciones_reportes_ibfk_1` FOREIGN KEY (`id_detalle`) REFERENCES `detalle_reportes` (`id_detalle`) ON DELETE CASCADE,
  ADD CONSTRAINT `valoraciones_reportes_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
