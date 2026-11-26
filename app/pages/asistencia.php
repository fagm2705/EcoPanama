<?php
// Registrar asistencia y generar certificados (Coordinador de Voluntariado)
require_role('COORD_VOLUNTARIADO');
$jornadas = q('SELECT id_jornada, CONCAT(nombre, " (", fecha, ")") n FROM jornada WHERE estado<>"CANCELADA" AND fecha<=CURDATE() ORDER BY fecha DESC');
$idJ = (int)($_GET['j'] ?? $_POST['j'] ?? ($jornadas[0]['id_jornada'] ?? 0));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $idJ && q1('SELECT 1 FROM jornada WHERE id_jornada=? AND fecha<=CURDATE()', [$idJ])) {
    $pdo = db(); $pdo->beginTransaction();
    $ins = q('SELECT id_inscripcion FROM inscripcion WHERE id_jornada=? AND estado="CONFIRMADA"', [$idJ]);
    foreach ($ins as $i) {
        $id = (int)$i['id_inscripcion'];
        $pres = isset($_POST['presente'][$id]) ? 1 : 0;
        $h = (float)str_replace(',', '.', $_POST['horas'][$id] ?? '0');
        if ($h < 0 || $h > 24 || !$pres) $h = $pres ? min(max($h, 0), 24) : 0;
        ex('INSERT INTO asistencia (id_inscripcion,presente,horas_registradas) VALUES (?,?,?) ON DUPLICATE KEY UPDATE presente=VALUES(presente), horas_registradas=VALUES(horas_registradas)', [$id, $pres, $h]);
    }
    $nuevos = 0;
    if (isset($_POST['certificar'])) {
        foreach (q('SELECT a.id_asistencia, a.horas_registradas, i.id_voluntario, v.id_usuario FROM asistencia a JOIN inscripcion i ON i.id_inscripcion=a.id_inscripcion
                    JOIN voluntario v ON v.id_voluntario=i.id_voluntario
                    WHERE i.id_jornada=? AND a.presente=1 AND a.horas_registradas>0 AND NOT EXISTS (SELECT 1 FROM certificado c WHERE c.id_asistencia=a.id_asistencia)', [$idJ]) as $a) {
            ex('INSERT INTO certificado (id_asistencia,codigo,fecha_emision,horas_acreditadas) VALUES (?,?,CURDATE(),?)', [$a['id_asistencia'], 'TMP', $a['horas_registradas']]);
            $cid = last_id(); ex('UPDATE certificado SET codigo=? WHERE id_certificado=?', [sprintf('CERT-%s-%04d', date('Y'), $cid), $cid]);
            notify((int)$a['id_usuario'], 'Certificado disponible', 'Su certificado de participación ya está disponible.');
            $nuevos++;
        }
    }
    $pdo->commit(); audit('REGISTRA_ASISTENCIA', "jornada $idJ");
    flash(t('saved') . (isset($_POST['certificar']) ? ' ' . t('certs_ok', [$nuevos]) : '')); redirect('asistencia', ['j' => $idJ]);
}
$rows = $idJ ? q('SELECT i.id_inscripcion, u.nombre, u.apellido, COALESCE(a.presente,0) presente, COALESCE(a.horas_registradas,0) horas FROM inscripcion i
        JOIN voluntario v ON v.id_voluntario=i.id_voluntario JOIN usuario u ON u.id_usuario=v.id_usuario LEFT JOIN asistencia a ON a.id_inscripcion=i.id_inscripcion
        WHERE i.id_jornada=? AND i.estado="CONFIRMADA" ORDER BY u.apellido', [$idJ]) : [];
render_header(t('attendance')); ?>
<form method="get" class="inline"><input type="hidden" name="p" value="asistencia"><select name="j" onchange="this.form.submit()"><?= select_opts($jornadas, 'id_jornada', 'n', $idJ) ?></select></form>
<?php if (!$rows) echo '<p>' . e(t('none')) . '</p>'; else { ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="j" value="<?= $idJ ?>">
<table><tr><th><?= e(t('volunteer')) ?></th><th><?= e(t('present')) ?></th><th><?= e(t('hours')) ?></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['nombre'] . ' ' . $r['apellido']) ?></td>
<td><input type="checkbox" name="presente[<?= (int)$r['id_inscripcion'] ?>]" <?= $r['presente'] ? 'checked' : '' ?>></td>
<td><input type="number" step="0.5" min="0" max="24" name="horas[<?= (int)$r['id_inscripcion'] ?>]" value="<?= e($r['horas']) ?>"></td></tr><?php endforeach; ?></table>
<button class="btn"><?= e(t('save')) ?></button> <button class="btn" name="certificar" value="1"><?= e(t('save')) ?> + <?= e(t('gen_certs')) ?></button></form>
<?php } render_footer();
