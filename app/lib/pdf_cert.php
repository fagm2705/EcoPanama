<?php
/**
 * Certificado de participación en PDF (A4 horizontal), sin librerías externas.
 * Fuentes estándar Helvetica (no hace falta incrustarlas), codificación WinAnsi (acentos y ñ).
 */
const HELV = [32=>278,33=>278,34=>355,35=>556,36=>556,37=>889,38=>667,39=>191,40=>333,41=>333,42=>389,43=>584,44=>278,45=>333,46=>278,47=>278,
 48=>556,49=>556,50=>556,51=>556,52=>556,53=>556,54=>556,55=>556,56=>556,57=>556,58=>278,59=>278,60=>584,61=>584,62=>584,63=>556,64=>1015,
 65=>667,66=>667,67=>722,68=>722,69=>667,70=>611,71=>778,72=>722,73=>278,74=>500,75=>667,76=>556,77=>833,78=>722,79=>778,80=>667,81=>778,
 82=>722,83=>667,84=>611,85=>722,86=>667,87=>944,88=>667,89=>667,90=>611,91=>278,92=>278,93=>278,94=>469,95=>556,96=>333,
 97=>556,98=>556,99=>500,100=>556,101=>556,102=>278,103=>556,104=>556,105=>222,106=>222,107=>500,108=>222,109=>833,110=>556,111=>556,112=>556,
 113=>556,114=>333,115=>500,116=>278,117=>556,118=>500,119=>722,120=>500,121=>500,122=>500,123=>334,124=>260,125=>334,126=>584];
const HELV_B = [32=>278,33=>333,34=>474,35=>556,36=>556,37=>889,38=>722,39=>238,40=>333,41=>333,42=>389,43=>584,44=>278,45=>333,46=>278,47=>278,
 48=>556,49=>556,50=>556,51=>556,52=>556,53=>556,54=>556,55=>556,56=>556,57=>556,58=>333,59=>333,60=>584,61=>584,62=>584,63=>611,64=>975,
 65=>722,66=>722,67=>722,68=>722,69=>667,70=>611,71=>778,72=>722,73=>278,74=>556,75=>722,76=>611,77=>833,78=>722,79=>778,80=>667,81=>778,
 82=>722,83=>667,84=>611,85=>722,86=>667,87=>944,88=>667,89=>667,90=>611,91=>333,92=>278,93=>333,94=>584,95=>556,96=>333,
 97=>556,98=>611,99=>556,100=>611,101=>556,102=>333,103=>611,104=>611,105=>278,106=>278,107=>556,108=>278,109=>889,110=>611,111=>611,112=>611,
 113=>611,114=>389,115=>556,116=>333,117=>611,118=>556,119=>778,120=>556,121=>556,122=>500,123=>389,124=>280,125=>389,126=>584];

/** Ancho en puntos de un texto UTF-8 con Helvetica (normal o negrita) al tamaño dado. */
function pdf_text_width(string $s, float $size, bool $bold = false): float {
    $s = strtr($s, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u','Á'=>'A','É'=>'E','Í'=>'I','Ó'=>'O','Ú'=>'U','Ñ'=>'N','Ü'=>'U','¿'=>'?','¡'=>'!','·'=>'.','—'=>'-','–'=>'-']);
    $t = $bold ? HELV_B : HELV; $w = 0;
    foreach (str_split(preg_replace('/[^\x20-\x7e]/', 'a', $s)) as $ch) $w += $t[ord($ch)] ?? 556;
    return $w * $size / 1000;
}
/** UTF-8 -> literal PDF (WinAnsi) escapado. */
function pdf_str(string $s): string {
    $c = function_exists('iconv') ? @iconv('UTF-8', 'CP1252//TRANSLIT', $s) : false;
    if ($c === false) $c = function_exists('mb_convert_encoding') ? mb_convert_encoding($s, 'Windows-1252', 'UTF-8') : $s;
    return '(' . str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $c) . ')';
}
/** Reduce el tamaño de letra hasta que el texto quepa en $max puntos. */
function pdf_fit(string $s, float $size, float $max, bool $bold, float $min = 10): float {
    while ($size > $min && pdf_text_width($s, $size, $bold) > $max) $size -= 1;
    return $size;
}
/** Parte un texto en líneas que quepan en $max puntos. */
function pdf_wrap(string $s, float $size, float $max): array {
    $lines = []; $cur = '';
    foreach (preg_split('/\s+/', trim($s)) as $w) {
        $try = $cur === '' ? $w : "$cur $w";
        if ($cur !== '' && pdf_text_width($try, $size) > $max) { $lines[] = $cur; $cur = $w; } else $cur = $try;
    }
    if ($cur !== '') $lines[] = $cur;
    return $lines;
}
function cert_date(string $ymd, string $lang): string {
    $t = strtotime($ymd); if (!$t) return $ymd;
    $m = ['es' => ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'],
          'en' => ['January','February','March','April','May','June','July','August','September','October','November','December']][$lang === 'en' ? 'en' : 'es'];
    return $lang === 'en' ? $m[(int)date('n', $t) - 1] . ' ' . date('j, Y', $t) : date('j', $t) . ' de ' . $m[(int)date('n', $t) - 1] . ' de ' . date('Y', $t);
}
/**
 * $c: nombre (voluntario), jornada, fecha (de la jornada), ubicacion, horas, codigo, emision. $lang: es|en.
 */
