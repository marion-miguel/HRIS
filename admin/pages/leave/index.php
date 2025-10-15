<?php
/**
 * HRIS - Leave Management Dashboard
 * Admin Portal - Leave Management Overview
 * File: admin/pages/leave/index.php
 */

// Page configuration
$pageTitle = 'Leave Management';
$currentPage = 'leave';
$pageCss = ['dashboard', 'tables'];
$pageJs = ['attendance'];

// Sample leave statistics
$leaveStats = [
    'pending_requests' => 15,
    'approved_today' => 8,
    'employees_on_leave' => 23,
    'sil_expiring' => 12,
    'total_leave_days' => 156,
    'rejected_requests' => 3
];

// Sample recent leave requests
$recentLeaveRequests = [
    [
        'id' => 1,
        'employee_id' => '200125',
        'employee_name' => 'Juan Cruz',
        'site' => 'AMC Nueva Ecija',
        'leave_type' => 'sick_leave',
        'start_date' => '2025-01-16',
        'end_date' => '2025-01-17',
        'days' => 2,
        'reason' => 'Medical checkup and recovery',
        'status' => 'pending_manager',
        'submitted_date' => '2025-01-15 14:30:00',
        'manager_name' => 'Pedro Garcia'
    ],
    [
        'id' => 2,
        'employee_id' => '300087',
        'employee_name' => 'Maria Santos',
        'site' => 'Wise Buy Lucena',
        'leave_type' => 'vacation_leave',
        'start_date' => '2025-01-20',
        'end_date' => '2025-01-22',
        'days' => 3,
        'reason' => 'Family vacation',
        'status' => 'approved',
        'submitted_date' => '2025-01-14 09:15:00',
        'manager_name' => 'Lisa Rodriguez'
    ],
    [
        'id' => 3,
        'employee_id' => '800045',
        'employee_name' => 'Anna Reyes',
        'site' => 'Central Admin Office',
        'leave_type' => 'sil',
        'start_date' => '2025-01-18',
        'end_date' => '2025-01-18',
        'days' => 1,
        'reason' => 'Personal matters',
        'status' => 'pending_hr',
        'submitted_date' => '2025-01-15 16:00:00',
        'manager_name' => 'Robert Fernandez'
    ],
    [
        'id' => 4,
        'employee_id' => '500067',
        'employee_name' => 'Roberto Silva',
        'site' => 'Bravo CAA',
        'leave_type' => 'emergency_leave',
        'start_date' => '2025-01-15',
        'end_date' => '2025-01-15',
        'days' => 1,
        'reason' => 'Family emergency',
        'status' => 'approved',
        'submitted_date' => '2025-01-15 07:30:00',
        'manager_name' => 'Michael Torres'
    ]
];

// Sample SIL expiring soon
$silExpiringEmployees = [
    [
        'employee_id' => '200089',
        'employee_name' => 'Carlos Mendez',
        'site' => 'AMC Nueva Ecija',
        'sil_balance' => 4.5,
        'expiry_date' => '2025-03-31',
        'days_to_expiry' => 75
    ],
    [
        'employee_id' => '400156',
        'employee_name' => 'Patricia Wong',
        'site' => 'Wise Choice Malabon',
        'sil_balance' => 3.0,
        'expiry_date' => '2025-02-28',
        'days_to_expiry' => 44
    ],
    [
        'employee_id' => '300234',
        'employee_name' => 'Jose Ramirez',
        'site' => 'Wise Buy Lucena',
        'sil_balance' => 5.0,
        'expiry_date' => '2025-04-15',
        'days_to_expiry' => 90
    ]
];

