<?php
/**
 * HRIS - Overtime Management
 * Admin Portal - Manage Overtime Requests and Approvals
 * File: admin/pages/attendance/overtime.php
 */

// Page configuration
$pageTitle = 'Overtime Management';
$currentPage = 'attendance';
$pageCss = ['tables', 'forms'];
$pageJs = ['attendance'];

// Sample overtime requests
$overtimeRequests = [
    [
        'id' => 1,
        'employee_id' => '200125',
        'employee_name' => 'Juan Cruz',
        'site' => 'AMC Nueva Ecija',
        'position' => 'Sales Agent',
        'overtime_date' => '2025-01-15',
        'regular_time_out' => '17:00:00',
        'actual_time_out' => '20:00:00',
        'overtime_hours' => 3.0,
        'overtime_type' => 'weekday',
        'reason' => 'Monthly inventory and closing procedures',
        'requested_by' => 'Pedro Garcia',
        'manager_name' => 'Pedro Garcia',
        'submitted_date' => '2025-01-15 18:00:00',
        'status' => 'pending_approval',
        'priority' => 'normal',
        'remarks' => '',
        'approved_hours' => null
    ],
    [
        'id' => 2,
        'employee_id' => '300087',
        'employee_name' => 'Maria Santos',
        'site' => 'Wise Buy Lucena',
        'position' => 'Admin Staff',
        'overtime_date' => '2025-01-14',
        'regular_time_out' => '17:00:00',
        'actual_time_out' => '19:30:00',
        'overtime_hours' => 2.5,
        'overtime_type' => 'weekday',
        'reason' => 'Urgent client presentation preparation',
        'requested_by' => 'Lisa Rodriguez',
        'manager_name' => 'Lisa Rodriguez',
        'submitted_date' => '2025-01-14 19:45:00',
        'status' => 'approved',
        'priority' => 'high',
        'remarks' => 'Approved - critical client deliverable',
        'approved_hours' => 2.5
    ],
    [
        'id' => 3,
        'employee_id' => '200089',
        'employee_name' => 'Carlos Mendez',
        'site' => 'AMC Nueva Ecija',
        'position' => 'Cashier',
        'overtime_date' => '2025-01-13',
        'regular_time_out' => '17:00:00',
        'actual_time_out' => '21:00:00',
        'overtime_hours' => 4.0,
        'overtime_type' => 'weekday',
        'reason' => 'System maintenance support',
        'requested_by' => 'Pedro Garcia',
        'manager_name' => 'Pedro Garcia',
        'submitted_date' => '2025-01-13 21:15:00',
        'status' => 'rejected',
        'priority' => 'low',
        'remarks' => 'Not pre-approved, excessive hours without justification',
        'approved_hours' => 0
    ],
    [
        'id' => 4,
        'employee_id' => '800045',
        'employee_name' => 'Anna Reyes',
        'site' => 'Central Admin Office',
        'position' => 'HR Assistant',
        'overtime_date' => '2025-01-15',
        'regular_time_out' => '17:00:00',
        'actual_time_out' => '18:45:00',
        'overtime_hours' => 1.75,
        'overtime_type' => 'weekday',
        'reason' => 'Payroll processing deadline',
        'requested_by' => 'Robert Fernandez',
        'manager_name' => 'Robert Fernandez',
        'submitted_date' => '2025-01-15 18:50:00',
        'status' => 'approved',
        'priority' => 'high',
        'remarks' => 'Critical payroll deadline',
        'approved_hours' => 1.75
    ],
    [
        'id' => 5,
        'employee_id' => '500067',
        'employee_name' => 'Roberto Silva',
        'site' => 'Bravo CAA',
        'position' => 'Sales Supervisor',
        'overtime_date' => '2025-01-13',
        'regular_time_out' => '17:00:00',
        'actual_time_out' => '22:00:00',
        'overtime_hours' => 5.0,
        'overtime_type' => 'weekend',
        'reason' => 'Emergency store setup for new location',
        'requested_by' => 'Michael Torres',
        'manager_name' => 'Michael Torres',
        'submitted_date' => '2025-01-13 22:15:00',
        'status' => 'pending_approval',
        'priority' => 'urgent',
        'remarks' => '',
        'approved_hours' => null
    ]
];

