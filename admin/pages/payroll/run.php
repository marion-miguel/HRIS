<?php
// Payroll Management - Process Payroll
// File: admin/pages/payroll/run.php

// Set page-specific variables
$pageTitle = 'Process Payroll';
$currentPage = 'payroll';
$pageCss = ['forms', 'tables', 'payroll'];
$pageJs = ['main', 'payroll'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';

// Mock payroll periods
$payrollPeriods = [
    'period1' => [
        'name' => 'Period 1',
        'dates' => '11th - 25th',
        'payout' => '28th/30th/31st',
        'current' => false
    ],
    'period2' => [
        'name' => 'Period 2', 
        'dates' => '26th - 10th',
        'payout' => '15th',
        'current' => true
    ]
];

// Mock site data for payroll processing
$sites = [
    ['id' => 1, 'code' => 'CAO', 'name' => 'Central Admin Office', 'employees' => 45, 'status' => 'ready'],
    ['id' => 2, 'code' => 'AMC_NE', 'name' => 'AMC Nueva Ecija', 'employees' => 125, 'status' => 'ready'],
    ['id' => 3, 'code' => 'WB_LUCENA', 'name' => 'Wise Buy Lucena', 'employees' => 98, 'status' => 'processing'],
    ['id' => 4, 'code' => 'WC_MALABON', 'name' => 'Wise Choice Malabon', 'employees' => 87, 'status' => 'ready'],
    ['id' => 5, 'code' => 'BRAVO_CAA', 'name' => 'Bravo CAA', 'employees' => 76, 'status' => 'pending']
];

// Current processing status
$processingStatus = [
    'current_step' => 2,
    'total_steps' => 6,
    'step_names' => [
        1 => 'Biometric Validation',
        2 => 'Payroll Calculation', 
        3 => 'Deduction Processing',
        4 => 'Manager Review',
        5 => 'Final Approval',
        6 => 'Bank File Generation'
    ]
];

// Form handling
$selectedSites = $_POST['selected_sites'] ?? [];
$selectedPeriod = $_POST['payroll_period'] ?? 'period2';
$processStep = $_GET['step'] ?? 'selection';

// Mock processing results
$processingResults = [
    'total_employees' => 847,
    'total_gross' => 18500000.00,
    'total_deductions' => 2450000.00,
    'total_net' => 16050000.00,
    'processing_time' => '00:15:32'
];

// Include header with sidebar
include '../../includes/header.php';
?>

<div class="page-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title-section">
            <nav class="breadcrumb">
                <a href="../dashboard.php">Dashboard</a>
                <span>/</span>
                <a href="index.php">Payroll</a>
                <span>/</span>
                <span>Process Payroll</span>
            </nav>
            <h1 class="page-title">Process Payroll</h1>
            <p class="page-subtitle">Run payroll calculations for selected sites and period</p>
        </div>
        <div class="page-actions">
            <a href="index.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Process Step Indicator -->
    <div class="process-steps">
        <div class="step-indicator">
            <div class="step <?php echo $processStep === 'selection' ? 'active' : ($processStep !== 'selection' ? 'completed' : ''); ?>">
                <div class="step-number">1</div>
                <div class="step-label">Site Selection</div>
            </div>
            <div class="step <?php echo $processStep === 'processing' ? 'active' : ''; ?>">
                <div class="step-number">2</div>
                <div class="step-label">Processing</div>
            </div>
            <div class="step <?php echo $processStep === 'review' ? 'active' : ''; ?>">
                <div class="step-number">3</div>
                <div class="step-label">Review</div>
            </div>
            <div class="step <?php echo $processStep === 'approval' ? 'active' : ''; ?>">
                <div class="step-number">4</div>
                <div class="step-label">Approval</div>
            </div>
        </div>
    </div>

    <?php if ($processStep === 'selection'): ?>
    <!-- Site Selection Step -->
    <div class="content-section">
        <form method="POST" action="?step=processing" id="payrollSelectionForm">
            <!-- Payroll Period Selection -->
            <div class="form-section">
                <div class="form-section-header">
                    <h3><i class="fas fa-calendar-alt"></i> Payroll Period</h3>
                    <p>Select the payroll period to process</p>
                </div>
                
                <div class="period-selection">
                    <?php foreach ($payrollPeriods as $key => $period): ?>
                    <label class="period-option <?php echo $period['current'] ? 'current' : ''; ?>">
                        <input type="radio" 
                               name="payroll_period" 
                               value="<?php echo $key; ?>" 
                               <?php echo $period['current'] ? 'checked' : ''; ?>>
                        <div class="period-card">
                            <div class="period-name"><?php echo $period['name']; ?></div>
                            <div class="period-dates"><?php echo $period['dates']; ?></div>
                            <div class="period-payout">Payout: <?php echo $period['payout']; ?></div>
                            <?php if ($period['current']): ?>
                                <span class="period-badge current">Current Period</span>
                            <?php endif; ?>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Site Selection -->
            <div class="form-section">
                <div class="form-section-header">
                    <h3><i class="fas fa-building"></i> Site Selection</h3>
                    <p>Choose which sites to include in this payroll run</p>
                </div>
                
                <div class="site-selection-controls">
                    <div class="selection-actions">
                        <button type="button" class="btn btn-sm btn-outline" onclick="selectAllSites()">
                            <i class="fas fa-check-square"></i>
                            Select All
                        </button>
                        <button type="button" class="btn btn-sm btn-outline" onclick="deselectAllSites()">
                            <i class="fas fa-square"></i>
                            Deselect All
                        </button>
                        <button type="button" class="btn btn-sm btn-outline" onclick="selectReadySites()">
                            <i class="fas fa-filter"></i>
                            Select Ready Only
                        </button>
                    </div>
                    
                    <div class="selection-summary" id="selectionSummary">
                        <span class="selected-count">0</span> sites selected
                        (<span class="selected-employees">0</span> employees)
                    </div>
                </div>

                <div class="sites-grid">
                    <?php foreach ($sites as $site): ?>
                    <label class="site-card <?php echo $site['status']; ?>">
                        <input type="checkbox" 
                               name="selected_sites[]" 
                               value="<?php echo $site['id']; ?>"
                               data-employees="<?php echo $site['employees']; ?>"
                               <?php echo $site['status'] === 'ready' ? '' : 'disabled'; ?>>
                        
                        <div class="site-content">
                            <div class="site-header">
                                <div class="site-name"><?php echo htmlspecialchars($site['name']); ?></div>
                                <div class="site-status">
                                    <span class="status-badge status-<?php echo $site['status']; ?>">
                                        <?php echo ucfirst($site['status']); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="site-details">
                                <div class="detail-item">
                                    <i class="fas fa-code"></i>
                                    <span><?php echo $site['code']; ?></span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-users"></i>
                                    <span><?php echo $site['employees']; ?> employees</span>
                                </div>
                            </div>
                            
                            <?php if ($site['status'] !== 'ready'): ?>
                            <div class="site-message">
                                <?php 
                                $messages = [
                                    'processing' => 'Currently processing previous period',
                                    'pending' => 'Biometric data not yet uploaded',
                                    'error' => 'Issues found in attendance data'
                                ];
                                echo $messages[$site['status']] ?? 'Not ready for processing';
                                ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Processing Options -->
            <div class="form-section">
                <div class="form-section-header">
                    <h3><i class="fas fa-cogs"></i> Processing Options</h3>
                    <p>Configure payroll processing parameters</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="include_overtime" value="1" checked>
                            Include Overtime Calculations
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="include_deductions" value="1" checked>
                            Apply Standard Deductions
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="generate_payslips" value="1" checked>
                            Generate Employee Payslips
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="send_notifications" value="1">
                            Send Email Notifications
                        </label>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="processPayrollBtn" disabled>
                    <i class="fas fa-play"></i>
                    Start Payroll Processing
                </button>
                <a href="index.php" class="btn btn-outline">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <?php elseif ($processStep === 'processing'): ?>
    <!-- Processing Step -->
    <div class="content-section">
        <div class="processing-container">
            <div class="processing-header">
                <h3>Processing Payroll</h3>
                <p>Please wait while we calculate payroll for the selected sites...</p>
            </div>
            
            <!-- Overall Progress -->
            <div class="overall-progress">
                <div class="progress-header">
                    <span class="progress-label">Overall Progress</span>
                    <span class="progress-percentage" id="overallProgress">45%</span>
                </div>
                <div class="progress-bar-container">
                    <div class="progress-bar" id="overallProgressBar" style="width: 45%"></div>
                </div>
            </div>

            <!-- Step Progress -->
            <div class="step-progress">
                <?php foreach ($processingStatus['step_names'] as $stepNum => $stepName): ?>
                <div class="step-item <?php echo $stepNum < $processingStatus['current_step'] ? 'completed' : ($stepNum === $processingStatus['current_step'] ? 'active' : 'pending'); ?>">
                    <div class="step-icon">
                        <?php if ($stepNum < $processingStatus['current_step']): ?>
                            <i class="fas fa-check"></i>
                        <?php elseif ($stepNum === $processingStatus['current_step']): ?>
                            <i class="fas fa-spinner fa-spin"></i>
                        <?php else: ?>
                            <i class="fas fa-circle"></i>
                        <?php endif; ?>
                    </div>
                    <div class="step-content">
                        <div class="step-title"><?php echo $stepName; ?></div>
                        <div class="step-status">
                            <?php if ($stepNum < $processingStatus['current_step']): ?>
                                Completed
                            <?php elseif ($stepNum === $processingStatus['current_step']): ?>
                                Processing...
                            <?php else: ?>
                                Waiting
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Site Processing Status -->
            <div class="site-processing-status">
                <h4>Site Processing Status</h4>
                <div class="processing-sites">
                    <?php foreach ($sites as $index => $site): ?>
                    <?php if (in_array($site['id'], [1, 2, 3])): // Mock selected sites ?>
                    <div class="processing-site">
                        <div class="site-info">
                            <div class="site-name"><?php echo $site['name']; ?></div>
                            <div class="site-employees"><?php echo $site['employees']; ?> employees</div>
                        </div>
                        <div class="site-progress">
                            <div class="progress-bar-small">
                                <div class="progress-fill" style="width: <?php echo rand(60, 100); ?>%"></div>
                            </div>
                        </div>
                        <div class="site-status-icon">
                            <?php if ($index < 2): ?>
                                <i class="fas fa-check text-success"></i>
                            <?php else: ?>
                                <i class="fas fa-spinner fa-spin text-primary"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Processing Log -->
            <div class="processing-log">
                <h4>Processing Log</h4>
                <div class="log-container" id="processingLog">
                    <div class="log-entry">
                        <span class="log-time">14:23:15</span>
                        <span class="log-message">Starting payroll processing for 3 sites...</span>
                    </div>
                    <div class="log-entry">
                        <span class="log-time">14:23:18</span>
                        <span class="log-message">Validating biometric data for CAO...</span>
                    </div>
                    <div class="log-entry">
                        <span class="log-time">14:23:45</span>
                        <span class="log-message">CAO payroll calculation completed (45 employees)</span>
                    </div>
                    <div class="log-entry">
                        <span class="log-time">14:24:12</span>
                        <span class="log-message">Processing AMC NE payroll (125 employees)...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php elseif ($processStep === 'review'): ?>
    <!-- Review Step -->
    <div class="content-section">
        <div class="review-container">
            <div class="review-header">
                <h3>Payroll Review</h3>
                <p>Review the calculated payroll before approval</p>
            </div>

            <!-- Summary Cards -->
            <div class="summary-cards">
                <div class="summary-card">
                    <div class="card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="card-content">
                        <div class="card-number"><?php echo number_format($processingResults['total_employees']); ?></div>
                        <div class="card-label">Total Employees</div>
                    </div>
                </div>
                
                <div class="summary-card">
                    <div class="card-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="card-content">
                        <div class="card-number">₱<?php echo number_format($processingResults['total_gross']); ?></div>
                        <div class="card-label">Total Gross Pay</div>
                    </div>
                </div>
                
                <div class="summary-card">
                    <div class="card-icon">
                        <i class="fas fa-minus-circle"></i>
                    </div>
                    <div class="card-content">
                        <div class="card-number">₱<?php echo number_format($processingResults['total_deductions']); ?></div>
                        <div class="card-label">Total Deductions</div>
                    </div>
                </div>
                
                <div class="summary-card primary">
                    <div class="card-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="card-content">
                        <div class="card-number">₱<?php echo number_format($processingResults['total_net']); ?></div>
                        <div class="card-label">Total Net Pay</div>
                    </div>
                </div>
            </div>

            <!-- Detailed Breakdown -->
            <div class="payroll-breakdown">
                <h4>Payroll Breakdown by Site</h4>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Site</th>
                                <th>Employees</th>
                                <th>Gross Pay</th>
                                <th>Deductions</th>
                                <th>Net Pay</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="site-info">
                                        <strong>Central Admin Office</strong>
                                        <small>CAO</small>
                                    </div>
                                </td>
                                <td>45</td>
                                <td>₱2,850,000.00</td>
                                <td>₱385,000.00</td>
                                <td>₱2,465,000.00</td>
                                <td><span class="status-badge status-completed">Completed</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline" onclick="viewSiteDetails('CAO')">
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="site-info">
                                        <strong>AMC Nueva Ecija</strong>
                                        <small>AMC_NE</small>
                                    </div>
                                </td>
                                <td>125</td>
                                <td>₱3,250,000.00</td>
                                <td>₱445,000.00</td>
                                <td>₱2,805,000.00</td>
                                <td><span class="status-badge status-completed">Completed</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline" onclick="viewSiteDetails('AMC_NE')">
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="site-info">
                                        <strong>Wise Buy Lucena</strong>
                                        <small>WB_LUCENA</small>
                                    </div>
                                </td>
                                <td>98</td>
                                <td>₱2,180,000.00</td>
                                <td>₱298,000.00</td>
                                <td>₱1,882,000.00</td>
                                <td><span class="status-badge status-completed">Completed</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline" onclick="viewSiteDetails('WB_LUCENA')">
                                        <i class="fas fa-eye"></i>
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="review-actions">
                <a href="?step=approval" class="btn btn-primary">
                    <i class="fas fa-check"></i>
                    Approve Payroll
                </a>
                <button type="button" class="btn btn-outline" onclick="downloadReviewReport()">
                    <i class="fas fa-download"></i>
                    Download Report
                </button>
                <button type="button" class="btn btn-warning" onclick="requestChanges()">
                    <i class="fas fa-edit"></i>
                    Request Changes
                </button>
                <a href="?step=selection" class="btn btn-ghost">
                    <i class="fas fa-arrow-left"></i>
                    Back to Selection
                </a>
            </div>
        </div>
    </div>

    <?php endif; ?>
</div>

<script>
// Payroll processing JavaScript
document.addEventListener('DOMContentLoaded', function() {
    initializePayrollForm();
    
    // If we're in processing step, start the simulation
    if (window.location.search.includes('step=processing')) {
        simulateProcessing();
    }
});

function initializePayrollForm() {
    const siteCheckboxes = document.querySelectorAll('input[name="selected_sites[]"]');
    const processBtn = document.getElementById('processPayrollBtn');
    
    if (siteCheckboxes.length > 0) {
        siteCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectionSummary);
        });
        
        updateSelectionSummary();
    }
}

