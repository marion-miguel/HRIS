<?php
/**
 * HRIS - SIL (Service Incentive Leave) Management
 * Admin Portal - Manage Service Incentive Leave
 * File: admin/pages/leave/sil.php
 */

// Page configuration
$pageTitle = 'SIL Management';
$currentPage = 'leave';
$pageCss = ['tables', 'forms'];
$pageJs = ['attendance'];

// Sample SIL data for employees
$silRecords = [
    [
        'employee_id' => '200125',
        'employee_name' => 'Juan Cruz',
        'site' => 'AMC Nueva Ecija',
        'position' => 'Sales Agent',
        'hire_date' => '2023-03-15',
        'service_years' => 1.8,
        'current_balance' => 4.5,
        'earned_this_year' => 5.0,
        'used_this_year' => 0.5,
        'expiry_date' => '2025-03-15',
        'days_to_expiry' => 73,
        'cash_conversion_rate' => 520.00,
        'status' => 'active'
    ],
    [
        'employee_id' => '300087',
        'employee_name' => 'Maria Santos',
        'site' => 'Wise Buy Lucena',
        'position' => 'Admin Staff',
        'hire_date' => '2022-08-10',
        'service_years' => 2.4,
        'current_balance' => 2.0,
        'earned_this_year' => 5.0,
        'used_this_year' => 3.0,
        'expiry_date' => '2025-08-10',
        'days_to_expiry' => 221,
        'cash_conversion_rate' => 450.00,
        'status' => 'active'
    ],
    [
        'employee_id' => '800045',
        'employee_name' => 'Anna Reyes',
        'site' => 'Central Admin Office',
        'position' => 'HR Assistant',
        'hire_date' => '2021-06-01',
        'service_years' => 3.6,
        'current_balance' => 8.5,
        'earned_this_year' => 5.0,
        'used_this_year' => 1.5,
        'expiry_date' => '2025-06-01',
        'days_to_expiry' => 151,
        'cash_conversion_rate' => 480.00,
        'status' => 'active'
    ],
    [
        'employee_id' => '500067',
        'employee_name' => 'Roberto Silva',
        'site' => 'Bravo CAA',
        'position' => 'Sales Supervisor',
        'hire_date' => '2020-01-20',
        'service_years' => 5.0,
        'current_balance' => 12.0,
        'earned_this_year' => 5.0,
        'used_this_year' => 3.0,
        'expiry_date' => '2026-01-20',
        'days_to_expiry' => 384,
        'cash_conversion_rate' => 650.00,
        'status' => 'active'
    ],
    [
        'employee_id' => '400156',
        'employee_name' => 'Patricia Wong',
        'site' => 'Wise Choice Malabon',
        'position' => 'Cashier',
        'hire_date' => '2024-02-01',
        'service_years' => 0.9,
        'current_balance' => 0.0,
        'earned_this_year' => 0.0,
        'used_this_year' => 0.0,
        'expiry_date' => null,
        'days_to_expiry' => null,
        'cash_conversion_rate' => 420.00,
        'status' => 'not_eligible'
    ],
    [
        'employee_id' => '200234',
        'employee_name' => 'Carlos Mendez',
        'site' => 'AMC Nueva Ecija',
        'position' => 'Sales Agent',
        'hire_date' => '2023-11-15',
        'service_years' => 1.2,
        'current_balance' => 1.25,
        'earned_this_year' => 1.25, // Pro-rated
        'used_this_year' => 0.0,
        'expiry_date' => '2025-11-15',
        'days_to_expiry' => 318,
        'cash_conversion_rate' => 520.00,
        'status' => 'pro_rated'
    ]
];

// Calculate summary statistics
$totalEmployees = count($silRecords);
$eligibleEmployees = count(array_filter($silRecords, function($r) { return $r['status'] !== 'not_eligible'; }));
$expiringCount = count(array_filter($silRecords, function($r) { return $r['days_to_expiry'] && $r['days_to_expiry'] <= 90; }));
$totalBalance = array_sum(array_column($silRecords, 'current_balance'));
$totalUsed = array_sum(array_column($silRecords, 'used_this_year'));

