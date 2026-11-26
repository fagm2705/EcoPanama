<?php
const ROLES = ['ADMINISTRADOR','VOLUNTARIO','DONANTE','COORD_VOLUNTARIADO','COORD_PROYECTOS'];

function start_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
        session_start();
    }
}
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function user(): ?array { return isset($_SESSION['uid']) ? ($_SESSION['user'] ?? null) : null; }
function has_role(string ...$roles): bool { $u = user(); return $u && in_array($u['rol'], $roles, true); }
function require_login(): void { if (!user()) { redirect('login'); } }
/** Autorización por roles (principio de mínimo privilegio) */
function require_role(string ...$roles): void {
    require_login();
    if (!has_role(...$roles)) { http_response_code(403); render_error(t('forbidden')); }
}
function redirect(string $page, array $params = []): never {
    header('Location: index.php?' . http_build_query(['p' => $page] + $params)); exit;
}
function flash(string $msg, string $type = 'ok'): void { $_SESSION['flash'][] = [$type, $msg]; }
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); render_error('CSRF'); }
}
function login(string $correo, string $pass): bool {
    $u = q1('SELECT u.*, r.nombre AS rol, i.codigo AS idioma FROM usuario u
             JOIN rol r ON r.id_rol=u.id_rol JOIN idioma i ON i.id_idioma=u.id_idioma
             WHERE u.correo=? AND u.estado="ACTIVO"', [$correo]);
    if (!$u || !password_verify($pass, $u['contrasena_hash'])) {
        audit('LOGIN_FALLIDO', $correo);
        return false;
    }
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$u['id_usuario'];
    $_SESSION['user'] = ['id' => (int)$u['id_usuario'], 'nombre' => $u['nombre'] . ' ' . $u['apellido'], 'rol' => $u['rol'], 'idioma' => $u['idioma']];
    $_SESSION['lang'] = $u['idioma'];
    audit('LOGIN', $correo);
    return true;
}
function logout(): void { audit('LOGOUT'); $_SESSION = []; session_destroy(); }
function id_voluntario(): ?int { $r = q1('SELECT id_voluntario FROM voluntario WHERE id_usuario=?', [user()['id']]); return $r ? (int)$r['id_voluntario'] : null; }
function id_donante(): ?int { $r = q1('SELECT id_donante FROM donante WHERE id_usuario=?', [user()['id']]); return $r ? (int)$r['id_donante'] : null; }
