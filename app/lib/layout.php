<?php
function render_header(string $title): void {
    $u = user();
    $menu = [];
    if ($u) {
        $menu['home'] = t('home');
        if (has_role('VOLUNTARIO')) { $menu += ['jornadas' => t('jornadas'), 'mis_inscripciones' => t('my_enroll'), 'certificados' => t('certs')]; }
        if (has_role('DONANTE')) { $menu += ['donar' => t('donate'), 'donaciones' => t('donations')]; }
        if (has_role('ADMINISTRADOR')) { $menu += ['donaciones' => t('donations'), 'reporte_donaciones' => t('don_report'), 'jornadas' => t('jornadas')]; }
        if (has_role('COORD_PROYECTOS')) { $menu += ['jornada_plan' => t('plan'), 'resultados' => t('results'), 'reporte_impacto' => t('impact'), 'incidencia' => t('incident')]; }
        if (has_role('COORD_VOLUNTARIADO')) { $menu += ['asistencia' => t('attendance'), 'jornadas' => t('jornadas')]; }
        if (has_role('ADMINISTRADOR', 'COORD_PROYECTOS') ) { $menu['reporte_donaciones'] = t('don_report'); }
    }
    echo '<!DOCTYPE html><html lang="' . e($_SESSION['lang'] ?? 'es') . '"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . e($title) . ' · EcoPanamá</title><link rel="stylesheet" href="assets/style.css"></head><body>';
    echo '<header><a class="brand" href="index.php"><img src="assets/logo_icon.svg" alt="EcoPanamá" height="40"><span>EcoPanamá<small>' . e(t('tagline')) . '</small></span></a><nav>';
    foreach ($menu as $p => $l) echo '<a href="index.php?p=' . e($p) . '">' . e($l) . '</a>';
    echo '<span class="lang"><a href="index.php?p=lang&l=es">ES</a>|<a href="index.php?p=lang&l=en">EN</a></span>';
    echo $u ? '<a href="index.php?p=logout" class="out">' . e(t('logout')) . ' (' . e($u['nombre']) . ')</a>' : '<a href="index.php?p=login">' . e(t('login')) . '</a>';
    echo '</nav></header><main><h1>' . e($title) . '</h1>';
    foreach ($_SESSION['flash'] ?? [] as [$type, $msg]) echo '<div class="msg ' . e($type) . '">' . e($msg) . '</div>';
    unset($_SESSION['flash']);
}
function render_footer(): void { echo '</main><footer>EcoPanamá · Universidad de Panamá · Análisis y Diseño de Sistemas · Proyecto académico</footer></body></html>'; }
function render_error(string $msg): never { render_header('Error'); echo '<div class="msg err">' . e($msg) . '</div>'; render_footer(); exit; }
function select_opts(array $rows, string $val, string $label, $sel = null): string {
    $h = ''; foreach ($rows as $r) $h .= '<option value="' . e($r[$val]) . '"' . ((string)$sel === (string)$r[$val] ? ' selected' : '') . '>' . e($r[$label]) . '</option>';
    return $h;
}
