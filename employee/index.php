<?php
// Employee entry point: ensure system is initialized then redirect to dashboard
require_once __DIR__ . '/../shared/init.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'employee') {
    header('Location: ' . (defined('BASE_URL') ? BASE_URL : '/') . 'login.php');
    exit;
}

header('Location: ' . (defined('BASE_URL') ? BASE_URL : '/') . 'employee/pages/dashboard.php');
exit;
?>

<?php
// Minimal index to verify header/footer and links
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/../shared/init.php';
require_once 'includes/functions.php';
$pageTitle = 'Employee Home';
$pageCss = ['dashboard'];
$pageJs = ['forms'];

include_once 'includes/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header"><h2>Welcome to HRIS Employee</h2></div>
        <div class="card-body">
            <?php displayFlashMessages(); ?>
            <p>Use the menu links or open pages directly. Example quick links:</p>
            <ul>
                <li><a href="<?php echo BASE_URL; ?>pages/profile/index.php">My Profile</a></li>
                <li><a href="<?php echo BASE_URL; ?>pages/leave/index.php">Leave Dashboard</a></li>
                <li><a href="<?php echo BASE_URL; ?>pages/payslips/index.php">Payslips</a></li>
                <li><a href="<?php echo BASE_URL; ?>pages/documents/index.php">Documents</a></li>
            </ul>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>