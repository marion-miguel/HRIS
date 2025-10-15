<?php
/**
 * Employee Portal Sidebar Component
 * HRIS System - Employee Self-Service Portal
 * 
 * This sidebar provides navigation for employees to access their personal
 * information, attendance, leave management, payslips, and other self-service features.
 * 
 * Features:
 * - Collapsible sidebar with smooth animations
 * - Active page highlighting
 * - User profile display with avatar
 * - Mobile-responsive design
 * - Clean menu organization by functionality
 */

// Get current page for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$current_folder = basename(dirname($_SERVER['PHP_SELF']));

// Define base URL for employee portal (relative path)
$base_url = '';
if ($current_folder !== 'employee') {
    $base_url = '../';
}

// Mock user session data - replace with actual session management
if (!isset($_SESSION)) {
    session_start();
}

// Default employee data if session not set (for demo purposes)
if (!isset($_SESSION['employee_name'])) {
    $_SESSION['employee_name'] = 'Juan Dela Cruz';
    $_SESSION['employee_id'] = '200001';
    $_SESSION['employee_position'] = 'Sales Agent';
    $_SESSION['employee_site'] = 'AMC Nueva Ecija';
    $_SESSION['employee_avatar'] = null;
}

// Get user initials for avatar placeholder
$name_parts = explode(' ', $_SESSION['employee_name']);
$initials = substr($name_parts[0], 0, 1);
if (count($name_parts) > 1) {
    $initials .= substr(end($name_parts), 0, 1);
}
?>

<div class="sidebar" id="employee-sidebar">
    <!-- Sidebar Header with Logo and Toggle -->
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <img src="<?php echo $base_url; ?>assets/images/logo.png" alt="HRIS Logo" class="logo-img">
            <div class="logo-text">
                <span class="logo-main">HRIS</span>
                <span class="logo-sub">Employee Portal</span>
            </div>
        </div>
        <button class="sidebar-toggle" id="sidebar-toggle" type="button" aria-label="Toggle Sidebar">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Employee Profile Section -->
    <div class="sidebar-employee">
        <div class="employee-avatar">
            <?php if (isset($_SESSION['employee_avatar']) && !empty($_SESSION['employee_avatar'])): ?>
                <img src="<?php echo $_SESSION['employee_avatar']; ?>" alt="Employee Avatar">
            <?php else: ?>
                <div class="avatar-placeholder">
                    <?php echo strtoupper($initials); ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="employee-info">
            <div class="employee-name"><?php echo htmlspecialchars($_SESSION['employee_name']); ?></div>
            <div class="employee-id">ID: <?php echo htmlspecialchars($_SESSION['employee_id']); ?></div>
            <div class="employee-position"><?php echo htmlspecialchars($_SESSION['employee_position']); ?></div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <ul class="nav-menu">
            <!-- Dashboard -->
            <li class="nav-item <?php echo ($current_page == 'index' || $current_page == 'dashboard') ? 'active' : ''; ?>">
                <a href="<?php echo $base_url; ?>index.php" class="nav-link">
                    <i class="fas fa-tachometer-alt nav-icon"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <!-- My Profile Section -->
            <li class="nav-item <?php echo ($current_folder == 'profile') ? 'active' : ''; ?>">
                <a href="<?php echo $base_url; ?>pages/profile/index.php" class="nav-link">
                    <i class="fas fa-user nav-icon"></i>
                    <span class="nav-text">My Profile</span>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/profile/index.php" class="nav-sublink">
                            <span class="nav-subtext">Edit Profile</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Time & Attendance Section -->
            <li class="nav-item <?php echo ($current_folder == 'attendance') ? 'active' : ''; ?>">
                <a href="<?php echo $base_url; ?>pages/attendance/index.php" class="nav-link">
                    <i class="fas fa-clock nav-icon"></i>
                    <span class="nav-text">Attendance</span>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/attendance/dtr.php" class="nav-sublink">
                            <span class="nav-subtext">Daily Time Record</span>
                        </a>
                    </li>
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/attendance/corrections.php" class="nav-sublink">
                            <span class="nav-subtext">Time Corrections</span>
                        </a>
                    </li>
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/attendance/overtime.php" class="nav-sublink">
                            <span class="nav-subtext">Overtime Filing</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Leave Management Section -->
            <li class="nav-item <?php echo ($current_folder == 'leave') ? 'active' : ''; ?>">
                <a href="<?php echo $base_url; ?>pages/leave/index.php" class="nav-link">
                    <i class="fas fa-calendar-alt nav-icon"></i>
                    <span class="nav-text">Leave Management</span>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/leave/apply.php" class="nav-sublink">
                            <span class="nav-subtext">Apply for Leave</span>
                        </a>
                    </li>
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/leave/balance.php" class="nav-sublink">
                            <span class="nav-subtext">Leave Credits</span>
                        </a>
                    </li>
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/leave/history.php" class="nav-sublink">
                            <span class="nav-subtext">Leave History</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Payslips Section -->
            <li class="nav-item <?php echo ($current_folder == 'payslips') ? 'active' : ''; ?>">
                <a href="<?php echo $base_url; ?>pages/payslips/index.php" class="nav-link">
                    <i class="fas fa-file-invoice-dollar nav-icon"></i>
                    <span class="nav-text">Payslips</span>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/payslips/view.php" class="nav-sublink">
                            <span class="nav-subtext">View Payslips</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Performance Section -->
            <li class="nav-item <?php echo ($current_folder == 'performance') ? 'active' : ''; ?>">
                <a href="<?php echo $base_url; ?>pages/performance/index.php" class="nav-link">
                    <i class="fas fa-chart-line nav-icon"></i>
                    <span class="nav-text">Performance</span>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/performance/review.php" class="nav-sublink">
                            <span class="nav-subtext">Performance Review</span>
                        </a>
                    </li>
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/performance/goals.php" class="nav-sublink">
                            <span class="nav-subtext">Goals & KPIs</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Documents Section -->
            <li class="nav-item <?php echo ($current_folder == 'documents') ? 'active' : ''; ?>">
                <a href="<?php echo $base_url; ?>pages/documents/index.php" class="nav-link">
                    <i class="fas fa-folder-open nav-icon"></i>
                    <span class="nav-text">My Documents</span>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/documents/view.php" class="nav-sublink">
                            <span class="nav-subtext">View Documents</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Resignation Section -->
            <li class="nav-item <?php echo ($current_folder == 'resignation') ? 'active' : ''; ?>">
                <a href="<?php echo $base_url; ?>pages/resignation/index.php" class="nav-link">
                    <i class="fas fa-sign-out-alt nav-icon"></i>
                    <span class="nav-text">Resignation</span>
                </a>
                <ul class="nav-submenu">
                    <li class="nav-subitem">
                        <a href="<?php echo $base_url; ?>pages/resignation/status.php" class="nav-sublink">
                            <span class="nav-subtext">Resignation Status</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- System Links -->
            <li class="nav-divider">
                <span class="divider-text">System</span>
            </li>

            <li class="nav-item">
                <a href="<?php echo $base_url; ?>pages/help/index.php" class="nav-link">
                    <i class="fas fa-question-circle nav-icon"></i>
                    <span class="nav-text">Help & Support</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?php echo $base_url; ?>logout.php" class="nav-link logout-link">
                    <i class="fas fa-power-off nav-icon"></i>
                    <span class="nav-text">Logout</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="system-info">
            <small class="version-text">HRIS v1.0.0</small>
            <small class="site-text"><?php echo htmlspecialchars($_SESSION['employee_site']); ?></small>
        </div>
    </div>
