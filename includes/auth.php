<?php
/**
 * Autentikasi session admin Tutu Bakes.
 */

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

function admin_user(): ?array
{
    $user = $_SESSION[ADMIN_SESSION_KEY] ?? null;
    return is_array($user) && isset($user['id'], $user['username']) ? $user : null;
}

function is_admin_logged_in(): bool
{
    return admin_user() !== null;
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        redirect_to('admin/login.php');
    }
}

function admin_login(array $adminRow): void
{
    session_regenerate_id(true);
    $_SESSION[ADMIN_SESSION_KEY] = [
        'id'       => (int) $adminRow['id'],
        'username' => (string) $adminRow['username'],
        'name'     => (string) $adminRow['name'],
    ];
}

function admin_logout(): void
{
    unset($_SESSION[ADMIN_SESSION_KEY]);
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}
