<?php
// Payroll Management - CAO Payroll Management
// File: admin/pages/payroll/cao.php

// Set page-specific variables
$pageTitle = 'CAO Payroll Management';
$currentPage = 'payroll';
$pageCss = ['forms', 'tables', 'payroll'];
$pageJs = ['main', 'payroll'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';

// Mock CAO employee data with cost allocation
$caoEmployees = [
    [
        'id' => 1,
        'employee_id' => '800001',
        'name' => 'Juan Cruz',
        'position' => 'Sales Manager',
        'department' => 'Sales',
        'salary' => 45000.00,
        'cost_allocation' => [
            ['site' => 'AMC NE', 'percentage' => 50, 'amount' => 22500.00],
            ['site' => 'Wise Buy Lucena', 'percentage' => 30, 'amount' => 13500.00],
            ['site' => 'Wise Choice Malabon', 'percentage' => 20, 'amount' => 9000.00]
        ],
        'job_function' => 'Oversees sales across multiple sites'
    ],
    [
        'id' => 2,
        'employee_id' => '800002',
        'name' => 'Maria Santos',
        'position' => 'HR Director',
        'department' => 'HR',
        'salary' => 55000.00,
        'cost_allocation' => [
            ['site' => 'AMC NE', 'percentage' => 25, 'amount' => 13750.00],
            ['site' => 'Wise Buy Lucena', 'percentage' => 25, 'amount' => 13750.00],
            ['site' => 'Wise Choice Malabon', 'percentage' => 25, 'amount' => 13750.00],
            ['site' => 'Bravo CAA', 'percentage' => 25, 'amount' => 13750.00]
        ],
        'job_function' => 'HR support for all locations'
    ],
    [
        'id' => 3,
        'employee_id' => '800003',
        'name' => 'Roberto Garcia',
        'position' => 'IT Manager',
        'department' => 'IT',
        'salary' => 48000.00,
        'cost_allocation' => [
            ['site' => 'Corporate Fund', 'percentage' => 100, 'amount' => 48000.00]
        ],
        'job_function' => 'System administration and support'
    ],
    [
        'id' => 4,
        'employee_id' => '800004',
        'name' => 'Ana Lopez',
        'position' => 'Finance Supervisor',
        'department' => 'Finance',
        'salary' => 42000.00,
        'cost_allocation' => [
            ['site' => 'AMC NE', 'percentage' => 40, 'amount' => 16800.00],
            ['site' => 'Wise Buy Lucena', 'percentage' => 35, 'amount' => 14700.00],
            ['site' => 'Wise Choice Malabon', 'percentage' => 25, 'amount' => 10500.00]
        ],
        'job_function' => 'Financial oversight for assigned sites'
    ]
];

// Mock site funding summary
$siteFunding = [
    'AMC NE' => ['total_allocation' => 66050.00, 'employees' => 3, 'percentage' => 28.5],
    'Wise Buy Lucena' => ['total_allocation' => 41950.00, 'employees' => 3, 'percentage' => 18.1],
    'Wise Choice Malabon' => ['total_allocation' => 33250.00, 'employees' => 3, 'percentage' => 14.3],
    'Bravo CAA' => ['total_allocation' => 13750.00, 'employees' => 1, 'percentage' => 5.9],
    'Corporate Fund' => ['total_allocation' => 48000.00, 'employees' => 1, 'percentage' => 20.7]
];

// Calculate totals
$totalCaoPayroll = array_sum(array_column($caoEmployees, 'salary'));
$totalEmployees = count($caoEmployees);

// Form handling
$action = $_POST['action'] ?? '';
$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'update_allocation') {
        // Handle cost allocation update
        $employeeId = $_POST['employee_id'] ?? '';
        $allocations = $_POST['allocations'] ?? [];
        
        // Validate total percentage equals 100%
        $totalPercentage = array_sum(array_column($allocations, 'percentage'));
        if ($totalPercentage != 100) {
            $errors[] = 'Total allocation percentage must equal 100%';
        }
        
        if (empty($errors)) {
            // In real implementation, update database
            $success = true;
        }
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
                <span>CAO Management</span>
            </nav>
            <h1 class="page-title">CAO Payroll Management</h1>
            <p class="page-subtitle">Manage Central Admin Office payroll with distributed cost allocation</p>
        </div>
        <div class="page-actions">
            <button type="button" class="btn btn-primary" onclick="processCaoPayroll()">
                <i class="fas fa-play"></i>
                Process CAO Payroll
            </button>
            <button type="button" class="btn btn-success" onclick="generateFundingReport()">
                <i class="fas fa-chart-pie"></i>
                Funding Report
            </button>
            <a href="sites.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i>
                Back to Sites
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        Cost allocation has been updated successfully.
        <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo implode('<br>', $errors); ?>
        <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <?php endif; ?>

    <!-- CAO Overview -->
    <div class="cao-overview">
        <div class="overview-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number"><?php echo $totalEmployees; ?></div>
                    <div class="stat-label">CAO Employees</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">₱<?php echo number_format($totalCaoPayroll); ?></div>
                    <div class="stat-label">Total CAO Payroll</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number"><?php echo count($siteFunding); ?></div>
                    <div class="stat-label">Funding Sources</div>
                </div>
            </div>
        </div>
        
        <div class="cao-explanation">
            <h3>CAO Cost Allocation Model</h3>
            <p>Central Admin Office employees provide services across multiple sites. Their payroll costs are distributed based on the percentage of work performed for each location, ensuring accurate cost attribution.</p>
        </div>
    </div>

    <!-- Cost Allocation Breakdown -->
    <div class="content-section">
        <div class="allocation-breakdown">
            <h3>Site Funding Breakdown</h3>
            <p>How CAO payroll costs are distributed across funding sites</p>
            
            <div class="funding-grid">
                <?php foreach ($siteFunding as $siteName => $funding): ?>
                <div class="funding-card">
                    <div class="funding-header">
                        <h4><?php echo htmlspecialchars($siteName); ?></h4>
                        <span class="funding-percentage"><?php echo number_format($funding['percentage'], 1); ?>%</span>
                    </div>
                    <div class="funding-details">
                        <div class="funding-amount">₱<?php echo number_format($funding['total_allocation']); ?></div>
                        <div class="funding-employees"><?php echo $funding['employees']; ?> employee(s) allocated</div>
                    </div>
                    <div class="funding-bar">
                        <div class="funding-fill" style="width: <?php echo $funding['percentage']; ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Employee Cost Allocation Table -->
    <div class="content-section">
        <div class="table-container">
            <div class="table-header">
                <h3>Employee Cost Allocation</h3>
                <p>Individual employee cost distribution across sites</p>
                <div class="table-actions">
                    <button type="button" class="btn btn-sm btn-outline" onclick="exportAllocationData()">
                        <i class="fas fa-download"></i>
                        Export Data
                    </button>
                </div>
            </div>
            
            <div class="table-wrapper">
                <table class="data-table" id="caoEmployeesTable">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Position</th>
                            <th>Monthly Salary</th>
                            <th>Cost Allocation</th>
                            <th>Job Function</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($caoEmployees as $employee): ?>
                        <tr data-employee-id="<?php echo $employee['id']; ?>">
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
                            <td>
                                <div class="position-info">
                                    <div class="position"><?php echo htmlspecialchars($employee['position']); ?></div>
                                    <div class="department"><?php echo htmlspecialchars($employee['department']); ?></div>
                                </div>
                            </td>
                            <td>
                                <div class="salary-amount">₱<?php echo number_format($employee['salary']); ?></div>
                            </td>
                            <td>
                                <div class="allocation-breakdown">
                                    <?php foreach ($employee['cost_allocation'] as $allocation): ?>
                                    <div class="allocation-item">
                                        <span class="allocation-site"><?php echo htmlspecialchars($allocation['site']); ?></span>
                                        <span class="allocation-percentage"><?php echo $allocation['percentage']; ?>%</span>
                                        <span class="allocation-amount">₱<?php echo number_format($allocation['amount']); ?></span>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td>
                                <div class="job-function">
                                    <?php echo htmlspecialchars($employee['job_function']); ?>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" 
                                            class="btn btn-sm btn-primary" 
                                            onclick="editAllocation(<?php echo $employee['id']; ?>)"
                                            title="Edit Allocation">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline" 
                                            onclick="viewAllocationHistory(<?php echo $employee['id']; ?>)"
                                            title="View History">
                                        <i class="fas fa-history"></i>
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

    <!-- Monthly Funding Summary -->
    <div class="content-section">
        <div class="funding-summary">
            <h3>Monthly Funding Requirements</h3>
            <p>Amount each site needs to contribute to CAO payroll</p>
            
            <div class="summary-table-wrapper">
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>Funding Site</th>
                            <th>Employees Supported</th>
                            <th>Monthly Contribution</th>
                            <th>Percentage of CAO</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($siteFunding as $siteName => $funding): ?>
                        <tr>
                            <td>
                                <div class="site-name"><?php echo htmlspecialchars($siteName); ?></div>
                            </td>
                            <td><?php echo $funding['employees']; ?></td>
                            <td>
                                <div class="contribution-amount">₱<?php echo number_format($funding['total_allocation']); ?></div>
                            </td>
                            <td><?php echo number_format($funding['percentage'], 1); ?>%</td>
                            <td>
                                <span class="status-badge status-active">Active</span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td><strong>Total</strong></td>
                            <td><strong><?php echo $totalEmployees; ?></strong></td>
                            <td><strong>₱<?php echo number_format($totalCaoPayroll); ?></strong></td>
                            <td><strong>100.0%</strong></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Allocation Modal -->
<div id="editAllocationModal" class="modal modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Cost Allocation</h3>
            <button type="button" class="modal-close" onclick="closeModal('editAllocationModal')">&times;</button>
        </div>
        <form method="POST" id="allocationForm">
            <input type="hidden" name="action" value="update_allocation">
            <input type="hidden" name="employee_id" id="editEmployeeId">
            
            <div class="modal-body">
                <div class="employee-summary" id="editEmployeeSummary">
                    <!-- Employee info will be populated by JavaScript -->
                </div>
                
                <div class="allocation-editor">
                    <h4>Cost Allocation Distribution</h4>
                    <p>Distribute the employee's cost across sites based on work performed. Total must equal 100%.</p>
                    
                    <div class="allocation-inputs" id="allocationInputs">
                        <!-- Allocation inputs will be populated by JavaScript -->
                    </div>
                    
                    <div class="allocation-summary">
                        <div class="summary-item">
                            <label>Total Percentage:</label>
                            <span id="totalPercentage" class="total-percentage">0%</span>
                        </div>
                        <div class="summary-item">
                            <label>Total Amount:</label>
                            <span id="totalAmount">₱0.00</span>
                        </div>
                    </div>
                    
                    <div class="allocation-actions">
                        <button type="button" class="btn btn-sm btn-outline" onclick="addAllocationRow()">
                            <i class="fas fa-plus"></i>
                            Add Site
                        </button>
                        <button type="button" class="btn btn-sm btn-outline" onclick="distributeEvenly()">
                            <i class="fas fa-balance-scale"></i>
                            Distribute Evenly
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="saveAllocationBtn" disabled>
                    <i class="fas fa-save"></i>
                    Save Allocation
                </button>
                <button type="button" class="btn btn-outline" onclick="closeModal('editAllocationModal')">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Allocation History Modal -->
<div id="allocationHistoryModal" class="modal modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Allocation History</h3>
            <button type="button" class="modal-close" onclick="closeModal('allocationHistoryModal')">&times;</button>
        </div>
        <div class="modal-body" id="allocationHistoryContent">
            <!-- History content will be loaded dynamically -->
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeModal('allocationHistoryModal')">
                Close
            </button>
        </div>
    </div>
</div>

<script>
// CAO payroll management JavaScript
const availableSites = ['AMC NE', 'Wise Buy Lucena', 'Wise Choice Malabon', 'Bravo CAA', 'Corporate Fund'];
const employeesData = <?php echo json_encode($caoEmployees); ?>;

document.addEventListener('DOMContentLoaded', function() {
    initializeCaoManagement();
});

function initializeCaoManagement() {
    // Initialize allocation form validation
    document.getElementById('allocationForm').addEventListener('input', validateAllocation);
}

function editAllocation(employeeId) {
    const employee = employeesData.find(emp => emp.id == employeeId);
    if (!employee) return;
    
    // Populate employee summary
    document.getElementById('editEmployeeId').value = employeeId;
    document.getElementById('editEmployeeSummary').innerHTML = `
        <div class="employee-card">
            <div class="employee-avatar-large">
                ${employee.name.substring(0, 2).toUpperCase()}
            </div>
            <div class="employee-info">
                <h4>${employee.name}</h4>
                <p>${employee.position} - ${employee.department}</p>
                <p class="salary">Monthly Salary: ₱${employee.salary.toLocaleString()}</p>
            </div>
        </div>
    `;
    
    // Populate allocation inputs
    populateAllocationInputs(employee.cost_allocation, employee.salary);
    
    document.getElementById('editAllocationModal').style.display = 'flex';
}

function populateAllocationInputs(allocations, salary) {
    const container = document.getElementById('allocationInputs');
    container.innerHTML = '';
    
    allocations.forEach((allocation, index) => {
        addAllocationInput(allocation.site, allocation.percentage, salary, index);
    });
    
    updateAllocationSummary(salary);
}

function addAllocationInput(site = '', percentage = 0, salary, index) {
    const container = document.getElementById('allocationInputs');
    const inputRow = document.createElement('div');
    inputRow.className = 'allocation-input-row';
    inputRow.innerHTML = `
        <div class="input-group">
            <label>Site:</label>
            <select name="allocations[${index}][site]" class="form-control" required>
                <option value="">Select Site</option>
                ${availableSites.map(s => `<option value="${s}" ${s === site ? 'selected' : ''}>${s}</option>`).join('')}
            </select>
        </div>
        <div class="input-group">
            <label>Percentage:</label>
            <input type="number" name="allocations[${index}][percentage]" class="form-control percentage-input" 
                   min="0" max="100" step="0.1" value="${percentage}" required>
        </div>
        <div class="input-group">
            <label>Amount:</label>
            <input type="text" class="form-control amount-display" value="₱${((percentage / 100) * salary).toLocaleString()}" readonly>
        </div>
        <div class="input-actions">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeAllocationRow(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
    
    container.appendChild(inputRow);
    
    // Add event listeners for real-time calculation
    const percentageInput = inputRow.querySelector('.percentage-input');
    const amountDisplay = inputRow.querySelector('.amount-display');
    
    percentageInput.addEventListener('input', function() {
        const amount = (this.value / 100) * salary;
        amountDisplay.value = `₱${amount.toLocaleString()}`;
        updateAllocationSummary(salary);
    });
}

function addAllocationRow() {
    const container = document.getElementById('allocationInputs');
    const index = container.children.length;
    const salary = parseFloat(document.getElementById('editEmployeeSummary').querySelector('.salary').textContent.replace(/[^0-9.]/g, ''));
    
    addAllocationInput('', 0, salary, index);
}

function removeAllocationRow(button) {
    const row = button.closest('.allocation-input-row');
    row.remove();
    
    // Reindex remaining rows
    const container = document.getElementById('allocationInputs');
    Array.from(container.children).forEach((row, index) => {
        const inputs = row.querySelectorAll('select, input[type="number"]');
        inputs.forEach(input => {
            const name = input.name.replace(/\[\d+\]/, `[${index}]`);
            input.name = name;
        });
    });
    
    const salary = parseFloat(document.getElementById('editEmployeeSummary').querySelector('.salary').textContent.replace(/[^0-9.]/g, ''));
    updateAllocationSummary(salary);
}

function distributeEvenly() {
    const rows = document.querySelectorAll('.allocation-input-row');
    const evenPercentage = (100 / rows.length).toFixed(1);
    
    rows.forEach(row => {
        const percentageInput = row.querySelector('.percentage-input');
        percentageInput.value = evenPercentage;
        percentageInput.dispatchEvent(new Event('input'));
    });
}

function updateAllocationSummary(salary) {
    const percentageInputs = document.querySelectorAll('.percentage-input');
    let totalPercentage = 0;
    let totalAmount = 0;
    
    percentageInputs.forEach(input => {
        const percentage = parseFloat(input.value) || 0;
        totalPercentage += percentage;
        totalAmount += (percentage / 100) * salary;
    });
    
    document.getElementById('totalPercentage').textContent = totalPercentage.toFixed(1) + '%';
    document.getElementById('totalAmount').textContent = `₱${totalAmount.toLocaleString()}`;
    
    // Update save button state
    const saveBtn = document.getElementById('saveAllocationBtn');
    const isValid = Math.abs(totalPercentage - 100) < 0.1; // Allow small floating point differences
    
    saveBtn.disabled = !isValid;
    
    if (isValid) {
        document.getElementById('totalPercentage').className = 'total-percentage valid';
    } else {
        document.getElementById('totalPercentage').className = 'total-percentage invalid';
    }
}

function validateAllocation() {
    const salary = parseFloat(document.getElementById('editEmployeeSummary').querySelector('.salary').textContent.replace(/[^0-9.]/g, ''));
    updateAllocationSummary(salary);
}

function viewAllocationHistory(employeeId) {
    const employee = employeesData.find(emp => emp.id == employeeId);
    if (!employee) return;
    
    // Load allocation history
    document.getElementById('allocationHistoryContent').innerHTML = `
        <div class="loading-placeholder">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Loading allocation history...</p>
        </div>
    `;
    
    document.getElementById('allocationHistoryModal').style.display = 'flex';
    
    // Mock data load
    setTimeout(() => {
        document.getElementById('allocationHistoryContent').innerHTML = `
            <div class="history-content">
                <h4>Allocation History for ${employee.name}</h4>
                <div class="history-timeline">
                    <div class="history-item">
                        <div class="history-date">Dec 1, 2024</div>
                        <div class="history-action">Updated cost allocation</div>
                        <div class="history-details">
                            <small>Changed AMC NE from 45% to 50%</small>
                        </div>
                    </div>
                    <div class="history-item">
                        <div class="history-date">Nov 15, 2024</div>
                        <div class="history-action">Initial allocation setup</div>
                        <div class="history-details">
                            <small>Employee assigned to CAO with multi-site allocation</small>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }, 1000);
}

function processCaoPayroll() {
    if (confirm('Process CAO payroll with current cost allocations?')) {
        // In real implementation, initiate CAO payroll processing
        alert('CAO payroll processing started...');
    }
}

function generateFundingReport() {
    // In real implementation, generate funding breakdown report
    alert('Generating CAO funding report...');
}

function exportAllocationData() {
    // In real implementation, export allocation data to Excel
    alert('Exporting cost allocation data...');
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Form submission handling
document.getElementById('allocationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validate total percentage
    const totalPercentage = parseFloat(document.getElementById('totalPercentage').textContent);
    if (Math.abs(totalPercentage - 100) >= 0.1) {
        alert('Total allocation percentage must equal 100%');
        return;
    }
    
    // In real implementation, submit form data
    alert('Cost allocation updated successfully!');
    closeModal('editAllocationModal');
    
    // Refresh page to show updated data
    window.location.reload();
});
</script>

<?php include '../../includes/footer.php'; ?>