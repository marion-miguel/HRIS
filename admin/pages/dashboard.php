<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: ../../login.php');
    exit;
}
$pageTitle = 'Admin Dashboard';
$currentPage = 'dashboard';
$pageCss = ['dashboard'];
$pageJs = ['main'];
include_once '../../includes/header.php';
?>
<div class="dashboard-header">
    <h1 class="dashboard-title">Welcome, <?php echo $_SESSION['admin_name']; ?></h1>
    <p class="dashboard-subtitle">This is your admin dashboard. Start working on details!</p>
</div>
<div class="dashboard-grid">
    <!-- Add dashboard widgets here -->
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-icon primary"><i class="fa fa-users"></i></span>
            <span class="stat-change positive">+5%</span>
        </div>
        <div class="stat-body">
            <h3>Employees</h3>
            <p>Manage employee records</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-icon info"><i class="fa fa-clock"></i></span>
            <span class="stat-change neutral">0%</span>
        </div>
        <div class="stat-body">
            <h3>Attendance</h3>
            <p>View daily attendance</p>
        </div>
    </div>
</div>
<?php include_once '../../includes/footer.php'; ?>