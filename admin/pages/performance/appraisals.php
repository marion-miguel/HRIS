<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}
/**
 * Performance Appraisals
 * 
 * Manages the 360-degree feedback process for employees
 * Allows initiating new reviews, tracking status, and viewing completed appraisals
 * 
 * @package HRIS
 * @subpackage Performance
 */

// Set page title and current menu item
$pageTitle = "Performance Appraisals";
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

// Get status filter from query string
$statusFilter = isset($_GET['status']) ? $_GET['status'] : 'all';
$validStatuses = ['all', 'pending', 'in_progress', 'completed', 'escalated'];
if (!in_array($statusFilter, $validStatuses)) {
    $statusFilter = 'all';
}

// Get action from query string
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'initiate_review':
                // In a real app, this would save to the database
                // For demo, we'll just show success message
                $successMessage = "Performance review initiated successfully.";
                break;
            case 'save_review':
                // In a real app, this would save review details to the database
                $successMessage = "Performance review saved successfully.";
                break;
            case 'submit_feedback':
                // In a real app, this would save peer feedback to the database
                $successMessage = "Feedback submitted successfully.";
                break;
            case 'consolidate_review':
                // In a real app, this would update the review status and finalize scores
                $successMessage = "Review consolidated successfully.";
                break;
        }
    }
}

// Include header
include "includes/header.php";

// Sample data - in a real app, this would come from your database
$appraisals = [
    [
        'id' => 1,
        'employee_id' => '200001',
        'employee_name' => 'Juan Cruz',
        'position' => 'Sales Representative',
        'department' => 'Sales',
        'initiated_by' => 'Sophia Lopez',
        'initiated_date' => '2025-09-15',
        'status' => 'completed',
        'feedback_count' => 5,
        'avg_rating' => 4.2,
        'completion_date' => '2025-09-29'
    ],
    [
        'id' => 2,
        'employee_id' => '200042',
        'employee_name' => 'Maria Santos',
        'position' => 'Marketing Coordinator',
        'department' => 'Marketing',
        'initiated_by' => 'Ramon Tan',
        'initiated_date' => '2025-09-20',
        'status' => 'in_progress',
        'feedback_count' => 3,
        'avg_rating' => null,
        'completion_date' => null
    ],
    [
        'id' => 3,
        'employee_id' => '800015',
        'employee_name' => 'Carlos Reyes',
        'position' => 'Finance Analyst',
        'department' => 'Finance',
        'initiated_by' => 'Maya Garcia',
        'initiated_date' => '2025-09-18',
        'status' => 'pending',
        'feedback_count' => 0,
        'avg_rating' => null,
        'completion_date' => null
    ],
    [
        'id' => 4,
        'employee_id' => '200105',
        'employee_name' => 'Ana Lim',
        'position' => 'Operations Supervisor',
        'department' => 'Operations',
        'initiated_by' => 'Rodrigo Santos',
        'initiated_date' => '2025-09-10',
        'status' => 'escalated',
        'feedback_count' => 5,
        'avg_rating' => 3.8,
        'completion_date' => '2025-09-24'
    ],
    [
        'id' => 5,
        'employee_id' => '200078',
        'employee_name' => 'Miguel Tan',
        'position' => 'IT Support',
        'department' => 'IT',
        'initiated_by' => 'David Chen',
        'initiated_date' => '2025-09-12',
        'status' => 'completed',
        'feedback_count' => 4,
        'avg_rating' => 4.5,
        'completion_date' => '2025-09-22'
    ]
];

// Filter appraisals based on status
if ($statusFilter !== 'all') {
    $appraisals = array_filter($appraisals, function($appraisal) use ($statusFilter) {
        return $appraisal['status'] === $statusFilter;
    });
}

// Get employee details if ID is provided
$employeeDetails = null;
if (isset($_GET['id'])) {
    $appraisalId = $_GET['id'];
    // In a real app, you would fetch this from the database
    foreach ($appraisals as $appraisal) {
        if ($appraisal['id'] == $appraisalId) {
            $employeeDetails = $appraisal;
            break;
        }
    }
}

// Get departments for the form
$departments = ['Sales', 'Marketing', 'Finance', 'Operations', 'IT', 'Admin', 'Logistics'];

