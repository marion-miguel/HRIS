<?php
/**
 * Time Correction Filing
 *
 * This file allows employees to file time correction requests for missing time-in or time-out
 * entries, with mandatory remarks and supporting documentation.
 * 
 * @package HRIS
 * @subpackage Employee/Attendance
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
$pageTitle = "Time Correction Request";
$currentPage = "attendance";

// Include required files using relative paths
require_once "includes/config.php";
require_once "includes/functions.php";
require_once "models/Employee.php";
require_once "models/Attendance.php";
require_once "models/TimeCorrection.php";
require_once "helpers/validation.php";
require_once "helpers/date-helper.php";

// Initialize models
$employeeModel = new Employee();
$attendanceModel = new Attendance();
$timeCorrectionModel = new TimeCorrection();

// Get employee ID from session
$employeeId = $_SESSION['user_id'];

// Get employee details
$employee = $employeeModel->getEmployeeById($employeeId);
if (!$employee) {
    $errorMessage = "Employee record not found. Please contact HR.";
}

// Initialize variables for form processing
$success = false;
$errors = [];
$formData = [
    'correction_date' => '',
    'correction_type' => '',
    'time_in' => '',
    'time_out' => '',
    'reason' => '',
    'remarks' => ''
];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $formData = [
        'correction_date' => trim($_POST['correction_date'] ?? ''),
        'correction_type' => trim($_POST['correction_type'] ?? ''),
        'time_in' => trim($_POST['time_in'] ?? ''),
        'time_out' => trim($_POST['time_out'] ?? ''),
        'reason' => trim($_POST['reason'] ?? ''),
        'remarks' => trim($_POST['remarks'] ?? '')
    ];
    
    // Validate form data
    if (empty($formData['correction_date'])) {
        $errors[] = "Date is required";
    } elseif (!validateDate($formData['correction_date'])) {
        $errors[] = "Date is not valid";
    } elseif (strtotime($formData['correction_date']) > time()) {
        $errors[] = "Future dates are not allowed";
    }
    
    if (empty($formData['correction_type'])) {
        $errors[] = "Correction type is required";
    } elseif (!in_array($formData['correction_type'], ['time_in', 'time_out', 'both'])) {
        $errors[] = "Invalid correction type";
    }
    
    // Validate time entries based on correction type
    if ($formData['correction_type'] === 'time_in' || $formData['correction_type'] === 'both') {
        if (empty($formData['time_in'])) {
            $errors[] = "Time In is required";
        } elseif (!validateTime($formData['time_in'])) {
            $errors[] = "Time In is not valid";
        }
    }
    
    if ($formData['correction_type'] === 'time_out' || $formData['correction_type'] === 'both') {
        if (empty($formData['time_out'])) {
            $errors[] = "Time Out is required";
        } elseif (!validateTime($formData['time_out'])) {
            $errors[] = "Time Out is not valid";
        }
    }
    
    // If both time in and time out are provided, ensure time out is after time in
    if ($formData['correction_type'] === 'both' && 
        !empty($formData['time_in']) && 
        !empty($formData['time_out']) && 
        strtotime($formData['time_out']) <= strtotime($formData['time_in'])) {
        $errors[] = "Time Out must be after Time In";
    }
    
    if (empty($formData['reason'])) {
        $errors[] = "Reason is required";
    } elseif (!in_array($formData['reason'], ['missed_record', 'system_error', 'official_business', 'forgot'])) {
        $errors[] = "Invalid reason";
    }
    
    if (empty($formData['remarks'])) {
        $errors[] = "Remarks are required";
    } elseif (strlen($formData['remarks']) < 10) {
        $errors[] = "Remarks must be at least 10 characters";
    }
    
    // Handle file upload if present
    $filePath = null;
    if (isset($_FILES['supporting_file']) && $_FILES['supporting_file']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = processFileUpload($employeeId, $formData['correction_date']);
        if (isset($uploadResult['error'])) {
            $errors[] = $uploadResult['error'];
        } else {
            $filePath = $uploadResult['path'];
        }
    }
    
    // Check if a correction request already exists for the same date and type
    if (empty($errors)) {
        $existingRequest = $timeCorrectionModel->checkExistingRequest(
            $employeeId, 
            $formData['correction_date'], 
            $formData['correction_type']
        );
        
        if ($existingRequest) {
            $errors[] = "A correction request already exists for this date and type";
        }
    }
    
    // If no errors, submit the correction request
    if (empty($errors)) {
        // Prepare request data
        $requestData = [
            'employee_id' => $employeeId,
            'correction_date' => $formData['correction_date'],
            'correction_type' => $formData['correction_type'],
            'time_in' => $formData['correction_type'] === 'time_in' || $formData['correction_type'] === 'both' ? $formData['time_in'] : null,
            'time_out' => $formData['correction_type'] === 'time_out' || $formData['correction_type'] === 'both' ? $formData['time_out'] : null,
            'reason' => $formData['reason'],
            'remarks' => $formData['remarks'],
            'supporting_file' => $filePath,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $result = $timeCorrectionModel->createCorrectionRequest($requestData);
        
        if ($result) {
            $success = true;
            
            // Log the request
            logUserActivity($employeeId, 'time_correction_request', 'Employee submitted a time correction request');
            
            // Reset form data after successful submission
            $formData = [
                'correction_date' => '',
                'correction_type' => '',
                'time_in' => '',
                'time_out' => '',
                'reason' => '',
                'remarks' => ''
            ];
        } else {
            $errors[] = "Failed to submit the correction request. Please try again.";
        }
    }
}

// Get pending and recent correction requests
$pendingRequests = $timeCorrectionModel->getEmployeeCorrectionRequests($employeeId, 'pending');
$recentRequests = $timeCorrectionModel->getEmployeeCorrectionRequests($employeeId, 'all', 5);

// Add CSS and JS files needed for this page
$pageCss = ['attendance', 'forms'];
$pageJs = ['correction-request', 'form-validation'];

// Include header
include "../includes/header.php";
?>

<div class="corrections-container">
    <div class="page-header">
        <h2>Time Correction Request</h2>
        <p class="instruction-text">Use this form to submit time correction requests for missing time-in or time-out records.</p>
        
        <div class="action-buttons">
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Attendance
            </a>
        </div>
    </div>
    
    <?php if (isset($errorMessage)): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $errorMessage; ?>
        </div>
    <?php else: ?>
        <!-- Pending Requests Alert -->
        <?php if (!empty($pendingRequests)): ?>
            <div class="alert alert-info pending-requests">
                <i class="fas fa-info-circle"></i>
                <div class="alert-content">
                    <strong>You have <?php echo count($pendingRequests); ?> pending time correction request(s).</strong>
                    <p>Your line manager will review your requests. You will be notified once they are processed.</p>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Success Message -->
        <?php if ($success): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <div class="success-content">
                    <strong>Time correction request submitted successfully!</strong>
                    <p>Your request has been submitted and will be reviewed by your line manager.</p>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Error Messages -->
        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <!-- Time Correction Request Form -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-edit"></i> Submit Time Correction Request</h3>
            </div>
            <div class="card-body">
                <form action="corrections.php" method="post" enctype="multipart/form-data" class="correction-form" id="correctionForm">
                    <div class="form-section">
                        <div class="form-group">
                            <label for="correction_date">Date for Correction: *</label>
                            <input type="date" id="correction_date" name="correction_date" 
                                value="<?php echo htmlspecialchars($formData['correction_date']); ?>" 
                                max="<?php echo date('Y-m-d'); ?>" required>
                            <small class="form-text text-muted">Select the date for which you need a time correction</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="correction_type">Correction Type: *</label>
                            <select id="correction_type" name="correction_type" required>
                                <option value="" <?php echo empty($formData['correction_type']) ? 'selected' : ''; ?>>-- Select Type --</option>
                                <option value="time_in" <?php echo $formData['correction_type'] === 'time_in' ? 'selected' : ''; ?>>Time In Only</option>
                                <option value="time_out" <?php echo $formData['correction_type'] === 'time_out' ? 'selected' : ''; ?>>Time Out Only</option>
                                <option value="both" <?php echo $formData['correction_type'] === 'both' ? 'selected' : ''; ?>>Both Time In and Out</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-section time-section" id="timeInSection" style="display: <?php echo in_array($formData['correction_type'], ['time_in', 'both']) ? 'block' : 'none'; ?>">
                        <div class="form-group">
                            <label for="time_in">Time In: *</label>
                            <input type="time" id="time_in" name="time_in" 
                                value="<?php echo htmlspecialchars($formData['time_in']); ?>">
                        </div>
                    </div>
                    
                    <div class="form-section time-section" id="timeOutSection" style="display: <?php echo in_array($formData['correction_type'], ['time_out', 'both']) ? 'block' : 'none'; ?>">
                        <div class="form-group">
                            <label for="time_out">Time Out: *</label>
                            <input type="time" id="time_out" name="time_out" 
                                value="<?php echo htmlspecialchars($formData['time_out']); ?>">
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <div class="form-group">
                            <label for="reason">Reason: *</label>
                            <select id="reason" name="reason" required>
                                <option value="" <?php echo empty($formData['reason']) ? 'selected' : ''; ?>>-- Select Reason --</option>
                                <option value="missed_record" <?php echo $formData['reason'] === 'missed_record' ? 'selected' : ''; ?>>Missed Record</option>
                                <option value="system_error" <?php echo $formData['reason'] === 'system_error' ? 'selected' : ''; ?>>System Error</option>
                                <option value="official_business" <?php echo $formData['reason'] === 'official_business' ? 'selected' : ''; ?>>Official Business</option>
                                <option value="forgot" <?php echo $formData['reason'] === 'forgot' ? 'selected' : ''; ?>>Forgot to Log Time</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="remarks">Detailed Explanation: *</label>
                            <textarea id="remarks" name="remarks" rows="4" required 
                                minlength="10" placeholder="Please provide a detailed explanation for this correction request..."><?php echo htmlspecialchars($formData['remarks']); ?></textarea>
                            <small class="form-text text-muted">Minimum 10 characters. Provide specific details about the circumstances.</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="supporting_file">Supporting Document:</label>
                            <input type="file" id="supporting_file" name="supporting_file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                            <small class="form-text text-muted">
                                Upload a supporting document if available (e.g., email, screenshot, memo). Max size: 2MB.
                                Accepted formats: PDF, JPG, PNG, DOC, DOCX.
                            </small>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Submit Request
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Recent Requests Table -->
        <div class="card mt-4">
            <div class="card-header">
                <h3><i class="fas fa-history"></i> Recent Requests</h3>
            </div>
            <div class="card-body">
                <?php if (empty($recentRequests)): ?>
                    <div class="no-data">
                        <i class="fas fa-info-circle"></i>
                        <p>You have no recent time correction requests.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Time</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentRequests as $request): ?>
                                    <tr class="status-<?php echo $request['status']; ?>">
                                        <td><?php echo formatDate($request['correction_date']); ?></td>
                                        <td>
                                            <?php 
                                            if ($request['correction_type'] === 'time_in') {
                                                echo 'Time In';
                                            } elseif ($request['correction_type'] === 'time_out') {
                                                echo 'Time Out';
                                            } else {
                                                echo 'Time In & Out';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            if ($request['correction_type'] === 'time_in' || $request['correction_type'] === 'both') {
                                                echo 'In: ' . formatTime($request['time_in']) . '<br>';
                                            }
                                            if ($request['correction_type'] === 'time_out' || $request['correction_type'] === 'both') {
                                                echo 'Out: ' . formatTime($request['time_out']);
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo formatReason($request['reason']); ?></td>
                                        <td>
                                            <span class="status-badge <?php echo $request['status']; ?>">
                                                <?php echo ucfirst($request['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo formatDateTime($request['created_at']); ?></td>
                                        <td>
                                            <?php if ($request['status'] !== 'pending'): ?>
                                                <button type="button" class="btn btn-sm btn-info view-remarks" 
                                                    data-remarks="<?php echo htmlspecialchars($request['approval_remarks']); ?>"
                                                    data-toggle="tooltip" title="View Remarks">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            <?php else: ?>
                                                <span class="pending-text">Awaiting review</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="view-all">
                        <a href="correction-history.php" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-list"></i> View All Requests
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Information Section -->
        <div class="info-section mt-4">
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-info-circle"></i> Important Information</h3>
                </div>
                <div class="card-body">
                    <ul class="info-list">
                        <li>Time correction requests must be submitted within 3 days of the incident.</li>
                        <li>Provide a detailed explanation in the remarks field to help your manager understand the circumstances.</li>
                        <li>Supporting documentation is recommended for official business or system error reasons.</li>
                        <li>Repeated time correction requests may require additional validation.</li>
                        <li>Your line manager will review your request and may approve, reject, or ask for more information.</li>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Remarks Modal -->
    <div class="modal" id="remarksModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Manager Remarks</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p id="remarksContent"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Show/hide time input fields based on correction type
    document.addEventListener('DOMContentLoaded', function() {
        const correctionType = document.getElementById('correction_type');
        const timeInSection = document.getElementById('timeInSection');
        const timeOutSection = document.getElementById('timeOutSection');
        const timeInInput = document.getElementById('time_in');
        const timeOutInput = document.getElementById('time_out');
        
        correctionType.addEventListener('change', function() {
            // Hide both sections initially
            timeInSection.style.display = 'none';
            timeOutSection.style.display = 'none';
            
            // Remove required attribute initially
            timeInInput.removeAttribute('required');
            timeOutInput.removeAttribute('required');
            
            // Show appropriate sections based on selection
            if (this.value === 'time_in' || this.value === 'both') {
                timeInSection.style.display = 'block';
                timeInInput.setAttribute('required', 'required');
            }
            
            if (this.value === 'time_out' || this.value === 'both') {
                timeOutSection.style.display = 'block';
                timeOutInput.setAttribute('required', 'required');
            }
        });
        
        // View remarks modal
        const viewRemarksButtons = document.querySelectorAll('.view-remarks');
        const remarksContent = document.getElementById('remarksContent');
        const remarksModal = document.getElementById('remarksModal');
        
        viewRemarksButtons.forEach(button => {
            button.addEventListener('click', function() {
                const remarks = this.getAttribute('data-remarks');
                remarksContent.textContent = remarks || 'No remarks provided.';
                
                // Show modal using jQuery
                $(remarksModal).modal('show');
            });
        });
    });
</script>

<?php
/**
 * Process file upload for supporting documentation
 *
 * @param int $employeeId Employee ID
 * @param string $correctionDate Date of the correction request
 * @return array Result with path or error message
 */
