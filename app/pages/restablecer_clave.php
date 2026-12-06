<?php
// Paso 2 de la recuperación: el enlace del correo permite fijar una contraseña nueva
$tok = $_GET['t'] ?? '';
$u = reset_user($tok);
if (!$u) { audit('RESET_ENLACE_INVALIDO'); flash(t('reset_bad'), 'err'); redirect('olvide_clave'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nueva = $_POST['nueva'] ?? '';
    if ($e = password_error($nueva)) flash($e, 'err');
    elseif ($nueva !== ($_POST['confirmar'] ?? '')) flash(t('pw_mismatch'), 'err');
    else {
        ex('UPDATE usuario SET contrasena_hash=? WHERE id_usuario=?', [password_hash($nueva, PASSWORD_BCRYPT), $u['id_usuario']]);
        notify((int)$u['id_usuario'], 'Contraseña restablecida', 'Su contraseña fue restablecida mediante el enlace enviado a su correo.');
        audit('RESET_CLAVE', $u['correo']);
        flash(t('reset_ok')); redirect('login');
    }
}
render_header(t('reset_title')); ?>
<form method="post" class="card narrow" autocomplete="off"><?= csrf_field() ?>
  <p><?= e($u['correo']) ?></p>
  <label><?= e(t('new_pw')) ?><input type="password" name="nueva" required minlength="8" autofocus></label>
  <label><?= e(t('confirm_pw')) ?><input type="password" name="confirmar" required minlength="8"></label>
  <small><?= e(t('pw_policy')) ?></small><br>
  <button class="btn"><?= e(t('save')) ?></button>
</form>
<?php render_footer();
