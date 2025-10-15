<?php
/**
 * HRIS - Attendance Dashboard
 * Admin Portal - Attendance Management
 * File: admin/pages/attendance/index.php
 */

// Page configuration
$pageTitle = 'Attendance Dashboard';
$currentPage = 'attendance';
$pageCss = ['dashboard', 'tables'];
$pageJs = ['attendance'];

// Sample attendance data for demonstration
$attendanceSummary = [
    'total_employees' => 847,
    'present_today' => 789,
    'absent_today' => 42,
    'on_leave' => 16,
    'late_today' => 67,
    'overtime_pending' => 23
];

$recentUploads = [
    [
        'id' => 1,
        'site' => 'AMC Nueva Ecija',
        'upload_date' => '2025-01-15 08:30:00',
        'records_count' => 125,
        'status' => 'processed',
        'processed_by' => 'Admin Supervisor NE'
    ],
    [
        'id' => 2,
        'site' => 'Wise Buy Lucena',
        'upload_date' => '2025-01-15 08:45:00',
        'records_count' => 89,
        'status' => 'pending',
        'processed_by' => 'Admin Supervisor Lucena'
    ],
    [
        'id' => 3,
        'site' => 'Bravo CAA',
        'upload_date' => '2025-01-15 09:00:00',
        'records_count' => 156,
        'status' => 'processed',
        'processed_by' => 'Admin Supervisor CAA'
    ]
];

$pendingCorrections = [
    [
        'employee_id' => '200125',
        'employee_name' => 'Juan Cruz',
        'site' => 'AMC Nueva Ecija',
        'correction_type' => 'Missing Time In',
        'date' => '2025-01-14',
        'reason' => 'System error during login',
        'status' => 'pending_manager',
        'submitted_at' => '2025-01-15 07:30:00'
    ],
    [
        'employee_id' => '300087',
        'employee_name' => 'Maria Santos',
        'site' => 'Wise Choice Malabon',
        'correction_type' => 'Official Business',
        'date' => '2025-01-14',
        'reason' => 'Client meeting offsite',
        'status' => 'pending_approval',
        'submitted_at' => '2025-01-15 08:15:00'
    ]
];

// Include header
include_once '../../shared/config/config.php';
include_once '../includes/header.php';
?>

