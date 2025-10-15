<?php
/**
 * HRIS - Leave Applications Management
 * Admin Portal - Manage Leave Applications
 * File: admin/pages/leave/applications.php
 */

// Page configuration
$pageTitle = 'Leave Applications';
$currentPage = 'leave';
$pageCss = ['tables', 'forms'];
$pageJs = ['attendance'];

// Sample leave applications
$leaveApplications = [
    [
        'id' => 1,
        'employee_id' => '200125',
        'employee_name' => 'Juan Cruz',
        'site' => 'AMC Nueva Ecija',
        'position' => 'Sales Agent',
        'leave_type' => 'sick_leave',
        'start_date' => '2025-01-16',
        'end_date' => '2025-01-17',
        'days' => 2,
        'reason' => 'Medical checkup and recovery time needed',
        'medical_certificate' => 'medical_cert_200125.pdf',
        'status' => 'pending_manager',
        'submitted_date' => '2025-01-15 14:30:00',
        'manager_name' => 'Pedro Garcia',
        'priority' => 'normal',
        'leave_balance' => 8.5,
        'remarks' => ''
    ],
    [
        'id' => 2,
        'employee_id' => '300087',
        'employee_name' => 'Maria Santos',
        'site' => 'Wise Buy Lucena',
        'position' => 'Admin Staff',
        'leave_type' => 'vacation_leave',
        'start_date' => '2025-01-20',
        'end_date' => '2025-01-24',
        'days' => 5,
        'reason' => 'Family vacation - pre-planned trip to Palawan',
        'medical_certificate' => '',
        'status' => 'approved',
        'submitted_date' => '2025-01-14 09:15:00',
        'manager_name' => 'Lisa Rodriguez',
        'priority' => 'low',
        'leave_balance' => 12.0,
        'remarks' => 'Approved - adequate leave balance and advance notice'
    ],
    [
        'id' => 3,
        'employee_id' => '800045',
        'employee_name' => 'Anna Reyes',
        'site' => 'Central Admin Office',
        'position' => 'HR Assistant',
        'leave_type' => 'sil',
        'start_date' => '2025-01-18',
        'end_date' => '2025-01-18',
        'days' => 1,
        'reason' => 'Personal matters - need to handle bank documents',
        'medical_certificate' => '',
        'status' => 'pending_hr',
        'submitted_date' => '2025-01-15 16:00:00',
        'manager_name' => 'Robert Fernandez',
        'priority' => 'normal',
        'leave_balance' => 3.5,
        'remarks' => 'Manager approved, pending HR final review'
    ],
    [
        'id' => 4,
        'employee_id' => '500067',
        'employee_name' => 'Roberto Silva',
        'site' => 'Bravo CAA',
        'position' => 'Sales Supervisor',
        'leave_type' => 'emergency_leave',
        'start_date' => '2025-01-15',
        'end_date' => '2025-01-15',
        'days' => 1,
        'reason' => 'Family emergency - hospitalized mother',
        'medical_certificate' => '',
        'status' => 'approved',
        'submitted_date' => '2025-01-15 07:30:00',
        'manager_name' => 'Michael Torres',
        'priority' => 'urgent',
        'leave_balance' => 5.0,
        'remarks' => 'Emergency approved immediately'
    ],
    [
        'id' => 5,
        'employee_id' => '200234',
        'employee_name' => 'Patricia Wong',
        'site' => 'AMC Nueva Ecija',
        'position' => 'Cashier',
        'leave_type' => 'maternity_leave',
        'start_date' => '2025-02-01',
        'end_date' => '2025-05-01',
        'days' => 90,
        'reason' => 'Maternity leave for childbirth and recovery',
        'medical_certificate' => 'maternity_cert_200234.pdf',
        'status' => 'approved',
        'submitted_date' => '2025-01-10 10:00:00',
        'manager_name' => 'Pedro Garcia',
        'priority' => 'high',
        'leave_balance' => 0, // Special leave type
        'remarks' => 'Maternity benefits applied'
    ],
    [
        'id' => 6,
        'employee_id' => '400156',
        'employee_name' => 'Carlos Mendez',
        'site' => 'Wise Choice Malabon',
        'position' => 'Sales Agent',
        'leave_type' => 'vacation_leave',
        'start_date' => '2025-01-13',
        'end_date' => '2025-01-15',
        'days' => 3,
        'reason' => 'Filed leave one day before holiday (Maundy Thursday)',
        'medical_certificate' => '',
        'status' => 'rejected',
        'submitted_date' => '2025-01-12 17:00:00',
        'manager_name' => 'Sarah Lim',
        'priority' => 'low',
        'leave_balance' => 7.5,
        'remarks' => 'Rejected - leave filed one day before holiday, violates company policy'
    ]
];

