<?php
// Baja lógica / reactivación de usuarios (el usuario de BD no tiene DELETE: principio de mínimo privilegio)
require_role('ADMINISTRADOR');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin_usuarios');
$id = (int)($_POST['id'] ?? 0); $estado = $_POST['estado'] ?? '';
if (!in_array($estado, ['ACTIVO', 'INACTIVO'], true) || !q1('SELECT 1 FROM usuario WHERE id_usuario=?', [$id])) { flash(t('invalid', ['id']), 'err'); redirect('admin_usuarios'); }
if ($id === user()['id']) { flash(t('not_self'), 'err'); redirect('admin_usuarios'); }
if ($estado === 'INACTIVO') {
    $adm = q1('SELECT COUNT(*) n FROM usuario u JOIN rol r ON r.id_rol=u.id_rol WHERE r.nombre="ADMINISTRADOR" AND u.estado="ACTIVO" AND u.id_usuario<>?', [$id]);
    $esAdm = q1('SELECT 1 FROM usuario u JOIN rol r ON r.id_rol=u.id_rol WHERE r.nombre="ADMINISTRADOR" AND u.id_usuario=?', [$id]);
    if ($esAdm && (int)$adm['n'] < 1) { flash(t('last_admin'), 'err'); redirect('admin_usuarios'); }
}
ex('UPDATE usuario SET estado=? WHERE id_usuario=?', [$estado, $id]);
if ($estado === 'INACTIVO') notify($id, 'Cuenta desactivada', 'Su cuenta de EcoPanamá fue desactivada por la administración.', true);
else notify($id, 'Cuenta reactivada', 'Su cuenta de EcoPanamá fue reactivada. Ya puede iniciar sesión.');
audit($estado === 'INACTIVO' ? 'BAJA_USUARIO' : 'ACTIVA_USUARIO', "id $id");
flash(t('user_state_ok')); redirect('admin_usuarios');
