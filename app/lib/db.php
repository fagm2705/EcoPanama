<?php
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $c = require __DIR__ . '/../config.php';
    $dsn = $c['db_socket']
        ? "mysql:unix_socket={$c['db_socket']};dbname={$c['db_name']};charset=utf8mb4"
        : "mysql:host={$c['db_host']};port={$c['db_port']};dbname={$c['db_name']};charset=utf8mb4";
    $pdo = new PDO($dsn, $c['db_user'], $c['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
/** SELECT -> todas las filas */
function q(string $sql, array $p = []): array { $s = db()->prepare($sql); $s->execute($p); return $s->fetchAll(); }
/** SELECT -> una fila o null */
function q1(string $sql, array $p = []): ?array { $r = q($sql, $p); return $r[0] ?? null; }
/** INSERT/UPDATE/DELETE -> filas afectadas */
function ex(string $sql, array $p = []): int { $s = db()->prepare($sql); $s->execute($p); return $s->rowCount(); }
function last_id(): int { return (int) db()->lastInsertId(); }
function audit(string $accion, string $detalle = ''): void {
    ex('INSERT INTO auditoria (id_usuario,accion,detalle) VALUES (?,?,?)', [$_SESSION['uid'] ?? null, $accion, mb_substr($detalle, 0, 300)]);
}
function notify(int $idUsuario, string $asunto, string $mensaje): void {
    ex('INSERT INTO notificacion (id_usuario,asunto,mensaje) VALUES (?,?,?)', [$idUsuario, $asunto, $mensaje]);
}
