<?php
/** Internacionalización (Entregable I: multi-idioma). Idiomas: es, en. */
function t(string $k, array $args = []): string {
    static $d = null;
    $d ??= require __DIR__ . '/lang.php';
    $lang = $_SESSION['lang'] ?? 'es';
    $s = $d[$lang][$k] ?? $d['es'][$k] ?? $k;
    return $args ? vsprintf($s, $args) : $s;
}
/** Multi-moneda: convierte un monto a USD con la tasa vigente más reciente */
function a_usd(float $monto, int $idMoneda): float {
    $r = q1('SELECT tasa_usd FROM tipo_cambio WHERE id_moneda=? ORDER BY fecha DESC, id_tipo_cambio DESC LIMIT 1', [$idMoneda]);
    return round($monto * (float)($r['tasa_usd'] ?? 1), 2);
}
