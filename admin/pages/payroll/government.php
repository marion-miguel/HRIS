<?php
// Payroll Management - Government Contributions
// File: admin/pages/payroll/government.php

// Set page-specific variables
$pageTitle = 'Government Contributions & Reports';
$currentPage = 'payroll';
$pageCss = ['forms', 'tables', 'payroll'];
$pageJs = ['main', 'payroll'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';

// Current government contribution rates
$govRates = [
    'sss' => [
        'name' => 'Social Security System',
        'employee_rate' => 4.5,
        'employer_rate' => 9.5,
        'total_rate' => 14.0,
        'min_salary' => 4000.00,
        'max_salary' => 30000.00,
        'last_updated' => '2024-01-01'
    ],
    'philhealth' => [
        'name' => 'Philippine Health Insurance Corporation',
        'employee_rate' => 2.25,
        'employer_rate' => 2.25,
        'total_rate' => 4.5,
        'min_salary' => 10000.00,
        'max_salary' => 100000.00,
        'last_updated' => '2024-01-01'
    ],
    'pagibig' => [
        'name' => 'Home Development Mutual Fund',
        'employee_rate' => 2.0,
        'employer_rate' => 2.0,
        'total_rate' => 4.0,
        'min_salary' => 1500.00,
        'max_salary' => 5000.00,
        'last_updated' => '2024-01-01'
    ]
];

// Mock monthly contribution summary
$contributionSummary = [
    'sss' => [
        'employee_contributions' => 156750.00,
        'employer_contributions' => 331125.00,
        'total_contributions' => 487875.00,
        'employees_covered' => 847
    ],
    'philhealth' => [
        'employee_contributions' => 78375.00,
        'employer_contributions' => 78375.00,
        'total_contributions' => 156750.00,
        'employees_covered' => 847
    ],
    'pagibig' => [
        'employee_contributions' => 69700.00,
        'employer_contributions' => 69700.00,
        'total_contributions' => 139400.00,
        'employees_covered' => 847
    ]
];

// Mock BIR withholding tax data
$birData = [
    'total_withheld' => 2450000.00,
    'employees_taxable' => 723,
    'tax_exempt' => 124,
    'average_tax' => 3387.83
];

// Mock remittance schedule
$remittanceSchedule = [
    [
        'agency' => 'SSS',
        'due_date' => '2024-12-30',
        'amount' => 487875.00,
        'status' => 'pending',
        'reference' => 'SSS-122024'
    ],
    [
        'agency' => 'PhilHealth',
        'due_date' => '2024-12-30',
        'amount' => 156750.00,
        'status' => 'pending',
        'reference' => 'PH-122024'
    ],
    [
        'agency' => 'Pag-IBIG',
        'due_date' => '2024-12-30',
        'amount' => 139400.00,
        'status' => 'pending',
        'reference' => 'HDMF-122024'
    ],
    [
        'agency' => 'BIR',
        'due_date' => '2025-01-10',
        'amount' => 2450000.00,
        'status' => 'pending',
        'reference' => 'BIR-122024'
    ]
];

// Calculate totals
$totalContributions = array_sum(array_column($contributionSummary, 'total_contributions')) + $birData['total_withheld'];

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
                <span>Government Contributions</span>
            </nav>
            <h1 class="page-title">Government Contributions & Reports</h1>
            <p class="page-subtitle">Manage government contributions and generate compliance reports</p>
        </div>
        <div class="page-actions">
            <button type="button" class="btn btn-primary" onclick="generateAllReports()">
                <i class="fas fa-file-alt"></i>
                Generate All Reports
            </button>
            <button type="button" class="btn btn-success" onclick="processRemittances()">
                <i class="fas fa-money-check"></i>
                Process Remittances
            </button>
        </div>
    </div>

    <!-- Contribution Overview -->
    <div class="contribution-overview">
        <div class="overview-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">847</div>
                    <div class="stat-label">Covered Employees</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">₱<?php echo number_format(array_sum(array_column($contributionSummary, 'total_contributions')) / 1000, 0); ?>K</div>
                    <div class="stat-label">Total Contributions</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">₱<?php echo number_format($birData['total_withheld'] / 1000, 0); ?>K</div>
                    <div class="stat-label">Withholding Tax</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">₱<?php echo number_format($totalContributions / 1000, 0); ?>K</div>
                    <div class="stat-label">Total Obligations</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Government Rates Configuration -->
    <div class="content-section">
        <div class="rates-configuration">
            <h3>Current Government Contribution Rates</h3>
            <p>Configure and maintain current government contribution rates and brackets</p>
            
            <div class="rates-grid">
                <?php foreach ($govRates as $agency => $rate): ?>
                <div class="rate-card">
                    <div class="rate-header">
                        <h4><?php echo $rate['name']; ?></h4>
                        <span class="rate-status current">Current</span>
                    </div>
                    
                    <div class="rate-details">
                        <div class="rate-breakdown">
                            <div class="rate-row">
                                <span class="rate-label">Employee Share:</span>
                                <span class="rate-value"><?php echo $rate['employee_rate']; ?>%</span>
                            </div>
                            <div class="rate-row">
                                <span class="rate-label">Employer Share:</span>
                                <span class="rate-value"><?php echo $rate['employer_rate']; ?>%</span>
                            </div>
                            <div class="rate-row total">
                                <span class="rate-label">Total Rate:</span>
                                <span class="rate-value"><?php echo $rate['total_rate']; ?>%</span>
                            </div>
                        </div>
                        
                        <div class="rate-brackets">
                            <div class="bracket-item">
                                <span class="bracket-label">Minimum Salary:</span>
                                <span class="bracket-value">₱<?php echo number_format($rate['min_salary']); ?></span>
                            </div>
                            <div class="bracket-item">
                                <span class="bracket-label">Maximum Salary:</span>
                                <span class="bracket-value">₱<?php echo number_format($rate['max_salary']); ?></span>
                            </div>
                        </div>
                        
                        <div class="rate-meta">
                            <small>Last updated: <?php echo formatDate($rate['last_updated']); ?></small>
                        </div>
                    </div>
                    
                    <div class="rate-actions">
                        <button type="button" class="btn btn-sm btn-primary" onclick="editRate('<?php echo $agency; ?>')">
                            <i class="fas fa-edit"></i>
                            Edit Rates
                        </button>
                        <button type="button" class="btn btn-sm btn-outline" onclick="viewRateHistory('<?php echo $agency; ?>')">
                            <i class="fas fa-history"></i>
                            History
                        </button>
                    </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Monthly Contribution Summary -->
    <div class="content-section">
        <div class="contribution-summary">
            <h3>Monthly Contribution Summary</h3>
            <p>Current month contribution breakdown by agency</p>
            
            <div class="summary-grid">
                <?php foreach ($contributionSummary as $agency => $summary): ?>
                <div class="summary-card">
                    <div class="summary-header">
                        <h4><?php echo strtoupper($agency); ?></h4>
                        <span class="covered-employees"><?php echo $summary['employees_covered']; ?> employees</span>
                    </div>
                    
                    <div class="summary-amounts">
                        <div class="amount-row employee">
                            <span class="amount-label">Employee Contributions:</span>
                            <span class="amount-value">₱<?php echo number_format($summary['employee_contributions']); ?></span>
                        </div>
                        <div class="amount-row employer">
                            <span class="amount-label">Employer Contributions:</span>
                            <span class="amount-value">₱<?php echo number_format($summary['employer_contributions']); ?></span>
                        </div>
                        <div class="amount-row total">
                            <span class="amount-label">Total Amount:</span>
                            <span class="amount-value">₱<?php echo number_format($summary['total_contributions']); ?></span>
                        </div>
                    </div>
                    
                    <div class="summary-actions">
                        <button type="button" class="btn btn-sm btn-outline" onclick="viewDetailedReport('<?php echo $agency; ?>')">
                            <i class="fas fa-eye"></i>
                            View Details
                        </button>
                        <button type="button" class="btn btn-sm btn-primary" onclick="generateReport('<?php echo $agency; ?>')">
                            <i class="fas fa-download"></i>
                            Generate Report
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- BIR Tax Summary -->
                <div class="summary-card bir">
                    <div class="summary-header">
                        <h4>BIR WITHHOLDING TAX</h4>
                        <span class="covered-employees"><?php echo $birData['employees_taxable']; ?> taxable employees</span>
                    </div>
                    
                    <div class="summary-amounts">
                        <div class="amount-row">
                            <span class="amount-label">Total Withheld:</span>
                            <span class="amount-value">₱<?php echo number_format($birData['total_withheld']); ?></span>
                        </div>
                        <div class="amount-row">
                            <span class="amount-label">Tax Exempt:</span>
                            <span class="amount-value"><?php echo $birData['tax_exempt']; ?> employees</span>
                        </div>
                        <div class="amount-row">
                            <span class="amount-label">Average Tax:</span>
                            <span class="amount-value">₱<?php echo number_format($birData['average_tax']); ?></span>
                        </div>
                    </div>
                    
                    <div class="summary-actions">
                        <button type="button" class="btn btn-sm btn-outline" onclick="viewDetailedReport('bir')">
                            <i class="fas fa-eye"></i>
                            View Details
                        </button>
                        <button type="button" class="btn btn-sm btn-primary" onclick="generateReport('bir')">
                            <i class="fas fa-download"></i>
                            Generate Report
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Remittance Schedule -->
    <div class="content-section">
        <div class="table-container">
            <div class="table-header">
                <h3>Remittance Schedule</h3>
                <p>Government contribution remittance due dates and amounts</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-sm btn-success" onclick="markAllPaid()">
                        <i class="fas fa-check-double"></i>
                        Mark All as Paid
                    </button>
                    <button type="button" class="btn btn-sm btn-outline" onclick="exportRemittanceSchedule()">
                        <i class="fas fa-download"></i>
                        Export Schedule
                    </button>
                </div>
            </div>
            
            <div class="table-wrapper">
                <table class="data-table" id="remittanceTable">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAllRemittances">
                            </th>
                            <th>Agency</th>
                            <th>Due Date</th>
                            <th>Amount</th>
                            <th>Reference Number</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($remittanceSchedule as $remittance): ?>
                        <tr data-agency="<?php echo strtolower($remittance['agency']); ?>">
                            <td>
                                <input type="checkbox" name="selected_remittances[]" value="<?php echo $remittance['reference']; ?>">
                            </td>
                            <td>
                                <div class="agency-info">
                                    <div class="agency-name"><?php echo htmlspecialchars($remittance['agency']); ?></div>
                                </div>
                            </td>
                            <td>
                                <div class="due-date <?php echo (strtotime($remittance['due_date']) < time()) ? 'overdue' : ''; ?>">
                                    <?php echo formatDate($remittance['due_date']); ?>
                                    <?php if (strtotime($remittance['due_date']) < time()): ?>
                                        <span class="overdue-label">OVERDUE</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="remittance-amount">₱<?php echo number_format($remittance['amount']); ?></div>
                            </td>
                            <td>
                                <div class="reference-number"><?php echo htmlspecialchars($remittance['reference']); ?></div>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $remittance['status']; ?>">
                                    <?php echo ucfirst($remittance['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($remittance['status'] === 'pending'): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-success" 
                                            onclick="markAsPaid('<?php echo $remittance['reference']; ?>')"
                                            title="Mark as Paid">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <?php endif; ?>
                                    
                                    <button type="button" 
                                            class="btn btn-sm btn-outline" 
                                            onclick="viewRemittanceDetails('<?php echo $remittance['reference']; ?>')"
                                            title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <button type="button" 
                                            class="btn btn-sm btn-primary" 
                                            onclick="downloadRemittanceForm('<?php echo $remittance['reference']; ?>')"
                                            title="Download Form">
                                        <i class="fas fa-download"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Compliance Reports Section -->
    <div class="content-section">
        <div class="compliance-reports">
            <h3>Compliance Reports</h3>
            <p>Generate required government compliance reports</p>
            
            <div class="reports-grid">
                <div class="report-card">
                    <div class="report-header">
                        <h4><i class="fas fa-file-alt"></i> SSS Reports</h4>
                    </div>
                    <div class="report-content">
                        <ul class="report-list">
                            <li>Monthly SSS Contributions (R-3)</li>
                            <li>SSS Employee Data Record (R-1A)</li>
                            <li>SSS Loan Payment Record</li>
                            <li>Quarterly Collection List</li>
                        </ul>
                    </div>
                    <div class="report-actions">
                        <button type="button" class="btn btn-sm btn-primary" onclick="generateSSS Reports()">
                            <i class="fas fa-download"></i>
                            Generate All
                        </button>
                    </div>
                </div>
                
                <div class="report-card">
                    <div class="report-header">
                        <h4><i class="fas fa-file-alt"></i> PhilHealth Reports</h4>
                    </div>
                    <div class="report-content">
                        <ul class="report-list">
                            <li>Monthly Premium Payment (RF-1)</li>
                            <li>Employee Registration Form (RF-1A)</li>
                            <li>Premium Contribution Report</li>
                            <li>Member Data Record</li>
                        </ul>
                    </div>
                    <div class="report-actions">
                        <button type="button" class="btn btn-sm btn-primary" onclick="generatePhilHealthReports()">
                            <i class="fas fa-download"></i>
                            Generate All
                        </button>
                    </div>
                </div>
                
                <div class="report-card">
                    <div class="report-header">
                        <h4><i class="fas fa-file-alt"></i> Pag-IBIG Reports</h4>
                    </div>
                    <div class="report-content">
                        <ul class="report-list">
                            <li>Monthly Collection List (MCL)</li>
                            <li>Member Data Form (MDF)</li>
                            <li>Provident Benefit Claim</li>
                            <li>Annual Contribution Report</li>
                        </ul>
                    </div>
                    <div class="report-actions">
                        <button type="button" class="btn btn-sm btn-primary" onclick="generatePagIBIGReports()">
                            <i class="fas fa-download"></i>
                            Generate All
                        </button>
                    </div>
                </div>
                
                <div class="report-card">
                    <div class="report-header">
                        <h4><i class="fas fa-file-alt"></i> BIR Reports</h4>
                    </div>
                    <div class="report-content">
                        <ul class="report-list">
                            <li>Monthly Withholding Tax Return (1601C)</li>
                            <li>Annual Information Return (1604CF)</li>
                            <li>Certificate of Compensation (2316)</li>
                            <li>Alphalist of Employees</li>
                        </ul>
                    </div>
                    <div class="report-actions">
                        <button type="button" class="btn btn-sm btn-primary" onclick="generateBIRReports()">
                            <i class="fas fa-download"></i>
                            Generate All
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Rate Modal -->
<div id="editRateModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Government Contribution Rate</h3>
            <button type="button" class="modal-close" onclick="closeModal('editRateModal')">&times;</button>
        </div>
        <form id="editRateForm">
            <div class="modal-body">
                <div class="agency-info" id="agencyInfo">
                    <!-- Agency info will be populated by JavaScript -->
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Employee Rate (%)</label>
                        <input type="number" id="employeeRate" class="form-control" step="0.01" min="0" max="100" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Employer Rate (%)</label>
                        <input type="number" id="employerRate" class="form-control" step="0.01" min="0" max="100" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Minimum Salary (₱)</label>
                        <input type="number" id="minSalary" class="form-control" step="0.01" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Maximum Salary (₱)</label>
                        <input type="number" id="maxSalary" class="form-control" step="0.01" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Effective Date</label>
                        <input type="date" id="effectiveDate" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Reason for Change</label>
                    <textarea id="changeReason" class="form-control" rows="3" placeholder="Government advisory reference, policy change, etc."></textarea>
                </div>
                
                <div class="rate-preview" id="ratePreview">
                    <h4>Rate Preview</h4>
                    <div class="preview-calculations">
                        <!-- Calculation preview will be shown here -->
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Update Rates
                </button>
                <button type="button" class="btn btn-outline" onclick="closeModal('editRateModal')">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Detailed Report Modal -->
<div id="detailedReportModal" class="modal modal-xl">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Detailed Contribution Report</h3>
            <button type="button" class="modal-close" onclick="closeModal('detailedReportModal')">&times;</button>
        </div>
        <div class="modal-body" id="detailedReportContent">
            <!-- Content will be loaded by JavaScript -->
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="exportDetailedReport()">
                <i class="fas fa-download"></i>
                Export to Excel
            </button>
            <button type="button" class="btn btn-outline" onclick="closeModal('detailedReportModal')">
                Close
            </button>
        </div>
    </div>
</div>

<script>
// Government contributions JavaScript
const govRatesData = <?php echo json_encode($govRates); ?>;

document.addEventListener('DOMContentLoaded', function() {
    initializeGovernmentContributions();
});

function initializeGovernmentContributions() {
    // Handle select all functionality for remittances
    const selectAllCheckbox = document.getElementById('selectAllRemittances');
    const remittanceCheckboxes = document.querySelectorAll('input[name="selected_remittances[]"]');
    
    selectAllCheckbox.addEventListener('change', function() {
        remittanceCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
    
    // Initialize form calculations
    const rateForm = document.getElementById('editRateForm');
    if (rateForm) {
        rateForm.addEventListener('input', calculateRatePreview);
    }
}

function editRate(agency) {
    const rateData = govRatesData[agency];
    if (!rateData) return;
    
    // Populate agency info
    document.getElementById('agencyInfo').innerHTML = `
        <div class="editing-agency">
            <h4>${rateData.name}</h4>
            <p>Currently: ${rateData.employee_rate}% (Employee) + ${rateData.employer_rate}% (Employer) = ${rateData.total_rate}% (Total)</p>
        </div>
    `;
    
    // Populate form fields
    document.getElementById('employeeRate').value = rateData.employee_rate;
    document.getElementById('employerRate').value = rateData.employer_rate;
    document.getElementById('minSalary').value = rateData.min_salary;
    document.getElementById('maxSalary').value = rateData.max_salary;
    document.getElementById('effectiveDate').value = new Date().toISOString().split('T')[0];
    
    // Store agency for form submission
    document.getElementById('editRateForm').dataset.agency = agency;
    
    calculateRatePreview();
    document.getElementById('editRateModal').style.display = 'flex';
}

function calculateRatePreview() {
    const employeeRate = parseFloat(document.getElementById('employeeRate').value) || 0;
    const employerRate = parseFloat(document.getElementById('employerRate').value) || 0;
    const minSalary = parseFloat(document.getElementById('minSalary').value) || 0;
    const maxSalary = parseFloat(document.getElementById('maxSalary').value) || 0;
    
    const totalRate = employeeRate + employerRate;
    const sampleSalary = 30000; // Sample calculation
    const employeeContribution = (sampleSalary * employeeRate) / 100;
    const employerContribution = (sampleSalary * employerRate) / 100;
    const totalContribution = employeeContribution + employerContribution;
    
    document.getElementById('ratePreview').innerHTML = `
        <h4>Rate Preview</h4>
        <div class="preview-calculations">
            <div class="preview-item">
                <span>Total Rate:</span>
                <span>${totalRate.toFixed(2)}%</span>
            </div>
            <div class="preview-section">
                <h5>Sample Calculation (₱${sampleSalary.toLocaleString()} salary):</h5>
                <div class="preview-item">
                    <span>Employee Contribution:</span>
                    <span>₱${employeeContribution.toLocaleString()}</span>
                </div>
                <div class="preview-item">
                    <span>Employer Contribution:</span>
                    <span>₱${employerContribution.toLocaleString()}</span>
                </div>
                <div class="preview-item total">
                    <span>Total Contribution:</span>
                    <span>₱${totalContribution.toLocaleString()}</span>
                </div>
            </div>
            <div class="preview-section">
                <h5>Salary Brackets:</h5>
                <div class="preview-item">
                    <span>Minimum Salary:</span>
                    <span>₱${minSalary.toLocaleString()}</span>
                </div>
                <div class="preview-item">
                    <span>Maximum Salary:</span>
                    <span>₱${maxSalary.toLocaleString()}</span>
                </div>
            </div>
        </div>
    `;
}

function viewRateHistory(agency) {
    // Show rate history modal
    alert(`View rate history for ${agency.toUpperCase()}`);
}

function viewDetailedReport(agency) {
    document.getElementById('detailedReportContent').innerHTML = `
        <div class="loading-placeholder">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Loading detailed ${agency.toUpperCase()} report...</p>
        </div>
    `;
    
    document.getElementById('detailedReportModal').style.display = 'flex';
    
    // Mock data load
    setTimeout(() => {
        document.getElementById('detailedReportContent').innerHTML = `
            <div class="detailed-report-content">
                <div class="report-header">
                    <h4>${agency.toUpperCase()} Contribution Details</h4>
                    <p>Monthly breakdown by employee and site</p>
                </div>
                
                <div class="report-summary">
                    <div class="summary-stats">
                        <div class="stat-item">
                            <label>Total Employees:</label>
                            <span>847</span>
                        </div>
                        <div class="stat-item">
                            <label>Total Contributions:</label>
                            <span>₱487,875.00</span>
                        </div>
                        <div class="stat-item">
                            <label>Employee Share:</label>
                            <span>₱156,750.00</span>
                        </div>
                        <div class="stat-item">
                            <label>Employer Share:</label>
                            <span>₱331,125.00</span>
                        </div>
                    </div>
                </div>
                
                <div class="report-table-container">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Site</th>
                                <th>Basic Salary</th>
                                <th>Employee Contribution</th>
                                <th>Employer Contribution</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>800001</td>
                                <td>Juan Cruz</td>
                                <td>CAO</td>
                                <td>₱45,000.00</td>
                                <td>₱2,025.00</td>
                                <td>₱4,275.00</td>
                                <td>₱6,300.00</td>
                            </tr>
                            <!-- More rows would be shown in real implementation -->
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }, 1500);
}

function generateReport(agency) {
    alert(`Generating ${agency.toUpperCase()} contribution report...`);
}

function markAsPaid(reference) {
    if (confirm(`Mark remittance ${reference} as paid?`)) {
        // Update remittance status
        const row = document.querySelector(`input[value="${reference}"]`).closest('tr');
        const statusBadge = row.querySelector('.status-badge');
        statusBadge.textContent = 'Paid';
        statusBadge.className = 'status-badge status-paid';
        
        alert(`Remittance ${reference} marked as paid`);
    }
}

function viewRemittanceDetails(reference) {
    alert(`View remittance details for ${reference}`);
}

function downloadRemittanceForm(reference) {
    alert(`Downloading remittance form for ${reference}`);
}

function markAllPaid() {
    const selectedCheckboxes = document.querySelectorAll('input[name="selected_remittances[]"]:checked');
    if (selectedCheckboxes.length === 0) {
        alert('Please select remittances to mark as paid');
        return;
    }
    
    if (confirm(`Mark ${selectedCheckboxes.length} remittances as paid?`)) {
        selectedCheckboxes.forEach(checkbox => {
            const reference = checkbox.value;
            markAsPaid(reference);
        });
    }
}

function processRemittances() {
    alert('Processing all pending remittances...');
}

function generateAllReports() {
    if (confirm('Generate all government compliance reports? This may take several minutes.')) {
        alert('Generating all reports...');
    }
}

function generateSSSReports() {
    alert('Generating SSS reports...');
}

function generatePhilHealthReports() {
    alert('Generating PhilHealth reports...');
}

function generatePagIBIGReports() {
    alert('Generating Pag-IBIG reports...');
}

function generateBIRReports() {
    alert('Generating BIR reports...');
}

function exportRemittanceSchedule() {
    alert('Exporting remittance schedule...');
}

function exportDetailedReport() {
    alert('Exporting detailed report to Excel...');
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

// Form submission
document.getElementById('editRateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const agency = this.dataset.agency;
    const employeeRate = document.getElementById('employeeRate').value;
    const employerRate = document.getElementById('employerRate').value;
    const effectiveDate = document.getElementById('effectiveDate').value;
    const reason = document.getElementById('changeReason').value;
    
    if (confirm(`Update ${agency.toUpperCase()} contribution rates?\n\nNew rates will be: ${employeeRate}% (Employee) + ${employerRate}% (Employer)\nEffective: ${effectiveDate}`)) {
        // In real implementation, save rate changes
        alert('Government contribution rates updated successfully!');
        closeModal('editRateModal');
        
        // Refresh page to show updated rates
        window.location.reload();
    }
});
</script>

<?php include '../../includes/footer.php'; ?>