<?php
/**
 * HRIS - Time Corrections Management
 * Admin Portal - Handle Time Correction Requests
 * File: admin/pages/attendance/corrections.php
 */

// Page configuration
$pageTitle = 'Time Corrections';
$currentPage = 'attendance';
$pageCss = ['tables', 'forms'];
$pageJs = ['attendance'];

// Sample correction requests
$correctionRequests = [
    [
        'id' => 1,
        'employee_id' => '200125',
        'employee_name' => 'Juan Cruz',
        'site' => 'AMC Nueva Ecija',
        'position' => 'Sales Agent',
        'correction_date' => '2025-01-14',
        'correction_type' => 'missing_time_in',
        'original_time_in' => '',
        'original_time_out' => '17:00:00',
        'requested_time_in' => '08:00:00',
        'requested_time_out' => '17:00:00',
        'reason' => 'Biometric scanner was not working during morning login',
        'supporting_document' => 'incident_report.pdf',
        'submitted_date' => '2025-01-15 07:30:00',
        'status' => 'pending_manager',
        'manager_name' => 'Pedro Garcia',
        'remarks' => ''
    ],
    [
        'id' => 2,
        'employee_id' => '300087',
        'employee_name' => 'Maria Santos',
        'site' => 'Wise Buy Lucena',
        'position' => 'Admin Staff',
        'correction_date' => '2025-01-14',
        'correction_type' => 'official_business',
        'original_time_in' => '',
        'original_time_out' => '',
        'requested_time_in' => '08:00:00',
        'requested_time_out' => '17:00:00',
        'reason' => 'Client meeting at Batangas branch - official business',
        'supporting_document' => 'travel_order.pdf',
        'submitted_date' => '2025-01-15 08:15:00',
        'status' => 'approved_manager',
        'manager_name' => 'Lisa Rodriguez',
        'remarks' => 'Approved - valid travel order'
    ],
    [
        'id' => 3,
        'employee_id' => '200089',
        'employee_name' => 'Carlos Mendez',
        'site' => 'AMC Nueva Ecija',
        'position' => 'Cashier',
        'correction_date' => '2025-01-13',
        'correction_type' => 'missing_time_out',
        'original_time_in' => '08:00:00',
        'original_time_out' => '',
        'requested_time_in' => '08:00:00',
        'requested_time_out' => '17:15:00',
        'reason' => 'Power outage during checkout, biometric system was down',
        'supporting_document' => '',
        'submitted_date' => '2025-01-14 09:00:00',
        'status' => 'rejected',
        'manager_name' => 'Pedro Garcia',
        'remarks' => 'No supporting documentation provided'
    ],
    [
        'id' => 4,
        'employee_id' => '800045',
        'employee_name' => 'Anna Reyes',
        'site' => 'Central Admin Office',
        'position' => 'HR Assistant',
        'correction_date' => '2025-01-15',
        'correction_type' => 'time_adjustment',
        'original_time_in' => '08:30:00',
        'original_time_out' => '17:00:00',
        'requested_time_in' => '08:00:00',
        'requested_time_out' => '17:00:00',
        'reason' => 'Clocked in late due to emergency meeting with external consultant before official hours',
        'supporting_document' => 'meeting_minutes.pdf',
        'submitted_date' => '2025-01-15 10:30:00',
        'status' => 'pending_hr',
        'manager_name' => 'Robert Fernandez',
        'remarks' => 'Manager approved, pending HR final review'
    ]
];

// Filter corrections based on status
$selectedStatus = isset($_GET['status']) ? $_GET['status'] : 'all';
if ($selectedStatus !== 'all') {
    $correctionRequests = array_filter($correctionRequests, function($request) use ($selectedStatus) {
        return $request['status'] === $selectedStatus;
    });
}

// Include header (fixed path)
include_once '../../includes/header.php';
?>