// Sample current employees on leave
$employeesOnLeave = [
    [
        'employee_id' => '200145',
        'employee_name' => 'Linda Garcia',
        'site' => 'AMC Nueva Ecija',
        'leave_type' => 'maternity_leave',
        'start_date' => '2025-01-10',
        'end_date' => '2025-03-25',
        'days_remaining' => 68,
        'status' => 'ongoing'
    ],
    [
        'employee_id' => '500234',
        'employee_name' => 'Mark Santos',
        'site' => 'Bravo CAA',
        'leave_type' => 'sick_leave',
        'start_date' => '2025-01-14',
        'end_date' => '2025-01-16',
        'days_remaining' => 1,
        'status' => 'ongoing'
    ],
    [
        'employee_id' => '800123',
        'employee_name' => 'Diana Cruz',
        'site' => 'Central Admin Office',
        'leave_type' => 'vacation_leave',
        'start_date' => '2025-01-15',
        'end_date' => '2025-01-19',
        'days_remaining' => 4,
        'status' => 'ongoing'
    ]
];

// Include header
include_once '../../shared/config/config.php';
include_once '../includes/header.php';
?>

<!-- Summary Cards -->
<div class="summary-cards">
    <div class="card">
        <div class="card-icon pending">
            <i class="fa fa-clock"></i>
        </div>
        <div class="card-content">
            <h3><?php echo $leaveStats['pending_requests']; ?></h3>
            <p>Pending Requests</p>
            <small>Awaiting approval</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon approved">
            <i class="fa fa-check-circle"></i>
        </div>
        <div class="card-content">
            <h3><?php echo $leaveStats['approved_today']; ?></h3>
            <p>Approved Today</p>
            <small>Ready for processing</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon on-leave">
            <i class="fa fa-calendar-times"></i>
        </div>
        <div class="card-content">
            <h3><?php echo $leaveStats['employees_on_leave']; ?></h3>
            <p>On Leave</p>
            <small>Currently away</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon sil-expiring">
            <i class="fa fa-exclamation-triangle"></i>
        </div>
        <div class="card-content">
            <h3><?php echo $leaveStats['sil_expiring']; ?></h3>
            <p>SIL Expiring</p>
            <small>Within 90 days</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon total-days">
            <i class="fa fa-calendar-alt"></i>
        </div>
        <div class="card-content">
            <h3><?php echo $leaveStats['total_leave_days']; ?></h3>
            <p>Total Leave Days</p>
            <small>This month</small>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <h3><i class="fa fa-bolt"></i> Quick Actions</h3>
    <div class="action-buttons">
        <a href="applications.php" class="btn btn-primary">
            <i class="fa fa-file-alt"></i>
            View Applications
        </a>
        <a href="sil.php" class="btn btn-warning">
            <i class="fa fa-calendar-check"></i>
            Manage SIL
        </a>
        <a href="calendar.php" class="btn btn-info">
            <i class="fa fa-calendar"></i>
            Holiday Calendar
        </a>
        <a href="policies.php" class="btn btn-secondary">
            <i class="fa fa-cogs"></i>
            Leave Policies
        </a>
    </div>
</div>

