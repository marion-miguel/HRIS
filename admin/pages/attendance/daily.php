<?php
/**
 * HRIS - Daily Attendance Records
 * Admin Portal - View Daily Attendance Data
 * File: admin/pages/attendance/daily.php
 */

// Page configuration
$pageTitle = 'Daily Attendance Records';
$currentPage = 'attendance';
$pageCss = ['tables', 'forms'];
$pageJs = ['attendance'];

// Get current date or selected date
$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Sample sites data for filter
$sites = [
    ['code' => 'AMC_NE', 'name' => 'AMC Nueva Ecija', 'series' => '200XXX'],
    ['code' => 'WB_LUC', 'name' => 'Wise Buy Lucena', 'series' => '300XXX'],
    ['code' => 'WC_MAL', 'name' => 'Wise Choice Malabon', 'series' => '400XXX'],
    ['code' => 'BR_CAA', 'name' => 'Bravo CAA', 'series' => '500XXX'],
    ['code' => 'CAO', 'name' => 'Central Admin Office', 'series' => '800XXX']
];

// Sample attendance records
$attendanceRecords = [
    [
        'employee_id' => '200125',
        'employee_name' => 'Juan Cruz',
        'site' => 'AMC Nueva Ecija',
        'position' => 'Sales Agent',
        'time_in' => '08:00:00',
        'time_out' => '17:00:00',
        'break_start' => '12:00:00',
        'break_end' => '13:00:00',
        'total_hours' => '8.00',
        'overtime_hours' => '0.00',
        'status' => 'present',
        'remarks' => ''
    ],
    [
        'employee_id' => '200087',
        'employee_name' => 'Maria Santos',
        'site' => 'AMC Nueva Ecija',
        'position' => 'Admin Staff',
        'time_in' => '08:15:00',
        'time_out' => '17:00:00',
        'break_start' => '12:00:00',
        'break_end' => '13:00:00',
        'total_hours' => '7.75',
        'overtime_hours' => '0.00',
        'status' => 'late',
        'remarks' => 'Late: 15 minutes'
    ],
    [
        'employee_id' => '200156',
        'employee_name' => 'Pedro Garcia',
        'site' => 'AMC Nueva Ecija',
        'position' => 'Sales Supervisor',
        'time_in' => '07:45:00',
        'time_out' => '18:30:00',
        'break_start' => '12:00:00',
        'break_end' => '13:00:00',
        'total_hours' => '8.00',
        'overtime_hours' => '1.75',
        'status' => 'overtime',
        'remarks' => 'OT Approved'
    ],
    [
        'employee_id' => '300045',
        'employee_name' => 'Anna Lopez',
        'site' => 'Wise Buy Lucena',
        'position' => 'Cashier',
        'time_in' => '',
        'time_out' => '',
        'break_start' => '',
        'break_end' => '',
        'total_hours' => '0.00',
        'overtime_hours' => '0.00',
        'status' => 'on_leave',
        'remarks' => 'Sick Leave - Approved'
    ],
    [
        'employee_id' => '800012',
        'employee_name' => 'Robert Fernandez',
        'site' => 'Central Admin Office',
        'position' => 'HR Manager',
        'time_in' => '08:00:00',
        'time_out' => '17:30:00',
        'break_start' => '12:00:00',
        'break_end' => '13:00:00',
        'total_hours' => '8.50',
        'overtime_hours' => '0.50',
        'status' => 'overtime',
        'remarks' => 'Extended work'
    ]
];

// Filter records based on selected site
$selectedSite = isset($_GET['site']) ? $_GET['site'] : 'all';
if ($selectedSite !== 'all') {
    $attendanceRecords = array_filter($attendanceRecords, function($record) use ($selectedSite) {
        return strpos($record['site'], $selectedSite) !== false;
    });
}

// Include header (fixed path)
include_once '../../includes/header.php';
?>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" class="filter-form">
        <div class="filter-group">
            <label for="date">Date:</label>
            <input type="date" id="date" name="date" value="<?php echo $selectedDate; ?>" class="form-control">
        </div>
        
        <div class="filter-group">
            <label for="site">Site:</label>
            <select id="site" name="site" class="form-control">
                <option value="all" <?php echo $selectedSite == 'all' ? 'selected' : ''; ?>>All Sites</option>
                <?php foreach($sites as $site): ?>
                <option value="<?php echo $site['code']; ?>" <?php echo $selectedSite == $site['code'] ? 'selected' : ''; ?>>
                    <?php echo $site['name']; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="status">Status:</label>
            <select id="status" name="status" class="form-control">
                <option value="all">All Status</option>
                <option value="present">Present</option>
                <option value="late">Late</option>
                <option value="absent">Absent</option>
                <option value="on_leave">On Leave</option>
                <option value="overtime">Overtime</option>
            </select>
        </div>
        
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-search"></i> Filter
            </button>
            <a href="daily.php" class="btn btn-secondary">
                <i class="fa fa-refresh"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Summary Statistics -->