<!-- Filter Section -->
<div class="filter-section">
    <div class="filter-controls">
        <form method="GET" class="filter-form">
            <div class="filter-group">
                <label for="status">Status:</label>
                <select id="status" name="status" class="form-control">
                    <option value="all" <?php echo $selectedStatus == 'all' ? 'selected' : ''; ?>>All Status</option>
                    <option value="pending_manager" <?php echo $selectedStatus == 'pending_manager' ? 'selected' : ''; ?>>Pending Manager</option>
                    <option value="approved_manager" <?php echo $selectedStatus == 'approved_manager' ? 'selected' : ''; ?>>Manager Approved</option>
                    <option value="pending_hr" <?php echo $selectedStatus == 'pending_hr' ? 'selected' : ''; ?>>Pending HR</option>
                    <option value="approved" <?php echo $selectedStatus == 'approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="rejected" <?php echo $selectedStatus == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="correction_type">Type:</label>
                <select id="correction_type" name="correction_type" class="form-control">
                    <option value="all">All Types</option>
                    <option value="missing_time_in">Missing Time In</option>
                    <option value="missing_time_out">Missing Time Out</option>
                    <option value="official_business">Official Business</option>
                    <option value="time_adjustment">Time Adjustment</option>
                    <option value="emergency_leave">Emergency Leave</option>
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
                <a href="corrections.php" class="btn btn-secondary">
                    <i class="fa fa-refresh"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="summary-cards">
    <div class="card">
        <div class="card-icon pending">
            <i class="fa fa-clock"></i>
        </div>
        <div class="card-content">
            <h3><?php echo count(array_filter($correctionRequests, function($r) { return strpos($r['status'], 'pending') !== false; })); ?></h3>
            <p>Pending Approval</p>
            <small>Awaiting manager/HR review</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon approved">
            <i class="fa fa-check-circle"></i>
        </div>
        <div class="card-content">
            <h3><?php echo count(array_filter($correctionRequests, function($r) { return strpos($r['status'], 'approved') !== false; })); ?></h3>
            <p>Approved Today</p>
            <small>Ready for DTR update</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon rejected">
            <i class="fa fa-times-circle"></i>
        </div>
        <div class="card-content">
            <h3><?php echo count(array_filter($correctionRequests, function($r) { return $r['status'] === 'rejected'; })); ?></h3>
            <p>Rejected</p>
            <small>Requires resubmission</small>
        </div>
    </div>

    <div class="card">
        <div class="card-icon processing">
            <i class="fa fa-cogs"></i>
        </div>
        <div class="card-content">
            <h3>23</h3>
            <p>Processing</p>
            <small>Being applied to DTR</small>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="page-actions">
    <div class="action-left">
        <button class="btn btn-success" onclick="bulkApprove()">
            <i class="fa fa-check-circle"></i> Bulk Approve
        </button>
        <button class="btn btn-info" onclick="exportCorrections()">
            <i class="fa fa-file-excel"></i> Export Report
        </button>
    </div>
    <div class="action-right">
        <button class="btn btn-warning" onclick="sendReminders()">
            <i class="fa fa-bell"></i> Send Reminders
        </button>
        <button class="btn btn-primary" onclick="showBulkCorrection()">
            <i class="fa fa-plus"></i> Bulk Correction
        </button>
    </div>
</div>

