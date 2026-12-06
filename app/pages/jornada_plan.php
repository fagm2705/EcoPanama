<?php
// CU-06 Planificar Jornada Ambiental
require_role('COORD_PROYECTOS', 'ADMINISTRADOR');
$tipos = q('SELECT * FROM tipo_jornada');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = array_map('trim', $_POST); $err = [];
    if ($d['nombre'] === '' || mb_strlen($d['nombre']) > 100) $err[] = t('jornada');
    $f = DateTime::createFromFormat('Y-m-d', $d['fecha'] ?? '');
    if (!$f || $d['fecha'] < date('Y-m-d')) $err[] = t('date');
    if (!preg_match('/^\d{2}:\d{2}$/', $d['inicio'] ?? '') || !preg_match('/^\d{2}:\d{2}$/', $d['fin'] ?? '') || $d['fin'] <= $d['inicio']) $err[] = t('start') . '/' . t('end');
    if ($d['ubicacion'] === '') $err[] = t('place');
    if (!ctype_digit($d['cupo'] ?? '') || (int)$d['cupo'] < 1 || (int)$d['cupo'] > 1000) $err[] = t('capacity');
    if (!q1('SELECT 1 FROM tipo_jornada WHERE id_tipo_jornada=?', [(int)($d['tipo'] ?? 0)])) $err[] = t('type');
    if ($d['recursos'] === '') $err[] = t('no_resources');   // A1: sin recursos no se publica
    if ($err) flash(t('invalid', [implode(', ', $err)]), 'err');
    else {
        ex('INSERT INTO jornada (id_tipo_jornada,id_coordinador,nombre,fecha,hora_inicio,hora_fin,ubicacion,recursos,cupo_maximo,estado) VALUES (?,?,?,?,?,?,?,?,?,"PUBLICADA")',
           [(int)$d['tipo'], user()['id'], $d['nombre'], $d['fecha'], $d['inicio'], $d['fin'], $d['ubicacion'], $d['recursos'], (int)$d['cupo']]);
        if (cfg('mail_nueva_jornada', true))
            notify_roles(['VOLUNTARIO'], 'Nueva jornada disponible', 'Se publicó la jornada "' . $d['nombre'] . '" el ' . $d['fecha'] . ' de ' . $d['inicio'] . ' a ' . $d['fin'] . ' en ' . $d['ubicacion'] . '. Inscríbase en EcoPanamá.');
        audit('PLANIFICA_JORNADA', $d['nombre']); flash(t('plan_ok')); redirect('jornadas');
    }
}
$v = fn($k) => e($_POST[$k] ?? '');
render_header(t('plan')); ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label><?= e(t('jornada')) ?><input name="nombre" value="<?= $v('nombre') ?>" required maxlength="100"></label>
  <label><?= e(t('type')) ?><select name="tipo"><?= select_opts($tipos, 'id_tipo_jornada', 'nombre', $_POST['tipo'] ?? null) ?></select></label>
  <label><?= e(t('date')) ?><input type="date" name="fecha" value="<?= $v('fecha') ?>" required></label>
  <label><?= e(t('start')) ?><input type="time" name="inicio" value="<?= $v('inicio') ?>" required></label>
  <label><?= e(t('end')) ?><input type="time" name="fin" value="<?= $v('fin') ?>" required></label>
  <label><?= e(t('place')) ?><input name="ubicacion" value="<?= $v('ubicacion') ?>" required maxlength="150"></label>
  <label><?= e(t('capacity')) ?><input type="number" name="cupo" min="1" value="<?= $v('cupo') ?>" required></label>
  <label><?= e(t('resources')) ?><input name="recursos" value="<?= $v('recursos') ?>" maxlength="250" placeholder="300 plántulas, 25 palas"></label>
  <button class="btn"><?= e(t('plan')) ?></button>
</form>
<?php render_footer();
