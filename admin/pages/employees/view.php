<?php
// Employee Management - View Employee Details
// File: admin/pages/employees/view.php

// Set page-specific variables
$pageTitle = 'Employee Details';
$currentPage = 'employees';
$pageCss = ['tables', 'forms'];
$pageJs = ['main'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';

// Get employee ID from URL
$employeeId = $_GET['id'] ?? '';

if (empty($employeeId)) {
    header('Location: index.php');
    exit;
}

// Mock employee data (will be replaced with database query)
$employee = [
    'id' => '800001',
    'employee_id' => '800001',
    'first_name' => 'Juan',
    'middle_name' => 'Dela',
    'last_name' => 'Cruz',
    'suffix' => '',
    'email' => 'juan.cruz@company.com',
    'phone' => '+63 912 345 6789',
    'address' => '123 Main Street, Quezon City, Metro Manila',
    'birth_date' => '1990-05-15',
    'gender' => 'Male',
    'civil_status' => 'Married',
    'position' => 'Sales Manager',
    'department' => 'Sales',
    'site' => 'CAO',
    'hire_date' => '2023-01-15',
    'employment_status' => 'Regular',
    'salary' => '45000.00',
    'salary_grade' => 'SG-15',
    'immediate_supervisor' => 'Maria Santos',
    'sss_number' => '12-3456789-0',
    'philhealth_number' => '12-345678901-2',
    'pagibig_number' => '1234-5678-9012',
    'tin_number' => '123-456-789-012',
    'bank_account' => '123456789012',
    'created_at' => '2023-01-10 09:00:00',
    'updated_at' => '2024-12-15 14:30:00'
];

// Mock employment history
$employmentHistory = [
    [
        'date' => '2024-01-15',
        'action' => 'Salary Increase',
        'from_value' => '₱40,000.00',
        'to_value' => '₱45,000.00',
        'reason' => 'Performance-based increase',
        'approved_by' => 'HR Director'
    ],
    [
        'date' => '2023-07-15',
        'action' => 'Status Change',
        'from_value' => 'Probationary',
        'to_value' => 'Regular',
        'reason' => 'Successfully completed probationary period',
        'approved_by' => 'Operations Manager'
    ],
    [
        'date' => '2023-01-15',
        'action' => 'Employee Hired',
        'from_value' => '',
        'to_value' => 'Sales Manager - CAO',
        'reason' => 'New hire',
        'approved_by' => 'HR Department'
    ]
];

// Mock recent attendance data
$recentAttendance = [
    ['date' => '2024-12-20', 'time_in' => '08:30', 'time_out' => '17:30', 'hours' => '8.0', 'status' => 'Present'],
    ['date' => '2024-12-19', 'time_in' => '08:15', 'time_out' => '17:15', 'hours' => '8.0', 'status' => 'Present'],
    ['date' => '2024-12-18', 'time_in' => '08:45', 'time_out' => '17:30', 'hours' => '7.75', 'status' => 'Late'],
    ['date' => '2024-12-17', 'time_in' => '09:00', 'time_out' => '17:30', 'hours' => '7.5', 'status' => 'Late'],
    ['date' => '2024-12-16', 'time_in' => '08:30', 'time_out' => '17:30', 'hours' => '8.0', 'status' => 'Present']
];

// Mock leave balances
$leaveBalances = [
    ['type' => 'Service Incentive Leave (SIL)', 'balance' => '3.5', 'total' => '5.0'],
    ['type' => 'Vacation Leave (VL)', 'balance' => '7.0', 'total' => '10.0'],
    ['type' => 'Sick Leave (SL)', 'balance' => '8.5', 'total' => '10.0']
];

// Check if employee exists
if ($employee['id'] !== $employeeId) {
    header('Location: index.php');
    exit;
}

$fullName = trim($employee['first_name'] . ' ' . $employee['middle_name'] . ' ' . $employee['last_name'] . ' ' . $employee['suffix']);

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
                <a href="index.php">Employees</a>
                <span>/</span>
                <span>Employee Details</span>
            </nav>
            <h1 class="page-title">Employee Details</h1>
            <p class="page-subtitle">Complete employee information and history</p>
        </div>
        <div class="page-actions">
            <a href="edit.php?id=<?php echo $employeeId; ?>" class="btn btn-primary">
                <i class="fas fa-edit"></i>
                Edit Employee
            </a>
            <a href="masterfile.php?id=<?php echo $employeeId; ?>" class="btn btn-success">
                <i class="fas fa-folder"></i>
                201 File
            </a>
            <div class="dropdown">
                <button class="btn btn-outline dropdown-toggle" type="button">
                    <i class="fas fa-ellipsis-v"></i>
                    More Actions
                </button>
                <div class="dropdown-menu">
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-print"></i>
                        Print Employee Info
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-download"></i>
                        Export to PDF
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item text-warning">
                        <i class="fas fa-user-times"></i>
                        Deactivate Employee
                    </a>
                </div>
            </div>
            <a href="index.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i>
                Back to List
            </a>
        </div>
    </div>

    <!-- Employee Profile Header -->
    <div class="employee-profile-header">
        <div class="employee-avatar-section">
            <div class="employee-avatar-xl">
                <?php echo strtoupper(substr($employee['first_name'], 0, 1) . substr($employee['last_name'], 0, 1)); ?>
            </div>
            <div class="employee-status-indicators">
                <span class="status-indicator status-<?php echo strtolower($employee['employment_status']); ?>">
                    <?php echo $employee['employment_status']; ?>
                </span>
            </div>
        </div>
        
        <div class="employee-profile-info">
            <h2 class="employee-full-name"><?php echo htmlspecialchars($fullName); ?></h2>
            <p class="employee-position"><?php echo htmlspecialchars($employee['position']); ?></p>
            
            <div class="employee-meta-grid">
                <div class="meta-item">
                    <i class="fas fa-id-badge"></i>
                    <span class="meta-label">Employee ID:</span>
                    <span class="meta-value"><?php echo htmlspecialchars($employee['employee_id']); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-building"></i>
                    <span class="meta-label">Site:</span>
                    <span class="meta-value"><?php echo htmlspecialchars($employee['site']); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-users"></i>
                    <span class="meta-label">Department:</span>
                    <span class="meta-value"><?php echo htmlspecialchars($employee['department']); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span class="meta-label">Hire Date:</span>
                    <span class="meta-value"><?php echo formatDate($employee['hire_date']); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-user-tie"></i>
                    <span class="meta-label">Supervisor:</span>
                    <span class="meta-value"><?php echo htmlspecialchars($employee['immediate_supervisor']); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span class="meta-label">Years of Service:</span>
                    <span class="meta-value"><?php echo calculateYearsOfService($employee['hire_date']); ?> years</span>
                </div>
            </div>
        </div>

        <div class="employee-contact-card">
            <h4>Contact Information</h4>
            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <a href="mailto:<?php echo htmlspecialchars($employee['email']); ?>">
                    <?php echo htmlspecialchars($employee['email']); ?>
                </a>
            </div>
            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <a href="tel:<?php echo htmlspecialchars($employee['phone']); ?>">
                    <?php echo htmlspecialchars($employee['phone']); ?>
                </a>
            </div>
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <span><?php echo htmlspecialchars($employee['address']); ?></span>
            </div>
        </div>
    </div>

    <!-- Main Content Tabs -->
    <div class="content-section">
        <div class="tab-navigation">
            <button class="tab-btn active" data-tab="personal">
                <i class="fas fa-user"></i>
                Personal Information
            </button>
            <button class="tab-btn" data-tab="employment">
                <i class="fas fa-briefcase"></i>
                Employment
            </button>
            <button class="tab-btn" data-tab="compensation">
                <i class="fas fa-money-bill-wave"></i>
                Compensation
            </button>
            <button class="tab-btn" data-tab="attendance">
                <i class="fas fa-clock"></i>
                Attendance
            </button>
            <button class="tab-btn" data-tab="leaves">
                <i class="fas fa-calendar-check"></i>
                Leaves
            </button>
            <button class="tab-btn" data-tab="history">
                <i class="fas fa-history"></i>
                History
            </button>
        </div>

        <!-- Personal Information Tab -->
        <div class="tab-content active" id="personal">
            <div class="info-grid">
                <div class="info-section">
                    <h4>Basic Information</h4>
                    <div class="info-rows">
                        <div class="info-row">
                            <span class="info-label">Full Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($fullName); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Birth Date:</span>
                            <span class="info-value"><?php echo formatDate($employee['birth_date']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Age:</span>
                            <span class="info-value"><?php echo calculateAge($employee['birth_date']); ?> years old</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Gender:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['gender']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Civil Status:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['civil_status']); ?></span>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h4>Government IDs</h4>
                    <div class="info-rows">
                        <div class="info-row">
                            <span class="info-label">SSS Number:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['sss_number']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">PhilHealth:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['philhealth_number']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Pag-IBIG:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['pagibig_number']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">TIN Number:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['tin_number']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employment Information Tab -->
        <div class="tab-content" id="employment">
            <div class="info-grid">
                <div class="info-section">
                    <h4>Employment Details</h4>
                    <div class="info-rows">
                        <div class="info-row">
                            <span class="info-label">Employee ID:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['employee_id']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Position:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['position']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Department:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['department']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Site Assignment:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['site']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Hire Date:</span>
                            <span class="info-value"><?php echo formatDate($employee['hire_date']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Employment Status:</span>
                            <span class="info-value">
                                <span class="status-badge status-<?php echo strtolower($employee['employment_status']); ?>">
                                    <?php echo htmlspecialchars($employee['employment_status']); ?>
                                </span>
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Immediate Supervisor:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['immediate_supervisor']); ?></span>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h4>Service Information</h4>
                    <div class="info-rows">
                        <div class="info-row">
                            <span class="info-label">Years of Service:</span>
                            <span class="info-value"><?php echo calculateYearsOfService($employee['hire_date']); ?> years</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Probationary End:</span>
                            <span class="info-value"><?php echo formatDate(date('Y-m-d', strtotime($employee['hire_date'] . ' + 6 months'))); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Regular Date:</span>
                            <span class="info-value"><?php echo formatDate(date('Y-m-d', strtotime($employee['hire_date'] . ' + 6 months'))); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Compensation Information Tab -->
        <div class="tab-content" id="compensation">
            <div class="info-grid">
                <div class="info-section">
                    <h4>Current Compensation</h4>
                    <div class="info-rows">
                        <div class="info-row highlight">
                            <span class="info-label">Base Salary:</span>
                            <span class="info-value">₱<?php echo number_format($employee['salary'], 2); ?> / month</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Salary Grade:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['salary_grade']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Daily Rate:</span>
                            <span class="info-value">₱<?php echo number_format($employee['salary'] / 30, 2); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Hourly Rate:</span>
                            <span class="info-value">₱<?php echo number_format(($employee['salary'] / 30) / 8, 2); ?></span>
                        </div>
                    </div>
                </div>

                <div class="info-section">
                    <h4>Bank Information</h4>
                    <div class="info-rows">
                        <div class="info-row">
                            <span class="info-label">Bank:</span>
                            <span class="info-value">BDO</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Account Number:</span>
                            <span class="info-value"><?php echo htmlspecialchars($employee['bank_account']); ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Account Type:</span>
                            <span class="info-value">BDO Pay Card</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Tab -->
        <div class="tab-content" id="attendance">
            <div class="attendance-summary">
                <h4>Recent Attendance (Last 5 Days)</h4>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Hours</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentAttendance as $attendance): ?>
                            <tr>
                                <td><?php echo formatDate($attendance['date']); ?></td>
                                <td><?php echo $attendance['time_in']; ?></td>
                                <td><?php echo $attendance['time_out']; ?></td>
                                <td><?php echo $attendance['hours']; ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($attendance['status']); ?>">
                                        <?php echo $attendance['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="attendance-actions">
                    <a href="../attendance/daily.php?employee=<?php echo $employeeId; ?>" class="btn btn-outline">
                        View Full Attendance
                    </a>
                </div>
            </div>
        </div>

        <!-- Leaves Tab -->
        <div class="tab-content" id="leaves">
            <div class="leave-balances">
                <h4>Leave Balances</h4>
                <div class="balance-grid">
                    <?php foreach ($leaveBalances as $leave): ?>
                    <div class="balance-card">
                        <div class="balance-type"><?php echo $leave['type']; ?></div>
                        <div class="balance-numbers">
                            <span class="balance-current"><?php echo $leave['balance']; ?></span>
                            <span class="balance-total">/ <?php echo $leave['total']; ?></span>
                        </div>
                        <div class="balance-bar">
                            <div class="balance-fill" style="width: <?php echo ($leave['balance'] / $leave['total']) * 100; ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="leave-actions">
                    <a href="../leave/applications.php?employee=<?php echo $employeeId; ?>" class="btn btn-outline">
                        View Leave History
                    </a>
                </div>
            </div>
        </div>

        <!-- History Tab -->
        <div class="tab-content" id="history">
            <div class="employment-history">
                <h4>Employment History</h4>
                <div class="history-timeline">
                    <?php foreach ($employmentHistory as $history): ?>
                    <div class="timeline-item">
                        <div class="timeline-date"><?php echo formatDate($history['date']); ?></div>
                        <div class="timeline-content">
                            <div class="timeline-title"><?php echo htmlspecialchars($history['action']); ?></div>
                            <?php if (!empty($history['from_value']) && !empty($history['to_value'])): ?>
                            <div class="timeline-change">
                                <span class="change-from"><?php echo htmlspecialchars($history['from_value']); ?></span>
                                <i class="fas fa-arrow-right"></i>
                                <span class="change-to"><?php echo htmlspecialchars($history['to_value']); ?></span>
                            </div>
                            <?php elseif (!empty($history['to_value'])): ?>
                            <div class="timeline-value"><?php echo htmlspecialchars($history['to_value']); ?></div>
                            <?php endif; ?>
                            <div class="timeline-reason"><?php echo htmlspecialchars($history['reason']); ?></div>
                            <div class="timeline-approver">Approved by: <?php echo htmlspecialchars($history['approved_by']); ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Tab functionality
document.addEventListener('DOMContentLoaded', function() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tabId = this.dataset.tab;
            
            // Remove active class from all tabs and contents
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            
            // Add active class to clicked tab and corresponding content
            this.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        });
    });
    
    // Dropdown functionality
    const dropdownToggle = document.querySelector('.dropdown-toggle');
    const dropdownMenu = document.querySelector('.dropdown-menu');
    
    if (dropdownToggle && dropdownMenu) {
        dropdownToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownMenu.classList.toggle('show');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            dropdownMenu.classList.remove('show');
        });
    }
});

// Helper functions for calculations
function calculateAge(birthDate) {
    const birth = new Date(birthDate);
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const monthDiff = today.getMonth() - birth.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
        age--;
    }
    
    return age;
}

function calculateYearsOfService(hireDate) {
    const hire = new Date(hireDate);
    const today = new Date();
    let years = today.getFullYear() - hire.getFullYear();
    const monthDiff = today.getMonth() - hire.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < hire.getDate())) {
        years--;
    }
    
    return Math.max(0, years);
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}
</script>

<?php include '../../includes/footer.php'; ?>