// Sample KPI categories
$kpiCategories = [
    'performance' => [
        'title' => 'Performance',
        'items' => [
            'target_achievement' => 'Target Achievement',
            'quality_of_work' => 'Quality of Work',
            'productivity' => 'Productivity',
            'technical_skills' => 'Technical Skills',
            'problem_solving' => 'Problem Solving'
        ]
    ],
    'behavior' => [
        'title' => 'Behavior & Attitude',
        'items' => [
            'teamwork' => 'Teamwork',
            'communication' => 'Communication',
            'attitude' => 'Attitude',
            'punctuality' => 'Punctuality',
            'adaptability' => 'Adaptability'
        ]
    ],
    'leadership' => [
        'title' => 'Leadership (for supervisors and above)',
        'items' => [
            'team_management' => 'Team Management',
            'decision_making' => 'Decision Making',
            'delegating' => 'Delegating Skills',
            'coaching' => 'Coaching & Development',
            'strategic_thinking' => 'Strategic Thinking'
        ]
    ]
];

// Sample feedback data for the view action
$feedbackData = [
    [
        'reviewer' => 'Sophia Lopez',
        'relationship' => 'Line Manager',
        'date' => '2025-09-25',
        'ratings' => [
            'performance' => 4.2,
            'behavior' => 4.5,
            'leadership' => 4.0
        ],
        'comments' => 'Juan is a consistent performer who regularly meets his targets. His communication with the team could be improved, but overall he demonstrates strong technical skills and good attitude.'
    ],
    [
        'reviewer' => 'Marco Reyes',
        'relationship' => 'Peer',
        'date' => '2025-09-24',
        'ratings' => [
            'performance' => 4.0,
            'behavior' => 4.8,
            'leadership' => null
        ],
        'comments' => 'Great team player, always willing to help and share knowledge. Very reliable and consistent in his work.'
    ],
    [
        'reviewer' => 'Elena Sy',
        'relationship' => 'Peer',
        'date' => '2025-09-23',
        'ratings' => [
            'performance' => 4.3,
            'behavior' => 4.4,
            'leadership' => null
        ],
        'comments' => 'Strong performer, especially with difficult clients. Sometimes struggles with time management but overall delivers quality work.'
    ]
];
?>