// Calculate summary statistics
$pendingCount = count(array_filter($overtimeRequests, function($r) { return $r['status'] === 'pending_approval'; }));
$approvedCount = count(array_filter($overtimeRequests, function($r) { return $r['status'] === 'approved'; }));
$rejectedCount = count(array_filter($overtimeRequests, function($r) { return $r['status'] === 'rejected'; }));
$totalHours = array_sum(array_column(array_filter($overtimeRequests, function($r) { return $r['status'] === 'approved'; }), 'approved_hours'));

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
                <option value="pending_approval">Pending Approval</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
                <option value="processed">Processed</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="overtime_type">Type:</label>
            <select id="overtime_type" name="overtime_type" class="form-control">
                <option value="all">All Types</option>
                <option value="weekday">Weekday</option>
                <option value="weekend">Weekend</option>
                <option value="holiday">Holiday</option>
                <option value="rest_day">Rest Day</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="priority">Priority:</label>
            <select id="priority" name="priority" class="form-control">
                <option value="all">All Priorities</option>
                <option value="urgent">Urgent</option>
                <option value="high">High</option>
                <option value="normal">Normal</option>
                <option value="low">Low</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="date_from">Date From:</label>
            <input type="date" id="date_from" name="date_from" class="form-control">
        </div>
        
        <div class="filter-group">
            <label for="date_to">Date To:</label>
            <input type="date" id="date_to" name="date_to" class="form-control">
        </div>
        
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-search"></i> Filter
            </button>
            <a href="overtime.php" class="btn btn-secondary">
                <i class="fa fa-refresh"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="summary-cards">
    <div class="card">
        <div class="card-icon pending">
            <i class="fa fa-clock"></i>
        </div>
        <div class="card-content">
            <h3><?php echo $pendingCount; ?></h3>
            <p>Pending Requests</p>
            <small>Awaiting approval</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon approved">
            <i class="fa fa-check-circle"></i>
        </div>
        <div class="card-content">
            <h3><?php echo $approvedCount; ?></h3>
            <p>Approved Today</p>
            <small>Ready for payroll</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon hours">
            <i class="fa fa-stopwatch"></i>
        </div>
        <div class="card-content">
            <h3><?php echo number_format($totalHours, 1); ?>h</h3>
            <p>Total OT Hours</p>
            <small>This period</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon cost">
            <i class="fa fa-peso-sign"></i>
        </div>
        <div class="card-content">
            <h3>₱<?php echo number_format($totalHours * 125, 2); ?></h3>
            <p>Estimated Cost</p>
            <small>Average rate applied</small>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="page-actions">
    <div class="action-left">
        <button class="btn btn-success" onclick="bulkApprove()">
            <i class="fa fa-check-circle"></i> Bulk Approve
        </button>
        <button class="btn btn-info" onclick="exportOvertimeReport()">
            <i class="fa fa-file-excel"></i> Export Report
        </button>
    </div>
    <div class="action-right">
        <button class="btn btn-warning" onclick="sendOvertimeReminders()">
            <i class="fa fa-bell"></i> Send Reminders
        </button>
        <button class="btn btn-primary" onclick="showAddOvertime()">
            <i class="fa fa-plus"></i> Add Overtime
        </button>
    </div>
</div>

