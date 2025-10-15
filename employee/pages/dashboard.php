<?php
// Initialize shared system and enforce employee session via header guard
require_once __DIR__ . '/../../shared/init.php'; // Fixed path

// Set page title and active menu for header
$pageTitle = "Dashboard";
$currentPage = "dashboard";

// Load sample data instead of missing DB/models
$employee = [
	'first_name' => $_SESSION['user_name'] ?? 'Employee',
	'position' => $_SESSION['position'] ?? 'Employee'
];

$attendanceSummary = [
	'present_days' => 0,
	'daily_records' => []
];

$leaveBalance = [
	'sil' => 0,
];

$latestPayslip = null;
$notifications = [];

// Add CSS and JS files needed for this page
$pageCss = ['dashboard'];
$pageJs = ['dashboard'];

// Include header (fixed path)
include_once __DIR__ . '/../includes/header.php'; // Fixed path
?>

<div class="dashboard-container">
    <!-- Welcome message with current date -->
    <div class="welcome-section">
        <h2>Welcome, <?php echo htmlspecialchars($employee['first_name']); ?>!</h2>
        <p class="current-date"><?php echo date("l, F j, Y"); ?></p>
    </div>
    
    <!-- Quick statistics section -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon attendance-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h3>Attendance</h3>
                <p><?php echo $attendanceSummary['present_days']; ?> days present this month</p>
                <a href="../attendance/index.php" class="stat-link">View details</a>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon leave-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-content">
                <h3>Leave Balance</h3>
                <p>
                    SIL: <?php echo number_format($leaveBalance['sil'], 2); ?> days
                    <?php if (isset($leaveBalance['vl'])): ?>
                    <br>VL: <?php echo number_format($leaveBalance['vl'], 2); ?> days
                    <?php endif; ?>
                    <?php if (isset($leaveBalance['sl'])): ?>
                    <br>SL: <?php echo number_format($leaveBalance['sl'], 2); ?> days
                    <?php endif; ?>
                </p>
                <a href="../leave/index.php" class="stat-link">Manage leave</a>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon payslip-icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div class="stat-content">
                <h3>Latest Payslip</h3>
                <p>
                    <?php if ($latestPayslip): ?>
                        Period: <?php echo formatPayPeriod($latestPayslip['pay_period_start'], $latestPayslip['pay_period_end']); ?>
                    <?php else: ?>
                        No recent payslips
                    <?php endif; ?>
                </p>
                <a href="../payslips/index.php" class="stat-link">View payslips</a>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon profile-icon">
                <i class="fas fa-user"></i>
            </div>
            <div class="stat-content">
                <h3>My Profile</h3>
                <p><?php echo $employee['position']; ?></p>
                <a href="../profile/index.php" class="stat-link">View profile</a>
            </div>
        </div>
    </div>
    
    <!-- Recent activity and notifications -->
    <div class="dashboard-bottom-section">
        <!-- Attendance calendar -->
        <div class="dashboard-section attendance-calendar">
            <h3>Attendance This Month</h3>
            <div class="month-calendar" id="attendanceCalendar">
                <!-- Calendar will be filled with JavaScript -->
                <div class="loading-spinner">Loading...</div>
            </div>
        </div>
        
        <!-- Notifications and alerts -->
        <div class="dashboard-section notifications">
            <h3>Notifications</h3>
            <?php if (empty($notifications)): ?>
                <div class="no-notifications">
                    <i class="fas fa-bell-slash"></i>
                    <p>No new notifications</p>
                </div>
            <?php else: ?>
                <ul class="notification-list">
                    <?php foreach ($notifications as $notification): ?>
                        <li class="notification-item <?php echo $notification['read'] ? '' : 'unread'; ?>">
                            <div class="notification-icon">
                                <i class="fas <?php echo getNotificationIcon($notification['type']); ?>"></i>
                            </div>
                            <div class="notification-content">
                                <p class="notification-text"><?php echo htmlspecialchars($notification['message']); ?></p>
                                <span class="notification-time"><?php echo formatTimeAgo($notification['created_at']); ?></span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="view-all">
                    <a href="../notifications.php">View all notifications</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Quick links section -->
    <div class="quick-links">
        <h3>Quick Links</h3>
        <div class="links-container">
            <a href="../attendance/corrections.php" class="quick-link">
                <i class="fas fa-edit"></i>
                <span>Time Correction</span>
            </a>
            <a href="../leave/apply.php" class="quick-link">
                <i class="fas fa-calendar-plus"></i>
                <span>Apply for Leave</span>
            </a>
            <a href="../attendance/overtime.php" class="quick-link">
                <i class="fas fa-user-clock"></i>
                <span>File Overtime</span>
            </a>
            <a href="../documents/index.php" class="quick-link">
                <i class="fas fa-folder-open"></i>
                <span>Documents</span>
            </a>
            <a href="../performance/index.php" class="quick-link">
                <i class="fas fa-chart-line"></i>
                <span>Performance</span>
            </a>
            <a href="../payslips/view.php" class="quick-link">
                <i class="fas fa-receipt"></i>
                <span>Latest Payslip</span>
            </a>
        </div>
    </div>
</div>

<script>
    // Initialize attendance calendar when document is loaded
    document.addEventListener('DOMContentLoaded', function() {
        initAttendanceCalendar(<?php echo json_encode($attendanceSummary['daily_records']); ?>);
    });
</script>

<?php
/**
 * Helper function to format pay period dates
 *
 * @param string $startDate Start date in Y-m-d format
 * @param string $endDate End date in Y-m-d format
 * @return string Formatted date range
 */
function formatPayPeriod($startDate, $endDate) {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    
    return $start->format('M d') . ' - ' . $end->format('M d, Y');
}

/**
 * Helper function to get appropriate icon for notification type
 *
 * @param string $type Notification type
 * @return string FontAwesome icon class
 */
function getNotificationIcon($type) {
    $icons = [
        'leave' => 'fa-calendar-alt',
        'attendance' => 'fa-clock',
        'payroll' => 'fa-money-bill-alt',
        'document' => 'fa-file-alt',
        'system' => 'fa-info-circle',
        'performance' => 'fa-chart-line'
    ];
    
    return isset($icons[$type]) ? $icons[$type] : 'fa-bell';
}

/**
 * Helper function to format time ago
 *
 * @param string $datetime Datetime in Y-m-d H:i:s format
 * @return string Human readable time difference
 */
function formatTimeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'Just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return date('M j, Y', $time);
    }
}

// Include footer (fixed path)
include_once __DIR__ . '/../includes/footer.php';
?>