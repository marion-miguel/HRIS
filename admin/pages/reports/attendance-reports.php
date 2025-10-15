<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

/**
 * Attendance Reports - Manages attendance-related reports and analytics
 * 
 * This file handles the generation, display, and management of attendance reports
 * including daily time records, overtime, leave summaries, and attendance trends.
 * 
 * @package HRIS
 * @subpackage Reports
 */

// Set page title and specific CSS/JS files to load
$pageTitle = "Attendance Reports";
$pageCss = ["reports", "tables"];
$pageJs = ["reports", "attendance-reports"];

// Include necessary configuration files
require_once "shared/config/config.php";

// Ensure user is authenticated and has proper permissions
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

// Controller class for attendance reports
class AttendanceReportsController {
    private $reports = [];
    private $reportTypes = [];
    private $locations = [];
    private $currentReport = null;
    
    /**
     * Initialize the controller and fetch necessary data
     */
    public function __construct() {
        $this->loadReportTypes();
        $this->loadLocations();
        $this->loadReports();
        
        // Handle report generation if requested
        if (isset($_POST['generate_report']) && $_POST['report_type']) {
            $this->generateReport($_POST);
        }
        
        // Handle report viewing if requested
        if (isset($_GET['view_report']) && is_numeric($_GET['view_report'])) {
            $this->loadReportDetails($_GET['view_report']);
        }
    }
    
    /**
     * Load available attendance report types
     */
    private function loadReportTypes() {
        // This would typically come from a database
        // For now using sample data
        $this->reportTypes = [
            [
                'id' => 1,
                'name' => 'Daily Attendance Summary',
                'description' => 'Breakdown of attendance status for all employees by day',
                'icon' => 'calendar-day'
            ],
            [
                'id' => 2,
                'name' => 'Monthly Attendance Report',
                'description' => 'Monthly attendance patterns and statistics',
                'icon' => 'calendar-alt'
            ],
            [
                'id' => 3,
                'name' => 'Overtime Analysis',
                'description' => 'Detailed breakdown of overtime hours by employee and department',
                'icon' => 'clock'
            ],
            [
                'id' => 4,
                'name' => 'Attendance Trends',
                'description' => 'Analysis of attendance patterns over time',
                'icon' => 'chart-line'
            ],
            [
                'id' => 5,
                'name' => 'Leave Summary',
                'description' => 'Summary of leave usage by employee and type',
                'icon' => 'umbrella-beach'
            ],
            [
                'id' => 6,
                'name' => 'Tardiness Report',
                'description' => 'Analysis of late arrivals and early departures',
                'icon' => 'user-clock'
            ],
            [
                'id' => 7,
                'name' => 'Biometric Exceptions',
                'description' => 'List of biometric records with exceptions or issues',
                'icon' => 'exclamation-triangle'
            ],
            [
                'id' => 8,
                'name' => 'SIL (Service Incentive Leave) Status',
                'description' => 'Current status of SIL credits for all eligible employees',
                'icon' => 'calendar-check'
            ]
        ];
    }
    
