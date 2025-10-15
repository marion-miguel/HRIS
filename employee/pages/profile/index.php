<?php
/**
 * Employee Profile View
 *
 * This file displays the employee's profile information including personal details,
 * employment information, and other relevant data. The employee can view but not
 * edit their information on this page.
 * 
 * @package HRIS
 * @subpackage Employee/Profile
 */

require_once __DIR__ . '/../../../shared/init.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'employee') {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

// Set page title and active menu for header
$pageTitle = "My Profile";
$currentPage = "profile";

// Use sample data fallback; models are not present in this demo

// Build sample structures so the UI renders
$employeeModel = new class {
    public function getEmployeeById($id) {
        return [
            'first_name' => 'Employee',
            'middle_name' => '',
            'last_name' => 'User',
            'employee_id' => 'E-0001',
            'site_name' => 'Main Site',
            'photo_path' => '',
            'birth_date' => '1990-01-01',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'mobile_number' => '09171234567',
            'email' => 'employee@company.com',
            'present_address' => '123 Main St, Cityville',
            'permanent_address' => '456 Elm St, Townsville',
            'date_hired' => '2020-01-15',
            'employment_status' => 'Active',
            'department_id' => 1,
            'position_id' => 1,
            'line_manager_name' => 'John Manager',
            'sss_no' => '123-456-7890',
            'tin_no' => '123-456-789',
            'philhealth_no' => '1234-5678-9012',
            'pagibig_no' => '1234-5678-9012',
            'emergency_contact_name' => 'Jane Doe',
            'emergency_contact_relation' => 'Sister',
            'emergency_contact_number' => '09176543210',
            'emergency_contact_address' => '789 Oak St, Cityville'
        ];
    }
    public function getEmploymentHistory($id) { return []; }
};
$departmentModel = new class { public function getDepartmentById($id){ return ['name' => 'Operations']; } };
$positionModel = new class { public function getPositionById($id){ return ['title' => 'Staff', 'level' => 'Rank-and-File']; } };

// Get employee ID from session
$employeeId = $_SESSION['user_id'];

// Retrieve employee information
$employee = $employeeModel->getEmployeeById($employeeId);
if (!$employee) {
    // Handle error - employee not found
    $errorMessage = "Employee record not found. Please contact HR.";
}

// Get department and position details
$department = $departmentModel->getDepartmentById($employee['department_id']);
$position = $positionModel->getPositionById($employee['position_id']);

// Get employment history
$employmentHistory = $employeeModel->getEmploymentHistory($employeeId);

// Add CSS and JS files needed for this page
$pageCss = ['profile'];
$pageJs = ['profile'];

// Include header
include "includes/header.php";
?>
<div class="card">
    <div class="card-header">
        <h3>Profile</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col">
                <strong>Name:</strong> <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['middle_name'] . ' ' . $employee['last_name']); ?><br>
                <strong>Email:</strong> <?php echo htmlspecialchars($employee['email']); ?><br>
                <strong>Position:</strong> <?php echo htmlspecialchars($position['title']); ?><br>
                <strong>Department:</strong> <?php echo htmlspecialchars($department['name']); ?><br>
            </div>
            <div class="col text-right">
                <a href="edit.php" class="btn btn-secondary">Edit Profile</a>
            </div>
        </div>
    </div>
</div>

<div class="profile-container">
    <?php if (isset($errorMessage)): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $errorMessage; ?>
        </div>
    <?php else: ?>
        <!-- Profile header section with photo and primary info -->
        <div class="profile-header">
            <div class="profile-photo">
                <?php if (!empty($employee['photo_path'])): ?>
                    <img src="<?php echo $employee['photo_path']; ?>" alt="Employee Photo">
                <?php else: ?>
                    <div class="photo-placeholder">
                        <i class="fas fa-user"></i>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="profile-primary-info">
                <h2><?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['middle_name'] . ' ' . $employee['last_name']); ?></h2>
                <p class="employee-id">Employee ID: <?php echo htmlspecialchars($employee['employee_id']); ?></p>
                <p class="employee-position"><?php echo htmlspecialchars($position['title']); ?></p>
                <p class="employee-department"><?php echo htmlspecialchars($department['name']); ?></p>
                <p class="employee-site"><?php echo htmlspecialchars($employee['site_name']); ?></p>
                <a href="edit.php" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            </div>
        </div>
        
        <!-- Personal Information Section -->
        <div class="profile-section">
            <div class="section-header">
                <h3><i class="fas fa-user"></i> Personal Information</h3>
            </div>
            <div class="section-content">
                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Date of Birth:</span>
                        <span class="info-value"><?php echo formatDate($employee['birth_date']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Gender:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['gender']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Civil Status:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['civil_status']); ?></span>
                    </div>
                </div>
                
                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Mobile Number:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['mobile_number']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email Address:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['email']); ?></span>
                    </div>
                </div>
                
                <div class="info-group">
                    <div class="info-item full-width">
                        <span class="info-label">Present Address:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['present_address']); ?></span>
                    </div>
                </div>
                
                <div class="info-group">
                    <div class="info-item full-width">
                        <span class="info-label">Permanent Address:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['permanent_address']); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Employment Information Section -->
        <div class="profile-section">
            <div class="section-header">
                <h3><i class="fas fa-briefcase"></i> Employment Information</h3>
            </div>
            <div class="section-content">
                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Date Hired:</span>
                        <span class="info-value"><?php echo formatDate($employee['date_hired']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Employment Status:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['employment_status']); ?></span>
                    </div>
                </div>
                
                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Position Level:</span>
                        <span class="info-value"><?php echo htmlspecialchars($position['level']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Line Manager:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['line_manager_name']); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Government IDs Section -->
        <div class="profile-section">
            <div class="section-header">
                <h3><i class="fas fa-id-card"></i> Government IDs</h3>
            </div>
            <div class="section-content">
                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">SSS Number:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['sss_no']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">TIN:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['tin_no']); ?></span>
                    </div>
                </div>
                
                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">PhilHealth Number:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['philhealth_no']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Pag-IBIG Number:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['pagibig_no']); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Emergency Contact Section -->
        <div class="profile-section">
            <div class="section-header">
                <h3><i class="fas fa-phone-alt"></i> Emergency Contact</h3>
            </div>
            <div class="section-content">
                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Name:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['emergency_contact_name']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Relationship:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['emergency_contact_relation']); ?></span>
                    </div>
                </div>
                
                <div class="info-group">
                    <div class="info-item">
                        <span class="info-label">Phone Number:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['emergency_contact_number']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Address:</span>
                        <span class="info-value"><?php echo htmlspecialchars($employee['emergency_contact_address']); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Employment History Section -->
        <div class="profile-section">
            <div class="section-header">
                <h3><i class="fas fa-history"></i> Employment History</h3>
            </div>
            <div class="section-content">
                <?php if (empty($employmentHistory)): ?>
                    <p class="no-data">No employment history records available.</p>
                <?php else: ?>
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>Position</th>
                                <th>Department</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employmentHistory as $history): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($history['position_title']); ?></td>
                                    <td><?php echo htmlspecialchars($history['department_name']); ?></td>
                                    <td><?php echo formatDate($history['start_date']); ?></td>
                                    <td><?php echo $history['end_date'] ? formatDate($history['end_date']) : 'Present'; ?></td>
                                    <td><?php echo htmlspecialchars($history['remarks']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
/**
 * Helper function to format dates
 *
 * @param string $date Date in Y-m-d format
 * @return string Formatted date in Month day, Year format
 */
function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

// Include footer
include "includes/footer.php";
?>