</div>

<!-- Sidebar Overlay for Mobile -->
<div class="sidebar-overlay" id="sidebar-overlay"></div>

<style>
/* Employee Portal Sidebar Styles */
:root {
    --primary-color: #2563eb;
    --primary-dark: #1e40af;
    --secondary-color: #64748b;
    --accent-color: #f59e0b;
    --success-color: #059669;
    --danger-color: #dc2626;
    --warning-color: #d97706;
    --light-gray: #f8fafc;
    --border-color: #e2e8f0;
    --text-color: #1e293b;
    --text-muted: #64748b;
    --sidebar-width: 280px;
    --sidebar-collapsed-width: 70px;
    --transition-speed: 0.3s;
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: var(--sidebar-width);
    height: 100vh;
    background-color: #ffffff;
    border-right: 1px solid var(--border-color);
    box-shadow: var(--shadow-md);
    display: flex;
    flex-direction: column;
    transition: all var(--transition-speed) ease;
    z-index: 1000;
    overflow: hidden;
}

.sidebar.collapsed {
    width: var(--sidebar-collapsed-width);
}

/* Sidebar Header */
.sidebar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border-color);
    min-height: 70px;
}

.sidebar-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.logo-img {
    width: 32px;
    height: 32px;
    flex-shrink: 0;
}

.logo-text {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.logo-main {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--primary-color);
}

.logo-sub {
    font-size: 0.75rem;
    color: var(--text-muted);
    font-weight: 500;
}

.sidebar.collapsed .logo-text {
    display: none;
}

.sidebar-toggle {
    background: none;
    border: none;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 0.375rem;
    color: var(--text-muted);
    transition: all 0.2s ease;
}

.sidebar-toggle:hover {
    background-color: var(--light-gray);
    color: var(--text-color);
}

/* Employee Profile Section */
.sidebar-employee {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1.25rem;
    border-bottom: 1px solid var(--border-color);
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
}

.employee-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: var(--shadow-sm);
}

.employee-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1.125rem;
}

.employee-info {
    flex: 1;
    min-width: 0;
}

