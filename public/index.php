<?php
// Controlador frontal de EcoPanamá: enruta ?p=<página> hacia app/pages/<página>.php
declare(strict_types=1);
$base = __DIR__ . '/../app';
foreach (['db', 'auth', 'i18n', 'export', 'layout'] as $l) require "$base/lib/$l.php";
start_session();
$routes = ['home','login','logout','lang','registro','jornadas','inscribir','mis_inscripciones','cancelar_inscripcion','certificados',
           'donar','donaciones','recibo','anular_donacion','reporte_donaciones','jornada_plan','asistencia','incidencia','resultados','reporte_impacto'];
$p = $_GET['p'] ?? 'home';
if (!in_array($p, $routes, true)) { http_response_code(404); render_error('404'); }
csrf_check();
try {
    require "$base/pages/$p.php";
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    render_error('Error de base de datos. Intente de nuevo más tarde.');
}