<div class="page-content">
    <!-- Page header -->
    <div class="page-header">
        <h1><i class="fa fa-users"></i> Performance Appraisals</h1>
        <div class="header-actions">
            <?php if ($action === 'list'): ?>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newAppraisalModal">
                    <i class="fa fa-plus"></i> Initiate New Appraisal
                </button>
            <?php else: ?>
                <button class="btn btn-secondary" onclick="location.href='<?php echo BASE_URL; ?>pages/performance/appraisals.php'">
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
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="status-filter">Status Filter</label>
                        <select id="status-filter" class="form-select" onchange="filterAppraisals(this.value)">
                            <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All Appraisals</option>
                            <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="in_progress" <?php echo $statusFilter === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="completed" <?php echo $statusFilter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="escalated" <?php echo $statusFilter === 'escalated' ? 'selected' : ''; ?>>Escalated</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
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
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="search">Search</label>
                        <input type="text" id="search" class="form-control" placeholder="Search by name or ID...">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Appraisals table -->
        <div class="panel">
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Employee</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Initiated By</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Feedback</th>
                                <th>Rating</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($appraisals) > 0): ?>
                                <?php foreach ($appraisals as $appraisal): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($appraisal['employee_id']); ?></td>
                                        <td><?php echo htmlspecialchars($appraisal['employee_name']); ?></td>
                                        <td><?php echo htmlspecialchars($appraisal['position']); ?></td>
                                        <td><?php echo htmlspecialchars($appraisal['department']); ?></td>
                                        <td><?php echo htmlspecialchars($appraisal['initiated_by']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($appraisal['initiated_date'])); ?></td>
                                        <td>
                                            <?php
                                                switch($appraisal['status']) {
                                                    case 'pending':
                                                        echo '<span class="badge bg-secondary">Pending</span>';
                                                        break;
                                                    case 'in_progress':
                                                        echo '<span class="badge bg-info">In Progress</span>';
                                                        break;
                                                    case 'completed':
                                                        echo '<span class="badge bg-success">Completed</span>';
                                                        break;
                                                    case 'escalated':
                                                        echo '<span class="badge bg-warning">Escalated</span>';
                                                        break;
                                                    default:
                                                        echo '<span class="badge bg-secondary">Unknown</span>';
                                                }
                                            ?>
                                        </td>
                                        <td><?php echo $appraisal['feedback_count']; ?> reviews</td>
                                        <td>
                                            <?php if ($appraisal['avg_rating']): ?>
                                                <?php echo $appraisal['avg_rating']; ?>
                                                <div class="star-rating" data-rating="<?php echo $appraisal['avg_rating']; ?>"></div>
                                            <?php else: ?>
                                                --
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="<?php echo BASE_URL; ?>pages/performance/appraisals.php?action=view&id=<?php echo $appraisal['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <?php if ($appraisal['status'] === 'pending' || $appraisal['status'] === 'in_progress'): ?>
                                                    <a href="<?php echo BASE_URL; ?>pages/performance/appraisals.php?action=edit&id=<?php echo $appraisal['id']; ?>" class="btn btn-sm btn-outline-secondary">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($appraisal['status'] === 'completed'): ?>
                                                    <a href="<?php echo BASE_URL; ?>pages/performance/salary-review.php?appraisal_id=<?php echo $appraisal['id']; ?>" class="btn btn-sm btn-outline-success">
                                                        <i class="fa fa-dollar-sign"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center">No appraisals found matching your criteria.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- New Appraisal Modal -->
        <div class="modal fade" id="newAppraisalModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Initiate New Performance Appraisal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?php echo BASE_URL; ?>pages/performance/appraisals.php" method="post">
                        <div class="modal-body">
                            <input type="hidden" name="action" value="initiate_review">
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="employee_id">Employee ID</label>
                                        <input type="text" id="employee_id" name="employee_id" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="employee_name">Employee Name</label>
                                        <select id="employee_name" name="employee_name" class="form-select" required>
                                            <option value="">-- Select Employee --</option>
                                            <option value="Juan Cruz">Juan Cruz (200001)</option>
                                            <option value="Maria Santos">Maria Santos (200042)</option>
                                            <option value="Carlos Reyes">Carlos Reyes (800015)</option>
                                            <option value="Ana Lim">Ana Lim (200105)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="department">Department</label>
                                        <select id="department" name="department" class="form-select" required>
                                            <option value="">-- Select Department --</option>
                                            <?php foreach ($departments as $department): ?>
                                                <option value="<?php echo $department; ?>"><?php echo $department; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="position">Position</label>
                                        <input type="text" id="position" name="position" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="review_period_start">Review Period Start</label>
                                        <input type="date" id="review_period_start" name="review_period_start" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="review_period_end">Review Period End</label>
                                        <input type="date" id="review_period_end" name="review_period_end" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="peer_reviewers">Peer Reviewers</label>
                                <select id="peer_reviewers" name="peer_reviewers[]" class="form-select" multiple>
                                    <option value="Marco Reyes">Marco Reyes (200022)</option>
                                    <option value="Elena Sy">Elena Sy (200056)</option>
                                    <option value="David Chen">David Chen (800024)</option>
                                    <option value="Sofia Mendoza">Sofia Mendoza (200089)</option>
                                </select>
                                <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple reviewers</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="review_notes">Additional Notes</label>
                                <textarea id="review_notes" name="review_notes" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Initiate Review</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php elseif ($action === 'view' && $employeeDetails): ?>
        <!-- View Appraisal Details -->
        <div class="panel mb-4">
            <div class="panel-header">
                <h3>Appraisal Details</h3>
                <?php if ($employeeDetails['status'] === 'completed'): ?>
                <div class="badge bg-success">Completed on <?php echo date('M d, Y', strtotime($employeeDetails['completion_date'])); ?></div>
                <?php elseif ($employeeDetails['status'] === 'escalated'): ?>
                <div class="badge bg-warning">Escalated on <?php echo date('M d, Y', strtotime($employeeDetails['completion_date'])); ?></div>
                <?php endif; ?>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4>Employee Information</h4>
                        <table class="table">
                            <tr>
                                <th width="40%">Employee ID</th>
                                <td><?php echo htmlspecialchars($employeeDetails['employee_id']); ?></td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td><?php echo htmlspecialchars($employeeDetails['employee_name']); ?></td>
                            </tr>
                            <tr>
                                <th>Position</th>
                                <td><?php echo htmlspecialchars($employeeDetails['position']); ?></td>
                            </tr>
                            <tr>
                                <th>Department</th>
                                <td><?php echo htmlspecialchars($employeeDetails['department']); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4>Review Information</h4>
                        <table class="table">
                            <tr>
                                <th width="40%">Initiated By</th>
                                <td><?php echo htmlspecialchars($employeeDetails['initiated_by']); ?></td>
                            </tr>
                            <tr>
                                <th>Initiated Date</th>
                                <td><?php echo date('M d, Y', strtotime($employeeDetails['initiated_date'])); ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <?php
                                        switch($employeeDetails['status']) {
                                            case 'pending':
                                                echo '<span class="badge bg-secondary">Pending</span>';
                                                break;
                                            case 'in_progress':
                                                echo '<span class="badge bg-info">In Progress</span>';
                                                break;
                                            case 'completed':
                                                echo '<span class="badge bg-success">Completed</span>';
                                                break;
                                            case 'escalated':
                                                echo '<span class="badge bg-warning">Escalated</span>';
                                                break;
                                            default:
                                                echo '<span class="badge bg-secondary">Unknown</span>';
                                        }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Feedback Count</th>
                                <td><?php echo $employeeDetails['feedback_count']; ?> reviews</td>
                            </tr>
                            <?php if ($employeeDetails['avg_rating']): ?>
                            <tr>
                                <th>Average Rating</th>
                                <td>
                                    <?php echo $employeeDetails['avg_rating']; ?>
                                    <div class="star-rating" data-rating="<?php echo $employeeDetails['avg_rating']; ?>"></div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Performance Summary -->
        <?php if ($employeeDetails['status'] === 'completed' || $employeeDetails['status'] === 'escalated'): ?>
        <div class="panel mb-4">
            <div class="panel-header">
                <h3>Performance Summary</h3>
            </div>
            <div class="panel-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <canvas id="performanceChart" height="250"></canvas>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-card">
                            <h4>Overall Rating</h4>
                            <div class="rating-display">
                                <span class="rating-number"><?php echo $employeeDetails['avg_rating']; ?></span>
                                <div class="star-rating large" data-rating="<?php echo $employeeDetails['avg_rating']; ?>"></div>
                                <span class="rating-text">
                                    <?php
                                        $rating = $employeeDetails['avg_rating'];
                                        if ($rating >= 4.5) {
                                            echo 'Excellent';
                                        } elseif ($rating >= 4.0) {
                                            echo 'Very Good';
                                        } elseif ($rating >= 3.5) {
                                            echo 'Good';
                                        } elseif ($rating >= 3.0) {
                                            echo 'Average';
                                        } else {
                                            echo 'Needs Improvement';
                                        }
                                    ?>
                                </span>
                            </div>
                            
                            <h5 class="mt-4">Strengths</h5>
                            <ul>
                                <li>Strong technical skills</li>
                                <li>Excellent teamwork</li>
                                <li>Good communication</li>
                            </ul>
                            
                            <h5 class="mt-3">Areas for Improvement</h5>
                            <ul>
                                <li>Time management</li>
                                <li>Strategic thinking</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <h4>Category Scores</h4>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Score</th>
                                <th>Rating</th>
                                <th width="40%">Comments</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Performance</td>
                                <td>4.2</td>
                                <td>
                                    <div class="star-rating" data-rating="4.2"></div>
                                </td>
                                <td>Consistently meets targets and delivers quality work. Technical skills are strong.</td>
                            </tr>
                            <tr>
                                <td>Behavior & Attitude</td>
                                <td>4.5</td>
                                <td>
                                    <div class="star-rating" data-rating="4.5"></div>
                                </td>
                                <td>Excellent team player with positive attitude. Works well with colleagues and management.</td>
                            </tr>
                            <tr>
                                <td>Leadership</td>
                                <td>3.8</td>
                                <td>
                                    <div class="star-rating" data-rating="3.8"></div>
                                </td>
                                <td>Shows potential for leadership but needs development in decision-making and strategic planning.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Feedback Details -->
        <div class="panel">
            <div class="panel-header">
                <h3>Feedback Details</h3>
            </div>
            <div class="panel-body">
                <?php if (!empty($feedbackData)): ?>
                    <?php foreach ($feedbackData as $index => $feedback): ?>
                        <div class="feedback-card <?php echo $index > 0 ? 'mt-4' : ''; ?>">
                            <div class="feedback-header">
                                <div class="feedback-source">
                                    <h5><?php echo htmlspecialchars($feedback['reviewer']); ?></h5>
                                    <div class="relationship"><?php echo htmlspecialchars($feedback['relationship']); ?></div>
                                </div>
                                <div class="feedback-date">
                                    <?php echo date('M d, Y', strtotime($feedback['date'])); ?>
                                </div>
                            </div>
                            <div class="feedback-body">
                                <div class="feedback-ratings">
                                    <?php foreach ($feedback['ratings'] as $category => $rating): ?>
                                        <?php if ($rating !== null): ?>
                                            <div class="rating-group">
                                                <div class="category-name">
                                                    <?php 
                                                        switch ($category) {
                                                            case 'performance': echo 'Performance'; break;
                                                            case 'behavior': echo 'Behavior & Attitude'; break;
                                                            case 'leadership': echo 'Leadership'; break;
                                                            default: echo ucfirst($category);
                                                        }
                                                    ?>
                                                </div>
                                                <div class="rating-value">
                                                    <span><?php echo $rating; ?></span>
                                                    <div class="star-rating small" data-rating="<?php echo $rating; ?>"></div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                                <div class="feedback-comments">
                                    <h6>Comments</h6>
                                    <p><?php echo nl2br(htmlspecialchars($feedback['comments'])); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        No feedback has been submitted yet.
                    </div>
                <?php endif; ?>
            </div>
            <?php if ($employeeDetails['status'] === 'completed' || $employeeDetails['status'] === 'escalated'): ?>
            <div class="panel-footer text-end">
                <a href="<?php echo BASE_URL; ?>pages/performance/salary-review.php?appraisal_id=<?php echo $employeeDetails['id']; ?>" class="btn btn-success">
                    <i class="fa fa-dollar-sign"></i> Proceed to Salary Review
                </a>
            </div>
            <?php endif; ?>
        </div>
    <?php elseif ($action === 'edit' && $employeeDetails): ?>
        <!-- Edit/Add Feedback Form -->
        <div class="panel">
            <div class="panel-header">
                <h3>Performance Feedback Form</h3>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/performance/appraisals.php" method="post">
                <input type="hidden" name="action" value="save_review">
                <input type="hidden" name="appraisal_id" value="<?php echo $employeeDetails['id']; ?>">
                
                <div class="panel-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4>Employee Information</h4>
                            <table class="table">
                                <tr>
                                    <th width="40%">Employee ID</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['employee_id']); ?></td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['employee_name']); ?></td>
                                </tr>
                                <tr>
                                    <th>Position</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['position']); ?></td>
                                </tr>
                                <tr>
                                    <th>Department</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['department']); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h4>Review Information</h4>
                            <table class="table">
                                <tr>
                                    <th width="40%">Initiated By</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['initiated_by']); ?></td>
                                </tr>
                                <tr>
                                    <th>Initiated Date</th>
                                    <td><?php echo date('M d, Y', strtotime($employeeDetails['initiated_date'])); ?></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <?php
                                            switch($employeeDetails['status']) {
                                                case 'pending':
                                                    echo '<span class="badge bg-secondary">Pending</span>';
                                                    break;
                                                case 'in_progress':
                                                    echo '<span class="badge bg-info">In Progress</span>';
                                                    break;
                                                default:
                                                    echo '<span class="badge bg-secondary">Unknown</span>';
                                            }
                                        ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Performance Evaluation Form -->
                    <?php foreach ($kpiCategories as $categoryKey => $category): ?>
                        <div class="kpi-section mb-4">
                            <h4><?php echo htmlspecialchars($category['title']); ?></h4>
                            <div class="table-responsive">
                                <table class="table table-bordered rating-table">
                                    <thead>
                                        <tr>
                                            <th width="30%">Criteria</th>
                                            <th width="50%">Rating</th>
                                            <th>Comments</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($category['items'] as $itemKey => $itemName): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($itemName); ?></td>
                                                <td>
                                                    <div class="rating-selector">
                                                        <div class="rating-options">
                                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                                <div class="rating-option">
                                                                    <input type="radio" name="rating[<?php echo $categoryKey; ?>][<?php echo $itemKey; ?>]" 
                                                                           id="rating_<?php echo $categoryKey; ?>_<?php echo $itemKey; ?>_<?php echo $i; ?>" 
                                                                           value="<?php echo $i; ?>" 
                                                                           <?php echo $i === 3 ? 'checked' : ''; ?>>
                                                                    <label for="rating_<?php echo $categoryKey; ?>_<?php echo $itemKey; ?>_<?php echo $i; ?>">
                                                                        <?php echo $i; ?>
                                                                        <div class="rating-description">
                                                                            <?php
                                                                                switch($i) {
                                                                                    case 1: echo 'Poor'; break;
                                                                                    case 2: echo 'Below Average'; break;
                                                                                    case 3: echo 'Average'; break;
                                                                                    case 4: echo 'Good'; break;
                                                                                    case 5: echo 'Excellent'; break;
                                                                                }
                                                                            ?>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            <?php endfor; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <textarea name="comments[<?php echo $categoryKey; ?>][<?php echo $itemKey; ?>]" 
                                                              class="form-control" rows="2"></textarea>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <!-- Overall Comments -->
                    <div class="form-group mb-4">
                        <label for="overall_comments">Overall Comments</label>
                        <textarea name="overall_comments" id="overall_comments" class="form-control" rows="4"></textarea>
                    </div>
                    
                    <!-- Strengths and Areas for Improvement -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="strengths">Key Strengths</label>
                                <textarea name="strengths" id="strengths" class="form-control" rows="4"></textarea>
                                <small class="form-text text-muted">List the employee's main strengths and positive contributions.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="improvements">Areas for Improvement</label>
                                <textarea name="improvements" id="improvements" class="form-control" rows="4"></textarea>
                                <small class="form-text text-muted">List areas where the employee should focus on improving.</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="panel-footer text-end">
                    <button type="button" class="btn btn-secondary" onclick="location.href='<?php echo BASE_URL; ?>pages/performance/appraisals.php'">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Evaluation</button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">
            Invalid action or employee not found.
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Function to handle status filter change
    window.filterAppraisals = function(status) {
        window.location.href = '<?php echo BASE_URL; ?>pages/performance/appraisals.php?status=' + status;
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
    
    <?php if ($action === 'view' && $employeeDetails && ($employeeDetails['status'] === 'completed' || $employeeDetails['status'] === 'escalated')): ?>
    // Initialize performance chart
    const ctx = document.getElementById('performanceChart').getContext('2d');
    const performanceChart = new Chart(ctx, {
        type: 'radar',
        data: {
            labels: [
                'Technical Skills', 'Quality of Work', 'Productivity',
                'Problem Solving', 'Teamwork', 'Communication',
                'Attitude', 'Punctuality', 'Adaptability'
            ],
            datasets: [{
                label: 'Employee Performance',
                data: [4.5, 4.2, 4.0, 3.8, 4.7, 4.3, 4.5, 4.0, 3.9],
                backgroundColor: 'rgba(58, 134, 255, 0.2)',
                borderColor: 'rgba(58, 134, 255, 1)',
                pointBackgroundColor: 'rgba(58, 134, 255, 1)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgba(58, 134, 255, 1)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                r: {
                    angleLines: {
                        display: true
                    },
                    suggestedMin: 0,
                    suggestedMax: 5
                }
            }
        }
    });
    <?php endif; ?>
    
    
    if (employeeSelect && employeeIdInput) {
        employeeSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                // Extract employee ID from the option text (e.g., "Juan Cruz (200001)")
                const match = selectedOption.text.match(/\((\d+)\)/);
                if (match && match[1]) {
                    employeeIdInput.value = match[1];
                }
            } else {
                employeeIdInput.value = '';
            }
        });
    }
});
</script>

<?php include "includes/footer.php"; ?>