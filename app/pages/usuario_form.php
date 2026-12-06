<?php
// CRUD de usuarios: crear y editar (con perfil de voluntario o donante según el rol)
require_role('ADMINISTRADOR');
$id = (int)($_GET['id'] ?? 0);
$cur = $id ? q1('SELECT u.*, r.nombre rol, i.codigo idioma FROM usuario u JOIN rol r ON r.id_rol=u.id_rol JOIN idioma i ON i.id_idioma=u.id_idioma WHERE u.id_usuario=?', [$id]) : null;
if ($id && !$cur) { flash(t('none'), 'err'); redirect('admin_usuarios'); }
$vol = $cur ? q1('SELECT * FROM voluntario WHERE id_usuario=?', [$id]) : null;
$don = $cur ? q1('SELECT * FROM donante WHERE id_usuario=?', [$id]) : null;
$roles = q('SELECT * FROM rol ORDER BY nombre');
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = array_map(fn($x) => is_string($x) ? trim($x) : $x, $_POST);
    $rol = q1('SELECT id_rol, nombre FROM rol WHERE id_rol=?', [(int)($d['rol'] ?? 0)]);
    if ($d['nombre'] === '' || $d['apellido'] === '') $err[] = t('name');
    if (!filter_var($d['correo'] ?? '', FILTER_VALIDATE_EMAIL)) $err[] = t('email');
    if (!$rol) $err[] = t('role');
    if (!in_array($d['idioma'] ?? '', ['es', 'en'], true)) $err[] = t('language');
    if (!$cur && ($d['clave'] ?? '') !== '' && ($e = password_error($d['clave']))) $err[] = $e;
    $estado = $cur ? ($d['estado'] ?? 'ACTIVO') : 'ACTIVO';
    if (!in_array($estado, ['ACTIVO', 'INACTIVO'], true)) $err[] = t('status');
    if ($rol && $rol['nombre'] === 'VOLUNTARIO') {
        if (!preg_match('/^[A-Za-z0-9\-]{5,15}$/', $d['cedula'] ?? '')) $err[] = t('cedula');
        if (!DateTime::createFromFormat('Y-m-d', $d['nacimiento'] ?? '')) $err[] = t('birth');
    }
    if ($rol && $rol['nombre'] === 'DONANTE') {
        if (!in_array($d['tipo_donante'] ?? '', ['PERSONA', 'ORGANIZACION'], true)) $err[] = t('donor_type');
        if (($d['pais'] ?? '') === '' || mb_strlen($d['pais']) > 40) $err[] = t('country');
    }
    if ($cur && (int)$cur['id_usuario'] === user()['id'] && ($rol['nombre'] ?? '') !== 'ADMINISTRADOR') $err[] = t('not_self');
    if ($cur && (int)$cur['id_usuario'] === user()['id'] && $estado !== 'ACTIVO') $err[] = t('not_self');
    if (!$err) {
        $pdo = db(); $pdo->beginTransaction();
        try {
            $idi = '(SELECT id_idioma FROM idioma WHERE codigo=?)';
            if ($cur) {
                ex("UPDATE usuario SET id_rol=?, id_idioma=$idi, nombre=?, apellido=?, correo=?, telefono=?, estado=? WHERE id_usuario=?",
                   [$rol['id_rol'], $d['idioma'], $d['nombre'], $d['apellido'], $d['correo'], $d['telefono'] ?: null, $estado, $id]);
                $uid = $id;
            } else {
                $hash = password_hash(($d['clave'] ?? '') !== '' ? $d['clave'] : bin2hex(random_bytes(12)), PASSWORD_BCRYPT);
                ex("INSERT INTO usuario (id_rol,id_idioma,nombre,apellido,correo,contrasena_hash,telefono) VALUES (?,$idi,?,?,?,?,?)",
                   [$rol['id_rol'], $d['idioma'], $d['nombre'], $d['apellido'], $d['correo'], $hash, $d['telefono'] ?: null]);
                $uid = last_id();
            }
            if ($rol['nombre'] === 'VOLUNTARIO') {
                if (q1('SELECT 1 FROM voluntario WHERE id_usuario=?', [$uid]))
                    ex('UPDATE voluntario SET cedula=?, fecha_nacimiento=?, habilidades=? WHERE id_usuario=?', [$d['cedula'], $d['nacimiento'], $d['habilidades'] ?: null, $uid]);
                else ex('INSERT INTO voluntario (id_usuario,cedula,fecha_nacimiento,habilidades) VALUES (?,?,?,?)', [$uid, $d['cedula'], $d['nacimiento'], $d['habilidades'] ?: null]);
            }
            if ($rol['nombre'] === 'DONANTE') {
                if (q1('SELECT 1 FROM donante WHERE id_usuario=?', [$uid])) ex('UPDATE donante SET tipo_donante=?, pais=? WHERE id_usuario=?', [$d['tipo_donante'], $d['pais'], $uid]);
                else ex('INSERT INTO donante (id_usuario,tipo_donante,pais) VALUES (?,?,?)', [$uid, $d['tipo_donante'], $d['pais']]);
            }
            $pdo->commit();
            audit($cur ? 'EDITA_USUARIO' : 'CREA_USUARIO', $d['correo']);
            if ($cur && (int)$cur['id_usuario'] !== user()['id']) notify($uid, 'Cuenta actualizada', 'La administración actualizó los datos de su cuenta de EcoPanamá.');
            if (!$cur) {
                notify($uid, 'Bienvenido a EcoPanamá', ($d['clave'] ?? '') === '' ? 'Se creó su cuenta. Cree su contraseña con el enlace enviado a su correo.' : 'Se creó su cuenta en EcoPanamá. Ya puede iniciar sesión con su correo y la contraseña que le entregó la administración.');
                if (($d['clave'] ?? '') === '') {
                    $nu = q1('SELECT u.*, i.codigo idioma FROM usuario u JOIN idioma i ON i.id_idioma=u.id_idioma WHERE u.id_usuario=?', [$uid]);
                    flash(send_reset_mail($nu, true) ? t('reset_mail_ok', [$d['correo']]) : t('reset_mail_fail', [$d['correo']]), 'ok');
                }
            }
            flash($cur ? t('user_saved') : t('user_created')); redirect('admin_usuarios');
        } catch (PDOException $ex) {
            $pdo->rollBack();
            if ($ex->getCode() === '23000') $err[] = t('email_used'); else throw $ex;
        }
    }
    if ($err) flash(t('invalid', [implode(', ', $err)]), 'err');
}
$v = fn($k, $def = '') => e($_POST[$k] ?? ($cur[$k] ?? $def));
$vr = fn($k, $src, $def = '') => e($_POST[$k] ?? ($src[$k] ?? $def));
$selRol = $_POST['rol'] ?? ($cur['id_rol'] ?? null); $selIdi = $_POST['idioma'] ?? ($cur['idioma'] ?? 'es');
render_header($cur ? t('edit') . ': ' . $cur['correo'] : t('new_user')); ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label><?= e(t('name')) ?><input name="nombre" value="<?= $v('nombre') ?>" required maxlength="60"></label>
  <label><?= e(t('lastname')) ?><input name="apellido" value="<?= $v('apellido') ?>" required maxlength="60"></label>
  <label><?= e(t('email')) ?><input type="email" name="correo" value="<?= $v('correo') ?>" required></label>
  <label><?= e(t('phone')) ?><input name="telefono" value="<?= $v('telefono') ?>" maxlength="20"></label>
  <label><?= e(t('role')) ?><select name="rol"><?= select_opts($roles, 'id_rol', 'nombre', $selRol) ?></select></label>
  <label><?= e(t('language')) ?><select name="idioma"><option value="es"<?= $selIdi === 'es' ? ' selected' : '' ?>>Español</option><option value="en"<?= $selIdi === 'en' ? ' selected' : '' ?>>English</option></select></label>
  <?php if ($cur): ?><label><?= e(t('status')) ?><select name="estado"><?php foreach (['ACTIVO', 'INACTIVO'] as $s) echo '<option' . (($_POST['estado'] ?? $cur['estado']) === $s ? ' selected' : '') . '>' . $s . '</option>'; ?></select></label>
  <?php else: ?><label><?= e(t('optional_pw')) ?><input type="password" name="clave" autocomplete="new-password"></label><?php endif; ?>
  <h3><?= e(t('profile_vol')) ?></h3>
  <label><?= e(t('cedula')) ?><input name="cedula" value="<?= $vr('cedula', $vol) ?>"></label>
  <label><?= e(t('birth')) ?><input type="date" name="nacimiento" value="<?= e($_POST['nacimiento'] ?? ($vol['fecha_nacimiento'] ?? '')) ?>"></label>
  <label><?= e(t('skills')) ?><input name="habilidades" value="<?= $vr('habilidades', $vol) ?>" maxlength="200"></label>
  <h3><?= e(t('profile_don')) ?></h3>
  <label><?= e(t('donor_type')) ?><select name="tipo_donante"><?php foreach (['PERSONA', 'ORGANIZACION'] as $s) echo '<option' . (($_POST['tipo_donante'] ?? ($don['tipo_donante'] ?? 'PERSONA')) === $s ? ' selected' : '') . '>' . $s . '</option>'; ?></select></label>
  <label><?= e(t('country')) ?><input name="pais" value="<?= $vr('pais', $don) ?>" maxlength="40"></label>
  <button class="btn"><?= e(t('save')) ?></button> <a href="index.php?p=admin_usuarios"><?= e(t('back')) ?></a>
</form>
<?php render_footer();
