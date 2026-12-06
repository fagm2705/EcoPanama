<?php
// CRUD de jornadas: editar (administrador y coordinador de proyectos)
require_role('ADMINISTRADOR', 'COORD_PROYECTOS');
$id = (int)($_GET['id'] ?? 0);
$j = q1('SELECT * FROM jornada WHERE id_jornada=?', [$id]);
if (!$j) { flash(t('none'), 'err'); redirect('jornadas'); }
$tipos = q('SELECT * FROM tipo_jornada');
$conf = (int) q1('SELECT COUNT(*) n FROM inscripcion WHERE id_jornada=? AND estado="CONFIRMADA"', [$id])['n'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = array_map('trim', $_POST); $err = [];
    if ($d['nombre'] === '' || mb_strlen($d['nombre']) > 100) $err[] = t('jornada');
    if (!DateTime::createFromFormat('Y-m-d', $d['fecha'] ?? '') || ($d['fecha'] !== $j['fecha'] && $d['fecha'] < date('Y-m-d'))) $err[] = t('date');
    $ini = substr($d['inicio'] ?? '', 0, 5); $fin = substr($d['fin'] ?? '', 0, 5);
    if (!preg_match('/^\d{2}:\d{2}$/', $ini) || !preg_match('/^\d{2}:\d{2}$/', $fin) || $fin <= $ini) $err[] = t('start') . '/' . t('end');
    if ($d['ubicacion'] === '') $err[] = t('place');
    if (!ctype_digit($d['cupo'] ?? '') || (int)$d['cupo'] < 1 || (int)$d['cupo'] > 1000) $err[] = t('capacity');
    elseif ((int)$d['cupo'] < $conf) $err[] = t('quota_low', [$conf]);
    if (!q1('SELECT 1 FROM tipo_jornada WHERE id_tipo_jornada=?', [(int)($d['tipo'] ?? 0)])) $err[] = t('type');
    if ($d['recursos'] === '') $err[] = t('no_resources');
    if (!in_array($d['estado'] ?? '', ['PUBLICADA', 'CERRADA', 'CANCELADA'], true)) $err[] = t('status');
    if ($err) flash(t('invalid', [implode(', ', $err)]), 'err');
    else {
        ex('UPDATE jornada SET id_tipo_jornada=?, nombre=?, fecha=?, hora_inicio=?, hora_fin=?, ubicacion=?, recursos=?, cupo_maximo=?, estado=? WHERE id_jornada=?',
           [(int)$d['tipo'], $d['nombre'], $d['fecha'], $ini, $fin, $d['ubicacion'], $d['recursos'], (int)$d['cupo'], $d['estado'], $id]);
        if ($j['estado'] !== 'CANCELADA' && $d['estado'] === 'CANCELADA')
            notify_inscritos($id, 'Jornada cancelada', 'La jornada "' . $d['nombre'] . '" fue cancelada por la organización.');
        elseif ($d['estado'] !== 'CANCELADA' && ($d['fecha'] !== $j['fecha'] || $ini !== substr($j['hora_inicio'], 0, 5) || $fin !== substr($j['hora_fin'], 0, 5) || $d['ubicacion'] !== $j['ubicacion']))
            notify_inscritos($id, 'Jornada modificada', 'La jornada "' . $d['nombre'] . '" cambió. Ahora es el ' . $d['fecha'] . ' de ' . $ini . ' a ' . $fin . ' en ' . $d['ubicacion'] . '.');
        audit('EDITA_JORNADA', "id $id " . $d['nombre']); flash(t('event_saved')); redirect('jornadas');
    }
}
$v = fn($k, $f = null) => e($_POST[$k] ?? ($j[$f ?? $k] ?? ''));
render_header(t('edit_event') . ': ' . $j['nombre']); ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label><?= e(t('jornada')) ?><input name="nombre" value="<?= $v('nombre') ?>" required maxlength="100"></label>
  <label><?= e(t('type')) ?><select name="tipo"><?= select_opts($tipos, 'id_tipo_jornada', 'nombre', $_POST['tipo'] ?? $j['id_tipo_jornada']) ?></select></label>
  <label><?= e(t('date')) ?><input type="date" name="fecha" value="<?= $v('fecha') ?>" required></label>
  <label><?= e(t('start')) ?><input type="time" name="inicio" value="<?= e(substr($_POST['inicio'] ?? $j['hora_inicio'], 0, 5)) ?>" required></label>
  <label><?= e(t('end')) ?><input type="time" name="fin" value="<?= e(substr($_POST['fin'] ?? $j['hora_fin'], 0, 5)) ?>" required></label>
  <label><?= e(t('place')) ?><input name="ubicacion" value="<?= $v('ubicacion') ?>" required maxlength="150"></label>
  <label><?= e(t('capacity')) ?> (≥ <?= $conf ?>)<input type="number" name="cupo" min="<?= max(1, $conf) ?>" value="<?= $v('cupo', 'cupo_maximo') ?>" required></label>
  <label><?= e(t('resources')) ?><input name="recursos" value="<?= $v('recursos') ?>" maxlength="250"></label>
  <label><?= e(t('status')) ?><select name="estado"><?php foreach (['PUBLICADA', 'CERRADA', 'CANCELADA'] as $s) echo '<option' . (($_POST['estado'] ?? $j['estado']) === $s ? ' selected' : '') . '>' . $s . '</option>'; ?></select></label>
  <button class="btn"><?= e(t('save')) ?></button> <a href="index.php?p=jornadas"><?= e(t('back')) ?></a>
</form>
<?php render_footer();