<div class="daily-summary">
    <div class="summary-row">
        <div class="summary-item">
            <span class="label">Date:</span>
            <span class="value"><?php echo date('F j, Y', strtotime($selectedDate)); ?></span>
        </div>
        <div class="summary-item">
            <span class="label">Total Records:</span>
            <span class="value"><?php echo count($attendanceRecords); ?></span>
        </div>
        <div class="summary-item">
            <span class="label">Present:</span>
            <span class="value present"><?php echo count(array_filter($attendanceRecords, function($r) { return in_array($r['status'], ['present', 'late', 'overtime']); })); ?></span>
        </div>
        <div class="summary-item">
            <span class="label">Absent:</span>
            <span class="value absent"><?php echo count(array_filter($attendanceRecords, function($r) { return $r['status'] == 'absent'; })); ?></span>
        </div>
        <div class="summary-item">
            <span class="label">On Leave:</span>
            <span class="value leave"><?php echo count(array_filter($attendanceRecords, function($r) { return $r['status'] == 'on_leave'; })); ?></span>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="page-actions">
    <div class="action-left">
        <button class="btn btn-success" onclick="exportToExcel()">
            <i class="fa fa-file-excel"></i> Export to Excel
        </button>
        <button class="btn btn-info" onclick="generateReport()">
            <i class="fa fa-file-pdf"></i> Generate Report
        </button>
    </div>
    <div class="action-right">
        <button class="btn btn-primary" onclick="bulkApproval()">
            <i class="fa fa-check-circle"></i> Bulk Approval
        </button>
        <button class="btn btn-warning" onclick="sendReminders()">
            <i class="fa fa-bell"></i> Send Reminders
        </button>
    </div>
</div>

<!-- Attendance Records Table -->
<div class="table-container">
    <div class="table-header">
        <h3><i class="fa fa-clock"></i> Daily Attendance Records</h3>
        <div class="table-actions">
            <input type="text" placeholder="Search employee..." id="searchEmployee" class="form-control search-input">
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table" id="attendanceTable">
            <thead>
                <tr>
                    <th>
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Site</th>
                    <th>Position</th>
                    <th>Time In</th>
                    <th>Time Out</th>
                    <th>Break</th>
                    <th>Total Hours</th>
                    <th>OT Hours</th>
                    <th>Status</th>
                    <th>Remarks</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($attendanceRecords as $record): ?>
                <tr>
                    <td>
                        <input type="checkbox" class="record-checkbox" value="<?php echo $record['employee_id']; ?>">
                    </td>
                    <td>
                        <strong><?php echo $record['employee_id']; ?></strong>
                    </td>
                    <td>
                        <div class="employee-info">
                            <strong><?php echo $record['employee_name']; ?></strong>
                        </div>
                    </td>
                    <td><?php echo $record['site']; ?></td>
                    <td><?php echo $record['position']; ?></td>
                    <td>
                        <span class="time-display <?php echo empty($record['time_in']) ? 'no-time' : ''; ?>">
                            <?php echo $record['time_in'] ?: 'N/A'; ?>
                        </span>
                    </td>
                    <td>
                        <span class="time-display <?php echo empty($record['time_out']) ? 'no-time' : ''; ?>">
                            <?php echo $record['time_out'] ?: 'N/A'; ?>
                        </span>
                    </td>
                    <td>
                        <?php if($record['break_start'] && $record['break_end']): ?>
                        <small><?php echo $record['break_start'] . ' - ' . $record['break_end']; ?></small>
                        <?php else: ?>
                        <span class="no-time">N/A</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="hours-display"><?php echo $record['total_hours']; ?>h</span>
                    </td>
                    <td>
                        <span class="ot-hours <?php echo $record['overtime_hours'] > 0 ? 'has-ot' : ''; ?>">
                            <?php echo $record['overtime_hours']; ?>h
                        </span>
                    </td>
                    <td>
                        <span class="status-badge status-<?php echo $record['status']; ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $record['status'])); ?>
                        </span>
                    </td>
                    <td>
                        <span class="remarks" title="<?php echo htmlspecialchars($record['remarks']); ?>">
                            <?php echo $record['remarks'] ? substr($record['remarks'], 0, 20) . '...' : ''; ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-xs btn-primary" onclick="viewDetails('<?php echo $record['employee_id']; ?>', '<?php echo $selectedDate; ?>')" title="View Details">
                                <i class="fa fa-eye"></i>
                            </button>
                            <button class="btn btn-xs btn-warning" onclick="editRecord('<?php echo $record['employee_id']; ?>', '<?php echo $selectedDate; ?>')" title="Edit Record">
                                <i class="fa fa-edit"></i>
                            </button>
                            <?php if($record['status'] == 'late' || $record['overtime_hours'] > 0): ?>
                            <button class="btn btn-xs btn-success" onclick="approveRecord('<?php echo $record['employee_id']; ?>', '<?php echo $selectedDate; ?>')" title="Approve">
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

