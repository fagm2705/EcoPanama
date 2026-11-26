<?php
require_role('DONANTE', 'ADMINISTRADOR');
$r = q1('SELECT r.*, d.estado, d.tipo_donacion, d.descripcion, d.id_donante, d.id_moneda, m.codigo_iso, m.simbolo, u.nombre, u.apellido FROM recibo r
         JOIN donacion d ON d.id_donacion=r.id_donacion JOIN moneda m ON m.id_moneda=d.id_moneda
         JOIN donante dn ON dn.id_donante=d.id_donante JOIN usuario u ON u.id_usuario=dn.id_usuario WHERE r.id_donacion=?', [(int)($_GET['id'] ?? 0)]);
if (!$r || (has_role('DONANTE') && (int)$r['id_donante'] !== id_donante())) { http_response_code(404); render_error('404'); }
render_header(t('receipt') . ' ' . $r['numero']); ?>
<div class="card narrow receipt">
  <p><b>EcoPanamá</b> · Fundación de Interés Privado Ambiental</p>
  <p><?= e(t('donor')) ?>: <b><?= e($r['nombre'] . ' ' . $r['apellido']) ?></b></p>
  <p><?= e(t('date')) ?>: <?= e($r['fecha_emision']) ?></p>
  <?php if ($r['descripcion']): ?><p><?= e(t('description')) ?>: <b><?= e($r['descripcion']) ?></b></p><?php endif; ?>
  <p><?= e(t('amount')) ?>: <b><?= e($r['simbolo'] . ' ' . number_format((float)$r['monto_total'], 2)) ?> <?= e($r['codigo_iso']) ?></b></p>
  <p><?= e(t('usd_equiv')) ?>: USD <?= e(number_format(a_usd((float)$r['monto_total'], (int)$r['id_moneda']), 2)) ?></p>
  <p><?= e(t('status')) ?>: <?= e($r['estado']) ?></p>
  <button class="btn small" onclick="window.print()">Imprimir / Print</button>
</div>
<?php render_footer();
