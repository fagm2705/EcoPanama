<?php
// CU-04 Generar Reporte de Donaciones (exporta xls, txt, pdf)
require_role('ADMINISTRADOR', 'COORD_PROYECTOS');
$desde = $_GET['desde'] ?? date('Y-m-01', strtotime('-2 months')); $hasta = $_GET['hasta'] ?? date('Y-m-d');
$tipo = $_GET['tipo'] ?? '';
$ok = DateTime::createFromFormat('Y-m-d', $desde) && DateTime::createFromFormat('Y-m-d', $hasta) && $desde <= $hasta;
$rows = [];
if ($ok) {
    $sql = 'SELECT d.id_donacion, d.fecha, d.tipo_donacion, d.monto, m.codigo_iso, d.id_moneda, u.nombre, u.apellido
            FROM donacion d JOIN moneda m ON m.id_moneda=d.id_moneda JOIN donante dn ON dn.id_donante=d.id_donante JOIN usuario u ON u.id_usuario=dn.id_usuario
            WHERE d.estado="REGISTRADA" AND DATE(d.fecha) BETWEEN ? AND ?';
    $p = [$desde, $hasta];
    if (in_array($tipo, ['MONETARIA', 'EN_ESPECIE'], true)) { $sql .= ' AND d.tipo_donacion=?'; $p[] = $tipo; }
    $rows = q($sql . ' ORDER BY d.fecha', $p);
}
$tot = 0.0; $data = [];
foreach ($rows as $r) { $usd = a_usd((float)$r['monto'], (int)$r['id_moneda']); $tot += $usd;
    $data[] = [$r['id_donacion'], substr($r['fecha'], 0, 10), $r['nombre'] . ' ' . $r['apellido'], $r['tipo_donacion'], number_format((float)$r['monto'], 2), $r['codigo_iso'], number_format($usd, 2)]; }
$heads = ['#', t('date'), t('donor'), t('type'), t('amount'), t('currency'), 'USD'];
$foot = [['', '', '', '', '', t('total'), number_format($tot, 2)]];
if (isset($_GET['fmt']) && $ok && $data) { audit('EXPORTA_REPORTE_DONACIONES', $_GET['fmt']); export_report(t('don_report') . " $desde / $hasta", $heads, $data, $_GET['fmt'], "reporte_donaciones_$desde" . "_$hasta", $foot); }
render_header(t('don_report')); ?>
<form method="get" class="inline"><input type="hidden" name="p" value="reporte_donaciones">
  <label><?= e(t('from')) ?> <input type="date" name="desde" value="<?= e($desde) ?>"></label>
  <label><?= e(t('to')) ?> <input type="date" name="hasta" value="<?= e($hasta) ?>"></label>
  <label><?= e(t('type')) ?> <select name="tipo"><option value="">—</option><option value="MONETARIA" <?= $tipo === 'MONETARIA' ? 'selected' : '' ?>>MONETARIA</option><option value="EN_ESPECIE" <?= $tipo === 'EN_ESPECIE' ? 'selected' : '' ?>>EN_ESPECIE</option></select></label>
  <button class="btn"><?= e(t('generate')) ?></button></form>
<?php if (!$ok) echo '<div class="msg err">' . e(t('invalid', [t('date')])) . '</div>';
elseif (!$data) echo '<p>' . e(t('no_results')) . '</p>';   // A1
else { ?>
<table><tr><?php foreach ($heads as $h) echo '<th>' . e($h) . '</th>'; ?></tr>
<?php foreach ($data as $r) { echo '<tr>'; foreach ($r as $c) echo '<td>' . e($c) . '</td>'; echo '</tr>'; } ?>
<tr class="tot"><td colspan="6"><?= e(t('total')) ?> (USD)</td><td><?= e(number_format($tot, 2)) ?></td></tr></table>
<?= export_links('reporte_donaciones', ['desde' => $desde, 'hasta' => $hasta, 'tipo' => $tipo]) ?>
<?php } render_footer();