<!-- Main Dashboard Grid -->
<div class="dashboard-grid">
    <!-- Recent Leave Requests -->
    <div class="data-section">
        <div class="section-header">
            <h3><i class="fa fa-file-alt"></i> Recent Leave Requests</h3>
            <a href="applications.php" class="btn btn-sm btn-outline">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Site</th>
                        <th>Leave Type</th>
                        <th>Duration</th>
                        <th>Dates</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recentLeaveRequests as $request): ?>
                    <tr>
                        <td>
                            <div class="employee-info">
                                <strong><?php echo $request['employee_name']; ?></strong>
                                <small class="text-muted d-block"><?php echo $request['employee_id']; ?></small>
                            </div>
                        </td>
                        <td><?php echo $request['site']; ?></td>
                        <td>
                            <span class="leave-type-badge <?php echo $request['leave_type']; ?>">
                                <?php echo ucwords(str_replace('_', ' ', $request['leave_type'])); ?>
                            </span>
                        </td>
                        <td>
                            <strong><?php echo $request['days']; ?> day<?php echo $request['days'] > 1 ? 's' : ''; ?></strong>
                        </td>
                        <td>
                            <div class="leave-dates">
                                <strong><?php echo date('M j', strtotime($request['start_date'])); ?></strong>
                                <?php if($request['start_date'] !== $request['end_date']): ?>
                                - <strong><?php echo date('M j', strtotime($request['end_date'])); ?></strong>
                                <?php endif; ?>
                                <small class="text-muted d-block">
                                    Submitted: <?php echo date('M j, g:i A', strtotime($request['submitted_date'])); ?>
                                </small>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $request['status']; ?>">
                                <?php echo ucwords(str_replace('_', ' ', $request['status'])); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-xs btn-primary" onclick="viewLeaveDetails(<?php echo $request['id']; ?>)">
                                    <i class="fa fa-eye"></i>
                                </button>
                                <?php if(strpos($request['status'], 'pending') !== false): ?>
                                <button class="btn btn-xs btn-success" onclick="approveLeave(<?php echo $request['id']; ?>)">
                                    <i class="fa fa-check"></i>
                                </button>
                                <button class="btn btn-xs btn-danger" onclick="rejectLeave(<?php echo $request['id']; ?>)">
                                    <i class="fa fa-times"></i>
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

    <!-- SIL Expiring Soon -->
    <div class="data-section">
        <div class="section-header">
            <h3><i class="fa fa-exclamation-triangle"></i> SIL Expiring Soon</h3>
            <a href="sil.php" class="btn btn-sm btn-outline">Manage SIL</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Site</th>
                        <th>SIL Balance</th>
                        <th>Expiry Date</th>
                        <th>Days Left</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($silExpiringEmployees as $employee): ?>
                    <tr>
                        <td>
                            <div class="employee-info">
                                <strong><?php echo $employee['employee_name']; ?></strong>
                                <small class="text-muted d-block"><?php echo $employee['employee_id']; ?></small>
                            </div>
                        </td>
                        <td><?php echo $employee['site']; ?></td>
                        <td>
                            <span class="sil-balance"><?php echo $employee['sil_balance']; ?> days</span>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($employee['expiry_date'])); ?></td>
                        <td>
                            <span class="days-remaining <?php echo $employee['days_to_expiry'] < 60 ? 'urgent' : 'warning'; ?>">
                                <?php echo $employee['days_to_expiry']; ?> days
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-xs btn-warning" onclick="sendSILReminder('<?php echo $employee['employee_id']; ?>')">
                                    <i class="fa fa-bell"></i>
                                </button>
                                <button class="btn btn-xs btn-info" onclick="convertSIL('<?php echo $employee['employee_id']; ?>')">
                                    <i class="fa fa-exchange-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Employees Currently on Leave -->
    <div class="data-section">
        <div class="section-header">
            <h3><i class="fa fa-users"></i> Currently on Leave</h3>
            <div class="section-actions">
                <button class="btn btn-sm btn-info" onclick="exportLeaveReport()">
                    <i class="fa fa-file-excel"></i> Export
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Site</th>
                        <th>Leave Type</th>
                        <th>Period</th>
                        <th>Days Left</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($employeesOnLeave as $employee): ?>
                    <tr>
                        <td>
                            <div class="employee-info">
                                <strong><?php echo $employee['employee_name']; ?></strong>
                                <small class="text-muted d-block"><?php echo $employee['employee_id']; ?></small>
                            </div>
                        </td>
                        <td><?php echo $employee['site']; ?></td>
                        <td>
                            <span class="leave-type-badge <?php echo $employee['leave_type']; ?>">
                                <?php echo ucwords(str_replace('_', ' ', $employee['leave_type'])); ?>
                            </span>
                        </td>
                        <td>
                            <div class="leave-period">
                                <strong><?php echo date('M j', strtotime($employee['start_date'])); ?></strong>
                                - <strong><?php echo date('M j', strtotime($employee['end_date'])); ?></strong>
                            </div>
                        </td>
                        <td>
                            <span class="days-remaining <?php echo $employee['days_remaining'] <= 3 ? 'ending-soon' : ''; ?>">
                                <?php echo $employee['days_remaining']; ?> days
                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $employee['status']; ?>">
                                <?php echo ucfirst($employee['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-xs btn-primary" onclick="viewLeaveHistory('<?php echo $employee['employee_id']; ?>')">
                                    <i class="fa fa-history"></i>
                                </button>
                                <button class="btn btn-xs btn-warning" onclick="extendLeave('<?php echo $employee['employee_id']; ?>')">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Leave Statistics Chart -->
    <div class="data-section chart-section">
        <div class="section-header">
            <h3><i class="fa fa-chart-bar"></i> Leave Statistics</h3>
            <div class="chart-controls">
                <select id="chartPeriod" class="form-control form-control-sm">
                    <option value="month">This Month</option>
                    <option value="quarter">This Quarter</option>
                    <option value="year">This Year</option>
                </select>
            </div>
        </div>
        <div class="chart-container">
            <canvas id="leaveStatsChart" width="400" height="200"></canvas>
        </div>
    </div>
</div>

<!-- Leave Details Modal -->
<div id="leaveDetailsModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4>Leave Request Details</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="leaveDetailsContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-success" id="approveLeaveBtn" onclick="approveFromModal()">Approve</button>
            <button class="btn btn-danger" id="rejectLeaveBtn" onclick="rejectFromModal()">Reject</button>
            <button class="btn btn-info" onclick="downloadLeaveForm()">Download Form</button>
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
                <input type="hidden" id="silEmployeeId">
                <div class="form-group">
                    <label for="silEmployeeName">Employee:</label>
                    <input type="text" id="silEmployeeName" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="currentSilBalance">Current SIL Balance:</label>
                    <input type="text" id="currentSilBalance" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="convertDays">Days to Convert: <span class="required">*</span></label>
                    <input type="number" id="convertDays" class="form-control" step="0.5" min="0.5" required>
                </div>
                <div class="form-group">
                    <label for="dailyRate">Daily Rate:</label>
                    <input type="number" id="dailyRate" class="form-control" step="0.01" readonly>
                </div>
                <div class="form-group">
                    <label for="conversionAmount">Conversion Amount:</label>
                    <input type="text" id="conversionAmount" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="conversionReason">Reason:</label>
                    <textarea id="conversionReason" class="form-control" rows="3" placeholder="Reason for SIL conversion..."></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="processSILConversion()">Process Conversion</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<script>
// Initialize chart (placeholder implementation)
document.addEventListener('DOMContentLoaded', function() {
    // Sample chart data - would normally come from backend
    const chartData = {
        labels: ['Sick Leave', 'Vacation Leave', 'SIL', 'Emergency', 'Maternity', 'Others'],
        data: [35, 28, 22, 8, 5, 2]
    };
    
    // Initialize chart using Chart.js or similar library
    // This is a placeholder - actual implementation would use a charting library
    console.log('Leave statistics chart would be rendered here with data:', chartData);
});

function viewLeaveDetails(leaveId) {
    document.getElementById('leaveDetailsModal').style.display = 'block';
    document.getElementById('leaveDetailsModal').dataset.leaveId = leaveId;
    
    // Load leave details
    const leave = <?php echo json_encode($recentLeaveRequests); ?>.find(l => l.id == leaveId);
    if (leave) {
        document.getElementById('leaveDetailsContent').innerHTML = `
            <div class="leave-details">
                <div class="detail-section">
                    <h5>Employee Information</h5>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Employee ID:</label>
                            <span>${leave.employee_id}</span>
                        </div>
                        <div class="detail-item">
                            <label>Name:</label>
                            <span>${leave.employee_name}</span>
                        </div>
                        <div class="detail-item">
                            <label>Site:</label>
                            <span>${leave.site}</span>
                        </div>
                        <div class="detail-item">
                            <label>Manager:</label>
                            <span>${leave.manager_name}</span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h5>Leave Details</h5>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Leave Type:</label>
                            <span>${leave.leave_type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())}</span>
                        </div>
                        <div class="detail-item">
                            <label>Duration:</label>
                            <span>${leave.days} day${leave.days > 1 ? 's' : ''}</span>
                        </div>
                        <div class="detail-item">
                            <label>Start Date:</label>
                            <span>${new Date(leave.start_date).toLocaleDateString()}</span>
                        </div>
                        <div class="detail-item">
                            <label>End Date:</label>
                            <span>${new Date(leave.end_date).toLocaleDateString()}</span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h5>Reason</h5>
                    <p>${leave.reason}</p>
                </div>
                
                <div class="detail-section">
                    <h5>Status & Timeline</h5>
                    <div class="status-timeline">
                        <div class="timeline-item">
                            <span class="timeline-date">${new Date(leave.submitted_date).toLocaleString()}</span>
                            <span class="timeline-status">Submitted</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Show/hide action buttons
        const approveBtn = document.getElementById('approveLeaveBtn');
        const rejectBtn = document.getElementById('rejectLeaveBtn');
        if (leave.status.includes('pending')) {
            approveBtn.style.display = 'inline-block';
            rejectBtn.style.display = 'inline-block';
        } else {
            approveBtn.style.display = 'none';
            rejectBtn.style.display = 'none';
        }
    }
}

function approveLeave(leaveId) {
    if (confirm('Are you sure you want to approve this leave request?')) {
        alert('Leave request approved successfully!');
        location.reload();
    }
}

function rejectLeave(leaveId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        alert('Leave request rejected successfully!');
        location.reload();
    }
}

function approveFromModal() {
    const leaveId = document.getElementById('leaveDetailsModal').dataset.leaveId;
    approveLeave(leaveId);
}

function rejectFromModal() {
    const leaveId = document.getElementById('leaveDetailsModal').dataset.leaveId;
    rejectLeave(leaveId);
}

function sendSILReminder(employeeId) {
    if (confirm('Send SIL expiration reminder to employee ' + employeeId + '?')) {
        alert('SIL expiration reminder sent successfully!');
    }
}

function convertSIL(employeeId) {
    document.getElementById('silConversionModal').style.display = 'block';
    document.getElementById('silEmployeeId').value = employeeId;
    
    // Load employee SIL data
    const employee = <?php echo json_encode($silExpiringEmployees); ?>.find(e => e.employee_id == employeeId);
    if (employee) {
        document.getElementById('silEmployeeName').value = employee.employee_name;
        document.getElementById('currentSilBalance').value = employee.sil_balance + ' days';
        document.getElementById('dailyRate').value = '500.00'; // Sample rate
        
        // Calculate conversion amount when days change
        document.getElementById('convertDays').addEventListener('input', function() {
            const days = parseFloat(this.value) || 0;
            const rate = parseFloat(document.getElementById('dailyRate').value) || 0;
            document.getElementById('conversionAmount').value = '₱' + (days * rate).toFixed(2);
        });
    }
}

function processSILConversion() {
    if (confirm('Process SIL to cash conversion?')) {
        alert('SIL conversion processed successfully!');
        document.getElementById('silConversionModal').style.display = 'none';
        location.reload();
    }
}

function viewLeaveHistory(employeeId) {
    alert('Viewing leave history for employee ' + employeeId);
    // Implement leave history view
}

function extendLeave(employeeId) {
    const additionalDays = prompt('Enter additional leave days:');
    if (additionalDays && !isNaN(additionalDays) && additionalDays > 0) {
        if (confirm('Extend leave by ' + additionalDays + ' days?')) {
            alert('Leave extended successfully!');
            location.reload();
        }
    }
}

function exportLeaveReport() {
    alert('Exporting leave report...');
    // Implement Excel export
}

function downloadLeaveForm() {
    alert('Downloading leave form...');
    // Implement form download
}

// Chart period change handler
document.getElementById('chartPeriod').addEventListener('change', function() {
    const period = this.value;
    alert('Loading leave statistics for: ' + period);
    // Implement chart data refresh
});

// Modal close functionality
document.querySelectorAll('.modal-close, [data-modal-close]').forEach(element => {
    element.addEventListener('click', function() {
        document.querySelectorAll('.modal').forEach(modal => {
            modal.style.display = 'none';
        });
    });
});
</script>

<?php include_once '../includes/footer.php'; ?>