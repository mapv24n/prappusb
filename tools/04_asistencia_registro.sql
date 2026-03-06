-- Formato F-SE-63C: Registro de asistencia (estudiante diligencia; tutor empresarial y académico firman)
-- Ejecutar después del esquema base.

USE practicas_unisimon;

CREATE TABLE IF NOT EXISTS asistencia_registro (
  id INT AUTO_INCREMENT PRIMARY KEY,
  practica_id INT NOT NULL,

  institucion_empresa VARCHAR(255) NULL,
  programa_academico VARCHAR(255) NULL,
  estudiante_en_practica VARCHAR(255) NULL,
  area VARCHAR(255) NULL,

  -- flujo
  estado ENUM('borrador','enviado','firmado_empresarial','firmado_completo') NOT NULL DEFAULT 'borrador',
  enviado_en DATETIME NULL,
  creado_por_usuario_id INT NULL,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en DATETIME NULL,

  -- firma tutor empresarial
  firmado_tutor_empresarial TINYINT(1) NOT NULL DEFAULT 0,
  firmado_empresarial_en DATETIME NULL,
  firmado_empresarial_por_usuario_id INT NULL,

  -- firma tutor académico
  firmado_tutor_academico TINYINT(1) NOT NULL DEFAULT 0,
  firmado_academico_en DATETIME NULL,
  firmado_academico_por_usuario_id INT NULL,
  fecha_revision DATE NULL,

  CONSTRAINT fk_asist_reg_practica FOREIGN KEY (practica_id) REFERENCES practica(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_asist_reg_creado_por FOREIGN KEY (creado_por_usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_asist_reg_firmado_emp_por FOREIGN KEY (firmado_empresarial_por_usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_asist_reg_firmado_acad_por FOREIGN KEY (firmado_academico_por_usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS asistencia_semana (
  id INT AUTO_INCREMENT PRIMARY KEY,
  registro_id INT NOT NULL,

  numero_semana INT NOT NULL,
  fecha_desde DATE NULL,
  fecha_hasta DATE NULL,
  actividades TEXT NULL,
  horas_cumplidas DECIMAL(5,2) NULL,

  aprobado_tutor_empresarial TINYINT(1) NOT NULL DEFAULT 0,
  aprobado_en DATETIME NULL,

  CONSTRAINT fk_asist_sem_reg FOREIGN KEY (registro_id) REFERENCES asistencia_registro(id) ON DELETE CASCADE ON UPDATE CASCADE,
  UNIQUE KEY uniq_registro_semana (registro_id, numero_semana)
);