function certificate_pdf(array $c, string $lang = 'es'): string {
    $en = $lang === 'en'; $W = 842; $H = 595; $cx = $W / 2;
    $horas = rtrim(rtrim(number_format((float)$c['horas'], 2, '.', ''), '0'), '.');
    $s = '';
    // marcos
    $s .= "0.122 0.478 0.302 RG 5 w 22 22 " . ($W - 44) . " " . ($H - 44) . " re S\n";
    $s .= "0.949 0.757 0.306 RG 1.5 w 34 34 " . ($W - 68) . " " . ($H - 68) . " re S\n";
    // sello: círculo verde con hoja blanca
    $r = 24; $x = $cx; $y = 508; $k = 0.5523 * $r;
    $s .= "0.122 0.478 0.302 rg $x " . ($y + $r) . " m " . ($x + $k) . " " . ($y + $r) . " " . ($x + $r) . " " . ($y + $k) . " " . ($x + $r) . " $y c "
        . ($x + $r) . " " . ($y - $k) . " " . ($x + $k) . " " . ($y - $r) . " $x " . ($y - $r) . " c "
        . ($x - $k) . " " . ($y - $r) . " " . ($x - $r) . " " . ($y - $k) . " " . ($x - $r) . " $y c "
        . ($x - $r) . " " . ($y + $k) . " " . ($x - $k) . " " . ($y + $r) . " $x " . ($y + $r) . " c f\n";
    $s .= "1 1 1 rg " . ($x) . " " . ($y - 14) . " m " . ($x - 15) . " " . ($y - 2) . " " . ($x - 12) . " " . ($y + 13) . " " . ($x) . " " . ($y + 15) . " c "
        . ($x + 12) . " " . ($y + 13) . " " . ($x + 15) . " " . ($y - 2) . " " . ($x) . " " . ($y - 14) . " c f\n";
    $s .= "0.122 0.478 0.302 RG 1.6 w $x " . ($y - 12) . " m $x " . ($y + 8) . " l S\n";
    $text = function (string $str, float $size, float $yy, bool $bold = false, array $rgb = [0.11, 0.17, 0.13], string $font = 'F2', ?float $xx = null) use (&$s, $cx) {
        $w = pdf_text_width($str, $size, $bold);
        $x0 = $xx ?? ($cx - $w / 2);
        $f = $bold ? 'F1' : $font;
        $s .= vsprintf("%.3f %.3f %.3f rg BT /%s %.1f Tf %.2f %.2f Td ", [$rgb[0], $rgb[1], $rgb[2], $f, $size, $x0, $yy]) . pdf_str($str) . " Tj ET\n";
    };
    $verde = [0.078, 0.325, 0.176]; $gris = [0.35, 0.42, 0.37];
    $text('EcoPanamá · ' . ($en ? 'Private Environmental Interest Foundation' : 'Fundación de Interés Privado Ambiental'), 12, 468, false, $gris);
    $title = $en ? 'CERTIFICATE OF PARTICIPATION' : 'CERTIFICADO DE PARTICIPACIÓN';
    $text($title, pdf_fit($title, 34, 700, true), 425, true, $verde);
    $text($en ? 'This certificate is awarded to' : 'Se otorga a', 14, 388, false, $gris, 'F3');
    $name = (string)$c['nombre'];
    $text($name, $fs = pdf_fit($name, 32, 680, true, 14), 345, true, [0.11, 0.17, 0.13]);
    $nw = pdf_text_width($name, $fs, true);
    $s .= "0.949 0.757 0.306 RG 1.2 w " . ($cx - max($nw / 2 + 20, 170)) . " 336 m " . ($cx + max($nw / 2 + 20, 170)) . " 336 l S\n";
    $text($en ? 'for their valuable participation as a volunteer in the environmental event' : 'por su valiosa participación como voluntario/a en la jornada ambiental', 14, 305, false, $gris);
    $j = (string)$c['jornada'];
    $text($j, pdf_fit($j, 22, 680, true, 12), 275, true, $verde);
    $body = $en
        ? 'held on ' . cert_date((string)$c['fecha'], 'en') . ' at ' . $c['ubicacion'] . ', crediting ' . $horas . ' hour' . ($horas === '1' ? '' : 's') . ' of community service.'
        : 'realizada el ' . cert_date((string)$c['fecha'], 'es') . ' en ' . $c['ubicacion'] . ', acreditando ' . $horas . ' hora' . ($horas === '1' ? '' : 's') . ' de servicio comunitario.';
    $yy = 245; foreach (pdf_wrap($body, 14, 640) as $ln) { $text($ln, 14, $yy, false, [0.11, 0.17, 0.13]); $yy -= 19; }
    // firmas
    $s .= "0.35 0.42 0.37 RG 0.8 w 120 118 m 330 118 l S 512 118 m 722 118 l S\n";
    $text($en ? 'Volunteer Coordination' : 'Coordinación de Voluntariado', 11, 102, false, $gris, 'F2', 225 - pdf_text_width($en ? 'Volunteer Coordination' : 'Coordinación de Voluntariado', 11) / 2);
    $text($en ? 'EcoPanamá Management' : 'Dirección de EcoPanamá', 11, 102, false, $gris, 'F2', 617 - pdf_text_width($en ? 'EcoPanamá Management' : 'Dirección de EcoPanamá', 11) / 2);
    $text(($en ? 'Code: ' : 'Código: ') . $c['codigo'] . '   ·   ' . ($en ? 'Issued: ' : 'Emitido: ') . cert_date((string)$c['emision'], $lang), 10, 66, true, $verde);
    $text($en ? 'The authenticity of this certificate can be verified with the code above at EcoPanamá.' : 'La autenticidad de este certificado puede verificarse con el código indicado en EcoPanamá.', 8.5, 52, false, $gris);

    $objs = [
        1 => '<< /Type /Catalog /Pages 2 0 R >>',
        2 => '<< /Type /Pages /Kids [7 0 R] /Count 1 >>',
        3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
        4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
        5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>',
        6 => "<< /Length " . strlen($s) . " >>\nstream\n$s\nendstream",
        7 => "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 $W $H] /Resources << /Font << /F1 3 0 R /F2 4 0 R /F3 5 0 R >> >> /Contents 6 0 R >>",
    ];
    $pdf = "%PDF-1.4\n"; $off = [];
    foreach ($objs as $i => $o) { $off[$i] = strlen($pdf); $pdf .= "$i 0 obj\n$o\nendobj\n"; }
    $x0 = strlen($pdf);
    $pdf .= "xref\n0 " . (count($objs) + 1) . "\n0000000000 65535 f \n";
    foreach ($off as $o) $pdf .= sprintf("%010d 00000 n \n", $o);
    return $pdf . 'trailer << /Size ' . (count($objs) + 1) . " /Root 1 0 R >>\nstartxref\n$x0\n%%EOF";
}
