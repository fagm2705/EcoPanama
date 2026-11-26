SET NAMES utf8mb4;
-- EcoPanamá - Datos iniciales y de prueba (DML). Contraseña de todos los usuarios de prueba: Eco2026!
USE ecopanama;
INSERT INTO rol (nombre) VALUES ('ADMINISTRADOR'),('VOLUNTARIO'),('DONANTE'),('COORD_VOLUNTARIADO'),('COORD_PROYECTOS');
INSERT INTO idioma (codigo,nombre) VALUES ('es','Español'),('en','English');
INSERT INTO moneda (codigo_iso,nombre,simbolo) VALUES ('USD','Dólar estadounidense','$'),('EUR','Euro','€'),('PAB','Balboa panameño','B/.'),('GBP','Libra esterlina','£');
INSERT INTO tipo_cambio (id_moneda,tasa_usd,fecha) VALUES (1,1.000000,'2026-11-01'),(2,1.080000,'2026-11-01'),(3,1.000000,'2026-11-01'),(4,1.270000,'2026-11-01');
INSERT INTO metodo_pago (nombre) VALUES ('Tarjeta'),('Transferencia'),('Efectivo'),('Especie');
INSERT INTO tipo_jornada (nombre) VALUES ('Reforestación'),('Reciclaje');

INSERT INTO usuario (id_rol,id_idioma,nombre,apellido,correo,contrasena_hash,telefono) VALUES
(1,1,'Ana','Administradora','admin@ecopanama.org','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0001'),
(5,1,'Carlos','Mendoza','proyectos@ecopanama.org','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0002'),
(4,1,'Lucía','Ríos','voluntariado@ecopanama.org','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0003'),
(2,1,'María','Pérez','maria@correo.com','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0004'),
(2,1,'José','Batista','jose@correo.com','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0005'),
(2,2,'Emily','Clark','emily@correo.com','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0006'),
(3,1,'Fundación','Verde S.A.','donante@verde.com','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','6000-0007'),
(3,2,'John','Smith','john@correo.com','$2y$10$FigHTe5FImyEgy6y8rGAQOffuSXAnk72GMBEGBP9BBi1NJC67RRR6','+1-555-0100');
INSERT INTO voluntario (id_usuario,cedula,fecha_nacimiento,habilidades) VALUES
(4,'8-912-2026','1999-03-14','Siembra, logística'),
(5,'7-713-558','1998-07-02','Primeros auxilios'),
(6,'PE-1-2345','2001-11-20','Traducción, fotografía');
INSERT INTO donante (id_usuario,tipo_donante,pais) VALUES (7,'ORGANIZACION','Panamá'),(8,'PERSONA','Estados Unidos');

INSERT INTO jornada (id_tipo_jornada,id_coordinador,nombre,fecha,hora_inicio,hora_fin,ubicacion,recursos,cupo_maximo,estado) VALUES
(1,2,'Reforestación Cerro Azul','2026-10-17','07:00','12:00','Cerro Azul, Panamá','200 plántulas, 20 palas',30,'CERRADA'),
(2,2,'Reciclaje comunitario San Miguelito','2026-10-31','08:00','12:00','San Miguelito, Panamá','Bolsas, guantes, balanza',20,'CERRADA'),
(1,2,'Reforestación Cuenca del Canal','2026-11-28','07:00','13:00','Gamboa, Colón','300 plántulas, 25 palas',25,'PUBLICADA'),
(2,2,'Jornada de reciclaje Costa del Este','2026-12-05','08:00','11:00','Costa del Este, Panamá','Contenedores, guantes',2,'PUBLICADA'),
(1,2,'Reforestación Cerro Ancón','2026-12-12','07:30','12:30','Cerro Ancón, Panamá','150 plántulas',40,'PUBLICADA');

INSERT INTO inscripcion (id_voluntario,id_jornada,fecha_inscripcion,estado) VALUES
(1,1,'2026-10-01 10:00:00','CONFIRMADA'),(2,1,'2026-10-02 09:30:00','CONFIRMADA'),(3,1,'2026-10-03 15:10:00','CONFIRMADA'),
(1,2,'2026-10-15 11:00:00','CONFIRMADA'),(2,2,'2026-10-16 08:45:00','CANCELADA'),
(3,4,'2026-11-05 10:00:00','CONFIRMADA');
INSERT INTO asistencia (id_inscripcion,presente,horas_registradas) VALUES (1,1,5.0),(2,1,5.0),(3,0,0),(4,1,4.0);
INSERT INTO certificado (id_asistencia,codigo,fecha_emision,horas_acreditadas) VALUES (1,'CERT-2026-0001','2026-10-18',5.0),(2,'CERT-2026-0002','2026-10-18',5.0),(4,'CERT-2026-0003','2026-11-01',4.0);
INSERT INTO resultado_jornada (id_jornada,arboles_sembrados,kg_reciclados,participantes) VALUES (1,180,0,2),(2,0,350.50,1);
INSERT INTO reporte_impacto (id_resultado,fecha_generacion,periodo) VALUES (1,'2026-10-20 09:00:00','2026-10'),(2,'2026-11-02 09:00:00','2026-10');
INSERT INTO incidencia (id_jornada,descripcion,fecha,gravedad) VALUES (1,'Lluvia fuerte retrasó la siembra 40 minutos.','2026-10-17 09:30:00','BAJA');

INSERT INTO donacion (id_donante,id_moneda,id_metodo_pago,tipo_donacion,monto,fecha,estado) VALUES
(1,3,2,'MONETARIA',1500.00,'2026-10-05 10:00:00','REGISTRADA'),
(2,2,1,'MONETARIA',200.00,'2026-10-20 14:20:00','REGISTRADA'),
(2,1,1,'MONETARIA',75.50,'2026-11-03 09:15:00','REGISTRADA'),
(1,3,4,'EN_ESPECIE',300.00,'2026-11-08 16:00:00','ANULADA');
INSERT INTO recibo (id_donacion,numero,fecha_emision,monto_total) VALUES
(1,'REC-2026-0001','2026-10-05',1500.00),(2,'REC-2026-0002','2026-10-20',200.00),(3,'REC-2026-0003','2026-11-03',75.50);
INSERT INTO notificacion (id_usuario,asunto,mensaje,canal) VALUES (4,'Inscripción confirmada','Su inscripción en Reforestación Cerro Azul fue confirmada.','SISTEMA');
