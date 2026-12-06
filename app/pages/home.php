<?php
require_login();
render_header(t('welcome', [user()['nombre']])); ?>
<p class="role">Rol: <strong><?= e(user()['rol']) ?></strong></p>
<?php
$n = q('SELECT asunto, mensaje, fecha_envio FROM notificacion WHERE id_usuario=? ORDER BY fecha_envio DESC LIMIT 5', [user()['id']]);
if (has_role('VOLUNTARIO')) {
    $vid = id_voluntario();
    $s = q1('SELECT COUNT(*) n, COALESCE(SUM(a.horas_registradas),0) h FROM inscripcion i LEFT JOIN asistencia a ON a.id_inscripcion=i.id_inscripcion WHERE i.id_voluntario=? AND i.estado="CONFIRMADA"', [$vid]);
    echo '<div class="cards"><div class="card stat"><b>' . (int)$s['n'] . '</b>' . e(t('my_enroll')) . '</div><div class="card stat"><b>' . e($s['h']) . '</b>' . e(t('hours')) . '</div></div>';
}
if (has_role('ADMINISTRADOR', 'COORD_PROYECTOS')) {
    $s = q1('SELECT COALESCE(SUM(arboles_sembrados),0) a, COALESCE(SUM(kg_reciclados),0) k FROM resultado_jornada');
    echo '<div class="cards"><a class="card stat statlink" href="index.php?p=reporte_impacto"><b>' . (int)$s['a'] . '</b>' . e(t('trees')) . '</a><a class="card stat statlink" href="index.php?p=reporte_impacto"><b>' . e($s['k']) . '</b>' . e(t('kg')) . '</a></div>';
    // Detalle de lo que compone los totales (una fila por jornada)
    $det = q('SELECT COALESCE(j.nombre,CONCAT("Jornada #",r.id_jornada)) nombre, j.fecha, tj.nombre tipo, r.arboles_sembrados a, r.kg_reciclados k, r.participantes p FROM resultado_jornada r
              LEFT JOIN jornada j ON j.id_jornada=r.id_jornada LEFT JOIN tipo_jornada tj ON tj.id_tipo_jornada=j.id_tipo_jornada ORDER BY j.fecha DESC');
    render_desglose();
    echo '<details class="card"><summary><b>' . e(t('impact')) . '</b></summary>';
    if (!$det) echo '<p>' . e(t('none')) . '</p>';
    else {
        echo '<table><tr><th>' . e(t('jornada')) . '</th><th>' . e(t('date')) . '</th><th>' . e(t('type')) . '</th><th>' . e(t('trees')) . '</th><th>' . e(t('kg')) . '</th><th>' . e(t('participants')) . '</th></tr>';
        foreach ($det as $d)
            echo '<tr><td>' . e($d['nombre']) . '</td><td>' . e($d['fecha']) . '</td><td>' . e($d['tipo']) . '</td><td>' . (int)$d['a'] . '</td><td>' . e(number_format((float)$d['k'], 2)) . '</td><td>' . (int)$d['p'] . '</td></tr>';
        echo '</table>';
    }
    echo '</details>';
}
render_about();
render_role_functions();
echo '<h2>' . e(t('notifications')) . '</h2>';
if (!$n) echo '<p>' . e(t('none')) . '</p>';
foreach ($n as $r) echo '<div class="msg ok"><b>' . e($r['asunto']) . '</b> — ' . e($r['mensaje']) . ' <small>' . e($r['fecha_envio']) . '</small></div>';
render_footer();
