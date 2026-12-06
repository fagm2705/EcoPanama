<?php
/** Configuración con valores por defecto (config.local.php puede traer solo algunas claves). */
function cfg(string $k, $default = null) {
    static $c = null;
    $c ??= require __DIR__ . '/../config.php';
    $env = ['mail_driver' => 'ECO_MAIL_DRIVER', 'mail_file' => 'ECO_MAIL_FILE', 'app_url' => 'ECO_APP_URL', 'smtp_pass' => 'ECO_SMTP_PASS', 'brevo_key' => 'ECO_BREVO_KEY'];
    if (isset($env[$k]) && getenv($env[$k]) !== false && getenv($env[$k]) !== '') return getenv($env[$k]);
    return $c[$k] ?? $default;
}
function app_secret(): string {
    return (string) (cfg('app_secret') ?: hash('sha256', 'eco-reset|' . cfg('db_name') . '|' . cfg('db_pass') . '|' . cfg('db_user')));
}
function app_url(): string {
    if ($u = cfg('app_url')) return rtrim((string)$u, '/') . '/';
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $dir . '/';
}
/** Envía un correo de texto plano. Drivers: smtp | brevo | mail | file (pruebas). Devuelve true si se entregó al servidor de correo. */
function send_mail(string $to, string $subject, string $body): bool {
    $driver = (string) cfg('mail_driver', 'mail');
    $from = (string) cfg('mail_from', 'no-reply@ecopanama.org'); $fromName = (string) cfg('mail_from_name', 'EcoPanamá');
    $subj = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $hdr = ['From: ' . '=?UTF-8?B?' . base64_encode($fromName) . '?= <' . $from . '>', 'MIME-Version: 1.0', 'Content-Type: text/plain; charset=UTF-8', 'Content-Transfer-Encoding: base64'];
    if ($driver === 'file') {
        $f = (string) cfg('mail_file', sys_get_temp_dir() . '/ecopanama_mail.log');
        return file_put_contents($f, "TO: $to\nSUBJECT: $subject\n\n$body\n=====\n", FILE_APPEND | LOCK_EX) !== false;
    }
    if ($driver === 'smtp') return smtp_send($to, $subj, $body, $from, $fromName, $hdr);
    if ($driver === 'brevo') return brevo_send($to, $subject, $body, $from, $fromName);
    return @mail($to, $subj, chunk_split(base64_encode($body)), implode("\r\n", $hdr));
}
/** Envío por API HTTPS de Brevo (puerto 443): sirve en hostings gratuitos que bloquean mail() y SMTP. */
function brevo_send(string $to, string $subject, string $body, string $from, string $fromName): bool {
    $key = (string) cfg('brevo_key'); if ($key === '') return false;
    $json = json_encode(['sender' => ['name' => $fromName, 'email' => $from], 'to' => [['email' => $to]], 'subject' => $subject, 'textContent' => $body], JSON_UNESCAPED_UNICODE);
    $hdr = ['api-key: ' . $key, 'Content-Type: application/json', 'Accept: application/json'];
    if (function_exists('curl_init')) {
        $ch = curl_init('https://api.brevo.com/v3/smtp/email');
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $json, CURLOPT_HTTPHEADER => $hdr, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15]);
        $res = curl_exec($ch); $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    } else {
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => implode("\r\n", $hdr), 'content' => $json, 'timeout' => 15, 'ignore_errors' => true]]);
        $res = @file_get_contents('https://api.brevo.com/v3/smtp/email', false, $ctx);
        $code = preg_match('#HTTP/\S+ (\d{3})#', $http_response_header[0] ?? '', $m) ? (int) $m[1] : 0;
    }
    if ($code < 200 || $code >= 300) error_log('EcoPanama: Brevo respondió ' . $code . ' ' . substr((string) $res, 0, 200));
    return $code >= 200 && $code < 300;
}
function smtp_send(string $to, string $subj, string $body, string $from, string $fromName, array $hdr): bool {
    $host = (string) cfg('smtp_host'); $port = (int) cfg('smtp_port', 465); $sec = (string) cfg('smtp_secure', 'ssl');
    $fp = @stream_socket_client(($sec === 'ssl' ? 'ssl://' : 'tcp://') . "$host:$port", $en, $es, 15);
    if (!$fp) return false;
    stream_set_timeout($fp, 15);
    $rd = function () use ($fp): string { $l = ''; while (($s = fgets($fp, 515)) !== false) { $l .= $s; if (strlen($s) < 4 || $s[3] === ' ') break; } return $l; };
    $cmd = function (string $c, string $ok) use ($fp, $rd): bool { fwrite($fp, $c . "\r\n"); return str_starts_with($rd(), $ok); };
    try {
        if (!str_starts_with($rd(), '220')) return false;
        $name = $_SERVER['SERVER_NAME'] ?? 'localhost';
        if (!$cmd("EHLO $name", '250')) return false;
        if ($sec === 'tls') {
            if (!$cmd('STARTTLS', '220') || !stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) return false;
            if (!$cmd("EHLO $name", '250')) return false;
        }
        if (cfg('smtp_user')) {
            if (!$cmd('AUTH LOGIN', '334') || !$cmd(base64_encode((string)cfg('smtp_user')), '334') || !$cmd(base64_encode((string)cfg('smtp_pass')), '235')) return false;
        }
        if (!$cmd("MAIL FROM:<$from>", '250') || !$cmd("RCPT TO:<$to>", '25') || !$cmd('DATA', '354')) return false;
        $msg = implode("\r\n", array_merge($hdr, ["To: <$to>", "Subject: $subj", 'Date: ' . date('r'), 'Message-ID: <' . bin2hex(random_bytes(8)) . '@ecopanama>'])) . "\r\n\r\n" . chunk_split(base64_encode($body));
        fwrite($fp, $msg . "\r\n.\r\n");
        $ok = str_starts_with($rd(), '250');
        $cmd('QUIT', '221');
        return $ok;
    } finally { fclose($fp); }
}
/**
 * Correo de una notificación interna. Se encola y se envía al terminar la petición (después del commit y de responder
 * al navegador), para no alargar transacciones ni bloquear la página si el servidor de correo es lento.
 */