<!-- Overtime Requests Table -->
<div class="table-container">
    <div class="table-header">
        <h3><i class="fa fa-clock"></i> Overtime Requests</h3>
        <div class="table-actions">
            <input type="text" placeholder="Search employee..." id="searchEmployee" class="form-control search-input">
            <button class="btn btn-sm btn-outline" onclick="refreshOvertimeData()">
                <i class="fa fa-refresh"></i> Refresh
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="overtimeTable">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>Employee</th>
                    <th>Site</th>
                    <th>Date</th>
                    <th>Time Details</th>
                    <th>OT Hours</th>
                    <th>Type</th>
                    <th>Priority</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Manager</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($overtimeRequests as $request): ?>
                <tr data-status="<?php echo $request['status']; ?>" data-priority="<?php echo $request['priority']; ?>">
                    <td>
                        <input type="checkbox" class="overtime-checkbox" value="<?php echo $request['id']; ?>">
                    </td>
                    <td>
                        <div class="employee-info">
                            <strong><?php echo $request['employee_name']; ?></strong>
                            <small class="text-muted d-block"><?php echo $request['employee_id']; ?></small>
                            <small class="text-muted"><?php echo $request['position']; ?></small>
                        </div>
                    </td>
                    <td><?php echo $request['site']; ?></td>
                    <td>
                        <strong><?php echo date('M j, Y', strtotime($request['overtime_date'])); ?></strong>
                        <small class="text-muted d-block">
                            Submitted: <?php echo date('g:i A', strtotime($request['submitted_date'])); ?>
                        </small>
                    </td>
                    <td>
                        <div class="time-details">
                            <div class="regular-time">
                                Regular: <strong><?php echo date('g:i A', strtotime($request['regular_time_out'])); ?></strong>
                            </div>
                            <div class="actual-time">
                                Actual: <strong><?php echo date('g:i A', strtotime($request['actual_time_out'])); ?></strong>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="overtime-hours">
                            <strong class="hours-display"><?php echo number_format($request['overtime_hours'], 1); ?>h</strong>
                            <?php if($request['approved_hours'] !== null && $request['approved_hours'] != $request['overtime_hours']): ?>
                            <small class="approved-hours text-success d-block">
                                Approved: <?php echo number_format($request['approved_hours'], 1); ?>h
                            </small>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <span class="type-badge type-<?php echo $request['overtime_type']; ?>">
                            <?php echo ucwords(str_replace('_', ' ', $request['overtime_type'])); ?>
                        </span>
                    </td>
                    <td>
                        <span class="priority-badge priority-<?php echo $request['priority']; ?>">
                            <?php echo ucfirst($request['priority']); ?>
                            <?php if($request['priority'] === 'urgent'): ?>
                            <i class="fa fa-exclamation-triangle"></i>
                            <?php endif; ?>
                        </span>
                    </td>
                    <td>
                        <div class="reason-cell">
                            <p class="reason-text" title="<?php echo htmlspecialchars($request['reason']); ?>">
                                <?php echo substr($request['reason'], 0, 40) . '...'; ?>
                            </p>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo $request['status']; ?>">
                            <?php echo ucwords(str_replace('_', ' ', $request['status'])); ?>
                        </span>
                        <?php if($request['remarks']): ?>
                        <small class="text-muted d-block" title="<?php echo htmlspecialchars($request['remarks']); ?>">
                            <?php echo substr($request['remarks'], 0, 25) . '...'; ?>
                        </small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $request['manager_name']; ?></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-xs btn-primary" onclick="viewOvertimeDetails(<?php echo $request['id']; ?>)" title="View Details">
                                <i class="fa fa-eye"></i>
                            </button>
                            <?php if($request['status'] === 'pending_approval'): ?>
                            <button class="btn btn-xs btn-success" onclick="approveOvertime(<?php echo $request['id']; ?>)" title="Approve">
                                <i class="fa fa-check"></i>
                            </button>
                            <button class="btn btn-xs btn-danger" onclick="rejectOvertime(<?php echo $request['id']; ?>)" title="Reject">
                                <i class="fa fa-times"></i>
                            </button>
                            <?php endif; ?>
                            <button class="btn btn-xs btn-warning" onclick="editOvertime(<?php echo $request['id']; ?>)" title="Edit">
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

<!-- Overtime Details Modal -->
<div id="overtimeDetailsModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4>Overtime Request Details</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div class="overtime-details">
                <div class="detail-section">
                    <h5>Employee Information</h5>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Employee ID:</label>
                            <span id="detailEmployeeId"></span>
                        </div>
                        <div class="detail-item">
                            <label>Name:</label>
                            <span id="detailEmployeeName"></span>
                        </div>
                        <div class="detail-item">
                            <label>Position:</label>
                            <span id="detailPosition"></span>
                        </div>
                        <div class="detail-item">
                            <label>Site:</label>
                            <span id="detailSite"></span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h5>Overtime Details</h5>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Date:</label>
                            <span id="detailDate"></span>
                        </div>
                        <div class="detail-item">
                            <label>Type:</label>
                            <span id="detailType"></span>
                        </div>
                        <div class="detail-item">
                            <label>Priority:</label>
                            <span id="detailPriority"></span>
                        </div>
                        <div class="detail-item">
                            <label>Submitted:</label>
                            <span id="detailSubmitted"></span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h5>Time Breakdown</h5>
                    <div class="time-breakdown">
                        <div class="time-item">
                            <label>Regular Time Out:</label>
                            <span id="detailRegularOut" class="time-value"></span>
                        </div>
                        <div class="time-item">
                            <label>Actual Time Out:</label>
                            <span id="detailActualOut" class="time-value"></span>
                        </div>
                        <div class="time-item">
                            <label>Overtime Hours:</label>
                            <span id="detailOtHours" class="hours-value"></span>
                        </div>
                        <div class="time-item" id="approvedHoursItem" style="display: none;">
                            <label>Approved Hours:</label>
                            <span id="detailApprovedHours" class="hours-value"></span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h5>Reason & Justification</h5>
                    <div class="reason-section">
                        <p id="detailReason"></p>
                        <div class="requested-by">
                            <label>Requested by:</label>
                            <span id="detailRequestedBy"></span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section" id="remarksSection" style="display: none;">
                    <h5>Manager Remarks</h5>
                    <p id="detailRemarks"></p>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-success" id="approveOvertimeBtn" onclick="approveFromModal()">Approve</button>
            <button class="btn btn-danger" id="rejectOvertimeBtn" onclick="rejectFromModal()">Reject</button>
            <button class="btn btn-info" onclick="calculateOvertimePay()">Calculate Pay</button>
            <button class="btn btn-secondary" data-modal-close>Close</button>
        </div>
    </div>
