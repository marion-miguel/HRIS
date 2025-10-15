<?php
// Payroll Management - Deduction Management
// File: admin/pages/payroll/deductions.php

// Set page-specific variables
$pageTitle = 'Deduction Management';
$currentPage = 'payroll';
$pageCss = ['forms', 'tables', 'payroll'];
$pageJs = ['main', 'payroll'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';

// Mock deduction types
$deductionTypes = [
    'mandatory' => [
        'name' => 'Mandatory Deductions',
        'items' => [
            ['id' => 'sss', 'name' => 'SSS Contribution', 'type' => 'percentage', 'value' => 4.5, 'status' => 'active'],
            ['id' => 'philhealth', 'name' => 'PhilHealth Contribution', 'type' => 'percentage', 'value' => 2.25, 'status' => 'active'],
            ['id' => 'pagibig', 'name' => 'Pag-IBIG Contribution', 'type' => 'percentage', 'value' => 2.0, 'status' => 'active'],
            ['id' => 'withholding_tax', 'name' => 'Withholding Tax', 'type' => 'tax_table', 'value' => 0, 'status' => 'active']
        ]
    ],
    'voluntary' => [
        'name' => 'Voluntary Deductions',
        'items' => [
            ['id' => 'company_loan', 'name' => 'Company Loan', 'type' => 'fixed', 'value' => 0, 'status' => 'active'],
            ['id' => 'cash_advance', 'name' => 'Cash Advance', 'type' => 'fixed', 'value' => 0, 'status' => 'active'],
            ['id' => 'uniform', 'name' => 'Uniform Deduction', 'type' => 'fixed', 'value' => 500, 'status' => 'active'],
            ['id' => 'canteen', 'name' => 'Canteen Deduction', 'type' => 'fixed', 'value' => 0, 'status' => 'active']
        ]
    ],
    'benefits' => [
        'name' => 'Benefits Deductions',
        'items' => [
            ['id' => 'hmo', 'name' => 'HMO Premium', 'type' => 'fixed', 'value' => 150, 'status' => 'active'],
            ['id' => 'life_insurance', 'name' => 'Life Insurance', 'type' => 'percentage', 'value' => 0.5, 'status' => 'active'],
            ['id' => 'savings_fund', 'name' => 'Employee Savings Fund', 'type' => 'fixed', 'value' => 500, 'status' => 'active']
        ]
    ]
];

// Mock employee deduction schedules
$employeeDeductions = [
    [
        'employee_id' => '800001',
        'employee_name' => 'Juan Cruz',
        'site' => 'CAO',
        'basic_salary' => 45000.00,
        'deductions' => [
            'sss' => 2025.00,
            'philhealth' => 1012.50,
            'pagibig' => 900.00,
            'withholding_tax' => 4500.00,
            'company_loan' => 2500.00,
            'hmo' => 150.00,
            'savings_fund' => 500.00
        ],
        'total_deductions' => 11587.50,
        'net_pay' => 33412.50,
        'status' => 'approved'
    ],
    [
        'employee_id' => '200005',
        'employee_name' => 'Maria Santos',
        'site' => 'AMC NE',
        'basic_salary' => 35000.00,
        'deductions' => [
            'sss' => 1575.00,
            'philhealth' => 787.50,
            'pagibig' => 700.00,
            'withholding_tax' => 2800.00,
            'cash_advance' => 1000.00,
            'hmo' => 150.00,
            'uniform' => 500.00
        ],
        'total_deductions' => 7512.50,
        'net_pay' => 27487.50,
        'status' => 'pending'
    ],
    [
        'employee_id' => '300012',
        'employee_name' => 'Roberto Garcia',
        'site' => 'Wise Buy Lucena',
        'basic_salary' => 28000.00,
        'deductions' => [
            'sss' => 1260.00,
            'philhealth' => 630.00,
            'pagibig' => 560.00,
            'withholding_tax' => 1680.00,
            'hmo' => 150.00,
            'canteen' => 300.00
        ],
        'total_deductions' => 4580.00,
        'net_pay' => 23420.00,
        'status' => 'approved'
    ]
];

// Calculate summary statistics
$totalEmployees = count($employeeDeductions);
$totalGross = array_sum(array_column($employeeDeductions, 'basic_salary'));
$totalDeductions = array_sum(array_column($employeeDeductions, 'total_deductions'));
$totalNet = array_sum(array_column($employeeDeductions, 'net_pay'));

// Form handling
$action = $_POST['action'] ?? '';
$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'update_deduction_rates') {
        // Handle deduction rate updates
        $success = true;
    }
}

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
                <span>Deduction Management</span>
            </nav>
            <h1 class="page-title">Deduction Management</h1>
            <p class="page-subtitle">Configure and monitor payroll deductions across all employees</p>
        </div>
        <div class="page-actions">
            <button type="button" class="btn btn-primary" onclick="showBulkDeductionModal()">
                <i class="fas fa-users"></i>
                Bulk Apply Deduction
            </button>
            <button type="button" class="btn btn-success" onclick="generateDeductionReport()">
                <i class="fas fa-file-excel"></i>
                Deduction Report
            </button>
        </div>
    </div>

    <!-- Success Message -->
    <?php if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        Deduction settings have been updated successfully.
        <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <?php endif; ?>

    <!-- Deduction Summary -->
    <div class="deduction-summary">
        <div class="summary-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number"><?php echo number_format($totalEmployees); ?></div>
                    <div class="stat-label">Employees</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">₱<?php echo number_format($totalGross); ?></div>
                    <div class="stat-label">Total Gross Pay</div>
                </div>
            </div>
            
            <div class="stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-minus-circle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">₱<?php echo number_format($totalDeductions); ?></div>
                    <div class="stat-label">Total Deductions</div>
                </div>
            </div>
            
            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">₱<?php echo number_format($totalNet); ?></div>
                    <div class="stat-label">Total Net Pay</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Deduction Types Configuration -->
    <div class="content-section">
        <div class="deduction-types">
            <h3>Deduction Types Configuration</h3>
            
            <?php foreach ($deductionTypes as $categoryKey => $category): ?>
            <div class="deduction-category">
                <div class="category-header">
                    <h4><?php echo $category['name']; ?></h4>
                    <button type="button" class="btn btn-sm btn-outline" onclick="addNewDeduction('<?php echo $categoryKey; ?>')">
                        <i class="fas fa-plus"></i>
                        Add New
                    </button>
                </div>
                
                <div class="deduction-items">
                    <?php foreach ($category['items'] as $deduction): ?>
                    <div class="deduction-item" data-deduction-id="<?php echo $deduction['id']; ?>">
                        <div class="deduction-info">
                            <div class="deduction-name"><?php echo htmlspecialchars($deduction['name']); ?></div>
                            <div class="deduction-type">
                                <?php
                                $typeLabels = [
                                    'percentage' => 'Percentage',
                                    'fixed' => 'Fixed Amount',
                                    'tax_table' => 'Tax Table'
                                ];
                                echo $typeLabels[$deduction['type']] ?? $deduction['type'];
                                ?>
                            </div>
                        </div>
                        
                        <div class="deduction-value">
                            <?php if ($deduction['type'] === 'percentage'): ?>
                                <?php echo $deduction['value']; ?>%
                            <?php elseif ($deduction['type'] === 'fixed'): ?>
                                ₱<?php echo number_format($deduction['value']); ?>
                            <?php else: ?>
                                Variable
                            <?php endif; ?>
                        </div>
                        
                        <div class="deduction-status">
                            <span class="status-badge status-<?php echo $deduction['status']; ?>">
                                <?php echo ucfirst($deduction['status']); ?>
                            </span>
                        </div>
                        
                        <div class="deduction-actions">
                            <button type="button" class="btn btn-sm btn-outline" onclick="editDeduction('<?php echo $deduction['id']; ?>')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <?php if ($deduction['status'] === 'active'): ?>
                            <button type="button" class="btn btn-sm btn-warning" onclick="deactivateDeduction('<?php echo $deduction['id']; ?>')">
                                <i class="fas fa-pause"></i>
                            </button>
                            <?php else: ?>
                            <button type="button" class="btn btn-sm btn-success" onclick="activateDeduction('<?php echo $deduction['id']; ?>')">
                                <i class="fas fa-play"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Employee Deduction Schedule -->
    <div class="content-section">
        <div class="table-container">
            <div class="table-header">
                <h3>Employee Deduction Schedule</h3>
                <p>Current period deduction breakdown by employee</p>
                <div class="table-actions">
                    <div class="filter-group">
                        <select class="form-control" onchange="filterEmployeeDeductions(this.value)">
                            <option value="">All Sites</option>
                            <option value="CAO">CAO</option>
                            <option value="AMC NE">AMC NE</option>
                            <option value="Wise Buy Lucena">Wise Buy Lucena</option>
                            <option value="Wise Choice Malabon">Wise Choice Malabon</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline" onclick="exportDeductionSchedule()">
                        <i class="fas fa-download"></i>
                        Export Schedule
                    </button>
                </div>
            </div>
            
            <div class="table-wrapper">
                <table class="data-table" id="deductionScheduleTable">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAllEmployees">
                            </th>
                            <th>Employee</th>
                            <th>Basic Salary</th>
                            <th>Mandatory</th>
                            <th>Voluntary</th>
                            <th>Benefits</th>
                            <th>Total Deductions</th>
                            <th>Net Pay</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employeeDeductions as $employee): ?>
                        <?php
                        $mandatoryTotal = ($employee['deductions']['sss'] ?? 0) + 
                                         ($employee['deductions']['philhealth'] ?? 0) + 
                                         ($employee['deductions']['pagibig'] ?? 0) + 
                                         ($employee['deductions']['withholding_tax'] ?? 0);
                        
                        $voluntaryTotal = ($employee['deductions']['company_loan'] ?? 0) + 
                                         ($employee['deductions']['cash_advance'] ?? 0) + 
                                         ($employee['deductions']['uniform'] ?? 0) + 
                                         ($employee['deductions']['canteen'] ?? 0);
                        
                        $benefitsTotal = ($employee['deductions']['hmo'] ?? 0) + 
                                        ($employee['deductions']['life_insurance'] ?? 0) + 
                                        ($employee['deductions']['savings_fund'] ?? 0);
                        ?>
                        <tr data-site="<?php echo $employee['site']; ?>" data-employee-id="<?php echo $employee['employee_id']; ?>">
                            <td>
                                <input type="checkbox" name="selected_employees[]" value="<?php echo $employee['employee_id']; ?>">
                            </td>
                            <td>
                                <div class="employee-info">
                                    <div class="employee-avatar">
                                        <?php echo strtoupper(substr($employee['employee_name'], 0, 2)); ?>
                                    </div>
                                    <div class="employee-details">
                                        <div class="employee-name"><?php echo htmlspecialchars($employee['employee_name']); ?></div>
                                        <div class="employee-meta">
                                            <span class="employee-id"><?php echo htmlspecialchars($employee['employee_id']); ?></span>
                                            <span class="employee-site"><?php echo htmlspecialchars($employee['site']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="salary-amount">₱<?php echo number_format($employee['basic_salary']); ?></div>
                            </td>
                            <td>
                                <div class="deduction-amount mandatory">₱<?php echo number_format($mandatoryTotal); ?></div>
                            </td>
                            <td>
                                <div class="deduction-amount voluntary">₱<?php echo number_format($voluntaryTotal); ?></div>
                            </td>
                            <td>
                                <div class="deduction-amount benefits">₱<?php echo number_format($benefitsTotal); ?></div>
                            </td>
                            <td>
                                <div class="deduction-amount total">₱<?php echo number_format($employee['total_deductions']); ?></div>
                            </td>
                            <td>
                                <div class="net-pay-amount">₱<?php echo number_format($employee['net_pay']); ?></div>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $employee['status']; ?>">
                                    <?php echo ucfirst($employee['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline" 
                                            onclick="viewDeductionBreakdown('<?php echo $employee['employee_id']; ?>')"
                                            title="View Breakdown">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" 
                                            class="btn btn-sm btn-primary" 
                                            onclick="editEmployeeDeductions('<?php echo $employee['employee_id']; ?>')"
                                            title="Edit Deductions">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if ($employee['status'] === 'pending'): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-success" 
                                            onclick="approveDeductions('<?php echo $employee['employee_id']; ?>')"
                                            title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Deduction Type Modal -->
<div id="editDeductionModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Deduction Type</h3>
            <button type="button" class="modal-close" onclick="closeModal('editDeductionModal')">&times;</button>
        </div>
        <form id="editDeductionForm">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="deduction_name">Deduction Name</label>
                        <input type="text" id="deduction_name" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="deduction_type">Type</label>
                        <select id="deduction_type" class="form-control" required>
                            <option value="percentage">Percentage</option>
                            <option value="fixed">Fixed Amount</option>
                            <option value="tax_table">Tax Table</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="deduction_value">Value</label>
                        <input type="number" id="deduction_value" class="form-control" step="0.01" min="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="deduction_status">Status</label>
                        <select id="deduction_status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="deduction_description">Description</label>
                    <textarea id="deduction_description" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Save Changes
                </button>
                <button type="button" class="btn btn-outline" onclick="closeModal('editDeductionModal')">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Employee Deduction Breakdown Modal -->
<div id="deductionBreakdownModal" class="modal modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Deduction Breakdown</h3>
            <button type="button" class="modal-close" onclick="closeModal('deductionBreakdownModal')">&times;</button>
        </div>
        <div class="modal-body" id="deductionBreakdownContent">
            <!-- Content will be loaded by JavaScript -->
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('deductionBreakdownModal')">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Bulk Deduction Modal -->
<div id="bulkDeductionModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Apply Bulk Deduction</h3>
            <button type="button" class="modal-close" onclick="closeModal('bulkDeductionModal')">&times;</button>
        </div>
        <form id="bulkDeductionForm">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Deduction Type</label>
                        <select class="form-control" required>
                            <option value="">Select Deduction</option>
                            <option value="uniform">Uniform Deduction</option>
                            <option value="hmo">HMO Premium</option>
                            <option value="savings_fund">Savings Fund</option>
                            <option value="custom">Custom Deduction</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Amount</label>
                        <div class="input-group">
                            <span class="input-prefix">₱</span>
                            <input type="number" class="form-control" step="0.01" min="0" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Apply To</label>
                        <select class="form-control" required>
                            <option value="">Select Scope</option>
                            <option value="all">All Employees</option>
                            <option value="site">Specific Site</option>
                            <option value="selected">Selected Employees</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Effective Date</label>
                        <input type="date" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Description/Reason</label>
                    <textarea class="form-control" rows="3" placeholder="Reason for this deduction..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-users"></i>
                    Apply Deduction
                </button>
                <button type="button" class="btn btn-outline" onclick="closeModal('bulkDeductionModal')">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Deduction management JavaScript
document.addEventListener('DOMContentLoaded', function() {
    initializeDeductionManagement();
});

function initializeDeductionManagement() {
    // Handle select all functionality
    const selectAllCheckbox = document.getElementById('selectAllEmployees');
    const employeeCheckboxes = document.querySelectorAll('input[name="selected_employees[]"]');
    
    selectAllCheckbox.addEventListener('change', function() {
        employeeCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
}

function editDeduction(deductionId) {
    // Populate form with existing deduction data
    // In real implementation, fetch deduction data
    document.getElementById('editDeductionModal').style.display = 'flex';
}

function activateDeduction(deductionId) {
    if (confirm('Activate this deduction type?')) {
        // Update deduction status
        alert(`Deduction ${deductionId} activated`);
    }
}

function deactivateDeduction(deductionId) {
    if (confirm('Deactivate this deduction type? This will stop applying it to new payrolls.')) {
        // Update deduction status
        alert(`Deduction ${deductionId} deactivated`);
    }
}

function addNewDeduction(category) {
    // Open modal for adding new deduction
    document.getElementById('editDeductionModal').style.display = 'flex';
}

function viewDeductionBreakdown(employeeId) {
    // Load detailed breakdown
    document.getElementById('deductionBreakdownContent').innerHTML = `
        <div class="loading-placeholder">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Loading deduction breakdown...</p>
        </div>
    `;
    
    document.getElementById('deductionBreakdownModal').style.display = 'flex';
    
    // Mock data load
    setTimeout(() => {
        document.getElementById('deductionBreakdownContent').innerHTML = `
            <div class="breakdown-content">
                <div class="employee-header">
                    <h4>Juan Cruz (${employeeId})</h4>
                    <p>Basic Salary: ₱45,000.00</p>
                </div>
                
                <div class="breakdown-sections">
                    <div class="breakdown-section mandatory">
                        <h5>Mandatory Deductions</h5>
                        <div class="breakdown-items">
                            <div class="breakdown-item">
                                <span>SSS Contribution (4.5%):</span>
                                <span>₱2,025.00</span>
                            </div>
                            <div class="breakdown-item">
                                <span>PhilHealth (2.25%):</span>
                                <span>₱1,012.50</span>
                            </div>
                            <div class="breakdown-item">
                                <span>Pag-IBIG (2.0%):</span>
                                <span>₱900.00</span>
                            </div>
                            <div class="breakdown-item">
                                <span>Withholding Tax:</span>
                                <span>₱4,500.00</span>
                            </div>
                        </div>
                        <div class="section-total">
                            <strong>Subtotal: ₱8,437.50</strong>
                        </div>
                    </div>
                    
                    <div class="breakdown-section voluntary">
                        <h5>Voluntary Deductions</h5>
                        <div class="breakdown-items">
                            <div class="breakdown-item">
                                <span>Company Loan:</span>
                                <span>₱2,500.00</span>
                            </div>
                        </div>
                        <div class="section-total">
                            <strong>Subtotal: ₱2,500.00</strong>
                        </div>
                    </div>
                    
                    <div class="breakdown-section benefits">
                        <h5>Benefits Deductions</h5>
                        <div class="breakdown-items">
                            <div class="breakdown-item">
                                <span>HMO Premium:</span>
                                <span>₱150.00</span>
                            </div>
                            <div class="breakdown-item">
                                <span>Savings Fund:</span>
                                <span>₱500.00</span>
                            </div>
                        </div>
                        <div class="section-total">
                            <strong>Subtotal: ₱650.00</strong>
                        </div>
                    </div>
                </div>
                
                <div class="breakdown-summary">
                    <div class="summary-item">
                        <span>Gross Pay:</span>
                        <span>₱45,000.00</span>
                    </div>
                    <div class="summary-item">
                        <span>Total Deductions:</span>
                        <span>₱11,587.50</span>
                    </div>
                    <div class="summary-item total">
                        <span>Net Pay:</span>
                        <span>₱33,412.50</span>
                    </div>
                </div>
            </div>
        `;
    }, 1000);
}

function editEmployeeDeductions(employeeId) {
    // Open employee-specific deduction editor
    alert(`Edit deductions for employee ${employeeId}`);
}

function approveDeductions(employeeId) {
    if (confirm('Approve deductions for this employee?')) {
        // Update approval status
        alert(`Deductions approved for employee ${employeeId}`);
        
        // Update UI
        const row = document.querySelector(`tr[data-employee-id="${employeeId}"]`);
        const statusBadge = row.querySelector('.status-badge');
        statusBadge.textContent = 'Approved';
        statusBadge.className = 'status-badge status-approved';
    }
}

function filterEmployeeDeductions(site) {
    const rows = document.querySelectorAll('#deductionScheduleTable tbody tr');
    
    rows.forEach(row => {
        if (site === '' || row.dataset.site === site) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function showBulkDeductionModal() {
    document.getElementById('bulkDeductionModal').style.display = 'flex';
}

function generateDeductionReport() {
    // Generate comprehensive deduction report
    alert('Generating deduction report...');
}

function exportDeductionSchedule() {
    // Export deduction schedule to Excel
    alert('Exporting deduction schedule...');
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Form submissions
document.getElementById('editDeductionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Deduction type updated successfully!');
    closeModal('editDeductionModal');
});

document.getElementById('bulkDeductionForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Bulk deduction applied successfully!');
    closeModal('bulkDeductionModal');
});
</script>

<?php include '../../includes/footer.php'; ?>