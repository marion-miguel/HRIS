<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

/**
 * Government Reports - Manages government compliance reports
 * 
 * This file handles all government-related reports including SSS, PhilHealth,
 * Pag-IBIG, BIR, and other regulatory compliance reports.
 * 
 * @package HRIS
 * @subpackage Reports
 */

// Set page title and specific CSS/JS files to load
$pageTitle = "Government Reports";
$pageCss = ["reports", "tables"];
$pageJs = ["reports", "government-reports"];

// Include necessary configuration files
require_once "shared/config/config.php";

// Ensure user is authenticated and has proper permissions
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

// Controller class for government reports
class GovernmentReportsController {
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
     * Load available government report types
     */
    private function loadReportTypes() {
        // This would typically come from a database
        // For now using sample data
        $this->reportTypes = [
            [
                'id' => 1,
                'name' => 'SSS Contributions',
                'description' => 'Monthly SSS contribution report for remittance',
                'icon' => 'file-invoice-dollar',
                'code' => 'sss'
            ],
            [
                'id' => 2,
                'name' => 'PhilHealth Contributions',
                'description' => 'Monthly PhilHealth premium remittance report',
                'icon' => 'heartbeat',
                'code' => 'philhealth'
            ],
            [
                'id' => 3,
                'name' => 'Pag-IBIG Contributions',
                'description' => 'Monthly Pag-IBIG contribution report',
                'icon' => 'home',
                'code' => 'pagibig'
            ],
            [
                'id' => 4,
                'name' => 'BIR Form 2316',
                'description' => 'Annual certificate of compensation payment / tax withheld',
                'icon' => 'receipt',
                'code' => 'bir2316'
            ],
            [
                'id' => 5,
                'name' => 'BIR Form 1601-C',
                'description' => 'Monthly remittance report of income taxes withheld',
                'icon' => 'file-invoice',
                'code' => 'bir1601c'
            ],
            [
                'id' => 6,
                'name' => 'BIR Form 1604-CF',
                'description' => 'Annual report of income taxes withheld on compensation',
                'icon' => 'file-alt',
                'code' => 'bir1604cf'
            ],
            [
                'id' => 7,
                'name' => 'BIR Form 1701',
                'description' => 'Annual income tax return for self-employed individuals',
                'icon' => 'file-contract',
                'code' => 'bir1701'
            ],
            [
                'id' => 8,
                'name' => 'BIR Form 2307',
                'description' => 'Certificate of creditable tax withheld at source',
                'icon' => 'certificate',
                'code' => 'bir2307'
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
     * Load existing government reports
     */
    private function loadReports() {
        // This would typically come from a database
        // For now using sample data
        $this->reports = [
            [
                'id' => 1,
                'name' => 'September 2025 SSS Contributions',
                'type_id' => 1,
                'date_from' => '2025-09-01',
                'date_to' => '2025-09-30',
                'locations' => 'All Locations',
                'generated_on' => '2025-09-30',
                'generated_by' => 'Admin User',
                'format' => 'excel',
                'status' => 'Submitted',
                'submission_date' => '2025-10-05'
            ],
            [
                'id' => 2,
                'name' => 'September 2025 PhilHealth Contributions',
                'type_id' => 2,
                'date_from' => '2025-09-01',
                'date_to' => '2025-09-30',
                'locations' => 'All Locations',
                'generated_on' => '2025-09-30',
                'generated_by' => 'Admin User',
                'format' => 'excel',
                'status' => 'Submitted',
                'submission_date' => '2025-10-05'
            ],
            [
                'id' => 3,
                'name' => 'September 2025 Pag-IBIG Contributions',
                'type_id' => 3,
                'date_from' => '2025-09-01',
                'date_to' => '2025-09-30',
                'locations' => 'All Locations',
                'generated_on' => '2025-09-30',
                'generated_by' => 'Admin User',
                'format' => 'excel',
                'status' => 'Submitted',
                'submission_date' => '2025-10-05'
            ],
            [
                'id' => 4,
                'name' => 'September 2025 BIR Form 1601-C',
                'type_id' => 5,
                'date_from' => '2025-09-01',
                'date_to' => '2025-09-30',
                'locations' => 'All Locations',
                'generated_on' => '2025-09-30',
                'generated_by' => 'Admin User',
                'format' => 'pdf',
                'status' => 'Submitted',
                'submission_date' => '2025-10-10'
            ],
            [
                'id' => 5,
                'name' => 'Q3 2025 BIR Form 2307',
                'type_id' => 8,
                'date_from' => '2025-07-01',
                'date_to' => '2025-09-30',
                'locations' => 'All Locations',
                'generated_on' => '2025-10-01',
                'generated_by' => 'Admin User',
                'format' => 'pdf',
                'status' => 'Pending',
                'submission_date' => null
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
            case 1: // SSS Contributions
                return [
                    'summary' => [
                        'total_employees' => 845,
                        'total_employer_share' => 845000.00,
                        'total_employee_share' => 845000.00,
                        'total_ec' => 8450.00,
                        'grand_total' => 1698450.00
                    ],
                    'employee_types' => [
                        ['type' => 'Regular', 'count' => 782, 'total' => 1570820.00],
                        ['type' => 'Probationary', 'count' => 63, 'total' => 127630.00]
                    ],
                    'locations' => [
                        ['name' => 'CAO', 'count' => 185, 'total' => 370925.00],
                        ['name' => 'AMC Nueva Ecija', 'count' => 175, 'total' => 350175.00],
                        ['name' => 'Wise Buy Lucena', 'count' => 165, 'total' => 330825.00],
                        ['name' => 'Wise Choice Malabon', 'count' => 160, 'total' => 320800.00],
                        ['name' => 'Bravo CAA', 'count' => 160, 'total' => 325725.00]
                    ],
                    'sample_employees' => [
                        ['id' => '800001', 'name' => 'Juan Dela Cruz', 'position' => 'Operations Manager', 'sss_no' => '33-2258741-5', 'salary_credit' => 25000.00, 'ee_share' => 1125.00, 'er_share' => 1125.00, 'ec' => 10.00, 'total' => 2260.00],
                        ['id' => '800002', 'name' => 'Maria Santos', 'position' => 'HR Manager', 'sss_no' => '33-2559856-8', 'salary_credit' => 25000.00, 'ee_share' => 1125.00, 'er_share' => 1125.00, 'ec' => 10.00, 'total' => 2260.00],
                        ['id' => '200001', 'name' => 'Roberto Reyes', 'position' => 'Site Supervisor', 'sss_no' => '33-7896541-2', 'salary_credit' => 20000.00, 'ee_share' => 900.00, 'er_share' => 900.00, 'ec' => 10.00, 'total' => 1810.00],
                        ['id' => '300001', 'name' => 'Ana Gonzales', 'position' => 'Site Supervisor', 'sss_no' => '34-1234567-8', 'salary_credit' => 20000.00, 'ee_share' => 900.00, 'er_share' => 900.00, 'ec' => 10.00, 'total' => 1810.00],
                        ['id' => '400001', 'name' => 'Pedro Lim', 'position' => 'Site Supervisor', 'sss_no' => '33-9876543-2', 'salary_credit' => 20000.00, 'ee_share' => 900.00, 'er_share' => 900.00, 'ec' => 10.00, 'total' => 1810.00]
                    ]
                ];
            
            case 3: // Pag-IBIG Contributions
                return [
                    'summary' => [
                        'total_employees' => 845,
                        'total_employer_share' => 338000.00,
                        'total_employee_share' => 338000.00,
                        'grand_total' => 676000.00
                    ],
                    'employee_types' => [
                        ['type' => 'Regular', 'count' => 782, 'total' => 625600.00],
                        ['type' => 'Probationary', 'count' => 63, 'total' => 50400.00]
                    ],
                    'locations' => [
                        ['name' => 'CAO', 'count' => 185, 'total' => 148000.00],
                        ['name' => 'AMC Nueva Ecija', 'count' => 175, 'total' => 140000.00],
                        ['name' => 'Wise Buy Lucena', 'count' => 165, 'total' => 132000.00],
                        ['name' => 'Wise Choice Malabon', 'count' => 160, 'total' => 128000.00],
                        ['name' => 'Bravo CAA', 'count' => 160, 'total' => 128000.00]
                    ],
                    'sample_employees' => [
                        ['id' => '800001', 'name' => 'Juan Dela Cruz', 'position' => 'Operations Manager', 'pagibig_no' => '1234-5678-9012', 'monthly_comp' => 45000.00, 'ee_share' => 100.00, 'er_share' => 100.00, 'total' => 200.00],
                        ['id' => '800002', 'name' => 'Maria Santos', 'position' => 'HR Manager', 'pagibig_no' => '2345-6789-0123', 'monthly_comp' => 42000.00, 'ee_share' => 100.00, 'er_share' => 100.00, 'total' => 200.00],
                        ['id' => '200001', 'name' => 'Roberto Reyes', 'position' => 'Site Supervisor', 'pagibig_no' => '3456-7890-1234', 'monthly_comp' => 35000.00, 'ee_share' => 100.00, 'er_share' => 100.00, 'total' => 200.00],
                        ['id' => '300001', 'name' => 'Ana Gonzales', 'position' => 'Site Supervisor', 'pagibig_no' => '4567-8901-2345', 'monthly_comp' => 35000.00, 'ee_share' => 100.00, 'er_share' => 100.00, 'total' => 200.00],
                        ['id' => '400001', 'name' => 'Pedro Lim', 'position' => 'Site Supervisor', 'pagibig_no' => '5678-9012-3456', 'monthly_comp' => 35000.00, 'ee_share' => 100.00, 'er_share' => 100.00, 'total' => 200.00]
                    ]
                ];
                
            case 5: // BIR Form 1601-C
                return [
                    'summary' => [
                        'total_employees' => 845,
                        'total_taxable_compensation' => 35487250.00,
                        'total_tax_withheld' => 826150.00,
                        'total_tax_remitted' => 826150.00
                    ],
                    'tax_details' => [
                        'withholding_agent' => [
                            'tin' => '123-456-789-000',
                            'name' => 'Company Name Corporation',
                            'address' => '123 Main Street, Makati City, Metro Manila'
                        ],
                        'period_covered' => 'September 2025',
                        'category' => 'MR',
                        'atc' => 'WC157',
                        'classification' => 'Private',
                        'year_end' => '12/31'
                    ],
                    'tax_by_bracket' => [
                        ['bracket' => 'Up to ₱20,833', 'rate' => '0%', 'count' => 480, 'tax_base' => 9984000.00, 'tax_due' => 0.00],
                        ['bracket' => '₱20,834 to ₱33,333', 'rate' => '15% - 2,500', 'count' => 210, 'tax_base' => 6930000.00, 'tax_due' => 162450.00],
                        ['bracket' => '₱33,334 to ₱66,667', 'rate' => '20% - 10,833', 'count' => 98, 'tax_base' => 6517360.00, 'tax_due' => 281750.00],
                        ['bracket' => '₱66,668 to ₱166,667', 'rate' => '25% - 40,833', 'count' => 45, 'tax_base' => 7522500.00, 'tax_due' => 265890.00],
                        ['bracket' => '₱166,668 to ₱666,667', 'rate' => '30% - 200,000', 'count' => 12, 'tax_base' => 4533390.00, 'tax_due' => 116060.00]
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
            'format' => $formData['format'],
            'status' => 'Pending',
            'submission_date' => null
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
    
    /**
     * Get the icon of a report type by its ID
     * 
     * @param int $typeId The report type ID
     * @return string The icon of the report type
     */
    public function getReportTypeIcon($typeId) {
        foreach ($this->reportTypes as $type) {
            if ($type['id'] == $typeId) {
                return $type['icon'];
            }
        }
        return 'file-alt';
    }
    
    /**
     * Get the code of a report type by its ID
     * 
     * @param int $typeId The report type ID
     * @return string The code of the report type
     */
    public function getReportTypeCode($typeId) {
        foreach ($this->reportTypes as $type) {
            if ($type['id'] == $typeId) {
                return $type['code'];
            }
        }
        return '';
    }
}

// Initialize controller
$controller = new GovernmentReportsController();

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
                <i class="fa fa-building"></i> Government Reports
                <?php if ($currentReport): ?>
                <small>/ Viewing: <?php echo htmlspecialchars($currentReport['name']); ?></small>
                <?php endif; ?>
            </h1>
            <div class="breadcrumb">
                <a href="<?php echo BASE_URL; ?>admin/pages/reports/index.php">Reports Dashboard</a> /
                <span>Government Reports</span>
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
                            <i class="fa fa-<?php echo $controller->getReportTypeIcon($currentReport['type_id']); ?>"></i> 
                            <?php echo htmlspecialchars($currentReport['name']); ?>
                        </h3>
                        <div class="card-tools">
                            <a href="<?php echo BASE_URL; ?>admin/pages/reports/government-reports.php" class="btn btn-sm btn-secondary">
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
                                <?php if ($currentReport['status'] == 'Pending'): ?>
                                <button type="button" class="btn btn-sm btn-warning" id="mark-submitted">
                                    <i class="fa fa-check"></i> Mark as Submitted
                                </button>
                                <?php endif; ?>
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
                                        
                                        <dt class="col-sm-4">Status:</dt>
                                        <dd class="col-sm-8">
                                            <span class="badge badge-<?php echo getStatusBadgeClass($currentReport['status']); ?>">
                                                <?php echo $currentReport['status']; ?>
                                            </span>
                                            <?php if ($currentReport['submission_date']): ?>
                                            <small class="text-muted">(<?php echo date('M d, Y', strtotime($currentReport['submission_date'])); ?>)</small>
                                            <?php endif; ?>
                                        </dd>
                                        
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
                            <?php if ($currentReport['type_id'] == 1): // SSS Contributions ?>
                            
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>SSS Contributions Summary</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="summary-box bg-primary">
                                                        <div class="summary-data text-center">
                                                            <h3><?php echo $currentReport['data']['summary']['total_employees']; ?></h3>
                                                            <p>Total Employees</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="govt-item">
                                                                <h4>₱<?php echo number_format($currentReport['data']['summary']['total_employee_share'], 2); ?></h4>
                                                                <p>Employee Share</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="govt-item">
                                                                <h4>₱<?php echo number_format($currentReport['data']['summary']['total_employer_share'], 2); ?></h4>
                                                                <p>Employer Share</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="govt-item">
                                                                <h4>₱<?php echo number_format($currentReport['data']['summary']['grand_total'], 2); ?></h4>
                                                                <p>Total Remittance</p>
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
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>SSS Contributions by Location</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Location</th>
                                                            <th>Employee Count</th>
                                                            <th>Total Contribution</th>
                                                            <th>% of Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['locations'] as $loc): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($loc['name']); ?></td>
                                                            <td><?php echo $loc['count']; ?></td>
                                                            <td>₱<?php echo number_format($loc['total'], 2); ?></td>
                                                            <td>
                                                                <?php echo number_format(($loc['total'] / $currentReport['data']['summary']['grand_total']) * 100, 2); ?>%
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th>Total</th>
                                                            <th><?php echo $currentReport['data']['summary']['total_employees']; ?></th>
                                                            <th>₱<?php echo number_format($currentReport['data']['summary']['grand_total'], 2); ?></th>
                                                            <th>100.00%</th>
                                                        </tr>
                                                    </tfoot>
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
                                            <h4>Sample Employee Records</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>Employee ID</th>
                                                            <th>Name</th>
                                                            <th>Position</th>
                                                            <th>SSS Number</th>
                                                            <th>Salary Credit</th>
                                                            <th>EE Share</th>
                                                            <th>ER Share</th>
                                                            <th>EC</th>
                                                            <th>Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['sample_employees'] as $emp): ?>
                                                        <tr>
                                                            <td><?php echo $emp['id']; ?></td>
                                                            <td><?php echo htmlspecialchars($emp['name']); ?></td>
                                                            <td><?php echo htmlspecialchars($emp['position']); ?></td>
                                                            <td><?php echo $emp['sss_no']; ?></td>
                                                            <td>₱<?php echo number_format($emp['salary_credit'], 2); ?></td>
                                                            <td>₱<?php echo number_format($emp['ee_share'], 2); ?></td>
                                                            <td>₱<?php echo number_format($emp['er_share'], 2); ?></td>
                                                            <td>₱<?php echo number_format($emp['ec'], 2); ?></td>
                                                            <td>₱<?php echo number_format($emp['total'], 2); ?></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="mt-3 text-center">
                                                <button class="btn btn-primary" id="view-all-records">
                                                    <i class="fa fa-list"></i> View All Records
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php elseif ($currentReport['type_id'] == 5): // BIR Form 1601-C ?>
                            
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>BIR Form 1601-C Summary</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="summary-box bg-danger">
                                                        <div class="summary-data text-center">
                                                            <h3>₱<?php echo number_format($currentReport['data']['summary']['total_tax_withheld'], 2); ?></h3>
                                                            <p>Total Tax Withheld</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="govt-item">
                                                                <h4><?php echo $currentReport['data']['summary']['total_employees']; ?></h4>
                                                                <p>Total Employees</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="govt-item">
                                                                <h4>₱<?php echo number_format($currentReport['data']['summary']['total_taxable_compensation'], 2); ?></h4>
                                                                <p>Total Taxable Compensation</p>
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
                                <div class="col-md-5">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Tax Return Details</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="tax-form-details">
                                                <dl class="row">
                                                    <dt class="col-sm-5">TIN:</dt>
                                                    <dd class="col-sm-7"><?php echo $currentReport['data']['tax_details']['tin']; ?></dd>
                                                    
                                                    <dt class="col-sm-5">Withholding Agent:</dt>
                                                    <dd class="col-sm-7"><?php echo htmlspecialchars($currentReport['data']['tax_details']['name']); ?></dd>
                                                    
                                                    <dt class="col-sm-5">Address:</dt>
                                                    <dd class="col-sm-7"><?php echo htmlspecialchars($currentReport['data']['tax_details']['address']); ?></dd>
                                                    
                                                    <dt class="col-sm-5">Period Covered:</dt>
                                                    <dd class="col-sm-7"><?php echo htmlspecialchars($currentReport['data']['tax_details']['period_covered']); ?></dd>
                                                    
                                                    <dt class="col-sm-5">Category:</dt>
                                                    <dd class="col-sm-7"><?php echo $currentReport['data']['tax_details']['category']; ?></dd>
                                                    
                                                    <dt class="col-sm-5">ATC:</dt>
                                                    <dd class="col-sm-7"><?php echo $currentReport['data']['tax_details']['atc']; ?></dd>
                                                    
                                                    <dt class="col-sm-5">Classification:</dt>
                                                    <dd class="col-sm-7"><?php echo htmlspecialchars($currentReport['data']['tax_details']['classification']); ?></dd>
                                                    
                                                    <dt class="col-sm-5">Year End:</dt>
                                                    <dd class="col-sm-7"><?php echo $currentReport['data']['tax_details']['year_end']; ?></dd>
                                                </dl>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-7">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Tax Breakdown by Bracket</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Bracket</th>
                                                            <th>Rate</th>
                                                            <th>Count</th>
                                                            <th>Tax Base</th>
                                                            <th>Tax Due</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($currentReport['data']['tax_by_bracket'] as $bracket): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($bracket['bracket']); ?></td>
                                                            <td><?php echo htmlspecialchars($bracket['rate']); ?></td>
                                                            <td><?php echo $bracket['count']; ?></td>
                                                            <td>₱<?php echo number_format($bracket['tax_base'], 2); ?></td>
                                                            <td>₱<?php echo number_format($bracket['tax_due'], 2); ?></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th colspan="2">Total</th>
                                                            <th><?php echo $currentReport['data']['summary']['total_employees']; ?></th>
                                                            <th>₱<?php echo number_format($currentReport['data']['summary']['total_taxable_compensation'], 2); ?></th>
                                                            <th>₱<?php echo number_format($currentReport['data']['summary']['total_tax_withheld'], 2); ?></th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <div class="mt-3">
                                                <div id="tax-bracket-chart" style="height: 250px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                                <button class="btn btn-sm btn-primary" id="view-full-form">
                                                    <i class="fa fa-search"></i> View Full Form
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body text-center">
                                            <div class="form-preview">
                                                <img src="<?php echo BASE_URL; ?>assets/images/reports/bir-1601c-preview.png" alt="BIR Form 1601-C Preview" class="img-fluid">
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
                        <h3 class="card-title">Government Reports</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-toggle="collapse" data-target="#reports-list">
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body collapse show" id="reports-list">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped" id="government-reports-table">
                                <thead>
                                    <tr>
                                        <th>Report Name</th>
                                        <th>Type</th>
                                        <th>Period</th>
                                        <th>Generated On</th>
                                        <th>Status</th>
                                        <th>Format</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reports as $report): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($report['name']); ?></td>
                                        <td>
                                            <span class="d-inline-block">
                                                <i class="fa fa-<?php echo $controller->getReportTypeIcon($report['type_id']); ?> mr-1"></i>
                                                <?php echo $controller->getReportTypeName($report['type_id']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php echo date('M d', strtotime($report['date_from'])); ?> - 
                                            <?php echo date('M d, Y', strtotime($report['date_to'])); ?>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($report['generated_on'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo getStatusBadgeClass($report['status']); ?>">
                                                <?php echo $report['status']; ?>
                                            </span>
                                            <?php if ($report['submission_date']): ?>
                                            <small class="d-block text-muted"><?php echo date('M d', strtotime($report['submission_date'])); ?></small>
                                            <?php endif; ?>
                                        </td>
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
                                                <?php if ($report['status'] == 'Pending'): ?>
                                                <button type="button" class="btn btn-sm btn-warning mark-submitted" data-id="<?php echo $report['id']; ?>">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                                <?php endif; ?>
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
                
                <!-- Report Types Quick Access -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h3 class="card-title">Quick Access</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($reportTypes as $type): ?>
                            <div class="col-md-3">
                                <div class="report-type-card" data-report-type="<?php echo $type['id']; ?>">
                                    <div class="icon-container">
                                        <i class="fa fa-<?php echo $type['icon']; ?>"></i>
                                    </div>
                                    <h5><?php echo htmlspecialchars($type['name']); ?></h5>
                                </div>
                            </div>
                            <?php endforeach; ?>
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
                            
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fa fa-file-export"></i> Generate Report
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Submission Calendar -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h3 class="card-title">Submission Calendar</h3>
                    </div>
                    <div class="card-body">
                        <div class="submission-timeline">
                            <div class="timeline-item">
                                <div class="date">
                                    <span>10</span>
                                    <small>Oct</small>
                                </div>
                                <div class="content">
                                    <h5>BIR Form 1601-C</h5>
                                    <p>September 2025 Monthly Remittance</p>
                                </div>
                                <div class="status pending">
                                    <i class="fa fa-clock"></i>
                                </div>
                            </div>
                            
                            <div class="timeline-item">
                                <div class="date">
                                    <span>15</span>
                                    <small>Oct</small>
                                </div>
                                <div class="content">
                                    <h5>SSS, PhilHealth, Pag-IBIG</h5>
                                    <p>September 2025 Monthly Remittance</p>
                                </div>
                                <div class="status complete">
                                    <i class="fa fa-check"></i>
                                </div>
                            </div>
                            
                            <div class="timeline-item">
                                <div class="date">
                                    <span>31</span>
                                    <small>Oct</small>
                                </div>
                                <div class="content">
                                    <h5>BIR Form 2307</h5>
                                    <p>Q3 2025 Quarterly Remittance</p>
                                </div>
                                <div class="status pending">
                                    <i class="fa fa-clock"></i>
                                </div>
                            </div>
                            
                            <div class="timeline-item">
                                <div class="date">
                                    <span>10</span>
                                    <small>Nov</small>
                                </div>
                                <div class="content">
                                    <h5>BIR Form 1601-C</h5>
                                    <p>October 2025 Monthly Remittance</p>
                                </div>
                                <div class="status upcoming">
                                    <i class="fa fa-calendar"></i>
                                </div>
                            </div>
                        </div>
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

<!-- Mark as Submitted Modal -->
<div class="modal fade" id="submit-report-modal" tabindex="-1" role="dialog" aria-labelledby="submitReportModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="submitReportModalLabel">Mark Report as Submitted</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="submit-report-form">
                    <div class="form-group">
                        <label for="submission-date">Submission Date</label>
                        <input type="date" class="form-control" id="submission-date" required>
                    </div>
                    <div class="form-group">
                        <label for="submission-reference">Reference/Receipt Number</label>
                        <input type="text" class="form-control" id="submission-reference" placeholder="Optional">
                    </div>
                    <div class="form-group">
                        <label for="submission-notes">Notes</label>
                        <textarea class="form-control" id="submission-notes" rows="3" placeholder="Optional"></textarea>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="add-to-calendar" checked>
                            <label class="custom-control-label" for="add-to-calendar">Add to reminder calendar for next period</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirm-submission">Mark as Submitted</button>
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
 * Helper function to get the appropriate badge class for a report status
 ** 
 * @param string $status Report status
 * @return string CSS class name
 */
function getStatusBadgeClass($status) {
    $classes = [
        'Pending' => 'warning',
        'Submitted' => 'success',
        'Late' => 'danger'
    ];
    
    return isset($classes[$status]) ? $classes[$status] : 'secondary';
}

// Include footer
include "admin/includes/footer.php";
?>