<?php
// Solicitud de cambio de contraseña: envía por correo un enlace de un solo uso
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $u = filter_var($correo, FILTER_VALIDATE_EMAIL)
        ? q1('SELECT u.*, i.codigo idioma FROM usuario u JOIN idioma i ON i.id_idioma=u.id_idioma WHERE u.correo=? AND u.estado="ACTIVO"', [$correo]) : null;
    if ($u) { audit('RESET_SOLICITADO', $correo); send_reset_mail($u); }
    else audit('RESET_SOLICITADO_DESCONOCIDO', mb_substr($correo, 0, 120));
    flash(t('reset_sent'));            // misma respuesta exista o no el correo (no revela cuentas)
    redirect('login');
}
render_header(t('forgot_title')); ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label><?= e(t('email')) ?><input type="email" name="correo" required autofocus></label>
  <button class="btn"><?= e(t('send_link')) ?></button>
  <p><a href="index.php?p=login"><?= e(t('back')) ?></a></p>
</form>
<?php render_footer();