<!-- Corrections Table -->
<div class="table-container">
    <div class="table-header">
        <h3><i class="fa fa-edit"></i> Time Correction Requests</h3>
        <div class="table-search">
            <input type="text" placeholder="Search employee..." id="searchEmployee" class="form-control">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table" id="correctionsTable">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>Employee</th>
                    <th>Site</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Original Time</th>
                    <th>Requested Time</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Manager</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($correctionRequests as $request): ?>
                <tr data-status="<?php echo $request['status']; ?>">
                    <td>
                        <input type="checkbox" class="correction-checkbox" value="<?php echo $request['id']; ?>">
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
                        <strong><?php echo date('M j, Y', strtotime($request['correction_date'])); ?></strong>
                        <small class="text-muted d-block">
                            Submitted: <?php echo date('M j, g:i A', strtotime($request['submitted_date'])); ?>
                        </small>
                    </td>
                    <td>
                        <span class="type-badge type-<?php echo $request['correction_type']; ?>">
                            <?php echo ucwords(str_replace('_', ' ', $request['correction_type'])); ?>
                        </span>
                    </td>
                    <td>
                        <div class="time-display">
                            <div class="time-in">
                                In: <strong><?php echo $request['original_time_in'] ?: 'N/A'; ?></strong>
                            </div>
                            <div class="time-out">
                                Out: <strong><?php echo $request['original_time_out'] ?: 'N/A'; ?></strong>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="time-display requested">
                            <div class="time-in">
                                In: <strong><?php echo $request['requested_time_in']; ?></strong>
                            </div>
                            <div class="time-out">
                                Out: <strong><?php echo $request['requested_time_out']; ?></strong>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="reason-cell">
                            <p class="reason-text" title="<?php echo htmlspecialchars($request['reason']); ?>">
                                <?php echo substr($request['reason'], 0, 50) . '...'; ?>
                            </p>
                            <?php if($request['supporting_document']): ?>
                            <div class="document-link">
                                <a href="#" onclick="viewDocument('<?php echo $request['supporting_document']; ?>')">
                                    <i class="fa fa-paperclip"></i> <?php echo $request['supporting_document']; ?>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo $request['status']; ?>">
                            <?php echo ucwords(str_replace('_', ' ', $request['status'])); ?>
                        </span>
                        <?php if($request['remarks']): ?>
                        <small class="text-muted d-block" title="<?php echo htmlspecialchars($request['remarks']); ?>">
                            <?php echo substr($request['remarks'], 0, 30) . '...'; ?>
                        </small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $request['manager_name']; ?></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-xs btn-primary" onclick="viewCorrectionDetails(<?php echo $request['id']; ?>)" title="View Details">
                                <i class="fa fa-eye"></i>
                            </button>
                            <?php if(strpos($request['status'], 'pending') !== false): ?>
                            <button class="btn btn-xs btn-success" onclick="approveCorrection(<?php echo $request['id']; ?>)" title="Approve">
                                <i class="fa fa-check"></i>
                            </button>
                            <button class="btn btn-xs btn-danger" onclick="rejectCorrection(<?php echo $request['id']; ?>)" title="Reject">
                                <i class="fa fa-times"></i>
                            </button>
                            <?php endif; ?>
                            <button class="btn btn-xs btn-warning" onclick="editCorrection(<?php echo $request['id']; ?>)" title="Edit">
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

<!-- Correction Details Modal -->
<div id="correctionDetailsModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4>Time Correction Details</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="correctionDetailsContent">
                <!-- Content will be loaded here -->
                <div class="correction-details">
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
                        <h5>Correction Request</h5>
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
                                <label>Submitted:</label>
                                <span id="detailSubmitted"></span>
                            </div>
                            <div class="detail-item">
                                <label>Status:</label>
                                <span id="detailStatus"></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-section">
                        <h5>Time Details</h5>
                        <div class="time-comparison">
                            <div class="time-column">
                                <h6>Original</h6>
                                <div class="time-item">
                                    <label>Time In:</label>
                                    <span id="detailOriginalIn"></span>
                                </div>
                                <div class="time-item">
                                    <label>Time Out:</label>
                                    <span id="detailOriginalOut"></span>
                                </div>
                            </div>
                            <div class="arrow-column">
                                <i class="fa fa-arrow-right"></i>
                            </div>
                            <div class="time-column">
                                <h6>Requested</h6>
                                <div class="time-item">
                                    <label>Time In:</label>
                                    <span id="detailRequestedIn"></span>
                                </div>
                                <div class="time-item">
                                    <label>Time Out:</label>
                                    <span id="detailRequestedOut"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-section">
                        <h5>Reason & Documentation</h5>
                        <div class="reason-section">
                            <p id="detailReason"></p>
                            <div id="detailDocument" class="document-section">
                                <!-- Supporting document will be shown here -->
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-section">
                        <h5>Approval History</h5>
                        <div class="approval-timeline" id="approvalTimeline">
                            <!-- Timeline will be populated here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-success" id="approveBtn" onclick="approveFromModal()">Approve</button>
            <button class="btn btn-danger" id="rejectBtn" onclick="rejectFromModal()">Reject</button>
            <button class="btn btn-info" onclick="downloadCorrectionReport()">Download Report</button>
            <button class="btn btn-secondary" data-modal-close>Close</button>
        </div>
    </div>
