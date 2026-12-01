<?php
require_once __DIR__ . '/db.php';

function requireAdminLogin(string $loginPath = 'login.php'): void
{
    if (empty($_SESSION['admin_logged_in']) || ($_SESSION['admin_role'] ?? '') !== 'admin') {
        header('Location: ' . $loginPath);
        exit;
    }
}