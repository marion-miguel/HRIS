<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}
/**
 * Salary Review
 * 
 * Manages the salary increase process based on performance appraisal results
 * Includes approval workflow and threshold-based escalation
 * 
 * @package HRIS
 * @subpackage Performance
 */

// Set page title and current menu item
$pageTitle = "Salary Review";
$currentPage = "performance";

// Include required files
require_once "includes/config.php";
require_once "includes/auth.php";
require_once "includes/functions.php";

// Only admin and HR personnel can access this page
if (!hasPermission('view_performance')) {
    header("Location: " . BASE_URL . "access-denied.php");
    exit();
}

// Load CSS and JS files for this page
$pageCss = ['forms', 'tables', 'performance'];
$pageJs = ['performance', 'forms', 'modal'];

// Get the review ID from the query string
$reviewId = isset($_GET['id']) ? $_GET['id'] : '';
$appraisalId = isset($_GET['appraisal_id']) ? $_GET['appraisal_id'] : '';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'submit_review':
                // In a real app, this would save to the database
                $successMessage = "Salary review submitted successfully.";
                break;
            case 'approve_review':
                // In a real app, this would update the review status in the database
                $successMessage = "Salary increase approved successfully.";
                break;
            case 'escalate_review':
                // In a real app, this would update the review status and record escalation
                $successMessage = "Salary review escalated to higher management.";
                break;
            case 'reject_review':
                // In a real app, this would update the review status to rejected
                $successMessage = "Salary increase request rejected.";
                break;
        }
    }
}

// Include header
include "includes/header.php";

// Sample data - in a real app, this would come from your database
$reviews = [
    [
        'id' => 1,
        'employee_id' => '200001',
        'employee_name' => 'Juan Cruz',
        'position' => 'Sales Representative',
        'department' => 'Sales',
        'location' => 'AMC NE',
        'current_salary' => 25000,
        'hire_date' => '2023-04-15',
        'last_increase_date' => '2024-04-15',
        'last_increase_percent' => 5,
        'performance_rating' => 4.2,
        'suggested_increase' => 8,
        'manager_adjustment' => 10,
        'status' => 'pending',
        'submitted_by' => 'Sophia Lopez',
        'submitted_date' => '2025-09-29',
        'reason' => 'Exceptional performance, consistently exceeding sales targets by 15%',
        'threshold_exceeded' => true
    ],
    [
        'id' => 2,
        'employee_id' => '200042',
        'employee_name' => 'Maria Santos',
        'position' => 'Marketing Coordinator',
        'department' => 'Marketing',
        'location' => 'CAO',
        'current_salary' => 30000,
        'hire_date' => '2022-08-10',
        'last_increase_date' => '2024-08-10',
        'last_increase_percent' => 4,
        'performance_rating' => 4.0,
        'suggested_increase' => 6,
        'manager_adjustment' => 6,
        'status' => 'approved',
        'submitted_by' => 'Ramon Tan',
        'submitted_date' => '2025-09-20',
        'approval_date' => '2025-09-22',
        'approved_by' => 'Ramon Tan',
        'reason' => 'Good performance, successfully launched three marketing campaigns',
        'threshold_exceeded' => false
    ],
    [
        'id' => 3,
        'employee_id' => '800015',
        'employee_name' => 'Carlos Reyes',
        'position' => 'Finance Analyst',
        'department' => 'Finance',
        'location' => 'CAO',
        'current_salary' => 35000,
        'hire_date' => '2021-12-05',
        'last_increase_date' => '2024-12-05',
        'last_increase_percent' => 5,
        'performance_rating' => 4.5,
        'suggested_increase' => 7,
        'manager_adjustment' => 9,
        'status' => 'escalated',
        'submitted_by' => 'Maya Garcia',
        'submitted_date' => '2025-09-25',
        'escalated_to' => 'Howell',
        'escalation_date' => '2025-09-26',
        'reason' => 'Outstanding financial analysis that helped reduce operational costs by 8%',
        'threshold_exceeded' => true
    ],
    [
        'id' => 4,
        'employee_id' => '200105',
        'employee_name' => 'Ana Lim',
        'position' => 'Operations Supervisor',
        'department' => 'Operations',
        'location' => 'AMC NE',
        'current_salary' => 40000,
        'hire_date' => '2020-09-01',
        'last_increase_date' => '2024-09-01',
        'last_increase_percent' => 6,
        'performance_rating' => 3.8,
        'suggested_increase' => 5,
        'manager_adjustment' => 4,
        'status' => 'rejected',
        'submitted_by' => 'Rodrigo Santos',
        'submitted_date' => '2025-09-24',
        'rejection_date' => '2025-09-27',
        'rejected_by' => 'Rodrigo Santos',
        'reason' => 'Solid performance but not meeting the exceptional criteria for a higher increase',
        'threshold_exceeded' => false
    ],
    [
        'id' => 5,
        'employee_id' => '200078',
        'employee_name' => 'Miguel Tan',
        'position' => 'IT Support',
        'department' => 'IT',
        'location' => 'CAO',
        'current_salary' => 28000,
        'hire_date' => '2023-01-15',
        'last_increase_date' => '2024-01-15',
        'last_increase_percent' => 4,
        'performance_rating' => 4.5,
        'suggested_increase' => 7,
        'manager_adjustment' => 7,
        'status' => 'pending',
        'submitted_by' => 'David Chen',
        'submitted_date' => '2025-09-28',
        'reason' => 'Excellent technical support and proactive system improvements',
        'threshold_exceeded' => false
    ]
];

// Get status filter from query string
$statusFilter = isset($_GET['status']) ? $_GET['status'] : 'all';
$validStatuses = ['all', 'pending', 'approved', 'escalated', 'rejected'];
if (!in_array($statusFilter, $validStatuses)) {
    $statusFilter = 'all';
}