// Include header
include_once '../../shared/config/config.php';
include_once '../includes/header.php';
?>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" class="filter-form">
        <div class="filter-group">
            <label for="status">Status:</label>
            <select id="status" name="status" class="form-control">
                <option value="all">All Status</option>
                <option value="active">Active</option>
                <option value="pro_rated">Pro-rated</option>
                <option value="not_eligible">Not Eligible</option>
                <option value="expiring_soon">Expiring Soon (&lt;90 days)</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="site">Site:</label>
            <select id="site" name="site" class="form-control">
                <option value="all">All Sites</option>
                <option value="AMC Nueva Ecija">AMC Nueva Ecija</option>
                <option value="Wise Buy Lucena">Wise Buy Lucena</option>
                <option value="Wise Choice Malabon">Wise Choice Malabon</option>
                <option value="Bravo CAA">Bravo CAA</option>
                <option value="Central Admin Office">Central Admin Office</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="balance_range">Balance Range:</label>
            <select id="balance_range" name="balance_range" class="form-control">
                <option value="all">All Balances</option>
                <option value="0_2">0 - 2 days</option>
                <option value="2_5">2 - 5 days</option>
                <option value="5_10">5 - 10 days</option>
                <option value="10_plus">10+ days</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="service_years">Service Years:</label>
            <select id="service_years" name="service_years" class="form-control">
                <option value="all">All Years</option>
                <option value="0_1">0 - 1 year</option>
                <option value="1_3">1 - 3 years</option>
                <option value="3_5">3 - 5 years</option>
                <option value="5_plus">5+ years</option>
            </select>
        </div>
        
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-search"></i> Filter
            </button>
            <a href="sil.php" class="btn btn-secondary">
                <i class="fa fa-refresh"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="summary-cards">
    <div class="card">
        <div class="card-icon eligible">
            <i class="fa fa-users"></i>
        </div>
        <div class="card-content">
            <h3><?php echo $eligibleEmployees; ?></h3>
            <p>Eligible Employees</p>
            <small>Out of <?php echo $totalEmployees; ?> total</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon balance">
            <i class="fa fa-calendar-check"></i>
        </div>
        <div class="card-content">
            <h3><?php echo number_format($totalBalance, 1); ?></h3>
            <p>Total SIL Balance</p>
            <small>Across all employees</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon used">
            <i class="fa fa-calendar-minus"></i>
        </div>
        <div class="card-content">
            <h3><?php echo number_format($totalUsed, 1); ?></h3>
            <p>Used This Year</p>
            <small>Total days taken</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon expiring">
            <i class="fa fa-exclamation-triangle"></i>
        </div>
        <div class="card-content">
            <h3><?php echo $expiringCount; ?></h3>
            <p>Expiring Soon</p>
            <small>Within 90 days</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon conversion">
            <i class="fa fa-peso-sign"></i>
        </div>
        <div class="card-content">
            <h3>₱<?php echo number_format(array_sum(array_map(function($r) { return $r['current_balance'] * $r['cash_conversion_rate']; }, $silRecords))); ?></h3>
            <p>Conversion Value</p>
            <small>If all converted to cash</small>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="page-actions">
    <div class="action-left">
        <button class="btn btn-success" onclick="bulkSILConversion()">
            <i class="fa fa-exchange-alt"></i> Bulk Conversion
        </button>
        <button class="btn btn-info" onclick="exportSILReport()">
            <i class="fa fa-file-excel"></i> Export Report
        </button>
    </div>
    <div class="action-right">
        <button class="btn btn-warning" onclick="sendExpiryReminders()">
            <i class="fa fa-bell"></i> Send Reminders
        </button>
        <button class="btn btn-primary" onclick="processSILEarnings()">
            <i class="fa fa-plus-circle"></i> Process Earnings
        </button>
    </div>
</div>

