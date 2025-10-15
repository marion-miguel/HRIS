<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

/**
 * Performance Scorecards
 * 
 * Manages employee performance scorecard inputs and metrics
 * Includes field results, sales agent photos, IRA counts, checklist completion
 * 
 * @package HRIS
 * @subpackage Performance
 */

// Set page title and current menu item
$pageTitle = "Performance Scorecards";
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
$pageCss = ['forms', 'tables', 'performance', 'charts'];
$pageJs = ['performance', 'forms', 'charts'];

// Get the scorecard ID from the query string
$scorecardId = isset($_GET['id']) ? $_GET['id'] : '';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$employeeType = isset($_GET['type']) ? $_GET['type'] : '';

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_metrics':
                // In a real app, this would update the metrics in the database
                $successMessage = "Performance metrics updated successfully.";
                break;
            case 'upload_photos':
                // In a real app, this would process and store the uploaded photos
                $successMessage = "Sales agent photos uploaded successfully.";
                break;
            case 'update_checklist':
                // In a real app, this would update the checklist completion status
                $successMessage = "Admin checklist updated successfully.";
                break;
        }
    }
}

// Include header
include "includes/header.php";

// Sample data - in a real app, this would come from your database
$employeeTypes = [
    'sales' => 'Sales Agents',
    'admin' => 'Administrative Staff',
    'operations' => 'Operations Staff',
    'finance' => 'Finance Staff',
    'management' => 'Management'
];

// Sample KPI data for each employee type
$kpiTemplates = [
    'sales' => [
        'daily_sales' => ['name' => 'Daily Sales', 'target' => '₱10,000', 'weight' => 30],
        'customer_acquisition' => ['name' => 'New Customers', 'target' => '5 per week', 'weight' => 20],
        'product_knowledge' => ['name' => 'Product Knowledge Test', 'target' => '90%', 'weight' => 15],
        'customer_feedback' => ['name' => 'Customer Satisfaction', 'target' => '4.5/5', 'weight' => 15],
        'compliance' => ['name' => 'Sales Process Compliance', 'target' => '95%', 'weight' => 10],
        'attendance' => ['name' => 'Attendance', 'target' => '98%', 'weight' => 10]
    ],
    'admin' => [
        'ira_count' => ['name' => 'IRA Processing', 'target' => '30 per day', 'weight' => 25],
        'document_accuracy' => ['name' => 'Document Accuracy', 'target' => '99%', 'weight' => 20],
        'checklist_completion' => ['name' => 'Daily Checklist Completion', 'target' => '100%', 'weight' => 20],
        'response_time' => ['name' => 'Response Time', 'target' => '< 4 hours', 'weight' => 15],
        'filing_organization' => ['name' => 'Filing Organization', 'target' => '100%', 'weight' => 10],
        'attendance' => ['name' => 'Attendance', 'target' => '98%', 'weight' => 10]
    ],
    'operations' => [
        'productivity' => ['name' => 'Productivity', 'target' => '95%', 'weight' => 25],
        'error_rate' => ['name' => 'Error Rate', 'target' => '< 1%', 'weight' => 20],
        'process_improvements' => ['name' => 'Process Improvements', 'target' => '2 per quarter', 'weight' => 15],
        'task_completion' => ['name' => 'Task Completion', 'target' => '100%', 'weight' => 15],
        'safety_compliance' => ['name' => 'Safety Compliance', 'target' => '100%', 'weight' => 15],
        'attendance' => ['name' => 'Attendance', 'target' => '98%', 'weight' => 10]
    ],
    'finance' => [
        'reporting_accuracy' => ['name' => 'Reporting Accuracy', 'target' => '100%', 'weight' => 30],
        'budget_variance' => ['name' => 'Budget Variance', 'target' => '< 2%', 'weight' => 25],
        'processing_time' => ['name' => 'Transaction Processing Time', 'target' => '< 1 day', 'weight' => 15],
        'compliance' => ['name' => 'Financial Compliance', 'target' => '100%', 'weight' => 15],
        'audit_findings' => ['name' => 'Audit Findings', 'target' => '0', 'weight' => 10],
        'attendance' => ['name' => 'Attendance', 'target' => '98%', 'weight' => 5]
    ],
    'management' => [
        'team_performance' => ['name' => 'Team Performance', 'target' => '> 90%', 'weight' => 30],
        'budget_management' => ['name' => 'Budget Management', 'target' => '100%', 'weight' => 20],
        'employee_satisfaction' => ['name' => 'Employee Satisfaction', 'target' => '> 4.2/5', 'weight' => 15],
        'project_completion' => ['name' => 'Project Completion', 'target' => '100%', 'weight' => 15],
        'strategic_initiatives' => ['name' => 'Strategic Initiatives', 'target' => '3 per year', 'weight' => 10],
        'leadership_development' => ['name' => 'Leadership Development', 'target' => '4 sessions per year', 'weight' => 10]
    ]
];