function processFileUpload($employeeId, $correctionDate) {
    $result = [];
    $uploadDir = '../../uploads/corrections/';
    
    // Create directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $fileExtension = strtolower(pathinfo($_FILES['supporting_file']['name'], PATHINFO_EXTENSION));
    $newFileName = 'correction_' . $employeeId . '_' . str_replace('-', '', $correctionDate) . '_' . time() . '.' . $fileExtension;
    $targetFile = $uploadDir . $newFileName;
    
    // Check file size (max 2MB)
    if ($_FILES['supporting_file']['size'] > 2 * 1024 * 1024) {
        $result['error'] = "File size exceeds the 2MB limit";
        return $result;
    }
    
    // Check file extension
    $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
    if (!in_array($fileExtension, $allowedExtensions)) {
        $result['error'] = "Only PDF, JPG, PNG, DOC, and DOCX files are allowed";
        return $result;
    }
    
    // Upload file
    if (move_uploaded_file($_FILES['supporting_file']['tmp_name'], $targetFile)) {
        $result['path'] = 'uploads/corrections/' . $newFileName;
    } else {
        $result['error'] = "Failed to upload file";
    }
    
    return $result;
}

/**
 * Validate date format
 *
 * @param string $date Date in Y-m-d format
 * @return bool True if valid, false otherwise
 */
function validateDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

/**
 * Validate time format
 *
 * @param string $time Time in H:i format
 * @return bool True if valid, false otherwise
 */
function validateTime($time) {
    $d = DateTime::createFromFormat('H:i', $time);
    return $d && $d->format('H:i') === $time;
}

/**
 * Format date for display
 *
 * @param string $date Date in Y-m-d format
 * @return string Formatted date in Month day, Year format
 */
function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

/**
 * Format time for display
 *
 * @param string $time Time in H:i:s format
 * @return string Formatted time in h:i A format
 */
function formatTime($time) {
    return date('h:i A', strtotime($time));
}

/**
 * Format date and time for display
 *
 * @param string $datetime Datetime in Y-m-d H:i:s format
 * @return string Formatted datetime in Month day, Year h:i A format
 */
function formatDateTime($datetime) {
    return date('M j, Y h:i A', strtotime($datetime));
}

/**
 * Format reason code for display
 *
 * @param string $reason Reason code
 * @return string Human-readable reason
 */
function formatReason($reason) {
    $reasons = [
        'missed_record' => 'Missed Record',
        'system_error' => 'System Error',
        'official_business' => 'Official Business',
        'forgot' => 'Forgot to Log'
    ];
    
    return isset($reasons[$reason]) ? $reasons[$reason] : ucfirst($reason);
}

// Include footer
include "../includes/footer.php";
?>