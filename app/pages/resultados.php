<?php
// CU-05 Registrar Resultados de Jornada Ambiental
require_role('COORD_PROYECTOS');
$jornadas = q('SELECT j.id_jornada, CONCAT(j.nombre, " (", j.fecha, ")") n, tj.nombre tipo FROM jornada j JOIN tipo_jornada tj ON tj.id_tipo_jornada=j.id_tipo_jornada WHERE j.fecha<=CURDATE() AND j.estado<>"CANCELADA" ORDER BY j.fecha DESC');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idJ = (int)($_POST['j'] ?? 0); $a = $_POST['arboles'] ?? ''; $k = str_replace(',', '.', $_POST['kg'] ?? ''); $p = $_POST['participantes'] ?? '';
    if (!q1('SELECT 1 FROM jornada WHERE id_jornada=? AND fecha<=CURDATE()', [$idJ]) || !ctype_digit($a) || !is_numeric($k) || (float)$k < 0 || !ctype_digit($p))
        flash(t('invalid', [t('results')]), 'err');   // A1 de CU-05: datos incoherentes
    else {
        ex('INSERT INTO resultado_jornada (id_jornada,arboles_sembrados,kg_reciclados,participantes) VALUES (?,?,?,?)
            ON DUPLICATE KEY UPDATE arboles_sembrados=VALUES(arboles_sembrados), kg_reciclados=VALUES(kg_reciclados), participantes=VALUES(participantes)', [$idJ, (int)$a, (float)$k, (int)$p]);
        $res = q1('SELECT id_resultado FROM resultado_jornada WHERE id_jornada=?', [$idJ]);
        ex('INSERT INTO reporte_impacto (id_resultado,periodo) VALUES (?,?)', [$res['id_resultado'], date('Y-m')]);
        audit('RESULTADOS_JORNADA', "jornada $idJ"); flash(t('saved')); redirect('reporte_impacto');
    }
}
render_header(t('results')); ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label><?= e(t('jornada')) ?><select name="j"><?= select_opts($jornadas, 'id_jornada', 'n') ?></select></label>
  <label><?= e(t('trees')) ?><input type="number" name="arboles" min="0" value="0" required></label>
  <label><?= e(t('kg')) ?><input name="kg" inputmode="decimal" value="0" required></label>
  <label><?= e(t('participants')) ?><input type="number" name="participantes" min="0" value="0" required></label>
  <button class="btn"><?= e(t('save')) ?></button>
</form>
<?php render_footer();
