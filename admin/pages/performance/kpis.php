<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}
/**
 * KPI Management
 * 
 * Manages Key Performance Indicators (KPIs) for different departments and positions
 * Allows creating, editing, and managing performance metrics
 * 
 * @package HRIS
 * @subpackage Performance
 */

// Set page title and current menu item
$pageTitle = "KPI Management";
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

// Get the selected department and position from the query string
$selectedDepartment = isset($_GET['department']) ? $_GET['department'] : '';
$selectedPosition = isset($_GET['position']) ? $_GET['position'] : '';
$selectedKpiId = isset($_GET['kpi_id']) ? $_GET['kpi_id'] : '';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

// Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create_kpi':
                // In a real app, this would save to the database
                $successMessage = "New KPI created successfully.";
                break;
            case 'update_kpi':
                // In a real app, this would update the KPI in the database
                $successMessage = "KPI updated successfully.";
                break;
            case 'delete_kpi':
                // In a real app, this would delete the KPI from the database
                $successMessage = "KPI deleted successfully.";
                break;
        }
    }
}

// Include header
include "includes/header.php";

// Sample data - in a real app, this would come from your database
$departments = [
    'sales' => 'Sales',
    'marketing' => 'Marketing',
    'finance' => 'Finance',
    'operations' => 'Operations',
    'it' => 'IT',
    'admin' => 'Admin',
    'logistics' => 'Logistics'
];

// Sample positions for each department
$positions = [
    'sales' => [
        'sales_representative' => 'Sales Representative',
        'sales_supervisor' => 'Sales Supervisor',
        'sales_manager' => 'Sales Manager'
    ],
    'marketing' => [
        'marketing_coordinator' => 'Marketing Coordinator',
        'marketing_specialist' => 'Marketing Specialist',
        'marketing_manager' => 'Marketing Manager'
    ],
    'finance' => [
        'finance_assistant' => 'Finance Assistant',
        'finance_analyst' => 'Finance Analyst',
        'finance_manager' => 'Finance Manager'
    ],
    'operations' => [
        'operations_staff' => 'Operations Staff',
        'operations_supervisor' => 'Operations Supervisor',
        'operations_manager' => 'Operations Manager'
    ],
    'it' => [
        'it_support' => 'IT Support',
        'it_specialist' => 'IT Specialist',
        'it_manager' => 'IT Manager'
    ],
    'admin' => [
        'admin_staff' => 'Admin Staff',
        'admin_supervisor' => 'Admin Supervisor',
        'admin_manager' => 'Admin Manager'
    ],
    'logistics' => [
        'logistics_coordinator' => 'Logistics Coordinator',
        'logistics_supervisor' => 'Logistics Supervisor',
        'logistics_manager' => 'Logistics Manager'
    ]
];

// Sample KPI categories
$kpiCategories = [
    'performance' => 'Performance',
    'behavior' => 'Behavior & Attitude',
    'leadership' => 'Leadership',
    'sales' => 'Sales Metrics',
    'financial' => 'Financial Metrics',
    'operational' => 'Operational Metrics'
];

// Sample KPI types
$kpiTypes = [
    'numeric' => 'Numeric (Target value)',
    'percentage' => 'Percentage',
    'rating' => 'Rating (1-5)',
    'boolean' => 'Yes/No Completion',
    'date' => 'Target Date'
];