// Filter applications
$selectedStatus = isset($_GET['status']) ? $_GET['status'] : 'all';
$selectedType = isset($_GET['leave_type']) ? $_GET['leave_type'] : 'all';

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
                <option value="all" <?php echo $selectedStatus == 'all' ? 'selected' : ''; ?>>All Status</option>
                <option value="pending_manager" <?php echo $selectedStatus == 'pending_manager' ? 'selected' : ''; ?>>Pending Manager</option>
                <option value="pending_hr" <?php echo $selectedStatus == 'pending_hr' ? 'selected' : ''; ?>>Pending HR</option>
                <option value="approved" <?php echo $selectedStatus == 'approved' ? 'selected' : ''; ?>>Approved</option>
                <option value="rejected" <?php echo $selectedStatus == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                <option value="cancelled" <?php echo $selectedStatus == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="leave_type">Leave Type:</label>
            <select id="leave_type" name="leave_type" class="form-control">
                <option value="all" <?php echo $selectedType == 'all' ? 'selected' : ''; ?>>All Types</option>
                <option value="sick_leave" <?php echo $selectedType == 'sick_leave' ? 'selected' : ''; ?>>Sick Leave</option>
                <option value="vacation_leave" <?php echo $selectedType == 'vacation_leave' ? 'selected' : ''; ?>>Vacation Leave</option>
                <option value="sil" <?php echo $selectedType == 'sil' ? 'selected' : ''; ?>>Service Incentive Leave</option>
                <option value="emergency_leave" <?php echo $selectedType == 'emergency_leave' ? 'selected' : ''; ?>>Emergency Leave</option>
                <option value="maternity_leave" <?php echo $selectedType == 'maternity_leave' ? 'selected' : ''; ?>>Maternity Leave</option>
                <option value="paternity_leave" <?php echo $selectedType == 'paternity_leave' ? 'selected' : ''; ?>>Paternity Leave</option>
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
            <a href="applications.php" class="btn btn-secondary">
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
            <h3><?php echo count(array_filter($leaveApplications, function($app) { return strpos($app['status'], 'pending') !== false; })); ?></h3>
            <p>Pending Applications</p>
            <small>Awaiting approval</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon approved">
            <i class="fa fa-check-circle"></i>
        </div>
        <div class="card-content">
            <h3><?php echo count(array_filter($leaveApplications, function($app) { return $app['status'] === 'approved'; })); ?></h3>
            <p>Approved</p>
            <small>Ready for implementation</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon urgent">
            <i class="fa fa-exclamation-triangle"></i>
        </div>
        <div class="card-content">
            <h3><?php echo count(array_filter($leaveApplications, function($app) { return $app['priority'] === 'urgent'; })); ?></h3>
            <p>Urgent Applications</p>
            <small>Requires immediate attention</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon total">
            <i class="fa fa-calendar-alt"></i>
        </div>
        <div class="card-content">
            <h3><?php echo array_sum(array_column($leaveApplications, 'days')); ?></h3>
            <p>Total Leave Days</p>
            <small>This period</small>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="page-actions">
    <div class="action-left">
        <button class="btn btn-success" onclick="bulkApproveApplications()">
            <i class="fa fa-check-circle"></i> Bulk Approve
        </button>
        <button class="btn btn-info" onclick="exportApplications()">
            <i class="fa fa-file-excel"></i> Export Report
        </button>
    </div>
    <div class="action-right">
        <button class="btn btn-warning" onclick="sendApplicationReminders()">
            <i class="fa fa-bell"></i> Send Reminders
        </button>
        <button class="btn btn-primary" onclick="showAddApplication()">
            <i class="fa fa-plus"></i> Add Application
        </button>
    </div>
