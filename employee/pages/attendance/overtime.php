<?php
/**
 * Overtime Filing
 *
 * This file allows employees to file overtime requests with required details
 * such as date, planned hours, and justification.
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
$pageTitle = "Overtime Request";
$currentPage = "attendance";

// Include required files using relative paths
require_once "includes/config.php";
require_once "includes/functions.php";
require_once "models/Employee.php";
require_once "models/Overtime.php";
require_once "helpers/validation.php";
require_once "helpers/date-helper.php";

// Initialize models
$employeeModel = new Employee();
$overtimeModel = new Overtime();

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
    'overtime_date' => '',
    'start_time' => '',
    'end_time' => '',
    'planned_hours' => '',
    'justification' => '',
    'tasks' => ''
];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $formData = [
        'overtime_date' => trim($_POST['overtime_date'] ?? ''),
        'start_time' => trim($_POST['start_time'] ?? ''),
        'end_time' => trim($_POST['end_time'] ?? ''),
        'planned_hours' => trim($_POST['planned_hours'] ?? ''),
        'justification' => trim($_POST['justification'] ?? ''),
        'tasks' => trim($_POST['tasks'] ?? '')
    ];
    
    // Validate form data
    if (empty($formData['overtime_date'])) {
        $errors[] = "Date is required";
    } elseif (!validateDate($formData['overtime_date'])) {
        $errors[] = "Date is not valid";
    }
    
    // Only allow overtime filings for current or future dates, or within the last 3 days
    $overtimeDate = strtotime($formData['overtime_date']);
    $today = strtotime(date('Y-m-d'));
    $threeDaysAgo = strtotime('-3 days', $today);
    
    if ($overtimeDate < $threeDaysAgo) {
        $errors[] = "Overtime can only be filed for current, future dates, or within the last 3 days";
    }
    
    if (empty($formData['start_time'])) {
        $errors[] = "Start time is required";
    } elseif (!validateTime($formData['start_time'])) {
        $errors[] = "Start time is not valid";
    }
    
    if (empty($formData['end_time'])) {
        $errors[] = "End time is required";
    } elseif (!validateTime($formData['end_time'])) {
        $errors[] = "End time is not valid";
    }
    
    // Ensure end time is after start time
    if (!empty($formData['start_time']) && !empty($formData['end_time'])) {
        $startTime = strtotime($formData['start_time']);
        $endTime = strtotime($formData['end_time']);
        
        if ($endTime <= $startTime) {
            $errors[] = "End time must be after start time";
        }
        
        // Calculate planned hours
        $plannedHours = round(($endTime - $startTime) / 3600, 2);
        
        // Verify that calculated hours match planned hours input
        if (!empty($formData['planned_hours']) && abs($plannedHours - floatval($formData['planned_hours'])) > 0.01) {
            $errors[] = "Planned hours do not match the time range provided";
        } else {
            // Set calculated hours if not provided
            $formData['planned_hours'] = $plannedHours;
        }
    }
    
    if (empty($formData['justification'])) {
        $errors[] = "Justification is required";
    } elseif (strlen($formData['justification']) < 10) {
        $errors[] = "Justification must be at least 10 characters";
    }
    
    if (empty($formData['tasks'])) {
        $errors[] = "Tasks to be completed are required";
    } elseif (strlen($formData['tasks']) < 10) {
        $errors[] = "Tasks description must be at least 10 characters";
    }
    
    // Check if an overtime request already exists for the same date
    if (empty($errors)) {
        $existingRequest = $overtimeModel->checkExistingRequest(
            $employeeId,
            $formData['overtime_date']
        );
        
        if ($existingRequest) {
            $errors[] = "An overtime request already exists for this date";
        }
    }
    
    // If no errors, submit the overtime request
    if (empty($errors)) {
        // Prepare request data
        $requestData = [
            'employee_id' => $employeeId,
            'overtime_date' => $formData['overtime_date'],
            'start_time' => $formData['start_time'],
            'end_time' => $formData['end_time'],
            'planned_hours' => $formData['planned_hours'],
            'justification' => $formData['justification'],
            'tasks' => $formData['tasks'],
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $result = $overtimeModel->createOvertimeRequest($requestData);
        
        if ($result) {
            $success = true;
            
            // Log the request
            logUserActivity($employeeId, 'overtime_request', 'Employee submitted an overtime request');
            
            // Reset form data after successful submission
            $formData = [
                'overtime_date' => '',
                'start_time' => '',
                'end_time' => '',
                'planned_hours' => '',
                'justification' => '',
                'tasks' => ''
            ];
        } else {
            $errors[] = "Failed to submit the overtime request. Please try again.";
        }
    }
}

// Get pending and recent overtime requests
$pendingRequests = $overtimeModel->getEmployeeOvertimeRequests($employeeId, 'pending');
$recentRequests = $overtimeModel->getEmployeeOvertimeRequests($employeeId, 'all', 5);

// Get month to date overtime hours
$currentMonth = date('m');
$currentYear = date('Y');
$mtdOvertimeHours = $overtimeModel->getMonthlyApprovedOvertimeHours($employeeId, $currentMonth, $currentYear);

// Add CSS and JS files needed for this page
$pageCss = ['attendance', 'forms'];
$pageJs = ['overtime-request', 'form-validation'];

// Include header
include "../includes/header.php";
?>

<div class="overtime-container">
    <div class="page-header">
        <h2>Overtime Request</h2>
        <p class="instruction-text">Use this form to request approval for planned overtime work.</p>
        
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
        <!-- Overtime Summary -->
        <div class="overtime-summary">
            <div class="summary-card">
                <div class="card-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="card-content">
                    <div class="card-value"><?php echo number_format($mtdOvertimeHours, 2); ?></div>
                    <div class="card-label">Hours This Month</div>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="card-icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="card-content">
                    <div class="card-value"><?php echo count($pendingRequests); ?></div>
                    <div class="card-label">Pending Requests</div>
                </div>
            </div>
        </div>
        
        <!-- Pending Requests Alert -->
        <?php if (!empty($pendingRequests)): ?>
            <div class="alert alert-info pending-requests">
                <i class="fas fa-info-circle"></i>
                <div class="alert-content">
                    <strong>You have <?php echo count($pendingRequests); ?> pending overtime request(s).</strong>
                    <p>Your line manager will review your requests. You will be notified once they are processed.</p>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Success Message -->
        <?php if ($success): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <div class="success-content">
                    <strong>Overtime request submitted successfully!</strong>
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
        
        <!-- Overtime Request Form -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-business-time"></i> Submit Overtime Request</h3>
            </div>
            <div class="card-body">
                <form action="overtime.php" method="post" class="overtime-form" id="overtimeForm">
                    <div class="form-section">
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="overtime_date">Overtime Date: *</label>
                                <input type="date" id="overtime_date" name="overtime_date" 
                                    value="<?php echo htmlspecialchars($formData['overtime_date']); ?>" 
                                    min="<?php echo date('Y-m-d', $threeDaysAgo); ?>" required>
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label for="start_time">Start Time: *</label>
                                <input type="time" id="start_time" name="start_time" 
                                    value="<?php echo htmlspecialchars($formData['start_time']); ?>" required>
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label for="end_time">End Time: *</label>
                                <input type="time" id="end_time" name="end_time" 
                                    value="<?php echo htmlspecialchars($formData['end_time']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="planned_hours">Planned Hours:</label>
                            <input type="number" id="planned_hours" name="planned_hours" 
                                value="<?php echo htmlspecialchars($formData['planned_hours']); ?>" 
                                step="0.01" min="0.5" max="8" readonly>
                            <small class="form-text text-muted">This field is automatically calculated based on start and end times</small>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <div class="form-group">
                            <label for="justification">Justification: *</label>
                            <textarea id="justification" name="justification" rows="3" required 
                                minlength="10" placeholder="Please provide a detailed justification for the overtime request..."><?php echo htmlspecialchars($formData['justification']); ?></textarea>
                            <small class="form-text text-muted">Explain why overtime is necessary (e.g., urgent deadlines, special project requirements)</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="tasks">Tasks to be Completed: *</label>
                            <textarea id="tasks" name="tasks" rows="3" required 
                                minlength="10" placeholder="List the specific tasks you will complete during overtime..."><?php echo htmlspecialchars($formData['tasks']); ?></textarea>
                            <small class="form-text text-muted">Be specific about what work will be done during overtime hours</small>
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
                        <p>You have no recent overtime requests.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Time Range</th>
                                    <th>Hours</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentRequests as $request): ?>
                                    <tr class="status-<?php echo $request['status']; ?>">
                                        <td><?php echo formatDate($request['overtime_date']); ?></td>
                                        <td><?php echo formatTime($request['start_time']) . ' - ' . formatTime($request['end_time']); ?></td>
                                        <td><?php echo number_format($request['planned_hours'], 2); ?></td>
                                        <td>
                                            <span class="status-badge <?php echo $request['status']; ?>">
                                                <?php echo ucfirst($request['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo formatDateTime($request['created_at']); ?></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-info view-details" 
                                                data-id="<?php echo $request['id']; ?>"
                                                data-toggle="tooltip" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="view-all">
                        <a href="overtime-history.php" class="btn btn-outline-primary btn-sm">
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
                    <h3><i class="fas fa-info-circle"></i> Overtime Policy</h3>
                </div>
                <div class="card-body">
                    <ul class="info-list">
                        <li>Overtime requests must be submitted and approved before working extra hours.</li>
                        <li>Overtime is approved based on business needs and budget considerations.</li>
                        <li>Overtime hours are compensated at 1.25x regular rate for weekdays and 1.5x for weekends/holidays.</li>
                        <li>A detailed justification and specific tasks must be provided for all overtime requests.</li>
                        <li>After working approved overtime, the actual hours will be validated against your time records.</li>
                        <li>Overtime should be limited to a maximum of 8 hours per week unless specifically approved by management.</li>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Details Modal -->
    <div class="modal" id="detailsModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Overtime Request Details</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div id="overtime-details-content">
                        <div class="details-loading">
                            <i class="fas fa-spinner fa-spin"></i> Loading details...
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Calculate planned hours when start or end time changes
        const startTimeInput = document.getElementById('start_time');
        const endTimeInput = document.getElementById('end_time');
        const plannedHoursInput = document.getElementById('planned_hours');
        
        function calculatePlannedHours() {
            if (startTimeInput.value && endTimeInput.value) {
                const startTime = new Date(`2000-01-01T${startTimeInput.value}:00`);
                const endTime = new Date(`2000-01-01T${endTimeInput.value}:00`);
                
                // Handle case where end time is on the next day
                if (endTime < startTime) {
                    endTime.setDate(endTime.getDate() + 1);
                }
                
                const diffHours = (endTime - startTime) / (1000 * 60 * 60);
                plannedHoursInput.value = diffHours.toFixed(2);
            }
        }
        
        startTimeInput.addEventListener('change', calculatePlannedHours);
        endTimeInput.addEventListener('change', calculatePlannedHours);
        
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // View details modal
        const viewDetailsButtons = document.querySelectorAll('.view-details');
        const detailsContent = document.getElementById('overtime-details-content');
        const detailsModal = document.getElementById('detailsModal');
        
        viewDetailsButtons.forEach(button => {
            button.addEventListener('click', function() {
                const requestId = this.getAttribute('data-id');
                
                // Show loading spinner
                detailsContent.innerHTML = '<div class="details-loading"><i class="fas fa-spinner fa-spin"></i> Loading details...</div>';
                
                // Show modal using jQuery
                $(detailsModal).modal('show');
                
                // Fetch overtime request details using AJAX
                fetch(`get-overtime-details.php?id=${requestId}`)
                    .then(response => response.text())
                    .then(data => {
                        detailsContent.innerHTML = data;
                    })
                    .catch(error => {
                        detailsContent.innerHTML = `<div class="error-message"><i class="fas fa-exclamation-circle"></i> Failed to load details: ${error.message}</div>`;
                    });
            });
        });
    });
</script>

<?php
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

// Include footer
include "../includes/footer.php";
?>