// Sample KPIs
$kpis = [
    [
        'id' => 1,
        'name' => 'Sales Target Achievement',
        'department' => 'sales',
        'position' => 'sales_representative',
        'category' => 'performance',
        'type' => 'percentage',
        'target' => '100',
        'weight' => '30',
        'description' => 'Percentage of monthly sales target achieved',
        'calculation' => 'Actual sales / Target sales × 100%'
    ],
    [
        'id' => 2,
        'name' => 'Customer Acquisition',
        'department' => 'sales',
        'position' => 'sales_representative',
        'category' => 'sales',
        'type' => 'numeric',
        'target' => '10',
        'weight' => '20',
        'description' => 'Number of new customers acquired per month',
        'calculation' => 'Count of new customer accounts'
    ],
    [
        'id' => 3,
        'name' => 'Sales Conversion Rate',
        'department' => 'sales',
        'position' => 'sales_representative',
        'category' => 'performance',
        'type' => 'percentage',
        'target' => '30',
        'weight' => '15',
        'description' => 'Percentage of leads converted to sales',
        'calculation' => 'Number of sales / Number of leads × 100%'
    ],
    [
        'id' => 4,
        'name' => 'Team Performance',
        'department' => 'sales',
        'position' => 'sales_supervisor',
        'category' => 'leadership',
        'type' => 'rating',
        'target' => '4',
        'weight' => '25',
        'description' => 'Overall team performance and goal achievement',
        'calculation' => 'Average of team members\' performance ratings'
    ],
    [
        'id' => 5,
        'name' => 'Marketing Campaign Effectiveness',
        'department' => 'marketing',
        'position' => 'marketing_specialist',
        'category' => 'performance',
        'type' => 'percentage',
        'target' => '85',
        'weight' => '30',
        'description' => 'Effectiveness of marketing campaigns based on ROI',
        'calculation' => 'Campaign revenue / Campaign cost × 100%'
    ],
    [
        'id' => 6,
        'name' => 'Budget Adherence',
        'department' => 'finance',
        'position' => 'finance_analyst',
        'category' => 'financial',
        'type' => 'percentage',
        'target' => '100',
        'weight' => '20',
        'description' => 'Adherence to department budget allocation',
        'calculation' => '(1 - |Actual spending - Budget| / Budget) × 100%'
    ],
    [
        'id' => 7,
        'name' => 'System Uptime',
        'department' => 'it',
        'position' => 'it_specialist',
        'category' => 'operational',
        'type' => 'percentage',
        'target' => '99.9',
        'weight' => '35',
        'description' => 'Percentage of time systems are operational',
        'calculation' => '(Total hours - Downtime hours) / Total hours × 100%'
    ]
];

// Filter KPIs based on department and position selection
$filteredKpis = $kpis;
if ($selectedDepartment) {
    $filteredKpis = array_filter($filteredKpis, function($kpi) use ($selectedDepartment) {
        return $kpi['department'] === $selectedDepartment;
    });
    
    if ($selectedPosition) {
        $filteredKpis = array_filter($filteredKpis, function($kpi) use ($selectedPosition) {
            return $kpi['position'] === $selectedPosition;
        });
    }
}

// Get KPI details if ID is provided
$kpiDetails = null;
if ($selectedKpiId) {
    foreach ($kpis as $kpi) {
        if ($kpi['id'] == $selectedKpiId) {
            $kpiDetails = $kpi;
            break;
        }
    }
}
?>