</div>

<!-- Applications Table -->
<div class="table-container">
    <div class="table-header">
        <h3><i class="fa fa-file-alt"></i> Leave Applications</h3>
        <div class="table-actions">
            <input type="text" placeholder="Search employee..." id="searchEmployee" class="form-control search-input">
            <button class="btn btn-sm btn-outline" onclick="refreshApplications()">
                <i class="fa fa-refresh"></i> Refresh
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="applicationsTable">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>Employee</th>
                    <th>Site</th>
                    <th>Leave Type</th>
                    <th>Duration</th>
                    <th>Dates</th>
                    <th>Balance</th>
                    <th>Reason</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Manager</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($leaveApplications as $application): ?>
                <tr data-status="<?php echo $application['status']; ?>" data-priority="<?php echo $application['priority']; ?>">
                    <td>
                        <input type="checkbox" class="application-checkbox" value="<?php echo $application['id']; ?>">
                    </td>
                    <td>
                        <div class="employee-info">
                            <strong><?php echo $application['employee_name']; ?></strong>
                            <small class="text-muted d-block"><?php echo $application['employee_id']; ?></small>
                            <small class="text-muted"><?php echo $application['position']; ?></small>
                        </div>
                    </td>
                    <td><?php echo $application['site']; ?></td>
                    <td>
                        <span class="leave-type-badge <?php echo $application['leave_type']; ?>">
                            <?php echo ucwords(str_replace('_', ' ', $application['leave_type'])); ?>
                        </span>
                        <?php if($application['medical_certificate']): ?>
                        <small class="medical-cert d-block">
                            <i class="fa fa-file-medical"></i> Medical cert
                        </small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong class="leave-duration"><?php echo $application['days']; ?> day<?php echo $application['days'] > 1 ? 's' : ''; ?></strong>
                    </td>
                    <td>
                        <div class="leave-dates">
                            <strong><?php echo date('M j', strtotime($application['start_date'])); ?></strong>
                            <?php if($application['start_date'] !== $application['end_date']): ?>
                            - <strong><?php echo date('M j, Y', strtotime($application['end_date'])); ?></strong>
                            <?php else: ?>
                            <small class="text-muted"><?php echo date('Y', strtotime($application['start_date'])); ?></small>
                            <?php endif; ?>
                            <small class="text-muted d-block">
                                Filed: <?php echo date('M j, g:i A', strtotime($application['submitted_date'])); ?>
                            </small>
                        </div>
                    </td>
                    <td>
                        <?php if($application['leave_type'] !== 'maternity_leave'): ?>
                        <div class="leave-balance">
                            <span class="balance-value <?php echo $application['leave_balance'] < $application['days'] ? 'insufficient' : ''; ?>">
                                <?php echo $application['leave_balance']; ?> days
                            </span>
                            <?php if($application['leave_balance'] < $application['days']): ?>
                            <small class="text-danger d-block">Insufficient balance</small>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                        <span class="special-leave">Special Leave</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="reason-cell">
                            <p class="reason-text" title="<?php echo htmlspecialchars($application['reason']); ?>">
                                <?php echo substr($application['reason'], 0, 40) . '...'; ?>
                            </p>
                        </div>
                    </td>
                    <td>
                        <span class="priority-badge priority-<?php echo $application['priority']; ?>">
                            <?php echo ucfirst($application['priority']); ?>
                            <?php if($application['priority'] === 'urgent'): ?>
                            <i class="fa fa-exclamation-triangle"></i>
                            <?php endif; ?>
                        </span>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo $application['status']; ?>">
                            <?php echo ucwords(str_replace('_', ' ', $application['status'])); ?>
                        </span>
                        <?php if($application['remarks']): ?>
                        <small class="text-muted d-block" title="<?php echo htmlspecialchars($application['remarks']); ?>">
                            <?php echo substr($application['remarks'], 0, 25) . '...'; ?>
                        </small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $application['manager_name']; ?></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-xs btn-primary" onclick="viewApplicationDetails(<?php echo $application['id']; ?>)" title="View Details">
                                <i class="fa fa-eye"></i>
                            </button>
                            <?php if(strpos($application['status'], 'pending') !== false): ?>
                            <button class="btn btn-xs btn-success" onclick="approveApplication(<?php echo $application['id']; ?>)" title="Approve">
                                <i class="fa fa-check"></i>
                            </button>
                            <button class="btn btn-xs btn-danger" onclick="rejectApplication(<?php echo $application['id']; ?>)" title="Reject">
                                <i class="fa fa-times"></i>
                            </button>
                            <?php endif; ?>
                            <button class="btn btn-xs btn-warning" onclick="editApplication(<?php echo $application['id']; ?>)" title="Edit">
                                <i class="fa fa-edit"></i>
                            </button>
                            <?php if($application['medical_certificate']): ?>
                            <button class="btn btn-xs btn-info" onclick="viewDocument('<?php echo $application['medical_certificate']; ?>')" title="View Certificate">
                                <i class="fa fa-file-medical"></i>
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

