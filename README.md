# EcoPanamá — Sistema de gestión (Entregable III)
Universidad de Panamá · Análisis y Diseño de Sistemas · PHP 8 + MySQL/MariaDB

## Instalación rápida
```
cd database
mysql -u root -p --default-character-set=utf8mb4 < 03_backup_ecopanama.sql   # o 01_schema_DDL.sql + 02_datos_prueba_DML.sql
mysql -u root -p < 00_crear_usuario_app.sql
cd .. && php -S 0.0.0.0:8080 -t public
```
Abrir Sistema en línea: https://ecopanama.42web.io/index.php?p=login · Usuarios de prueba (contraseña `Eco2026!`):
admin@ecopanama.org, proyectos@ecopanama.org, voluntariado@ecopanama.org, maria@correo.com, donante@verde.com, john@correo.com

## Pruebas
`python3 tests/run_tests.py http://127.0.0.1:8080/index.php` (restaura la BD desde el respaldo; 52 casos).
Variable `ECO_ROOT_SOCKET` indica el socket de MySQL del usuario root (por defecto /tmp/mysql.sock); edite la función `sql()` y la restauración si usa conexión TCP con contraseña.

## Contenido
database/ (DDL, DML, respaldo) · app/ y public/ (código) · tests/ · samples/ (reportes xls/txt/pdf) · diagramas/ (imágenes de los diagramas del Entregable II)
