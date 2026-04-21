<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/auth.php';

allowMethods(['GET']);
$admin = requireAdminSession();

sendJson([
    'ok' => true,
    'data' => $admin,
]);
