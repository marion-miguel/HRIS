<?php
// Payroll Management - Final Pay Calculation (Backpay)
// File: admin/pages/payroll/backpay.php

// Set page-specific variables
$pageTitle = 'Final Pay Calculation';
$currentPage = 'payroll';
$pageCss = ['forms', 'tables', 'payroll'];
$pageJs = ['main', 'payroll'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';

// Mock final pay calculations
$finalPayCalculations = [
    [
        'id' => 1,
        'employee_id' => '800025',
        'employee_name' => 'Carlos Rodriguez',
        'position' => 'Sales Associate',
        'site' => 'AMC NE',
        'last_working_date' => '2024-12-15',
        'resignation_date' => '2024-11-30',
        'monthly_salary' => 28000.00,
        'daily_rate' => 933.33,
        'worked_days' => 15,
        'unpaid_salary' => 14000.00,
        'pro_rated_13th_month' => 25666.67,
        'unused_sil' => 2800.00,
        'unused_vl' => 0.00,
        'outstanding_loans' => 5000.00,
        'other_deductions' => 0.00,
        'final_pay' => 37466.67,
        'status' => 'Calculated',
        'calculated_date' => '2024-12-16 10:30:00',
        'approval_status' => 'Pending'
    ],
    [
        'id' => 2,
        'employee_id' => '300018',
        'employee_name' => 'Lisa Chen',
        'position' => 'Admin Clerk',
        'site' => 'Wise Buy Lucena',
        'last_working_date' => '2024-12-10',
        'resignation_date' => '2024-11-25',
        'monthly_salary' => 22000.00,
        'daily_rate' => 733.33,
        'worked_days' => 10,
        'unpaid_salary' => 7333.33,
        'pro_rated_13th_month' => 20166.67,
        'unused_sil' => 1466.67,
        'unused_vl' => 0.00,
        'outstanding_loans' => 3000.00,
        'other_deductions' => 500.00,
        'final_pay' => 25466.67,
        'status' => 'Approved',
        'calculated_date' => '2024-12-11 14:20:00',
        'approval_status' => 'Approved'
    ],
    [
        'id' => 3,
        'employee_id' => '400032',
        'employee_name' => 'Michael Torres',
        'position' => 'Warehouse Staff',
        'site' => 'Wise Choice Malabon',
        'last_working_date' => '2024-12-20',
        'resignation_date' => '2024-12-05',
        'monthly_salary' => 25000.00,
        'daily_rate' => 833.33,
        'worked_days' => 20,
        'unpaid_salary' => 16666.67,
        'pro_rated_13th_month' => 22916.67,
        'unused_sil' => 2083.33,
        'unused_vl' => 0.00,
        'outstanding_loans' => 0.00,
        'other_deductions' => 200.00,
        'final_pay' => 41466.67,
        'status' => 'Ready for Payment',
        'calculated_date' => '2024-12-21 09:15:00',
        'approval_status' => 'Approved'
    ]
];

// Mock resignation workflow data
$resignationWorkflow = [
    'pending_clearances' => 8,
    'approved_clearances' => 15,
    'pending_final_pay' => 12,
    'processed_payments' => 23
];

// Form handling
$selectedEmployee = $_GET['employee_id'] ?? '';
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
                <span>Final Pay Calculation</span>
            </nav>
            <h1 class="page-title">Final Pay Calculation (Backpay)</h1>
            <p class="page-subtitle">Calculate and process final pay for resigned employees</p>
        </div>
        <div class="page-actions">
            <button type="button" class="btn btn-primary" onclick="showNewCalculation()">
                <i class="fas fa-plus"></i>
                New Calculation
            </button>
            <button type="button" class="btn btn-success" onclick="processPendingPayments()">
                <i class="fas fa-credit-card"></i>
                Process Payments
            </button>
        </div>
    </div>

    <!-- Resignation Workflow Summary -->
    <div class="workflow-summary">
        <h3>Resignation Workflow Status</h3>
        <div class="workflow-stats">
            <div class="workflow-stat">
                <div class="stat-icon pending">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number"><?php echo $resignationWorkflow['pending_clearances']; ?></div>
                    <div class="stat-label">Pending Clearances</div>
                </div>
            </div>
            
            <div class="workflow-stat">
                <div class="stat-icon success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number"><?php echo $resignationWorkflow['approved_clearances']; ?></div>
                    <div class="stat-label">Cleared Employees</div>
                </div>
            </div>
            
            <div class="workflow-stat">
                <div class="stat-icon warning">
                    <i class="fas fa-calculator"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number"><?php echo $resignationWorkflow['pending_final_pay']; ?></div>
                    <div class="stat-label">Pending Final Pay</div>
                </div>
            </div>
            
            <div class="workflow-stat">
                <div class="stat-icon completed">
                    <i class="fas fa-money-check"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number"><?php echo $resignationWorkflow['processed_payments']; ?></div>
                    <div class="stat-label">Processed Payments</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Final Pay Calculations Table -->
    <div class="content-section">
        <div class="table-container">
            <div class="table-header">
                <h3>Final Pay Calculations</h3>
                <div class="table-actions">
                    <div class="filter-group">
                        <select class="form-control" onchange="filterCalculations(this.value)">
                            <option value="">All Status</option>
                            <option value="calculated">Calculated</option>
                            <option value="approved">Approved</option>
                            <option value="ready">Ready for Payment</option>
                            <option value="processed">Processed</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline" onclick="exportCalculations()">
                        <i class="fas fa-download"></i>
                        Export
                    </button>
                </div>
            </div>
            
            <div class="table-wrapper">
                <table class="data-table" id="finalPayTable">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Last Working Date</th>
                            <th>Unpaid Salary</th>
                            <th>13th Month (Pro-rated)</th>
                            <th>Leave Credits</th>
                            <th>Deductions</th>
                            <th>Final Pay</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($finalPayCalculations as $calculation): ?>
                        <tr data-status="<?php echo strtolower(str_replace(' ', '', $calculation['status'])); ?>">
                            <td>
                                <div class="employee-info">
                                    <div class="employee-avatar">
                                        <?php echo strtoupper(substr($calculation['employee_name'], 0, 2)); ?>
                                    </div>
                                    <div class="employee-details">
                                        <div class="employee-name"><?php echo htmlspecialchars($calculation['employee_name']); ?></div>
                                        <div class="employee-meta">
                                            <span class="employee-id"><?php echo htmlspecialchars($calculation['employee_id']); ?></span>
                                            <span class="employee-site"><?php echo htmlspecialchars($calculation['site']); ?></span>
                                        </div>
                                        <div class="employee-position"><?php echo htmlspecialchars($calculation['position']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="date-info">
                                    <div class="last-date"><?php echo formatDate($calculation['last_working_date']); ?></div>
                                    <div class="worked-days"><?php echo $calculation['worked_days']; ?>days worked</div>
                                </div>
                            </td>
                            <td>
                                <div class="amount">₱<?php echo number_format($calculation['unpaid_salary']); ?></div>
                            </td>
                            <td>
                                <div class="amount">₱<?php echo number_format($calculation['pro_rated_13th_month']); ?></div>
                            </td>
                            <td>
                                <div class="leave-credits">
                                    <?php if ($calculation['unused_sil'] > 0): ?>
                                        <div class="credit-item">SIL: ₱<?php echo number_format($calculation['unused_sil']); ?></div>
                                    <?php endif; ?>
                                    <?php if ($calculation['unused_vl'] > 0): ?>
                                        <div class="credit-item">VL: ₱<?php echo number_format($calculation['unused_vl']); ?></div>
                                    <?php endif; ?>
                                    <?php if ($calculation['unused_sil'] == 0 && $calculation['unused_vl'] == 0): ?>
                                        <span class="text-muted">None</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="deductions">
                                    <?php if ($calculation['outstanding_loans'] > 0): ?>
                                        <div class="deduction-item">Loans: ₱<?php echo number_format($calculation['outstanding_loans']); ?></div>
                                    <?php endif; ?>
                                    <?php if ($calculation['other_deductions'] > 0): ?>
                                        <div class="deduction-item">Other: ₱<?php echo number_format($calculation['other_deductions']); ?></div>
                                    <?php endif; ?>
                                    <?php if ($calculation['outstanding_loans'] == 0 && $calculation['other_deductions'] == 0): ?>
                                        <span class="text-muted">None</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="final-pay-amount">₱<?php echo number_format($calculation['final_pay']); ?></div>
                            </td>
                            <td>
                                <div class="status-column">
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $calculation['status'])); ?>">
                                        <?php echo $calculation['status']; ?>
                                    </span>
                                    <div class="approval-status">
                                        <small><?php echo $calculation['approval_status']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline" 
                                            onclick="viewCalculationDetails(<?php echo $calculation['id']; ?>)"
                                            title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <?php if ($calculation['status'] === 'Calculated'): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-success" 
                                            onclick="approveCalculation(<?php echo $calculation['id']; ?>)"
                                            title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <?php endif; ?>
                                    
                                    <?php if ($calculation['status'] === 'Ready for Payment'): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-primary" 
                                            onclick="processPayment(<?php echo $calculation['id']; ?>)"
                                            title="Process Payment">
                                        <i class="fas fa-credit-card"></i>
                                    </button>
                                    <?php endif; ?>
                                    
                                    <button type="button" 
                                            class="btn btn-sm btn-outline" 
                                            onclick="downloadPayslip(<?php echo $calculation['id']; ?>)"
                                            title="Download Payslip">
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

    <!-- Final Pay Calculation Rules -->
    <div class="content-section">
        <div class="calculation-rules">
            <h3>Final Pay Calculation Components</h3>
            <div class="rules-grid">
                <div class="rule-card positive">
                    <h4><i class="fas fa-plus-circle"></i> Receivables</h4>
                    <ul>
                        <li><strong>Unpaid Salary:</strong> Pro-rated salary for days worked in final month</li>
                        <li><strong>13th Month Pay:</strong> Pro-rated based on months worked in current year</li>
                        <li><strong>Unused SIL:</strong> Cash conversion of unused Service Incentive Leave</li>
                        <li><strong>Unused VL/SL:</strong> Cash conversion if policy allows</li>
                        <li><strong>Other Benefits:</strong> Accrued allowances and bonuses</li>
                    </ul>
                </div>
                
                <div class="rule-card negative">
                    <h4><i class="fas fa-minus-circle"></i> Deductions</h4>
                    <ul>
                        <li><strong>Outstanding Loans:</strong> Company loans and cash advances</li>
                        <li><strong>Government Contributions:</strong> Unpaid SSS, PhilHealth, Pag-IBIG</li>
                        <li><strong>Tax Obligations:</strong> Withholding tax adjustments</li>
                        <li><strong>Company Property:</strong> Unreturned equipment or uniforms</li>
                        <li><strong>Other Obligations:</strong> Damages, shortages, or penalties</li>
                    </ul>
                </div>
                
                <div class="rule-card info">
                    <h4><i class="fas fa-info-circle"></i> Payment Schedule</h4>
                    <ul>
                        <li>Final pay processed <strong>one month after last working day</strong></li>
                        <li>All clearances must be completed before processing</li>
                        <li>Payment via bank transfer or cash (based on employee preference)</li>
                        <li>BIR Form 2316 (Certificate of Compensation) issued</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Calculation Modal -->