// Sample employees
$employees = [
    [
        'id' => '200001',
        'name' => 'Juan Cruz',
        'position' => 'Sales Representative',
        'department' => 'Sales',
        'location' => 'AMC NE',
        'type' => 'sales',
        'metrics' => [
            'daily_sales' => ['current' => '₱9,500', 'achievement' => '95%'],
            'customer_acquisition' => ['current' => '4 per week', 'achievement' => '80%'],
            'product_knowledge' => ['current' => '85%', 'achievement' => '94%'],
            'customer_feedback' => ['current' => '4.3/5', 'achievement' => '96%'],
            'compliance' => ['current' => '90%', 'achievement' => '95%'],
            'attendance' => ['current' => '97%', 'achievement' => '99%']
        ],
        'overall_score' => 92
    ],
    [
        'id' => '200042',
        'name' => 'Maria Santos',
        'position' => 'Admin Assistant',
        'department' => 'Admin',
        'location' => 'CAO',
        'type' => 'admin',
        'metrics' => [
            'ira_count' => ['current' => '28 per day', 'achievement' => '93%'],
            'document_accuracy' => ['current' => '98%', 'achievement' => '99%'],
            'checklist_completion' => ['current' => '95%', 'achievement' => '95%'],
            'response_time' => ['current' => '3.5 hours', 'achievement' => '100%'],
            'filing_organization' => ['current' => '98%', 'achievement' => '98%'],
            'attendance' => ['current' => '99%', 'achievement' => '101%']
        ],
        'overall_score' => 97
    ],
    [
        'id' => '800015',
        'name' => 'Carlos Reyes',
        'position' => 'Finance Analyst',
        'department' => 'Finance',
        'location' => 'CAO',
        'type' => 'finance',
        'metrics' => [
            'reporting_accuracy' => ['current' => '99.5%', 'achievement' => '99.5%'],
            'budget_variance' => ['current' => '1.5%', 'achievement' => '103%'],
            'processing_time' => ['current' => '0.8 days', 'achievement' => '105%'],
            'compliance' => ['current' => '100%', 'achievement' => '100%'],
            'audit_findings' => ['current' => '0', 'achievement' => '100%'],
            'attendance' => ['current' => '98%', 'achievement' => '100%']
        ],
        'overall_score' => 101
    ],
    [
        'id' => '200105',
        'name' => 'Ana Lim',
        'position' => 'Operations Supervisor',
        'department' => 'Operations',
        'location' => 'AMC NE',
        'type' => 'management',
        'metrics' => [
            'team_performance' => ['current' => '88%', 'achievement' => '98%'],
            'budget_management' => ['current' => '98%', 'achievement' => '98%'],
            'employee_satisfaction' => ['current' => '4.0/5', 'achievement' => '95%'],
            'project_completion' => ['current' => '100%', 'achievement' => '100%'],
            'strategic_initiatives' => ['current' => '2 per year', 'achievement' => '67%'],
            'leadership_development' => ['current' => '4 sessions per year', 'achievement' => '100%']
        ],
        'overall_score' => 94
    ],
    [
        'id' => '200078',
        'name' => 'Miguel Tan',
        'position' => 'Operations Staff',
        'department' => 'Operations',
        'location' => 'CAO',
        'type' => 'operations',
        'metrics' => [
            'productivity' => ['current' => '92%', 'achievement' => '97%'],
            'error_rate' => ['current' => '0.8%', 'achievement' => '105%'],
            'process_improvements' => ['current' => '2 per quarter', 'achievement' => '100%'],
            'task_completion' => ['current' => '98%', 'achievement' => '98%'],
            'safety_compliance' => ['current' => '100%', 'achievement' => '100%'],
            'attendance' => ['current' => '96%', 'achievement' => '98%']
        ],
        'overall_score' => 99
    ]
];

// Filter employees by type if provided
$filteredEmployees = $employees;
if ($employeeType && array_key_exists($employeeType, $employeeTypes)) {
    $filteredEmployees = array_filter($employees, function($employee) use ($employeeType) {
        return $employee['type'] === $employeeType;
    });
}

// Get employee details if ID is provided
$employeeDetails = null;
if ($scorecardId) {
    foreach ($employees as $employee) {
        if ($employee['id'] === $scorecardId) {
            $employeeDetails = $employee;
            break;
        }
    }
}

// Sample checklist data for admin staff
$adminChecklists = [
    'daily' => [
        ['id' => 1, 'task' => 'Process all incoming IRAs', 'status' => 'completed', 'priority' => 'high'],
        ['id' => 2, 'task' => 'Update employee attendance records', 'status' => 'completed', 'priority' => 'high'],
        ['id' => 3, 'task' => 'Process leave applications', 'status' => 'completed', 'priority' => 'medium'],
        ['id' => 4, 'task' => 'File daily reports', 'status' => 'completed', 'priority' => 'medium'],
        ['id' => 5, 'task' => 'Respond to employee inquiries', 'status' => 'in_progress', 'priority' => 'medium'],
        ['id' => 6, 'task' => 'Prepare meeting rooms', 'status' => 'pending', 'priority' => 'low'],
        ['id' => 7, 'task' => 'Update department bulletin board', 'status' => 'completed', 'priority' => 'low']
    ],
    'weekly' => [
        ['id' => 8, 'task' => 'Generate weekly attendance summary', 'status' => 'completed', 'priority' => 'high'],
        ['id' => 9, 'task' => 'Process expense claims', 'status' => 'in_progress', 'priority' => 'high'],
        ['id' => 10, 'task' => 'Update payroll adjustments', 'status' => 'pending', 'priority' => 'high'],
        ['id' => 11, 'task' => 'Coordinate department meetings', 'status' => 'completed', 'priority' => 'medium'],
        ['id' => 12, 'task' => 'Maintain office supplies inventory', 'status' => 'completed', 'priority' => 'medium']
    ],
    'monthly' => [
        ['id' => 13, 'task' => 'Generate monthly attendance report', 'status' => 'pending', 'priority' => 'high'],
        ['id' => 14, 'task' => 'Process government contributions', 'status' => 'pending', 'priority' => 'high'],
        ['id' => 15, 'task' => 'Update employee records', 'status' => 'pending', 'priority' => 'medium'],
        ['id' => 16, 'task' => 'Organize file archives', 'status' => 'pending', 'priority' => 'low']
    ]
];