</div>

<!-- Add/Edit Overtime Modal -->
<div id="addOvertimeModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4 id="overtimeModalTitle">Add Overtime Request</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addOvertimeForm">
                <input type="hidden" id="overtimeId">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="employeeId">Employee ID: <span class="required">*</span></label>
                        <input type="text" id="employeeId" class="form-control" placeholder="Enter employee ID" required>
                    </div>
                    <div class="form-group">
                        <label for="overtimeDate">Date: <span class="required">*</span></label>
                        <input type="date" id="overtimeDate" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="regularTimeOut">Regular Time Out:</label>
                        <input type="time" id="regularTimeOut" class="form-control" value="17:00">
                    </div>
                    <div class="form-group">
                        <label for="actualTimeOut">Actual Time Out: <span class="required">*</span></label>
                        <input type="time" id="actualTimeOut" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="overtimeType">Overtime Type:</label>
                        <select id="overtimeType" class="form-control">
                            <option value="weekday">Weekday</option>
                            <option value="weekend">Weekend</option>
                            <option value="holiday">Holiday</option>
                            <option value="rest_day">Rest Day</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="priority">Priority:</label>
                        <select id="priority" class="form-control">
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label for="overtimeReason">Reason: <span class="required">*</span></label>
                        <textarea id="overtimeReason" class="form-control" rows="3" placeholder="Explain the reason for overtime..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="overtimeHours">Calculated Hours:</label>
                        <input type="number" id="overtimeHours" class="form-control" step="0.25" readonly>
                    </div>
                    <div class="form-group">
                        <label for="preApproved">Pre-approved:</label>
                        <select id="preApproved" class="form-control">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="saveOvertime()">Save Overtime</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<script>
// Calculate overtime hours automatically
document.getElementById('actualTimeOut').addEventListener('change', calculateOvertimeHours);
document.getElementById('regularTimeOut').addEventListener('change', calculateOvertimeHours);

function calculateOvertimeHours() {
    const regularOut = document.getElementById('regularTimeOut').value;
    const actualOut = document.getElementById('actualTimeOut').value;
    
    if (regularOut && actualOut) {
        const regular = new Date('2000-01-01 ' + regularOut);
        const actual = new Date('2000-01-01 ' + actualOut);
        
        if (actual > regular) {
            const diffMs = actual - regular;
            const diffHours = diffMs / (1000 * 60 * 60);
            document.getElementById('overtimeHours').value = diffHours.toFixed(2);
        } else {
            document.getElementById('overtimeHours').value = '0.00';
        }
    }
}

function viewOvertimeDetails(overtimeId) {
    document.getElementById('overtimeDetailsModal').style.display = 'block';
    document.getElementById('overtimeDetailsModal').dataset.overtimeId = overtimeId;
    
    // Load overtime details
    const overtime = <?php echo json_encode($overtimeRequests); ?>.find(o => o.id == overtimeId);
    if (overtime) {
        document.getElementById('detailEmployeeId').textContent = overtime.employee_id;
        document.getElementById('detailEmployeeName').textContent = overtime.employee_name;
        document.getElementById('detailPosition').textContent = overtime.position;
        document.getElementById('detailSite').textContent = overtime.site;
        document.getElementById('detailDate').textContent = new Date(overtime.overtime_date).toLocaleDateString();
        document.getElementById('detailType').textContent = overtime.overtime_type.replace(/_/g, ' ');
        document.getElementById('detailPriority').textContent = overtime.priority;
        document.getElementById('detailSubmitted').textContent = new Date(overtime.submitted_date).toLocaleString();
        document.getElementById('detailRegularOut').textContent = new Date('2000-01-01 ' + overtime.regular_time_out).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        document.getElementById('detailActualOut').textContent = new Date('2000-01-01 ' + overtime.actual_time_out).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        document.getElementById('detailOtHours').textContent = overtime.overtime_hours + 'h';
        document.getElementById('detailReason').textContent = overtime.reason;
        document.getElementById('detailRequestedBy').textContent = overtime.requested_by;
        
        // Show approved hours if different
        if (overtime.approved_hours !== null && overtime.approved_hours !== overtime.overtime_hours) {
            document.getElementById('approvedHoursItem').style.display = 'block';
            document.getElementById('detailApprovedHours').textContent = overtime.approved_hours + 'h';
        }
        
        // Show remarks if available
        if (overtime.remarks) {
            document.getElementById('remarksSection').style.display = 'block';
            document.getElementById('detailRemarks').textContent = overtime.remarks;
        }
        
        // Show/hide action buttons based on status
        const approveBtn = document.getElementById('approveOvertimeBtn');
        const rejectBtn = document.getElementById('rejectOvertimeBtn');
        if (overtime.status === 'pending_approval') {
            approveBtn.style.display = 'inline-block';
            rejectBtn.style.display = 'inline-block';
        } else {
            approveBtn.style.display = 'none';
            rejectBtn.style.display = 'none';
        }
    }
}

