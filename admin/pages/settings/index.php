<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}
/**
 * Settings Index
 * 
 * This page serves as the main settings dashboard providing access to
 * system configuration options including site management, user administration,
 * and company settings.
 *
 * @package HRIS
 * @subpackage Admin/Settings
 */

// Set page title and other variables
$pageTitle = 'System Settings';
$currentPage = 'settings';

// Additional CSS files
$pageCss = ['settings'];

// Additional JS files
$pageJs = ['settings'];

// Include header
require_once($_SERVER['DOCUMENT_ROOT'] . '/hris_project/admin/includes/header.php');
require_once(dirname(__DIR__, 4) . '/shared/init.php');
include_once(dirname(__DIR__, 3) . '/includes/header.php');
include_once(dirname(__DIR__, 3) . '/includes/sidebar.php');
?>
<link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/assets/css/forms.css">

<!-- For demonstration purposes - these would typically come from a database
$systemVersion = '1.0.0';
$lastUpdated = '2025-09-25';
$dbSize = '256.8 MB';
$logFileSize = '32.4 MB';
$totalUsers = 45;
$activeUsers = 38;
$totalSites = 38; // 37 sites + CAO
?>

<!-- Breadcrumbs -->
<div class="breadcrumbs">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>admin/index.php">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Settings</li>
        </ol>
    </nav>
</div>

<!-- Settings Dashboard -->
<div class="settings-dashboard">
    <div class="row">
        <!-- Settings Menu -->
        <div class="col-md-3">
            <div class="card settings-menu">
                <div class="card-header">
                    <h5>Settings</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item active">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/index.php">
                            <i class="fas fa-home"></i> Overview
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/sites.php">
                            <i class="fas fa-building"></i> Site Configuration
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/users.php">
                            <i class="fas fa-users-cog"></i> User Management
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/company.php">
                            <i class="fas fa-briefcase"></i> Company Settings
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="#" data-toggle="modal" data-target="#backupModal">
                            <i class="fas fa-database"></i> Backup & Restore
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="#" data-toggle="modal" data-target="#systemLogsModal">
                            <i class="fas fa-history"></i> System Logs
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Settings Content -->
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h5>System Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row stats-row">
                        <div class="col-md-3">
                            <div class="stats-box">
                                <span class="stats-icon"><i class="fas fa-code-branch"></i></span>
                                <div class="stats-info">
                                    <h5>Version</h5>
                                    <span><?php echo $systemVersion; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-box">
                                <span class="stats-icon"><i class="fas fa-calendar-check"></i></span>
                                <div class="stats-info">
                                    <h5>Last Updated</h5>
                                    <span><?php echo formatDate($lastUpdated); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-box">
                                <span class="stats-icon"><i class="fas fa-database"></i></span>
                                <div class="stats-info">
                                    <h5>Database Size</h5>
                                    <span><?php echo $dbSize; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-box">
                                <span class="stats-icon"><i class="fas fa-file-alt"></i></span>
                                <div class="stats-info">
                                    <h5>Log Files</h5>
                                    <span><?php echo $logFileSize; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row stats-row mt-4">
                        <div class="col-md-4">
                            <div class="stats-box">
                                <span class="stats-icon"><i class="fas fa-users"></i></span>
                                <div class="stats-info">
                                    <h5>Total Users</h5>
                                    <span><?php echo $totalUsers; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-box">
                                <span class="stats-icon"><i class="fas fa-user-check"></i></span>
                                <div class="stats-info">
                                    <h5>Active Users</h5>
                                    <span><?php echo $activeUsers; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-box">
                                <span class="stats-icon"><i class="fas fa-building"></i></span>
                                <div class="stats-info">
                                    <h5>Total Sites</h5>
                                    <span><?php echo $totalSites; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="quick-actions mt-4">
                        <h5>Quick Actions</h5>
                        <div class="row">
                            <div class="col-md-3">
                                <a href="<?php echo BASE_URL; ?>admin/pages/settings/sites.php" class="btn btn-block btn-outline-primary">
                                    <i class="fas fa-building"></i> Manage Sites
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="<?php echo BASE_URL; ?>admin/pages/settings/users.php" class="btn btn-block btn-outline-primary">
                                    <i class="fas fa-users-cog"></i> Manage Users
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="#" data-toggle="modal" data-target="#backupModal" class="btn btn-block btn-outline-primary">
                                    <i class="fas fa-download"></i> Backup System
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="<?php echo BASE_URL; ?>admin/pages/settings/company.php" class="btn btn-block btn-outline-primary">
                                    <i class="fas fa-cogs"></i> System Config
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- System Health -->
                    <div class="system-health mt-4">
                        <h5>System Health</h5>
                        <div class="health-item">
                            <div class="health-label">Database Connection</div>
                            <div class="health-status">
                                <span class="badge badge-success">Healthy</span>
                            </div>
                        </div>
                        <div class="health-item">
                            <div class="health-label">File System</div>
                            <div class="health-status">
                                <span class="badge badge-success">Healthy</span>
                            </div>
                        </div>
                        <div class="health-item">
                            <div class="health-label">Session Management</div>
                            <div class="health-status">
                                <span class="badge badge-success">Healthy</span>
                            </div>
                        </div>
                        <div class="health-item">
                            <div class="health-label">Cache System</div>
                            <div class="health-status">
                                <span class="badge badge-warning">Needs Attention</span>
                                <small>Cache utilization at 82%</small>
                            </div>
                        </div>
                    </div>

                    <!-- Recent System Activities -->
                    <div class="recent-activities mt-4">
                        <h5>Recent Activities</h5>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Activity</th>
                                    <th>User</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><i class="fas fa-user-plus text-success"></i> User added</td>
                                    <td>admin</td>
                                    <td>Today, 9:45 AM</td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-cog text-primary"></i> Settings updated</td>
                                    <td>admin</td>
                                    <td>Yesterday, 4:30 PM</td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-database text-info"></i> System backup</td>
                                    <td>system</td>
                                    <td>Yesterday, 12:00 AM</td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-building text-primary"></i> Site added</td>
                                    <td>admin</td>
                                    <td>Sep 29, 2025, 2:15 PM</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Backup Modal -->
