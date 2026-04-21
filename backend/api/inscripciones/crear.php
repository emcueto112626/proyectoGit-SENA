<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/helpers.php';

allowMethods(['POST']);

$input = getJsonInput();

$nombre = trim((string) ($input['nombre'] ?? ''));
$edad = (int) ($input['edad'] ?? 0);
$categoriaSlug = trim((string) ($input['categoria'] ?? ''));
$nombreTutor = trim((string) ($input['nombre_padre'] ?? ''));
$telefonoTutor = trim((string) ($input['telefono_padre'] ?? ''));

if ($nombre === '' || $edad <= 0 || $categoriaSlug === '' || $nombreTutor === '' || $telefonoTutor === '') {
    sendJson([
        'ok' => false,
        'message' => 'Todos los campos del formulario son obligatorios.',
    ], 422);
}

$categoryQuery = $pdo->prepare(
    'SELECT id, nombre, edad_minima, edad_maxima, costo_mensual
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

try {
    $pdo->beginTransaction();

    $insertPlayer = $pdo->prepare(
        'INSERT INTO jugadores (categoria_id, nombre, edad, nombre_tutor, telefono_tutor)
         VALUES (:categoria_id, :nombre, :edad, :nombre_tutor, :telefono_tutor)'
    );
    $insertPlayer->execute([
        'categoria_id' => $categoria['id'],
        'nombre' => $nombre,
        'edad' => $edad,
        'nombre_tutor' => $nombreTutor,
        'telefono_tutor' => $telefonoTutor,
    ]);

    $jugadorId = (int) $pdo->lastInsertId();

    $insertPayment = $pdo->prepare(
        'INSERT INTO movimientos_financieros (jugador_id, tipo, descripcion, monto)
         VALUES (:jugador_id, :tipo, :descripcion, :monto)'
    );
    $insertPayment->execute([
        'jugador_id' => $jugadorId,
        'tipo' => 'ingreso',
        'descripcion' => 'Matricula inicial del jugador',
        'monto' => $categoria['costo_mensual'],
    ]);

    $pdo->commit();
} catch (Throwable $throwable) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    sendJson([
        'ok' => false,
        'message' => 'No fue posible guardar la inscripcion.',
        'error' => $throwable->getMessage(),
    ], 500);
}

sendJson([
    'ok' => true,
    'message' => 'Inscripcion registrada correctamente.',
    'data' => [
        'jugador_id' => $jugadorId,
        'categoria' => $categoria['nombre'],
    ],
], 201);
