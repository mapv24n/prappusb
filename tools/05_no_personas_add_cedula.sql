-- =====================================================
-- Ajuste de BD para proyecto SIN tabla `personas`
-- =====================================================

USE practicas_unisimon;

-- 1) Asegurar columna `cedula` en usuarios (si no existe, este ALTER fallará).
-- Si ya existe, ignora el error o comenta la línea.
ALTER TABLE usuarios
  ADD COLUMN cedula BIGINT NULL AFTER email;

-- 2) Si tu tabla usuarios aún tiene `cedula_persona`, puedes copiar a `cedula` (opcional)
-- UPDATE usuarios SET cedula = cedula_persona WHERE cedula IS NULL AND cedula_persona IS NOT NULL;

-- 3) Recomendación: index para búsquedas
CREATE INDEX idx_usuarios_cedula ON usuarios(cedula);

-- Nota: MySQL/MariaDB no soportan "IF NOT EXISTS" en CREATE INDEX en muchas versiones.
-- Si ya existe el índice, ignora el error o comenta la línea.