<!-- Pagination -->
<div class="pagination-container">
    <div class="pagination-info">
        Showing <?php echo count($leaveApplications); ?> of <?php echo count($leaveApplications); ?> applications
    </div>
    <div class="pagination">
        <a href="#" class="page-link disabled">&laquo; Previous</a>
        <a href="#" class="page-link active">1</a>
        <a href="#" class="page-link">2</a>
        <a href="#" class="page-link">3</a>
        <a href="#" class="page-link">Next &raquo;</a>
    </div>
</div>

<!-- Application Details Modal -->
<div id="applicationDetailsModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4>Leave Application Details</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="applicationDetailsContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-success" id="approveAppBtn" onclick="approveFromModal()">Approve</button>
            <button class="btn btn-danger" id="rejectAppBtn" onclick="rejectFromModal()">Reject</button>
            <button class="btn btn-info" onclick="printApplication()">Print Application</button>
            <button class="btn btn-secondary" data-modal-close>Close</button>
        </div>
    </div>
</div>

<!-- Add/Edit Application Modal -->
<div id="addApplicationModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4 id="applicationModalTitle">Add Leave Application</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addApplicationForm">
                <input type="hidden" id="applicationId">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="appEmployeeId">Employee ID: <span class="required">*</span></label>
                        <input type="text" id="appEmployeeId" class="form-control" placeholder="Enter employee ID" required>
                    </div>
                    <div class="form-group">
                        <label for="appLeaveType">Leave Type: <span class="required">*</span></label>
                        <select id="appLeaveType" class="form-control" required>
                            <option value="">Select leave type...</option>
                            <option value="sick_leave">Sick Leave</option>
                            <option value="vacation_leave">Vacation Leave</option>
                            <option value="sil">Service Incentive Leave</option>
                            <option value="emergency_leave">Emergency Leave</option>
                            <option value="maternity_leave">Maternity Leave</option>
                            <option value="paternity_leave">Paternity Leave</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="appStartDate">Start Date: <span class="required">*</span></label>
                        <input type="date" id="appStartDate" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="appEndDate">End Date: <span class="required">*</span></label>
                        <input type="date" id="appEndDate" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="appDays">Total Days:</label>
                        <input type="number" id="appDays" class="form-control" step="0.5" readonly>
                    </div>
                    <div class="form-group">
                        <label for="appPriority">Priority:</label>
                        <select id="appPriority" class="form-control">
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label for="appReason">Reason: <span class="required">*</span></label>
                        <textarea id="appReason" class="form-control" rows="3" placeholder="Please provide reason for leave..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="appMedicalCert">Medical Certificate:</label>
                        <input type="file" id="appMedicalCert" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">Required for sick leave</small>
                    </div>
                    <div class="form-group">
                        <label for="appStatus">Status:</label>
                        <select id="appStatus" class="form-control">
                            <option value="pending_manager">Pending Manager</option>
                            <option value="pending_hr">Pending HR</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="saveApplication()">Save Application</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<script>
// Calculate leave days automatically
document.getElementById('appStartDate').addEventListener('change', calculateLeaveDays);
document.getElementById('appEndDate').addEventListener('change', calculateLeaveDays);

