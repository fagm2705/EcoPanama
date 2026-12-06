-- Desglose del impacto: tipos de árboles (especies) y tipos de material reciclado.
-- Ejecutar UNA vez sobre una base ya creada con 01_schema_DDL.sql (con root / phpMyAdmin).
USE ecopanama;

CREATE TABLE IF NOT EXISTS resultado_arbol (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_resultado INT NOT NULL,
  especie VARCHAR(80) NOT NULL,
  cantidad INT NOT NULL DEFAULT 0,
  KEY idx_resarb_res (id_resultado),
  CONSTRAINT fk_resarb_res FOREIGN KEY (id_resultado) REFERENCES resultado_jornada(id_resultado) ON DELETE CASCADE,
  CONSTRAINT ck_resarb_pos CHECK (cantidad >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS resultado_reciclaje (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_resultado INT NOT NULL,
  material VARCHAR(80) NOT NULL,
  kg DECIMAL(10,2) NOT NULL DEFAULT 0,
  KEY idx_resrec_res (id_resultado),
  CONSTRAINT fk_resrec_res FOREIGN KEY (id_resultado) REFERENCES resultado_jornada(id_resultado) ON DELETE CASCADE,
  CONSTRAINT ck_resrec_pos CHECK (kg >= 0)
) ENGINE=InnoDB;

-- La página Resultados reemplaza el desglose de una jornada al guardarla (DELETE + INSERT).
-- El usuario de la aplicación solo tenía SELECT/INSERT/UPDATE, así que se le agrega DELETE
-- únicamente sobre estas dos tablas (mínimo privilegio).
GRANT DELETE ON ecopanama.resultado_arbol     TO 'ecopanama_app'@'localhost';
GRANT DELETE ON ecopanama.resultado_reciclaje TO 'ecopanama_app'@'localhost';
GRANT DELETE ON ecopanama.resultado_arbol     TO 'ecopanama_app'@'127.0.0.1';
GRANT DELETE ON ecopanama.resultado_reciclaje TO 'ecopanama_app'@'127.0.0.1';