function queue_notification_mail(int $idUsuario, string $asunto, string $mensaje, bool $aunInactivo = false): void {
    static $pend = [], $registrado = false;
    if (!cfg('mail_notificaciones', true)) return;
    $pend[] = [$idUsuario, $asunto, $mensaje, $aunInactivo];
    if ($registrado) return;
    $registrado = true;
    register_shutdown_function(function () use (&$pend) {
        if (function_exists('fastcgi_finish_request')) @fastcgi_finish_request();
        try {
            if (db()->inTransaction()) return;               // la transacción no se confirmó: no avisar de algo que no ocurrió
            foreach ($pend as [$id, $asunto, $mensaje, $inact]) {
                $u = q1('SELECT nombre, correo FROM usuario WHERE id_usuario=?' . ($inact ? '' : ' AND estado="ACTIVO"'), [$id]);
                if (!$u || !filter_var($u['correo'], FILTER_VALIDATE_EMAIL)) continue;
                $ok = send_mail($u['correo'], 'EcoPanamá: ' . $asunto, 'Hola ' . $u['nombre'] . ",\n\n" . $mensaje . "\n\nEcoPanamá");
                if (!$ok) error_log('EcoPanama: no se pudo enviar la notificación "' . $asunto . '" a ' . $u['correo']);
            }
        } catch (Throwable $ex) { error_log('EcoPanama mail: ' . $ex->getMessage()); }
    });
}
/** Token de restablecimiento sin tabla extra: id.expiración.HMAC(hash actual de la clave). Al cambiar la clave el token deja de valer (un solo uso). */
function reset_token(array $u, ?int $exp = null): string {
    $exp ??= time() + 60 * (int) cfg('reset_ttl_min', 60);
    return $u['id_usuario'] . '.' . $exp . '.' . hash_hmac('sha256', $u['id_usuario'] . '.' . $exp . '.' . $u['contrasena_hash'], app_secret());
}
function reset_user(string $tok): ?array {
    $p = explode('.', $tok);
    if (count($p) !== 3 || !ctype_digit($p[0]) || !ctype_digit($p[1]) || (int)$p[1] < time()) return null;
    $u = q1('SELECT u.*, i.codigo idioma FROM usuario u JOIN idioma i ON i.id_idioma=u.id_idioma WHERE u.id_usuario=? AND u.estado="ACTIVO"', [(int)$p[0]]);
    return ($u && hash_equals(reset_token($u, (int)$p[1]), $tok)) ? $u : null;
}
/** Envía el correo con el enlace para crear/cambiar la contraseña. $nuevo = true para cuentas recién creadas. */
function send_reset_mail(array $u, bool $nuevo = false): bool {
    $link = app_url() . 'index.php?p=restablecer_clave&t=' . urlencode(reset_token($u));
    $lang = $u['idioma'] ?? 'es'; $min = (int) cfg('reset_ttl_min', 60);
    $subject = t_l($lang, $nuevo ? 'mail_new_subject' : 'mail_reset_subject');
    $body = t_l($lang, $nuevo ? 'mail_new_body' : 'mail_reset_body', [$u['nombre'], $link, $min]);
    $ok = send_mail($u['correo'], $subject, $body);
    if ($ok) { audit('RESET_CORREO_ENVIADO', $u['correo']); }
    else { audit('RESET_CORREO_FALLIDO', $u['correo']); error_log('EcoPanama: no se pudo enviar el correo de restablecimiento a ' . $u['correo']); }
    if (cfg('reset_link_en_pantalla')) flash('DEV: ' . $link);
    return $ok;
}
/** Política de contraseña: mínimo 8 caracteres, con letra y número. */
function password_error(string $p): ?string {
    if (strlen($p) < 8 || !preg_match('/[A-Za-z]/', $p) || !preg_match('/\d/', $p)) return t('pw_policy');
    return null;
}
