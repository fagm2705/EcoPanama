<?php
// Configuración de EcoPanamá. Puede sobrescribirse con variables de entorno.
$local = __DIR__ . '/config.local.php';
if (is_file($local)) return require $local;
return [
    'db_host' => getenv('ECO_DB_HOST') ?: '127.0.0.1',
    'db_port' => getenv('ECO_DB_PORT') ?: '3306',
    'db_name' => getenv('ECO_DB_NAME') ?: 'ecopanama',
    'db_user' => getenv('ECO_DB_USER') ?: 'ecopanama_app',
    'db_pass' => getenv('ECO_DB_PASS') ?: 'EcoApp#2026',
    'db_socket' => getenv('ECO_DB_SOCKET') ?: '',
    'moneda_ref' => 'USD',
    // Correo (recuperación de contraseña y notificaciones). driver: 'mail' (PHP mail()), 'smtp', 'brevo' (API HTTPS) o 'file' (pruebas).
    // Para SMTP/Gmail ponga estos datos en config.local.php (nunca en el código ni en GitHub).
    'mail_driver' => 'mail', 'mail_from' => 'no-reply@ecopanama.org', 'mail_from_name' => 'EcoPanamá',
    'smtp_host' => '', 'smtp_port' => 465, 'smtp_secure' => 'ssl', 'smtp_user' => '', 'smtp_pass' => '',
    'brevo_key' => '',          // clave API de Brevo (solo si mail_driver = 'brevo')
    'mail_nueva_jornada' => true,    // avisar por correo a todos los voluntarios cuando se publica una jornada nueva
    'mail_notificaciones' => true,   // además de la notificación interna, enviar el correo (inscripción, donación, etc.)
    'app_url' => '',            // p. ej. https://ecopanama.infinityfreeapp.com/ (si se deja vacío se deduce de la petición)
    'reset_ttl_min' => 60, 'reset_link_en_pantalla' => false,
];
