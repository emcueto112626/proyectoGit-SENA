<?php
declare(strict_types=1);

function startSessionIfNeeded(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function requireAdminSession(): array
{
    startSessionIfNeeded();

    $admin = $_SESSION['admin'] ?? null;
    if (!is_array($admin)) {
        sendJson([
            'ok' => false,
            'message' => 'Debes iniciar sesion como administrador.',
        ], 401);
    }

    return $admin;
}
