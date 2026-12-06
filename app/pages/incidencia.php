<?php
require_role('COORD_PROYECTOS');
$jornadas = q('SELECT id_jornada, CONCAT(nombre, " (", fecha, ")") n FROM jornada ORDER BY fecha DESC');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $desc = trim($_POST['descripcion'] ?? ''); $g = $_POST['gravedad'] ?? '';
    if ($desc === '' || mb_strlen($desc) > 300 || !in_array($g, ['BAJA', 'MEDIA', 'ALTA'], true) || !q1('SELECT 1 FROM jornada WHERE id_jornada=?', [(int)($_POST['j'] ?? 0)]))
        flash(t('invalid', [t('description')]), 'err');
    else { ex('INSERT INTO incidencia (id_jornada,descripcion,gravedad) VALUES (?,?,?)', [(int)$_POST['j'], $desc, $g]);
        if ($g === 'ALTA') { $nj = q1('SELECT nombre FROM jornada WHERE id_jornada=?', [(int)$_POST['j']])['nombre'];
            notify_roles(['ADMINISTRADOR'], 'Incidencia de gravedad ALTA', 'Jornada "' . $nj . '": ' . $desc); }
        audit('INCIDENCIA', $g); flash(t('saved')); redirect('incidencia'); }
}
$list = q('SELECT i.*, j.nombre FROM incidencia i JOIN jornada j ON j.id_jornada=i.id_jornada ORDER BY i.fecha DESC LIMIT 20');
render_header(t('incident')); ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label><?= e(t('jornada')) ?><select name="j"><?= select_opts($jornadas, 'id_jornada', 'n') ?></select></label>
  <label><?= e(t('description')) ?><input name="descripcion" maxlength="300" required></label>
  <label><?= e(t('severity')) ?><select name="gravedad"><option>BAJA</option><option>MEDIA</option><option>ALTA</option></select></label>
  <button class="btn"><?= e(t('save')) ?></button>
</form>
<table><tr><th><?= e(t('jornada')) ?></th><th><?= e(t('date')) ?></th><th><?= e(t('severity')) ?></th><th><?= e(t('description')) ?></th></tr>
<?php foreach ($list as $r) echo '<tr><td>' . e($r['nombre']) . '</td><td>' . e($r['fecha']) . '</td><td>' . e($r['gravedad']) . '</td><td>' . e($r['descripcion']) . '</td></tr>'; ?></table>
<?php render_footer();