<!-- Pagination -->
<div class="pagination-container">
    <div class="pagination-info">
        Showing <?php echo count($attendanceRecords); ?> records
    </div>
    <div class="pagination">
        <a href="#" class="page-link disabled">&laquo; Previous</a>
        <a href="#" class="page-link active">1</a>
        <a href="#" class="page-link">2</a>
        <a href="#" class="page-link">3</a>
        <a href="#" class="page-link">Next &raquo;</a>
    </div>
</div>

<!-- Edit Record Modal -->
<div id="editRecordModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4>Edit Attendance Record</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editRecordForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="editEmployeeId">Employee ID:</label>
                        <input type="text" id="editEmployeeId" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label for="editEmployeeName">Employee Name:</label>
                        <input type="text" id="editEmployeeName" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label for="editDate">Date:</label>
                        <input type="date" id="editDate" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label for="editTimeIn">Time In:</label>
                        <input type="time" id="editTimeIn" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="editTimeOut">Time Out:</label>
                        <input type="time" id="editTimeOut" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="editBreakStart">Break Start:</label>
                        <input type="time" id="editBreakStart" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="editBreakEnd">Break End:</label>
                        <input type="time" id="editBreakEnd" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="editStatus">Status:</label>
                        <select id="editStatus" class="form-control">
                            <option value="present">Present</option>
                            <option value="late">Late</option>
                            <option value="absent">Absent</option>
                            <option value="on_leave">On Leave</option>
                            <option value="overtime">Overtime</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label for="editRemarks">Remarks:</label>
                        <textarea id="editRemarks" class="form-control" rows="3"></textarea>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="saveRecord()">Save Changes</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<script>
// JavaScript functions for daily attendance
function viewDetails(employeeId, date) {
    alert('Viewing details for Employee ' + employeeId + ' on ' + date);
    // Implementation for viewing detailed attendance information
}

function editRecord(employeeId, date) {
    // Show edit modal and populate with current data
    document.getElementById('editRecordModal').style.display = 'block';
    document.getElementById('editEmployeeId').value = employeeId;
    document.getElementById('editDate').value = date;
    // Load other employee data...
}

function saveRecord() {
    if(confirm('Save changes to attendance record?')) {
        // Implement save functionality
        alert('Record saved successfully!');
        document.getElementById('editRecordModal').style.display = 'none';
        location.reload();
    }
}

function approveRecord(employeeId, date) {
    if(confirm('Approve this attendance record?')) {
        alert('Record approved successfully!');
        location.reload();
    }
}

function bulkApproval() {
    const selected = document.querySelectorAll('.record-checkbox:checked');
    if(selected.length === 0) {
        alert('Please select records to approve');
        return;
    }
    
    if(confirm('Approve ' + selected.length + ' selected records?')) {
        alert('Records approved successfully!');
        location.reload();
    }
}

function exportToExcel() {
    alert('Exporting to Excel...');
    // Implement Excel export
}

function generateReport() {
    alert('Generating PDF report...');
    // Implement PDF report generation
}

function sendReminders() {
    alert('Sending attendance reminders...');
    // Implement reminder functionality
}

// Select all functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.record-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Search functionality
document.getElementById('searchEmployee').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#attendanceTable tbody tr');
    
    rows.forEach(row => {
        const employeeName = row.cells[2].textContent.toLowerCase();
        const employeeId = row.cells[1].textContent.toLowerCase();
        const site = row.cells[3].textContent.toLowerCase();
        
        if(employeeName.includes(searchTerm) || employeeId.includes(searchTerm) || site.includes(searchTerm)) {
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