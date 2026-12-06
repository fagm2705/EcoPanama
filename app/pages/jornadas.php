<?php
// CU-01 (paso 1-3): consultar jornadas disponibles
require_login();
$rows = q('SELECT j.*, tj.nombre tipo, j.cupo_maximo - COUNT(CASE WHEN i.estado="CONFIRMADA" THEN 1 END) disp
           FROM jornada j JOIN tipo_jornada tj ON tj.id_tipo_jornada=j.id_tipo_jornada
           LEFT JOIN inscripcion i ON i.id_jornada=j.id_jornada
           GROUP BY j.id_jornada ORDER BY j.fecha');
$mine = has_role('VOLUNTARIO') ? array_column(q('SELECT id_jornada FROM inscripcion WHERE id_voluntario=? AND estado="CONFIRMADA"', [id_voluntario()]), 'id_jornada') : [];
render_header(t('jornadas'));
if (has_role('ADMINISTRADOR', 'COORD_PROYECTOS')) echo '<p><a class="btn" href="index.php?p=jornada_plan">' . e(t('plan')) . '</a></p>'; ?>
<table><tr><th><?= e(t('jornada')) ?></th><th><?= e(t('type')) ?></th><th><?= e(t('date')) ?></th><th><?= e(t('place')) ?></th><th><?= e(t('quota')) ?></th><th><?= e(t('available')) ?></th><th><?= e(t('status')) ?></th><th></th></tr>
<?php foreach ($rows as $r):
  $abierta = $r['estado'] === 'PUBLICADA' && $r['fecha'] >= date('Y-m-d'); ?>
<tr><td><?= e($r['nombre']) ?></td><td><?= e($r['tipo']) ?></td><td><?= e($r['fecha']) ?></td><td><?= e($r['ubicacion']) ?></td><td><?= (int)$r['cupo_maximo'] ?></td><td><?= (int)$r['disp'] ?></td><td><?= e($r['estado']) ?></td>
<td><?php if (has_role('VOLUNTARIO') && $abierta): ?>
  <?php if (in_array($r['id_jornada'], $mine)): ?>✔
  <?php elseif ($r['disp'] <= 0): ?><em><?= e(t('full')) ?></em>
  <?php else: ?><form method="post" action="index.php?p=inscribir"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id_jornada'] ?>"><button class="btn small"><?= e(t('enroll')) ?></button></form><?php endif; ?>
<?php endif; ?>
<?php if (has_role('ADMINISTRADOR', 'COORD_PROYECTOS')): ?>
 <a class="btn small" href="index.php?p=jornada_editar&id=<?= (int)$r['id_jornada'] ?>"><?= e(t('edit')) ?></a>
 <?php if ($r['estado'] !== 'CANCELADA'): ?><form method="post" action="index.php?p=jornada_baja" style="display:inline" onsubmit="return confirm('<?= e(t('confirm_baja')) ?>')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id_jornada'] ?>"><button class="btn small danger"><?= e(t('cancel_event')) ?></button></form><?php endif; ?>
<?php endif; ?></td></tr>
<?php endforeach; ?></table>
<?php render_footer();
