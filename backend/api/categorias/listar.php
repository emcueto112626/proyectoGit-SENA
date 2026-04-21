<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/helpers.php';

allowMethods(['GET']);

$categories = $pdo->query(
    'SELECT
        c.id,
        c.nombre,
        c.slug,
        c.edad_minima,
        c.edad_maxima,
        COUNT(j.id) AS total_jugadores
     FROM categorias c
     LEFT JOIN jugadores j ON j.categoria_id = c.id
     GROUP BY c.id, c.nombre, c.slug, c.edad_minima, c.edad_maxima
     ORDER BY c.edad_minima ASC'
)->fetchAll();

$playersByCategoryQuery = $pdo->query(
    'SELECT
        c.slug,
        j.nombre,
        j.edad,
        j.fecha_inscripcion
     FROM jugadores j
     INNER JOIN categorias c ON c.id = j.categoria_id
     ORDER BY c.edad_minima ASC, j.nombre ASC'
);

$playersByCategory = [];
foreach ($playersByCategoryQuery as $row) {
    $playersByCategory[$row['slug']][] = [
        'nombre' => $row['nombre'],
        'edad' => (int) $row['edad'],
        'fecha_inscripcion' => $row['fecha_inscripcion'],
    ];
}

$response = [];
foreach ($categories as $category) {
    $response[] = [
        'id' => (int) $category['id'],
        'nombre' => $category['nombre'],
        'slug' => $category['slug'],
        'edad_minima' => (int) $category['edad_minima'],
        'edad_maxima' => (int) $category['edad_maxima'],
        'total_jugadores' => (int) $category['total_jugadores'],
        'jugadores' => $playersByCategory[$category['slug']] ?? [],
    ];
}

sendJson([
    'ok' => true,
    'data' => $response,
]);