<!-- SIL Records Table -->
<div class="table-container">
    <div class="table-header">
        <h3><i class="fa fa-calendar-check"></i> Service Incentive Leave Records</h3>
        <div class="table-actions">
            <input type="text" placeholder="Search employee..." id="searchEmployee" class="form-control search-input">
            <button class="btn btn-sm btn-outline" onclick="refreshSILData()">
                <i class="fa fa-refresh"></i> Refresh
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="silTable">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>Employee</th>
                    <th>Site</th>
                    <th>Service Years</th>
                    <th>Current Balance</th>
                    <th>Earned/Used</th>
                    <th>Expiry Date</th>
                    <th>Days to Expiry</th>
                    <th>Conversion Rate</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($silRecords as $record): ?>
                <tr data-status="<?php echo $record['status']; ?>">
                    <td>
                        <input type="checkbox" class="sil-checkbox" value="<?php echo $record['employee_id']; ?>" 
                               <?php echo $record['status'] === 'not_eligible' ? 'disabled' : ''; ?>>
                    </td>
                    <td>
                        <div class="employee-info">
                            <strong><?php echo $record['employee_name']; ?></strong>
                            <small class="text-muted d-block"><?php echo $record['employee_id']; ?></small>
                            <small class="text-muted"><?php echo $record['position']; ?></small>
                        </div>
                    </td>
                    <td><?php echo $record['site']; ?></td>
                    <td>
                        <div class="service-years">
                            <strong><?php echo number_format($record['service_years'], 1); ?> years</strong>
                            <small class="text-muted d-block">
                                Since: <?php echo date('M Y', strtotime($record['hire_date'])); ?>
                            </small>
                        </div>
                    </td>
                    <td>
                        <div class="sil-balance">
                            <strong class="balance-value <?php echo $record['current_balance'] == 0 ? 'zero-balance' : ($record['current_balance'] > 5 ? 'high-balance' : ''); ?>">
                                <?php echo number_format($record['current_balance'], 1); ?> days
                            </strong>
                            <?php if($record['status'] === 'not_eligible'): ?>
                            <small class="text-muted d-block">Not yet eligible</small>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <div class="earned-used">
                            <div class="earned">
                                <span class="text-success">+<?php echo number_format($record['earned_this_year'], 1); ?></span>
                                <small class="text-muted">earned</small>
                            </div>
                            <div class="used">
                                <span class="text-danger">-<?php echo number_format($record['used_this_year'], 1); ?></span>
                                <small class="text-muted">used</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <?php if($record['expiry_date']): ?>
                        <div class="expiry-date">
                            <strong><?php echo date('M j, Y', strtotime($record['expiry_date'])); ?></strong>
                        </div>
                        <?php else: ?>
                        <span class="text-muted">N/A</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($record['days_to_expiry']): ?>
                        <span class="days-remaining <?php echo $record['days_to_expiry'] <= 30 ? 'critical' : ($record['days_to_expiry'] <= 90 ? 'warning' : ''); ?>">
                            <?php echo $record['days_to_expiry']; ?> days
                            <?php if($record['days_to_expiry'] <= 30): ?>
                            <i class="fa fa-exclamation-triangle text-danger"></i>
                            <?php elseif($record['days_to_expiry'] <= 90): ?>
                            <i class="fa fa-exclamation-circle text-warning"></i>
                            <?php endif; ?>
                        </span>
                        <?php else: ?>
                        <span class="text-muted">N/A</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="conversion-rate">
                            <strong>₱<?php echo number_format($record['cash_conversion_rate'], 2); ?></strong>
                            <small class="text-muted d-block">per day</small>
                            <small class="conversion-total text-success">
                                Total: ₱<?php echo number_format($record['current_balance'] * $record['cash_conversion_rate'], 2); ?>
                            </small>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo $record['status']; ?>">
                            <?php echo ucwords(str_replace('_', ' ', $record['status'])); ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-xs btn-primary" onclick="viewSILHistory('<?php echo $record['employee_id']; ?>')" title="View History">
                                <i class="fa fa-history"></i>
                            </button>
                            <?php if($record['current_balance'] > 0): ?>
                            <button class="btn btn-xs btn-success" onclick="convertSILToCash('<?php echo $record['employee_id']; ?>')" title="Convert to Cash">
                                <i class="fa fa-exchange-alt"></i>
                            </button>
                            <?php endif; ?>
                            <?php if($record['days_to_expiry'] && $record['days_to_expiry'] <= 90): ?>
                            <button class="btn btn-xs btn-warning" onclick="sendExpiryReminder('<?php echo $record['employee_id']; ?>')" title="Send Reminder">
                                <i class="fa fa-bell"></i>
                            </button>
                            <?php endif; ?>
                            <button class="btn btn-xs btn-info" onclick="adjustSILBalance('<?php echo $record['employee_id']; ?>')" title="Adjust Balance">
                                <i class="fa fa-edit"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- SIL History Modal -->
<div id="silHistoryModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4>SIL History</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="silHistoryContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-info" onclick="exportSILHistory()">Export History</button>
            <button class="btn btn-secondary" data-modal-close>Close</button>
        </div>
    </div>
</div>

