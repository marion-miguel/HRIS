<?php
// Admin Sidebar Navigation
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <img src="<?php echo BASE_URL; ?>admin/assets/images/logo.png" alt="HRIS Admin">
            <span class="logo-text">HRIS Admin</span>
        </div>
        <button id="menu-toggle" class="menu-toggle"><i class="fa fa-bars"></i></button>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar">
            <!-- Optionally show user avatar -->
            <i class="fa fa-user"></i>
        </div>
        <div class="user-info">
            <span class="user-name"><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
            <span class="user-role">Administrator</span>
        </div>
    </div>
    <ul class="sidebar-menu">
        <li class="<?php echo ($currentPage === 'dashboard') ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>admin/pages/dashboard.php">
                <i class="fa fa-gauge"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="<?php echo ($currentPage === 'employees') ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>admin/pages/employees/index.php">
                <i class="fa fa-users"></i>
                <span>Employees</span>
            </a>
        </li>
        <li class="<?php echo ($currentPage === 'attendance') ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>admin/pages/attendance/index.php">
                <i class="fa fa-clock"></i>
                <span>Attendance</span>
            </a>
        </li>
        <li class="<?php echo ($currentPage === 'payroll') ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>admin/pages/payroll/index.php">
                <i class="fa fa-file-invoice-dollar"></i>
                <span>Payslips</span>
            </a>
        </li>
        <li class="<?php echo ($currentPage === 'documents') ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>admin/pages/documents/index.php">
                <i class="fa fa-folder"></i>
                <span>Documents</span>
            </a>
        </li>
        <li class="<?php echo ($currentPage === 'settings') ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>admin/pages/settings/index.php">
                <i class="fa fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
    </ul>
</aside>