function selectAllSites() {
    document.querySelectorAll('input[name="selected_sites[]"]:not(:disabled)').forEach(checkbox => {
        checkbox.checked = true;
    });
    updateSelectionSummary();
}

function deselectAllSites() {
    document.querySelectorAll('input[name="selected_sites[]"]').forEach(checkbox => {
        checkbox.checked = false;
    });
    updateSelectionSummary();
}

function selectReadySites() {
    document.querySelectorAll('input[name="selected_sites[]"]').forEach(checkbox => {
        checkbox.checked = !checkbox.disabled;
    });
    updateSelectionSummary();
}

function updateSelectionSummary() {
    const selectedCheckboxes = document.querySelectorAll('input[name="selected_sites[]"]:checked');
    const processBtn = document.getElementById('processPayrollBtn');
    const summaryElement = document.getElementById('selectionSummary');
    
    let totalEmployees = 0;
    selectedCheckboxes.forEach(checkbox => {
        totalEmployees += parseInt(checkbox.dataset.employees);
    });
    
    if (summaryElement) {
        summaryElement.innerHTML = `
            <span class="selected-count">${selectedCheckboxes.length}</span> sites selected
            (<span class="selected-employees">${totalEmployees}</span> employees)
        `;
    }
    
    if (processBtn) {
        processBtn.disabled = selectedCheckboxes.length === 0;
    }
}