    /**
     * Load available locations
     */
    private function loadLocations() {
        // This would typically come from a database
        // For now using sample data
        $this->locations = [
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
     * Load existing attendance reports
     */
    private function loadReports() {
        // This would typically come from a database
        // For now using sample data
        $this->reports = [
            [
                'id' => 1,
                'name' => 'September 2025 Daily Attendance',
                'type_id' => 1,
                'date_from' => '2025-09-01',
                'date_to' => '2025-09-30',
                'locations' => 'All Locations',
                'generated_on' => '2025-09-30',
                'generated_by' => 'Admin User',
                'format' => 'excel'
            ],
            [
                'id' => 2,
                'name' => 'Q3 2025 Overtime Analysis',
                'type_id' => 3,
                'date_from' => '2025-07-01',
                'date_to' => '2025-09-30',
                'locations' => 'All Locations',
                'generated_on' => '2025-10-01',
                'generated_by' => 'Admin User',
                'format' => 'pdf'
            ],
            [
                'id' => 3,
                'name' => 'September 2025 Leave Summary',
                'type_id' => 5,
                'date_from' => '2025-09-01',
                'date_to' => '2025-09-30',
                'locations' => 'All Locations',
                'generated_on' => '2025-09-30',
                'generated_by' => 'Admin User',
                'format' => 'excel'
            ],
            [
                'id' => 4,
                'name' => 'September 2025 Tardiness Report',
                'type_id' => 6,
                'date_from' => '2025-09-01',
                'date_to' => '2025-09-30',
                'locations' => 'CAO, AMC Nueva Ecija',
                'generated_on' => '2025-09-30',
                'generated_by' => 'Admin User',
                'format' => 'excel'
            ],
            [
                'id' => 5,
                'name' => 'Q3 2025 Attendance Trends',
                'type_id' => 4,
                'date_from' => '2025-07-01',
                'date_to' => '2025-09-30',
                'locations' => 'All Locations',
                'generated_on' => '2025-10-01',
                'generated_by' => 'Admin User',
                'format' => 'pdf'
            ]
        ];
    }
    
    /**
     * Load detailed information for a specific report
     * 
     * @param int $reportId The ID of the report to load
     */
    private function loadReportDetails($reportId) {
        // In a real application, this would query the database
        // For now, find the report in our sample data
        foreach ($this->reports as $report) {
            if ($report['id'] == $reportId) {
                $this->currentReport = $report;
                
                // Add additional details for the report view
                $this->currentReport['data'] = $this->getSampleReportData($report['type_id']);
                break;
            }
        }
    }
    
    /**
     * Generate sample data for different report types
     * 
     * @param int $typeId The type of report
     * @return array Sample data for the report
     */
    private function getSampleReportData($typeId) {
        // This would typically be real data from the database
        // For now, returning appropriate sample data based on report type
        
        switch ($typeId) {
            case 1: // Daily Attendance Summary
                return [
                    'summary' => [
                        'total_employees' => 845,
                        'present' => 798,
                        'absent' => 23,
                        'leave' => 19,
                        'official_business' => 5
                    ],
                    'attendance_by_day' => [
                        ['date' => '2025-09-01', 'present' => 795, 'absent' => 30, 'leave' => 15, 'ob' => 5],
                        ['date' => '2025-09-02', 'present' => 805, 'absent' => 20, 'leave' => 15, 'ob' => 5],
                        ['date' => '2025-09-03', 'present' => 810, 'absent' => 15, 'leave' => 15, 'ob' => 5],
                        ['date' => '2025-09-04', 'present' => 800, 'absent' => 25, 'leave' => 15, 'ob' => 5],
                        ['date' => '2025-09-05', 'present' => 780, 'absent' => 35, 'leave' => 25, 'ob' => 5],
                        // More days would be included here
                    ],
                    'department_summary' => [
                        ['department' => 'Operations', 'headcount' => 425, 'attendance_rate' => 95.5],
                        ['department' => 'Admin', 'headcount' => 120, 'attendance_rate' => 97.2],
                        ['department' => 'Sales', 'headcount' => 185, 'attendance_rate' => 93.8],
                        ['department' => 'Finance', 'headcount' => 65, 'attendance_rate' => 98.1],
                        ['department' => 'IT', 'headcount' => 50, 'attendance_rate' => 96.5]
                    ]
                ];
            
            case 3: // Overtime Analysis
                return [
                    'summary' => [
                        'total_overtime_hours' => 3245.5,
                        'average_per_employee' => 12.4,
                        'total_employees_with_ot' => 625,
                        'highest_ot' => 45.75
                    ],
                    'by_department' => [
                        ['department' => 'Operations', 'total_hours' => 1852.5, 'avg_per_employee' => 15.3],
                        ['department' => 'Admin', 'total_hours' => 498.0, 'avg_per_employee' => 8.2],
                        ['department' => 'Sales', 'total_hours' => 583.5, 'avg_per_employee' => 10.6],
                        ['department' => 'Finance', 'total_hours' => 178.5, 'avg_per_employee' => 7.4],
                        ['department' => 'IT', 'total_hours' => 133.0, 'avg_per_employee' => 9.5]
                    ],
                    'top_employees' => [
                        ['id' => '200104', 'name' => 'Juan Dela Cruz', 'department' => 'Operations', 'hours' => 45.75],
                        ['id' => '200233', 'name' => 'Maria Santos', 'department' => 'Operations', 'hours' => 42.50],
                        ['id' => '300089', 'name' => 'Roberto Reyes', 'department' => 'Sales', 'hours' => 38.25],
                        ['id' => '200167', 'name' => 'Marlon Castro', 'department' => 'Operations', 'hours' => 36.00],
                        ['id' => '500032', 'name' => 'Jocelyn Tan', 'department' => 'Operations', 'hours' => 35.75]
                    ]
                ];
                
            case 5: // Leave Summary
                return [
                    'summary' => [
                        'total_leave_days' => 583.5,
                        'vacation_leave' => 287.5,
                        'sick_leave' => 193.0,
                        'emergency_leave' => 58.0,
                        'official_business' => 45.0
                    ],
                    'by_type' => [
                        ['type' => 'Vacation Leave', 'days' => 287.5, 'percentage' => 49.27],
                        ['type' => 'Sick Leave', 'days' => 193.0, 'percentage' => 33.08],
                        ['type' => 'Emergency Leave', 'days' => 58.0, 'percentage' => 9.94],
                        ['type' => 'Official Business', 'days' => 45.0, 'percentage' => 7.71]
                    ],
                    'by_department' => [
                        ['department' => 'Operations', 'headcount' => 425, 'total_days' => 298.5, 'avg_per_employee' => 0.70],
                        ['department' => 'Admin', 'headcount' => 120, 'total_days' => 89.0, 'avg_per_employee' => 0.74],
                        ['department' => 'Sales', 'headcount' => 185, 'total_days' => 124.5, 'avg_per_employee' => 0.67],
                        ['department' => 'Finance', 'headcount' => 65, 'total_days' => 38.5, 'avg_per_employee' => 0.59],
                        ['department' => 'IT', 'headcount' => 50, 'total_days' => 33.0, 'avg_per_employee' => 0.66]
                    ]
                ];
            
            default:
                return [
                    'message' => 'Sample data not available for this report type'
                ];
        }
    }
    
    /**
     * Handle report generation from form submission
     * 
     * @param array $formData The submitted form data
     */
    private function generateReport($formData) {
        // In a real application, this would generate and save a new report
        // For now, just adding it to our list
        
        // Find the report type name
        $reportTypeName = '';
        foreach ($this->reportTypes as $type) {
            if ($type['id'] == $formData['report_type']) {
                $reportTypeName = $type['name'];
                break;
            }
        }
        
        // Format location names
        $locationNames = 'All Locations';
        if (isset($formData['locations']) && is_array($formData['locations']) && !in_array('all', $formData['locations'])) {
            $locationNames = [];
            foreach ($formData['locations'] as $locId) {
                foreach ($this->locations as $location) {
                    if ($location['id'] == $locId) {
                        $locationNames[] = $location['name'];
                    }
                }
            }
            $locationNames = implode(', ', $locationNames);
        }
        
        // Create a new report entry
        $newReport = [
            'id' => count($this->reports) + 1,
            'name' => $formData['report_name'],
            'type_id' => $formData['report_type'],
            'date_from' => $formData['date_from'],
            'date_to' => $formData['date_to'],
            'locations' => $locationNames,
            'generated_on' => date('Y-m-d'),
            'generated_by' => 'Admin User',
            'format' => $formData['format']
        ];
        
        // Add to reports list (in a real app, save to database)
        array_unshift($this->reports, $newReport);
        
        // Set success message in session
        $_SESSION['report_message'] = 'Report generated successfully.';
        $_SESSION['report_status'] = 'success';
    }
    
    /**
     * Get all report types
     * 
     * @return array Report types
     */
    public function getReportTypes() {
        return $this->reportTypes;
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
     * Get all reports
     * 
     * @return array Reports
     */
    public function getReports() {
        return $this->reports;
    }
    
    /**
     * Get current report details
     * 
     * @return array|null Current report details or null if none selected
     */
    public function getCurrentReport() {
        return $this->currentReport;
    }
    
    /**
     * Get the name of a report type by its ID
     * 
     * @param int $typeId The report type ID
     * @return string The name of the report type
     */
    public function getReportTypeName($typeId) {
        foreach ($this->reportTypes as $type) {
            if ($type['id'] == $typeId) {
                return $type['name'];
            }
        }
        return 'Unknown Report Type';
    }
}

// Initialize controller
$controller = new AttendanceReportsController();

// Get data for the view
$reportTypes = $controller->getReportTypes();
$locations = $controller->getLocations();
$reports = $controller->getReports();
$currentReport = $controller->getCurrentReport();

// Include header
include "admin/includes/header.php";
?>

<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <h1>
                <i class="fa fa-clock"></i> Attendance Reports
                <?php if ($currentReport): ?>
                <small>/ Viewing: <?php echo htmlspecialchars($currentReport['name']); ?></small>
                <?php endif; ?>
            </h1>
            <div class="breadcrumb">
                <a href="<?php echo BASE_URL; ?>admin/pages/reports/index.php">Reports Dashboard</a> /
                <span>Attendance Reports</span>
            </div>
        </div>
        
        <?php if (isset($_SESSION['report_message'])): ?>
        <div class="alert alert-<?php echo $_SESSION['report_status']; ?> alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?php echo $_SESSION['report_message']; ?>
        </div>
        <?php 
        // Clear the message
        unset($_SESSION['report_message']);
        unset($_SESSION['report_status']);
        endif; 
        ?>
        
        <?php if ($currentReport): ?>
        <!-- Report Viewing Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fa fa-file-alt"></i> 
                            <?php echo htmlspecialchars($currentReport['name']); ?>
                        </h3>
                        <div class="card-tools">
                            <a href="<?php echo BASE_URL; ?>admin/pages/reports/attendance-reports.php" class="btn btn-sm btn-secondary">
                                <i class="fa fa-arrow-left"></i> Back to Reports
                            </a>
                            <div class="btn-group ml-2">
                                <button type="button" class="btn btn-sm btn-info" id="print-report">
                                    <i class="fa fa-print"></i> Print
                                </button>
                                <button type="button" class="btn btn-sm btn-success" id="download-report">
                                    <i class="fa fa-download"></i> Download
                                </button>
                                <button type="button" class="btn btn-sm btn-primary" id="email-report">
                                    <i class="fa fa-envelope"></i> Email
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="report-meta">
                            <div class="row">
                                <div class="col-md-6">
                                    <dl class="row">
                                        <dt class="col-sm-4">Report Type:</dt>
                                        <dd class="col-sm-8"><?php echo $controller->getReportTypeName($currentReport['type_id']); ?></dd>
                                        
                                        <dt class="col-sm-4">Period:</dt>
                                        <dd class="col-sm-8">
                                            <?php echo date('M d, Y', strtotime($currentReport['date_from'])); ?> to 
                                            <?php echo date('M d, Y', strtotime($currentReport['date_to'])); ?>
                                        </dd>
                                        
                                        <dt class="col-sm-4">Locations:</dt>
                                        <dd class="col-sm-8"><?php echo htmlspecialchars($currentReport['locations']); ?></dd>
                                    </dl>
                                </div>
                                <div class="col-md-6">
                                    <dl class="row">
                                        <dt class="col-sm-4">Generated On:</dt>
                                        <dd class="col-sm-8"><?php echo date('M d, Y', strtotime($currentReport['generated_on'])); ?></dd>
                                        
                                        <dt class="col-sm-4">Generated By:</dt>
                                        <dd class="col-sm-8"><?php echo htmlspecialchars($currentReport['generated_by']); ?></dd>
                                        
                                        <dt class="col-sm-4">Format:</dt>
                                        <dd class="col-sm-8">
                                            <span class="badge badge-<?php echo getFormatBadgeClass($currentReport['format']); ?>">
                                                <?php echo strtoupper($currentReport['format']); ?>
                                            </span>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <!-- Report Content - Different layouts based on report type -->
                        <div class="report-content">
                            <?php if ($currentReport['type_id'] == 1): // Daily Attendance Summary ?>
                            
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="summary-box bg-primary">
                                        <div class="summary-icon">
                                            <i class="fa fa-users"></i>
                                        </div>
                                        <div class="summary-data">
                                            <h3><?php echo $currentReport['data']['summary']['total_employees']; ?></h3>
                                            <p>Total Employees</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="summary-box bg-success">
                                        <div class="summary-icon">
                                            <i class="fa fa-user-check"></i>
                                        </div>
                                        <div class="summary-data">
                                            <h3><?php echo $currentReport['data']['summary']['present']; ?></h3>
                                            <p>Present</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="summary-box bg-danger">
                                        <div class="summary-icon">
                                            <i class="fa fa-user-times"></i>
                                        </div>
                                        <div class="summary-data">
                                            <h3><?php echo $currentReport['data']['summary']['absent']; ?></h3>
                                            <p>Absent</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="summary-box bg-info">
                                        <div class="summary-icon">
                                            <i class="fa fa-calendar-day"></i>
                                        </div>
                                        <div class="summary-data">
                                            <h3><?php echo $currentReport['data']['summary']['leave'] + $currentReport['data']['summary']['official_business']; ?></h3>
                                            <p>Leave/OB</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Daily Attendance Breakdown</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Present</th>
                                                            <th>Absent</th>
                                                            <th>Leave</th>
                                                            <th>Official Business</th>
                                                            <th>Attendance Rate</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['attendance_by_day'] as $day): ?>
                                                        <tr>
                                                            <td><?php echo date('M d, Y (D)', strtotime($day['date'])); ?></td>
                                                            <td><?php echo $day['present']; ?></td>
                                                            <td><?php echo $day['absent']; ?></td>
                                                            <td><?php echo $day['leave']; ?></td>
                                                            <td><?php echo $day['ob']; ?></td>
                                                            <td>
                                                                <?php 
                                                                $attendanceRate = ($day['present'] / ($day['present'] + $day['absent'] + $day['leave'] + $day['ob'])) * 100;
                                                                echo number_format($attendanceRate, 1) . '%';
                                                                ?>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="mt-3">
                                                <div id="daily-attendance-chart" style="height: 250px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Department Attendance</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Department</th>
                                                            <th>Headcount</th>
                                                            <th>Attendance Rate</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['department_summary'] as $dept): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($dept['department']); ?></td>
                                                            <td><?php echo $dept['headcount']; ?></td>
                                                            <td>
                                                                <div class="progress">
                                                                    <div class="progress-bar <?php echo getProgressBarClass($dept['attendance_rate']); ?>"
                                                                         style="width: <?php echo $dept['attendance_rate']; ?>%">
                                                                        <?php echo number_format($dept['attendance_rate'], 1); ?>%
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
                            
