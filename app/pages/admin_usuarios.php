<?php
// CRUD de usuarios (solo administrador): listado
require_role('ADMINISTRADOR');
$rows = q('SELECT u.id_usuario, u.nombre, u.apellido, u.correo, u.estado, r.nombre rol FROM usuario u JOIN rol r ON r.id_rol=u.id_rol ORDER BY u.estado, r.nombre, u.apellido');
render_header(t('users')); ?>
<p><a class="btn" href="index.php?p=usuario_form"><?= e(t('new_user')) ?></a></p>
<table><tr><th>#</th><th><?= e(t('name')) ?></th><th><?= e(t('email')) ?></th><th><?= e(t('role')) ?></th><th><?= e(t('status')) ?></th><th><?= e(t('action')) ?></th></tr>
<?php foreach ($rows as $r): $self = (int)$r['id_usuario'] === user()['id']; ?>
<tr><td><?= (int)$r['id_usuario'] ?></td><td><?= e($r['nombre'] . ' ' . $r['apellido']) ?></td><td><?= e($r['correo']) ?></td><td><?= e($r['rol']) ?></td><td><?= e($r['estado']) ?></td>
<td><a class="btn small" href="index.php?p=usuario_form&id=<?= (int)$r['id_usuario'] ?>"><?= e(t('edit')) ?></a>
<?php if ($r['estado'] === 'ACTIVO'): ?>
 <form method="post" action="index.php?p=usuario_reset" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id_usuario'] ?>"><button class="btn small"><?= e(t('send_reset')) ?></button></form>
<?php endif; if (!$self): ?>
 <form method="post" action="index.php?p=usuario_estado" style="display:inline" onsubmit="return confirm('<?= e(t('confirm_baja')) ?>')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id_usuario'] ?>"><input type="hidden" name="estado" value="<?= $r['estado'] === 'ACTIVO' ? 'INACTIVO' : 'ACTIVO' ?>"><button class="btn small <?= $r['estado'] === 'ACTIVO' ? 'danger' : '' ?>"><?= e($r['estado'] === 'ACTIVO' ? t('delete') : t('activate')) ?></button></form>
<?php endif; ?></td></tr>
<?php endforeach; ?></table>
<?php render_footer();
