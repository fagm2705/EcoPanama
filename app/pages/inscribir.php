<?php
// CU-01 (pasos 4-7): validar cupo, confirmar inscripción y notificar
require_role('VOLUNTARIO');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('jornadas');
$idJ = (int)($_POST['id'] ?? 0); $vid = id_voluntario();
$pdo = db(); $pdo->beginTransaction();
$j = q1('SELECT * FROM jornada WHERE id_jornada=? FOR UPDATE', [$idJ]);   // bloqueo para evitar sobrecupo
if (!$j || $j['estado'] !== 'PUBLICADA' || $j['fecha'] < date('Y-m-d')) { $pdo->rollBack(); flash(t('not_open'), 'err'); redirect('jornadas'); }
if (q1('SELECT 1 FROM inscripcion WHERE id_voluntario=? AND id_jornada=? AND estado="CONFIRMADA"', [$vid, $idJ])) { $pdo->rollBack(); flash(t('already'), 'err'); redirect('jornadas'); }
$ocup = (int) q1('SELECT COUNT(*) n FROM inscripcion WHERE id_jornada=? AND estado="CONFIRMADA"', [$idJ])['n'];
if ($ocup >= (int)$j['cupo_maximo']) { $pdo->rollBack(); flash(t('no_quota'), 'err'); redirect('jornadas'); }   // A1
ex('INSERT INTO inscripcion (id_voluntario,id_jornada) VALUES (?,?)', [$vid, $idJ]);
notify(user()['id'], 'Inscripción confirmada', 'Su inscripción en ' . $j['nombre'] . ' fue confirmada.');
$pdo->commit();
audit('INSCRIPCION', "jornada $idJ");
flash(t('enrolled', [$j['nombre']])); redirect('mis_inscripciones');
