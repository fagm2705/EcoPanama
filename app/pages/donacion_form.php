<?php
// CRUD de donaciones (administrador): registrar a nombre de un donante o editar una donación registrada
require_role('ADMINISTRADOR');
$id = (int)($_GET['id'] ?? 0);
$cur = $id ? q1('SELECT * FROM donacion WHERE id_donacion=?', [$id]) : null;
if ($id && !$cur) { flash(t('none'), 'err'); redirect('donaciones'); }
if ($cur && $cur['estado'] !== 'REGISTRADA') { flash(t('donation_locked'), 'err'); redirect('donaciones'); }
$monedas = q('SELECT * FROM moneda ORDER BY codigo_iso'); $metodos = q('SELECT * FROM metodo_pago ORDER BY nombre');
$donantes = q('SELECT dn.id_donante, CONCAT(u.nombre," ",u.apellido," (",u.correo,")") nombre FROM donante dn JOIN usuario u ON u.id_usuario=dn.id_usuario WHERE u.estado="ACTIVO" ORDER BY u.apellido');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monto = str_replace(',', '.', trim($_POST['monto'] ?? '')); $tipo = $_POST['tipo'] ?? ''; $desc = trim($_POST['descripcion'] ?? ''); $err = [];
    if (!is_numeric($monto) || (float)$monto <= 0 || (float)$monto > 1000000) $err[] = t('amount');
    if (!in_array($tipo, ['MONETARIA', 'EN_ESPECIE'], true)) $err[] = t('donation_type');
    if (!q1('SELECT 1 FROM moneda WHERE id_moneda=?', [(int)($_POST['moneda'] ?? 0)])) $err[] = t('currency');
    if (!q1('SELECT 1 FROM metodo_pago WHERE id_metodo_pago=?', [(int)($_POST['metodo'] ?? 0)])) $err[] = t('method');
    if (!$cur && !q1('SELECT 1 FROM donante WHERE id_donante=?', [(int)($_POST['donante'] ?? 0)])) $err[] = t('donor');
    if (($tipo === 'EN_ESPECIE' && $desc === '') || mb_strlen($desc) > 200) $err[] = t('description');
    if ($err) flash(t('invalid', [implode(', ', $err)]), 'err');
    else {
        $m = round((float)$monto, 2); $pdo = db(); $pdo->beginTransaction();
        if ($cur) {
            ex('UPDATE donacion SET id_moneda=?, id_metodo_pago=?, tipo_donacion=?, monto=?, descripcion=? WHERE id_donacion=?', [(int)$_POST['moneda'], (int)$_POST['metodo'], $tipo, $m, $desc ?: null, $id]);
            ex('UPDATE recibo SET monto_total=? WHERE id_donacion=?', [$m, $id]);
            $du = q1('SELECT dn.id_usuario FROM donacion d JOIN donante dn ON dn.id_donante=d.id_donante WHERE d.id_donacion=?', [$id]);
            notify((int)$du['id_usuario'], 'Donación actualizada', "La administración actualizó los datos de su donación #$id (monto $m).");
            $pdo->commit(); audit('EDITA_DONACION', "id $id"); flash(t('donation_saved')); redirect('donaciones');
        }
        ex('INSERT INTO donacion (id_donante,id_moneda,id_metodo_pago,tipo_donacion,monto,descripcion) VALUES (?,?,?,?,?,?)', [(int)$_POST['donante'], (int)$_POST['moneda'], (int)$_POST['metodo'], $tipo, $m, $desc ?: null]);
        $idD = last_id(); $num = sprintf('REC-%s-%04d', date('Y'), $idD);
        ex('INSERT INTO recibo (id_donacion,numero,fecha_emision,monto_total) VALUES (?,?,CURDATE(),?)', [$idD, $num, $m]);
        $du = q1('SELECT id_usuario FROM donante WHERE id_donante=?', [(int)$_POST['donante']]);
        notify((int)$du['id_usuario'], 'Donación registrada', "La administración registró su aporte. Recibo $num.");
        $pdo->commit(); audit('DONACION_ADMIN', "id $idD"); flash(t('donate_ok', [$num])); redirect('donaciones');
    }
}
$g = fn($k, $def = '') => $_POST[$k] ?? ($cur[$k] ?? $def);
render_header($cur ? t('edit_donation') . ' #' . $id : t('new_donation')); ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <?php if (!$cur): ?><label><?= e(t('donor')) ?><select name="donante"><?= select_opts($donantes, 'id_donante', 'nombre', $_POST['donante'] ?? null) ?></select></label><?php endif; ?>
  <label><?= e(t('donation_type')) ?><select name="tipo"><?php foreach (['MONETARIA', 'EN_ESPECIE'] as $s) echo '<option' . ($g('tipo_donacion') === $s || ($_POST['tipo'] ?? '') === $s ? ' selected' : '') . ' value="' . $s . '">' . $s . '</option>'; ?></select></label>
  <label><?= e(t('description')) ?><input name="descripcion" maxlength="200" value="<?= e($g('descripcion')) ?>"></label>
  <label><?= e(t('amount')) ?><input name="monto" inputmode="decimal" required value="<?= e($g('monto')) ?>"></label>
  <label><?= e(t('currency')) ?><select name="moneda"><?= select_opts($monedas, 'id_moneda', 'codigo_iso', $g('moneda', $cur['id_moneda'] ?? null)) ?></select></label>
  <label><?= e(t('method')) ?><select name="metodo"><?= select_opts($metodos, 'id_metodo_pago', 'nombre', $g('metodo', $cur['id_metodo_pago'] ?? null)) ?></select></label>
  <button class="btn"><?= e(t('save')) ?></button> <a href="index.php?p=donaciones"><?= e(t('back')) ?></a>
</form>
<?php render_footer();