<div class="modal fade" id="backupModal" tabindex="-1" role="dialog" aria-labelledby="backupModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="backupModalLabel">Backup & Restore</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="backup-options">
                    <h6>Create Backup</h6>
                    <p>Create a backup of your HRIS data. This includes all employee records, payroll data, and system settings.</p>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="backupDatabase" checked>
                            <label class="custom-control-label" for="backupDatabase">Database</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="backupFiles" checked>
                            <label class="custom-control-label" for="backupFiles">Uploaded Files</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="backupSettings" checked>
                            <label class="custom-control-label" for="backupSettings">System Settings</label>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary">Create Backup</button>
                </div>
                
                <hr>
                
                <div class="restore-options mt-3">
                    <h6>Restore System</h6>
                    <p>Restore your system from a previously created backup.</p>
                    <div class="form-group">
                        <label>Select Backup File</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="restoreFile">
                            <label class="custom-file-label" for="restoreFile">Choose file</label>
                        </div>
                    </div>
                    <button type="button" class="btn btn-warning">Restore System</button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- System Logs Modal -->
<div class="modal fade" id="systemLogsModal" tabindex="-1" role="dialog" aria-labelledby="systemLogsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="systemLogsModalLabel">System Logs</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="log-filters mb-3">
                    <div class="row">
                        <div class="col-md-3">
                            <select class="form-control form-control-sm">
                                <option>All Types</option>
                                <option>Error</option>
                                <option>Warning</option>
                                <option>Info</option>
                                <option>Debug</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control form-control-sm">
                                <option>Last 24 hours</option>
                                <option>Last 7 days</option>
                                <option>Last 30 days</option>
                                <option>All time</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control form-control-sm" placeholder="Search logs...">
                        </div>
                    </div>
                </div>
                
                <div class="log-entries">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Date/Time</th>
                                <th>Message</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge badge-info">INFO</span></td>
                                <td>2025-10-04 08:45:12</td>
                                <td>User login successful</td>
                                <td>admin</td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-warning">WARNING</span></td>
                                <td>2025-10-03 15:32:08</td>
                                <td>Cache utilization above 80%</td>
                                <td>system</td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-danger">ERROR</span></td>
                                <td>2025-10-03 11:14:23</td>
                                <td>Failed to connect to biometric device</td>
                                <td>system</td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-info">INFO</span></td>
                                <td>2025-10-03 10:05:47</td>
                                <td>Payroll process completed successfully</td>
                                <td>admin</td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-info">INFO</span></td>
                                <td>2025-10-03 09:30:12</td>
                                <td>New employee record created</td>
                                <td>hr_manager</td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-warning">WARNING</span></td>
                                <td>2025-10-02 16:45:39</td>
                                <td>Duplicate employee ID detected</td>
                                <td>hr_assistant</td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-info">INFO</span></td>
                                <td>2025-10-02 14:22:51</td>
                                <td>System backup completed</td>
                                <td>system</td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-danger">ERROR</span></td>
                                <td>2025-10-02 11:08:15</td>
                                <td>PDF generation failed - insufficient memory</td>
                                <td>system</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Download Logs</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize popovers
    document.addEventListener('DOMContentLoaded', function() {
        // Simulate modal functionality
        const modalTriggers = document.querySelectorAll('[data-toggle="modal"]');
        modalTriggers.forEach(trigger => {
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('data-target').substring(1);
                const modal = document.getElementById(targetId);
                
                if(modal) {
                    // Simple show/hide for demonstration
                    modal.classList.add('show');
                    modal.style.display = 'block';
                    document.body.classList.add('modal-open');
                    
                    // Create backdrop
                    const backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    document.body.appendChild(backdrop);
                    
                    // Close button functionality
                    const closeButtons = modal.querySelectorAll('[data-dismiss="modal"]');
                    closeButtons.forEach(button => {
                        button.addEventListener('click', function() {
                            modal.classList.remove('show');
                            modal.style.display = 'none';
                            document.body.classList.remove('modal-open');
                            document.body.removeChild(backdrop);
                        });
                    });
                    
                    // Close on backdrop click
                    backdrop.addEventListener('click', function() {
                        modal.classList.remove('show');
                        modal.style.display = 'none';
                        document.body.classList.remove('modal-open');
                        document.body.removeChild(backdrop);
                    });
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once($_SERVER['DOCUMENT_ROOT'] . '/hris_project/admin/includes/footer.php');
include_once(dirname(__DIR__, 3) . '/includes/footer.php');
?>