// Sample sales metrics for daily tracking
$salesPerformance = [
    'daily' => [
        '2025-09-22' => ['sales' => 9800, 'target' => 10000, 'customers' => 12],
        '2025-09-23' => ['sales' => 10500, 'target' => 10000, 'customers' => 14],
        '2025-09-24' => ['sales' => 8500, 'target' => 10000, 'customers' => 9],
        '2025-09-25' => ['sales' => 9200, 'target' => 10000, 'customers' => 11],
        '2025-09-26' => ['sales' => 11200, 'target' => 10000, 'customers' => 16],
        '2025-09-27' => ['sales' => 8700, 'target' => 10000, 'customers' => 10],
        '2025-09-28' => ['sales' => 7500, 'target' => 10000, 'customers' => 8]
    ],
    'monthly' => [
        'Jan' => ['sales' => 210000, 'target' => 200000, 'customers' => 245],
        'Feb' => ['sales' => 190000, 'target' => 200000, 'customers' => 228],
        'Mar' => ['sales' => 215000, 'target' => 200000, 'customers' => 252],
        'Apr' => ['sales' => 205000, 'target' => 200000, 'customers' => 240],
        'May' => ['sales' => 225000, 'target' => 220000, 'customers' => 260],
        'Jun' => ['sales' => 230000, 'target' => 220000, 'customers' => 265],
        'Jul' => ['sales' => 240000, 'target' => 220000, 'customers' => 275],
        'Aug' => ['sales' => 235000, 'target' => 220000, 'customers' => 270],
        'Sep' => ['sales' => 215000, 'target' => 220000, 'customers' => 250]
    ]
];

// Sample photo submissions for sales agents
$photoSubmissions = [
    ['date' => '2025-09-22', 'time' => '09:15 AM', 'location' => 'Mall Entrance', 'status' => 'Approved'],
    ['date' => '2025-09-22', 'time' => '02:30 PM', 'location' => 'Food Court', 'status' => 'Approved'],
    ['date' => '2025-09-23', 'time' => '10:00 AM', 'location' => 'Department Store', 'status' => 'Rejected', 'reason' => 'No timestamp visible'],
    ['date' => '2025-09-23', 'time' => '03:45 PM', 'location' => 'Main Entrance', 'status' => 'Approved'],
    ['date' => '2025-09-24', 'time' => '11:20 AM', 'location' => 'Electronics Section', 'status' => 'Approved'],
    ['date' => '2025-09-25', 'time' => '09:30 AM', 'location' => 'Parking Area', 'status' => 'Pending'],
    ['date' => '2025-09-26', 'time' => '01:15 PM', 'location' => 'Cinema Area', 'status' => 'Approved']
];

// Function to calculate checklist completion
function calculateChecklistCompletion($checklist) {
    $totalTasks = count($checklist);
    $completedTasks = count(array_filter($checklist, function($task) {
        return $task['status'] === 'completed';
    }));
    
    return [
        'total' => $totalTasks,
        'completed' => $completedTasks,
        'percentage' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0
    ];
}
?>