                            <?php elseif ($currentReport['type_id'] == 3): // Overtime Analysis ?>
                            
                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="summary-box bg-warning">
                                        <div class="summary-icon">
                                            <i class="fa fa-clock"></i>
                                        </div>
                                        <div class="summary-data">
                                            <h3><?php echo number_format($currentReport['data']['summary']['total_overtime_hours'], 1); ?></h3>
                                            <p>Total Overtime Hours</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="summary-box bg-info">
                                        <div class="summary-icon">
                                            <i class="fa fa-calculator"></i>
                                        </div>
                                        <div class="summary-data">
                                            <h3><?php echo number_format($currentReport['data']['summary']['average_per_employee'], 1); ?></h3>
                                            <p>Average Hours/Employee</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="summary-box bg-success">
                                        <div class="summary-icon">
                                            <i class="fa fa-user-clock"></i>
                                        </div>
                                        <div class="summary-data">
                                            <h3><?php echo $currentReport['data']['summary']['total_employees_with_ot']; ?></h3>
                                            <p>Employees with OT</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="summary-box bg-danger">
                                        <div class="summary-icon">
                                            <i class="fa fa-chart-line"></i>
                                        </div>
                                        <div class="summary-data">
                                            <h3><?php echo number_format($currentReport['data']['summary']['highest_ot'], 1); ?></h3>
                                            <p>Highest OT Hours</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Overtime by Department</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Department</th>
                                                            <th>Total Hours</th>
                                                            <th>Avg/Employee</th>
                                                            <th>% of Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['by_department'] as $dept): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($dept['department']); ?></td>
                                                            <td><?php echo number_format($dept['total_hours'], 1); ?></td>
                                                            <td><?php echo number_format($dept['avg_per_employee'], 1); ?></td>
                                                            <td>
                                                                <?php echo number_format(($dept['total_hours'] / $currentReport['data']['summary']['total_overtime_hours']) * 100, 1); ?>%
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="mt-3">
                                                <div id="overtime-chart" style="height: 250px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Top Overtime Employees</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Employee ID</th>
                                                            <th>Name</th>
                                                            <th>Department</th>
                                                            <th>OT Hours</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['top_employees'] as $emp): ?>
                                                        <tr>
                                                            <td><?php echo $emp['id']; ?></td>
                                                            <td><?php echo htmlspecialchars($emp['name']); ?></td>
                                                            <td><?php echo htmlspecialchars($emp['department']); ?></td>
                                                            <td><?php echo number_format($emp['hours'], 2); ?></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php elseif ($currentReport['type_id'] == 5): // Leave Summary ?>
                            
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Leave Summary</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="summary-box bg-primary">
                                                        <div class="summary-data text-center">
                                                            <h3><?php echo number_format($currentReport['data']['summary']['total_leave_days'], 1); ?></h3>
                                                            <p>Total Leave Days Used</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="leave-item">
                                                                <h4><?php echo number_format($currentReport['data']['summary']['vacation_leave'], 1); ?></h4>
                                                                <p>Vacation</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="leave-item">
                                                                <h4><?php echo number_format($currentReport['data']['summary']['sick_leave'], 1); ?></h4>
                                                                <p>Sick</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="leave-item">
                                                                <h4><?php echo number_format($currentReport['data']['summary']['emergency_leave'], 1); ?></h4>
                                                                <p>Emergency</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="leave-item">
                                                                <h4><?php echo number_format($currentReport['data']['summary']['official_business'], 1); ?></h4>
                                                                <p>Official Business</p>
                                                            </div>
                                                        </div>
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
                                            <h4>Leave by Type</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Leave Type</th>
                                                            <th>Total Days</th>
                                                            <th>Percentage</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['by_type'] as $type): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($type['type']); ?></td>
                                                            <td><?php echo number_format($type['days'], 1); ?></td>
                                                            <td><?php echo $type['percentage']; ?>%</td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="mt-3">
                                                <div id="leave-chart" style="height: 250px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Leave by Department</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Department</th>
                                                            <th>Headcount</th>
                                                            <th>Total Days</th>
                                                            <th>Avg/Employee</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['by_department'] as $dept): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($dept['department']); ?></td>
                                                            <td><?php echo $dept['headcount']; ?></td>
                                                            <td><?php echo number_format($dept['total_days'], 1); ?></td>
                                                            <td><?php echo number_format($dept['avg_per_employee'], 2); ?></td>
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
                            
                            <div class="alert alert-info">
                                <h4><i class="fa fa-info-circle"></i> Notice</h4>
                                <p>Detailed view for this report type is not available. Please download the report to view the complete data.</p>
                            </div>
                            
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php else: ?>
        <!-- Reports List & Generation Section -->
        <div class="row">
            <div class="col-md-8">
                <!-- Reports List -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Attendance Reports</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-toggle="collapse" data-target="#reports-list">
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body collapse show" id="reports-list">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped" id="attendance-reports-table">
                                <thead>
                                    <tr>
                                        <th>Report Name</th>
                                        <th>Type</th>
                                        <th>Period</th>
                                        <th>Generated On</th>
                                        <th>Format</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reports as $report): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($report['name']); ?></td>
                                        <td><?php echo $controller->getReportTypeName($report['type_id']); ?></td>
                                        <td>
                                            <?php echo date('M d', strtotime($report['date_from'])); ?> - 
                                            <?php echo date('M d, Y', strtotime($report['date_to'])); ?>
                                        </td>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="?view_report=<?php echo $report['id']; ?>" class="btn btn-sm btn-info">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-success download-report" data-id="<?php echo $report['id']; ?>">
                                                    <i class="fa fa-download"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger delete-report" data-id="<?php echo $report['id']; ?>">
                                                    <i class="fa fa-trash"></i>
                                                </button>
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
            
            <div class="col-md-4">
                <!-- Report Generation Form -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Generate New Report</h3>
                    </div>
                    <div class="card-body">
                        <form id="generate-report-form" method="post">
                            <input type="hidden" name="generate_report" value="1">
                            
                            <div class="form-group">
                                <label for="report-name">Report Name</label>
                                <input type="text" class="form-control" id="report-name" name="report_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="report-type">Report Type</label>
                                <select class="form-control" id="report-type" name="report_type" required>
                                    <option value="">Select Report Type</option>
                                    <?php foreach ($reportTypes as $type): ?>
                                    <option value="<?php echo $type['id']; ?>">
                                        <?php echo htmlspecialchars($type['name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="form-text text-muted report-description"></small>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="date-from">Date From</label>
                                    <input type="date" class="form-control" id="date-from" name="date_from" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="date-to">Date To</label>
                                    <input type="date" class="form-control" id="date-to" name="date_to" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="locations">Locations</label>
                                <select class="form-control" id="locations" name="locations[]" multiple>
                                    <option value="all" selected>All Locations</option>
                                    <?php foreach ($locations as $location): ?>
                                    <option value="<?php echo $location['id']; ?>">
                                        <?php echo htmlspecialchars($location['name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="form-text text-muted">Hold Ctrl key to select multiple locations</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="format">Output Format</label>
                                <select class="form-control" id="format" name="format" required>
                                    <option value="excel">Excel (.xlsx)</option>
                                    <option value="pdf">PDF</option>
                                    <option value="csv">CSV</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="save-template" name="save_template">
                                    <label class="custom-control-label" for="save-template">Save as template for future use</label>
                                </div>
                            </div>
                            
                            <div class="form-group template-name-group" style="display: none;">
                                <label for="template-name">Template Name</label>
                                <input type="text" class="form-control" id="template-name" name="template_name">
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fa fa-file-export"></i> Generate Report
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Report Templates -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h3 class="card-title">Saved Templates</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Monthly Attendance Summary
                                <button class="btn btn-sm btn-primary use-template" data-template="1">
                                    <i class="fa fa-file"></i> Use
                                </button>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                OT Analysis by Department
                                <button class="btn btn-sm btn-primary use-template" data-template="2">
                                    <i class="fa fa-file"></i> Use
                                </button>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Monthly Leave Status
                                <button class="btn btn-sm btn-primary use-template" data-template="3">
                                    <i class="fa fa-file"></i> Use
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Report Confirmation Modal -->
<div class="modal fade" id="delete-report-modal" tabindex="-1" role="dialog" aria-labelledby="deleteReportModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteReportModalLabel">Confirm Deletion</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this report? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirm-delete">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Email Report Modal -->
<div class="modal fade" id="email-report-modal" tabindex="-1" role="dialog" aria-labelledby="emailReportModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="emailReportModalLabel">Email Report</h5>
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
                        <input type="text" class="form-control" id="email-subject">
                    </div>
                    <div class="form-group">
                        <label for="email-message">Message</label>
                        <textarea class="form-control" id="email-message" rows="4"></textarea>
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
 * Helper function to get the appropriate badge class for a report format
 * 
 * @param string $format Report format
 * @return string CSS class name
 */
function getFormatBadgeClass($format) {
    $classes = [
        'excel' => 'success',
        'pdf' => 'danger',
        'csv' => 'info'
    ];
    
return isset($classes[$format]) ? $classes[$format] : 'secondary';
}

/**
 * Helper function to get the appropriate class for a progress bar based on percentage
 * 
 * @param float $percentage The percentage value
 * @return string CSS class name
 */
function getProgressBarClass($percentage) {
    if ($percentage >= 95) {
        return 'bg-success';
    } elseif ($percentage >= 90) {
        return 'bg-info';
    } elseif ($percentage >= 80) {
        return 'bg-warning';
    } else {
        return 'bg-danger';
    }
}

// Include footer
include "admin/includes/footer.php";
?>
