<?php
require __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$input = [
    'nombre' => trim($_POST['nombre'] ?? ''),
    'grupo' => $_POST['grupo'] ?? '',
    'company_email' => trim($_POST['company_email'] ?? ''),
    'edad' => $_POST['edad'] ?? '',
    'preferido_1' => trim($_POST['preferido_1'] ?? ''),
    'evitar_1' => trim($_POST['evitar_1'] ?? ''),
    'motivo_preferencia' => trim($_POST['motivo_preferencia'] ?? ''),
    'afinidad_grupo' => $_POST['afinidad_grupo'] ?? '',
    'confianza_grupo' => $_POST['confianza_grupo'] ?? '',
    'tipo_colaboracion' => $_POST['tipo_colaboracion'] ?? '',
    'lenguaje_fuerte' => $_POST['lenguaje_fuerte'] ?? '',
    'experiencia_proyectos' => $_POST['experiencia_proyectos'] ?? '',
    'rol_habitual' => $_POST['rol_habitual'] ?? '',
    'aprendizaje_preferido' => $_POST['aprendizaje_preferido'] ?? '',
    'hora_inicio' => $_POST['hora_inicio'] ?? '',
    'hora_fin' => $_POST['hora_fin'] ?? '',
    'frecuencia_reuniones' => $_POST['frecuencia_reuniones'] ?? '',
    'comunicacion' => $_POST['comunicacion'] ?? '',
    'herramientas' => $_POST['herramientas'] ?? [],
    'gestion_tiempo' => $_POST['gestion_tiempo'] ?? '',
    'estres_proyecto' => $_POST['estres_proyecto'] ?? 3,
    'preferencia_espacio' => $_POST['preferencia_espacio'] ?? '',
    'estrategia_manejo_estres' => trim($_POST['estrategia_manejo_estres'] ?? ''),
    'dispositivo' => $_POST['dispositivo'] ?? '',
    'color_equipo' => $_POST['color_equipo'] ?? '#000000',
    'so_preferido' => $_POST['so_preferido'] ?? '',
    'comentarios' => trim($_POST['comentarios'] ?? '')
];

$errors = [];
if (strlen($input['nombre']) < 3) {
    $errors['nombre'] = 'El nombre debe de tener al menos 3 caracteres.';
}

if ($input['nombre'] === '') {
    $errors['nombre'] = 'Por favor, indica tu nombre completo.';
}

if (!empty($input['company_email'])) {
    if (!filter_var($input['company_email'], FILTER_VALIDATE_EMAIL)) {
        $errors['company_email'] = 'El correo electrónico no tiene un formato válido.';
    }
}

if ($input['edad'] === '' || $input['edad'] < 16 || $input['edad'] > 70) {
    $errors['edad'] = 'La edad debe estar entre 16 y 70 años.';
}

if ($input['preferido_1'] === '') {
    $errors['preferido_1'] = 'Debes indicar con quién te gusta trabajar.';
}

if ($input['evitar_1'] === '') {
    $errors['evitar_1'] = 'Debes indicar con quién prefieres no trabajar.';
}

if (strlen($input['motivo_preferencia']) > 300) {
    $errors['motivo_preferencia'] = 'El motivo no puede superar los 300 caracteres.';
}

if ($input['afinidad_grupo'] === '' || $input['afinidad_grupo'] < 1 || $input['afinidad_grupo'] > 10) {
    $errors['afinidad_grupo'] = 'El valor de afinidad debe estar entre 1 y 10.';
}

if ($input['confianza_grupo'] === '' || $input['confianza_grupo'] < 1 || $input['confianza_grupo'] > 10) {
    $errors['confianza_grupo'] = 'El valor de confianza debe estar entre 1 y 10.';
}

if ($input['experiencia_proyectos'] !== '' && $input['experiencia_proyectos'] < 0) {
    $errors['experiencia_proyectos'] = 'Los años de experiencia no pueden ser negativos.';
}

if ($input['hora_inicio'] && $input['hora_fin'] && $input['hora_inicio'] >= $input['hora_fin']) {
    $errors['hora_fin'] = 'La hora de fin debe ser posterior a la de inicio.';
}