function calculateLeaveDays() {
    const startDate = new Date(document.getElementById('appStartDate').value);
    const endDate = new Date(document.getElementById('appEndDate').value);
    
    if (startDate && endDate && endDate >= startDate) {
        const timeDiff = endDate.getTime() - startDate.getTime();
        const daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1;
        document.getElementById('appDays').value = daysDiff;
    } else {
        document.getElementById('appDays').value = '';
    }
}

function viewApplicationDetails(applicationId) {
    document.getElementById('applicationDetailsModal').style.display = 'block';
    document.getElementById('applicationDetailsModal').dataset.applicationId = applicationId;
    
    // Load application details
    const application = <?php echo json_encode($leaveApplications); ?>.find(app => app.id == applicationId);
    if (application) {
        document.getElementById('applicationDetailsContent').innerHTML = `
            <div class="application-details">
                <div class="detail-section">
                    <h5>Employee Information</h5>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Employee ID:</label>
                            <span>${application.employee_id}</span>
                        </div>
                        <div class="detail-item">
                            <label>Name:</label>
                            <span>${application.employee_name}</span>
                        </div>
                        <div class="detail-item">
                            <label>Position:</label>
                            <span>${application.position}</span>
                        </div>
                        <div class="detail-item">
                            <label>Site:</label>
                            <span>${application.site}</span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h5>Leave Details</h5>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Leave Type:</label>
                            <span>${application.leave_type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())}</span>
                        </div>
                        <div class="detail-item">
                            <label>Duration:</label>
                            <span>${application.days} day${application.days > 1 ? 's' : ''}</span>
                        </div>
                        <div class="detail-item">
                            <label>Start Date:</label>
                            <span>${new Date(application.start_date).toLocaleDateString()}</span>
                        </div>
                        <div class="detail-item">
                            <label>End Date:</label>
                            <span>${new Date(application.end_date).toLocaleDateString()}</span>
                        </div>
                        <div class="detail-item">
                            <label>Leave Balance:</label>
                            <span>${application.leave_balance} days</span>
                        </div>
                        <div class="detail-item">
                            <label>Priority:</label>
                            <span>${application.priority}</span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h5>Reason</h5>
                    <p>${application.reason}</p>
                    ${application.medical_certificate ? `<p><strong>Medical Certificate:</strong> <a href="#" onclick="viewDocument('${application.medical_certificate}')">${application.medical_certificate}</a></p>` : ''}
                </div>
                
                <div class="detail-section">
                    <h5>Status & Approval</h5>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Current Status:</label>
                            <span class="status-badge status-${application.status}">${application.status.replace(/_/g, ' ')}</span>
                        </div>
                        <div class="detail-item">
                            <label>Manager:</label>
                            <span>${application.manager_name}</span>
                        </div>
                        <div class="detail-item">
                            <label>Submitted:</label>
                            <span>${new Date(application.submitted_date).toLocaleString()}</span>
                        </div>
                    </div>
                    ${application.remarks ? `<div class="remarks"><label>Remarks:</label><p>${application.remarks}</p></div>` : ''}
                </div>
            </div>
        `;
        
        // Show/hide action buttons
        const approveBtn = document.getElementById('approveAppBtn');
        const rejectBtn = document.getElementById('rejectAppBtn');
        if (application.status.includes('pending')) {
            approveBtn.style.display = 'inline-block';
            rejectBtn.style.display = 'inline-block';
        } else {
            approveBtn.style.display = 'none';
            rejectBtn.style.display = 'none';
        }
    }
}

function showAddApplication() {
    document.getElementById('addApplicationModal').style.display = 'block';
    document.getElementById('applicationModalTitle').textContent = 'Add Leave Application';
    document.getElementById('addApplicationForm').reset();
    document.getElementById('applicationId').value = '';
    
    // Set default dates
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('appStartDate').value = today;
    document.getElementById('appEndDate').value = today;
}