</div>

<!-- Edit Correction Modal -->
<div id="editCorrectionModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Edit Time Correction</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editCorrectionForm">
                <input type="hidden" id="editCorrectionId">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="editRequestedTimeIn">Requested Time In:</label>
                        <input type="time" id="editRequestedTimeIn" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="editRequestedTimeOut">Requested Time Out:</label>
                        <input type="time" id="editRequestedTimeOut" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="editCorrectionType">Correction Type:</label>
                        <select id="editCorrectionType" class="form-control">
                            <option value="missing_time_in">Missing Time In</option>
                            <option value="missing_time_out">Missing Time Out</option>
                            <option value="official_business">Official Business</option>
                            <option value="time_adjustment">Time Adjustment</option>
                            <option value="emergency_leave">Emergency Leave</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editStatus">Status:</label>
                        <select id="editStatus" class="form-control">
                            <option value="pending_manager">Pending Manager</option>
                            <option value="approved_manager">Manager Approved</option>
                            <option value="pending_hr">Pending HR</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label for="editReason">Reason:</label>
                        <textarea id="editReason" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group full-width">
                        <label for="editRemarks">Admin Remarks:</label>
                        <textarea id="editRemarks" class="form-control" rows="2" placeholder="Add remarks about this correction..."></textarea>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="saveCorrectionEdit()">Save Changes</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<!-- Bulk Correction Modal -->
<div id="bulkCorrectionModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Bulk Time Correction</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="bulkCorrectionForm">
                <div class="form-group">
                    <label for="bulkDate">Date:</label>
                    <input type="date" id="bulkDate" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="bulkSite">Site:</label>
                    <select id="bulkSite" class="form-control" required>
                        <option value="">Select Site...</option>
                        <option value="AMC_NE">AMC Nueva Ecija</option>
                        <option value="WB_LUC">Wise Buy Lucena</option>
                        <option value="WC_MAL">Wise Choice Malabon</option>
                        <option value="BR_CAA">Bravo CAA</option>
                        <option value="CAO">Central Admin Office</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="bulkType">Correction Type:</label>
                    <select id="bulkType" class="form-control" required>
                        <option value="official_business">Official Business</option>
                        <option value="system_error">System Error</option>
                        <option value="power_outage">Power Outage</option>
                        <option value="holiday_work">Holiday Work</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="bulkReason">Reason:</label>
                    <textarea id="bulkReason" class="form-control" rows="3" required placeholder="Explain the reason for bulk correction..."></textarea>
                </div>
                <div class="form-group">
                    <label>Affected Employees:</label>
                    <textarea id="bulkEmployees" class="form-control" rows="5" placeholder="Enter employee IDs separated by commas or new lines..."></textarea>
                    <small class="text-muted">Or upload a CSV file with employee IDs</small>
                    <input type="file" id="bulkEmployeeFile" accept=".csv" class="form-control mt-2">
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="processBulkCorrection()">Process Corrections</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<script>
// JavaScript functions for time corrections
function viewCorrectionDetails(correctionId) {
    document.getElementById('correctionDetailsModal').style.display = 'block';
    // Load correction details via AJAX or populate with sample data
    loadCorrectionDetails(correctionId);
}