<!-- SIL Conversion Modal -->
<div id="silConversionModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Convert SIL to Cash</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="silConversionForm">
                <input type="hidden" id="conversionEmployeeId">
                <div class="form-group">
                    <label for="conversionEmployeeName">Employee:</label>
                    <input type="text" id="conversionEmployeeName" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="conversionCurrentBalance">Current Balance:</label>
                    <input type="text" id="conversionCurrentBalance" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="conversionDays">Days to Convert: <span class="required">*</span></label>
                    <input type="number" id="conversionDays" class="form-control" step="0.5" min="0.5" required>
                    <small class="text-muted">Maximum: <span id="maxConversionDays"></span> days</small>
                </div>
                <div class="form-group">
                    <label for="conversionRate">Conversion Rate (per day):</label>
                    <input type="number" id="conversionRate" class="form-control" step="0.01" readonly>
                </div>
                <div class="form-group">
                    <label for="conversionAmount">Total Amount:</label>
                    <div class="input-group">
                        <span class="input-group-text">₱</span>
                        <input type="text" id="conversionAmount" class="form-control" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <label for="conversionReason">Reason for Conversion:</label>
                    <textarea id="conversionReason" class="form-control" rows="3" placeholder="Please provide reason for SIL conversion..."></textarea>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" id="conversionConfirm" class="form-check-input" required>
                        <label class="form-check-label" for="conversionConfirm">
                            I confirm that this conversion is authorized and employee has been notified
                        </label>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="processSILConversion()">Process Conversion</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<!-- SIL Balance Adjustment Modal -->
<div id="silAdjustmentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Adjust SIL Balance</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="silAdjustmentForm">
                <input type="hidden" id="adjustmentEmployeeId">
                <div class="form-group">
                    <label for="adjustmentEmployeeName">Employee:</label>
                    <input type="text" id="adjustmentEmployeeName" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="adjustmentCurrentBalance">Current Balance:</label>
                    <input type="text" id="adjustmentCurrentBalance" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="adjustmentType">Adjustment Type: <span class="required">*</span></label>
                    <select id="adjustmentType" class="form-control" required>
                        <option value="">Select adjustment type...</option>
                        <option value="add">Add Days</option>
                        <option value="deduct">Deduct Days</option>
                        <option value="set">Set Balance</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="adjustmentDays">Days: <span class="required">*</span></label>
                    <input type="number" id="adjustmentDays" class="form-control" step="0.5" required>
                </div>
                <div class="form-group">
                    <label for="adjustmentNewBalance">New Balance:</label>
                    <input type="text" id="adjustmentNewBalance" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="adjustmentReason">Reason for Adjustment: <span class="required">*</span></label>
                    <textarea id="adjustmentReason" class="form-control" rows="3" placeholder="Please provide reason for balance adjustment..." required></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="processSILAdjustment()">Process Adjustment</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<!-- Bulk Processing Modal -->
<div id="bulkProcessingModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Bulk SIL Processing</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div class="processing-options">
                <div class="option-group">
                    <h5>Processing Type</h5>
                    <div class="form-check">
                        <input type="radio" name="bulkProcessType" id="bulkConversion" value="conversion" class="form-check-input">
                        <label class="form-check-label" for="bulkConversion">
                            Cash Conversion for Selected Employees
                        </label>
                    </div>
                    <div class="form-check">
                        <input type="radio" name="bulkProcessType" id="bulkReminders" value="reminders" class="form-check-input">
                        <label class="form-check-label" for="bulkReminders">
                            Send Expiry Reminders
                        </label>
                    </div>
                    <div class="form-check">
                        <input type="radio" name="bulkProcessType" id="bulkEarnings" value="earnings" class="form-check-input">
                        <label class="form-check-label" for="bulkEarnings">
                            Process Annual SIL Earnings
                        </label>
                    </div>
                </div>
                
                <div class="selected-employees" id="selectedEmployeesInfo">
                    <h6>Selected Employees: <span id="selectedCount">0</span></h6>
                    <div id="selectedEmployeesList"></div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="processBulkAction()">Process Selected Action</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<script>
// Sample SIL data for JavaScript operations
const silData = <?php echo json_encode($silRecords); ?>;