function editApplication(applicationId) {
    document.getElementById('addApplicationModal').style.display = 'block';
    document.getElementById('applicationModalTitle').textContent = 'Edit Leave Application';
    document.getElementById('applicationId').value = applicationId;
    
    // Load application data for editing
    const application = <?php echo json_encode($leaveApplications); ?>.find(app => app.id == applicationId);
    if (application) {
        document.getElementById('appEmployeeId').value = application.employee_id;
        document.getElementById('appLeaveType').value = application.leave_type;
        document.getElementById('appStartDate').value = application.start_date;
        document.getElementById('appEndDate').value = application.end_date;
        document.getElementById('appDays').value = application.days;
document.getElementById('appPriority').value = application.priority;
        document.getElementById('appReason').value = application.reason;
        document.getElementById('appStatus').value = application.status;
    }
}

function saveApplication() {
    if (!document.getElementById('addApplicationForm').checkValidity()) {
        alert('Please fill in all required fields');
        return;
    }
    
    const applicationId = document.getElementById('applicationId').value;
    const action = applicationId ? 'updated' : 'created';
    
    // Check if medical certificate is required for sick leave
    const leaveType = document.getElementById('appLeaveType').value;
    const medicalCert = document.getElementById('appMedicalCert').files[0];
    
    if (leaveType === 'sick_leave' && !medicalCert && !applicationId) {
        alert('Medical certificate is required for sick leave applications');
        return;
    }
    
    if (confirm('Save leave application?')) {
        alert('Leave application ' + action + ' successfully!');
        document.getElementById('addApplicationModal').style.display = 'none';
        location.reload();
    }
}

function approveApplication(applicationId) {
    // Check leave balance and policy compliance
    const application = <?php echo json_encode($leaveApplications); ?>.find(app => app.id == applicationId);
    if (application) {
        let warningMessage = '';
        
        // Check leave balance
        if (application.leave_balance < application.days && application.leave_type !== 'maternity_leave') {
            warningMessage += `Warning: Employee has insufficient leave balance (${application.leave_balance} days available, ${application.days} days requested).\n`;
        }
        
        // Check holiday policy (leave filed day before holiday)
        const startDate = new Date(application.start_date);
        const dayBefore = new Date(startDate);
        dayBefore.setDate(dayBefore.getDate() - 1);
        
        // Sample holiday check (would normally check against holiday calendar)
        if (dayBefore.getDay() === 4) { // Thursday (assuming Friday holiday)
            warningMessage += 'Warning: Leave filed one day before a holiday, which violates company policy.\n';
        }
        
        if (warningMessage) {
            warningMessage += '\nDo you still want to approve this application?';
            if (!confirm(warningMessage)) {
                return;
            }
        }
        
        const remarks = prompt('Add approval remarks (optional):');
        if (confirm('Approve this leave application?')) {
            alert('Leave application approved successfully!');
            location.reload();
        }
    }
}

function rejectApplication(applicationId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        if (confirm('Reject this leave application?')) {
            alert('Leave application rejected successfully!');
            location.reload();
        }
    }
}

function approveFromModal() {
    const applicationId = document.getElementById('applicationDetailsModal').dataset.applicationId;
    approveApplication(applicationId);
}

function rejectFromModal() {
    const applicationId = document.getElementById('applicationDetailsModal').dataset.applicationId;
    rejectApplication(applicationId);
}

function bulkApproveApplications() {
    const selected = document.querySelectorAll('.application-checkbox:checked');
    if (selected.length === 0) {
        alert('Please select applications to approve');
        return;
    }
    
    let hasWarnings = false;
    let warningMessage = 'The following applications have issues:\n\n';
    
    selected.forEach(checkbox => {
        const applicationId = parseInt(checkbox.value);
        const application = <?php echo json_encode($leaveApplications); ?>.find(app => app.id == applicationId);
        
        if (application) {
            if (application.leave_balance < application.days && application.leave_type !== 'maternity_leave') {
                hasWarnings = true;
                warningMessage += `• ${application.employee_name} (${application.employee_id}): Insufficient balance\n`;
            }
        }
    });
    
    if (hasWarnings) {
        warningMessage += '\nDo you want to proceed with bulk approval?';
        if (!confirm(warningMessage)) {
            return;
        }
    }
    
    if (confirm('Approve ' + selected.length + ' selected applications?')) {
        alert('Applications approved successfully!');
        location.reload();
    }
}

