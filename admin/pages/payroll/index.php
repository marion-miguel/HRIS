<?php
// Payroll Management - Payroll Dashboard
// File: admin/pages/payroll/index.php

// Set page-specific variables
$pageTitle = 'Payroll Dashboard';
$currentPage = 'payroll';
$pageCss = ['dashboard', 'payroll'];
$pageJs = ['main', 'payroll'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';

// Mock payroll data
$payrollData = [
    'total_payrolls' => 38,
    'active_employees' => 847,
    'current_period' => 'Period 2 (Dec 26 - Jan 10)',
    'next_payout' => '2025-01-15',
    'total_gross_pay' => 18500000.00,
    'total_deductions' => 2450000.00,
    'total_net_pay' => 16050000.00,
    'cao_allocation' => 2850000.00
];

// Site payroll status
$sitePayrolls = [
    ['site' => 'CAO', 'code' => '800XXX', 'employees' => 45, 'status' => 'Processing', 'gross_pay' => 2850000.00],
    ['site' => 'AMC NE', 'code' => '200XXX', 'employees' => 125, 'status' => 'Completed', 'gross_pay' => 3250000.00],
    ['site' => 'Wise Buy Lucena', 'code' => '300XXX', 'employees' => 98, 'status' => 'Completed', 'gross_pay' => 2180000.00],
    ['site' => 'Wise Choice Malabon', 'code' => '400XXX', 'employees' => 87, 'status' => 'Processing', 'gross_pay' => 1950000.00],
    ['site' => 'Bravo CAA', 'code' => '500XXX', 'employees' => 76, 'status' => 'Pending', 'gross_pay' => 1680000.00]
];

// Recent payroll activities
$recentActivities = [
    [
        'action' => 'Biometric data uploaded',
        'site' => 'AMC NE',
        'user' => 'Admin Supervisor',
        'timestamp' => '2 hours ago',
        'type' => 'upload'
    ],
    [
        'action' => 'Payroll processed',
        'site' => 'Wise Buy Lucena',
        'user' => 'Operations Manager',
        'timestamp' => '4 hours ago',
        'type' => 'process'
    ],
    [
        'action' => 'Deduction schedule approved',
        'site' => 'CAO',
        'user' => 'Executive Assistant',
        'timestamp' => '6 hours ago',
        'type' => 'approval'
    ]
];

// Government contribution rates (mock data)
$govRates = [
    'sss' => ['employee' => 4.5, 'employer' => 9.5],
    'philhealth' => ['employee' => 2.25, 'employer' => 2.25],
    'pagibig' => ['employee' => 2.0, 'employer' => 2.0]
];

require_once(dirname(__DIR__, 4) . '/shared/init.php');
include_once(dirname(__DIR__, 3) . '/includes/header.php');
include_once(dirname(__DIR__, 3) . '/includes/sidebar.php');
?>
<link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/assets/css/payroll.css">

<div class="page-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title-section">
            <h1 class="page-title">Payroll Dashboard</h1>
            <p class="page-subtitle">Monitor and manage payroll processing across all locations</p>
        </div>
        <div class="page-actions">
            <a href="run.php" class="btn btn-primary">
                <i class="fas fa-play"></i>
                Run Payroll
            </a>
            <a href="bank-file.php" class="btn btn-success">
                <i class="fas fa-university"></i>
                Generate Bank File
            </a>
            <div class="dropdown">
                <button class="btn btn-outline dropdown-toggle" type="button">
                    <i class="fas fa-cog"></i>
                    Quick Actions
                </button>
                <div class="dropdown-menu">
                    <a href="thirteenth.php" class="dropdown-item">
                        <i class="fas fa-gift"></i>
                        13th Month Pay
                    </a>
                    <a href="backpay.php" class="dropdown-item">
                        <i class="fas fa-calculator"></i>
                        Final Pay Calculation
                    </a>
                    <a href="government.php" class="dropdown-item">
                        <i class="fas fa-file-invoice"></i>
                        Government Reports
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="deductions.php" class="dropdown-item">
                        <i class="fas fa-minus-circle"></i>
                        Manage Deductions
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Payroll Period Info -->
    <div class="payroll-period-banner">
        <div class="period-info">
            <div class="period-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="period-details">
                <h3>Current Payroll Period</h3>
                <p class="period-dates"><?php echo htmlspecialchars($payrollData['current_period']); ?></p>
                <p class="next-payout">Next Payout: <strong><?php echo formatDate($payrollData['next_payout']); ?></strong></p>
            </div>
        </div>
        <div class="period-stats">
            <div class="stat-item">
                <span class="stat-number">₱<?php echo number_format($payrollData['total_gross_pay']); ?></span>
                <span class="stat-label">Total Gross Pay</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">₱<?php echo number_format($payrollData['total_net_pay']); ?></span>
                <span class="stat-label">Total Net Pay</span>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="metrics-grid">
        <div class="metric-card primary">
            <div class="metric-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="metric-content">
                <div class="metric-number"><?php echo $payrollData['total_payrolls']; ?></div>
                <div class="metric-label">Total Payrolls</div>
                <div class="metric-sublabel">37 Sites + CAO</div>
            </div>
        </div>

        <div class="metric-card success">
            <div class="metric-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="metric-content">
                <div class="metric-number"><?php echo number_format($payrollData['active_employees']); ?></div>
                <div class="metric-label">Active Employees</div>
                <div class="metric-sublabel">Across all locations</div>
            </div>
        </div>

        <div class="metric-card warning">
            <div class="metric-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="metric-content">
                <div class="metric-number">₱<?php echo number_format($payrollData['cao_allocation'] / 1000000, 1); ?>M</div>
                <div class="metric-label">CAO Allocation</div>
                <div class="metric-sublabel">Cost distribution</div>
            </div>
        </div>

        <div class="metric-card info">
            <div class="metric-icon">
                <i class="fas fa-percent"></i>
            </div>
            <div class="metric-content">
                <div class="metric-number"><?php echo number_format(($payrollData['total_deductions'] / $payrollData['total_gross_pay']) * 100, 1); ?>%</div>
                <div class="metric-label">Deduction Rate</div>
                <div class="metric-sublabel">Total deductions</div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Content -->
    <div class="dashboard-content">
        <!-- Left Column -->
        <div class="dashboard-left">
            <!-- Site Payroll Status -->
            <div class="dashboard-widget">
                <div class="widget-header">
                    <h3>Payroll Status by Site</h3>
                    <a href="sites.php" class="widget-link">View All Sites</a>
                </div>
                <div class="widget-content">
                    <div class="site-payroll-list">
                        <?php foreach (array_slice($sitePayrolls, 0, 8) as $site): ?>
                        <div class="site-payroll-item">
                            <div class="site-info">
                                <div class="site-name"><?php echo htmlspecialchars($site['site']); ?></div>
                                <div class="site-code"><?php echo htmlspecialchars($site['code']); ?></div>
                                <div class="site-employees"><?php echo $site['employees']; ?> employees</div>
                            </div>
                            <div class="site-amount">
                                <div class="amount">₱<?php echo number_format($site['gross_pay']); ?></div>
                            </div>
                            <div class="site-status">
                                <span class="status-badge status-<?php echo strtolower($site['status']); ?>">
                                    <?php echo $site['status']; ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Payroll Process Timeline -->
            <div class="dashboard-widget">
                <div class="widget-header">
                    <h3>Payroll Process Timeline</h3>
                </div>
                <div class="widget-content">
                    <div class="process-timeline">
                        <div class="timeline-item completed">
                            <div class="timeline-marker">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-title">Biometric Upload</div>
                                <div class="timeline-description">All sites uploaded attendance data</div>
                                <div class="timeline-date">Completed - Dec 11</div>
                            </div>
                        </div>
                        
                        <div class="timeline-item completed">
                            <div class="timeline-marker">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-title">Time Record Approval</div>
                                <div class="timeline-description">Managers approved DTR corrections</div>
                                <div class="timeline-date">Completed - Dec 12</div>
                            </div>
                        </div>
                        
                        <div class="timeline-item current">
                            <div class="timeline-marker">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-title">Payroll Processing</div>
                                <div class="timeline-description">Computing salaries and deductions</div>
                                <div class="timeline-date">In Progress</div>
                            </div>
                        </div>
                        
                        <div class="timeline-item pending">
                            <div class="timeline-marker">
                                <i class="fas fa-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-title">Deduction Schedule Review</div>
                                <div class="timeline-description">Executive Assistant verification</div>
                                <div class="timeline-date">Pending</div>
                            </div>
                        </div>
                        
                        <div class="timeline-item pending">
                            <div class="timeline-marker">
                                <i class="fas fa-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-title">Final Approval</div>
                                <div class="timeline-description">Admin approval for all payrolls</div>
                                <div class="timeline-date">Scheduled - Dec 14</div>
                            </div>
                        </div>
                        
                        <div class="timeline-item pending">
                            <div class="timeline-marker">
                                <i class="fas fa-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-title">Bank File Generation</div>
                                <div class="timeline-description">BDO format file preparation</div>
                                <div class="timeline-date">Scheduled - Dec 15</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="dashboard-right">
            <!-- Recent Activities -->
            <div class="dashboard-widget">
                <div class="widget-header">
                    <h3>Recent Activities</h3>
                    <a href="#" class="widget-link">View All</a>
                </div>
                <div class="widget-content">
                    <div class="activity-list">
                        <?php foreach ($recentActivities as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-icon <?php echo $activity['type']; ?>">
                                <?php 
                                $iconMap = [
                                    'upload' => 'fas fa-upload',
                                    'process' => 'fas fa-cogs',
                                    'approval' => 'fas fa-check-circle'
                                ];
                                ?>
                                <i class="<?php echo $iconMap[$activity['type']]; ?>"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-message"><?php echo htmlspecialchars($activity['action']); ?></div>
                                <div class="activity-site"><?php echo htmlspecialchars($activity['site']); ?></div>
                                <div class="activity-meta">
                                    <span class="activity-user"><?php echo htmlspecialchars($activity['user']); ?></span>
                                    <span class="activity-time"><?php echo $activity['timestamp']; ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Government Rates -->
            <div class="dashboard-widget">
                <div class="widget-header">
                    <h3>Current Government Rates</h3>
                    <button class="widget-action" onclick="showRatesModal()">
                        <i class="fas fa-edit"></i>
                        Update Rates
                    </button>
                </div>
                <div class="widget-content">
                    <div class="rates-grid">
                        <div class="rate-item">
                            <div class="rate-header">
                                <h4>SSS</h4>
                                <span class="rate-status current">Current</span>
                            </div>
                            <div class="rate-breakdown">
                                <div class="rate-row">
                                    <span class="rate-label">Employee:</span>
                                    <span class="rate-value"><?php echo $govRates['sss']['employee']; ?>%</span>
                                </div>
                                <div class="rate-row">
                                    <span class="rate-label">Employer:</span>
                                    <span class="rate-value"><?php echo $govRates['sss']['employer']; ?>%</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="rate-item">
                            <div class="rate-header">
                                <h4>PhilHealth</h4>
                                <span class="rate-status current">Current</span>
                            </div>
                            <div class="rate-breakdown">
                                <div class="rate-row">
                                    <span class="rate-label">Employee:</span>
                                    <span class="rate-value"><?php echo $govRates['philhealth']['employee']; ?>%</span>
                                </div>
                                <div class="rate-row">
                                    <span class="rate-label">Employer:</span>
                                    <span class="rate-value"><?php echo $govRates['philhealth']['employer']; ?>%</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="rate-item">
                            <div class="rate-header">
                                <h4>Pag-IBIG</h4>
                                <span class="rate-status current">Current</span>
                            </div>
                            <div class="rate-breakdown">
                                <div class="rate-row">
                                    <span class="rate-label">Employee:</span>
                                    <span class="rate-value"><?php echo $govRates['pagibig']['employee']; ?>%</span>
                                </div>
                                <div class="rate-row">
                                    <span class="rate-label">Employer:</span>
                                    <span class="rate-value"><?php echo $govRates['pagibig']['employer']; ?>%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="rates-note">
                        <small><i class="fas fa-info-circle"></i> Rates are updated based on government advisories</small>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="dashboard-widget">
                <div class="widget-header">
                    <h3>Processing Summary</h3>
                </div>
                <div class="widget-content">
                    <div class="processing-stats">
                        <div class="stat-row">
                            <span class="stat-label">Sites Completed:</span>
                            <span class="stat-value">15 / 37</span>
                            <div class="stat-progress">
                                <div class="progress-bar" style="width: 40.5%"></div>
                            </div>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">CAO Processing:</span>
                            <span class="stat-value">In Progress</span>
                            <div class="stat-indicator processing"></div>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">Approvals Pending:</span>
                            <span class="stat-value">23 items</span>
                            <div class="stat-indicator warning"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Alerts -->
            <div class="dashboard-widget alert-widget">
                <div class="widget-header">
                    <h3>System Alerts</h3>
                </div>
                <div class="widget-content">
                    <div class="alert-item warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div class="alert-content">
                            <div class="alert-title">Holiday Adjustment</div>
                            <div class="alert-message">New Year's Day affects payout schedule</div>
                        </div>
                    </div>
                    <div class="alert-item info">
                        <i class="fas fa-info-circle"></i>
                        <div class="alert-content">
                            <div class="alert-title">BDO Migration</div>
                            <div class="alert-message">Pay Card transition in progress</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Rates Modal -->
<div id="updateRatesModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Update Government Contribution Rates</h3>
            <button type="button" class="modal-close" onclick="closeModal('updateRatesModal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="ratesForm">
                <div class="form-grid">
                    <div class="form-section">
                        <h4>SSS Rates</h4>
                        <div class="rate-inputs">
                            <div class="form-group">
                                <label>Employee Rate (%)</label>
                                <input type="number" step="0.01" value="<?php echo $govRates['sss']['employee']; ?>" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Employer Rate (%)</label>
                                <input type="number" step="0.01" value="<?php echo $govRates['sss']['employer']; ?>" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h4>PhilHealth Rates</h4>
                        <div class="rate-inputs">
                            <div class="form-group">
                                <label>Employee Rate (%)</label>
                                <input type="number" step="0.01" value="<?php echo $govRates['philhealth']['employee']; ?>" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Employer Rate (%)</label>
                                <input type="number" step="0.01" value="<?php echo $govRates['philhealth']['employer']; ?>" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h4>Pag-IBIG Rates</h4>
                        <div class="rate-inputs">
                            <div class="form-group">
                                <label>Employee Rate (%)</label>
                                <input type="number" step="0.01" value="<?php echo $govRates['pagibig']['employee']; ?>" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Employer Rate (%)</label>
                                <input type="number" step="0.01" value="<?php echo $govRates['pagibig']['employer']; ?>" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Effective Date</label>
                    <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                </div>
                
                <div class="form-group">
                    <label>Reason for Change</label>
                    <textarea rows="3" class="form-control" placeholder="Government advisory reference..."></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="updateRates()">
                Update Rates
            </button>
            <button type="button" class="btn btn-outline" onclick="closeModal('updateRatesModal')">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
// Payroll dashboard JavaScript functions
document.addEventListener('DOMContentLoaded', function() {
    initializePayrollDashboard();
    updateProcessingProgress();
});

function initializePayrollDashboard() {
    // Auto-refresh data every 5 minutes
    setInterval(refreshDashboardData, 300000);
    
    // Initialize dropdown menus
    initializeDropdowns();
}

function refreshDashboardData() {
    // In real implementation, make AJAX call to refresh dashboard data
    console.log('Refreshing dashboard data...');
}

function updateProcessingProgress() {
    // Simulate real-time progress updates
    const progressBars = document.querySelectorAll('.progress-bar');
    progressBars.forEach(bar => {
        const currentWidth = parseInt(bar.style.width);
        if (currentWidth < 100) {
            // Simulate progress increase
            setTimeout(() => {
                const newWidth = Math.min(currentWidth + Math.random() * 5, 100);
                bar.style.width = newWidth + '%';
            }, Math.random() * 10000);
        }
    });
}

function initializeDropdowns() {
    const dropdownToggle = document.querySelector('.dropdown-toggle');
    const dropdownMenu = document.querySelector('.dropdown-menu');
    
    if (dropdownToggle && dropdownMenu) {
        dropdownToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownMenu.classList.toggle('show');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            dropdownMenu.classList.remove('show');
        });
    }
}

// Modal functions
function showRatesModal() {
    document.getElementById('updateRatesModal').style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function updateRates() {
    // In real implementation, validate and submit rate changes
    alert('Government rates updated successfully');
    closeModal('updateRatesModal');
}

// Utility functions
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP'
    }).format(amount);
}

// Navigation functions for payroll actions
function navigateToPayrollRun() {
    window.location.href = 'run.php';
}

function navigateToBankFile() {
    window.location.href = 'bank-file.php';
}

function navigateToSitePayrolls() {
    window.location.href = 'sites.php';
}

// Real-time status updates (simulate WebSocket or polling)
function simulateStatusUpdates() {
    setInterval(() => {
        // Randomly update processing status
        const statusElements = document.querySelectorAll('.status-badge');
        statusElements.forEach(element => {
            if (element.textContent === 'Processing' && Math.random() > 0.8) {
                element.textContent = 'Completed';
                element.className = 'status-badge status-completed';
            }
        });
    }, 30000); // Update every 30 seconds
}

// Initialize status simulation
simulateStatusUpdates();
</script>

<?php include '../../includes/footer.php'; ?>