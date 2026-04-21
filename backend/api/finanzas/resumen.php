<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/helpers.php';

allowMethods(['GET']);

$totals = $pdo->query(
    'SELECT
        COALESCE(SUM(CASE WHEN tipo = "ingreso" THEN monto ELSE 0 END), 0) AS ingresos,
        COALESCE(SUM(CASE WHEN tipo = "egreso" THEN monto ELSE 0 END), 0) AS egresos
     FROM movimientos_financieros'
)->fetch();

$movements = $pdo->query(
    'SELECT
        mf.id,
        mf.tipo,
        mf.descripcion,
        mf.monto,
        mf.fecha_movimiento,
        j.nombre AS jugador
     FROM movimientos_financieros mf
     LEFT JOIN jugadores j ON j.id = mf.jugador_id
     ORDER BY mf.fecha_movimiento DESC, mf.id DESC
     LIMIT 10'
)->fetchAll();

$ingresos = (float) ($totals['ingresos'] ?? 0);
$egresos = (float) ($totals['egresos'] ?? 0);

sendJson([
    'ok' => true,
    'data' => [
        'ingresos' => $ingresos,
        'egresos' => $egresos,
        'balance' => $ingresos - $egresos,
        'movimientos' => $movements,
    ],
]);