function exportApplications() {
    // Get current filter values
    const status = document.getElementById('status').value;
    const leaveType = document.getElementById('leave_type').value;
    const site = document.getElementById('site').value;
    
    alert('Exporting leave applications report...\nFilters: Status=' + status + ', Type=' + leaveType + ', Site=' + site);
    // Implement Excel export with current filters
}

function sendApplicationReminders() {
    const pendingCount = document.querySelectorAll('[data-status*="pending"]').length;
    if (pendingCount === 0) {
        alert('No pending applications to send reminders for');
        return;
    }
    
    if (confirm('Send approval reminders for ' + pendingCount + ' pending applications?')) {
        alert('Reminders sent successfully to managers!');
    }
}

function refreshApplications() {
    alert('Refreshing leave applications...');
    location.reload();
}

function printApplication() {
    const applicationId = document.getElementById('applicationDetailsModal').dataset.applicationId;
    alert('Printing leave application form for ID: ' + applicationId);
    // Implement print functionality
}

function viewDocument(filename) {
    alert('Opening medical certificate: ' + filename);
    // Implement document viewer
}

// Check leave type requirements
document.getElementById('appLeaveType').addEventListener('change', function() {
    const leaveType = this.value;
    const medicalCertGroup = document.getElementById('appMedicalCert').closest('.form-group');
    const statusGroup = document.getElementById('appStatus').closest('.form-group');
    
    if (leaveType === 'sick_leave') {
        medicalCertGroup.style.display = 'block';
        document.getElementById('appMedicalCert').required = true;
    } else {
        medicalCertGroup.style.display = 'block'; // Keep visible but not required
        document.getElementById('appMedicalCert').required = false;
    }
    
    // Set appropriate default status based on leave type
    if (leaveType === 'emergency_leave') {
        document.getElementById('appStatus').value = 'approved';
        document.getElementById('appPriority').value = 'urgent';
    } else if (leaveType === 'maternity_leave' || leaveType === 'paternity_leave') {
        document.getElementById('appStatus').value = 'pending_hr';
        document.getElementById('appPriority').value = 'high';
    } else {
        document.getElementById('appStatus').value = 'pending_manager';
        document.getElementById('appPriority').value = 'normal';
    }
});

// Validate leave dates against company policies
document.getElementById('appStartDate').addEventListener('change', function() {
    const startDate = new Date(this.value);
    const today = new Date();
    
    // Check if leave is filed too late (should be at least 2 days in advance)
    const diffTime = startDate.getTime() - today.getTime();
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays < 2 && diffDays >= 0) {
        const warningDiv = document.createElement('div');
        warningDiv.className = 'alert alert-warning mt-2';
        warningDiv.innerHTML = '<i class="fa fa-exclamation-triangle"></i> Leave should be filed at least 2 days in advance';
        
        // Remove existing warning
        const existingWarning = this.parentNode.querySelector('.alert-warning');
        if (existingWarning) {
            existingWarning.remove();
        }
        
        this.parentNode.appendChild(warningDiv);
        
        // Remove warning after 5 seconds
        setTimeout(() => {
            if (warningDiv.parentNode) {
                warningDiv.remove();
            }
        }, 5000);
    }
    
    // Check if start date is a day before holiday (sample check)
    const dayBefore = new Date(startDate);
    dayBefore.setDate(dayBefore.getDate() - 1);
    
    if (dayBefore.getDay() === 4) { // Thursday (assuming Friday holiday)
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-danger mt-2';
        errorDiv.innerHTML = '<i class="fa fa-times-circle"></i> Leave cannot be filed one day before a holiday';
        
        // Remove existing error
        const existingError = this.parentNode.querySelector('.alert-danger');
        if (existingError) {
            existingError.remove();
        }
        
        this.parentNode.appendChild(errorDiv);
        
        // Disable save button
        document.querySelector('#addApplicationModal .btn-primary').disabled = true;
    } else {
        // Remove error and enable save button
        const existingError = this.parentNode.querySelector('.alert-danger');
        if (existingError) {
            existingError.remove();
        }
        document.querySelector('#addApplicationModal .btn-primary').disabled = false;
    }
});

