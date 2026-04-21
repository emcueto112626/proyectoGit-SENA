<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/auth.php';

allowMethods(['POST']);
requireAdminSession();

$input = getJsonInput();
$id = (int) ($input['id'] ?? 0);
$nombre = trim((string) ($input['nombre'] ?? ''));
$edad = (int) ($input['edad'] ?? 0);
$categoriaSlug = trim((string) ($input['categoria'] ?? ''));
$nombreTutor = trim((string) ($input['nombre_padre'] ?? ''));
$telefonoTutor = trim((string) ($input['telefono_padre'] ?? ''));

if ($id <= 0 || $nombre === '' || $edad <= 0 || $categoriaSlug === '' || $nombreTutor === '' || $telefonoTutor === '') {
    sendJson([
        'ok' => false,
        'message' => 'Todos los datos son obligatorios para actualizar.',
    ], 422);
}

$playerQuery = $pdo->prepare('SELECT id FROM jugadores WHERE id = :id LIMIT 1');
$playerQuery->execute(['id' => $id]);
if (!$playerQuery->fetch()) {
    sendJson([
        'ok' => false,
        'message' => 'La inscripcion no existe.',
    ], 404);
}

$categoryQuery = $pdo->prepare(
    'SELECT id, nombre, edad_minima, edad_maxima
     FROM categorias
     WHERE slug = :slug
     LIMIT 1'
);
$categoryQuery->execute(['slug' => $categoriaSlug]);
$categoria = $categoryQuery->fetch();

if (!$categoria) {
    sendJson([
        'ok' => false,
        'message' => 'La categoria seleccionada no existe.',
    ], 404);
}

if ($edad < (int) $categoria['edad_minima'] || $edad > (int) $categoria['edad_maxima']) {
    sendJson([
        'ok' => false,
        'message' => 'La edad no corresponde a la categoria seleccionada.',
    ], 422);
}

$telefonoTutor = preg_replace('/\s+/', '', $telefonoTutor) ?? '';

$update = $pdo->prepare(
    'UPDATE jugadores
     SET categoria_id = :categoria_id,
         nombre = :nombre,
         edad = :edad,
         nombre_tutor = :nombre_tutor,
         telefono_tutor = :telefono_tutor
     WHERE id = :id'
);
$update->execute([
    'categoria_id' => $categoria['id'],
    'nombre' => $nombre,
    'edad' => $edad,
    'nombre_tutor' => $nombreTutor,
    'telefono_tutor' => $telefonoTutor,
    'id' => $id,
]);

sendJson([
    'ok' => true,
    'message' => 'Inscripcion actualizada correctamente.',
]);
