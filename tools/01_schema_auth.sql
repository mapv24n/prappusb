-- Esquema mínimo de autenticación (roles + hash)
CREATE DATABASE IF NOT EXISTS practicas_unisimon
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE practicas_unisimon;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('estudiante','tutor_academico','tutor_empresarial','lider_practicas','admin') NOT NULL DEFAULT 'estudiante',
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
