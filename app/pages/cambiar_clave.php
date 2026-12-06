<?php
// Cambio de contraseña del usuario autenticado (cualquier rol, incluido el administrador)
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actual = $_POST['actual'] ?? ''; $nueva = $_POST['nueva'] ?? ''; $conf = $_POST['confirmar'] ?? '';
    $u = q1('SELECT contrasena_hash FROM usuario WHERE id_usuario=?', [user()['id']]);
    if (!$u || !password_verify($actual, $u['contrasena_hash'])) { audit('CAMBIO_CLAVE_FALLIDO'); flash(t('pw_wrong'), 'err'); }
    elseif ($e = password_error($nueva)) flash($e, 'err');
    elseif ($nueva !== $conf) flash(t('pw_mismatch'), 'err');
    elseif (password_verify($nueva, $u['contrasena_hash'])) flash(t('pw_same'), 'err');
    else {
        ex('UPDATE usuario SET contrasena_hash=? WHERE id_usuario=?', [password_hash($nueva, PASSWORD_BCRYPT), user()['id']]);
        session_regenerate_id(true);
        notify(user()['id'], 'Contraseña actualizada', 'Su contraseña fue cambiada correctamente.');
        audit('CAMBIO_CLAVE'); flash(t('pw_changed')); redirect('home');
    }
}
render_header(t('change_pw')); ?>
<form method="post" class="card narrow" autocomplete="off"><?= csrf_field() ?>
  <label><?= e(t('current_pw')) ?><input type="password" name="actual" required autofocus></label>
  <label><?= e(t('new_pw')) ?><input type="password" name="nueva" required minlength="8"></label>
  <label><?= e(t('confirm_pw')) ?><input type="password" name="confirmar" required minlength="8"></label>
  <small><?= e(t('pw_policy')) ?></small><br>
  <button class="btn"><?= e(t('save')) ?></button>
</form>
<?php render_footer();
