<?php
require_role('DONANTE', 'ADMINISTRADOR');
$sql = 'SELECT d.*, m.codigo_iso, mp.nombre metodo, r.numero, u.nombre, u.apellido FROM donacion d
        JOIN moneda m ON m.id_moneda=d.id_moneda JOIN metodo_pago mp ON mp.id_metodo_pago=d.id_metodo_pago
        JOIN donante dn ON dn.id_donante=d.id_donante JOIN usuario u ON u.id_usuario=dn.id_usuario
        LEFT JOIN recibo r ON r.id_donacion=d.id_donacion';
$rows = has_role('DONANTE') ? q("$sql WHERE d.id_donante=? ORDER BY d.fecha DESC", [id_donante()]) : q("$sql ORDER BY d.fecha DESC");
render_header(t('donations'));
if (has_role('ADMINISTRADOR')) echo '<p><a class="btn" href="index.php?p=donacion_form">' . e(t('new_donation')) . '</a></p>';
if (!$rows) echo '<p>' . e(t('none')) . '</p>'; else { ?>
<table><tr><th>#</th><th><?= e(t('donor')) ?></th><th><?= e(t('date')) ?></th><th><?= e(t('type')) ?></th><th><?= e(t('description')) ?></th><th><?= e(t('amount')) ?></th><th><?= e(t('method')) ?></th><th><?= e(t('status')) ?></th><th><?= e(t('receipt')) ?></th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= (int)$r['id_donacion'] ?></td><td><?= e($r['nombre'] . ' ' . $r['apellido']) ?></td><td><?= e($r['fecha']) ?></td><td><?= e($r['tipo_donacion']) ?></td>
<td><?= e($r['descripcion'] ?? '') ?></td><td><?= e(number_format((float)$r['monto'], 2)) . ' ' . e($r['codigo_iso']) ?></td><td><?= e($r['metodo']) ?></td><td><?= e($r['estado']) ?></td>
<td><?= $r['numero'] ? '<a href="index.php?p=recibo&id=' . (int)$r['id_donacion'] . '">' . e($r['numero']) . '</a>' : '' ?></td>
<td><?php if (has_role('ADMINISTRADOR') && $r['estado'] === 'REGISTRADA'): ?>
<a class="btn small" href="index.php?p=donacion_form&id=<?= (int)$r['id_donacion'] ?>"><?= e(t('edit')) ?></a>
<form method="post" action="index.php?p=anular_donacion" style="display:inline" onsubmit="return confirm('¿Anular?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id_donacion'] ?>"><button class="btn small danger"><?= e(t('void')) ?></button></form><?php endif; ?></td></tr>
<?php endforeach; ?></table><?php } render_footer();