function showAddOvertime() {
    document.getElementById('addOvertimeModal').style.display = 'block';
    document.getElementById('overtimeModalTitle').textContent = 'Add Overtime Request';
    document.getElementById('addOvertimeForm').reset();
    document.getElementById('overtimeId').value = '';
    document.getElementById('overtimeDate').value = new Date().toISOString().split('T')[0];
}

function editOvertime(overtimeId) {
    document.getElementById('addOvertimeModal').style.display = 'block';
    document.getElementById('overtimeModalTitle').textContent = 'Edit Overtime Request';
    document.getElementById('overtimeId').value = overtimeId;
    
    // Load overtime data for editing
    const overtime = <?php echo json_encode($overtimeRequests); ?>.find(o => o.id == overtimeId);
    if (overtime) {
        document.getElementById('employeeId').value = overtime.employee_id;
        document.getElementById('overtimeDate').value = overtime.overtime_date;
        document.getElementById('regularTimeOut').value = overtime.regular_time_out;
        document.getElementById('actualTimeOut').value = overtime.actual_time_out;
        document.getElementById('overtimeType').value = overtime.overtime_type;
        document.getElementById('priority').value = overtime.priority;
        document.getElementById('overtimeReason').value = overtime.reason;
        document.getElementById('overtimeHours').value = overtime.overtime_hours;
    }
}

function saveOvertime() {
    if (!document.getElementById('addOvertimeForm').checkValidity()) {
        alert('Please fill in all required fields');
        return;
    }
    
    const overtimeId = document.getElementById('overtimeId').value;
    const action = overtimeId ? 'updated' : 'created';
    
    if (confirm('Save overtime request?')) {
        alert('Overtime request ' + action + ' successfully!');
        document.getElementById('addOvertimeModal').style.display = 'none';
        location.reload();
    }
}

function approveOvertime(overtimeId) {
    const hours = prompt('Enter approved overtime hours:', '');
    if (hours !== null && !isNaN(hours) && hours > 0) {
        alert('Overtime approved for ' + hours + ' hours!');
        location.reload();
    }
}

function rejectOvertime(overtimeId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        alert('Overtime request rejected successfully!');
        location.reload();
    }
}

function approveFromModal() {
    const overtimeId = document.getElementById('overtimeDetailsModal').dataset.overtimeId;
    approveOvertime(overtimeId);
}

function rejectFromModal() {
    const overtimeId = document.getElementById('overtimeDetailsModal').dataset.overtimeId;
    rejectOvertime(overtimeId);
}

function bulkApprove() {
    const selected = document.querySelectorAll('.overtime-checkbox:checked');
    if (selected.length === 0) {
        alert('Please select overtime requests to approve');
        return;
    }
    
    if (confirm('Approve ' + selected.length + ' selected overtime requests?')) {
        alert('Overtime requests approved successfully!');
        location.reload();
    }
}

function calculateOvertimePay() {
    alert('Opening overtime pay calculator...');
    // Implement overtime pay calculation
}

function exportOvertimeReport() {
    alert('Exporting overtime report...');
    // Implement Excel export
}

function sendOvertimeReminders() {
    alert('Sending overtime approval reminders...');
    // Implement reminder functionality
}

function refreshOvertimeData() {
    alert('Refreshing overtime data...');
    location.reload();
}

// Select all functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.overtime-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Search functionality
document.getElementById('searchEmployee').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#overtimeTable tbody tr');
    
    rows.forEach(row => {
        const employeeName = row.cells[1].textContent.toLowerCase();
        const employeeId = row.cells[1].textContent.toLowerCase();
        
        if (employeeName.includes(searchTerm) || employeeId.includes(searchTerm)) {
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
</script>

<?php include_once '../includes/footer.php'; ?>