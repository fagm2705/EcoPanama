<?php
// Baja lógica de una jornada: pasa a CANCELADA y avisa a los voluntarios inscritos
require_role('ADMINISTRADOR', 'COORD_PROYECTOS');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('jornadas');
$id = (int)($_POST['id'] ?? 0);
$j = q1('SELECT nombre, estado FROM jornada WHERE id_jornada=?', [$id]);
if (!$j) { flash(t('none'), 'err'); redirect('jornadas'); }
if ($j['estado'] !== 'CANCELADA') {
    ex('UPDATE jornada SET estado="CANCELADA" WHERE id_jornada=?', [$id]);
    notify_inscritos($id, 'Jornada cancelada', 'La jornada "' . $j['nombre'] . '" fue cancelada por la organización.');
    audit('CANCELA_JORNADA', "id $id");
}
flash(t('event_cancelled')); redirect('jornadas');
