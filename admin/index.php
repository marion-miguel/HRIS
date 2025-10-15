<?php
// Prevent direct access unless included via the system
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

// Admin entry point: ensure system is initialized then redirect to dashboard
require_once __DIR__ . '/../shared/init.php';

// Redirect to admin dashboard
header('Location: ' . BASE_URL . 'admin/pages/dashboard.php');
exit;
?>


