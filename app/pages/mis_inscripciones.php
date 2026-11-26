<?php
require_role('VOLUNTARIO');
$rows = q('SELECT i.*, j.nombre, j.fecha, j.ubicacion FROM inscripcion i JOIN jornada j ON j.id_jornada=i.id_jornada WHERE i.id_voluntario=? ORDER BY j.fecha DESC', [id_voluntario()]);
render_header(t('my_enroll')); ?>
<?php if (!$rows): echo '<p>' . e(t('none')) . '</p>'; else: ?>
<table><tr><th><?= e(t('jornada')) ?></th><th><?= e(t('date')) ?></th><th><?= e(t('place')) ?></th><th><?= e(t('status')) ?></th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['nombre']) ?></td><td><?= e($r['fecha']) ?></td><td><?= e($r['ubicacion']) ?></td><td><?= e($r['estado']) ?></td>
<td><?php if ($r['estado'] === 'CONFIRMADA' && $r['fecha'] > date('Y-m-d')): ?>
<form method="post" action="index.php?p=cancelar_inscripcion"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id_inscripcion'] ?>"><button class="btn small danger"><?= e(t('cancel')) ?></button></form><?php endif; ?></td></tr>
<?php endforeach; ?></table><?php endif; render_footer();
