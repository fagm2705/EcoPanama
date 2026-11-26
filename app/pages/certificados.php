<?php
require_role('VOLUNTARIO');
$rows = q('SELECT c.codigo, c.fecha_emision, c.horas_acreditadas, j.nombre FROM certificado c
  JOIN asistencia a ON a.id_asistencia=c.id_asistencia JOIN inscripcion i ON i.id_inscripcion=a.id_inscripcion
  JOIN jornada j ON j.id_jornada=i.id_jornada WHERE i.id_voluntario=? ORDER BY c.fecha_emision DESC', [id_voluntario()]);
render_header(t('certs'));
if (!$rows) echo '<p>' . e(t('none')) . '</p>'; else { ?>
<table><tr><th><?= e(t('code')) ?></th><th><?= e(t('jornada')) ?></th><th><?= e(t('date')) ?></th><th><?= e(t('hours')) ?></th></tr>
<?php foreach ($rows as $r) echo '<tr><td>' . e($r['codigo']) . '</td><td>' . e($r['nombre']) . '</td><td>' . e($r['fecha_emision']) . '</td><td>' . e($r['horas_acreditadas']) . '</td></tr>'; ?></table>
<?php } render_footer();
