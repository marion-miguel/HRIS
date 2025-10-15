<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}
/**
 * HR Analytics - Provides HR data visualization and analytics
 * 
 * This file handles the HR analytics dashboard with interactive charts,
 * trends, and reports for making data-driven HR decisions.
 * 
 * @package HRIS
 * @subpackage Reports
 */

// Set page title and specific CSS/JS files to load
$pageTitle = "HR Analytics";
$pageCss = ["reports", "analytics"];
$pageJs = ["reports", "analytics", "chart-js"];

// Include necessary configuration files
require_once "shared/config/config.php";

// Ensure user is authenticated and has proper permissions
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

// Controller class for HR analytics
class AnalyticsController {
    private $dateRange = [];
    private $dashboards = [];
    private $currentDashboard = null;
    private $locations = [];
    private $departments = [];
    
    /**
     * Initialize the controller and fetch necessary data
     */
    public function __construct() {
        $this->loadLocations();
        $this->loadDepartments();
        $this->loadDashboards();
        
        // Set default date range (last 12 months)
        $endDate = date('Y-m-d');
        $startDate = date('Y-m-d', strtotime('-12 months'));
        $this->dateRange = [
            'start' => $startDate,
            'end' => $endDate
        ];
        
        // Handle filter changes if submitted
        if (isset($_POST['filter_analytics'])) {
            $this->handleFilterSubmit($_POST);
        }
        
        // Set the current dashboard based on query parameter or default to the first one
        $dashboardId = isset($_GET['dashboard']) ? intval($_GET['dashboard']) : 1;
        $this->setCurrentDashboard($dashboardId);
    }
    
    /**
     * Load available locations
     */
    private function loadLocations() {
        // This would typically come from a database
        // For now using sample data
        $this->locations = [
            [
                'id' => 'all',
                'name' => 'All Locations'
            ],
            [
                'id' => 'cao',
                'name' => 'Central Admin Office (CAO)',
                'code' => '800'
            ],
            [
                'id' => 'amc_ne',
                'name' => 'AMC Nueva Ecija',
                'code' => '200'
            ],
            [
                'id' => 'wise_buy',
                'name' => 'Wise Buy Lucena',
                'code' => '300'
            ],
            [
                'id' => 'wise_choice',
                'name' => 'Wise Choice Malabon',
                'code' => '400'
            ],
            [
                'id' => 'bravo',
                'name' => 'Bravo CAA',
                'code' => '500'
            ]
            // Add more locations as needed
        ];
    }
    
    /**
     * Load available departments
     */
    private function loadDepartments() {
        // This would typically come from a database
        // For now using sample data
        $this->departments = [
            [
                'id' => 'all',
                'name' => 'All Departments'
            ],
            [
                'id' => 'operations',
                'name' => 'Operations'
            ],
            [
                'id' => 'admin',
                'name' => 'Admin'
            ],
            [
                'id' => 'sales',
                'name' => 'Sales'
            ],
            [
                'id' => 'finance',
                'name' => 'Finance'
            ],
            [
                'id' => 'it',
                'name' => 'IT'
            ]
            // Add more departments as needed
        ];
    }
    
    /**
     * Load available dashboards/analytics views
     */
    private function loadDashboards() {
        // This would typically come from a database
        // For now using sample data
        $this->dashboards = [
            [
                'id' => 1,
                'name' => 'HR Overview',
                'description' => 'General overview of key HR metrics',
                'icon' => 'tachometer-alt'
            ],
            [
                'id' => 2,
                'name' => 'Workforce Demographics',
                'description' => 'Employee demographic breakdown and analysis',
                'icon' => 'users'
            ],
            [
                'id' => 3,
                'name' => 'Attendance & Leave',
                'description' => 'Attendance patterns and leave utilization',
                'icon' => 'calendar-check'
            ],
            [
                'id' => 4,
                'name' => 'Recruitment & Turnover',
                'description' => 'Hiring, retention, and employee turnover analysis',
                'icon' => 'user-plus'
            ],
            [
                'id' => 5,
                'name' => 'Performance Metrics',
                'description' => 'Employee performance and appraisal analysis',
                'icon' => 'chart-line'
            ],
            [
                'id' => 6,
                'name' => 'Compensation Analysis',
                'description' => 'Salary distribution and compensation trends',
                'icon' => 'money-bill-alt'
            ]
        ];
    }
    
