SET NAMES utf8mb4;
-- =====================================================================
-- EcoPanamá - Script DDL (MySQL 8 / MariaDB 10.5+)
-- Entregable III - Análisis y Diseño de Sistemas, Universidad de Panamá
-- Modelo de datos según Entregable II (sección 7)
-- =====================================================================
DROP DATABASE IF EXISTS ecopanama;
CREATE DATABASE ecopanama CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecopanama;

CREATE TABLE rol (
  id_rol INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE idioma (
  id_idioma INT AUTO_INCREMENT PRIMARY KEY,
  codigo CHAR(5) NOT NULL UNIQUE,
  nombre VARCHAR(40) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE moneda (
  id_moneda INT AUTO_INCREMENT PRIMARY KEY,
  codigo_iso CHAR(3) NOT NULL UNIQUE,
  nombre VARCHAR(40) NOT NULL,
  simbolo VARCHAR(5) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE tipo_cambio (
  id_tipo_cambio INT AUTO_INCREMENT PRIMARY KEY,
  id_moneda INT NOT NULL,
  tasa_usd DECIMAL(14,6) NOT NULL COMMENT 'Unidades de USD por 1 unidad de la moneda',
  fecha DATE NOT NULL,
  CONSTRAINT fk_tc_moneda FOREIGN KEY (id_moneda) REFERENCES moneda(id_moneda),
  CONSTRAINT ck_tc_tasa CHECK (tasa_usd > 0)
) ENGINE=InnoDB;

CREATE TABLE usuario (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  id_rol INT NOT NULL,
  id_idioma INT NOT NULL,
  nombre VARCHAR(60) NOT NULL,
  apellido VARCHAR(60) NOT NULL,
  correo VARCHAR(120) NOT NULL UNIQUE,
  contrasena_hash VARCHAR(255) NOT NULL,
  telefono VARCHAR(20) NULL,
  estado VARCHAR(15) NOT NULL DEFAULT 'ACTIVO',
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_usr_rol FOREIGN KEY (id_rol) REFERENCES rol(id_rol),
  CONSTRAINT fk_usr_idioma FOREIGN KEY (id_idioma) REFERENCES idioma(id_idioma),
  CONSTRAINT ck_usr_estado CHECK (estado IN ('ACTIVO','INACTIVO'))
) ENGINE=InnoDB;

CREATE TABLE voluntario (
  id_voluntario INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT NOT NULL UNIQUE,
  cedula VARCHAR(15) NOT NULL UNIQUE,
  fecha_nacimiento DATE NOT NULL,
  habilidades VARCHAR(200) NULL,
  estado VARCHAR(15) NOT NULL DEFAULT 'ACTIVO',
  CONSTRAINT fk_vol_usr FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
) ENGINE=InnoDB;

CREATE TABLE donante (
  id_donante INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT NOT NULL UNIQUE,
  tipo_donante VARCHAR(20) NOT NULL DEFAULT 'PERSONA',
  pais VARCHAR(40) NOT NULL,
  CONSTRAINT fk_don_usr FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario),
  CONSTRAINT ck_don_tipo CHECK (tipo_donante IN ('PERSONA','ORGANIZACION'))
) ENGINE=InnoDB;

CREATE TABLE tipo_jornada (
  id_tipo_jornada INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE jornada (
  id_jornada INT AUTO_INCREMENT PRIMARY KEY,
  id_tipo_jornada INT NOT NULL,
  id_coordinador INT NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  fecha DATE NOT NULL,
  hora_inicio TIME NOT NULL,
  hora_fin TIME NOT NULL,
  ubicacion VARCHAR(150) NOT NULL,
  recursos VARCHAR(250) NULL,
  cupo_maximo INT NOT NULL,
  estado VARCHAR(15) NOT NULL DEFAULT 'PUBLICADA',
  CONSTRAINT fk_jor_tipo FOREIGN KEY (id_tipo_jornada) REFERENCES tipo_jornada(id_tipo_jornada),
  CONSTRAINT fk_jor_coord FOREIGN KEY (id_coordinador) REFERENCES usuario(id_usuario),
  CONSTRAINT ck_jor_cupo CHECK (cupo_maximo > 0),
  CONSTRAINT ck_jor_horas CHECK (hora_fin > hora_inicio),
  CONSTRAINT ck_jor_estado CHECK (estado IN ('PUBLICADA','CERRADA','CANCELADA'))
) ENGINE=InnoDB;

CREATE TABLE inscripcion (
  id_inscripcion INT AUTO_INCREMENT PRIMARY KEY,
  id_voluntario INT NOT NULL,
  id_jornada INT NOT NULL,
  fecha_inscripcion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  estado VARCHAR(15) NOT NULL DEFAULT 'CONFIRMADA',
  CONSTRAINT fk_ins_vol FOREIGN KEY (id_voluntario) REFERENCES voluntario(id_voluntario),
  CONSTRAINT fk_ins_jor FOREIGN KEY (id_jornada) REFERENCES jornada(id_jornada),
  CONSTRAINT ck_ins_estado CHECK (estado IN ('CONFIRMADA','CANCELADA'))
) ENGINE=InnoDB;
CREATE INDEX ix_ins_jornada ON inscripcion(id_jornada, estado);

CREATE TABLE asistencia (
  id_asistencia INT AUTO_INCREMENT PRIMARY KEY,
  id_inscripcion INT NOT NULL UNIQUE,
  presente BOOLEAN NOT NULL DEFAULT 0,
  horas_registradas DECIMAL(4,1) NOT NULL DEFAULT 0,
  CONSTRAINT fk_asi_ins FOREIGN KEY (id_inscripcion) REFERENCES inscripcion(id_inscripcion),
  CONSTRAINT ck_asi_horas CHECK (horas_registradas >= 0 AND horas_registradas <= 24)
) ENGINE=InnoDB;

CREATE TABLE certificado (
  id_certificado INT AUTO_INCREMENT PRIMARY KEY,
  id_asistencia INT NOT NULL UNIQUE,
  codigo VARCHAR(20) NOT NULL UNIQUE,
  fecha_emision DATE NOT NULL,
  horas_acreditadas DECIMAL(4,1) NOT NULL,
  CONSTRAINT fk_cer_asi FOREIGN KEY (id_asistencia) REFERENCES asistencia(id_asistencia)
) ENGINE=InnoDB;

CREATE TABLE metodo_pago (
  id_metodo_pago INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE donacion (
  id_donacion INT AUTO_INCREMENT PRIMARY KEY,
  id_donante INT NOT NULL,
  id_moneda INT NOT NULL,
  id_metodo_pago INT NOT NULL,
  tipo_donacion VARCHAR(15) NOT NULL,
  monto DECIMAL(14,2) NOT NULL,
  descripcion VARCHAR(200) NULL,
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  estado VARCHAR(15) NOT NULL DEFAULT 'REGISTRADA',
  CONSTRAINT fk_dn_donante FOREIGN KEY (id_donante) REFERENCES donante(id_donante),
  CONSTRAINT fk_dn_moneda FOREIGN KEY (id_moneda) REFERENCES moneda(id_moneda),
  CONSTRAINT fk_dn_metodo FOREIGN KEY (id_metodo_pago) REFERENCES metodo_pago(id_metodo_pago),
  CONSTRAINT ck_dn_monto CHECK (monto > 0),
  CONSTRAINT ck_dn_tipo CHECK (tipo_donacion IN ('MONETARIA','EN_ESPECIE')),
  CONSTRAINT ck_dn_estado CHECK (estado IN ('REGISTRADA','ANULADA'))
) ENGINE=InnoDB;
CREATE INDEX ix_don_fecha ON donacion(fecha);

CREATE TABLE recibo (
  id_recibo INT AUTO_INCREMENT PRIMARY KEY,
  id_donacion INT NOT NULL UNIQUE,
  numero VARCHAR(20) NOT NULL UNIQUE,
  fecha_emision DATE NOT NULL,
  monto_total DECIMAL(14,2) NOT NULL,
  CONSTRAINT fk_rec_don FOREIGN KEY (id_donacion) REFERENCES donacion(id_donacion)
) ENGINE=InnoDB;

CREATE TABLE incidencia (
  id_incidencia INT AUTO_INCREMENT PRIMARY KEY,
  id_jornada INT NOT NULL,
  descripcion VARCHAR(300) NOT NULL,
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  gravedad VARCHAR(10) NOT NULL,
  CONSTRAINT fk_inc_jor FOREIGN KEY (id_jornada) REFERENCES jornada(id_jornada) ON DELETE CASCADE,
  CONSTRAINT ck_inc_grav CHECK (gravedad IN ('BAJA','MEDIA','ALTA'))
) ENGINE=InnoDB;

CREATE TABLE resultado_jornada (
  id_resultado INT AUTO_INCREMENT PRIMARY KEY,
  id_jornada INT NOT NULL UNIQUE,
  arboles_sembrados INT NOT NULL DEFAULT 0,
  kg_reciclados DECIMAL(10,2) NOT NULL DEFAULT 0,
  participantes INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_res_jor FOREIGN KEY (id_jornada) REFERENCES jornada(id_jornada),
  CONSTRAINT ck_res_pos CHECK (arboles_sembrados >= 0 AND kg_reciclados >= 0 AND participantes >= 0)
) ENGINE=InnoDB;

CREATE TABLE resultado_arbol (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_resultado INT NOT NULL,
  especie VARCHAR(80) NOT NULL,
  cantidad INT NOT NULL DEFAULT 0,
  KEY idx_resarb_res (id_resultado),
  CONSTRAINT fk_resarb_res FOREIGN KEY (id_resultado) REFERENCES resultado_jornada(id_resultado) ON DELETE CASCADE,
  CONSTRAINT ck_resarb_pos CHECK (cantidad >= 0)
) ENGINE=InnoDB;

CREATE TABLE resultado_reciclaje (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_resultado INT NOT NULL,
  material VARCHAR(80) NOT NULL,
  kg DECIMAL(10,2) NOT NULL DEFAULT 0,
  KEY idx_resrec_res (id_resultado),
  CONSTRAINT fk_resrec_res FOREIGN KEY (id_resultado) REFERENCES resultado_jornada(id_resultado) ON DELETE CASCADE,
  CONSTRAINT ck_resrec_pos CHECK (kg >= 0)
) ENGINE=InnoDB;

CREATE TABLE reporte_impacto (
  id_reporte INT AUTO_INCREMENT PRIMARY KEY,
  id_resultado INT NOT NULL,
  fecha_generacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  periodo VARCHAR(20) NOT NULL,
  CONSTRAINT fk_rep_res FOREIGN KEY (id_resultado) REFERENCES resultado_jornada(id_resultado)
) ENGINE=InnoDB;

CREATE TABLE notificacion (
  id_notificacion INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT NOT NULL,
  asunto VARCHAR(120) NOT NULL,
  mensaje VARCHAR(500) NOT NULL,
  canal VARCHAR(10) NOT NULL DEFAULT 'SISTEMA',
  fecha_envio DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  leida BOOLEAN NOT NULL DEFAULT 0,
  CONSTRAINT fk_not_usr FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
) ENGINE=InnoDB;

-- Auditoría básica (trazabilidad de acciones importantes, Entregable I)
CREATE TABLE auditoria (
  id_auditoria INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT NULL,
  accion VARCHAR(60) NOT NULL,
  detalle VARCHAR(300) NULL,
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Vista: cupos disponibles por jornada
CREATE VIEW v_jornada_cupos AS
SELECT j.id_jornada, j.nombre, j.fecha, j.cupo_maximo,
       j.cupo_maximo - COALESCE(SUM(i.estado='CONFIRMADA'),0) AS cupos_disponibles
FROM jornada j LEFT JOIN inscripcion i ON i.id_jornada=j.id_jornada
GROUP BY j.id_jornada, j.nombre, j.fecha, j.cupo_maximo;
