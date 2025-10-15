<?php
/**
 * Employee Profile Edit
 *
 * This file allows employees to edit specific parts of their profile information.
 * Note that only certain fields are editable by employees, while other fields
 * can only be modified by HR or administrators.
 * 
 * @package HRIS
 * @subpackage Employee/Profile
 */

// Initialize the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and is an employee
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'employee') {
    // Redirect to login page
    header("Location: ../../login.php");
    exit;
}

// Set page title and active menu for header
$pageTitle = "Edit Profile";
$currentPage = "profile";

// Include required files using relative paths
require_once "includes/config.php"; 
require_once "includes/functions.php";
require_once "models/Employee.php";
require_once "helpers/validation.php";

// Initialize models
$employeeModel = new Employee();

// Get employee ID from session
$employeeId = $_SESSION['user_id'];

// Initialize variables for form processing
$success = false;
$errors = [];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $formData = [
        'mobile_number' => trim($_POST['mobile_number'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'present_address' => trim($_POST['present_address'] ?? ''),
        'permanent_address' => trim($_POST['permanent_address'] ?? ''),
        'emergency_contact_name' => trim($_POST['emergency_contact_name'] ?? ''),
        'emergency_contact_relation' => trim($_POST['emergency_contact_relation'] ?? ''),
        'emergency_contact_number' => trim($_POST['emergency_contact_number'] ?? ''),
        'emergency_contact_address' => trim($_POST['emergency_contact_address'] ?? '')
    ];
    
    // Handle profile photo upload if present
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $photoResult = processProfilePhoto($employeeId);
        if (isset($photoResult['error'])) {
            $errors[] = $photoResult['error'];
        } else {
            $formData['photo_path'] = $photoResult['path'];
        }
    }
    
    // Validate form data
    if (empty($formData['mobile_number'])) {
        $errors[] = "Mobile number is required";
    } elseif (!validatePhoneNumber($formData['mobile_number'])) {
        $errors[] = "Mobile number is not valid";
    }
    
    if (empty($formData['email'])) {
        $errors[] = "Email address is required";
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email address is not valid";
    }
    
    if (empty($formData['present_address'])) {
        $errors[] = "Present address is required";
    }
    
    if (empty($formData['permanent_address'])) {
        $errors[] = "Permanent address is required";
    }
    
    if (empty($formData['emergency_contact_name'])) {
        $errors[] = "Emergency contact name is required";
    }
    
    if (empty($formData['emergency_contact_number'])) {
        $errors[] = "Emergency contact number is required";
    } elseif (!validatePhoneNumber($formData['emergency_contact_number'])) {
        $errors[] = "Emergency contact number is not valid";
    }
    
    // If no errors, update employee information
    if (empty($errors)) {
        // Only update allowed fields that employees can modify
        $allowedFields = [
            'mobile_number', 
            'email', 
            'present_address', 
            'permanent_address', 
            'emergency_contact_name',
            'emergency_contact_relation',
            'emergency_contact_number',
            'emergency_contact_address'
        ];
        
        // Filter to include only allowed fields
        $updateData = array_intersect_key($formData, array_flip($allowedFields));
        
        // Add photo path if uploaded
        if (isset($formData['photo_path'])) {
            $updateData['photo_path'] = $formData['photo_path'];
        }
        
        // Update employee record
        $result = $employeeModel->updateEmployee($employeeId, $updateData);
        
        if ($result) {
            $success = true;
            
            // Log the update action
            logUserActivity($employeeId, 'profile_update', 'Employee updated their profile information');
            
            // Redirect to profile view after successful update
            header("Location: index.php?update=success");
            exit;
        } else {
            $errors[] = "Failed to update profile. Please try again.";
        }
    }
}

// Retrieve current employee information
$employee = $employeeModel->getEmployeeById($employeeId);
if (!$employee) {
    // Handle error - employee not found
    $errorMessage = "Employee record not found. Please contact HR.";
}

// Add CSS and JS files needed for this page
$pageCss = ['profile', 'forms'];
$pageJs = ['profile', 'form-validation'];