<div id="newCalculationModal" class="modal modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Calculate Final Pay</h3>
            <button type="button" class="modal-close" onclick="closeModal('newCalculationModal')">&times;</button>
        </div>
        <form id="finalPayForm">
            <div class="modal-body">
                <div class="form-section">
                    <h4>Employee Information</h4>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Employee</label>
                            <select class="form-control" name="employee_id" required>
                                <option value="">Select Employee</option>
                                <option value="800025">Carlos Rodriguez - 800025</option>
                                <option value="300018">Lisa Chen - 300018</option>
                                <option value="400032">Michael Torres - 400032</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Last Working Date</label>
                            <input type="date" class="form-control" name="last_working_date" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Resignation Date</label>
                            <input type="date" class="form-control" name="resignation_date" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h4>Salary Information</h4>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Monthly Salary</label>
                            <div class="input-group">
                                <span class="input-prefix">₱</span>
                                <input type="number" class="form-control" name="monthly_salary" step="0.01" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Days Worked (Final Month)</label>
                            <input type="number" class="form-control" name="worked_days" min="0" max="31" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h4>Leave Credits</h4>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Unused SIL (Days)</label>
                            <input type="number" class="form-control" name="unused_sil_days" step="0.5" min="0" value="0">
                        </div>
                        
                        <div class="form-group">
                            <label>Unused VL (Days)</label>
                            <input type="number" class="form-control" name="unused_vl_days" step="0.5" min="0" value="0">
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h4>Deductions</h4>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Outstanding Loans</label>
                            <div class="input-group">
                                <span class="input-prefix">₱</span>
                                <input type="number" class="form-control" name="outstanding_loans" step="0.01" min="0" value="0">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Other Deductions</label>
                            <div class="input-group">
                                <span class="input-prefix">₱</span>
                                <input type="number" class="form-control" name="other_deductions" step="0.01" min="0" value="0">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="calculation-preview" id="calculationPreview" style="display: none;">
                    <h4>Calculation Preview</h4>
                    <div class="preview-table">
                        <!-- Preview will be populated by JavaScript -->
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="calculatePreview()">
                    <i class="fas fa-calculator"></i>
                    Calculate Preview
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Save Calculation
                </button>
                <button type="button" class="btn btn-outline" onclick="closeModal('newCalculationModal')">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Final pay calculation JavaScript