// Select all functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.application-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Search functionality
document.getElementById('searchEmployee').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#applicationsTable tbody tr');
    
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

// Real-time application statistics
function updateApplicationStats() {
    const visibleRows = document.querySelectorAll('#applicationsTable tbody tr[style=""]');
    const totalDays = Array.from(visibleRows).reduce((sum, row) => {
        const daysText = row.cells[4].textContent;
        const days = parseFloat(daysText.match(/\d+\.?\d*/)) || 0;
        return sum + days;
    }, 0);
    
    // Update total days card if filters are applied
    const totalCard = document.querySelector('.card .card-content h3');
    if (totalCard && visibleRows.length !== <?php echo count($leaveApplications); ?>) {
        totalCard.textContent = Math.round(totalDays);
        totalCard.nextElementSibling.nextElementSibling.textContent = 'Filtered results';
    }
}

// Monitor filter changes
document.querySelectorAll('.filter-form select, .filter-form input').forEach(element => {
    element.addEventListener('change', function() {
        // Auto-submit form on filter change (optional)
        // document.querySelector('.filter-form').submit();
    });
});

// Auto-calculate working days (excluding weekends)
function calculateWorkingDays(startDate, endDate) {
    let count = 0;
    let current = new Date(startDate);
    
    while (current <= endDate) {
        const dayOfWeek = current.getDay();
        if (dayOfWeek !== 0 && dayOfWeek !== 6) { // Exclude Sunday (0) and Saturday (6)
            count++;
        }
        current.setDate(current.getDate() + 1);
    }
    
    return count;
}

// Enhanced date calculation with working days option
document.getElementById('appEndDate').addEventListener('change', function() {
    const startDate = new Date(document.getElementById('appStartDate').value);
    const endDate = new Date(this.value);
    
    if (startDate && endDate && endDate >= startDate) {
        const totalDays = Math.ceil((endDate.getTime() - startDate.getTime()) / (1000 * 3600 * 24)) + 1;
        const workingDays = calculateWorkingDays(startDate, endDate);
        
        document.getElementById('appDays').value = totalDays;
        
        // Show working days info for vacation leave
        const leaveType = document.getElementById('appLeaveType').value;
        if (leaveType === 'vacation_leave' && totalDays !== workingDays) {
            const infoDiv = document.createElement('div');
            infoDiv.className = 'alert alert-info mt-2';
            infoDiv.innerHTML = `<i class="fa fa-info-circle"></i> ${workingDays} working days (excluding weekends)`;
            
            // Remove existing info
            const existingInfo = this.parentNode.querySelector('.alert-info');
            if (existingInfo) {
                existingInfo.remove();
            }
            
            this.parentNode.appendChild(infoDiv);
            
            setTimeout(() => {
                if (infoDiv.parentNode) {
                    infoDiv.remove();
                }
            }, 5000);
        }
    }
});

// Modal close functionality
document.querySelectorAll('.modal-close, [data-modal-close]').forEach(element => {
    element.addEventListener('click', function() {
        document.querySelectorAll('.modal').forEach(modal => {
            modal.style.display = 'none';
        });
    });
});

// Initialize tooltips and popovers for better UX
document.addEventListener('DOMContentLoaded', function() {
    // Add tooltips to action buttons
    document.querySelectorAll('[title]').forEach(element => {
        element.addEventListener('mouseenter', function() {
            // Simple tooltip implementation
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('title');
            tooltip.style.position = 'absolute';
            tooltip.style.background = '#333';
            tooltip.style.color = 'white';
            tooltip.style.padding = '5px 10px';
            tooltip.style.borderRadius = '4px';
            tooltip.style.fontSize = '12px';
            tooltip.style.zIndex = '1000';
            tooltip.style.pointerEvents = 'none';
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + 'px';
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 5) + 'px';
            
            this.addEventListener('mouseleave', function() {
                if (tooltip.parentNode) {
                    tooltip.remove();
                }
            });
        });
    });
    
    // Update stats on page load
    updateApplicationStats();
});
</script>

<?php include_once '../includes/footer.php'; ?>