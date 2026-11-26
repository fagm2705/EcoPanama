<?php
/**
 * Exportación de reportes a XLS, TXT y PDF (Entregable III, punto 6).
 * Sin dependencias externas: el PDF se genera con un escritor mínimo (fuente Courier).
 */
function export_report(string $title, array $headers, array $rows, string $format, string $basename, array $footer = []): never {
    $format = strtolower($format);
    if ($format === 'xls') {
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header("Content-Disposition: attachment; filename=\"$basename.xls\"");
        echo "\xEF\xBB\xBF<html><head><meta charset=\"UTF-8\"></head><body><table border=\"1\">";
        echo '<tr><th colspan="' . count($headers) . '">' . e($title) . '</th></tr><tr>';
        foreach ($headers as $h) echo '<th>' . e($h) . '</th>';
        echo '</tr>';
        foreach ($rows as $r) { echo '<tr>'; foreach ($r as $c) echo '<td>' . e($c) . '</td>'; echo '</tr>'; }
        foreach ($footer as $r) { echo '<tr>'; foreach ($r as $c) echo '<th>' . e($c) . '</th>'; echo '</tr>'; }
        echo '</table></body></html>'; exit;
    }
    $lines = report_lines($title, $headers, $rows, $footer);
    if ($format === 'txt') {
        header('Content-Type: text/plain; charset=UTF-8');
        header("Content-Disposition: attachment; filename=\"$basename.txt\"");
        echo implode("\r\n", $lines) . "\r\n"; exit;
    }
    if ($format === 'pdf') {
        header('Content-Type: application/pdf');
        header("Content-Disposition: attachment; filename=\"$basename.pdf\"");
        echo pdf_from_lines($lines); exit;
    }
    http_response_code(400); echo 'Formato no soportado'; exit;
}
function report_lines(string $title, array $headers, array $rows, array $footer = []): array {
    $all = array_merge([$headers], $rows, $footer);
    $w = [];
    foreach ($all as $r) foreach (array_values($r) as $i => $c) $w[$i] = max($w[$i] ?? 0, mb_strlen((string)$c));
    $fmt = function (array $r) use ($w) {
        $o = []; foreach (array_values($r) as $i => $c) $o[] = $c . str_repeat(' ', max(0, $w[$i] - mb_strlen((string)$c)));
        return rtrim(implode('  ', $o));
    };
    $sep = str_repeat('-', array_sum($w) + 2 * (count($w) - 1));
    $out = ['EcoPanamá - ' . $title, 'Generado: ' . date('Y-m-d H:i'), '', $fmt($headers), $sep];
    foreach ($rows as $r) $out[] = $fmt($r);
    if ($footer) { $out[] = $sep; foreach ($footer as $r) $out[] = $fmt($r); }
    return $out;
}
function pdf_from_lines(array $lines): string {
    $pageW = 842; $pageH = 595; $margin = 36; $lh = 11; $fs = 8;   // A4 horizontal
    $perPage = (int) floor(($pageH - 2 * $margin) / $lh);
    $pages = array_chunk($lines, $perPage) ?: [['']];
    $objs = [];
    $objs[1] = '<< /Type /Catalog /Pages 2 0 R >>';
    $objs[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Courier /Encoding /WinAnsiEncoding >>';
    $kids = [];
    $n = 4;
    foreach ($pages as $pi => $chunk) {
        $stream = "BT /F1 $fs Tf $lh TL $margin " . ($pageH - $margin) . " Td\n";
        foreach ($chunk as $ln) {
            $s = @iconv('UTF-8', 'CP1252//TRANSLIT', $ln); if ($s === false) $s = $ln;
            $s = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $s);
            $stream .= "($s) Tj T*\n";
        }
        $stream .= '(Pág. ' . ($pi + 1) . '/' . count($pages) . ") Tj ET";
        $stream = str_replace('(Pág.', '(P\341g.', $stream);
        $objs[$n] = "<< /Length " . strlen($stream) . " >>\nstream\n$stream\nendstream";
        $objs[$n + 1] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 $pageW $pageH] /Resources << /Font << /F1 3 0 R >> >> /Contents $n 0 R >>";
        $kids[] = ($n + 1) . ' 0 R'; $n += 2;
    }
    $objs[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . count($kids) . ' >>';
    ksort($objs);
    $pdf = "%PDF-1.4\n"; $off = [];
    foreach ($objs as $i => $o) { $off[$i] = strlen($pdf); $pdf .= "$i 0 obj\n$o\nendobj\n"; }
    $x = strlen($pdf);
    $pdf .= 'xref
0 ' . (count($objs) + 1) . "\n0000000000 65535 f \n";
    foreach ($off as $o) $pdf .= sprintf("%010d 00000 n \n", $o);
    $pdf .= 'trailer << /Size ' . (count($objs) + 1) . " /Root 1 0 R >>\nstartxref\n$x\n%%EOF";
    return $pdf;
}
function export_links(string $page, array $params): string {
    $h = '<p class="exp">' . e(t('export')) . ': ';
    foreach (['xls', 'txt', 'pdf'] as $f) $h .= '<a class="btn small" href="index.php?' . e(http_build_query(['p' => $page, 'fmt' => $f] + $params)) . '">' . strtoupper($f) . '</a> ';
    return $h . '</p>';
}