function simulateProcessing() {
    let progress = 45;
    const progressBar = document.getElementById('overallProgressBar');
    const progressText = document.getElementById('overallProgress');
    const logContainer = document.getElementById('processingLog');
    
    const interval = setInterval(() => {
        progress += Math.random() * 10;
        
        if (progress >= 100) {
            progress = 100;
            clearInterval(interval);
            
            // Redirect to review step after completion
            setTimeout(() => {
                window.location.href = '?step=review';
            }, 2000);
        }
        
        progressBar.style.width = progress + '%';
        progressText.textContent = Math.round(progress) + '%';
        
        // Add random log entries
        if (Math.random() > 0.7) {
            addLogEntry();
        }
    }, 1000);
}

function addLogEntry() {
    const logContainer = document.getElementById('processingLog');
    const messages = [
        'Processing employee attendance records...',
        'Calculating overtime hours...',
        'Applying government deductions...',
        'Generating payslip data...',
        'Validating calculation results...'
    ];
    
    const logEntry = document.createElement('div');
    logEntry.className = 'log-entry';
    
    const now = new Date();
    const timeString = now.toLocaleTimeString('en-US', { hour12: false });
    
    logEntry.innerHTML = `
        <span class="log-time">${timeString}</span>
        <span class="log-message">${messages[Math.floor(Math.random() * messages.length)]}</span>
    `;
    
    logContainer.appendChild(logEntry);
    logContainer.scrollTop = logContainer.scrollHeight;
}

function viewSiteDetails(siteCode) {
    // In real implementation, open modal or navigate to detailed view
    alert(`View detailed breakdown for ${siteCode}`);
}

function downloadReviewReport() {
    // In real implementation, generate and download Excel/PDF report
    alert('Downloading payroll review report...');
}

function requestChanges() {
    // In real implementation, open modal for change requests
    if (confirm('Request changes to this payroll calculation? This will require reprocessing.')) {
        alert('Change request submitted. Payroll will be reprocessed.');
    }
}

// Auto-refresh processing status (simulate real-time updates)
if (window.location.search.includes('step=processing')) {
    setInterval(() => {
        // In real implementation, make AJAX calls to check processing status
        console.log('Checking processing status...');
    }, 5000);
}
</script>

<?php include '../../includes/footer.php'; ?>