document.addEventListener('DOMContentLoaded', function() {
    initializeFinalPayCalculation();
});

function initializeFinalPayCalculation() {
    // Initialize form calculations
    const form = document.getElementById('finalPayForm');
    if (form) {
        form.addEventListener('input', calculatePreview);
    }
}

function showNewCalculation() {
    document.getElementById('newCalculationModal').style.display = 'flex';
}

function calculatePreview() {
    const form = document.getElementById('finalPayForm');
    const formData = new FormData(form);
    
    const monthlySalary = parseFloat(formData.get('monthly_salary')) || 0;
    const workedDays = parseFloat(formData.get('worked_days')) || 0;
    const unusedSilDays = parseFloat(formData.get('unused_sil_days')) || 0;
    const unusedVlDays = parseFloat(formData.get('unused_vl_days')) || 0;
    const outstandingLoans = parseFloat(formData.get('outstanding_loans')) || 0;
    const otherDeductions = parseFloat(formData.get('other_deductions')) || 0;
    
    if (monthlySalary > 0) {
        const dailyRate = monthlySalary / 30;
        const unpaidSalary = dailyRate * workedDays;
        const proRated13th = (monthlySalary * 11) / 12; // Assuming 11 months worked
        const unusedSilAmount = dailyRate * unusedSilDays;
        const unusedVlAmount = dailyRate * unusedVlDays;
        
        const totalReceivables = unpaidSalary + proRated13th + unusedSilAmount + unusedVlAmount;
        const totalDeductions = outstandingLoans + otherDeductions;
        const finalPay = totalReceivables - totalDeductions;
        
        const preview = document.getElementById('calculationPreview');
        preview.innerHTML = `
            <h4>Calculation Preview</h4>
            <div class="preview-table">
                <div class="preview-section receivables">
                    <h5>Receivables</h5>
                    <div class="preview-row">
                        <span>Unpaid Salary (${workedDays} days):</span>
                        <span>₱${unpaidSalary.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                    <div class="preview-row">
                        <span>Pro-rated 13th Month:</span>
                        <span>₱${proRated13th.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                    <div class="preview-row">
                        <span>Unused SIL (${unusedSilDays} days):</span>
                        <span>₱${unusedSilAmount.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                    <div class="preview-row">
                        <span>Unused VL (${unusedVlDays} days):</span>
                        <span>₱${unusedVlAmount.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                    <div class="preview-row total">
                        <span>Total Receivables:</span>
                        <span>₱${totalReceivables.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                </div>
                
                <div class="preview-section deductions">
                    <h5>Deductions</h5>
                    <div class="preview-row">
                        <span>Outstanding Loans:</span>
                        <span>₱${outstandingLoans.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                    <div class="preview-row">
                        <span>Other Deductions:</span>
                        <span>₱${otherDeductions.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                    <div class="preview-row total">
                        <span>Total Deductions:</span>
                        <span>₱${totalDeductions.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                </div>
                
                <div class="preview-section final">
                    <div class="preview-row final-amount">
                        <span>Final Pay:</span>
                        <span>₱${finalPay.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                </div>
            </div>
        `;
        preview.style.display = 'block';
    }
}