<div class="page-content">
    <!-- Page header -->
    <div class="page-header">
        <h1><i class="fa fa-chart-pie"></i> Performance Scorecards</h1>
        <div class="header-actions">
            <?php if ($action === 'view' && $employeeDetails): ?>
                <button class="btn btn-secondary" onclick="location.href='<?php echo BASE_URL; ?>pages/performance/scorecards.php'">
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
        <!-- Employee Type Filter -->
        <div class="filter-bar">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h4>Employee Type Filter</h4>
                    <div class="btn-group mb-3">
                        <a href="<?php echo BASE_URL; ?>pages/performance/scorecards.php" class="btn btn-outline-primary <?php echo $employeeType === '' ? 'active' : ''; ?>">All Types</a>
                        <?php foreach ($employeeTypes as $type => $label): ?>
                            <a href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?type=<?php echo $type; ?>" class="btn btn-outline-primary <?php echo $employeeType === $type ? 'active' : ''; ?>">
                                <?php echo $label; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="search">Search Employee</label>
                        <div class="input-group">
                            <input type="text" id="search" class="form-control" placeholder="Search by name or ID...">
                            <button type="button" class="btn btn-primary">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Performance Scorecards Table -->
        <div class="panel">
            <div class="panel-header">
                <h3><?php echo $employeeType ? $employeeTypes[$employeeType] : 'All Employees'; ?> Performance Scorecards</h3>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Location</th>
                                <th>Overall Score</th>
                                <th>Performance Level</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($filteredEmployees) > 0): ?>
                                <?php foreach ($filteredEmployees as $employee): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($employee['id']); ?></td>
                                        <td><?php echo htmlspecialchars($employee['name']); ?></td>
                                        <td><?php echo htmlspecialchars($employee['position']); ?></td>
                                        <td><?php echo htmlspecialchars($employee['department']); ?></td>
                                        <td><?php echo htmlspecialchars($employee['location']); ?></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar <?php 
                                                    if ($employee['overall_score'] >= 95) echo 'bg-success';
                                                    elseif ($employee['overall_score'] >= 85) echo 'bg-primary';
                                                    elseif ($employee['overall_score'] >= 75) echo 'bg-info';
                                                    elseif ($employee['overall_score'] >= 65) echo 'bg-warning';
                                                    else echo 'bg-danger';
                                                ?>" role="progressbar" 
                                                    style="width: <?php echo min($employee['overall_score'], 100); ?>%;" 
                                                    aria-valuenow="<?php echo $employee['overall_score']; ?>" 
                                                    aria-valuemin="0" 
                                                    aria-valuemax="100">
                                                    <?php echo $employee['overall_score']; ?>%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                                if ($employee['overall_score'] >= 95) {
                                                    echo '<span class="badge bg-success">Excellent</span>';
                                                } elseif ($employee['overall_score'] >= 85) {
                                                    echo '<span class="badge bg-primary">Very Good</span>';
                                                } elseif ($employee['overall_score'] >= 75) {
                                                    echo '<span class="badge bg-info">Good</span>';
                                                } elseif ($employee['overall_score'] >= 65) {
                                                    echo '<span class="badge bg-warning">Average</span>';
                                                } else {
                                                    echo '<span class="badge bg-danger">Needs Improvement</span>';
                                                }
                                            ?>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?action=view&id=<?php echo $employee['id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fa fa-eye"></i> View
                                                </a>
                                                <button type="button" class="btn btn-sm btn-secondary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <span class="visually-hidden">Toggle Dropdown</span>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?action=update&id=<?php echo $employee['id']; ?>">Update Metrics</a></li>
                                                    <?php if ($employee['type'] === 'sales'): ?>
                                                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?action=photos&id=<?php echo $employee['id']; ?>">Manage Photos</a></li>
                                                    <?php endif; ?>
                                                    <?php if ($employee['type'] === 'admin'): ?>
                                                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?action=checklist&id=<?php echo $employee['id']; ?>">Manage Checklist</a></li>
                                                    <?php endif; ?>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>pages/performance/appraisals.php?employee_id=<?php echo $employee['id']; ?>">Start Appraisal</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No employees found for the selected type.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php elseif ($action === 'view' && $employeeDetails): ?>
        <!-- View Scorecard Details -->
        <div class="panel mb-4">
            <div class="panel-header">
                <h3>Performance Scorecard: <?php echo htmlspecialchars($employeeDetails['name']); ?></h3>
                <div class="badge <?php 
                    if ($employeeDetails['overall_score'] >= 95) echo 'bg-success';
                    elseif ($employeeDetails['overall_score'] >= 85) echo 'bg-primary';
                    elseif ($employeeDetails['overall_score'] >= 75) echo 'bg-info';
                    elseif ($employeeDetails['overall_score'] >= 65) echo 'bg-warning';
                    else echo 'bg-danger';
                ?> p-2">
                    Overall Score: <?php echo $employeeDetails['overall_score']; ?>%
                </div>
            </div>
            <div class="panel-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h4>Employee Information</h4>
                        <table class="table">
                            <tr>
                                <th width="40%">Employee ID</th>
                                <td><?php echo htmlspecialchars($employeeDetails['id']); ?></td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td><?php echo htmlspecialchars($employeeDetails['name']); ?></td>
                            </tr>
                            <tr>
                                <th>Position</th>
                                <td><?php echo htmlspecialchars($employeeDetails['position']); ?></td>
                            </tr>
                            <tr>
                                <th>Department</th>
                                <td><?php echo htmlspecialchars($employeeDetails['department']); ?></td>
                            </tr>
                            <tr>
                                <th>Location</th>
                                <td><?php echo htmlspecialchars($employeeDetails['location']); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4>Performance Summary</h4>
                        <div class="performance-summary">
                            <canvas id="performanceChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                
                <h4>Key Performance Indicators</h4>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>KPI</th>
                                <th>Target</th>
                                <th>Current</th>
                                <th>Achievement</th>
                                <th>Weight</th>
                                <th>Weighted Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $kpiTemplate = $kpiTemplates[$employeeDetails['type']];
                            foreach ($employeeDetails['metrics'] as $metricKey => $metric): 
                                $kpi = $kpiTemplate[$metricKey];
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($kpi['name']); ?></td>
                                    <td><?php echo htmlspecialchars($kpi['target']); ?></td>
                                    <td><?php echo htmlspecialchars($metric['current']); ?></td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar <?php 
                                                $achievement = floatval(str_replace('%', '', $metric['achievement']));
                                                if ($achievement >= 100) echo 'bg-success';
                                                elseif ($achievement >= 90) echo 'bg-primary';
                                                elseif ($achievement >= 80) echo 'bg-info';
                                                elseif ($achievement >= 70) echo 'bg-warning';
                                                else echo 'bg-danger';
                                            ?>" role="progressbar" 
                                                style="width: <?php echo min($achievement, 100); ?>%;" 
                                                aria-valuenow="<?php echo $achievement; ?>" 
                                                aria-valuemin="0" 
                                                aria-valuemax="100">
                                                <?php echo $metric['achievement']; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo $kpi['weight']; ?>%</td>
                                    <td>
                                        <?php 
                                            $achievement = floatval(str_replace('%', '', $metric['achievement']));
                                            $weightedScore = ($achievement / 100) * $kpi['weight'];
                                            echo number_format($weightedScore, 1);
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if ($employeeDetails['type'] === 'sales'): ?>
                <!-- Sales Performance Charts -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h4>Daily Sales Performance (Last 7 Days)</h4>
                        <canvas id="dailySalesChart" height="250"></canvas>
                    </div>
                    <div class="col-md-6">
                        <h4>Monthly Sales Performance (Year to Date)</h4>
                        <canvas id="monthlySalesChart" height="250"></canvas>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <h4>Recent Photo Submissions</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Location</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($photoSubmissions as $photo): ?>
                                        <tr>
                                            <td><?php echo $photo['date']; ?></td>
                                            <td><?php echo $photo['time']; ?></td>
                                            <td><?php echo $photo['location']; ?></td>
                                            <td>
                                                <?php
                                                    if ($photo['status'] === 'Approved') {
                                                        echo '<span class="badge bg-success">Approved</span>';
                                                    } elseif ($photo['status'] === 'Rejected') {
                                                        echo '<span class="badge bg-danger">Rejected</span>';
                                                        if (isset($photo['reason'])) {
                                                            echo ' <small>(' . $photo['reason'] . ')</small>';
                                                        }
                                                    } else {
                                                        echo '<span class="badge bg-warning">Pending</span>';
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-primary view-photo-btn">
                                                    <i class="fa fa-eye"></i> View
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if ($employeeDetails['type'] === 'admin'): ?>
                <!-- Admin Checklist -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h4>Task Completion</h4>
                        <div class="row">
                            <?php 
                            foreach ($adminChecklists as $period => $checklist) {
                                $completion = calculateChecklistCompletion($checklist);
                            ?>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5><?php echo ucfirst($period); ?> Checklist</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="checklist-chart">
                                                    <canvas id="checklist<?php echo ucfirst($period); ?>Chart" width="100" height="100"></canvas>
                                                </div>
                                                <div class="checklist-stats ms-3">
                                                    <div class="completion-rate">
                                                        <span class="h4"><?php echo $completion['percentage']; ?>%</span> Complete
                                                    </div>
                                                    <div class="task-count">
                                                        <?php echo $completion['completed']; ?> of <?php echo $completion['total']; ?> tasks
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer text-center">
                                    </div>
                                </div>
                                
                                <!-- Checklist Modal -->
                                <div class="modal fade" id="checklistModal<?php echo ucfirst($period); ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"><?php echo ucfirst($period); ?> Checklist</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>Task</th>
                                                                <th>Priority</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($checklist as $task): ?>
                                                                <tr>
                                                                    <td><?php echo $task['task']; ?></td>
                                                                    <td>
                                                                        <?php
                                                                            if ($task['priority'] === 'high') {
                                                                                echo '<span class="badge bg-danger">High</span>';
                                                                            } elseif ($task['priority'] === 'medium') {
                                                                                echo '<span class="badge bg-warning">Medium</span>';
                                                                            } else {
                                                                                echo '<span class="badge bg-info">Low</span>';
                                                                            }
                                                                        ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php
                                                                            if ($task['status'] === 'completed') {
                                                                                echo '<span class="badge bg-success">Completed</span>';
                                                                            } elseif ($task['status'] === 'in_progress') {
                                                                                echo '<span class="badge bg-primary">In Progress</span>';
                                                                            } else {
                                                                                echo '<span class="badge bg-secondary">Pending</span>';
                                                                            }
                                                                        ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <a href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?action=checklist&id=<?php echo $employeeDetails['id']; ?>" class="btn btn-primary">Update Checklist</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <h4>IRA Processing Performance</h4>
                        <canvas id="iraProcessingChart" height="200"></canvas>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="panel-footer">
                <a href="<?php echo BASE_URL; ?>pages/performance/scorecards.php" class="btn btn-secondary">Back to List</a>
                <a href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?action=update&id=<?php echo $employeeDetails['id']; ?>" class="btn btn-primary">Update Metrics</a>
                <?php if ($employeeDetails['type'] === 'sales'): ?>
                <a href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?action=photos&id=<?php echo $employeeDetails['id']; ?>" class="btn btn-info">Manage Photos</a>
                <?php endif; ?>
                <?php if ($employeeDetails['type'] === 'admin'): ?>
                <a href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?action=checklist&id=<?php echo $employeeDetails['id']; ?>" class="btn btn-info">Manage Checklist</a>
                <?php endif; ?>
            </div>
        </div>
    
    <?php elseif ($action === 'update' && $employeeDetails): ?>
        <!-- Update Metrics Form -->
        <div class="panel">
            <div class="panel-header">
                <h3>Update Performance Metrics</h3>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/performance/scorecards.php" method="post">
                <input type="hidden" name="action" value="update_metrics">
                <input type="hidden" name="employee_id" value="<?php echo $employeeDetails['id']; ?>">
                
                <div class="panel-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4>Employee Information</h4>
                            <table class="table">
                                <tr>
                                    <th width="40%">Employee ID</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['id']); ?></td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['name']); ?></td>
                                </tr>
                                <tr>
                                    <th>Position</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['position']); ?></td>
                                </tr>
                                <tr>
                                    <th>Department</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['department']); ?></td>
                                </tr>
                                <tr>
                                    <th>Location</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['location']); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle"></i> Update the current performance metrics for this employee. The system will automatically calculate the achievement percentage and overall score based on the values entered.
                            </div>
                        </div>
                    </div>
                    
                    <h4>Key Performance Indicators</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>KPI</th>
                                    <th>Target</th>
                                    <th>Current Value</th>
                                    <th>Achievement</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $kpiTemplate = $kpiTemplates[$employeeDetails['type']];
                                foreach ($employeeDetails['metrics'] as $metricKey => $metric): 
                                    $kpi = $kpiTemplate[$metricKey];
                                ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($kpi['name']); ?>
                                            <div class="text-muted small">Weight: <?php echo $kpi['weight']; ?>%</div>
                                        </td>
                                        <td><?php echo htmlspecialchars($kpi['target']); ?></td>
                                        <td>
                                            <input type="text" name="metrics[<?php echo $metricKey; ?>][current]" class="form-control" value="<?php echo htmlspecialchars($metric['current']); ?>" required>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input type="number" name="metrics[<?php echo $metricKey; ?>][achievement]" class="form-control" value="<?php echo floatval(str_replace('%', '', $metric['achievement'])); ?>" min="0" max="150" required>
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="overall_score">Overall Score</label>
                                <div class="input-group">
                                    <input type="number" id="overall_score" name="overall_score" class="form-control" value="<?php echo $employeeDetails['overall_score']; ?>" min="0" max="150" required>
                                    <span class="input-group-text">%</span>
                                </div>
                                <small class="form-text text-muted">You can adjust the overall score or leave it to be auto-calculated.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="comments">Comments</label>
                                <textarea id="comments" name="comments" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="panel-footer">
                    <a href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?action=view&id=<?php echo $employeeDetails['id']; ?>" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Metrics</button>
                </div>
            </form>
        </div>
    
    <?php elseif ($action === 'photos' && $employeeDetails): ?>
        <!-- Sales Agent Photos Management -->
        <div class="panel">
            <div class="panel-header">
                <h3>Sales Agent Photos</h3>
            </div>
            <div class="panel-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h4>Employee Information</h4>
                        <table class="table">
                            <tr>
                                <th width="40%">Employee ID</th>
                                <td><?php echo htmlspecialchars($employeeDetails['id']); ?></td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td><?php echo htmlspecialchars($employeeDetails['name']); ?></td>
                            </tr>
                            <tr>
                                <th>Position</th>
                                <td><?php echo htmlspecialchars($employeeDetails['position']); ?></td>
                            </tr>
                            <tr>
                                <th>Location</th>
                                <td><?php echo htmlspecialchars($employeeDetails['location']); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4>Upload New Photos</h4>
                        <form action="<?php echo BASE_URL; ?>pages/performance/scorecards.php" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="upload_photos">
                            <input type="hidden" name="employee_id" value="<?php echo $employeeDetails['id']; ?>">
                            
                            <div class="form-group mb-3">
                                <label for="photo_date">Date</label>
                                <input type="date" id="photo_date" name="photo_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="photo_location">Location</label>
                                <input type="text" id="photo_location" name="photo_location" class="form-control" placeholder="e.g., Mall Entrance, Food Court" required>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="photo_file">Photo (with timestamp)</label>
                                <input type="file" id="photo_file" name="photo_file" class="form-control" accept="image/*" required>
                                <small class="form-text text-muted">Photo must clearly show the agent at the specified location with visible timestamp.</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="photo_notes">Notes</label>
                                <textarea id="photo_notes" name="photo_notes" class="form-control" rows="2"></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary mt-3">Upload Photo</button>
                        </form>
                    </div>
                </div>
                
                <h4>Submitted Photos</h4>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($photoSubmissions as $photo): ?>
                                <tr>
                                    <td><?php echo $photo['date']; ?></td>
                                    <td><?php echo $photo['time']; ?></td>
                                    <td><?php echo $photo['location']; ?></td>
                                    <td>
                                        <?php
                                            if ($photo['status'] === 'Approved') {
                                                echo '<span class="badge bg-success">Approved</span>';
                                            } elseif ($photo['status'] === 'Rejected') {
                                                echo '<span class="badge bg-danger">Rejected</span>';
                                                if (isset($photo['reason'])) {
                                                    echo ' <small>(' . $photo['reason'] . ')</small>';
                                                }
                                            } else {
                                                echo '<span class="badge bg-warning">Pending</span>';
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-outline-primary view-photo-btn">
                                                <i class="fa fa-eye"></i> View
                                            </button>
                                            <?php if ($photo['status'] === 'Pending'): ?>
                                                <button type="button" class="btn btn-sm btn-outline-success" onclick="approvePhoto('<?php echo $photo['date']; ?>', '<?php echo $photo['time']; ?>')">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectPhotoModal" onclick="setRejectPhotoDetails('<?php echo $photo['date']; ?>', '<?php echo $photo['time']; ?>')">
                                                    <i class="fa fa-times"></i>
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
            
            <div class="panel-footer">
                <a href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?action=view&id=<?php echo $employeeDetails['id']; ?>" class="btn btn-secondary">Back to Scorecard</a>
            </div>
        </div>
        
        <!-- Reject Photo Modal -->
        <div class="modal fade" id="rejectPhotoModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Reject Photo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="rejectPhotoForm" action="<?php echo BASE_URL; ?>pages/performance/scorecards.php" method="post">
                        <input type="hidden" name="action" value="reject_photo">
                        <input type="hidden" name="employee_id" value="<?php echo $employeeDetails['id']; ?>">
                        <input type="hidden" name="photo_date" id="reject_photo_date">
                        <input type="hidden" name="photo_time" id="reject_photo_time">
                        
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="rejection_reason">Reason for Rejection</label>
                                <textarea id="rejection_reason" name="rejection_reason" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Reject Photo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    
    <?php elseif ($action === 'checklist' && $employeeDetails): ?>
        <!-- Admin Checklist Management -->
        <div class="panel">
            <div class="panel-header">
                <h3>Admin Checklist Management</h3>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/performance/scorecards.php" method="post">
                <input type="hidden" name="action" value="update_checklist">
                <input type="hidden" name="employee_id" value="<?php echo $employeeDetails['id']; ?>">
                
                <div class="panel-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4>Employee Information</h4>
                            <table class="table">
                                <tr>
                                    <th width="40%">Employee ID</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['id']); ?></td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['name']); ?></td>
                                </tr>
                                <tr>
                                    <th>Position</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['position']); ?></td>
                                </tr>
                                <tr>
                                    <th>Location</th>
                                    <td><?php echo htmlspecialchars($employeeDetails['location']); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle"></i> Update the completion status of each task in the checklists. The completion percentage is automatically calculated and affects the employee's performance score.
                            </div>
                        </div>
                    </div>
                    
                    <ul class="nav nav-tabs mb-3" id="checklistTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="daily-tab" data-bs-toggle="tab" data-bs-target="#daily" type="button" role="tab" aria-controls="daily" aria-selected="true">Daily Checklist</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="weekly-tab" data-bs-toggle="tab" data-bs-target="#weekly" type="button" role="tab" aria-controls="weekly" aria-selected="false">Weekly Checklist</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly" type="button" role="tab" aria-controls="monthly" aria-selected="false">Monthly Checklist</button>
                        </li>
                    </ul>
                    
                    <div class="tab-content" id="checklistTabsContent">
                        <?php foreach ($adminChecklists as $period => $checklist): ?>
                            <div class="tab-pane fade <?php echo $period === 'daily' ? 'show active' : ''; ?>" id="<?php echo $period; ?>" role="tabpanel" aria-labelledby="<?php echo $period; ?>-tab">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Task</th>
                                                <th>Priority</th>
                                                <th>Status</th>
                                                <th>Notes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($checklist as $taskIndex => $task): ?>
                                                <tr>
                                                    <td><?php echo $task['task']; ?></td>
                                                    <td>
                                                        <?php
                                                            if ($task['priority'] === 'high') {
                                                                echo '<span class="badge bg-danger">High</span>';
                                                            } elseif ($task['priority'] === 'medium') {
                                                                echo '<span class="badge bg-warning">Medium</span>';
                                                            } else {
                                                                echo '<span class="badge bg-info">Low</span>';
                                                            }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <select name="checklist[<?php echo $period; ?>][<?php echo $taskIndex; ?>][status]" class="form-select">
                                                            <option value="pending" <?php echo $task['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                            <option value="in_progress" <?php echo $task['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                                            <option value="completed" <?php echo $task['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="checklist[<?php echo $period; ?>][<?php echo $taskIndex; ?>][notes]" class="form-control" placeholder="Add notes...">
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="panel-footer">
                    <a href="<?php echo BASE_URL; ?>pages/performance/scorecards.php?action=view&id=<?php echo $employeeDetails['id']; ?>" class="btn btn-secondary">Back to Scorecard</a>
                    <button type="submit" class="btn btn-primary">Update Checklists</button>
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
    <?php if ($action === 'view' && $employeeDetails): ?>
    // Performance Chart
    const ctx = document.getElementById('performanceChart').getContext('2d');
    const performanceChart = new Chart(ctx, {
        type: 'radar',
        data: {
            labels: [
                <?php 
                $kpiTemplate = $kpiTemplates[$employeeDetails['type']];
                foreach ($kpiTemplate as $key => $kpi): 
                    echo "'" . $kpi['name'] . "', ";
                endforeach; 
                ?>
            ],
            datasets: [{
                label: 'Achievement (%)',
                data: [
                    <?php 
                    foreach ($employeeDetails['metrics'] as $key => $metric): 
                        echo floatval(str_replace('%', '', $metric['achievement'])) . ', ';
                    endforeach; 
                    ?>
                ],
                fill: true,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgba(54, 162, 235, 1)'
            }]
        },
        options: {
            elements: {
                line: {
                    borderWidth: 3
                }
            },
            scales: {
                r: {
                    angleLines: {
                        display: true
                    },
                    suggestedMin: 0,
                    suggestedMax: 120,
                    ticks: {
                        stepSize: 20
                    }
                }
            }
        }
    });
    
    <?php if ($employeeDetails['type'] === 'sales'): ?>
    // Daily Sales Chart
    const dailySalesCtx = document.getElementById('dailySalesChart').getContext('2d');
    const dailySalesChart = new Chart(dailySalesCtx, {
        type: 'bar',
        data: {
            labels: [
                <?php 
                foreach (array_keys($salesPerformance['daily']) as $date): 
                    echo "'" . date('M d', strtotime($date)) . "', ";
                endforeach; 
                ?>
            ],
            datasets: [{
                label: 'Sales',
                data: [
                    <?php 
                    foreach ($salesPerformance['daily'] as $data): 
                        echo $data['sales'] . ', ';
                    endforeach; 
                    ?>
                ],
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }, {
                label: 'Target',
                data: [
                    <?php 
                    foreach ($salesPerformance['daily'] as $data): 
                        echo $data['target'] . ', ';
                    endforeach; 
                    ?>
                ],
                type: 'line',
                fill: false,
                backgroundColor: 'rgba(255, 99, 132, 0.5)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderDash: [5, 5],
                borderWidth: 2
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    
    // Monthly Sales Chart
    const monthlySalesCtx = document.getElementById('monthlySalesChart').getContext('2d');
    const monthlySalesChart = new Chart(monthlySalesCtx, {
        type: 'line',
        data: {
            labels: [
                <?php 
                foreach (array_keys($salesPerformance['monthly']) as $month): 
                    echo "'" . $month . "', ";
                endforeach; 
                ?>
            ],
            datasets: [{
                label: 'Sales',
                data: [
                    <?php 
                    foreach ($salesPerformance['monthly'] as $data): 
                        echo $data['sales'] . ', ';
                    endforeach; 
                    ?>
                ],
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                fill: true,
                tension: 0.1
            }, {
                label: 'Target',
                data: [
                    <?php 
                    foreach ($salesPerformance['monthly'] as $data): 
                        echo $data['target'] . ', ';
                    endforeach; 
                    ?>
                ],
                backgroundColor: 'rgba(255, 99, 132, 0)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderDash: [5, 5],
                borderWidth: 2,
                fill: false
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: false
                }
            }
        }
    });
    <?php endif; ?>
    
    <?php if ($employeeDetails['type'] === 'admin'): ?>
    // Checklist Charts
    <?php foreach ($adminChecklists as $period => $checklist): ?>
        <?php $completion = calculateChecklistCompletion($checklist); ?>
        const <?php echo $period; ?>ChartCtx = document.getElementById('checklist<?php echo ucfirst($period); ?>Chart').getContext('2d');
        const <?php echo $period; ?>Chart = new Chart(<?php echo $period; ?>ChartCtx, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'Pending'],
                datasets: [{
                    data: [<?php echo $completion['completed']; ?>, <?php echo $completion['total'] - $completion['completed']; ?>],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(201, 203, 207, 0.7)'
                    ],
                    borderColor: [
                        'rgba(75, 192, 192, 1)',
                        'rgba(201, 203, 207, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    <?php endforeach; ?>
    
    // IRA Processing Chart
    const iraCtx = document.getElementById('iraProcessingChart').getContext('2d');
    const iraChart = new Chart(iraCtx, {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'IRAs Processed',
                data: [32, 29, 31, 33, 27, 18, 0],
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }, {
                label: 'Target',
                data: [30, 30, 30, 30, 30, 20, 0],
                type: 'line',
                fill: false,
                backgroundColor: 'rgba(255, 99, 132, 0.5)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderDash: [5, 5],
                borderWidth: 2
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    <?php endif; ?>
    <?php endif; ?>
    
    // Function to set photo details for rejection
    window.setRejectPhotoDetails = function(date, time) {
        document.getElementById('reject_photo_date').value = date;
        document.getElementById('reject_photo_time').value = time;
    };
    
    // Function to approve photo
    window.approvePhoto = function(date, time) {
        if (confirm('Are you sure you want to approve this photo?')) {
            // In a real app, this would submit a form or make an AJAX request
            alert('Photo approved successfully.');
            location.reload();
        }
    };
});
</script>

<?php include "includes/footer.php"; ?>