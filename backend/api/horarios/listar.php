<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/helpers.php';

allowMethods(['GET']);

$rows = $pdo->query(
    'SELECT
        h.id,
        h.dia,
        h.hora_inicio,
        h.hora_fin,
        h.campo,
        c.nombre AS categoria
     FROM horarios h
     INNER JOIN categorias c ON c.id = h.categoria_id
     ORDER BY FIELD(h.dia, "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado"), h.hora_inicio'
)->fetchAll();

sendJson([
    'ok' => true,
    'data' => $rows,
]);
