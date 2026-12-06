<?php
// CU-05 Registrar Resultados de Jornada Ambiental
require_role('COORD_PROYECTOS');
$jornadas = q('SELECT j.id_jornada, CONCAT(j.nombre, " (", j.fecha, ")") n, tj.nombre tipo FROM jornada j JOIN tipo_jornada tj ON tj.id_tipo_jornada=j.id_tipo_jornada WHERE j.fecha<=CURDATE() AND j.estado<>"CANCELADA" ORDER BY j.fecha DESC');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idJ = (int)($_POST['j'] ?? 0); $a = $_POST['arboles'] ?? ''; $k = str_replace(',', '.', $_POST['kg'] ?? ''); $p = $_POST['participantes'] ?? '';
    // Desglose opcional: especies de árboles y tipos de material (si se llena, los totales se calculan de aquí)
    $dA = []; $dK = []; $bad = false;
    foreach ((array)($_POST['especie'] ?? []) as $i => $nm) {
        $nm = trim((string)$nm); $c = trim((string)($_POST['cant'][$i] ?? ''));
        if ($nm === '' && $c === '') continue;
        if ($nm === '' || mb_strlen($nm) > 80 || !ctype_digit($c)) { $bad = true; continue; }
        $dA[$nm] = ($dA[$nm] ?? 0) + (int)$c;
    }
    foreach ((array)($_POST['material'] ?? []) as $i => $nm) {
        $nm = trim((string)$nm); $v = str_replace(',', '.', trim((string)($_POST['kgm'][$i] ?? '')));
        if ($nm === '' && $v === '') continue;
        if ($nm === '' || mb_strlen($nm) > 80 || !is_numeric($v) || (float)$v < 0) { $bad = true; continue; }
        $dK[$nm] = ($dK[$nm] ?? 0) + (float)$v;
    }
    if ($dA) $a = (string)array_sum($dA);
    if ($dK) $k = (string)round(array_sum($dK), 2);
    if ($bad || !q1('SELECT 1 FROM jornada WHERE id_jornada=? AND fecha<=CURDATE()', [$idJ]) || !ctype_digit($a) || !is_numeric($k) || (float)$k < 0 || !ctype_digit($p))
        flash(t('invalid', [t('results')]), 'err');   // A1 de CU-05: datos incoherentes
    else {
        ex('INSERT INTO resultado_jornada (id_jornada,arboles_sembrados,kg_reciclados,participantes) VALUES (?,?,?,?)
            ON DUPLICATE KEY UPDATE arboles_sembrados=VALUES(arboles_sembrados), kg_reciclados=VALUES(kg_reciclados), participantes=VALUES(participantes)', [$idJ, (int)$a, (float)$k, (int)$p]);
        $res = q1('SELECT id_resultado FROM resultado_jornada WHERE id_jornada=?', [$idJ]);
        ex('INSERT INTO reporte_impacto (id_resultado,periodo) VALUES (?,?)', [$res['id_resultado'], date('Y-m')]);
        if ($dA) { ex('DELETE FROM resultado_arbol WHERE id_resultado=?', [$res['id_resultado']]);
            foreach ($dA as $nm => $c) ex('INSERT INTO resultado_arbol (id_resultado,especie,cantidad) VALUES (?,?,?)', [$res['id_resultado'], (string)$nm, $c]); }
        if ($dK) { ex('DELETE FROM resultado_reciclaje WHERE id_resultado=?', [$res['id_resultado']]);
            foreach ($dK as $nm => $v) ex('INSERT INTO resultado_reciclaje (id_resultado,material,kg) VALUES (?,?,?)', [$res['id_resultado'], (string)$nm, $v]); }
        $rj = q1('SELECT j.nombre FROM jornada j WHERE j.id_jornada=?', [$idJ]);
        foreach (q('SELECT v.id_usuario FROM asistencia a JOIN inscripcion i ON i.id_inscripcion=a.id_inscripcion JOIN voluntario v ON v.id_voluntario=i.id_voluntario WHERE i.id_jornada=? AND a.presente=1', [$idJ]) as $r)
            notify((int)$r['id_usuario'], 'Resultados de la jornada', 'Gracias por participar en "' . $rj['nombre'] . '". Entre todos se lograron ' . (int)$a . ' árboles sembrados y ' . (float)$k . ' kg reciclados.');
        audit('RESULTADOS_JORNADA', "jornada $idJ"); flash(t('saved')); redirect('reporte_impacto');
    }
}
render_header(t('results')); ?>
<form method="post" class="card narrow"><?= csrf_field() ?>
  <label><?= e(t('jornada')) ?><select name="j"><?= select_opts($jornadas, 'id_jornada', 'n') ?></select></label>
  <label><?= e(t('trees')) ?><input type="number" name="arboles" min="0" value="0" required></label>
  <label><?= e(t('kg')) ?><input name="kg" inputmode="decimal" value="0" required></label>
  <label><?= e(t('participants')) ?><input type="number" name="participantes" min="0" value="0" required></label>
  <p><small>Opcional: si detalla las especies o los materiales, los totales de arriba se calculan automáticamente.</small></p>
  <fieldset><legend>Tipos de árboles</legend><div id="arb"></div>
    <button type="button" class="btn" onclick="addRow('arb','especie[]','Especie (ej. Caoba)','cant[]','Cantidad','number')">+ Agregar especie</button></fieldset>
  <fieldset><legend>Tipos de material reciclado</legend><div id="mat"></div>
    <button type="button" class="btn" onclick="addRow('mat','material[]','Material (ej. Plástico)','kgm[]','Kg','text')">+ Agregar material</button></fieldset>
  <button class="btn"><?= e(t('save')) ?></button>
</form>
<script>
function addRow(box, n1, p1, n2, p2, t2) {
  var d = document.createElement('div'); d.className = 'fila2';
  d.innerHTML = '<input name="' + n1 + '" placeholder="' + p1 + '" maxlength="80"> <input name="' + n2 + '" placeholder="' + p2 + '" ' + (t2 === 'number' ? 'type="number" min="0"' : 'inputmode="decimal"') + '>';
  document.getElementById(box).appendChild(d);
}
addRow('arb','especie[]','Especie (ej. Caoba)','cant[]','Cantidad','number');
addRow('mat','material[]','Material (ej. Plástico)','kgm[]','Kg','text');
</script>
<?php render_footer();
