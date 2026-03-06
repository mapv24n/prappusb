-- Agrega campos para registro de asesoría / asistencia (encuentro)
USE practicas_unisimon;

ALTER TABLE encuentro
  ADD COLUMN fecha DATE NULL AFTER numero_encuentro,
  ADD COLUMN hora_inicio TIME NULL AFTER fecha,
  ADD COLUMN hora_final TIME NULL AFTER hora_inicio,
  ADD COLUMN actividades TEXT NULL AFTER hora_final,
  ADD COLUMN conclusiones TEXT NULL AFTER actividades,
  ADD COLUMN firmado_estudiante TINYINT(1) NOT NULL DEFAULT 0 AFTER activo,
  ADD COLUMN firmado_en TIMESTAMP NULL DEFAULT NULL AFTER firmado_estudiante,
  ADD COLUMN firmado_por_usuario_id INT NULL AFTER firmado_en;

-- (opcional) FK de auditoría (si tu motor lo permite sin problemas)
ALTER TABLE encuentro
  ADD CONSTRAINT fk_encuentro_firmado_por_usuario
  FOREIGN KEY (firmado_por_usuario_id) REFERENCES usuarios(id)
  ON DELETE SET NULL ON UPDATE CASCADE;
