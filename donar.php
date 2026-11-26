<?php
// CU-03 Registrar Donación (multi-moneda)
require_role('DONANTE');
$monedas = q('SELECT * FROM moneda ORDER BY codigo_iso'); $metodos = q('SELECT * FROM metodo_pago ORDER BY nombre');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monto = str_replace(',', '.', trim($_POST['monto'] ?? ''));
    $tipo = $_POST['tipo'] ?? '';
    $err = [];
    if (!is_numeric($monto) || (float)$monto <= 0 || (float)$monto > 1000000) $err[] = t('amount');
    if (!in_array($tipo, ['MONETARIA', 'EN_ESPECIE'], true)) $err[] = t('donation_type');
    if (!q1('SELECT 1 FROM moneda WHERE id_moneda=?', [(int)($_POST['moneda'] ?? 0)])) $err[] = t('currency');
    if (!q1('SELECT 1 FROM metodo_pago WHERE id_metodo_pago=?', [(int)($_POST['metodo'] ?? 0)])) $err[] = t('method');
    $desc = trim($_POST['descripcion'] ?? '');
    if ($tipo === 'EN_ESPECIE' && $desc === '') $err[] = t('description');
    if (mb_strlen($desc) > 200) $err[] = t('description');
    if ($err) flash(t('invalid', [implode(', ', $err)]), 'err');
    else {
        $pdo = db(); $pdo->beginTransaction();
        ex('INSERT INTO donacion (id_donante,id_moneda,id_metodo_pago,tipo_donacion,monto,descripcion) VALUES (?,?,?,?,?,?)', [id_donante(), (int)$_POST['moneda'], (int)$_POST['metodo'], $tipo, round((float)$monto, 2), $desc === '' ? null : $desc]);
        $idD = last_id();
        $num = sprintf('REC-%s-%04d', date('Y'), $idD);
        ex('INSERT INTO recibo (id_donacion,numero,fecha_emision,monto_total) VALUES (?,?,CURDATE(),?)', [$idD, $num, round((float)$monto, 2)]);
        notify(user()['id'], 'Donación registrada', "Gracias por su aporte. Recibo $num.");
        $pdo->commit();
        audit('DONACION', "id $idD");
        flash(t('donate_ok', [$num])); redirect('recibo', ['id' => $idD]);
    }
}
render_header(t('donate')); ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label><?= e(t('donation_type')) ?><select name="tipo"><option value="MONETARIA">Monetaria / Monetary</option><option value="EN_ESPECIE">En especie / In kind</option></select></label>
  <label><?= e(t('description')) ?> <small>(obligatoria si es en especie / required if in kind)</small><input name="descripcion" maxlength="200" value="<?= e($_POST['descripcion'] ?? '') ?>" placeholder="Ej.: 200 plántulas de caoba"></label>
  <label><?= e(t('amount')) ?><input name="monto" inputmode="decimal" required value="<?= e($_POST['monto'] ?? '') ?>"></label>
  <label><?= e(t('currency')) ?><select name="moneda"><?= select_opts($monedas, 'id_moneda', 'codigo_iso', $_POST['moneda'] ?? null) ?></select></label>
  <label><?= e(t('method')) ?><select name="metodo"><?= select_opts($metodos, 'id_metodo_pago', 'nombre', $_POST['metodo'] ?? null) ?></select></label>
  <button class="btn"><?= e(t('donate')) ?></button>
</form>
<?php render_footer();