function loadCorrectionDetails(correctionId) {
    // Sample implementation - would normally load via AJAX
    const correction = <?php echo json_encode($correctionRequests); ?>.find(c => c.id == correctionId);
    if (correction) {
        document.getElementById('detailEmployeeId').textContent = correction.employee_id;
        document.getElementById('detailEmployeeName').textContent = correction.employee_name;
        document.getElementById('detailPosition').textContent = correction.position;
        document.getElementById('detailSite').textContent = correction.site;
        document.getElementById('detailDate').textContent = new Date(correction.correction_date).toLocaleDateString();
        document.getElementById('detailType').textContent = correction.correction_type.replace(/_/g, ' ');
        document.getElementById('detailSubmitted').textContent = new Date(correction.submitted_date).toLocaleString();
        document.getElementById('detailStatus').textContent = correction.status.replace(/_/g, ' ');
        document.getElementById('detailOriginalIn').textContent = correction.original_time_in || 'N/A';
        document.getElementById('detailOriginalOut').textContent = correction.original_time_out || 'N/A';
        document.getElementById('detailRequestedIn').textContent = correction.requested_time_in;
        document.getElementById('detailRequestedOut').textContent = correction.requested_time_out;
        document.getElementById('detailReason').textContent = correction.reason;
        
        // Show/hide action buttons based on status
        const approveBtn = document.getElementById('approveBtn');
        const rejectBtn = document.getElementById('rejectBtn');
        if (correction.status.includes('pending')) {
            approveBtn.style.display = 'inline-block';
            rejectBtn.style.display = 'inline-block';
        } else {
            approveBtn.style.display = 'none';
            rejectBtn.style.display = 'none';
        }
    }
}

function editCorrection(correctionId) {
    document.getElementById('editCorrectionModal').style.display = 'block';
    document.getElementById('editCorrectionId').value = correctionId;
    
    // Load correction data for editing
    const correction = <?php echo json_encode($correctionRequests); ?>.find(c => c.id == correctionId);
    if (correction) {
        document.getElementById('editRequestedTimeIn').value = correction.requested_time_in;
        document.getElementById('editRequestedTimeOut').value = correction.requested_time_out;
        document.getElementById('editCorrectionType').value = correction.correction_type;
        document.getElementById('editStatus').value = correction.status;
        document.getElementById('editReason').value = correction.reason;
        document.getElementById('editRemarks').value = correction.remarks;
    }
}

function approveCorrection(correctionId) {
    if (confirm('Are you sure you want to approve this time correction?')) {
        // Process approval
        alert('Time correction approved successfully!');
        location.reload();
    }
}

function rejectCorrection(correctionId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason) {
        // Process rejection
        alert('Time correction rejected successfully!');
        location.reload();
    }
}

function approveFromModal() {
    const correctionId = document.getElementById('correctionDetailsModal').dataset.correctionId;
    approveCorrection(correctionId);
}

function rejectFromModal() {
    const correctionId = document.getElementById('correctionDetailsModal').dataset.correctionId;
    rejectCorrection(correctionId);
}

function saveCorrectionEdit() {
    if (confirm('Save changes to this time correction?')) {
        alert('Correction updated successfully!');
        document.getElementById('editCorrectionModal').style.display = 'none';
        location.reload();
    }
}

function bulkApprove() {
    const selected = document.querySelectorAll('.correction-checkbox:checked');
    if (selected.length === 0) {
        alert('Please select corrections to approve');
        return;
    }
    
    if (confirm('Approve ' + selected.length + ' selected corrections?')) {
        alert('Corrections approved successfully!');
        location.reload();
    }
}

function showBulkCorrection() {
    document.getElementById('bulkCorrectionModal').style.display = 'block';
}

function processBulkCorrection() {
    if (confirm('Process bulk correction for all specified employees?')) {
        alert('Bulk correction processed successfully!');
        document.getElementById('bulkCorrectionModal').style.display = 'none';
        location.reload();
    }
}

function exportCorrections() {
    alert('Exporting time corrections report...');
}

function sendReminders() {
    alert('Sending correction reminders to managers...');
}

function viewDocument(filename) {
    alert('Opening document: ' + filename);
    // Implementation for viewing supporting documents
}

// Select all functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.correction-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Search functionality
document.getElementById('searchEmployee').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#correctionsTable tbody tr');
    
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

<?php include_once '../../includes/footer.php'; ?>