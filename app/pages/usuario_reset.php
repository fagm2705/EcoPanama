<?php
// El administrador envía al usuario el correo para cambiar su contraseña
require_role('ADMINISTRADOR');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin_usuarios');
$u = q1('SELECT u.*, i.codigo idioma FROM usuario u JOIN idioma i ON i.id_idioma=u.id_idioma WHERE u.id_usuario=? AND u.estado="ACTIVO"', [(int)($_POST['id'] ?? 0)]);
if (!$u) { flash(t('none'), 'err'); redirect('admin_usuarios'); }
audit('ADMIN_SOLICITA_RESET', $u['correo']);
if (send_reset_mail($u)) flash(t('reset_mail_ok', [$u['correo']])); else flash(t('reset_mail_fail', [$u['correo']]), 'err');
redirect('admin_usuarios');
