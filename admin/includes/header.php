<?php
/**
 * Header template for admin pages
 * 
 * This file contains the header section of the admin interface including
 * meta tags, CSS loading, and the top navigation bar.
 * 
 * @package HRIS
 * @subpackage Admin
 */

// Initialize the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize shared system (config, helpers, session)
require_once __DIR__ . '/../../shared/init.php';

$pageTitle = $pageTitle ?? 'Admin Dashboard';
$pageCss = $pageCss ?? [];
$pageJs = $pageJs ?? [];
$currentPage = $currentPage ?? 'dashboard';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' - ' . APP_NAME : APP_NAME; ?></title>
    <!-- Fixed CSS paths -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/assets/css/dashboard.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/assets/css/tables.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/assets/css/forms.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/assets/css/payroll.css">
    <!-- Page-specific CSS -->
    <?php
    if (!empty($pageCss) && is_array($pageCss)) {
        foreach ($pageCss as $css) {
            $css = preg_replace('/[^a-z0-9\-_]/i','', $css);
            echo '<link rel="stylesheet" href="' . BASE_URL . 'admin/assets/css/' . $css . '.css">' . "\n";
        }
    }
    ?>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <?php include_once __DIR__ . '/sidebar.php'; // Sidebar navigation ?>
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