    /**
     * Set the current dashboard/analytics view
     * 
     * @param int $dashboardId The ID of the dashboard to set as current
     */
    private function setCurrentDashboard($dashboardId) {
        foreach ($this->dashboards as $dashboard) {
            if ($dashboard['id'] == $dashboardId) {
                $this->currentDashboard = $dashboard;
                
                // Load the data for this dashboard
                $this->loadDashboardData($dashboard['id']);
                break;
            }
        }
        
        // If no dashboard found, default to the first one
        if (!$this->currentDashboard && count($this->dashboards) > 0) {
            $this->currentDashboard = $this->dashboards[0];
            $this->loadDashboardData($this->dashboards[0]['id']);
        }
    }
    
    /**
     * Load the data for a specific dashboard/analytics view
     * 
     * @param int $dashboardId The ID of the dashboard to load data for
     */
    private function loadDashboardData($dashboardId) {
        // This would typically query the database based on dashboard type and filters
        // For now, we'll set dashboard-specific demo data
        
        switch ($dashboardId) {
            case 1: // HR Overview
                $this->currentDashboard['data'] = [
                    'summary' => [
                        'total_employees' => 845,
                        'active_employees' => 825,
                        'on_leave' => 20,
                        'headcount_change' => '+15',
                        'headcount_change_percent' => '+1.8%',
                        'avg_tenure' => '3.2 years',
                        'turnover_rate' => '1.2%',
                        'open_positions' => 12
                    ],
                    'headcount_trend' => [
                        ['month' => 'Oct 2024', 'count' => 790],
                        ['month' => 'Nov 2024', 'count' => 795],
                        ['month' => 'Dec 2024', 'count' => 800],
                        ['month' => 'Jan 2025', 'count' => 805],
                        ['month' => 'Feb 2025', 'count' => 810],
                        ['month' => 'Mar 2025', 'count' => 815],
                        ['month' => 'Apr 2025', 'count' => 820],
                        ['month' => 'May 2025', 'count' => 830],
                        ['month' => 'Jun 2025', 'count' => 835],
                        ['month' => 'Jul 2025', 'count' => 835],
                        ['month' => 'Aug 2025', 'count' => 840],
                        ['month' => 'Sep 2025', 'count' => 845]
                    ],
                    'department_breakdown' => [
                        ['department' => 'Operations', 'count' => 425, 'percentage' => 50.3],
                        ['department' => 'Admin', 'count' => 120, 'percentage' => 14.2],
                        ['department' => 'Sales', 'count' => 185, 'percentage' => 21.9],
                        ['department' => 'Finance', 'count' => 65, 'percentage' => 7.7],
                        ['department' => 'IT', 'count' => 50, 'percentage' => 5.9]
                    ],
                    'location_breakdown' => [
                        ['location' => 'CAO', 'count' => 185, 'percentage' => 21.9],
                        ['location' => 'AMC Nueva Ecija', 'count' => 175, 'percentage' => 20.7],
                        ['location' => 'Wise Buy Lucena', 'count' => 165, 'percentage' => 19.5],
                        ['location' => 'Wise Choice Malabon', 'count' => 160, 'percentage' => 18.9],
                        ['location' => 'Bravo CAA', 'count' => 160, 'percentage' => 18.9]
                    ],
                    'recent_activities' => [
                        ['date' => '2025-10-01', 'activity' => 'New hire: Juan Dela Cruz (Operations)', 'type' => 'hire'],
                        ['date' => '2025-09-30', 'activity' => 'Resignation: Maria Santos (Admin)', 'type' => 'resignation'],
                        ['date' => '2025-09-28', 'activity' => 'Promotion: Roberto Reyes to Site Supervisor', 'type' => 'promotion'],
                        ['date' => '2025-09-25', 'activity' => 'Transfer: Ana Gonzales from CAO to AMC Nueva Ecija', 'type' => 'transfer'],
                        ['date' => '2025-09-23', 'activity' => 'New hire: Pedro Lim (Sales)', 'type' => 'hire']
                    ]
                ];
                break;
                
            case 3: // Attendance & Leave
                $this->currentDashboard['data'] = [
                    'summary' => [
                        'attendance_rate' => '96.8%',
                        'avg_work_hours' => '8.2 hrs/day',
                        'leave_utilization' => '62.5%',
                        'total_leave_days' => 2814,
                        'avg_leave_days' => '3.3 days/emp'
                    ],
                    'attendance_trend' => [
                        ['month' => 'Oct 2024', 'rate' => 97.2],
                        ['month' => 'Nov 2024', 'rate' => 97.0],
                        ['month' => 'Dec 2024', 'rate' => 96.5],
                        ['month' => 'Jan 2025', 'rate' => 95.8],
                        ['month' => 'Feb 2025', 'rate' => 96.2],
                        ['month' => 'Mar 2025', 'rate' => 96.5],
                        ['month' => 'Apr 2025', 'rate' => 96.8],
                        ['month' => 'May 2025', 'rate' => 97.0],
                        ['month' => 'Jun 2025', 'rate' => 96.5],
                        ['month' => 'Jul 2025', 'rate' => 96.0],
                        ['month' => 'Aug 2025', 'rate' => 96.5],
                        ['month' => 'Sep 2025', 'rate' => 96.8]
                    ],
                    'leave_types' => [
                        ['type' => 'Vacation Leave', 'days' => 1380, 'percentage' => 49.0],
                        ['type' => 'Sick Leave', 'days' => 927, 'percentage' => 32.9],
                        ['type' => 'Emergency Leave', 'days' => 282, 'percentage' => 10.0],
                        ['type' => 'Service Incentive Leave', 'days' => 169, 'percentage' => 6.0],
                        ['type' => 'Official Business', 'days' => 56, 'percentage' => 2.0]
                    ],
                    'department_attendance' => [
                        ['department' => 'Operations', 'rate' => 95.8],
                        ['department' => 'Admin', 'rate' => 97.5],
                        ['department' => 'Sales', 'rate' => 94.5],
                        ['department' => 'Finance', 'rate' => 98.2],
                        ['department' => 'IT', 'rate' => 97.0]
                    ],
                    'monthly_leave_trend' => [
                        ['month' => 'Oct 2024', 'days' => 210],
                        ['month' => 'Nov 2024', 'days' => 215],
                        ['month' => 'Dec 2024', 'days' => 350], // Holiday season
                        ['month' => 'Jan 2025', 'days' => 185],
                        ['month' => 'Feb 2025', 'days' => 180],
                        ['month' => 'Mar 2025', 'days' => 195],
                        ['month' => 'Apr 2025', 'days' => 310], // Holy Week
                        ['month' => 'May 2025', 'days' => 235],
                        ['month' => 'Jun 2025', 'days' => 225],
                        ['month' => 'Jul 2025', 'days' => 215],
                        ['month' => 'Aug 2025', 'days' => 220],
                        ['month' => 'Sep 2025', 'days' => 274]
                    ]
                ];
                break;
                
            case 4: // Recruitment & Turnover
                $this->currentDashboard['data'] = [
                    'summary' => [
                        'new_hires' => 120,
                        'terminations' => 65,
                        'net_change' => '+55',
                        'turnover_rate' => '7.7%',
                        'avg_time_to_fill' => '25 days',
                        'avg_cost_per_hire' => '₱15,500',
                        'offer_acceptance_rate' => '82%'
                    ],
                    'turnover_trend' => [
                        ['month' => 'Oct 2024', 'rate' => 0.65],
                        ['month' => 'Nov 2024', 'rate' => 0.60],
                        ['month' => 'Dec 2024', 'rate' => 0.55],
                        ['month' => 'Jan 2025', 'rate' => 0.80],
                        ['month' => 'Feb 2025', 'rate' => 0.75],
                        ['month' => 'Mar 2025', 'rate' => 0.65],
                        ['month' => 'Apr 2025', 'rate' => 0.60],
                        ['month' => 'May 2025', 'rate' => 0.70],
                        ['month' => 'Jun 2025', 'rate' => 0.65],
                        ['month' => 'Jul 2025', 'rate' => 0.55],
                        ['month' => 'Aug 2025', 'rate' => 0.60],
                        ['month' => 'Sep 2025', 'rate' => 0.65]
                    ],
                    'exit_reasons' => [
                        ['reason' => 'Better Opportunity', 'count' => 25, 'percentage' => 38.5],
                        ['reason' => 'Personal Reasons', 'count' => 15, 'percentage' => 23.1],
                        ['reason' => 'Relocation', 'count' => 10, 'percentage' => 15.4],
                        ['reason' => 'Career Change', 'count' => 8, 'percentage' => 12.3],
                        ['reason' => 'Performance Issues', 'count' => 5, 'percentage' => 7.7],
                        ['reason' => 'Other', 'count' => 2, 'percentage' => 3.1]
                    ],
                    'turnover_by_tenure' => [
                        ['tenure' => 'Less than 1 year', 'count' => 28, 'percentage' => 43.1],
                        ['tenure' => '1-2 years', 'count' => 18, 'percentage' => 27.7],
                        ['tenure' => '2-3 years', 'count' => 10, 'percentage' => 15.4],
                        ['tenure' => '3-5 years', 'count' => 6, 'percentage' => 9.2],
                        ['tenure' => 'Over 5 years', 'count' => 3, 'percentage' => 4.6]
                    ],
                    'hiring_sources' => [
                        ['source' => 'Employee Referrals', 'count' => 45, 'percentage' => 37.5],
                        ['source' => 'Job Portals', 'count' => 32, 'percentage' => 26.7],
                        ['source' => 'Social Media', 'count' => 25, 'percentage' => 20.8],
                        ['source' => 'Career Fairs', 'count' => 10, 'percentage' => 8.3],
                        ['source' => 'Agency', 'count' => 8, 'percentage' => 6.7]
                    ]
                ];
                break;
                
            default:
                $this->currentDashboard['data'] = [
                    'message' => 'Dashboard data not available'
                ];
        }
    }
    
