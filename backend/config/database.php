<?php
declare(strict_types=1);

$host = '127.0.0.1';
$dbName = 'escuela_futbol_rsm';
$username = 'root';
$password = '';

header('Content-Type: application/json; charset=UTF-8');

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbName};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $exception) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'No se pudo conectar con la base de datos.',
        'error' => $exception->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