if (strlen($input['estrategia_manejo_estres']) > 200) {
    $errors['estrategia_manejo_estres'] = 'El texto sobre manejo del estrés no puede superar los 200 caracteres.';
}

if (strlen($input['comentarios']) > 300) {
    $errors['comentarios'] = 'Los comentarios no pueden superar los 300 caracteres.';
}

if ($input['tipo_colaboracion'] === '') {
    $errors['tipo_colaboracion'] = 'Debes seleccionar un tipo de colaboración.';
}

if ($input['rol_habitual'] === '') {
    $errors['rol_habitual'] = 'Selecciona tu rol habitual.';
}

if ($input['aprendizaje_preferido'] === '') {
    $errors['aprendizaje_preferido'] = 'Indica tu forma de aprendizaje.';
}

if ($input['comunicacion'] === '') {
    $errors['comunicacion'] = 'Selecciona tu tipo de comunicación preferida.';
}

if ($input['preferencia_espacio'] === '') {
    $errors['preferencia_espacio'] = 'Selecciona tu ambiente preferido.';
}

if ($input['so_preferido'] === '') {
    $errors['so_preferido'] = 'Selecciona tu sistema operativo preferido.';
}

if ($errors) {
    $old_field = $input;
    include __DIR__ . '/index.php';
    exit;
}
?>

<?php
$file = __DIR__ . '/data/sociograma.json';
$todo = load_json($file);
$registro = [
    'nombre' => $input['nombre'] ?? '',
    'grupo' => $input['grupo'] ?? '',
    'company_email' => $input['company_email'] ?? '',
    'edad' => $input['edad'] ?? '',
    'preferido_1' => $input['preferido_1'] ?? '',
    'evitar_1' => $input['evitar_1'] ?? '',
    'motivo_preferencia' => $input['motivo_preferencia'] ?? '',
    'afinidad_grupo' => $input['afinidad_grupo'] ?? '',
    'confianza_grupo' => $input['confianza_grupo'] ?? '',
    'tipo_colaboracion' => $input['tipo_colaboracion'] ?? '',
    'lenguaje_fuerte' => $input['lenguaje_fuerte'] ?? '',
    'experiencia_proyectos' => $input['experiencia_proyectos'] ?? '',
    'rol_habitual' => $input['rol_habitual'] ?? '',
    'aprendizaje_preferido' => $input['aprendizaje_preferido'] ?? '',
    'hora_inicio' => $input['hora_inicio'] ?? '',
    'hora_fin' => $input['hora_fin'] ?? '',
    'frecuencia_reuniones' => $input['frecuencia_reuniones'] ?? '',
    'comunicacion' => $input['comunicacion'] ?? '',
    'herramientas' => $input['herramientas'] ?? [],
    'gestion_tiempo' => $input['gestion_tiempo'] ?? '',
    'estres_proyecto' => $input['estres_proyecto'] ?? '',
    'preferencia_espacio' => $input['preferencia_espacio'] ?? '',
    'estrategia_manejo_estres' => $input['estrategia_manejo_estres'] ?? '',
    'dispositivo' => $input['dispositivo'] ?? '',
    'color_equipo' => $input['color_equipo'] ?? '',
    'so_preferido' => $input['so_preferido'] ?? '',
    'comentarios' => $input['comentarios'] ?? '',
    'fecha' => date('Y-m-d H:i:s')
];
$todo[] = $registro;
if (!save_json($file, $todo)) {
    http_response_code(500);
    echo 'Error guardando los datos. Inténtalo más tarde.';
    exit;
}

include __DIR__ . '/includes/header.php';
?>
<main>
    <div class="mensaje">
        <h2>Gracias, <?= htmlspecialchars($input['nombre']) ?>. <br>Tu respuesta se ha guardado correctamente.</h2>
        <p>Total de respuestas recogidas: <strong><?= count($todo) ?></strong></p>
        <a href="index.php" class="button">Volver al formulario</a>
        <p>También puedes ver todas las respuestas en JSON: <a href="api.php">api.php</a></p>
    </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>