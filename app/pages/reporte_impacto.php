<?php
require_role('COORD_PROYECTOS', 'ADMINISTRADOR');
$rows = q('SELECT COALESCE(j.nombre,CONCAT("Jornada #",r.id_jornada)) nombre, j.fecha, tj.nombre tipo, r.arboles_sembrados, r.kg_reciclados, r.participantes FROM resultado_jornada r
           LEFT JOIN jornada j ON j.id_jornada=r.id_jornada LEFT JOIN tipo_jornada tj ON tj.id_tipo_jornada=j.id_tipo_jornada ORDER BY j.fecha');
$data = []; $ta = 0; $tk = 0.0; $tp = 0;
foreach ($rows as $r) { $data[] = [$r['nombre'], $r['fecha'], $r['tipo'], $r['arboles_sembrados'], number_format((float)$r['kg_reciclados'], 2), $r['participantes']]; $ta += $r['arboles_sembrados']; $tk += $r['kg_reciclados']; $tp += $r['participantes']; }
$heads = [t('jornada'), t('date'), t('type'), t('trees'), t('kg'), t('participants')];
$foot = [[t('total'), '', '', $ta, number_format($tk, 2), $tp]];
if (isset($_GET['fmt']) && $data) { audit('EXPORTA_IMPACTO', $_GET['fmt']); export_report(t('impact'), $heads, $data, $_GET['fmt'], 'reporte_impacto_ambiental', $foot); }
render_header(t('impact'));
if (!$data) echo '<p>' . e(t('none')) . '</p>'; else { ?>
<table><tr><?php foreach ($heads as $h) echo '<th>' . e($h) . '</th>'; ?></tr>
<?php foreach ($data as $r) { echo '<tr>'; foreach ($r as $c) echo '<td>' . e($c) . '</td>'; echo '</tr>'; } ?>
<tr class="tot"><td colspan="3"><?= e(t('total')) ?></td><td><?= $ta ?></td><td><?= e(number_format($tk, 2)) ?></td><td><?= $tp ?></td></tr></table>
<?= export_links('reporte_impacto', []) ?>
<?php } render_desglose(); render_footer();
