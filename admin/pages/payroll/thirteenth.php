<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

// Payroll Management - 13th Month Pay Processing
// File: admin/pages/payroll/thirteenth.php

// Set page-specific variables
$pageTitle = '13th Month Pay Processing';
$currentPage = 'payroll';
$pageCss = ['forms', 'tables', 'payroll'];
$pageJs = ['main', 'payroll'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';

// Mock 13th month data
$currentYear = date('Y');
$processingBatches = [
    'south' => [
        'name' => 'South Batch',
        'description' => 'Southern Luzon sites',
        'sites' => ['Wise Buy Lucena', 'Bravo CAA', 'Site Batangas', 'Site Laguna'],
        'employees' => 285,
        'total_amount' => 8450000.00,
        'status' => 'Ready',
        'scheduled_date' => '2024-12-15',
        'processed_date' => null
    ],
    'north_cao' => [
        'name' => 'North + CAO Batch',
        'description' => 'Northern sites and Central Admin Office',
        'sites' => ['AMC NE', 'Wise Choice Malabon', 'CAO', 'Site Bulacan', 'Site Pampanga'],
        'employees' => 562,
        'total_amount' => 18750000.00,
        'status' => 'Ready', 
        'scheduled_date' => '2024-12-20',
        'processed_date' => null
    ]
];

// Mock employee eligibility data
$eligibilityData = [
    'total_employees' => 847,
    'eligible_employees' => 823,
    'ineligible_employees' => 24,
    'total_computation' => 27200000.00,
    'average_amount' => 33049.45
];

// Mock detailed employee data for preview
$employeeSamples = [
    [
        'employee_id' => '800001',
        'name' => 'Juan Cruz',
        'site' => 'CAO',
        'hire_date' => '2023-01-15',
        'months_worked' => 12,
        'total_salary_ytd' => 540000.00,
        'thirteenth_month' => 45000.00,
        'eligibility' => 'Eligible'
    ],
    [
        'employee_id' => '200005', 
        'name' => 'Maria Santos',
        'site' => 'AMC NE',
        'hire_date' => '2022-03-20',
        'months_worked' => 12,
        'total_salary_ytd' => 432000.00,
        'thirteenth_month' => 36000.00,
        'eligibility' => 'Eligible'
    ],
    [
        'employee_id' => '300012',
        'name' => 'Roberto Garcia', 
        'site' => 'Wise Buy Lucena',
        'hire_date' => '2024-08-10',
        'months_worked' => 4,
        'total_salary_ytd' => 120000.00,
        'thirteenth_month' => 10000.00,
        'eligibility' => 'Pro-rated'
    ]
];

// Form handling
$selectedBatch = $_POST['batch'] ?? '';
$action = $_POST['action'] ?? '';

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
                <span>13th Month Pay</span>
            </nav>
            <h1 class="page-title">13th Month Pay Processing</h1>
            <p class="page-subtitle">Process mandatory 13th month pay for <?php echo $currentYear; ?></p>
        </div>
        <div class="page-actions">
            <button type="button" class="btn btn-primary" onclick="showEligibilityCheck()">
                <i class="fas fa-user-check"></i>
                Check Eligibility
            </button>
            <button type="button" class="btn btn-success" onclick="generatePreviewReport()">
                <i class="fas fa-file-excel"></i>
                Preview Report
            </button>
        </div>
    </div>

    <!-- 13th Month Overview -->
    <div class="thirteenth-overview">
        <div class="overview-header">
            <h3>13th Month Pay Overview - <?php echo $currentYear; ?></h3>
            <p>Mandatory year-end benefit computation based on total basic salary earned during the year</p>
        </div>
        
        <div class="overview-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number"><?php echo number_format($eligibilityData['eligible_employees']); ?></div>
                    <div class="stat-label">Eligible Employees</div>
                    <div class="stat-sublabel">Out of <?php echo number_format($eligibilityData['total_employees']); ?> total</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">₱<?php echo number_format($eligibilityData['total_computation'] / 1000000, 1); ?>M</div>
                    <div class="stat-label">Total Computation</div>
                    <div class="stat-sublabel">Company-wide amount</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calculator"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">₱<?php echo number_format($eligibilityData['average_amount']); ?></div>
                    <div class="stat-label">Average Amount</div>
                    <div class="stat-sublabel">Per eligible employee</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">Dec</div>
                    <div class="stat-label">Payment Month</div>
                    <div class="stat-sublabel">Before December 24</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Processing Batches -->
    <div class="content-section">
        <div class="batch-section">
            <h3>Processing Batches</h3>
            <p>13th month pay is processed in two batches for better cash flow management</p>
            
            <div class="batches-grid">
                <?php foreach ($processingBatches as $batchKey => $batch): ?>
                <div class="batch-card">
                    <div class="batch-header">
                        <h4><?php echo $batch['name']; ?></h4>
                        <span class="batch-status status-<?php echo strtolower($batch['status']); ?>">
                            <?php echo $batch['status']; ?>
                        </span>
                    </div>
                    
                    <div class="batch-content">
                        <p class="batch-description"><?php echo $batch['description']; ?></p>
                        
                        <div class="batch-stats">
                            <div class="batch-stat">
                                <i class="fas fa-building"></i>
                                <span><?php echo count($batch['sites']); ?> sites</span>
                            </div>
                            <div class="batch-stat">
                                <i class="fas fa-users"></i>
                                <span><?php echo number_format($batch['employees']); ?> employees</span>
                            </div>
                            <div class="batch-stat">
                                <i class="fas fa-money-bill-wave"></i>
                                <span>₱<?php echo number_format($batch['total_amount']); ?></span>
                            </div>
                            <div class="batch-stat">
                                <i class="fas fa-calendar"></i>
                                <span>Scheduled: <?php echo formatDate($batch['scheduled_date']); ?></span>
                            </div>
                        </div>
                        
                        <div class="batch-sites">
                            <h5>Included Sites:</h5>
                            <div class="sites-list">
                                <?php foreach ($batch['sites'] as $site): ?>
                                    <span class="site-tag"><?php echo htmlspecialchars($site); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="batch-actions">
                        <?php if ($batch['status'] === 'Ready'): ?>
                        <button type="button" class="btn btn-primary" onclick="processBatch('<?php echo $batchKey; ?>')">
                            <i class="fas fa-play"></i>
                            Process Batch
                        </button>
                        <?php endif; ?>
                        
                        <button type="button" class="btn btn-outline" onclick="viewBatchDetails('<?php echo $batchKey; ?>')">
                            <i class="fas fa-eye"></i>
                            View Details
                        </button>
                        
                        <button type="button" class="btn btn-outline" onclick="downloadBatchReport('<?php echo $batchKey; ?>')">
                            <i class="fas fa-download"></i>
                            Download
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Employee Preview Table -->
    <div class="content-section">
        <div class="table-container">
            <div class="table-header">
                <h3>Employee 13th Month Preview</h3>
                <p>Sample calculations for review before processing</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-sm btn-outline" onclick="showAllEmployees()">
                        <i class="fas fa-list"></i>
                        View All
                    </button>
                </div>
            </div>
            
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Site</th>
                            <th>Hire Date</th>
                            <th>Months Worked</th>
                            <th>YTD Basic Salary</th>
                            <th>13th Month Pay</th>
                            <th>Eligibility</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employeeSamples as $employee): ?>
                        <tr>
                            <td>
                                <div class="employee-info">
                                    <div class="employee-avatar">
                                        <?php echo strtoupper(substr($employee['name'], 0, 2)); ?>
                                    </div>
                                    <div class="employee-details">
                                        <div class="employee-name"><?php echo htmlspecialchars($employee['name']); ?></div>
                                        <div class="employee-id"><?php echo htmlspecialchars($employee['employee_id']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($employee['site']); ?></td>
                            <td><?php echo formatDate($employee['hire_date']); ?></td>
                            <td>
                                <div class="months-worked">
                                    <span class="months"><?php echo $employee['months_worked']; ?></span>
                                    <span class="months-label">months</span>
                                </div>
                            </td>
                            <td>₱<?php echo number_format($employee['total_salary_ytd']); ?></td>
                            <td>
                                <div class="thirteenth-amount">₱<?php echo number_format($employee['thirteenth_month']); ?></div>
                            </td>
                            <td>
                                <span class="eligibility-badge eligibility-<?php echo strtolower(str_replace('-', '', $employee['eligibility'])); ?>">
                                    <?php echo $employee['eligibility']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Calculation Rules -->
    <div class="content-section">
        <div class="calculation-rules">
            <h3>13th Month Pay Calculation Rules</h3>
            <div class="rules-grid">
                <div class="rule-card">
                    <h4><i class="fas fa-calculator"></i> Basic Formula</h4>
                    <p><strong>13th Month Pay = Total Basic Salary ÷ 12</strong></p>
                    <p>Based on total basic salary earned during the calendar year, excluding overtime, allowances, and bonuses.</p>
                </div>
                
                <div class="rule-card">
                    <h4><i class="fas fa-calendar-check"></i> Eligibility</h4>
                    <ul>
                        <li>All rank-and-file employees</li>
                        <li>Worked at least 1 month during the year</li>
                        <li>Pro-rated for employees with less than 12 months</li>
                        <li>Resigned employees entitled to pro-rated amount</li>
                    </ul>
                </div>
                
                <div class="rule-card">
                    <h4><i class="fas fa-clock"></i> Payment Schedule</h4>
                    <ul>
                        <li>Must be paid before December 24</li>
                        <li>South batch: December 15</li>
                        <li>North + CAO batch: December 20</li>
                        <li>Separate from regular payroll</li>
                    </ul>
                </div>
                
                <div class="rule-card">
                    <h4><i class="fas fa-percent"></i> Tax Treatment</h4>
                    <ul>
                        <li>Tax-exempt up to ₱90,000</li>
                        <li>Excess subject to income tax</li>
                        <li>No SSS, PhilHealth, Pag-IBIG deductions</li>
                        <li>Included in BIR Form 2316</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Batch Processing Modal -->
<div id="batchProcessModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Process 13th Month Batch</h3>
            <button type="button" class="modal-close" onclick="closeModal('batchProcessModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="batch-confirmation">
                <div class="confirmation-details" id="batchConfirmationDetails">
                    <!-- Details will be populated by JavaScript -->
                </div>
                
                <div class="processing-options">
                    <h4>Processing Options</h4>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="generatePayslips" checked>
                            Generate 13th month payslips
                        </label>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="sendNotifications">
                            Send email notifications to employees
                        </label>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="generateBankFile" checked>
                            Generate bank file for direct deposit
                        </label>
                    </div>
                </div>
                
                <div class="confirmation-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>This action will process 13th month pay for all employees in the selected batch. Please ensure all calculations are correct before proceeding.</p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="confirmBatchProcess()">
                <i class="fas fa-play"></i>
                Confirm Processing
            </button>
            <button type="button" class="btn btn-outline" onclick="closeModal('batchProcessModal')">
                Cancel
            </button>
        </div>
    </div>
</div>

<!-- Eligibility Check Modal -->
<div id="eligibilityModal" class="modal modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Employee Eligibility Check</h3>
            <button type="button" class="modal-close" onclick="closeModal('eligibilityModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="eligibility-summary">
                <div class="summary-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $eligibilityData['eligible_employees']; ?></span>
                        <span class="stat-label">Eligible</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $eligibilityData['ineligible_employees']; ?></span>
                        <span class="stat-label">Ineligible</span>
                    </div>
                </div>
            </div>
            
            <div class="eligibility-filters">
                <select class="form-control" onchange="filterEligibilityList(this.value)">
                    <option value="all">All Employees</option>
                    <option value="eligible">Eligible Only</option>
                    <option value="ineligible">Ineligible Only</option>
                    <option value="prorated">Pro-rated Only</option>
                </select>
            </div>
            
            <div class="eligibility-list" id="eligibilityList">
                <!-- Employee eligibility list will be loaded here -->
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="exportEligibilityList()">
                <i class="fas fa-download"></i>
                Export List
            </button>
            <button type="button" class="btn btn-outline" onclick="closeModal('eligibilityModal')">
                Close
            </button>
        </div>
    </div>
</div>

<script>
// 13th Month processing JavaScript
const batchesData = <?php echo json_encode($processingBatches); ?>;

document.addEventListener('DOMContentLoaded', function() {
    initialize13thMonthProcessing();
});

function initialize13thMonthProcessing() {
    // Initialize any required event listeners
    console.log('13th Month processing initialized');
}

function processBatch(batchKey) {
    const batch = batchesData[batchKey];
    if (!batch) return;
    
    // Populate confirmation details
    document.getElementById('batchConfirmationDetails').innerHTML = `
        <div class="batch-summary">
            <h4>${batch.name}</h4>
            <div class="summary-grid">
                <div class="summary-item">
                    <label>Sites:</label>
                    <span>${batch.sites.length} locations</span>
                </div>
                <div class="summary-item">
                    <label>Employees:</label>
                    <span>${batch.employees.toLocaleString()}</span>
                </div>
                <div class="summary-item">
                    <label>Total Amount:</label>
                    <span>₱${batch.total_amount.toLocaleString()}</span>
                </div>
                <div class="summary-item">
                    <label>Scheduled Date:</label>
                    <span>${new Date(batch.scheduled_date).toLocaleDateString()}</span>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('batchProcessModal').style.display = 'flex';
    document.getElementById('batchProcessModal').dataset.batchKey = batchKey;
}

function confirmBatchProcess() {
    const batchKey = document.getElementById('batchProcessModal').dataset.batchKey;
    const batch = batchesData[batchKey];
    
    const options = {
        generatePayslips: document.getElementById('generatePayslips').checked,
        sendNotifications: document.getElementById('sendNotifications').checked,
        generateBankFile: document.getElementById('generateBankFile').checked
    };
    
    // In real implementation, start batch processing
    alert(`Processing ${batch.name} with ${batch.employees} employees...`);
    
    closeModal('batchProcessModal');
    
    // Simulate processing status update
    const batchCard = document.querySelector(`[onclick="processBatch('${batchKey}')"]`).closest('.batch-card');
    const statusBadge = batchCard.querySelector('.batch-status');
    statusBadge.textContent = 'Processing';
    statusBadge.className = 'batch-status status-processing';
}

function viewBatchDetails(batchKey) {
    // In real implementation, show detailed batch information
    alert(`View details for batch: ${batchKey}`);
}

function downloadBatchReport(batchKey) {
    const batch = batchesData[batchKey];
    // In real implementation, generate and download batch report
    alert(`Downloading report for ${batch.name}...`);
}

function showEligibilityCheck() {
    // Load eligibility data
    document.getElementById('eligibilityList').innerHTML = `
        <div class="loading-placeholder">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Loading employee eligibility data...</p>
        </div>
    `;
    
    document.getElementById('eligibilityModal').style.display = 'flex';
    
    // Mock data load
    setTimeout(() => {
        loadEligibilityList('all');
    }, 1000);
}

function loadEligibilityList(filter) {
    const sampleData = [
        {name: 'Juan Cruz', employeeId: '800001', site: 'CAO', monthsWorked: 12, amount: 45000, status: 'eligible'},
        {name: 'Maria Santos', employeeId: '200005', site: 'AMC NE', monthsWorked: 12, amount: 36000, status: 'eligible'},
        {name: 'Roberto Garcia', employeeId: '300012', site: 'Wise Buy Lucena', monthsWorked: 4, amount: 10000, status: 'prorated'},
        {name: 'Ana Lopez', employeeId: '400008', site: 'Wise Choice Malabon', monthsWorked: 0.5, amount: 0, status: 'ineligible'}
    ];
    
    let filteredData = sampleData;
    const listHtml = filteredData.map(emp => `
        <div class="eligibility-item ${emp.status}">
            <div class="employee-info">
                <div class="employee-name">${emp.name}</div>
                <div class="employee-id">${emp.employeeId}</div>
            </div>
            <div class="employee-site">${emp.site}</div>
            <div class="months-worked">${emp.monthsWorked} months</div>
            <div class="thirteenth-amount">₱${emp.amount.toLocaleString()}</div>
            <div class="eligibility-status status-${emp.status}">${emp.status}</div>
        </div>
    `).join('');
    
    document.getElementById('eligibilityList').innerHTML = listHtml;
}

function filterEligibilityList(filter) {
    loadEligibilityList(filter);
}

function exportEligibilityList() {
    // In real implementation, export eligibility list to Excel
    alert('Exporting eligibility list...');
}

function generatePreviewReport() {
    // In real implementation, generate preview report
    alert('Generating 13th month preview report...');
}

function showAllEmployees() {
    // In real implementation, show all employees in a separate page/modal
    alert('Showing all employees...');
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}
</script>

<?php include '../../includes/footer.php'; ?>