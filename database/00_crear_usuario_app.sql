-- Usuario de aplicación con privilegios mínimos (sin DELETE/DROP/ALTER): el sistema usa bajas lógicas (columna estado)
CREATE USER IF NOT EXISTS 'ecopanama_app'@'localhost' IDENTIFIED BY 'EcoApp#2026';
CREATE USER IF NOT EXISTS 'ecopanama_app'@'127.0.0.1' IDENTIFIED BY 'EcoApp#2026';
GRANT SELECT, INSERT, UPDATE ON ecopanama.* TO 'ecopanama_app'@'localhost';
GRANT SELECT, INSERT, UPDATE ON ecopanama.* TO 'ecopanama_app'@'127.0.0.1';
FLUSH PRIVILEGES;
