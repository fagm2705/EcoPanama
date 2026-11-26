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
}
echo '<h2>' . e(t('notifications')) . '</h2>';
if (!$n) echo '<p>' . e(t('none')) . '</p>';
foreach ($n as $r) echo '<div class="msg ok"><b>' . e($r['asunto']) . '</b> — ' . e($r['mensaje']) . ' <small>' . e($r['fecha_envio']) . '</small></div>';
render_footer();
