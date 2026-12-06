<?php
/** Internacionalización (Entregable I: multi-idioma). Idiomas: es, en. */
function t(string $k, array $args = []): string { return t_l($_SESSION['lang'] ?? 'es', $k, $args); }
/** Traducción en un idioma explícito (p. ej. correos al idioma del destinatario) */
function t_l(string $lang, string $k, array $args = []): string {
    static $d = null;
    $d ??= require __DIR__ . '/lang.php';
    $s = $d[$lang][$k] ?? $d['es'][$k] ?? $k;
    return $args ? vsprintf($s, $args) : $s;
}
/** Multi-moneda: convierte un monto a USD con la tasa vigente más reciente */
function a_usd(float $monto, int $idMoneda): float {
    $r = q1('SELECT tasa_usd FROM tipo_cambio WHERE id_moneda=? ORDER BY fecha DESC, id_tipo_cambio DESC LIMIT 1', [$idMoneda]);
    return round($monto * (float)($r['tasa_usd'] ?? 1), 2);
}
