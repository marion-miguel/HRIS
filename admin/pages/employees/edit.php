<?php
// Employee Management - Edit Employee
// File: admin/pages/employees/edit.php

// Set page-specific variables
$pageTitle = 'Edit Employee';
$currentPage = 'employees';
$pageCss = ['forms'];
$pageJs = ['forms'];

// Include shared configuration
require_once __DIR__ . '/../../../shared/config/config.php';
require_once __DIR__ . '/../../../shared/helpers/functions.php';
require_once __DIR__ . '/../../../shared/helpers/validation.php';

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
    'bank_account' => '123456789012'
];

// Check if employee exists
if ($employee['id'] !== $employeeId) {
    header('Location: index.php');
    exit;
}

// Initialize form data with employee data
$formData = $employee;
$errors = [];
$success = false;

// Site options
$sites = [
    'CAO' => 'Central Admin Office (800XXX)',
    'AMC_NE' => 'AMC Nueva Ecija (200XXX)',
    'WB_LUCENA' => 'Wise Buy Lucena (300XXX)',
    'WC_MALABON' => 'Wise Choice Malabon (400XXX)',
    'BRAVO_CAA' => 'Bravo CAA (500XXX)'
];

// Department options
$departments = [
    'Administration' => 'Administration',
    'Sales' => 'Sales',
    'Operations' => 'Operations',
    'Finance' => 'Finance',
    'HR' => 'Human Resources',
    'IT' => 'Information Technology',
    'Logistics' => 'Logistics'
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    foreach ($formData as $key => $defaultValue) {
        if ($key !== 'id') { // Don't allow ID changes
            $formData[$key] = trim($_POST[$key] ?? $defaultValue);
        }
    }
    
    // Validate required fields
    if (empty($formData['first_name'])) {
        $errors['first_name'] = 'First name is required';
    }
    
    if (empty($formData['last_name'])) {
        $errors['last_name'] = 'Last name is required';
    }
    
    if (empty($formData['email'])) {
        $errors['email'] = 'Email address is required';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    
    if (empty($formData['phone'])) {
        $errors['phone'] = 'Phone number is required';
    }
    
    if (empty($formData['position'])) {
        $errors['position'] = 'Position is required';
    }
    
    if (empty($formData['department'])) {
        $errors['department'] = 'Department is required';
    }
    
    if (empty($formData['site'])) {
        $errors['site'] = 'Site assignment is required';
    }
    
    if (empty($formData['hire_date'])) {
        $errors['hire_date'] = 'Hire date is required';
    }
    
    if (empty($formData['salary'])) {
        $errors['salary'] = 'Base salary is required';
    } elseif (!is_numeric($formData['salary']) || $formData['salary'] <= 0) {
        $errors['salary'] = 'Please enter a valid salary amount';
    }
    
    // If no errors, process the form
    if (empty($errors)) {
        // In real implementation, update database record
        $success = true;
    }
}

$fullName = trim($formData['first_name'] . ' ' . $formData['middle_name'] . ' ' . $formData['last_name'] . ' ' . $formData['suffix']);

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
                <span>Edit Employee</span>
            </nav>
            <h1 class="page-title">Edit Employee</h1>
            <p class="page-subtitle">Update employee information for: <strong><?php echo htmlspecialchars($fullName); ?></strong></p>
        </div>
        <div class="page-actions">
            <a href="view.php?id=<?php echo $employeeId; ?>" class="btn btn-outline">
                <i class="fas fa-eye"></i>
                View Details
            </a>
            <a href="index.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i>
                Back to List
            </a>
        </div>
    </div>

    <!-- Success Message -->
    <?php if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        Employee information has been successfully updated.
        <button type="button" class="alert-close" onclick="this.parentElement.style.display='none'">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <?php endif; ?>

    <!-- Employee Info Card -->
    <div class="employee-info-card">
        <div class="employee-avatar-large">
            <?php echo strtoupper(substr($formData['first_name'], 0, 1) . substr($formData['last_name'], 0, 1)); ?>
        </div>
        <div class="employee-basic-info">
            <h3><?php echo htmlspecialchars($fullName); ?></h3>
            <p><?php echo htmlspecialchars($formData['position']); ?> • <?php echo htmlspecialchars($formData['department']); ?></p>
            <div class="employee-meta">
                <span class="meta-item">
                    <i class="fas fa-id-badge"></i>
                    ID: <?php echo htmlspecialchars($formData['employee_id']); ?>
                </span>
                <span class="meta-item">
                    <i class="fas fa-building"></i>
                    <?php echo htmlspecialchars($formData['site']); ?>
                </span>
                <span class="meta-item status-<?php echo strtolower($formData['employment_status']); ?>">
                    <i class="fas fa-circle"></i>
                    <?php echo htmlspecialchars($formData['employment_status']); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Edit Employee Form -->
    <div class="content-section">
        <form method="POST" class="employee-form" id="employeeForm">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($formData['id']); ?>">
            
            <!-- Personal Information Section -->
            <div class="form-section">
                <div class="form-section-header">
                    <h3><i class="fas fa-user"></i> Personal Information</h3>
                    <p>Basic personal details and contact information</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="first_name" class="required">First Name</label>
                        <input type="text" 
                               id="first_name" 
                               name="first_name" 
                               value="<?php echo htmlspecialchars($formData['first_name']); ?>"
                               class="form-control <?php echo isset($errors['first_name']) ? 'error' : ''; ?>"
                               required>
                        <?php if (isset($errors['first_name'])): ?>
                            <span class="error-message"><?php echo $errors['first_name']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="middle_name">Middle Name</label>
                        <input type="text" 
                               id="middle_name" 
                               name="middle_name" 
                               value="<?php echo htmlspecialchars($formData['middle_name']); ?>"
                               class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name" class="required">Last Name</label>
                        <input type="text" 
                               id="last_name" 
                               name="last_name" 
                               value="<?php echo htmlspecialchars($formData['last_name']); ?>"
                               class="form-control <?php echo isset($errors['last_name']) ? 'error' : ''; ?>"
                               required>
                        <?php if (isset($errors['last_name'])): ?>
                            <span class="error-message"><?php echo $errors['last_name']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="suffix">Suffix</label>
                        <select id="suffix" name="suffix" class="form-control">
                            <option value="">Select Suffix</option>
                            <option value="Jr." <?php echo $formData['suffix'] === 'Jr.' ? 'selected' : ''; ?>>Jr.</option>
                            <option value="Sr." <?php echo $formData['suffix'] === 'Sr.' ? 'selected' : ''; ?>>Sr.</option>
                            <option value="II" <?php echo $formData['suffix'] === 'II' ? 'selected' : ''; ?>>II</option>
                            <option value="III" <?php echo $formData['suffix'] === 'III' ? 'selected' : ''; ?>>III</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="required">Email Address</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="<?php echo htmlspecialchars($formData['email']); ?>"
                               class="form-control <?php echo isset($errors['email']) ? 'error' : ''; ?>"
                               required>
                        <?php if (isset($errors['email'])): ?>
                            <span class="error-message"><?php echo $errors['email']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="required">Phone Number</label>
                        <input type="tel" 
                               id="phone" 
                               name="phone" 
                               value="<?php echo htmlspecialchars($formData['phone']); ?>"
                               class="form-control <?php echo isset($errors['phone']) ? 'error' : ''; ?>"
                               required>
                        <?php if (isset($errors['phone'])): ?>
                            <span class="error-message"><?php echo $errors['phone']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group span-2">
                        <label for="address">Address</label>
                        <textarea id="address" 
                                  name="address" 
                                  rows="3" 
                                  class="form-control"
                                  placeholder="Complete address"><?php echo htmlspecialchars($formData['address']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="birth_date">Birth Date</label>
                        <input type="date" 
                               id="birth_date" 
                               name="birth_date" 
                               value="<?php echo htmlspecialchars($formData['birth_date']); ?>"
                               class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" class="form-control">
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo $formData['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo $formData['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="civil_status">Civil Status</label>
                        <select id="civil_status" name="civil_status" class="form-control">
                            <option value="">Select Status</option>
                            <option value="Single" <?php echo $formData['civil_status'] === 'Single' ? 'selected' : ''; ?>>Single</option>
                            <option value="Married" <?php echo $formData['civil_status'] === 'Married' ? 'selected' : ''; ?>>Married</option>
                            <option value="Widowed" <?php echo $formData['civil_status'] === 'Widowed' ? 'selected' : ''; ?>>Widowed</option>
                            <option value="Separated" <?php echo $formData['civil_status'] === 'Separated' ? 'selected' : ''; ?>>Separated</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Employment Information Section -->
            <div class="form-section">
                <div class="form-section-header">
                    <h3><i class="fas fa-briefcase"></i> Employment Information</h3>
                    <p>Job position, location, and employment details</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="employee_id">Employee ID</label>
                        <input type="text" 
                               id="employee_id" 
                               name="employee_id" 
                               value="<?php echo htmlspecialchars($formData['employee_id']); ?>"
                               class="form-control"
                               readonly>
                        <small class="help-text">Employee ID cannot be changed</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="site" class="required">Site Assignment</label>
                        <select id="site" 
                                name="site" 
                                class="form-control <?php echo isset($errors['site']) ? 'error' : ''; ?>"
                                required>
                            <option value="">Select Site</option>
                            <?php foreach ($sites as $key => $name): ?>
                                <option value="<?php echo $key; ?>" <?php echo $formData['site'] === $key ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['site'])): ?>
                            <span class="error-message"><?php echo $errors['site']; ?></span>
                        <?php endif; ?>
                        <small class="help-text">Changing site may require payroll adjustments</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="position" class="required">Position/Job Title</label>
                        <input type="text" 
                               id="position" 
                               name="position" 
                               value="<?php echo htmlspecialchars($formData['position']); ?>"
                               class="form-control <?php echo isset($errors['position']) ? 'error' : ''; ?>"
                               required>
                        <?php if (isset($errors['position'])): ?>
                            <span class="error-message"><?php echo $errors['position']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="department" class="required">Department</label>
                        <select id="department" 
                                name="department" 
                                class="form-control <?php echo isset($errors['department']) ? 'error' : ''; ?>"
                                required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $key => $name): ?>
                                <option value="<?php echo $key; ?>" <?php echo $formData['department'] === $key ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['department'])): ?>
                            <span class="error-message"><?php echo $errors['department']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="hire_date" class="required">Hire Date</label>
                        <input type="date" 
                               id="hire_date" 
                               name="hire_date" 
                               value="<?php echo htmlspecialchars($formData['hire_date']); ?>"
                               class="form-control <?php echo isset($errors['hire_date']) ? 'error' : ''; ?>"
                               required>
                        <?php if (isset($errors['hire_date'])): ?>
                            <span class="error-message"><?php echo $errors['hire_date']; ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="employment_status">Employment Status</label>
                        <select id="employment_status" name="employment_status" class="form-control">
                            <option value="Probationary" <?php echo $formData['employment_status'] === 'Probationary' ? 'selected' : ''; ?>>Probationary</option>
                            <option value="Regular" <?php echo $formData['employment_status'] === 'Regular' ? 'selected' : ''; ?>>Regular</option>
                            <option value="Contractual" <?php echo $formData['employment_status'] === 'Contractual' ? 'selected' : ''; ?>>Contractual</option>
                            <option value="Inactive" <?php echo $formData['employment_status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="immediate_supervisor">Immediate Supervisor</label>
                        <input type="text" 
                               id="immediate_supervisor" 
                               name="immediate_supervisor" 
                               value="<?php echo htmlspecialchars($formData['immediate_supervisor']); ?>"
                               class="form-control">
                    </div>
                </div>
            </div>

            <!-- Compensation Information Section -->
            <div class="form-section">
                <div class="form-section-header">
                    <h3><i class="fas fa-money-bill-wave"></i> Compensation Information</h3>
                    <p>Salary details and compensation structure</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="salary" class="required">Base Salary (Monthly)</label>
                        <div class="input-group">
                            <span class="input-prefix">₱</span>
                            <input type="number" 
                                   id="salary" 
                                   name="salary" 
                                   value="<?php echo htmlspecialchars($formData['salary']); ?>"
                                   class="form-control <?php echo isset($errors['salary']) ? 'error' : ''; ?>"
                                   step="0.01"
                                   min="0"
                                   required>
                        </div>
                        <?php if (isset($errors['salary'])): ?>
                            <span class="error-message"><?php echo $errors['salary']; ?></span>
                        <?php endif; ?>
                        <small class="help-text">Salary changes may require approval workflow</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="salary_grade">Salary Grade</label>
                        <input type="text" 
                               id="salary_grade" 
                               name="salary_grade" 
                               value="<?php echo htmlspecialchars($formData['salary_grade']); ?>"
                               class="form-control">
                    </div>
                </div>
            </div>

            <!-- Government Numbers Section -->
            <div class="form-section">
                <div class="form-section-header">
                    <h3><i class="fas fa-id-card"></i> Government IDs & Benefits</h3>
                    <p>Social security and government benefit numbers</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="sss_number">SSS Number</label>
                        <input type="text" 
                               id="sss_number" 
                               name="sss_number" 
                               value="<?php echo htmlspecialchars($formData['sss_number']); ?>"
                               class="form-control"
                               placeholder="XX-XXXXXXX-X">
                    </div>
                    
                    <div class="form-group">
                        <label for="philhealth_number">PhilHealth Number</label>
                        <input type="text" 
                               id="philhealth_number" 
                               name="philhealth_number" 
                               value="<?php echo htmlspecialchars($formData['philhealth_number']); ?>"
                               class="form-control"
                               placeholder="XX-XXXXXXXXX-X">
                    </div>
                    
                    <div class="form-group">
                        <label for="pagibig_number">Pag-IBIG Number</label>
                        <input type="text" 
                               id="pagibig_number" 
                               name="pagibig_number" 
                               value="<?php echo htmlspecialchars($formData['pagibig_number']); ?>"
                               class="form-control"
                               placeholder="XXXX-XXXX-XXXX">
                    </div>
                    
                    <div class="form-group">
                        <label for="tin_number">TIN Number</label>
                        <input type="text" 
                               id="tin_number" 
                               name="tin_number" 
                               value="<?php echo htmlspecialchars($formData['tin_number']); ?>"
                               class="form-control"
                               placeholder="XXX-XXX-XXX-XXX">
                    </div>
                    
                    <div class="form-group">
                        <label for="bank_account">BDO Account Number</label>
                        <input type="text" 
                               id="bank_account" 
                               name="bank_account" 
                               value="<?php echo htmlspecialchars($formData['bank_account']); ?>"
                               class="form-control"
                               placeholder="XXXXXXXXXXXX">
                        <small class="help-text">For payroll direct deposit</small>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Update Employee
                </button>
                <button type="button" class="btn btn-outline" onclick="resetToOriginal()">
                    <i class="fas fa-undo"></i>
                    Reset Changes
                </button>
                <a href="view.php?id=<?php echo $employeeId; ?>" class="btn btn-success">
                    <i class="fas fa-eye"></i>
                    View Details
                </a>
                <a href="index.php" class="btn btn-ghost">
                    <i class="fas fa-arrow-left"></i>
                    Back to List
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Change Log Modal (for tracking changes) -->
<div id="changeLogModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Salary Change Approval Required</h3>
            <button type="button" class="modal-close" onclick="closeModal('changeLogModal')">&times;</button>
        </div>
        <div class="modal-body">
            <p>The salary change requires approval from the immediate supervisor.</p>
            <div class="change-summary">
                <div class="change-item">
                    <span class="change-label">Current Salary:</span>
                    <span class="change-value">₱<?php echo number_format($employee['salary'], 2); ?></span>
                </div>
                <div class="change-item">
                    <span class="change-label">New Salary:</span>
                    <span class="change-value" id="newSalaryValue">₱0.00</span>
                </div>
                <div class="change-item">
                    <span class="change-label">Change Amount:</span>
                    <span class="change-value" id="salaryDifference">₱0.00</span>
                </div>
            </div>
            <div class="form-group">
                <label for="changeReason">Reason for Change</label>
                <textarea id="changeReason" name="change_reason" rows="3" class="form-control" placeholder="Please provide a reason for the salary adjustment..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="submitWithApproval()">
                Submit for Approval
            </button>
            <button type="button" class="btn btn-outline" onclick="closeModal('changeLogModal')">
                Cancel
            </button>
        </div>
    </div>
</div>

<script>
// Store original values for reset functionality
const originalValues = <?php echo json_encode($employee); ?>;

// Employee edit form JavaScript functions
function resetToOriginal() {
    if (confirm('Are you sure you want to reset all changes? This will revert to the original values.')) {
        Object.keys(originalValues).forEach(key => {
            const field = document.getElementById(key);
            if (field && key !== 'id') {
                field.value = originalValues[key] || '';
            }
        });
        
        // Clear all error states
        document.querySelectorAll('.form-control.error').forEach(element => {
            element.classList.remove('error');
        });
        document.querySelectorAll('.error-message').forEach(element => {
            element.remove();
        });
    }
}

// Form validation
document.getElementById('employeeForm').addEventListener('submit', function(e) {
    const currentSalary = parseFloat(originalValues.salary);
    const newSalary = parseFloat(document.getElementById('salary').value);
    const salaryDifference = Math.abs(newSalary - currentSalary);
    const salaryChangeThreshold = 5000; // ₱5,000 threshold for approval
    
    // Check if salary change requires approval
    if (salaryDifference > salaryChangeThreshold) {
        e.preventDefault();
        showSalaryChangeModal(currentSalary, newSalary, salaryDifference);
        return;
    }
    
    let isValid = true;
    
    // Clear previous errors
    document.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
    document.querySelectorAll('.error-message').forEach(el => el.remove());
    
    // Validate required fields
    const requiredFields = [
        'first_name', 'last_name', 'email', 'phone', 
        'position', 'department', 'site', 'hire_date', 'salary'
    ];
    
    requiredFields.forEach(fieldName => {
        const field = document.getElementById(fieldName);
        if (!field.value.trim()) {
            showFieldError(field, `${fieldName.replace('_', ' ')} is required`);
            isValid = false;
        }
    });
    
    // Validate email
    const emailField = document.getElementById('email');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (emailField.value && !emailRegex.test(emailField.value)) {
        showFieldError(emailField, 'Please enter a valid email address');
        isValid = false;
    }
    
    // Validate salary
    const salaryField = document.getElementById('salary');
    if (salaryField.value && (isNaN(salaryField.value) || parseFloat(salaryField.value) <= 0)) {
        showFieldError(salaryField, 'Please enter a valid salary amount');
        isValid = false;
    }
    
    if (!isValid) {
        e.preventDefault();
    }
});

function showSalaryChangeModal(currentSalary, newSalary, difference) {
    document.getElementById('newSalaryValue').textContent = '₱' + newSalary.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('salaryDifference').textContent = '₱' + difference.toLocaleString('en-US', {minimumFractionDigits: 2});
    document.getElementById('changeLogModal').style.display = 'flex';
}

function submitWithApproval() {
    const reason = document.getElementById('changeReason').value.trim();
    if (!reason) {
        alert('Please provide a reason for the salary change.');
        return;
    }
    
    // Add hidden field for approval workflow
    const approvalField = document.createElement('input');
    approvalField.type = 'hidden';
    approvalField.name = 'requires_approval';
    approvalField.value = '1';
    
    const reasonField = document.createElement('input');
    reasonField.type = 'hidden';
    reasonField.name = 'change_reason';
    reasonField.value = reason;
    
    document.getElementById('employeeForm').appendChild(approvalField);
    document.getElementById('employeeForm').appendChild(reasonField);
    
    closeModal('changeLogModal');
    document.getElementById('employeeForm').submit();
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function showFieldError(field, message) {
    field.classList.add('error');
    const errorSpan = document.createElement('span');
    errorSpan.className = 'error-message';
    errorSpan.textContent = message;
    field.parentNode.appendChild(errorSpan);
}

// Track form changes for unsaved changes warning
let formChanged = false;
document.getElementById('employeeForm').addEventListener('input', function() {
    formChanged = true;
});

// Warn user about unsaved changes
window.addEventListener('beforeunload', function(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
    }
});

// Reset form changed flag on successful submit
document.getElementById('employeeForm').addEventListener('submit', function() {
    formChanged = false;
});

// Initialize form
document.addEventListener('DOMContentLoaded', function() {
    console.log('Employee edit form loaded');
});
</script>

<?php include '../../includes/footer.php'; ?>