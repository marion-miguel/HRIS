<?php
require_once __DIR__ . '/shared/init.php';

if (is_logged_in()) {
    redirect(BASE_URL . 'admin/pages/dashboard.php');
} else {
    redirect(BASE_URL . 'login.php');
}
?>