<div class="page-content">
    <!-- Page header -->
    <div class="page-header">
        <h1><i class="fa fa-bullseye"></i> KPI Management</h1>
        <div class="header-actions">
            <?php if ($action === 'list'): ?>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newKpiModal">
                    <i class="fa fa-plus"></i> Create New KPI
                </button>
            <?php else: ?>
                <button class="btn btn-secondary" onclick="location.href='<?php echo BASE_URL; ?>pages/performance/kpis.php'">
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
            <form method="get" action="<?php echo BASE_URL; ?>pages/performance/kpis.php" id="filter-form">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="department">Department</label>
                            <select id="department" name="department" class="form-select" onchange="updatePositions(); this.form.submit();">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $key => $name): ?>
                                    <option value="<?php echo $key; ?>" <?php echo $selectedDepartment === $key ? 'selected' : ''; ?>>
                                        <?php echo $name; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="position">Position</label>
                            <select id="position" name="position" class="form-select" onchange="this.form.submit();">
                                <option value="">All Positions</option>
                                <?php 
                                if ($selectedDepartment && isset($positions[$selectedDepartment])) {
                                    foreach ($positions[$selectedDepartment] as $key => $name): ?>
                                        <option value="<?php echo $key; ?>" <?php echo $selectedPosition === $key ? 'selected' : ''; ?>>
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach;
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="search">Search</label>
                            <div class="input-group">
                                <input type="text" id="search" name="search" class="form-control" placeholder="Search KPIs...">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- KPIs table -->
        <div class="panel">
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>KPI Name</th>
                                <th>Department</th>
                                <th>Position</th>
                                <th>Category</th>
                                <th>Type</th>
                                <th>Target</th>
                                <th>Weight</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($filteredKpis) > 0): ?>
                                <?php foreach ($filteredKpis as $kpi): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($kpi['name']); ?></td>
                                        <td><?php echo htmlspecialchars($departments[$kpi['department']]); ?></td>
                                        <td><?php echo htmlspecialchars($positions[$kpi['department']][$kpi['position']]); ?></td>
                                        <td><?php echo htmlspecialchars($kpiCategories[$kpi['category']]); ?></td>
                                        <td><?php echo htmlspecialchars($kpiTypes[$kpi['type']]); ?></td>
                                        <td>
                                            <?php 
                                                echo htmlspecialchars($kpi['target']);
                                                if ($kpi['type'] === 'percentage') {
                                                    echo '%';
                                                }
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($kpi['weight']); ?>%</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="<?php echo BASE_URL; ?>pages/performance/kpis.php?action=view&kpi_id=<?php echo $kpi['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="<?php echo BASE_URL; ?>pages/performance/kpis.php?action=edit&kpi_id=<?php echo $kpi['id']; ?>" class="btn btn-sm btn-outline-secondary">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDeleteKPI(<?php echo $kpi['id']; ?>)">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No KPIs found matching your criteria.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- New KPI Modal -->
        <div class="modal fade" id="newKpiModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Create New KPI</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?php echo BASE_URL; ?>pages/performance/kpis.php" method="post">
                        <div class="modal-body">
                            <input type="hidden" name="action" value="create_kpi">
                            
                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="kpi_name">KPI Name <span class="text-danger">*</span></label>
                                        <input type="text" id="kpi_name" name="kpi_name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="kpi_weight">Weight (%) <span class="text-danger">*</span></label>
                                        <input type="number" id="kpi_weight" name="kpi_weight" class="form-control" min="1" max="100" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kpi_department">Department <span class="text-danger">*</span></label>
                                        <select id="kpi_department" name="kpi_department" class="form-select" onchange="updateModalPositions()" required>
                                            <option value="">-- Select Department --</option>
                                            <?php foreach ($departments as $key => $name): ?>
                                                <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kpi_position">Position <span class="text-danger">*</span></label>
                                        <select id="kpi_position" name="kpi_position" class="form-select" required>
                                            <option value="">-- Select Position --</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kpi_category">Category <span class="text-danger">*</span></label>
                                        <select id="kpi_category" name="kpi_category" class="form-select" required>
                                            <option value="">-- Select Category --</option>
                                            <?php foreach ($kpiCategories as $key => $name): ?>
                                                <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kpi_type">Type <span class="text-danger">*</span></label>
                                        <select id="kpi_type" name="kpi_type" class="form-select" onchange="updateTargetField()" required>
                                            <option value="">-- Select Type --</option>
                                            <?php foreach ($kpiTypes as $key => $name): ?>
                                                <option value="<?php echo $key; ?>"><?php echo $name; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kpi_target">Target <span class="text-danger">*</span></label>
                                        <input type="text" id="kpi_target" name="kpi_target" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6" id="target_date_field" style="display: none;">
                                    <div class="form-group">
                                        <label for="kpi_target_date">Target Date <span class="text-danger">*</span></label>
                                        <input type="date" id="kpi_target_date" name="kpi_target_date" class="form-control">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="kpi_description">Description</label>
                                <textarea id="kpi_description" name="kpi_description" class="form-control" rows="3"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="kpi_calculation">Calculation Method</label>
                                <textarea id="kpi_calculation" name="kpi_calculation" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Create KPI</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteKpiModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this KPI? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form action="<?php echo BASE_URL; ?>pages/performance/kpis.php" method="post">
                            <input type="hidden" name="action" value="delete_kpi">
                            <input type="hidden" name="kpi_id" id="delete_kpi_id">
                            <button type="submit" class="btn btn-danger">Delete KPI</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    
    <?php elseif ($action === 'view' && $kpiDetails): ?>
        <!-- View KPI Details -->
        <div class="panel">
            <div class="panel-header">
                <h3><?php echo htmlspecialchars($kpiDetails['name']); ?></h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">KPI Name</th>
                                <td><?php echo htmlspecialchars($kpiDetails['name']); ?></td>
                            </tr>
                            <tr>
                                <th>Department</th>
                                <td><?php echo htmlspecialchars($departments[$kpiDetails['department']]); ?></td>
                            </tr>
                            <tr>
                                <th>Position</th>
                                <td><?php echo htmlspecialchars($positions[$kpiDetails['department']][$kpiDetails['position']]); ?></td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td><?php echo htmlspecialchars($kpiCategories[$kpiDetails['category']]); ?></td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td><?php echo nl2br(htmlspecialchars($kpiDetails['description'])); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">Type</th>
                                <td><?php echo htmlspecialchars($kpiTypes[$kpiDetails['type']]); ?></td>
                            </tr>
                            <tr>
                                <th>Target</th>
                                <td>
                                    <?php 
                                        echo htmlspecialchars($kpiDetails['target']);
                                        if ($kpiDetails['type'] === 'percentage') {
                                            echo '%';
                                        }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Weight</th>
                                <td><?php echo htmlspecialchars($kpiDetails['weight']); ?>%</td>
                            </tr>
                            <tr>
                                <th>Calculation Method</th>
                                <td><?php echo nl2br(htmlspecialchars($kpiDetails['calculation'])); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h4>Performance Rating Scale</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Rating</th>
                                    <th>Description</th>
                                    <th>Achievement Level</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>5 - Excellent</td>
                                    <td>Consistently exceeds all expectations</td>
                                    <td>
                                        <?php
                                            if ($kpiDetails['type'] === 'percentage') {
                                                echo '≥ ' . ($kpiDetails['target'] * 1.2) . '%';
                                            } else if ($kpiDetails['type'] === 'numeric') {
                                                echo '≥ ' . ($kpiDetails['target'] * 1.2);
                                            } else {
                                                echo 'Outstanding achievement';
                                            }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>4 - Very Good</td>
                                    <td>Exceeds expectations in most areas</td>
                                    <td>
                                        <?php
                                            if ($kpiDetails['type'] === 'percentage') {
                                                echo ($kpiDetails['target'] * 1.1) . '% to ' . ($kpiDetails['target'] * 1.2 - 0.1) . '%';
                                            } else if ($kpiDetails['type'] === 'numeric') {
                                                echo ($kpiDetails['target'] * 1.1) . ' to ' . ($kpiDetails['target'] * 1.2 - 0.1);
                                            } else {
                                                echo 'Above expected achievement';
                                            }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>3 - Good</td>
                                    <td>Meets all expectations</td>
                                    <td>
                                        <?php
                                            if ($kpiDetails['type'] === 'percentage') {
                                                echo ($kpiDetails['target'] * 0.9) . '% to ' . ($kpiDetails['target'] * 1.1 - 0.1) . '%';
                                            } else if ($kpiDetails['type'] === 'numeric') {
                                                echo ($kpiDetails['target'] * 0.9) . ' to ' . ($kpiDetails['target'] * 1.1 - 0.1);
                                            } else {
                                                echo 'Expected achievement';
                                            }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2 - Fair</td>
                                    <td>Meets most expectations, needs improvement in some areas</td>
                                    <td>
                                        <?php
                                            if ($kpiDetails['type'] === 'percentage') {
                                                echo ($kpiDetails['target'] * 0.7) . '% to ' . ($kpiDetails['target'] * 0.9 - 0.1) . '%';
                                            } else if ($kpiDetails['type'] === 'numeric') {
                                                echo ($kpiDetails['target'] * 0.7) . ' to ' . ($kpiDetails['target'] * 0.9 - 0.1);
                                            } else {
                                                echo 'Below expected achievement';
                                            }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>1 - Needs Improvement</td>
                                    <td>Does not meet expectations</td>
                                    <td>
                                        <?php
                                            if ($kpiDetails['type'] === 'percentage') {
                                                echo '< ' . ($kpiDetails['target'] * 0.7) . '%';
                                            } else if ($kpiDetails['type'] === 'numeric') {
                                                echo '< ' . ($kpiDetails['target'] * 0.7);
                                            } else {
                                                echo 'Significantly below expected achievement';
                                            }
                                        ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="panel-footer">
                <a href="<?php echo BASE_URL; ?>pages/performance/kpis.php" class="btn btn-secondary">Back to List</a>
                <a href="<?php echo BASE_URL; ?>pages/performance/kpis.php?action=edit&kpi_id=<?php echo $kpiDetails['id']; ?>" class="btn btn-primary">Edit KPI</a>
            </div>
        </div>
    
    <?php elseif ($action === 'edit' && $kpiDetails): ?>
        <!-- Edit KPI Form -->
        <div class="panel">
            <div class="panel-header">
                <h3>Edit KPI</h3>
            </div>
            <form action="<?php echo BASE_URL; ?>pages/performance/kpis.php" method="post">
                <input type="hidden" name="action" value="update_kpi">
                <input type="hidden" name="kpi_id" value="<?php echo $kpiDetails['id']; ?>">
                
                <div class="panel-body">
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="kpi_name">KPI Name <span class="text-danger">*</span></label>
                                <input type="text" id="kpi_name" name="kpi_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($kpiDetails['name']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="kpi_weight">Weight (%) <span class="text-danger">*</span></label>
                                <input type="number" id="kpi_weight" name="kpi_weight" class="form-control" 
                                       value="<?php echo htmlspecialchars($kpiDetails['weight']); ?>" min="1" max="100" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kpi_department">Department <span class="text-danger">*</span></label>
                                <select id="kpi_department" name="kpi_department" class="form-select" onchange="updateEditPositions()" required>
                                    <option value="">-- Select Department --</option>
                                    <?php foreach ($departments as $key => $name): ?>
                                        <option value="<?php echo $key; ?>" <?php echo $kpiDetails['department'] === $key ? 'selected' : ''; ?>>
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kpi_position">Position <span class="text-danger">*</span></label>
                                <select id="kpi_position" name="kpi_position" class="form-select" required>
                                    <option value="">-- Select Position --</option>
                                    <?php 
                                    if ($kpiDetails['department'] && isset($positions[$kpiDetails['department']])) {
                                        foreach ($positions[$kpiDetails['department']] as $key => $name): ?>
                                            <option value="<?php echo $key; ?>" <?php echo $kpiDetails['position'] === $key ? 'selected' : ''; ?>>
                                                <?php echo $name; ?>
                                            </option>
                                        <?php endforeach;
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kpi_category">Category <span class="text-danger">*</span></label>
                                <select id="kpi_category" name="kpi_category" class="form-select" required>
                                    <option value="">-- Select Category --</option>
                                    <?php foreach ($kpiCategories as $key => $name): ?>
                                        <option value="<?php echo $key; ?>" <?php echo $kpiDetails['category'] === $key ? 'selected' : ''; ?>>
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kpi_type">Type <span class="text-danger">*</span></label>
                                <select id="kpi_type" name="kpi_type" class="form-select" onchange="updateTargetFieldEdit()" required>
                                    <option value="">-- Select Type --</option>
                                    <?php foreach ($kpiTypes as $key => $name): ?>
                                        <option value="<?php echo $key; ?>" <?php echo $kpiDetails['type'] === $key ? 'selected' : ''; ?>>
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kpi_target">Target <span class="text-danger">*</span></label>
                                <input type="text" id="kpi_target" name="kpi_target" class="form-control" 
                                       value="<?php echo htmlspecialchars($kpiDetails['target']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6" id="target_date_field_edit" style="display: <?php echo $kpiDetails['type'] === 'date' ? 'block' : 'none'; ?>;">
                            <div class="form-group">
                                <label for="kpi_target_date">Target Date <span class="text-danger">*</span></label>
                                <input type="date" id="kpi_target_date" name="kpi_target_date" class="form-control"
                                       value="<?php echo $kpiDetails['type'] === 'date' ? $kpiDetails['target'] : ''; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="kpi_description">Description</label>
                        <textarea id="kpi_description" name="kpi_description" class="form-control" rows="3"><?php echo htmlspecialchars($kpiDetails['description']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="kpi_calculation">Calculation Method</label>
                        <textarea id="kpi_calculation" name="kpi_calculation" class="form-control" rows="2"><?php echo htmlspecialchars($kpiDetails['calculation']); ?></textarea>
                    </div>
                </div>
                
                <div class="panel-footer">
                    <a href="<?php echo BASE_URL; ?>pages/performance/kpis.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update KPI</button>
                </div>
            </form>
        </div>
    
    <?php else: ?>
        <div class="alert alert-warning">
            Invalid action or KPI not found.
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Function to update positions dropdown based on department selection
    window.updatePositions = function() {
        const departmentSelect = document.getElementById('department');
        const positionSelect = document.getElementById('position');
        
        if (departmentSelect && positionSelect) {
            const selectedDepartment = departmentSelect.value;
            
            // Clear existing options
            positionSelect.innerHTML = '<option value="">All Positions</option>';
            
            if (selectedDepartment) {
                // Add positions for the selected department
                const positions = <?php echo json_encode($positions); ?>;
                if (positions[selectedDepartment]) {
                    for (const [key, name] of Object.entries(positions[selectedDepartment])) {
                        const option = document.createElement('option');
                        option.value = key;
                        option.textContent = name;
                        positionSelect.appendChild(option);
                    }
                }
            }
        }
    };
    
    // Function to update positions in the new KPI modal
    window.updateModalPositions = function() {
        const departmentSelect = document.getElementById('kpi_department');
        const positionSelect = document.getElementById('kpi_position');
        
        if (departmentSelect && positionSelect) {
            const selectedDepartment = departmentSelect.value;
            
            // Clear existing options
            positionSelect.innerHTML = '<option value="">-- Select Position --</option>';
            
            if (selectedDepartment) {
                // Add positions for the selected department
                const positions = <?php echo json_encode($positions); ?>;
                if (positions[selectedDepartment]) {
                    for (const [key, name] of Object.entries(positions[selectedDepartment])) {
                        const option = document.createElement('option');
                        option.value = key;
                        option.textContent = name;
                        positionSelect.appendChild(option);
                    }
                }
            }
        }
    };
    
    // Function to update positions in the edit form
    window.updateEditPositions = function() {
        const departmentSelect = document.getElementById('kpi_department');
        const positionSelect = document.getElementById('kpi_position');
        
        if (departmentSelect && positionSelect) {
            const selectedDepartment = departmentSelect.value;
            
            // Clear existing options
            positionSelect.innerHTML = '<option value="">-- Select Position --</option>';
            
            if (selectedDepartment) {
                // Add positions for the selected department
                const positions = <?php echo json_encode($positions); ?>;
                if (positions[selectedDepartment]) {
                    for (const [key, name] of Object.entries(positions[selectedDepartment])) {
                        const option = document.createElement('option');
                        option.value = key;
                        option.textContent = name;
                        positionSelect.appendChild(option);
                    }
                }
            }
        }
    };
    
    // Function to update the target field based on KPI type in new KPI modal
    window.updateTargetField = function() {
        const typeSelect = document.getElementById('kpi_type');
        const targetDateField = document.getElementById('target_date_field');
        
        if (typeSelect && targetDateField) {
            const selectedType = typeSelect.value;
            
            if (selectedType === 'date') {
                targetDateField.style.display = 'block';
            } else {
                targetDateField.style.display = 'none';
            }
        }
    };
    
    // Function to update the target field based on KPI type in edit form
    window.updateTargetFieldEdit = function() {
        const typeSelect = document.getElementById('kpi_type');
        const targetDateField = document.getElementById('target_date_field_edit');
        
        if (typeSelect && targetDateField) {
            const selectedType = typeSelect.value;
            
            if (selectedType === 'date') {
                targetDateField.style.display = 'block';
            } else {
                targetDateField.style.display = 'none';
            }
        }
    };
    
    // Function to confirm KPI deletion
    window.confirmDeleteKPI = function(kpiId) {
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteKpiModal'));
        document.getElementById('delete_kpi_id').value = kpiId;
        deleteModal.show();
    };
});
</script>

<?php include "includes/footer.php"; ?>