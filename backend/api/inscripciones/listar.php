<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/auth.php';

allowMethods(['GET']);
requireAdminSession();

$rows = $pdo->query(
    'SELECT
        j.id,
        j.nombre,
        j.edad,
        j.nombre_tutor,
        j.telefono_tutor,
        j.fecha_inscripcion,
        c.id AS categoria_id,
        c.nombre AS categoria,
        c.slug AS categoria_slug
     FROM jugadores j
     INNER JOIN categorias c ON c.id = j.categoria_id
     ORDER BY j.fecha_inscripcion DESC, j.id DESC'
)->fetchAll();

sendJson([
    'ok' => true,
    'data' => $rows,
]);
