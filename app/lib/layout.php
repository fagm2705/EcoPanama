<?php
function render_header(string $title): void {
    $u = user();
    $menu = [];
    if ($u) {
        $menu['home'] = t('home');
        if (has_role('VOLUNTARIO')) { $menu += ['jornadas' => t('jornadas'), 'mis_inscripciones' => t('my_enroll'), 'certificados' => t('certs')]; }
        if (has_role('DONANTE')) { $menu += ['donar' => t('donate'), 'donaciones' => t('donations')]; }
        if (has_role('ADMINISTRADOR')) { $menu += ['admin_usuarios' => t('users'), 'donaciones' => t('donations'), 'reporte_donaciones' => t('don_report'), 'jornadas' => t('jornadas'), 'jornada_plan' => t('plan')]; }
        if (has_role('COORD_PROYECTOS')) { $menu += ['jornada_plan' => t('plan'), 'resultados' => t('results'), 'reporte_impacto' => t('impact'), 'incidencia' => t('incident')]; }
        if (has_role('COORD_VOLUNTARIADO')) { $menu += ['asistencia' => t('attendance'), 'jornadas' => t('jornadas')]; }
        if (has_role('ADMINISTRADOR', 'COORD_PROYECTOS') ) { $menu['reporte_donaciones'] = t('don_report'); }
        $menu['cambiar_clave'] = t('change_pw');
    }
    echo '<!DOCTYPE html><html lang="' . e($_SESSION['lang'] ?? 'es') . '"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . e($title) . ' · EcoPanamá</title><link rel="stylesheet" href="assets/style.css"></head><body>';
    echo '<header><a class="brand" href="index.php"><img src="assets/logo_icon.svg" alt="EcoPanamá" height="40"><span>EcoPanamá<small>' . e(t('tagline')) . '</small></span></a><nav>';
    foreach ($menu as $p => $l) echo '<a href="index.php?p=' . e($p) . '" title="' . e(page_help($p)[0] ?? '') . '">' . e($l) . '</a>';
    echo '<span class="lang"><a href="index.php?p=lang&l=es">ES</a>|<a href="index.php?p=lang&l=en">EN</a></span>';
    echo $u ? '<a href="index.php?p=logout" class="out">' . e(t('logout')) . ' (' . e($u['nombre']) . ')</a>' : '<a href="index.php?p=login">' . e(t('login')) . '</a>';
    echo '</nav></header><main><h1>' . e($title) . '</h1>';
    foreach ($_SESSION['flash'] ?? [] as [$type, $msg]) echo '<div class="msg ' . e($type) . '">' . e($msg) . '</div>';
    unset($_SESSION['flash']);
    if ((int) http_response_code() < 400) echo help_box($_GET['p'] ?? 'home');
}
function render_footer(): void { echo '</main><footer>EcoPanamá · Universidad de Panamá · Análisis y Diseño de Sistemas · Proyecto académico</footer></body></html>'; }
function render_error(string $msg): never { render_header('Error'); echo '<div class="msg err">' . e($msg) . '</div>'; render_footer(); exit; }
function select_opts(array $rows, string $val, string $label, $sel = null): string {
    $h = ''; foreach ($rows as $r) $h .= '<option value="' . e($r[$val]) . '"' . ((string)$sel === (string)$r[$val] ? ' selected' : '') . '>' . e($r[$label]) . '</option>';
    return $h;
}

/** Desglose del impacto: tipos de árboles (especies) y tipos de material reciclado. Requiere migracion_desglose.sql. */
function render_desglose(): void {
    $en = ($_SESSION['lang'] ?? 'es') === 'en';
    try {
        $arb = q('SELECT especie, SUM(cantidad) c FROM resultado_arbol GROUP BY especie ORDER BY c DESC');
        $mat = q('SELECT material, SUM(kg) k FROM resultado_reciclaje GROUP BY material ORDER BY k DESC');
        $tot = q1('SELECT COALESCE(SUM(arboles_sembrados),0) a, COALESCE(SUM(kg_reciclados),0) k FROM resultado_jornada');
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        echo '<p class="msg err">' . ($en ? 'Run migracion_desglose.sql to enable the breakdown.' : 'Ejecute migracion_desglose.sql para habilitar el desglose.') . '</p>';
        return;
    }
    $sinA = (int)$tot['a'] - (int)array_sum(array_column($arb, 'c'));
    $sinK = (float)$tot['k'] - (float)array_sum(array_column($mat, 'k'));
    if ($sinA > 0) $arb[] = ['especie' => $en ? 'Unclassified' : 'Sin clasificar', 'c' => $sinA];
    if ($sinK > 0.004) $mat[] = ['material' => $en ? 'Unclassified' : 'Sin clasificar', 'k' => $sinK];
    echo '<div class="cards">';
    echo '<div class="card stat2"><h3>' . ($en ? 'Trees by species' : 'Árboles por especie') . '</h3>';
    if (!$arb) echo '<p>' . e(t('none')) . '</p>'; else {
        echo '<table><tr><th>' . ($en ? 'Species' : 'Especie') . '</th><th>' . ($en ? 'Trees' : 'Árboles') . '</th></tr>';
        foreach ($arb as $r) echo '<tr><td>' . e($r['especie']) . '</td><td>' . (int)$r['c'] . '</td></tr>';
        echo '</table>';
    }
    echo '</div><div class="card stat2"><h3>' . ($en ? 'Recycled material by type' : 'Material reciclado por tipo') . '</h3>';
    if (!$mat) echo '<p>' . e(t('none')) . '</p>'; else {
        echo '<table><tr><th>' . ($en ? 'Material' : 'Material') . '</th><th>Kg</th></tr>';
        foreach ($mat as $r) echo '<tr><td>' . e($r['material']) . '</td><td>' . e(number_format((float)$r['k'], 2)) . '</td></tr>';
        echo '</table>';
    }
    echo '</div></div>';
}