function viewCalculationDetails(calculationId) {
    // In real implementation, show detailed calculation breakdown
    alert(`View calculation details for ID: ${calculationId}`);
}

function approveCalculation(calculationId) {
    if (confirm('Approve this final pay calculation?')) {
        // In real implementation, update approval status
        alert(`Calculation ${calculationId} approved`);
        
        // Update UI
        const row = document.querySelector(`tr button[onclick="approveCalculation(${calculationId})"]`).closest('tr');
        const statusBadge = row.querySelector('.status-badge');
        statusBadge.textContent = 'Approved';
        statusBadge.className = 'status-badge status-approved';
    }
}

function processPayment(calculationId) {
    if (confirm('Process payment for this final pay calculation?')) {
        // In real implementation, initiate payment processing
        alert(`Processing payment for calculation ${calculationId}`);
    }
}

function downloadPayslip(calculationId) {
    // In real implementation, generate and download final pay slip
    alert(`Downloading payslip for calculation ${calculationId}`);
}

function filterCalculations(status) {
    const rows = document.querySelectorAll('#finalPayTable tbody tr');
    
    rows.forEach(row => {
        if (status === '' || row.dataset.status === status.toLowerCase()) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function exportCalculations() {
    // In real implementation, export calculations to Excel
    alert('Exporting final pay calculations...');
}

function processPendingPayments() {
    // In real implementation, batch process pending payments
    alert('Processing all pending payments...');
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Form submission
document.getElementById('finalPayForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // In real implementation, save calculation
    alert('Final pay calculation saved successfully!');
    closeModal('newCalculationModal');
    
    // Refresh page to show new calculation
    window.location.reload();
});
</script>

<?php include '../../includes/footer.php'; ?>