CREATE TABLE IF NOT EXISTS `valoraciones_reportes` (
  `id_valoracion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_detalle` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED DEFAULT NULL,
  `calificacion` tinyint(3) UNSIGNED NOT NULL,
  `comentario` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_valoracion`),
  KEY `fk_valoracion_detalle` (`id_detalle`),
  KEY `fk_valoracion_usuario` (`id_usuario`),
  CONSTRAINT `valoraciones_reportes_ibfk_1`
    FOREIGN KEY (`id_detalle`) REFERENCES `detalle_reportes` (`id_detalle`) ON DELETE CASCADE,
  CONSTRAINT `valoraciones_reportes_ibfk_2`
    FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_valoracion_calificacion` CHECK (`calificacion` BETWEEN 0 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