// Filter reviews based on status
if ($statusFilter !== 'all') {
    $reviews = array_filter($reviews, function($review) use ($statusFilter) {
        return $review['status'] === $statusFilter;
    });
}

// Get review details if ID is provided
$reviewDetails = null;
if ($reviewId) {
    foreach ($reviews as $review) {
        if ($review['id'] == $reviewId) {
            $reviewDetails = $review;
            break;
        }
    }
}

// If an appraisal ID is provided, get the employee details
// In a real app, this would retrieve the appraisal data from the database
$employeeFromAppraisal = null;
if ($appraisalId && $action === 'new') {
    // Sample data - in a real app, you would fetch this based on the appraisal ID
    $employeeFromAppraisal = [
        'employee_id' => '200001',
        'employee_name' => 'Juan Cruz',
        'position' => 'Sales Representative',
        'department' => 'Sales',
        'location' => 'AMC NE',
        'current_salary' => 25000,
        'hire_date' => '2023-04-15',
        'last_increase_date' => '2024-04-15',
        'last_increase_percent' => 5,
        'performance_rating' => 4.2
    ];
}

// Get departments for the filter
$departments = ['Sales', 'Marketing', 'Finance', 'Operations', 'IT', 'Admin', 'Logistics'];

// Sample increase thresholds
$increaseThresholds = [
    'rank_and_file' => 8, // Line Manager can approve up to 8% for rank and file
    'supervisor' => 6, // Line Manager can approve up to 6% for supervisors
    'manager' => 0 // All manager increases need higher approval
];

// Calculate increase impact - in real app, this would be more sophisticated
function calculateImpact($currentSalary, $increasePercent) {
    $monthlyIncrease = $currentSalary * ($increasePercent / 100);
    $annualIncrease = $monthlyIncrease * 13; // Including 13th month
    
    return [
        'monthly' => $monthlyIncrease,
        'annual' => $annualIncrease
    ];
}

// Helper function to get the threshold for a position
function getThreshold($position) {
    global $increaseThresholds;
    
    if (strpos(strtolower($position), 'manager') !== false) {
        return $increaseThresholds['manager'];
    } elseif (strpos(strtolower($position), 'supervisor') !== false) {
        return $increaseThresholds['supervisor'];
    } else {
        return $increaseThresholds['rank_and_file'];
    }
}

// Helper function to determine if an increase exceeds the threshold
function exceedsThreshold($position, $increasePercent) {
    $threshold = getThreshold($position);
    return $increasePercent > $threshold;
}

// Helper function to get position level
function getPositionLevel($position) {
    if (strpos(strtolower($position), 'manager') !== false) {
        return 'Manager';
    } elseif (strpos(strtolower($position), 'supervisor') !== false) {
        return 'Supervisor';
    } else {
        return 'Rank and File';
    }
}

// Helper function to get suggested increase based on performance rating
function getSuggestedIncrease($rating) {
    if ($rating >= 4.5) {
        return 7; // Excellent
    } elseif ($rating >= 4.0) {
        return 6; // Very Good
    } elseif ($rating >= 3.5) {
        return 5; // Good
    } elseif ($rating >= 3.0) {
        return 4; // Average
    } else {
        return 2; // Needs Improvement
    }
}
?>

