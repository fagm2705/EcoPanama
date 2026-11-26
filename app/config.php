<?php
// Configuración de EcoPanamá. Puede sobrescribirse con variables de entorno.
return [
    'db_host' => getenv('ECO_DB_HOST') ?: '127.0.0.1',
    'db_port' => getenv('ECO_DB_PORT') ?: '3306',
    'db_name' => getenv('ECO_DB_NAME') ?: 'ecopanama',
    'db_user' => getenv('ECO_DB_USER') ?: 'ecopanama_app',
    'db_pass' => getenv('ECO_DB_PASS') ?: 'EcoApp#2026',
    'db_socket' => getenv('ECO_DB_SOCKET') ?: '',
    'moneda_ref' => 'USD',
];
