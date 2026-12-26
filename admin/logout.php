<?php
/**
 * Logout Admin Tutu Bakes.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
}

admin_logout();
redirect_to('admin/login.php');
