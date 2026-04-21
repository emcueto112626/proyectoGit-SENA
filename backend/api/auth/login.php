<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/auth.php';

allowMethods(['POST']);
startSessionIfNeeded();

$input = getJsonInput();
$correo = trim((string) ($input['correo'] ?? ''));
$contrasena = (string) ($input['contrasena'] ?? '');

if ($correo === '' || $contrasena === '') {
    sendJson([
        'ok' => false,
        'message' => 'Correo y contrasena son obligatorios.',
    ], 422);
}

$query = $pdo->prepare(
    'SELECT id, nombre, correo, contrasena_hash
     FROM administradores
     WHERE correo = :correo
     LIMIT 1'
);
$query->execute(['correo' => $correo]);
$admin = $query->fetch();

if (!$admin || !password_verify($contrasena, $admin['contrasena_hash'])) {
    sendJson([
        'ok' => false,
        'message' => 'Credenciales invalidas.',
    ], 401);
}

$_SESSION['admin'] = [
    'id' => (int) $admin['id'],
    'nombre' => $admin['nombre'],
    'correo' => $admin['correo'],
];

sendJson([
    'ok' => true,
    'message' => 'Sesion iniciada correctamente.',
    'data' => $_SESSION['admin'],
]);
