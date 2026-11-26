<?php
// A3 de CU-01: cancelar inscripción vigente antes de la fecha de la jornada
require_role('VOLUNTARIO');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('mis_inscripciones');
$n = ex('UPDATE inscripcion i JOIN jornada j ON j.id_jornada=i.id_jornada SET i.estado="CANCELADA"
         WHERE i.id_inscripcion=? AND i.id_voluntario=? AND i.estado="CONFIRMADA" AND j.fecha > CURDATE()', [(int)($_POST['id'] ?? 0), id_voluntario()]);
if ($n) { audit('CANCELA_INSCRIPCION', (string)(int)$_POST['id']); notify(user()['id'], 'Inscripción cancelada', 'Su inscripción fue cancelada.'); flash(t('cancelled')); }
else flash(t('not_open'), 'err');
redirect('mis_inscripciones');