.employee-name {
    font-weight: 600;
    color: var(--text-color);
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.employee-id {
    font-size: 0.75rem;
    color: var(--text-muted);
    margin-bottom: 0.125rem;
}

.employee-position {
    font-size: 0.75rem;
    color: var(--primary-color);
    font-weight: 500;
}

.sidebar.collapsed .employee-info {
    display: none;
}

/* Navigation */
.sidebar-nav {
    flex: 1;
    overflow-y: auto;
    padding: 1rem 0;
}

.nav-menu {
    list-style: none;
    margin: 0;
    padding: 0;
}

.nav-item {
    margin-bottom: 0.25rem;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1.25rem;
    color: var(--text-muted);
    text-decoration: none;
    transition: all 0.2s ease;
    font-size: 0.875rem;
    font-weight: 500;
}

.nav-link:hover {
    background-color: var(--light-gray);
    color: var(--text-color);
}

.nav-item.active > .nav-link {
    background-color: rgba(37, 99, 235, 0.1);
    color: var(--primary-color);
    border-right: 3px solid var(--primary-color);
}

.nav-icon {
    width: 20px;
    text-align: center;
    flex-shrink: 0;
}

.nav-text {
    flex: 1;
}

.sidebar.collapsed .nav-text {
    display: none;
}

/* Submenu */
.nav-submenu {
    list-style: none;
    margin: 0;
    padding: 0;
    background-color: rgba(0, 0, 0, 0.02);
}

.nav-subitem {
    margin: 0;
}

.nav-sublink {
    display: flex;
    align-items: center;
    padding: 0.5rem 1.25rem 0.5rem 3.5rem;
    color: var(--text-muted);
    text-decoration: none;
    font-size: 0.8125rem;
    transition: all 0.2s ease;
}

.nav-sublink:hover {
    background-color: var(--light-gray);
    color: var(--text-color);
}

.sidebar.collapsed .nav-submenu {
    display: none;
}

/* Navigation Divider */
.nav-divider {
    margin: 1.5rem 0 0.75rem;
    padding: 0 1.25rem;
}

.divider-text {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.sidebar.collapsed .nav-divider {
    display: none;
}

/* Logout Link */
.logout-link {
    color: var(--danger-color) !important;
}

.logout-link:hover {
    background-color: rgba(220, 38, 38, 0.1) !important;
    color: var(--danger-color) !important;
}

/* Sidebar Footer */
.sidebar-footer {
    padding: 1rem 1.25rem;
    border-top: 1px solid var(--border-color);
    background-color: var(--light-gray);
}

.system-info {
    text-align: center;
}

.version-text,
.site-text {
    display: block;
    font-size: 0.75rem;
    color: var(--text-muted);
    line-height: 1.4;
}

.sidebar.collapsed .sidebar-footer {
    display: none;
}

/* Sidebar Overlay (Mobile) */
.sidebar-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 999;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .sidebar {
        transform: translateX(-100%);
    }
    
    .sidebar.mobile-open {
        transform: translateX(0);
    }
    
    .sidebar.mobile-open + .sidebar-overlay {
        display: block;
    }
}

@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        max-width: 320px;
    }
    
    .sidebar-employee {
        padding: 1rem;
    }
    
    .employee-name {
        font-size: 0.8125rem;
    }
    
    .nav-link {
        padding: 0.875rem 1rem;
    }
}
</style>

<script>
/**
 * Employee Sidebar JavaScript
 * Handles sidebar toggle, mobile navigation, and active states
 */
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('employee-sidebar');
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    
    // Toggle sidebar collapse/expand
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            
            // Save state in localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('employee_sidebar_collapsed', isCollapsed ? '1' : '0');
        });
    }
    
    // Restore sidebar state from localStorage
    const savedState = localStorage.getItem('employee_sidebar_collapsed');
    if (savedState === '1') {
        sidebar.classList.add('collapsed');
    }
    
    // Mobile sidebar toggle
    function toggleMobileSidebar() {
        if (window.innerWidth <= 1024) {
            sidebar.classList.toggle('mobile-open');
        }
    }
    
    // Close mobile sidebar when clicking overlay
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('mobile-open');
        });
    }
    
    // Close mobile sidebar when clicking outside
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 1024) {
            if (!sidebar.contains(event.target) && event.target !== sidebarToggle) {
                sidebar.classList.remove('mobile-open');
            }
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 1024) {
            sidebar.classList.remove('mobile-open');
        }
    });
    
    // Add smooth transitions to submenu items
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(function(item) {
        const submenu = item.querySelector('.nav-submenu');
        if (submenu) {
            const mainLink = item.querySelector('.nav-link');
            
            mainLink.addEventListener('click', function(e) {
                // Don't toggle submenu if sidebar is collapsed or on mobile
                if (sidebar.classList.contains('collapsed') || window.innerWidth <= 1024) {
                    return;
                }
                
                // Toggle submenu visibility
                e.preventDefault();
                item.classList.toggle('submenu-open');
            });
        }
    });
    
    // Highlight active menu based on current URL
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link, .nav-sublink');
    
    navLinks.forEach(function(link) {
        const href = link.getAttribute('href');
        if (href && currentPath.includes(href.replace('../', '').replace('.php', ''))) {
            const parentItem = link.closest('.nav-item');
            if (parentItem) {
                parentItem.classList.add('active');
            }
        }
    });
});
</script>