<!-- Main Content -->
<div class="dashboard-grid">
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="card">
            <div class="card-icon present">
                <i class="fa fa-check-circle"></i>
            </div>
            <div class="card-content">
                <h3><?php echo number_format($attendanceSummary['present_today']); ?></h3>
                <p>Present Today</p>
                <small><?php echo number_format(($attendanceSummary['present_today'] / $attendanceSummary['total_employees']) * 100, 1); ?>% attendance rate</small>
            </div>
        </div>

        <div class="card">
            <div class="card-icon absent">
                <i class="fa fa-times-circle"></i>
            </div>
            <div class="card-content">
                <h3><?php echo $attendanceSummary['absent_today']; ?></h3>
                <p>Absent Today</p>
                <small>Excluding leave applications</small>
            </div>
        </div>

        <div class="card">
            <div class="card-icon leave">
                <i class="fa fa-calendar-alt"></i>
            </div>
            <div class="card-content">
                <h3><?php echo $attendanceSummary['on_leave']; ?></h3>
                <p>On Leave</p>
                <small>Approved leave applications</small>
            </div>
        </div>

        <div class="card">
            <div class="card-icon late">
                <i class="fa fa-clock"></i>
            </div>
            <div class="card-content">
                <h3><?php echo $attendanceSummary['late_today']; ?></h3>
                <p>Late Today</p>
                <small>Tardiness violations</small>
            </div>
        </div>

        <div class="card">
            <div class="card-icon overtime">
                <i class="fa fa-plus-circle"></i>
            </div>
            <div class="card-content">
                <h3><?php echo $attendanceSummary['overtime_pending']; ?></h3>
                <p>Overtime Pending</p>
                <small>Awaiting approval</small>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <h3><i class="fa fa-bolt"></i> Quick Actions</h3>
        <div class="action-buttons">
            <a href="upload.php" class="btn btn-primary">
                <i class="fa fa-upload"></i>
                Upload Biometrics
            </a>
            <a href="daily.php" class="btn btn-secondary">
                <i class="fa fa-eye"></i>
                View Daily Records
            </a>
            <a href="corrections.php" class="btn btn-warning">
                <i class="fa fa-edit"></i>
                Time Corrections
            </a>
            <a href="overtime.php" class="btn btn-info">
                <i class="fa fa-clock"></i>
                Overtime Management
            </a>
        </div>
    </div>

    <!-- Recent Biometric Uploads -->
    <div class="data-section">
        <div class="section-header">
            <h3><i class="fa fa-upload"></i> Recent Biometric Uploads</h3>
            <a href="upload.php" class="btn btn-sm btn-outline">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Site</th>
                        <th>Upload Time</th>
                        <th>Records</th>
                        <th>Processed By</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recentUploads as $upload): ?>
                    <tr>
                        <td>
                            <strong><?php echo $upload['site']; ?></strong>
                        </td>
                        <td><?php echo date('M j, Y g:i A', strtotime($upload['upload_date'])); ?></td>
                        <td>
                            <span class="badge badge-info"><?php echo $upload['records_count']; ?> records</span>
                        </td>
                        <td><?php echo $upload['processed_by']; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $upload['status'] == 'processed' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($upload['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-xs btn-primary" onclick="viewUploadDetails(<?php echo $upload['id']; ?>)">
                                    <i class="fa fa-eye"></i>
                                </button>
                                <?php if($upload['status'] == 'pending'): ?>
                                <button class="btn btn-xs btn-success" onclick="processUpload(<?php echo $upload['id']; ?>)">
                                    <i class="fa fa-check"></i>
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

    <!-- Pending Time Corrections -->
    <div class="data-section">
        <div class="section-header">
            <h3><i class="fa fa-exclamation-triangle"></i> Pending Time Corrections</h3>
            <a href="corrections.php" class="btn btn-sm btn-outline">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Site</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($pendingCorrections as $correction): ?>
                    <tr>
                        <td>
                            <div class="employee-info">
                                <strong><?php echo $correction['employee_name']; ?></strong>
                                <small class="text-muted"><?php echo $correction['employee_id']; ?></small>
                            </div>
                        </td>
                        <td><?php echo $correction['site']; ?></td>
                        <td>
                            <span class="badge badge-secondary"><?php echo $correction['correction_type']; ?></span>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($correction['date'])); ?></td>
                        <td><?php echo substr($correction['reason'], 0, 30) . '...'; ?></td>
                        <td>
                            <span class="badge badge-warning"><?php echo str_replace('_', ' ', ucfirst($correction['status'])); ?></span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-xs btn-primary" onclick="viewCorrection('<?php echo $correction['employee_id']; ?>', '<?php echo $correction['date']; ?>')">
                                    <i class="fa fa-eye"></i>
                                </button>
                                <button class="btn btn-xs btn-success" onclick="approveCorrection('<?php echo $correction['employee_id']; ?>', '<?php echo $correction['date']; ?>')">
                                    <i class="fa fa-check"></i>
                                </button>
                                <button class="btn btn-xs btn-danger" onclick="rejectCorrection('<?php echo $correction['employee_id']; ?>', '<?php echo $correction['date']; ?>')">
                                    <i class="fa fa-times"></i>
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

<!-- Modals -->
<div id="uploadDetailsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Upload Details</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="uploadDetailsContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
    </div>
</div>

<div id="correctionModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Time Correction Details</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="correctionContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-success" id="approveCorrectionBtn">Approve</button>
            <button class="btn btn-danger" id="rejectCorrectionBtn">Reject</button>
            <button class="btn btn-secondary" data-modal-close>Close</button>
        </div>
    </div>
</div>

<script>
// Dashboard JavaScript functions
function viewUploadDetails(uploadId) {
    // Show upload details modal
    document.getElementById('uploadDetailsModal').style.display = 'block';
    // Load content via AJAX or populate with sample data
}

function processUpload(uploadId) {
    if(confirm('Are you sure you want to process this biometric upload?')) {
        // Process the upload
        alert('Upload processed successfully!');
        location.reload();
    }
}

function viewCorrection(employeeId, date) {
    // Show correction details modal
    document.getElementById('correctionModal').style.display = 'block';
    // Load correction details
}

function approveCorrection(employeeId, date) {
    if(confirm('Are you sure you want to approve this time correction?')) {
        // Process approval
        alert('Time correction approved successfully!');
        location.reload();
    }
}

function rejectCorrection(employeeId, date) {
    const reason = prompt('Please provide a reason for rejection:');
    if(reason) {
        // Process rejection
        alert('Time correction rejected successfully!');
        location.reload();
    }
}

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