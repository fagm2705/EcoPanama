<?php
$l = $_GET['l'] ?? 'es';
$_SESSION['lang'] = in_array($l, ['es', 'en'], true) ? $l : 'es';
if (user()) { ex('UPDATE usuario SET id_idioma=(SELECT id_idioma FROM idioma WHERE codigo=?) WHERE id_usuario=?', [$_SESSION['lang'], user()['id']]); }
redirect(user() ? 'home' : 'login');
