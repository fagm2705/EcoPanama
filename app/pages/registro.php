<?php
// CU-02 Registrar Voluntario
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = array_map('trim', $_POST);
    if ($d['nombre'] === '' || $d['apellido'] === '') $err[] = t('name');
    if (!filter_var($d['correo'] ?? '', FILTER_VALIDATE_EMAIL)) $err[] = t('email');
    if (strlen($d['clave'] ?? '') < 8) $err[] = t('password') . ' (min. 8)';
    if (!preg_match('/^[A-Za-z0-9\-]{5,15}$/', $d['cedula'] ?? '')) $err[] = t('cedula');
    $nac = DateTime::createFromFormat('Y-m-d', $d['nacimiento'] ?? '');
    if (!$nac || $nac > new DateTime('-16 years')) $err[] = t('birth') . ' (>=16)';
    if (!in_array($d['idioma'] ?? '', ['es', 'en'], true)) $err[] = t('language');
    if (!$err) {
        $pdo = db(); $pdo->beginTransaction();
        try {
            ex('INSERT INTO usuario (id_rol,id_idioma,nombre,apellido,correo,contrasena_hash,telefono)
                VALUES ((SELECT id_rol FROM rol WHERE nombre="VOLUNTARIO"),(SELECT id_idioma FROM idioma WHERE codigo=?),?,?,?,?,?)',
               [$d['idioma'], $d['nombre'], $d['apellido'], $d['correo'], password_hash($d['clave'], PASSWORD_BCRYPT), $d['telefono'] ?: null]);
            $uid = last_id();
            ex('INSERT INTO voluntario (id_usuario,cedula,fecha_nacimiento,habilidades) VALUES (?,?,?,?)', [$uid, $d['cedula'], $d['nacimiento'], $d['habilidades'] ?: null]);
            notify($uid, 'Bienvenido a EcoPanamá', 'Su registro como voluntario fue exitoso.');
            $pdo->commit();
            audit('REGISTRO_VOLUNTARIO', $d['correo']);
            flash(t('registered_ok')); redirect('login');
        } catch (PDOException $ex) {
            $pdo->rollBack();
            if ($ex->getCode() === '23000') { $err[] = t('email_used'); } else throw $ex;
        }
    }
    if ($err) flash(t('invalid', [implode(', ', $err)]), 'err');
}
$v = fn($k) => e($_POST[$k] ?? '');
render_header(t('register')); ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label><?= e(t('name')) ?><input name="nombre" value="<?= $v('nombre') ?>" required maxlength="60"></label>
  <label><?= e(t('lastname')) ?><input name="apellido" value="<?= $v('apellido') ?>" required maxlength="60"></label>
  <label><?= e(t('email')) ?><input type="email" name="correo" value="<?= $v('correo') ?>" required></label>
  <label><?= e(t('password')) ?><input type="password" name="clave" required minlength="8"></label>
  <label><?= e(t('phone')) ?><input name="telefono" value="<?= $v('telefono') ?>" maxlength="20"></label>
  <label><?= e(t('cedula')) ?><input name="cedula" value="<?= $v('cedula') ?>" required></label>
  <label><?= e(t('birth')) ?><input type="date" name="nacimiento" value="<?= $v('nacimiento') ?>" required></label>
  <label><?= e(t('skills')) ?><input name="habilidades" value="<?= $v('habilidades') ?>" maxlength="200"></label>
  <label><?= e(t('language')) ?><select name="idioma"><option value="es">Español</option><option value="en">English</option></select></label>
  <button class="btn"><?= e(t('save')) ?></button>
</form>
<?php render_footer();
