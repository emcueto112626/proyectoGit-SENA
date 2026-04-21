<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/auth.php';

allowMethods(['POST']);
requireAdminSession();

$input = getJsonInput();
$tipo = trim((string) ($input['tipo'] ?? ''));
$descripcion = trim((string) ($input['descripcion'] ?? ''));
$monto = (float) ($input['monto'] ?? 0);
$jugadorId = isset($input['jugador_id']) && $input['jugador_id'] !== '' ? (int) $input['jugador_id'] : null;

if (!in_array($tipo, ['ingreso', 'egreso'], true)) {
    sendJson([
        'ok' => false,
        'message' => 'El tipo de movimiento no es valido.',
    ], 422);
}

if ($descripcion === '' || $monto <= 0) {
    sendJson([
        'ok' => false,
        'message' => 'La descripcion y el monto son obligatorios.',
    ], 422);
}

if ($tipo === 'ingreso' && $jugadorId === null) {
    sendJson([
        'ok' => false,
        'message' => 'Debes seleccionar un jugador para registrar la mensualidad.',
    ], 422);
}

if ($tipo === 'egreso') {
    $jugadorId = null;
}

if ($jugadorId !== null) {
    $playerQuery = $pdo->prepare('SELECT id FROM jugadores WHERE id = :id LIMIT 1');
    $playerQuery->execute(['id' => $jugadorId]);
    if (!$playerQuery->fetch()) {
        sendJson([
            'ok' => false,
            'message' => 'El jugador seleccionado no existe.',
        ], 404);
    }
}

$insert = $pdo->prepare(
    'INSERT INTO movimientos_financieros (jugador_id, tipo, descripcion, monto)
     VALUES (:jugador_id, :tipo, :descripcion, :monto)'
);
$insert->bindValue(':jugador_id', $jugadorId, $jugadorId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
$insert->bindValue(':tipo', $tipo);
$insert->bindValue(':descripcion', $descripcion);
$insert->bindValue(':monto', $monto);
$insert->execute();

sendJson([
    'ok' => true,
    'message' => 'Movimiento financiero registrado correctamente.',
]);
