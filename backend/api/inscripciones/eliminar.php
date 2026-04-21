<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/auth.php';

allowMethods(['POST']);
requireAdminSession();

$input = getJsonInput();
$id = (int) ($input['id'] ?? 0);

if ($id <= 0) {
    sendJson([
        'ok' => false,
        'message' => 'El id de la inscripcion es obligatorio.',
    ], 422);
}

$deletePayments = $pdo->prepare('DELETE FROM movimientos_financieros WHERE jugador_id = :id');
$deletePayments->execute(['id' => $id]);

$deletePlayer = $pdo->prepare('DELETE FROM jugadores WHERE id = :id');
$deletePlayer->execute(['id' => $id]);

if ($deletePlayer->rowCount() === 0) {
    sendJson([
        'ok' => false,
        'message' => 'La inscripcion no existe o ya fue eliminada.',
    ], 404);
}

sendJson([
    'ok' => true,
    'message' => 'Inscripcion eliminada correctamente.',
]);
