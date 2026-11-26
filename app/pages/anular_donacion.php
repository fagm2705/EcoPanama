<?php
require_role('ADMINISTRADOR');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('donaciones');
$id = (int)($_POST['id'] ?? 0);
$d = q1('SELECT d.estado, dn.id_usuario FROM donacion d JOIN donante dn ON dn.id_donante=d.id_donante WHERE d.id_donacion=?', [$id]);
if (!$d || $d['estado'] !== 'REGISTRADA') { flash(t('cannot_void'), 'err'); redirect('donaciones'); }
ex('UPDATE donacion SET estado="ANULADA" WHERE id_donacion=?', [$id]);
notify((int)$d['id_usuario'], 'Donación anulada', "La donación #$id fue anulada por la administración.");
audit('ANULA_DONACION', "id $id");
flash(t('voided_ok')); redirect('donaciones');