function viewSILHistory(employeeId) {
    document.getElementById('silHistoryModal').style.display = 'block';
    
    // Sample SIL history data
    const employee = silData.find(emp => emp.employee_id === employeeId);
    const historyHTML = `
        <div class="sil-history">
            <div class="employee-header">
                <h5>${employee.employee_name} (${employee.employee_id})</h5>
                <p>Current Balance: ${employee.current_balance} days</p>
            </div>
            
            <div class="history-timeline">
                <div class="timeline-item">
                    <div class="timeline-date">2025-01-01</div>
                    <div class="timeline-content">
                        <strong>Annual SIL Earning</strong>
                        <span class="credit">+5.0 days</span>
                        <small>Automatic yearly allocation</small>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2024-12-15</div>
                    <div class="timeline-content">
                        <strong>SIL Usage</strong>
                        <span class="debit">-0.5 days</span>
                        <small>Personal matters</small>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2024-01-01</div>
                    <div class="timeline-content">
                        <strong>Annual SIL Earning</strong>
                        <span class="credit">+5.0 days</span>
                        <small>Automatic yearly allocation</small>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('silHistoryContent').innerHTML = historyHTML;
}

function convertSILToCash(employeeId) {
    const employee = silData.find(emp => emp.employee_id === employeeId);
    if (!employee) return;
    
    document.getElementById('silConversionModal').style.display = 'block';
    document.getElementById('conversionEmployeeId').value = employeeId;
    document.getElementById('conversionEmployeeName').value = employee.employee_name;
    document.getElementById('conversionCurrentBalance').value = employee.current_balance + ' days';
    document.getElementById('maxConversionDays').textContent = employee.current_balance;
    document.getElementById('conversionRate').value = employee.cash_conversion_rate;
    
    // Set maximum conversion days
    document.getElementById('conversionDays').max = employee.current_balance;
    
    // Calculate conversion amount when days change
    document.getElementById('conversionDays').oninput = function() {
        const days = parseFloat(this.value) || 0;
        const rate = parseFloat(document.getElementById('conversionRate').value) || 0;
        document.getElementById('conversionAmount').value = (days * rate).toFixed(2);
        
        // Validate maximum days
        if (days > employee.current_balance) {
            this.value = employee.current_balance;
            document.getElementById('conversionAmount').value = (employee.current_balance * rate).toFixed(2);
        }
    };
}

function adjustSILBalance(employeeId) {
    const employee = silData.find(emp => emp.employee_id === employeeId);
    if (!employee) return;
    
    document.getElementById('silAdjustmentModal').style.display = 'block';
    document.getElementById('adjustmentEmployeeId').value = employeeId;
    document.getElementById('adjustmentEmployeeName').value = employee.employee_name;
    document.getElementById('adjustmentCurrentBalance').value = employee.current_balance + ' days';
    
    // Calculate new balance when adjustment changes
    const calculateNewBalance = () => {
        const currentBalance = employee.current_balance;
        const adjustmentType = document.getElementById('adjustmentType').value;
        const adjustmentDays = parseFloat(document.getElementById('adjustmentDays').value) || 0;
        
        let newBalance = currentBalance;
        if (adjustmentType === 'add') {
            newBalance = currentBalance + adjustmentDays;
        } else if (adjustmentType === 'deduct') {
            newBalance = Math.max(0, currentBalance - adjustmentDays);
        } else if (adjustmentType === 'set') {
            newBalance = adjustmentDays;
        }
        
        document.getElementById('adjustmentNewBalance').value = newBalance.toFixed(1) + ' days';
    };
    
    document.getElementById('adjustmentType').onchange = calculateNewBalance;
    document.getElementById('adjustmentDays').oninput = calculateNewBalance;
}

function sendExpiryReminder(employeeId) {
    const employee = silData.find(emp => emp.employee_id === employeeId);
    if (confirm(`Send SIL expiry reminder to ${employee.employee_name}?`)) {
        alert('Expiry reminder sent successfully!');
    }
}

function processSILConversion() {
    const days = parseFloat(document.getElementById('conversionDays').value);
    const amount = document.getElementById('conversionAmount').value;
    const confirmed = document.getElementById('conversionConfirm').checked;
    
    if (!days || !confirmed) {
        alert('Please fill in all required fields and confirm the conversion');
        return;
    }
    
    if (confirm(`Convert ${days} SIL days to ₱${amount}?`)) {
        alert('SIL conversion processed successfully!');
        document.getElementById('silConversionModal').style.display = 'none';
        location.reload();
    }
}

function processSILAdjustment() {
    const adjustmentType = document.getElementById('adjustmentType').value;
    const adjustmentDays = document.getElementById('adjustmentDays').value;
    const newBalance = document.getElementById('adjustmentNewBalance').value;
    const reason = document.getElementById('adjustmentReason').value;
    
    if (!adjustmentType || !adjustmentDays || !reason) {
        alert('Please fill in all required fields');
        return;
    }
    
    if (confirm(`${adjustmentType.toUpperCase()} ${adjustmentDays} days?\nNew balance will be: ${newBalance}`)) {
        alert('SIL balance adjusted successfully!');
        document.getElementById('silAdjustmentModal').style.display = 'none';
        location.reload();
    }
}

function bulkSILConversion() {
    const selected = document.querySelectorAll('.sil-checkbox:checked');
    if (selected.length === 0) {
        alert('Please select employees for bulk processing');
        return;
    }
    
    // Update selected employees info
    document.getElementById('selectedCount').textContent = selected.length;
    document.getElementById('selectedEmployeesList').innerHTML = Array.from(selected).map(cb => {
        const employee = silData.find(emp => emp.employee_id === cb.value);
        return `<div class="selected-employee">${employee.employee_name} (${employee.current_balance} days)</div>`;
    }).join('');
    
    document.getElementById('bulkProcessingModal').style.display = 'block';
}

function sendExpiryReminders() {
    const expiringEmployees = silData.filter(emp => emp.days_to_expiry && emp.days_to_expiry <= 90);
    if (expiringEmployees.length === 0) {
        alert('No employees have SIL expiring within 90 days');
        return;
    }
    
    if (confirm(`Send expiry reminders to ${expiringEmployees.length} employees?`)) {
        alert('Expiry reminders sent successfully!');
    }
}

function processSILEarnings() {
    const eligibleEmployees = silData.filter(emp => emp.status === 'active' || emp.status === 'pro_rated');
    if (confirm(`Process annual SIL earnings for ${eligibleEmployees.length} eligible employees?`)) {
        alert('SIL earnings processed successfully!');
        location.reload();
    }
}

function processBulkAction() {
    const actionType = document.querySelector('input[name="bulkProcessType"]:checked')?.value;
    const selectedCount = document.getElementById('selectedCount').textContent;
    
    if (!actionType) {
        alert('Please select an action type');
        return;
    }
    
    let confirmMessage = '';
    switch (actionType) {
        case 'conversion':
            confirmMessage = `Process cash conversion for ${selectedCount} employees?`;
            break;
        case 'reminders':
            confirmMessage = `Send expiry reminders to ${selectedCount} employees?`;
            break;
        case 'earnings':
            confirmMessage = `Process SIL earnings for ${selectedCount} employees?`;
            break;
    }
    
    if (confirm(confirmMessage)) {
        alert('Bulk processing completed successfully!');
        document.getElementById('bulkProcessingModal').style.display = 'none';
        location.reload();
    }
}

function exportSILReport() {
    alert('Exporting SIL report...');
    // Implementation for Excel export
}

function exportSILHistory() {
    alert('Exporting SIL history...');
    // Implementation for history export
}

function refreshSILData() {
    alert('Refreshing SIL data...');
    location.reload();
}

// Select all functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.sil-checkbox:not([disabled])');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Search functionality
document.getElementById('searchEmployee').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#silTable tbody tr');
    
    rows.forEach(row => {
        const employeeName = row.cells[1].textContent.toLowerCase();
        const employeeId = row.cells[1].textContent.toLowerCase();
        const site = row.cells[2].textContent.toLowerCase();
        
        if (employeeName.includes(searchTerm) || employeeId.includes(searchTerm) || site.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Modal close functionality
document.querySelectorAll('.modal-close, [data-modal-close]').forEach(element => {
    element.addEventListener('click', function() {
        document.querySelectorAll('.modal').forEach(modal => {
            modal.style.display = 'none';
        });
    });
});

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Highlight rows with critical expiry dates
    document.querySelectorAll('tr[data-status]').forEach(row => {
        const daysCell = row.querySelector('.days-remaining');
        if (daysCell && daysCell.textContent.includes('days')) {
            const days = parseInt(daysCell.textContent);
            if (days <= 30) {
                row.style.borderLeft = '4px solid #dc3545';
            } else if (days <= 90) {
                row.style.borderLeft = '4px solid #ffc107';
            }
        }
    });
    
    // Auto-refresh every 5 minutes to update expiry countdown
    setInterval(() => {
        // In a real implementation, this would update the days_to_expiry values
        console.log('Auto-refreshing SIL expiry countdown...');
    }, 5 * 60 * 1000);
});
</script>

<?php include_once '../includes/footer.php'; ?>