// Include header
include "includes/header.php";
?>
<div class="card form-card">
    <div class="card-header">
        <h3>Edit Profile</h3>
    </div>
    <div class="card-body">
        <form action="edit.php" method="post" enctype="multipart/form-data" class="needs-validation profile-form">
            <!-- Profile Photo Section -->
            <div class="form-section">
                <h3>Profile Photo</h3>
                <div class="profile-photo-upload">
                    <div class="current-photo">
                        <?php if (!empty($employee['photo_path'])): ?>
                            <img src="<?php echo $employee['photo_path']; ?>" alt="Current Profile Photo">
                        <?php else: ?>
                            <div class="photo-placeholder">
                                <i class="fas fa-user"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="photo-upload-controls">
                        <label for="profile_photo">Upload New Photo:</label>
                        <input type="file" id="profile_photo" name="profile_photo" accept="image/*">
                        <small class="form-text text-muted">
                            Accepted formats: JPG, PNG. Max size: 2MB
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information Section -->
            <div class="form-section">
                <h3>Contact Information</h3>
                <div class="form-group">
                    <label for="mobile_number">Mobile Number: *</label>
                    <input type="tel" id="mobile_number" name="mobile_number" value="<?php echo htmlspecialchars($employee['mobile_number']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address: *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="present_address">Present Address: *</label>
                    <textarea id="present_address" name="present_address" rows="3" required><?php echo htmlspecialchars($employee['present_address']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="permanent_address">Permanent Address: *</label>
                    <textarea id="permanent_address" name="permanent_address" rows="3" required><?php echo htmlspecialchars($employee['permanent_address']); ?></textarea>
                </div>
            </div>
            
            <!-- Emergency Contact Section -->
            <div class="form-section">
                <h3>Emergency Contact</h3>
                <div class="form-group">
                    <label for="emergency_contact_name">Contact Name: *</label>
                    <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="<?php echo htmlspecialchars($employee['emergency_contact_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="emergency_contact_relation">Relationship: *</label>
                    <input type="text" id="emergency_contact_relation" name="emergency_contact_relation" value="<?php echo htmlspecialchars($employee['emergency_contact_relation']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="emergency_contact_number">Contact Number: *</label>
                    <input type="tel" id="emergency_contact_number" name="emergency_contact_number" value="<?php echo htmlspecialchars($employee['emergency_contact_number']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="emergency_contact_address">Contact Address:</label>
                    <textarea id="emergency_contact_address" name="emergency_contact_address" rows="3"><?php echo htmlspecialchars($employee['emergency_contact_address']); ?></textarea>
                </div>
            </div>
            
            <!-- Non-editable Information Notice -->
            <div class="form-section readonly-notice">
                <div class="notice-box">
                    <i class="fas fa-info-circle"></i>
                    <p>Some personal information can only be updated by the HR department. Please contact HR if you need to update the following:</p>
                    <ul>
                        <li>Name</li>
                        <li>Date of Birth</li>
                        <li>Civil Status</li>
                        <li>Government IDs (SSS, TIN, PhilHealth, Pag-IBIG)</li>
                    </ul>
                </div>
            </div>
            
            <!-- Form Submission -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php
/**
 * Process profile photo upload
 *
 * @param int $employeeId Employee ID
 * @return array Result with path or error message
 */
function processProfilePhoto($employeeId) {
    $result = [];
    $uploadDir = '../../uploads/employees/photos/';
    
    // Create directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $fileExtension = pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
    $newFileName = 'employee_' . $employeeId . '_' . time() . '.' . $fileExtension;
    $targetFile = $uploadDir . $newFileName;
    
    // Check file size (max 2MB)
    if ($_FILES['profile_photo']['size'] > 2 * 1024 * 1024) {
        $result['error'] = "File size exceeds the 2MB limit";
        return $result;
    }
    
    // Check if image file is a valid image
    $check = getimagesize($_FILES['profile_photo']['tmp_name']);
    if ($check === false) {
        $result['error'] = "File is not a valid image";
        return $result;
    }
    
    // Check file extension
    if (!in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png'])) {
        $result['error'] = "Only JPG, JPEG, and PNG files are allowed";
        return $result;
    }
    
    // Upload file
    if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $targetFile)) {
        $result['path'] = 'uploads/employees/photos/' . $newFileName;
    } else {
        $result['error'] = "Failed to upload file";
    }
    
    return $result;
}

/**
 * Validate phone number format
 *
 * @param string $phoneNumber Phone number to validate
 * @return bool True if valid, false otherwise
 */
function validatePhoneNumber($phoneNumber) {
    // Simple validation - adjust pattern as needed for Philippine phone numbers
    return preg_match('/^[\d\+\s\(\)\-]{10,15}$/', $phoneNumber);
}

// Include footer
include "includes/footer.php";
?>