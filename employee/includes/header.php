<?php
/**
 * Employee Portal - Header Template
 * 
 * This file contains the header structure for the employee portal including
 * the HTML head, navigation sidebar, and main content wrapper.
 * 
 * @package HRIS
 * @subpackage Employee
 */

// Initialize shared system (config, helpers, session)
require_once __DIR__ . '/../../shared/init.php';

// Check if user is logged in, redirect to login if not
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'employee') {
    header('Location: ' . (defined('BASE_URL') ? BASE_URL : '/') . 'login.php');
    exit();
}

// Set default page title and CSS/JS includes
$pageTitle = $pageTitle ?? 'Dashboard';
$pageCss = $pageCss ?? [];
$pageJs = $pageJs ?? [];
$bodyClass = $bodyClass ?? '';
$currentPage = $currentPage ?? 'dashboard';

// Get notification count (placeholder - would normally come from a database query)
$notificationCount = $notificationCount ?? 0;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' - ' . APP_NAME : APP_NAME; ?></title>
    <!-- Fixed CSS paths -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>employee/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>employee/assets/css/dashboard.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>employee/assets/css/tables.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>employee/assets/css/forms.css">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <?php include_once __DIR__ . '/sidebar.php'; // Fixed path to sidebar ?>
        <div class="main-content">
            <header class="top-header">
                <div class="header-left">
                    <button id="menu-toggle" class="menu-toggle"><i class="fa fa-bars"></i></button>
                    <h1 class="page-title"><?php echo e($pageTitle); ?></h1>
                </div>
                <div class="header-right">
                    <!-- Add user dropdown, notifications, etc. here -->
                </div>
            </header>
            <div class="content-wrapper">
            <!-- Page content starts here -->