    /**
     * Handle analytics filter submission
     * 
     * @param array $formData The submitted form data
     */
    private function handleFilterSubmit($formData) {
        // Update date range
        if (isset($formData['date_from']) && isset($formData['date_to'])) {
            $this->dateRange = [
                'start' => $formData['date_from'],
                'end' => $formData['date_to']
            ];
        }
        
        // In a real application, you would use this filter data to query the database
        // and update the dashboard data accordingly
    }
    
    /**
     * Get all dashboards/analytics views
     * 
     * @return array Dashboards
     */
    public function getDashboards() {
        return $this->dashboards;
    }
    
    /**
     * Get current dashboard/analytics view
     * 
     * @return array|null Current dashboard or null if none selected
     */
    public function getCurrentDashboard() {
        return $this->currentDashboard;
    }
    
    /**
     * Get all locations
     * 
     * @return array Locations
     */
    public function getLocations() {
        return $this->locations;
    }
    
    /**
     * Get all departments
     * 
     * @return array Departments
     */
    public function getDepartments() {
        return $this->departments;
    }
    
    /**
     * Get the current date range
     * 
     * @return array The start and end dates for filtering
     */
    public function getDateRange() {
        return $this->dateRange;
    }
}

// Initialize controller
$controller = new AnalyticsController();

