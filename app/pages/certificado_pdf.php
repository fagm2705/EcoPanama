<?php
// Descarga del certificado de participación en PDF. El voluntario solo puede bajar los suyos.
require_role('VOLUNTARIO', 'ADMINISTRADOR', 'COORD_VOLUNTARIADO');
$cod = (string)($_GET['c'] ?? '');
$c = preg_match('/^[A-Za-z0-9\-]{3,40}$/', $cod) ? q1('SELECT c.codigo, c.fecha_emision emision, c.horas_acreditadas horas, j.nombre jornada, j.fecha, j.ubicacion,
        v.id_voluntario, CONCAT(u.nombre, " ", u.apellido) nombre
    FROM certificado c JOIN asistencia a ON a.id_asistencia=c.id_asistencia JOIN inscripcion i ON i.id_inscripcion=a.id_inscripcion
    JOIN jornada j ON j.id_jornada=i.id_jornada JOIN voluntario v ON v.id_voluntario=i.id_voluntario JOIN usuario u ON u.id_usuario=v.id_usuario
    WHERE c.codigo=?', [$cod]) : null;
if (!$c || (has_role('VOLUNTARIO') && (int)$c['id_voluntario'] !== id_voluntario())) { http_response_code(404); render_error('404'); }
audit('DESCARGA_CERTIFICADO', $c['codigo']);
$pdf = certificate_pdf($c, $_SESSION['lang'] ?? 'es');
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="Certificado-' . $c['codigo'] . '.pdf"');
header('Content-Length: ' . strlen($pdf));
echo $pdf; exit;
