<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

/**
 * Payroll Reports - Manages and displays various payroll-related reports
 * 
 * This file handles all payroll report functionality including generating,
 * viewing, and exporting reports for payroll data across all locations.
 * 
 * @package HRIS
 * @subpackage Reports
 */

// Set page title and specific CSS/JS files to load
$pageTitle = "Payroll Reports";
$pageCss = ["reports", "tables"];
$pageJs = ["reports", "payroll-reports"];

// Include necessary configuration files
require_once "shared/config/config.php";

// Ensure user is authenticated and has proper permissions
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

// Controller class for payroll reports
class PayrollReportsController {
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
     * Load available payroll report types
     */
    private function loadReportTypes() {
        // This would typically come from a database
        // For now using sample data
        $this->reportTypes = [
            [
                'id' => 1,
                'name' => 'Payroll Summary',
                'description' => 'Comprehensive summary of payroll by period',
                'icon' => 'file-alt'
            ],
            [
                'id' => 2,
                'name' => 'Salary Distribution',
                'description' => 'Analysis of salary distribution across departments and positions',
                'icon' => 'chart-pie'
            ],
            [
                'id' => 3,
                'name' => 'Deductions Summary',
                'description' => 'Summary of all deductions by type and employee',
                'icon' => 'calculator'
            ],
            [
                'id' => 4,
                'name' => 'Overtime Reports',
                'description' => 'Detailed breakdown of overtime hours and costs',
                'icon' => 'clock'
            ],
            [
                'id' => 5,
                'name' => 'Bank Transfer Report',
                'description' => 'BDO format bank transfer details for payroll processing',
                'icon' => 'university'
            ],
            [
                'id' => 6,
                'name' => 'Annual Compensation',
                'description' => 'Yearly compensation summary including benefits and bonuses',
                'icon' => 'calendar'
            ],
            [
                'id' => 7,
                'name' => '13th Month Report',
                'description' => 'Calculation and distribution of 13th month pay',
                'icon' => 'gift'
            ],
            [
                'id' => 8,
                'name' => 'CAO Allocation',
                'description' => 'Central Admin Office cost allocation breakdown by site',
                'icon' => 'building'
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
     * Load existing payroll reports
     */
    private function loadReports() {
        // This would typically come from a database
        // For now using sample data
        $this->reports = [
            [
                'id' => 1,
                'name' => 'September 2025 Semi-Monthly Payroll',
                'type_id' => 1,
                'date_from' => '2025-09-11',
                'date_to' => '2025-09-25',
                'locations' => 'All Locations',
                'generated_on' => '2025-09-30',
                'generated_by' => 'Admin User',
                'format' => 'excel'
            ],
            [
                'id' => 2,
                'name' => 'Q3 2025 Overtime Analysis',
                'type_id' => 4,
                'date_from' => '2025-07-01',
                'date_to' => '2025-09-30',
                'locations' => 'All Locations',
                'generated_on' => '2025-10-01',
                'generated_by' => 'Admin User',
                'format' => 'pdf'
            ],
            [
                'id' => 3,
                'name' => 'September 2025 Bank Transfer Report',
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
                'name' => 'Q3 2025 CAO Cost Allocation',
                'type_id' => 8,
                'date_from' => '2025-07-01',
                'date_to' => '2025-09-30',
                'locations' => 'CAO',
                'generated_on' => '2025-10-01',
                'generated_by' => 'Admin User',
                'format' => 'excel'
            ],
            [
                'id' => 5,
                'name' => 'September 2025 Deductions Summary',
                'type_id' => 3,
                'date_from' => '2025-09-01',
                'date_to' => '2025-09-30',
                'locations' => 'All Locations',
                'generated_on' => '2025-09-30',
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
            case 1: // Payroll Summary
                return [
                    'summary' => [
                        'total_employees' => 845,
                        'total_gross' => 12580750.00,
                        'total_deductions' => 2516150.00,
                        'total_net' => 10064600.00,
                        'period' => 'September 11-25, 2025'
                    ],
                    'departments' => [
                        ['name' => 'Operations', 'employees' => 425, 'payroll' => 5032300.00],
                        ['name' => 'Admin', 'employees' => 120, 'payroll' => 1678200.00],
                        ['name' => 'Sales', 'employees' => 185, 'payroll' => 2593537.50],
                        ['name' => 'Finance', 'employees' => 65, 'payroll' => 1452875.00],
                        ['name' => 'IT', 'employees' => 50, 'payroll' => 1823837.50]
                    ],
                    'top_locations' => [
                        ['name' => 'AMC Nueva Ecija', 'amount' => 3142687.50],
                        ['name' => 'Wise Buy Lucena', 'amount' => 2327368.75],
                        ['name' => 'CAO', 'amount' => 2159317.50],
                        ['name' => 'Wise Choice Malabon', 'amount' => 1257075.00],
                        ['name' => 'Bravo CAA', 'amount' => 1178151.25]
                    ]
                ];
            
            case 3: // Deductions Summary
                return [
                    'summary' => [
                        'total_deductions' => 2516150.00,
                        'sss' => 845000.00,
                        'philhealth' => 507000.00,
                        'pagibig' => 338000.00,
                        'tax' => 826150.00
                    ],
                    'by_type' => [
                        ['type' => 'SSS', 'amount' => 845000.00, 'percentage' => 33.58],
                        ['type' => 'PhilHealth', 'amount' => 507000.00, 'percentage' => 20.15],
                        ['type' => 'Pag-IBIG', 'amount' => 338000.00, 'percentage' => 13.43],
                        ['type' => 'Withholding Tax', 'amount' => 826150.00, 'percentage' => 32.83]
                    ],
                    'by_employee_level' => [
                        ['level' => 'Rank & File', 'headcount' => 625, 'total' => 1132267.50],
                        ['level' => 'Supervisory', 'headcount' => 150, 'total' => 628037.50],
                        ['level' => 'Managerial', 'headcount' => 70, 'total' => 755845.00]
                    ]
                ];
                
            case 8: // CAO Allocation
                return [
                    'summary' => [
                        'total_cao_cost' => 2159317.50,
                        'allocated_sites' => 37
                    ],
                    'allocation' => [
                        ['site' => 'AMC Nueva Ecija', 'percentage' => 15.0, 'amount' => 323897.63],
                        ['site' => 'Wise Buy Lucena', 'percentage' => 12.5, 'amount' => 269914.69],
                        ['site' => 'Wise Choice Malabon', 'percentage' => 10.0, 'amount' => 215931.75],
                        ['site' => 'Bravo CAA', 'percentage' => 8.5, 'amount' => 183541.99],
                        ['site' => 'Other Sites (33)', 'percentage' => 54.0, 'amount' => 1166031.45]
                    ],
                    'by_department' => [
                        ['department' => 'Executive Office', 'headcount' => 8, 'total' => 431863.50],
                        ['department' => 'Finance & Accounting', 'headcount' => 15, 'total' => 582015.73],
                        ['department' => 'HR & Admin', 'headcount' => 12, 'total' => 431863.50],
                        ['department' => 'IT', 'headcount' => 10, 'total' => 388677.15],
                        ['department' => 'Operations Support', 'headcount' => 18, 'total' => 324897.63]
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
$controller = new PayrollReportsController();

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
                <i class="fa fa-money-bill-alt"></i> Payroll Reports
                <?php if ($currentReport): ?>
                <small>/ Viewing: <?php echo htmlspecialchars($currentReport['name']); ?></small>
                <?php endif; ?>
            </h1>
            <div class="breadcrumb">
                <a href="<?php echo BASE_URL; ?>admin/pages/reports/index.php">Reports Dashboard</a> /
                <span>Payroll Reports</span>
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
                            <a href="<?php echo BASE_URL; ?>admin/pages/reports/payroll-reports.php" class="btn btn-sm btn-secondary">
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
                            <?php if ($currentReport['type_id'] == 1): // Payroll Summary ?>
                            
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
                                            <i class="fa fa-hand-holding-usd"></i>
                                        </div>
                                        <div class="summary-data">
                                            <h3>₱<?php echo number_format($currentReport['data']['summary']['total_gross'], 2); ?></h3>
                                            <p>Total Gross Pay</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="summary-box bg-warning">
                                        <div class="summary-icon">
                                            <i class="fa fa-minus-circle"></i>
                                        </div>
                                        <div class="summary-data">
                                            <h3>₱<?php echo number_format($currentReport['data']['summary']['total_deductions'], 2); ?></h3>
                                            <p>Total Deductions</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="summary-box bg-info">
                                        <div class="summary-icon">
                                            <i class="fa fa-money-bill-wave"></i>
                                        </div>
                                        <div class="summary-data">
                                            <h3>₱<?php echo number_format($currentReport['data']['summary']['total_net'], 2); ?></h3>
                                            <p>Total Net Pay</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Payroll by Department</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Department</th>
                                                            <th>Employees</th>
                                                            <th>Payroll Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['departments'] as $dept): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($dept['name']); ?></td>
                                                            <td><?php echo $dept['employees']; ?></td>
                                                            <td>₱<?php echo number_format($dept['payroll'], 2); ?></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th>Total</th>
                                                            <th><?php echo $currentReport['data']['summary']['total_employees']; ?></th>
                                                            <th>₱<?php echo number_format($currentReport['data']['summary']['total_gross'], 2); ?></th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Top Locations by Payroll</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Location</th>
                                                            <th>Payroll Amount</th>
                                                            <th>% of Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['top_locations'] as $loc): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($loc['name']); ?></td>
                                                            <td>₱<?php echo number_format($loc['amount'], 2); ?></td>
                                                            <td><?php echo number_format(($loc['amount'] / $currentReport['data']['summary']['total_gross']) * 100, 2); ?>%</td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="mt-3">
                                                <div id="locations-chart" style="height: 250px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php elseif ($currentReport['type_id'] == 3): // Deductions Summary ?>
                            
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Deductions Summary</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="summary-box bg-warning">
                                                        <div class="summary-data text-center">
                                                            <h3>₱<?php echo number_format($currentReport['data']['summary']['total_deductions'], 2); ?></h3>
                                                            <p>Total Deductions</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="deduction-item">
                                                                <h4>₱<?php echo number_format($currentReport['data']['summary']['sss'], 2); ?></h4>
                                                                <p>SSS</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="deduction-item">
                                                                <h4>₱<?php echo number_format($currentReport['data']['summary']['philhealth'], 2); ?></h4>
                                                                <p>PhilHealth</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="deduction-item">
                                                                <h4>₱<?php echo number_format($currentReport['data']['summary']['pagibig'], 2); ?></h4>
                                                                <p>Pag-IBIG</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="deduction-item">
                                                                <h4>₱<?php echo number_format($currentReport['data']['summary']['tax'], 2); ?></h4>
                                                                <p>Withholding Tax</p>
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
                                            <h4>Deductions by Type</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Type</th>
                                                            <th>Amount</th>
                                                            <th>Percentage</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['by_type'] as $type): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($type['type']); ?></td>
                                                            <td>₱<?php echo number_format($type['amount'], 2); ?></td>
                                                            <td><?php echo $type['percentage']; ?>%</td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="mt-3">
                                                <div id="deductions-chart" style="height: 250px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Deductions by Employee Level</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Employee Level</th>
                                                            <th>Headcount</th>
                                                            <th>Total Deductions</th>
                                                            <th>Avg. Per Employee</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['by_employee_level'] as $level): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($level['level']); ?></td>
                                                            <td><?php echo $level['headcount']; ?></td>
                                                            <td>₱<?php echo number_format($level['total'], 2); ?></td>
                                                            <td>₱<?php echo number_format($level['total'] / $level['headcount'], 2); ?></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <?php
                                                        $totalHeadcount = 0;
                                                        $totalDeductions = 0;
                                                        foreach ($currentReport['data']['by_employee_level'] as $level) {
                                                            $totalHeadcount += $level['headcount'];
                                                            $totalDeductions += $level['total'];
                                                        }
                                                        ?>
                                                        <tr>
                                                            <th>Total</th>
                                                            <th><?php echo $totalHeadcount; ?></th>
                                                            <th>₱<?php echo number_format($totalDeductions, 2); ?></th>
                                                            <th>₱<?php echo number_format($totalDeductions / $totalHeadcount, 2); ?></th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php elseif ($currentReport['type_id'] == 8): // CAO Allocation ?>
                            
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>CAO Cost Allocation Summary</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="summary-box bg-primary">
                                                        <div class="summary-data text-center">
                                                            <h3>₱<?php echo number_format($currentReport['data']['summary']['total_cao_cost'], 2); ?></h3>
                                                            <p>Total CAO Cost</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="summary-box bg-info">
                                                        <div class="summary-data text-center">
                                                            <h3><?php echo $currentReport['data']['summary']['allocated_sites']; ?></h3>
                                                            <p>Allocated Sites</p>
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
                                            <h4>Site Allocation Breakdown</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Site</th>
                                                            <th>Percentage</th>
                                                            <th>Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['allocation'] as $site): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($site['site']); ?></td>
                                                            <td><?php echo $site['percentage']; ?>%</td>
                                                            <td>₱<?php echo number_format($site['amount'], 2); ?></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th>Total</th>
                                                            <th>100%</th>
                                                            <th>₱<?php echo number_format($currentReport['data']['summary']['total_cao_cost'], 2); ?></th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <div class="mt-3">
                                                <div id="allocation-chart" style="height: 250px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>CAO Departments</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Department</th>
                                                            <th>Headcount</th>
                                                            <th>Total Cost</th>
                                                            <th>% of CAO</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['by_department'] as $dept): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($dept['department']); ?></td>
                                                            <td><?php echo $dept['headcount']; ?></td>
                                                            <td>₱<?php echo number_format($dept['total'], 2); ?></td>
                                                            <td><?php echo number_format(($dept['total'] / $currentReport['data']['summary']['total_cao_cost']) * 100, 2); ?>%</td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <?php
                                                        $totalHeadcount = 0;
                                                        $totalCost = 0;
                                                        foreach ($currentReport['data']['by_department'] as $dept) {
                                                            $totalHeadcount += $dept['headcount'];
                                                            $totalCost += $dept['total'];
                                                        }
                                                        ?>
                                                        <tr>
                                                            <th>Total</th>
                                                            <th><?php echo $totalHeadcount; ?></th>
                                                            <th>₱<?php echo number_format($totalCost, 2); ?></th>
                                                            <th>100%</th>
                                                        </tr>
                                                    </tfoot>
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
                        <h3 class="card-title">Payroll Reports</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-toggle="collapse" data-target="#reports-list">
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body collapse show" id="reports-list">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped" id="payroll-reports-table">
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
                                        <td><?php echo date('M d, Y', strtotime($report['generated_on'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo getFormatBadgeClass($report['format']); ?>">
                                                <?php echo strtoupper($report['format']); ?>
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
                                Monthly Payroll Summary
                                <button class="btn btn-sm btn-primary use-template" data-template="1">
                                    <i class="fa fa-file"></i> Use
                                </button>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                SSS Monthly Contribution
                                <button class="btn btn-sm btn-primary use-template" data-template="2">
                                    <i class="fa fa-file"></i> Use
                                </button>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                CAO Cost Allocation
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

// Include footer
include "admin/includes/footer.php";
?>