// Get data for the view
$dashboards = $controller->getDashboards();
$currentDashboard = $controller->getCurrentDashboard();
$locations = $controller->getLocations();
$departments = $controller->getDepartments();
$dateRange = $controller->getDateRange();

// Include header
include "admin/includes/header.php";
?>

<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <h1>
                <i class="fa fa-chart-bar"></i> HR Analytics
                <?php if ($currentDashboard): ?>
                <small>/ <?php echo htmlspecialchars($currentDashboard['name']); ?></small>
                <?php endif; ?>
            </h1>
            <div class="breadcrumb">
                <a href="<?php echo BASE_URL; ?>admin/pages/reports/index.php">Reports Dashboard</a> /
                <span>HR Analytics</span>
            </div>
        </div>
        
        <!-- Analytics Filter & Dashboard Selector -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Filter Form -->
                                <form method="post" id="analytics-filter-form" class="row">
                                    <input type="hidden" name="filter_analytics" value="1">
                                    
                                    <div class="form-group col-md-3">
                                        <label for="date-from">Date From</label>
                                        <input type="date" class="form-control form-control-sm" id="date-from" name="date_from" value="<?php echo $dateRange['start']; ?>">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="date-to">Date To</label>
                                        <input type="date" class="form-control form-control-sm" id="date-to" name="date_to" value="<?php echo $dateRange['end']; ?>">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="location">Location</label>
                                        <select class="form-control form-control-sm" id="location" name="location">
                                            <?php foreach ($locations as $location): ?>
                                            <option value="<?php echo $location['id']; ?>">
                                                <?php echo htmlspecialchars($location['name']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="department">Department</label>
                                        <select class="form-control form-control-sm" id="department" name="department">
                                            <?php foreach ($departments as $department): ?>
                                            <option value="<?php echo $department['id']; ?>">
                                                <?php echo htmlspecialchars($department['name']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa fa-filter"></i> Apply Filters
                                        </button>
                                        <button type="button" class="btn btn-secondary btn-sm" id="reset-filters">
                                            <i class="fa fa-undo"></i> Reset
                                        </button>
                                        <div class="btn-group ml-2">
                                            <button type="button" class="btn btn-sm btn-info" id="last-month">Last Month</button>
                                            <button type="button" class="btn btn-sm btn-info" id="last-quarter">Last Quarter</button>
                                            <button type="button" class="btn btn-sm btn-info" id="last-year">Last Year</button>
                                            <button type="button" class="btn btn-sm btn-info" id="ytd">YTD</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            
                            <div class="col-md-4 text-right">
                                <!-- Export Options -->
                                <div class="export-options mb-2">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-success" id="export-excel">
                                            <i class="fa fa-file-excel"></i> Excel
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" id="export-pdf">
                                            <i class="fa fa-file-pdf"></i> PDF
                                        </button>
                                        <button type="button" class="btn btn-sm btn-info" id="email-report">
                                            <i class="fa fa-envelope"></i> Email
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Dashboard Selector -->
                                <div class="dashboard-selector">
                                    <label for="dashboard-select">Select Dashboard:</label>
                                    <select class="form-control form-control-sm" id="dashboard-select">
                                        <?php foreach ($dashboards as $dashboard): ?>
                                        <option value="<?php echo $dashboard['id']; ?>" <?php echo ($currentDashboard && $dashboard['id'] == $currentDashboard['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($dashboard['name']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($currentDashboard && isset($currentDashboard['data'])): ?>
        
        <?php if ($currentDashboard['id'] == 1): // HR Overview Dashboard ?>
        <!-- HR Overview Dashboard -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fa fa-tachometer-alt"></i> HR Summary</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="analytics-summary-box">
                                    <div class="title">Total Employees</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['total_employees']; ?></div>
                                    <div class="change <?php echo (strpos($currentDashboard['data']['summary']['headcount_change'], '+') !== false) ? 'positive' : 'negative'; ?>">
                                        <?php echo $currentDashboard['data']['summary']['headcount_change']; ?> 
                                        (<?php echo $currentDashboard['data']['summary']['headcount_change_percent']; ?>)
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="analytics-summary-box">
                                    <div class="title">Active Employees</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['active_employees']; ?></div>
                                    <div class="subtitle">On Leave: <?php echo $currentDashboard['data']['summary']['on_leave']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="analytics-summary-box">
                                    <div class="title">Avg. Tenure</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['avg_tenure']; ?></div>
                                    <div class="subtitle">Turnover: <?php echo $currentDashboard['data']['summary']['turnover_rate']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="analytics-summary-box">
                                    <div class="title">Open Positions</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['open_positions']; ?></div>
                                    <div class="subtitle">Active Recruitment</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Headcount Trend (Last 12 Months)</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="headcount-trend-chart" height="300"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Department Distribution</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="department-distribution-chart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Department Breakdown</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Department</th>
                                        <th>Headcount</th>
                                        <th>% of Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($currentDashboard['data']['department_breakdown'] as $dept): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($dept['department']); ?></td>
                                        <td><?php echo $dept['count']; ?></td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar" role="progressbar" style="width: <?php echo $dept['percentage']; ?>%">
                                                    <?php echo number_format($dept['percentage'], 1); ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Location Breakdown</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Location</th>
                                        <th>Headcount</th>
                                        <th>% of Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($currentDashboard['data']['location_breakdown'] as $loc): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($loc['location']); ?></td>
                                        <td><?php echo $loc['count']; ?></td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-info" role="progressbar" style="width: <?php echo $loc['percentage']; ?>%">
                                                    <?php echo number_format($loc['percentage'], 1); ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Recent HR Activities</h4>
                    </div>
                    <div class="card-body">
                        <div class="activity-timeline">
                            <?php foreach ($currentDashboard['data']['recent_activities'] as $activity): ?>
                            <div class="timeline-item">
                                <div class="timeline-marker <?php echo getActivityTypeClass($activity['type']); ?>">
                                    <i class="fa fa-<?php echo getActivityTypeIcon($activity['type']); ?>"></i>
                                </div>
                                <div class="timeline-content">
                                    <h3 class="timeline-title"><?php echo htmlspecialchars($activity['activity']); ?></h3>
                                    <div class="timeline-date"><?php echo date('M d, Y', strtotime($activity['date'])); ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php elseif ($currentDashboard['id'] == 3): // Attendance & Leave Dashboard ?>
        <!-- Attendance & Leave Dashboard -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fa fa-calendar-check"></i> Attendance & Leave Summary</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="analytics-summary-box">
                                    <div class="title">Attendance Rate</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['attendance_rate']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="analytics-summary-box">
                                    <div class="title">Avg. Work Hours</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['avg_work_hours']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="analytics-summary-box">
                                    <div class="title">Leave Utilization</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['leave_utilization']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="analytics-summary-box">
                                    <div class="title">Total Leave Days</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['total_leave_days']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="analytics-summary-box">
                                    <div class="title">Avg. Leave/Employee</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['avg_leave_days']; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Attendance Rate Trend</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="attendance-trend-chart" height="300"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Monthly Leave Days</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="leave-trend-chart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Leave Breakdown by Type</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-5">
                                <canvas id="leave-type-chart" height="200"></canvas>
                            </div>
                            <div class="col-md-7">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Leave Type</th>
                                                <th>Days</th>
                                                <th>% of Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($currentDashboard['data']['leave_types'] as $leave): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($leave['type']); ?></td>
                                                <td><?php echo $leave['days']; ?></td>
                                                <td><?php echo number_format($leave['percentage'], 1); ?>%</td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Attendance Rate by Department</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Department</th>
                                        <th>Attendance Rate</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($currentDashboard['data']['department_attendance'] as $dept): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($dept['department']); ?></td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar <?php echo getAttendanceRateClass($dept['rate']); ?>" 
                                                     role="progressbar" 
                                                     style="width: <?php echo $dept['rate']; ?>%">
                                                    <?php echo number_format($dept['rate'], 1); ?>%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?php echo getAttendanceBadgeClass($dept['rate']); ?>">
                                                <?php echo getAttendanceStatus($dept['rate']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php elseif ($currentDashboard['id'] == 4): // Recruitment & Turnover Dashboard ?>
        <!-- Recruitment & Turnover Dashboard -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fa fa-user-plus"></i> Recruitment & Turnover Summary</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="analytics-summary-box">
                                    <div class="title">New Hires</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['new_hires']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="analytics-summary-box">
                                    <div class="title">Terminations</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['terminations']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="analytics-summary-box">
                                    <div class="title">Net Change</div>
                                    <div class="value <?php echo (strpos($currentDashboard['data']['summary']['net_change'], '+') !== false) ? 'positive' : 'negative'; ?>">
                                        <?php echo $currentDashboard['data']['summary']['net_change']; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="analytics-summary-box">
                                    <div class="title">Turnover Rate</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['turnover_rate']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="analytics-summary-box">
                                    <div class="title">Time to Fill</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['avg_time_to_fill']; ?></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="analytics-summary-box">
                                    <div class="title">Acceptance Rate</div>
                                    <div class="value"><?php echo $currentDashboard['data']['summary']['offer_acceptance_rate']; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <h4>Monthly Turnover Rate</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="turnover-trend-chart" height="300"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header">
                        <h4>Exit Reasons</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="exit-reasons-chart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Tenure</th>
                                        <th>Count</th>
                                        <th>% of Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($currentDashboard['data']['turnover_by_tenure'] as $tenure): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($tenure['tenure']); ?></td>
                                        <td><?php echo $tenure['count']; ?></td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $tenure['percentage']; ?>%">
                                                    <?php echo number_format($tenure['percentage'], 1); ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Hiring Sources</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Source</th>
                                        <th>Count</th>
                                        <th>% of Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($currentDashboard['data']['hiring_sources'] as $source): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($source['source']); ?></td>
                                        <td><?php echo $source['count']; ?></td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $source['percentage']; ?>%">
                                                    <?php echo number_format($source['percentage'], 1); ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php else: ?>
        <!-- Default Dashboard - When no specific dashboard data is available -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="alert alert-info mb-0">
                            <h4><i class="fa fa-info-circle"></i> Information</h4>
                            <p>Data for this dashboard is being prepared. Please select another dashboard from the dropdown or try again later.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
        <!-- No Dashboard Available -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="alert alert-warning mb-0">
                            <h4><i class="fa fa-exclamation-triangle"></i> Warning</h4>
                            <p>No analytics dashboard is currently available. Please contact the system administrator.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Email Report Modal -->
<div class="modal fade" id="email-report-modal" tabindex="-1" role="dialog" aria-labelledby="emailReportModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="emailReportModalLabel">Email Analytics Report</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="email-report-form">
                    <div class="form-group">
                        <label for="email-recipients">Recipients</label>
                        <input type="text" class="form-control" id="email-recipients" placeholder="Enter email addresses (comma separated)">
                        <small class="form-text text-muted">Multiple email addresses can be separated by commas</small>
                    </div>
                    <div class="form-group">
                        <label for="email-subject">Subject</label>
                        <input type="text" class="form-control" id="email-subject" value="HR Analytics Report - <?php echo htmlspecialchars($currentDashboard['name']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="email-message">Message</label>
                        <textarea class="form-control" id="email-message" rows="4">Please find attached the HR Analytics report for your review.</textarea>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="include-me" checked>
                            <label class="custom-control-label" for="include-me">Send a copy to me</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="send-email">Send</button>
            </div>
        </div>
    </div>
</div>

<?php
/**
 * Helper function to get the appropriate class for an activity type
 * 
 * @param string $type Activity type
 * @return string CSS class name
 */
function getActivityTypeClass($type) {
    $classes = [
        'hire' => 'bg-success',
        'resignation' => 'bg-danger',
        'promotion' => 'bg-primary',
        'transfer' => 'bg-warning'
    ];
    
    return isset($classes[$type]) ? $classes[$type] : 'bg-secondary';
}

/**
 * Helper function to get the appropriate icon for an activity type
 * 
 * @param string $type Activity type
 * @return string Icon name
 */
function getActivityTypeIcon($type) {
    $icons = [
        'hire' => 'user-plus',
        'resignation' => 'user-minus',
        'promotion' => 'arrow-up',
        'transfer' => 'exchange-alt'
    ];
    
    return isset($icons[$type]) ? $icons[$type] : 'circle';
}

/**
 * Helper function to get the appropriate class for attendance rate progress bar
 * 
 * @param float $rate Attendance rate
 * @return string CSS class name
 */
function getAttendanceRateClass($rate) {
    if ($rate >= 97) {
        return 'bg-success';
    } elseif ($rate >= 95) {
        return 'bg-info';
    } elseif ($rate >= 90) {
        return 'bg-warning';
    } else {
        return 'bg-danger';
    }
}

/**
 * Helper function to get the appropriate badge class for attendance rate
 * 
 * @param float $rate Attendance rate
 * @return string CSS class name
 */
function getAttendanceBadgeClass($rate) {
    if ($rate >= 97) {
        return 'success';
    } elseif ($rate >= 95) {
        return 'info';
    } elseif ($rate >= 90) {
        return 'warning';
    } else {
        return 'danger';
    }
}

/**
 * Helper function to get the status text based on attendance rate
 * 
 * @param float $rate Attendance rate
 * @return string Status text
 */
function getAttendanceStatus($rate) {
    if ($rate >= 97) {
        return 'Excellent';
    } elseif ($rate >= 95) {
        return 'Good';
    } elseif ($rate >= 90) {
        return 'Average';
    } else {
        return 'Poor';
    }
}

// Include footer
include "admin/includes/footer.php";
?>