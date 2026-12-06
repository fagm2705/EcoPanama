<?php
/**
 * Textos de ayuda de cada sección (se muestran en un recuadro desplegable bajo el título),
 * y textos institucionales (misión, visión, resumen) del inicio. Idiomas: es, en.
 * Para cambiar un texto basta editar este archivo.
 */
function help_texts(): array {
    static $h = null;
    return $h ??= [
    'es' => [
        'home' => ['Panel principal: muestra su resumen, las notificaciones recientes y el acceso a todas las funciones que su rol permite.', 'Use el menú superior para entrar a cada sección. Más abajo encontrará la explicación de cada función disponible para usted.'],
        'login' => ['Acceso al sistema con su correo electrónico y contraseña.', 'Escriba sus datos y pulse Entrar. Si olvidó su contraseña use el enlace de recuperación; si es nuevo, regístrese como voluntario.'],
        'registro' => ['Alta de nuevos voluntarios en EcoPanamá.', 'Complete nombre, correo, contraseña (mínimo 8 caracteres), cédula y fecha de nacimiento (se requiere tener 16 años o más), elija su idioma y guarde. Después inicie sesión.'],
        'olvide_clave' => ['Recuperación de contraseña por correo electrónico.', 'Escriba su correo y pulse Enviar enlace. Recibirá un enlace de un solo uso que vence en 60 minutos para crear una contraseña nueva. Revise también la carpeta de spam.'],
        'restablecer_clave' => ['Creación de una contraseña nueva a partir del enlace recibido por correo.', 'Escriba la nueva contraseña dos veces (mínimo 8 caracteres, con letras y números). Si el enlace venció, solicite otro.'],
        'cambiar_clave' => ['Cambio de la contraseña de su cuenta.', 'Indique su contraseña actual, la nueva (mínimo 8 caracteres, con letras y números) y confírmela. Recibirá un aviso por correo del cambio.'],
        'jornadas' => ['Calendario de jornadas ambientales (reforestación y reciclaje) con su tipo, fecha, lugar, cupo, disponibilidad y estado.', 'Voluntarios: pulse Inscribirse en una jornada publicada con cupo. Administración y coordinación de proyectos: pueden editar o dar de baja jornadas; al cancelar una jornada se avisa por correo a los inscritos.'],
        'mis_inscripciones' => ['Lista de las jornadas en las que usted se inscribió y el estado de cada inscripción.', 'Puede cancelar una inscripción confirmada hasta el día anterior a la jornada; se le enviará la confirmación por correo.'],
        'certificados' => ['Certificados de participación de las jornadas a las que asistió, con código único y horas de servicio acreditadas.', 'Se generan cuando la coordinación de voluntariado registra su asistencia y emite los certificados. Pulse PDF para descargar o imprimir el certificado.'],
        'donar' => ['Registro de una donación monetaria o en especie, en cualquiera de las monedas habilitadas.', 'Elija el tipo, el monto, la moneda y el método de pago; si es en especie, describa lo donado. Al guardar se genera su recibo y se le avisa por correo.'],
        'donaciones' => ['Historial de donaciones con su recibo, monto, moneda y estado.', 'Donantes: ven sus propias donaciones. Administración: ve todas y puede registrar, editar o anular donaciones; el donante recibe un aviso por correo.'],
        'recibo' => ['Comprobante de la donación con número de recibo, monto, moneda y equivalente en dólares (USD).', 'Pulse Imprimir para guardarlo como PDF desde el navegador o imprimirlo.'],
        'reporte_donaciones' => ['Reporte consolidado de las donaciones con el equivalente en USD.', 'Revise la tabla y use los botones XLS, TXT o PDF para exportarlo.'],
        'jornada_plan' => ['Planificación de una nueva jornada ambiental.', 'Indique nombre, tipo, fecha, horario, lugar, cupo máximo y los recursos necesarios (obligatorio). Al publicarla se avisa por correo a los voluntarios.'],
        'jornada_editar' => ['Edición de los datos de una jornada existente.', 'Modifique lo necesario y guarde. Si cambia la fecha, la hora o el lugar, o si la cancela, los voluntarios inscritos reciben un aviso por correo. El cupo no puede ser menor que las inscripciones confirmadas.'],
        'asistencia' => ['Registro de la asistencia y las horas de servicio de los inscritos en una jornada ya realizada.', 'Elija la jornada, marque quién estuvo presente y las horas, y guarde. Con Guardar + Generar certificados se emiten los certificados de quienes asistieron y se les avisa por correo.'],
        'incidencia' => ['Registro de incidentes ocurridos durante las jornadas, con su gravedad (baja, media o alta).', 'Elija la jornada, describa lo ocurrido e indique la gravedad. Las incidencias de gravedad ALTA se notifican por correo a los administradores.'],
        'resultados' => ['Registro de los resultados de una jornada: árboles sembrados, kilogramos reciclados y participantes.', 'Elija una jornada ya realizada, ingrese los valores y guarde. Alimentan el reporte de impacto y los voluntarios que asistieron reciben un agradecimiento por correo.'],
        'reporte_impacto' => ['Resumen del impacto ambiental logrado: árboles sembrados, kilogramos reciclados y participantes por jornada.', 'Revise el detalle y use los botones XLS, TXT o PDF para exportarlo.'],
        'admin_usuarios' => ['Gestión de usuarios y roles del sistema (solo administración).', 'Cree usuarios, edítelos, actívelos o desactívelos, y envíe el correo para crear o cambiar la contraseña. Siempre debe quedar al menos un administrador activo.'],
        'usuario_form' => ['Alta o edición de un usuario con su rol, idioma y perfil de voluntario o de donante.', 'Complete los datos y guarde. Si deja la contraseña vacía, el usuario recibe un correo con el enlace para crearla.'],
        'donacion_form' => ['Registro o edición de una donación por parte de la administración.', 'Seleccione al donante (al crear), el tipo, el monto, la moneda y el método de pago. Solo se pueden editar donaciones registradas, no anuladas.'],
    ],
    'en' => [
        'home' => ['Main panel: shows your summary, recent notifications and access to every function your role allows.', 'Use the top menu to open each section. Below you will find an explanation of each function available to you.'],
        'login' => ['Access to the system with your email and password.', 'Enter your details and press Sign in. If you forgot your password use the recovery link; if you are new, register as a volunteer.'],
        'registro' => ['Registration of new EcoPanama volunteers.', 'Fill in name, email, password (at least 8 characters), ID number and date of birth (you must be 16 or older), choose your language and save. Then sign in.'],
        'olvide_clave' => ['Password recovery by email.', 'Enter your email and press Send link. You will get a single-use link, valid for 60 minutes, to create a new password. Check your spam folder too.'],
        'restablecer_clave' => ['Create a new password from the link received by email.', 'Type the new password twice (at least 8 characters, with letters and numbers). If the link has expired, request another one.'],
        'cambiar_clave' => ['Change your account password.', 'Enter your current password, the new one (at least 8 characters, with letters and numbers) and confirm it. You will receive an email notice of the change.'],
        'jornadas' => ['Calendar of environmental events (reforestation and recycling) with type, date, place, capacity, availability and status.', 'Volunteers: press Enroll on a published event with spots left. Administration and project coordination: can edit or cancel events; cancelling an event notifies the enrolled volunteers by email.'],
        'mis_inscripciones' => ['List of the events you enrolled in and the status of each enrollment.', 'You can cancel a confirmed enrollment up to the day before the event; a confirmation is sent by email.'],
        'certificados' => ['Participation certificates for the events you attended, with a unique code and the service hours credited.', 'They are issued when the volunteer coordination records your attendance and issues certificates. Press PDF to download or print the certificate.'],
        'donar' => ['Record a monetary or in-kind donation in any of the enabled currencies.', 'Choose the type, amount, currency and payment method; if in kind, describe what was donated. Saving generates your receipt and sends you an email.'],
        'donaciones' => ['Donation history with receipt, amount, currency and status.', 'Donors see their own donations. Administration sees all of them and can register, edit or void donations; the donor gets an email notice.'],
        'recibo' => ['Donation receipt with receipt number, amount, currency and US dollar (USD) equivalent.', 'Press Print to save it as a PDF from your browser or print it.'],
        'reporte_donaciones' => ['Consolidated donations report with the USD equivalent.', 'Review the table and use the XLS, TXT or PDF buttons to export it.'],
        'jornada_plan' => ['Plan a new environmental event.', 'Enter name, type, date, schedule, place, maximum capacity and the required resources (mandatory). Publishing it notifies volunteers by email.'],
        'jornada_editar' => ['Edit the data of an existing event.', 'Change what is needed and save. If the date, time or place changes, or the event is cancelled, enrolled volunteers get an email notice. Capacity cannot be lower than confirmed enrollments.'],
        'asistencia' => ['Record attendance and service hours of those enrolled in an event that already took place.', 'Choose the event, mark who attended and the hours, and save. Save + Issue certificates issues certificates for those who attended and notifies them by email.'],
        'incidencia' => ['Record incidents that happened during events, with severity (low, medium or high).', 'Choose the event, describe what happened and set the severity. HIGH severity incidents are emailed to administrators.'],
        'resultados' => ['Record an event\'s results: trees planted, kilograms recycled and participants.', 'Choose an event that already took place, enter the values and save. They feed the impact report and volunteers who attended get a thank-you email.'],
        'reporte_impacto' => ['Summary of the environmental impact achieved: trees planted, kilograms recycled and participants per event.', 'Review the detail and use the XLS, TXT or PDF buttons to export it.'],
        'admin_usuarios' => ['Management of system users and roles (administration only).', 'Create users, edit them, activate or deactivate them, and send the email to create or change the password. At least one active administrator must always remain.'],
        'usuario_form' => ['Create or edit a user with role, language and volunteer or donor profile.', 'Fill in the data and save. If you leave the password empty, the user gets an email with a link to create it.'],
        'donacion_form' => ['Register or edit a donation by the administration.', 'Select the donor (when creating), type, amount, currency and payment method. Only registered (not voided) donations can be edited.'],
    ],
    ];
}
/** [descripción, cómo se usa] de una sección en el idioma de la sesión, o null. */
function page_help(string $p): ?array {
    $lang = $_SESSION['lang'] ?? 'es';
    return help_texts()[$lang][$p] ?? help_texts()['es'][$p] ?? null;
}
/** Recuadro desplegable de ayuda para la sección actual. */
function help_box(string $p): string {
    $h = page_help($p); if (!$h) return '';
    $en = ($_SESSION['lang'] ?? 'es') === 'en';
    return '<details class="help" open><summary>' . e($en ? 'What is this section for?' : '¿Para qué sirve esta sección?') . '</summary>'
         . '<p>' . e($h[0]) . '</p><p><b>' . e($en ? 'How to use it:' : 'Cómo se usa:') . '</b> ' . e($h[1]) . '</p></details>';
}
/** Misión, visión y resumen de la fundación (inicio). */
function about_texts(): array {
    return ($_SESSION['lang'] ?? 'es') === 'en' ? [
        'title' => 'About EcoPanama', 'summary_t' => 'Who we are', 'mission_t' => 'Mission', 'vision_t' => 'Vision',
        'summary' => 'EcoPanama is a private environmental interest foundation that promotes community reforestation and recycling in Panama. It brings together volunteers, donors and coordinators in environmental events, and transparently records donations, service hours and the impact achieved (trees planted and kilograms recycled).',
        'mission' => 'To promote environmental conservation through reforestation and recycling events with community participation, managing the contributions of volunteers and donors transparently.',
        'vision' => 'To be a reference organization in Panama for community environmental action, with committed communities and a measurable, lasting impact on the country\'s ecosystems.',
    ] : [
        'title' => 'Sobre EcoPanamá', 'summary_t' => 'Quiénes somos', 'mission_t' => 'Misión', 'vision_t' => 'Visión',
        'summary' => 'EcoPanamá es una fundación de interés privado ambiental que impulsa la reforestación y el reciclaje comunitario en Panamá. Reúne a voluntarios, donantes y coordinadores en jornadas ambientales, y registra con transparencia las donaciones, las horas de servicio y el impacto logrado (árboles sembrados y kilogramos reciclados).',
        'mission' => 'Promover la conservación del ambiente mediante jornadas de reforestación y reciclaje con participación comunitaria, gestionando de forma transparente los aportes de voluntarios y donantes.',
        'vision' => 'Ser una organización de referencia en Panamá en acción ambiental comunitaria, con comunidades comprometidas y un impacto medible y sostenido en los ecosistemas del país.',
    ];
}
function render_about(): void {
    $a = about_texts();
    echo '<section class="about"><h2>' . e($a['title']) . '</h2>';
    echo '<div class="card"><h3>' . e($a['summary_t']) . '</h3><p>' . e($a['summary']) . '</p></div>';
    echo '<div class="cards"><div class="card stat2"><h3>' . e($a['mission_t']) . '</h3><p>' . e($a['mission']) . '</p></div>';
    echo '<div class="card stat2"><h3>' . e($a['vision_t']) . '</h3><p>' . e($a['vision']) . '</p></div></div></section>';
}
/** Funciones disponibles para el rol del usuario, con su explicación (inicio). */
function render_role_functions(): void {
    $por_rol = [
        'VOLUNTARIO' => ['jornadas' => 'jornadas', 'mis_inscripciones' => 'my_enroll', 'certificados' => 'certs'],
        'DONANTE' => ['donar' => 'donate', 'donaciones' => 'donations'],
        'ADMINISTRADOR' => ['admin_usuarios' => 'users', 'donaciones' => 'donations', 'reporte_donaciones' => 'don_report', 'jornadas' => 'jornadas', 'jornada_plan' => 'plan'],
        'COORD_PROYECTOS' => ['jornada_plan' => 'plan', 'resultados' => 'results', 'reporte_impacto' => 'impact', 'incidencia' => 'incident', 'reporte_donaciones' => 'don_report'],
        'COORD_VOLUNTARIADO' => ['asistencia' => 'attendance', 'jornadas' => 'jornadas'],
    ];
    $items = $por_rol[user()['rol']] ?? []; $items['cambiar_clave'] = 'change_pw';
    $en = ($_SESSION['lang'] ?? 'es') === 'en';
    echo '<h2>' . e($en ? 'What you can do with your role' : 'Qué puede hacer con su rol') . '</h2><div class="funcs">';
    foreach ($items as $page => $label) {
        $h = page_help($page); if (!$h) continue;
        echo '<a class="card func" href="index.php?p=' . e($page) . '"><b>' . e(t($label)) . '</b><span>' . e($h[0]) . '</span></a>';
    }
    echo '</div>';
}