<div class="page-content">
    <!-- Page header -->
    <div class="page-header">
        <h1><i class="fa fa-dollar-sign"></i> Salary Review</h1>
        <div class="header-actions">
            <?php if ($action === 'list'): ?>
                <a href="<?php echo BASE_URL; ?>pages/performance/salary-review.php?action=new" class="btn btn-primary">
                    <i class="fa fa-plus"></i> New Salary Review
                </a>
            <?php else: ?>
                <button class="btn btn-secondary" onclick="location.href='<?php echo BASE_URL; ?>pages/performance/salary-review.php'">
                    <i class="fa fa-arrow-left"></i> Back to List
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($successMessage)): ?>
        <div class="alert alert-success">
            <?php echo $successMessage; ?>
        </div>
    <?php endif; ?>
    
    <?php if ($action === 'list'): ?>
        <!-- Filter options -->
        <div class="filter-bar">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="status-filter">Status</label>
                        <select id="status-filter" class="form-select" onchange="filterReviews(this.value)">
                            <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All Reviews</option>
                            <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo $statusFilter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="escalated" <?php echo $statusFilter === 'escalated' ? 'selected' : ''; ?>>Escalated</option>
                            <option value="rejected" <?php echo $statusFilter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="department-filter">Department</label>
                        <select id="department-filter" class="form-select">
                            <option value="all">All Departments</option>
                            <?php foreach ($departments as $department): ?>
                                <option value="<?php echo strtolower($department); ?>"><?php echo $department; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="location-filter">Location</label>
                        <select id="location-filter" class="form-select">
                            <option value="all">All Locations</option>
                            <option value="cao">CAO</option>
                            <option value="amc_ne">AMC NE</option>
                            <!-- More locations would be listed here -->
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="search">Search</label>
                        <input type="text" id="search" class="form-control" placeholder="Search by name or ID...">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Salary Reviews table -->
        <div class="panel">
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Current Salary</th>
                                <th>Rating</th>
                                <th>Increase</th>
                                <th>Submitted By</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($reviews) > 0): ?>
                                <?php foreach ($reviews as $review): ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($review['employee_name']); ?>
                                            <div class="text-muted small"><?php echo htmlspecialchars($review['employee_id']); ?></div>
                                        </td>
                                        <td><?php echo htmlspecialchars($review['position']); ?></td>
                                        <td><?php echo htmlspecialchars($review['department']); ?></td>
                                        <td>₱<?php echo number_format($review['current_salary'], 2); ?></td>
                                        <td>
                                            <?php echo $review['performance_rating']; ?>
                                            <div class="star-rating" data-rating="<?php echo $review['performance_rating']; ?>"></div>
                                        </td>
                                        <td>
                                            <?php echo $review['manager_adjustment']; ?>%
                                            <?php if ($review['threshold_exceeded']): ?>
                                                <span class="badge bg-warning ms-1" title="Exceeds approval threshold">!</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($review['submitted_by']); ?>
                                            <div class="text-muted small"><?php echo date('M d, Y', strtotime($review['submitted_date'])); ?></div>
                                        </td>
                                        <td>
                                            <?php
                                                switch($review['status']) {
                                                    case 'pending':
                                                        echo '<span class="badge bg-warning">Pending</span>';
                                                        break;
                                                    case 'approved':
                                                        echo '<span class="badge bg-success">Approved</span>';
                                                        break;
                                                    case 'escalated':
                                                        echo '<span class="badge bg-info">Escalated</span>';
                                                        break;
                                                    case 'rejected':
                                                        echo '<span class="badge bg-danger">Rejected</span>';
                                                        break;
                                                    default:
                                                        echo '<span class="badge bg-secondary">Unknown</span>';
                                                }
                                            ?>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="<?php echo BASE_URL; ?>pages/performance/salary-review.php?action=view&id=<?php echo $review['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <?php if ($review['status'] === 'pending'): ?>
                                                    <a href="<?php echo BASE_URL; ?>pages/performance/salary-review.php?action=edit&id=<?php echo $review['id']; ?>" class="btn btn-sm btn-outline-secondary">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center">No salary reviews found matching your criteria.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    
    <?php elseif ($action === 'view' && $reviewDetails): ?>
        <!-- View Salary Review Details -->
        <div class="panel mb-4">
            <div class="panel-header">
                <h3>Salary Review Details</h3>
                <div>
                    <?php
                        switch($reviewDetails['status']) {
                            case 'pending':
                                echo '<span class="badge bg-warning">Pending</span>';
                                break;
                            case 'approved':
                                echo '<span class="badge bg-success">Approved on ' . date('M d, Y', strtotime($reviewDetails['approval_date'])) . '</span>';
                                break;
                            case 'escalated':
                                echo '<span class="badge bg-info">Escalated to ' . htmlspecialchars($reviewDetails['escalated_to']) . ' on ' . date('M d, Y', strtotime($reviewDetails['escalation_date'])) . '</span>';
                                break;
                            case 'rejected':
                                echo '<span class="badge bg-danger">Rejected on ' . date('M d, Y', strtotime($reviewDetails['rejection_date'])) . '</span>';
                                break;
                            default:
                                echo '<span class="badge bg-secondary">Unknown</span>';
                        }
                    ?>
                </div>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4>Employee Information</h4>
                        <table class="table">
                            <tr>
                                <th width="40%">Employee ID</th>
                                <td><?php echo htmlspecialchars($reviewDetails['employee_id']); ?></td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td><?php echo htmlspecialchars($reviewDetails['employee_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Position</th>
                                <td><?php echo htmlspecialchars($reviewDetails['position']); ?></td>
                            </tr>
                            <tr>
                                <th>Department</th>
                                <td><?php echo htmlspecialchars($reviewDetails['department']); ?></td>
                            </tr>
                            <tr>
                                <th>Location</th>
                                <td><?php echo htmlspecialchars($reviewDetails['location']); ?></td>
                            </tr>
                            <tr>
                                <th>Hire Date</th>
                                <td><?php echo date('M d, Y', strtotime($reviewDetails['hire_date'])); ?></td>
                            </tr>
                            <tr>
                                <th>Last Increase Date</th>
                                <td><?php echo date('M d, Y', strtotime($reviewDetails['last_increase_date'])); ?></td>
                            </tr>
                            <tr>
                                <th>Last Increase</th>
                                <td><?php echo $reviewDetails['last_increase_percent']; ?>%</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4>Performance & Salary Information</h4>
                        <table class="table">
                            <tr>
                                <th width="40%">Performance Rating</th>
                                <td>
                                    <?php echo $reviewDetails['performance_rating']; ?>
                                    <div class="star-rating" data-rating="<?php echo $reviewDetails['performance_rating']; ?>"></div>
                                </td>
                            </tr>
                            <tr>
                                <th>Current Salary</th>
                                <td>₱<?php echo number_format($reviewDetails['current_salary'], 2); ?></td>
                            </tr>
                            <tr>
                                <th>System Suggested Increase</th>
                                <td><?php echo $reviewDetails['suggested_increase']; ?>%</td>
                            </tr>
                            <tr>
                                <th>Manager Adjustment</th>
                                <td>
                                    <?php echo $reviewDetails['manager_adjustment']; ?>%
                                    <?php if ($reviewDetails['threshold_exceeded']): ?>
                                        <span class="badge bg-warning ms-1" title="Exceeds approval threshold">Above threshold</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>New Salary</th>
                                <td>₱<?php echo number_format($reviewDetails['current_salary'] * (1 + $reviewDetails['manager_adjustment']/100), 2); ?></td>
                            </tr>
                            <tr>
                                <th>Monthly Increase</th>
                                <td>₱<?php echo number_format($reviewDetails['current_salary'] * ($reviewDetails['manager_adjustment']/100), 2); ?></td>
                            </tr>
                            <tr>
                                <th>Annual Impact (incl. 13th month)</th>
                                <td>₱<?php echo number_format($reviewDetails['current_salary'] * ($reviewDetails['manager_adjustment']/100) * 13, 2); ?></td>
                            </tr>
                            <tr>
                                <th>Submitted By</th>
                                <td><?php echo htmlspecialchars($reviewDetails['submitted_by']); ?> on <?php echo date('M d, Y', strtotime($reviewDetails['submitted_date'])); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-12">
                        <h4>Justification</h4>
                        <div class="reason-card">
                            <p><?php echo nl2br(htmlspecialchars($reviewDetails['reason'])); ?></p>
                        </div>
                    </div>
                </div>
                
                <?php if ($reviewDetails['status'] === 'approved'): ?>
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-success">
                            <h5><i class="fa fa-check-circle"></i> Approved</h5>
                            <p>This salary increase was approved by <?php echo htmlspecialchars($reviewDetails['approved_by']); ?> on <?php echo date('M d, Y', strtotime($reviewDetails['approval_date'])); ?>.</p>
                        </div>
                    </div>
                </div>
                <?php elseif ($reviewDetails['status'] === 'rejected'): ?>
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-danger">
                            <h5><i class="fa fa-times-circle"></i> Rejected</h5>
                            <p>This salary increase was rejected by <?php echo htmlspecialchars($reviewDetails['rejected_by']); ?> on <?php echo date('M d, Y', strtotime($reviewDetails['rejection_date'])); ?>.</p>
                            <p><strong>Reason:</strong> Budget constraints for the current quarter.</p>
                        </div>
                    </div>
                </div>
                <?php elseif ($reviewDetails['status'] === 'escalated'): ?>
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <h5><i class="fa fa-arrow-circle-up"></i> Escalated</h5>
                            <p>This salary increase was escalated to <?php echo htmlspecialchars($reviewDetails['escalated_to']); ?> on <?php echo date('M d, Y', strtotime($reviewDetails['escalation_date'])); ?>.</p>
                            <p><strong>Reason for escalation:</strong> The proposed increase of <?php echo $reviewDetails['manager_adjustment']; ?>% exceeds the approval threshold of <?php echo getThreshold($reviewDetails['position']); ?>% for <?php echo getPositionLevel($reviewDetails['position']); ?> level.</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php if ($reviewDetails['status'] === 'pending'): ?>
            <div class="panel-footer">
                <div class="row">
                    <div class="col-md-6">
                        <a href="<?php echo BASE_URL; ?>pages/performance/salary-review.php" class="btn btn-secondary">Back to List</a>
                        <a href="<?php echo BASE_URL; ?>pages/performance/salary-review.php?action=edit&id=<?php echo $reviewDetails['id']; ?>" class="btn btn-primary">Edit Review</a>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">Reject</button>
                        <?php if ($reviewDetails['threshold_exceeded']): ?>
                            <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#escalateModal">Escalate to Higher Management</button>
                        <?php else: ?>
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveModal">Approve</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="panel-footer">
                <a href="<?php echo BASE_URL; ?>pages/performance/salary-review.php" class="btn btn-secondary">Back to List</a>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Approve Modal -->
        <div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Approval</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?php echo BASE_URL; ?>pages/performance/salary-review.php" method="post">
                        <input type="hidden" name="action" value="approve_review">
                        <input type="hidden" name="review_id" value="<?php echo $reviewDetails['id']; ?>">
                        
                        <div class="modal-body">
                            <p>You are about to approve a <?php echo $reviewDetails['manager_adjustment']; ?>% salary increase for <?php echo htmlspecialchars($reviewDetails['employee_name']); ?>.</p>
                            <p>New salary will be: <strong>₱<?php echo number_format($reviewDetails['current_salary'] * (1 + $reviewDetails['manager_adjustment']/100), 2); ?></strong></p>
                            <p>Monthly increase: <strong>₱<?php echo number_format($reviewDetails['current_salary'] * ($reviewDetails['manager_adjustment']/100), 2); ?></strong></p>
                            <p>Annual impact (incl. 13th month): <strong>₱<?php echo number_format($reviewDetails['current_salary'] * ($reviewDetails['manager_adjustment']/100) * 13, 2); ?></strong></p>
                            
                            <div class="form-group">
                                <label for="approval_notes">Notes (Optional)</label>
                                <textarea id="approval_notes" name="approval_notes" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Confirm Approval</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Escalate Modal -->
        <div class="modal fade" id="escalateModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Escalate to Higher Management</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?php echo BASE_URL; ?>pages/performance/salary-review.php" method="post">
                        <input type="hidden" name="action" value="escalate_review">
                        <input type="hidden" name="review_id" value="<?php echo $reviewDetails['id']; ?>">
                        
                        <div class="modal-body">
                            <div class="alert alert-warning">
                                <p><i class="fa fa-exclamation-triangle"></i> The proposed increase of <?php echo $reviewDetails['manager_adjustment']; ?>% exceeds your approval threshold of <?php echo getThreshold($reviewDetails['position']); ?>% for <?php echo getPositionLevel($reviewDetails['position']); ?> level.</p>
                                <p>This request must be escalated to higher management for approval.</p>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="escalate_to">Escalate To</label>
                                <select id="escalate_to" name="escalate_to" class="form-select" required>
                                    <option value="Howell">Howell (VP Finance)</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="escalation_notes">Additional Notes</label>
                                <textarea id="escalation_notes" name="escalation_notes" class="form-control" rows="3" placeholder="Explain why this increase is justified..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-info">Escalate Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Reject Modal -->
        <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Reject Salary Increase</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?php echo BASE_URL; ?>pages/performance/salary-review.php" method="post">
                        <input type="hidden" name="action" value="reject_review">
                        <input type="hidden" name="review_id" value="<?php echo $reviewDetails['id']; ?>">
                        
                        <div class="modal-body">
                            <p>You are about to reject the salary increase request for <?php echo htmlspecialchars($reviewDetails['employee_name']); ?>.</p>
                            
                            <div class="form-group">
                                <label for="rejection_reason">Reason for Rejection <span class="text-danger">*</span></label>
                                <textarea id="rejection_reason" name="rejection_reason" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Confirm Rejection</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    
    <?php elseif ($action === 'edit' && $reviewDetails): ?>
        <!-- Edit Salary Review Form -->
        <div class="panel">
            <div class="panel-header">
                <h3>Edit Salary Review</h3>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/performance/salary-review.php" method="post">
                <input type="hidden" name="action" value="submit_review">
                <input type="hidden" name="review_id" value="<?php echo $reviewDetails['id']; ?>">
                
                <div class="panel-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4>Employee Information</h4>
                            <table class="table">
                                <tr>
                                    <th width="40%">Employee ID</th>
                                    <td><?php echo htmlspecialchars($reviewDetails['employee_id']); ?></td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td><?php echo htmlspecialchars($reviewDetails['employee_name']); ?></td>
                                </tr>
                                </tr>
                                <tr>
                                    <th>Department</th>
                                    <td><?php echo htmlspecialchars($reviewDetails['department']); ?></td>
                                </tr>
                                <tr>
                                    <th>Location</th>
                                    <td><?php echo htmlspecialchars($reviewDetails['location']); ?></td>
                                </tr>
                                <tr>
                                    <th>Hire Date</th>
                                    <td><?php echo date('M d, Y', strtotime($reviewDetails['hire_date'])); ?></td>
                                </tr>
                                <tr>
                                    <th>Last Increase Date</th>
                                    <td><?php echo date('M d, Y', strtotime($reviewDetails['last_increase_date'])); ?></td>
                                </tr>
                                <tr>
                                    <th>Last Increase</th>
                                    <td><?php echo $reviewDetails['last_increase_percent']; ?>%</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h4>Performance & Salary Information</h4>
                            <table class="table mb-4">
                                <tr>
                                    <th width="40%">Current Salary</th>
                                    <td>₱<?php echo number_format($reviewDetails['current_salary'], 2); ?></td>
                                </tr>
                                <tr>
                                    <th>Performance Rating</th>
                                    <td>
                                        <?php echo $reviewDetails['performance_rating']; ?>
                                        <div class="star-rating" data-rating="<?php echo $reviewDetails['performance_rating']; ?>"></div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>System Suggested Increase</th>
                                    <td><?php echo $reviewDetails['suggested_increase']; ?>%</td>
                                </tr>
                            </table>
                            
                            <div class="form-group mb-3">
                                <label for="manager_adjustment">Manager Adjustment (%) <span class="text-danger">*</span></label>
                                <input type="number" id="manager_adjustment" name="manager_adjustment" class="form-control" 
                                       value="<?php echo $reviewDetails['manager_adjustment']; ?>" step="0.5" min="0" max="20" required>
                                <small class="form-text text-muted">Your approval threshold: <?php echo getThreshold($reviewDetails['position']); ?>% for <?php echo getPositionLevel($reviewDetails['position']); ?> level.</small>
                                <div id="threshold-warning" class="alert alert-warning mt-2" style="display: none;">
                                    <i class="fa fa-exclamation-triangle"></i> This increase exceeds your approval threshold and will require escalation to higher management.
                                </div>
                            </div>
                            
                            <div class="calculation-preview">
                                <table class="table">
                                    <tr>
                                        <th>New Salary</th>
                                        <td id="new-salary">₱<?php echo number_format($reviewDetails['current_salary'] * (1 + $reviewDetails['manager_adjustment']/100), 2); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Monthly Increase</th>
                                        <td id="monthly-increase">₱<?php echo number_format($reviewDetails['current_salary'] * ($reviewDetails['manager_adjustment']/100), 2); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Annual Impact (incl. 13th month)</th>
                                        <td id="annual-impact">₱<?php echo number_format($reviewDetails['current_salary'] * ($reviewDetails['manager_adjustment']/100) * 13, 2); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="reason">Justification <span class="text-danger">*</span></label>
                        <textarea id="reason" name="reason" class="form-control" rows="4" required><?php echo htmlspecialchars($reviewDetails['reason']); ?></textarea>
                        <small class="form-text text-muted">Provide a detailed justification for this salary increase, including performance achievements, responsibilities, and market factors.</small>
                    </div>
                </div>
                
                <div class="panel-footer">
                    <a href="<?php echo BASE_URL; ?>pages/performance/salary-review.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Review</button>
                </div>
            </form>
        </div>
    
    <?php elseif ($action === 'new'): ?>
        <!-- New Salary Review Form -->
        <div class="panel">
            <div class="panel-header">
                <h3>New Salary Review</h3>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/performance/salary-review.php" method="post">
                <input type="hidden" name="action" value="submit_review">
                
                <div class="panel-body">
                    <?php if ($employeeFromAppraisal): ?>
                        <!-- Employee selected from appraisal -->
                        <div class="alert alert-info mb-4">
                            <p><i class="fa fa-info-circle"></i> Creating salary review based on the completed performance appraisal.</p>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h4>Employee Information</h4>
                                <input type="hidden" name="employee_id" value="<?php echo htmlspecialchars($employeeFromAppraisal['employee_id']); ?>">
                                <input type="hidden" name="employee_name" value="<?php echo htmlspecialchars($employeeFromAppraisal['employee_name']); ?>">
                                <input type="hidden" name="position" value="<?php echo htmlspecialchars($employeeFromAppraisal['position']); ?>">
                                <input type="hidden" name="department" value="<?php echo htmlspecialchars($employeeFromAppraisal['department']); ?>">
                                <input type="hidden" name="location" value="<?php echo htmlspecialchars($employeeFromAppraisal['location']); ?>">
                                
                                <table class="table">
                                    <tr>
                                        <th width="40%">Employee ID</th>
                                        <td><?php echo htmlspecialchars($employeeFromAppraisal['employee_id']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Name</th>
                                        <td><?php echo htmlspecialchars($employeeFromAppraisal['employee_name']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Position</th>
                                        <td><?php echo htmlspecialchars($employeeFromAppraisal['position']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Department</th>
                                        <td><?php echo htmlspecialchars($employeeFromAppraisal['department']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Location</th>
                                        <td><?php echo htmlspecialchars($employeeFromAppraisal['location']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Hire Date</th>
                                        <td><?php echo date('M d, Y', strtotime($employeeFromAppraisal['hire_date'])); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Last Increase Date</th>
                                        <td><?php echo date('M d, Y', strtotime($employeeFromAppraisal['last_increase_date'])); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Last Increase</th>
                                        <td><?php echo $employeeFromAppraisal['last_increase_percent']; ?>%</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h4>Performance & Salary Information</h4>
                                <input type="hidden" name="performance_rating" value="<?php echo $employeeFromAppraisal['performance_rating']; ?>">
                                <input type="hidden" name="current_salary" value="<?php echo $employeeFromAppraisal['current_salary']; ?>">
                                <?php $suggestedIncrease = getSuggestedIncrease($employeeFromAppraisal['performance_rating']); ?>
                                <input type="hidden" name="suggested_increase" value="<?php echo $suggestedIncrease; ?>">
                                
                                <table class="table mb-4">
                                    <tr>
                                        <th width="40%">Current Salary</th>
                                        <td>₱<?php echo number_format($employeeFromAppraisal['current_salary'], 2); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Performance Rating</th>
                                        <td>
                                            <?php echo $employeeFromAppraisal['performance_rating']; ?>
                                            <div class="star-rating" data-rating="<?php echo $employeeFromAppraisal['performance_rating']; ?>"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>System Suggested Increase</th>
                                        <td><?php echo $suggestedIncrease; ?>%</td>
                                    </tr>
                                </table>
                                
                                <div class="form-group mb-3">
                                    <label for="manager_adjustment">Manager Adjustment (%) <span class="text-danger">*</span></label>
                                    <input type="number" id="manager_adjustment" name="manager_adjustment" class="form-control" 
                                           value="<?php echo $suggestedIncrease; ?>" step="0.5" min="0" max="20" required>
                                    <small class="form-text text-muted">Your approval threshold: <?php echo getThreshold($employeeFromAppraisal['position']); ?>% for <?php echo getPositionLevel($employeeFromAppraisal['position']); ?> level.</small>
                                    <div id="threshold-warning" class="alert alert-warning mt-2" style="display: <?php echo ($suggestedIncrease > getThreshold($employeeFromAppraisal['position'])) ? 'block' : 'none'; ?>;">
                                        <i class="fa fa-exclamation-triangle"></i> This increase exceeds your approval threshold and will require escalation to higher management.
                                    </div>
                                </div>
                                
                                <div class="calculation-preview">
                                    <table class="table">
                                        <tr>
                                            <th>New Salary</th>
                                            <td id="new-salary">₱<?php echo number_format($employeeFromAppraisal['current_salary'] * (1 + $suggestedIncrease/100), 2); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Monthly Increase</th>
                                            <td id="monthly-increase">₱<?php echo number_format($employeeFromAppraisal['current_salary'] * ($suggestedIncrease/100), 2); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Annual Impact (incl. 13th month)</th>
                                            <td id="annual-impact">₱<?php echo number_format($employeeFromAppraisal['current_salary'] * ($suggestedIncrease/100) * 13, 2); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Manual employee selection -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="employee_select">Select Employee <span class="text-danger">*</span></label>
                                    <select id="employee_select" name="employee_select" class="form-select" required>
                                        <option value="">-- Select Employee --</option>
                                        <option value="200001">Juan Cruz (200001) - Sales Representative</option>
                                        <option value="200042">Maria Santos (200042) - Marketing Coordinator</option>
                                        <option value="800015">Carlos Reyes (800015) - Finance Analyst</option>
                                        <option value="200105">Ana Lim (200105) - Operations Supervisor</option>
                                        <option value="200078">Miguel Tan (200078) - IT Support</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="performance_rating">Performance Rating <span class="text-danger">*</span></label>
                                    <select id="performance_rating" name="performance_rating" class="form-select" required>
                                        <option value="">-- Select Rating --</option>
                                        <option value="5">5 - Excellent</option>
                                        <option value="4.5">4.5 - Very Good+</option>
                                        <option value="4">4 - Very Good</option>
                                        <option value="3.5">3.5 - Good+</option>
                                        <option value="3">3 - Good</option>
                                        <option value="2.5">2.5 - Average+</option>
                                        <option value="2">2 - Average</option>
                                        <option value="1">1 - Needs Improvement</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div id="employee-details" style="display: none;">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h4>Employee Information</h4>
                                    <table class="table">
                                        <tr>
                                            <th width="40%">Employee ID</th>
                                            <td id="emp-id"></td>
                                        </tr>
                                        <tr>
                                            <th>Name</th>
                                            <td id="emp-name"></td>
                                        </tr>
                                        <tr>
                                            <th>Position</th>
                                            <td id="emp-position"></td>
                                        </tr>
                                        <tr>
                                            <th>Department</th>
                                            <td id="emp-department"></td>
                                        </tr>
                                        <tr>
                                            <th>Location</th>
                                            <td id="emp-location"></td>
                                        </tr>
                                        <tr>
                                            <th>Hire Date</th>
                                            <td id="emp-hire-date"></td>
                                        </tr>
                                        <tr>
                                            <th>Last Increase Date</th>
                                            <td id="emp-last-increase-date"></td>
                                        </tr>
                                        <tr>
                                            <th>Last Increase</th>
                                            <td id="emp-last-increase"></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h4>Salary Information</h4>
                                    <table class="table mb-4">
                                        <tr>
                                            <th width="40%">Current Salary</th>
                                            <td id="emp-current-salary"></td>
                                        </tr>
                                        <tr>
                                            <th>System Suggested Increase</th>
                                            <td id="emp-suggested-increase"></td>
                                        </tr>
                                    </table>
                                    
                                    <div class="form-group mb-3">
                                        <label for="manager_adjustment_manual">Manager Adjustment (%) <span class="text-danger">*</span></label>
                                        <input type="number" id="manager_adjustment_manual" name="manager_adjustment" class="form-control" 
                                               value="" step="0.5" min="0" max="20" required>
                                        <small class="form-text text-muted" id="threshold-text"></small>
                                        <div id="threshold-warning-manual" class="alert alert-warning mt-2" style="display: none;">
                                            <i class="fa fa-exclamation-triangle"></i> This increase exceeds your approval threshold and will require escalation to higher management.
                                        </div>
                                    </div>
                                    
                                    <div class="calculation-preview">
                                        <table class="table">
                                            <tr>
                                                <th>New Salary</th>
                                                <td id="new-salary-manual"></td>
                                            </tr>
                                            <tr>
                                                <th>Monthly Increase</th>
                                                <td id="monthly-increase-manual"></td>
                                            </tr>
                                            <tr>
                                                <th>Annual Impact (incl. 13th month)</th>
                                                <td id="annual-impact-manual"></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group mb-3">
                        <label for="reason">Justification <span class="text-danger">*</span></label>
                        <textarea id="reason" name="reason" class="form-control" rows="4" required></textarea>
                        <small class="form-text text-muted">Provide a detailed justification for this salary increase, including performance achievements, responsibilities, and market factors.</small>
                    </div>
                </div>
                
                <div class="panel-footer">
                    <a href="<?php echo BASE_URL; ?>pages/performance/salary-review.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Invalid action or review not found.
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Function to handle status filter change
    window.filterReviews = function(status) {
        window.location.href = '<?php echo BASE_URL; ?>pages/performance/salary-review.php?status=' + status;
    };
    
    // Initialize star ratings display
    document.querySelectorAll('.star-rating').forEach(function(rating) {
        const ratingValue = parseFloat(rating.dataset.rating);
        const starsHtml = generateStars(ratingValue);
        rating.innerHTML = starsHtml;
    });
    
    function generateStars(rating) {
        let html = '';
        // Full stars
        const fullStars = Math.floor(rating);
        for (let i = 0; i < fullStars; i++) {
            html += '<i class="fa fa-star"></i>';
        }
        
        // Half star if needed
        if (rating % 1 >= 0.5) {
            html += '<i class="fa fa-star-half-alt"></i>';
        }
        
        // Empty stars
        const emptyStars = 5 - Math.ceil(rating);
        for (let i = 0; i < emptyStars; i++) {
            html += '<i class="fa fa-star empty"></i>';
        }
        
        return html;
    }
    
    // Manager adjustment input handler (edit form)
    const managerAdjustment = document.getElementById('manager_adjustment');
    if (managerAdjustment) {
        const thresholdWarning = document.getElementById('threshold-warning');
        const newSalary = document.getElementById('new-salary');
        const monthlyIncrease = document.getElementById('monthly-increase');
        const annualImpact = document.getElementById('annual-impact');
        const currentSalary = <?php echo isset($reviewDetails) ? $reviewDetails['current_salary'] : 0; ?>;
        const threshold = <?php echo isset($reviewDetails) ? getThreshold($reviewDetails['position']) : 0; ?>;
        
        managerAdjustment.addEventListener('input', function() {
            const adjustment = parseFloat(this.value) || 0;
            
            // Update calculation preview
            const newSalaryAmount = currentSalary * (1 + adjustment/100);
            const increaseAmount = currentSalary * (adjustment/100);
            const annualAmount = increaseAmount * 13;
            
            newSalary.textContent = '₱' + newSalaryAmount.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            monthlyIncrease.textContent = '₱' + increaseAmount.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            annualImpact.textContent = '₱' + annualAmount.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            
            // Show/hide threshold warning
            if (adjustment > threshold) {
                thresholdWarning.style.display = 'block';
            } else {
                thresholdWarning.style.display = 'none';
            }
        });
    }
    
    // Manager adjustment input handler (new form from appraisal)
    const newManAdjustment = document.getElementById('manager_adjustment');
    if (newManAdjustment && document.getElementById('new-salary')) {
        const thresholdWarning = document.getElementById('threshold-warning');
        const newSalary = document.getElementById('new-salary');
        const monthlyIncrease = document.getElementById('monthly-increase');
        const annualImpact = document.getElementById('annual-impact');
        const currentSalary = <?php echo isset($employeeFromAppraisal) ? $employeeFromAppraisal['current_salary'] : 0; ?>;
        const threshold = <?php echo isset($employeeFromAppraisal) ? getThreshold($employeeFromAppraisal['position']) : 0; ?>;
        
        newManAdjustment.addEventListener('input', function() {
            const adjustment = parseFloat(this.value) || 0;
            
            // Update calculation preview
            const newSalaryAmount = currentSalary * (1 + adjustment/100);
            const increaseAmount = currentSalary * (adjustment/100);
            const annualAmount = increaseAmount * 13;
            
            newSalary.textContent = '₱' + newSalaryAmount.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            monthlyIncrease.textContent = '₱' + increaseAmount.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            annualImpact.textContent = '₱' + annualAmount.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            
            // Show/hide threshold warning
            if (adjustment > threshold) {
                thresholdWarning.style.display = 'block';
            } else {
                thresholdWarning.style.display = 'none';
            }
        });
    }
    
    // Employee selection handler for manual form
    const employeeSelect = document.getElementById('employee_select');
    if (employeeSelect) {
        employeeSelect.addEventListener('change', function() {
            const selectedEmployee = this.value;
            
            if (selectedEmployee) {
                // In a real app, this would fetch employee data via AJAX
                // For demo, we use hardcoded sample data
                const employeeData = {
                    '200001': {
                        id: '200001',
                        name: 'Juan Cruz',
                        position: 'Sales Representative',
                        department: 'Sales',
                        location: 'AMC NE',
                        current_salary: 25000,
                        hire_date: '2023-04-15',
                        last_increase_date: '2024-04-15',
                        last_increase_percent: 5
                    },
                    '200042': {
                        id: '200042',
                        name: 'Maria Santos',
                        position: 'Marketing Coordinator',
                        department: 'Marketing',
                        location: 'CAO',
                        current_salary: 30000,
                        hire_date: '2022-08-10',
                        last_increase_date: '2024-08-10',
                        last_increase_percent: 4
                    },
                    '800015': {
                        id: '800015',
                        name: 'Carlos Reyes',
                        position: 'Finance Analyst',
                        department: 'Finance',
                        location: 'CAO',
                        current_salary: 35000,
                        hire_date: '2021-12-05',
                        last_increase_date: '2024-12-05',
                        last_increase_percent: 5
                    },
                    '200105': {
                        id: '200105',
                        name: 'Ana Lim',
                        position: 'Operations Supervisor',
                        department: 'Operations',
                        location: 'AMC NE',
                        current_salary: 40000,
                        hire_date: '2020-09-01',
                        last_increase_date: '2024-09-01',
                        last_increase_percent: 6
                    },
                    '200078': {
                        id: '200078',
                        name: 'Miguel Tan',
                        position: 'IT Support',
                        department: 'IT',
                        location: 'CAO',
                        current_salary: 28000,
                        hire_date: '2023-01-15',
                        last_increase_date: '2024-01-15',
                        last_increase_percent: 4
                    }
                };
                
                const employee = employeeData[selectedEmployee];
                
                // Show employee details section
                document.getElementById('employee-details').style.display = 'block';
                
                // Populate employee details
                document.getElementById('emp-id').textContent = employee.id;
                document.getElementById('emp-name').textContent = employee.name;
                document.getElementById('emp-position').textContent = employee.position;
                document.getElementById('emp-department').textContent = employee.department;
                document.getElementById('emp-location').textContent = employee.location;
                document.getElementById('emp-hire-date').textContent = new Date(employee.hire_date).toLocaleDateString('en-PH', {year: 'numeric', month: 'short', day: 'numeric'});
                document.getElementById('emp-last-increase-date').textContent = new Date(employee.last_increase_date).toLocaleDateString('en-PH', {year: 'numeric', month: 'short', day: 'numeric'});
                document.getElementById('emp-last-increase').textContent = employee.last_increase_percent + '%';
                document.getElementById('emp-current-salary').textContent = '₱' + employee.current_salary.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                
                // Set suggested increase based on performance rating
                const performanceSelect = document.getElementById('performance_rating');
                performanceSelect.addEventListener('change', function() {
                    const rating = parseFloat(this.value);
                    let suggestedIncrease = 0;
                    
                    if (rating >= 4.5) {
                        suggestedIncrease = 7; // Excellent
                    } else if (rating >= 4.0) {
                        suggestedIncrease = 6; // Very Good
                    } else if (rating >= 3.5) {
                        suggestedIncrease = 5; // Good
                    } else if (rating >= 3.0) {
                        suggestedIncrease = 4; // Average
                    } else {
                        suggestedIncrease = 2; // Needs Improvement
                    }
                    
                    document.getElementById('emp-suggested-increase').textContent = suggestedIncrease + '%';
                    
                    // Set manager adjustment to match suggested
                    const managerAdjustment = document.getElementById('manager_adjustment_manual');
                    managerAdjustment.value = suggestedIncrease;
                    
                    // Update calculations
                    updateCalculations(employee.current_salary, suggestedIncrease);
                    
                    // Set threshold text and check if adjustment exceeds threshold
                    const positionLevel = getPositionLevel(employee.position);
                    const threshold = getThresholdForPosition(employee.position);
                    document.getElementById('threshold-text').textContent = 'Your approval threshold: ' + threshold + '% for ' + positionLevel + ' level.';
                    
                    // Show/hide threshold warning
                    if (suggestedIncrease > threshold) {
                        document.getElementById('threshold-warning-manual').style.display = 'block';
                    } else {
                        document.getElementById('threshold-warning-manual').style.display = 'none';
                    }
                });
                
                // Manager adjustment input handler for manual form
                const manualAdjustment = document.getElementById('manager_adjustment_manual');
                if (manualAdjustment) {
                    manualAdjustment.addEventListener('input', function() {
                        const adjustment = parseFloat(this.value) || 0;
                        
                        // Update calculations
                        updateCalculations(employee.current_salary, adjustment);
                        
                        // Set threshold text and check if adjustment exceeds threshold
                        const positionLevel = getPositionLevel(employee.position);
                        const threshold = getThresholdForPosition(employee.position);
                        
                        // Show/hide threshold warning
                        if (adjustment > threshold) {
                            document.getElementById('threshold-warning-manual').style.display = 'block';
                        } else {
                            document.getElementById('threshold-warning-manual').style.display = 'none';
                        }
                    });
                }
                
                function updateCalculations(salary, adjustment) {
                    const newSalaryAmount = salary * (1 + adjustment/100);
                    const increaseAmount = salary * (adjustment/100);
                    const annualAmount = increaseAmount * 13;
                    
                    document.getElementById('new-salary-manual').textContent = '₱' + newSalaryAmount.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                    document.getElementById('monthly-increase-manual').textContent = '₱' + increaseAmount.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                    document.getElementById('annual-impact-manual').textContent = '₱' + annualAmount.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                
                function getPositionLevel(position) {
                    if (position.toLowerCase().includes('manager')) {
                        return 'Manager';
                    } else if (position.toLowerCase().includes('supervisor')) {
                        return 'Supervisor';
                    } else {
                        return 'Rank and File';
                    }
                }
                
                function getThresholdForPosition(position) {
                    const thresholds = {
                        'rank_and_file': 8,
                        'supervisor': 6,
                        'manager': 0
                    };
                    
                    const level = getPositionLevel(position);
                    if (level === 'Manager') {
                        return thresholds.manager;
                    } else if (level === 'Supervisor') {
                        return thresholds.supervisor;
                    } else {
                        return thresholds.rank_and_file;
                    }
                }
            } else {
                // Hide employee details section
                document.getElementById('employee-details').style.display = 'none';
            }
        });
    }
});
</script>

<?php include "includes/footer.php"; ?>