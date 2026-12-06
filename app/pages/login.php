<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (login(trim($_POST['correo'] ?? ''), $_POST['clave'] ?? '')) redirect('home');
    flash(t('bad_login'), 'err');
}
render_header(t('login')); ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label><?= e(t('email')) ?><input type="email" name="correo" required autofocus></label>
  <label><?= e(t('password')) ?><input type="password" name="clave" required></label>
  <button class="btn"><?= e(t('enter')) ?></button>
  <p><a href="index.php?p=registro"><?= e(t('register')) ?></a> · <a href="index.php?p=olvide_clave"><?= e(t('forgot')) ?></a></p>
</form>
<?php render_about(); render_footer();
