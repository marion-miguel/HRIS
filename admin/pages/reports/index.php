<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}
/**
 * Reports Dashboard - Main entry point for all reporting features
 * 
 * This file serves as the controller for the reports dashboard, displaying
 * summary cards of all available report types and recent report activities.
 * 
 * @package HRIS
 * @subpackage Reports
 */

// Set page title and specific CSS/JS files to load
$pageTitle = "Reports Dashboard";
$pageCss = ["dashboard", "reports"];
$pageJs = ["reports"];

// Include necessary configuration files
require_once "shared/config/config.php";

// Ensure user is authenticated and has proper permissions
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: " . BASE_URL . "login.php");
    exit();
}

// Controller logic for handling report dashboard data
class ReportsDashboardController {
    private $recentReports = [];
    private $reportCounts = [];
    
    /**
     * Initialize the controller and fetch necessary data
     */
    public function __construct() {
        $this->getReportCounts();
        $this->getRecentReports();
    }
    
    /**
     * Get counts of different report types for dashboard cards
     */
    private function getReportCounts() {
        // This would typically query a database
        // For now using sample data
        $this->reportCounts = [
            'payroll' => 45,
            'attendance' => 38,
            'government' => 12,
            'analytics' => 7
        ];
    }
    
    /**
     * Get most recently generated reports for activity section
     */
    private function getRecentReports() {
        // This would typically query a database
        // For now using sample data
        $this->recentReports = [
            [
                'id' => 1,
                'name' => 'Monthly Payroll Summary',
                'type' => 'payroll',
                'date' => '2025-09-30',
                'generated_by' => 'Admin User'
            ],
            [
                'id' => 2,
                'name' => 'Employee Attendance Analysis',
                'type' => 'attendance',
                'date' => '2025-09-29',
                'generated_by' => 'Admin User'
            ],
            [
                'id' => 3,
                'name' => 'SSS Contribution Report',
                'type' => 'government',
                'date' => '2025-09-25',
                'generated_by' => 'Admin User'
            ],
            [
                'id' => 4,
                'name' => 'Employee Turnover Analysis',
                'type' => 'analytics',
                'date' => '2025-09-23',
                'generated_by' => 'Admin User'
            ],
            [
                'id' => 5,
                'name' => 'Overtime Cost Analysis',
                'type' => 'payroll',
                'date' => '2025-09-20',
                'generated_by' => 'Admin User'
            ]
        ];
    }
    
    /**
     * Get report counts for dashboard cards
     * 
     * @return array Report counts by type
     */
    public function getReportCountsData() {
        return $this->reportCounts;
    }
    
    /**
     * Get recent reports for activity section
     * 
     * @return array Recent report data
     */
    public function getRecentReportsData() {
        return $this->recentReports;
    }
}

// Initialize controller
$controller = new ReportsDashboardController();

// Get data for view
$reportCounts = $controller->getReportCountsData();
$recentReports = $controller->getRecentReportsData();

// Include header
include "admin/includes/header.php";
?>

<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <!-- Report Dashboard Heading -->
        <div class="dashboard-header">
            <h1>Reports Dashboard</h1>
            <div class="action-buttons">
                <button class="btn btn-primary" id="generate-report-btn">
                    <i class="fa fa-plus"></i> Generate New Report
                </button>
                <button class="btn btn-secondary" id="schedule-report-btn">
                    <i class="fa fa-calendar"></i> Schedule Report
                </button>
            </div>
        </div>
        
        <!-- Report Type Cards -->
        <div class="row report-cards">
            <div class="col-md-3">
                <div class="card report-card payroll">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fa fa-money-bill-alt"></i>
                        </div>
                        <div class="card-content">
                            <h3>Payroll Reports</h3>
                            <p class="report-count"><?php echo $reportCounts['payroll']; ?> Reports</p>
                            <a href="<?php echo BASE_URL; ?>admin/pages/reports/payroll-reports.php" class="card-link">
                                View Reports <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card report-card attendance">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fa fa-clock"></i>
                        </div>
                        <div class="card-content">
                            <h3>Attendance Reports</h3>
                            <p class="report-count"><?php echo $reportCounts['attendance']; ?> Reports</p>
                            <a href="<?php echo BASE_URL; ?>admin/pages/reports/attendance-reports.php" class="card-link">
                                View Reports <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card report-card government">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fa fa-building"></i>
                        </div>
                        <div class="card-content">
                            <h3>Government Reports</h3>
                            <p class="report-count"><?php echo $reportCounts['government']; ?> Reports</p>
                            <a href="<?php echo BASE_URL; ?>admin/pages/reports/government-reports.php" class="card-link">
                                View Reports <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card report-card analytics">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fa fa-chart-bar"></i>
                        </div>
                        <div class="card-content">
                            <h3>HR Analytics</h3>
                            <p class="report-count"><?php echo $reportCounts['analytics']; ?> Reports</p>
                            <a href="<?php echo BASE_URL; ?>admin/pages/reports/analytics.php" class="card-link">
                                View Reports <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Report Activities -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Report Activities</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-toggle="collapse" data-target="#recent-reports">
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body collapse show" id="recent-reports">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Report Name</th>
                                        <th>Type</th>
                                        <th>Date Generated</th>
                                        <th>Generated By</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentReports as $report): ?>
                                    <tr>
                                        <td><?php echo $report['name']; ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo getReportTypeBadgeClass($report['type']); ?>">
                                                <?php echo ucfirst($report['type']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($report['date'])); ?></td>
                                        <td><?php echo $report['generated_by']; ?></td>
                                        <td class="report-actions">
                                            <button class="btn btn-sm btn-info view-report" data-id="<?php echo $report['id']; ?>">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-success download-report" data-id="<?php echo $report['id']; ?>">
                                                <i class="fa fa-download"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary email-report" data-id="<?php echo $report['id']; ?>">
                                                <i class="fa fa-envelope"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-link">View All Report Activities</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Saved Report Templates -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Saved Report Templates</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-toggle="collapse" data-target="#report-templates">
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body collapse show" id="report-templates">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="template-card">
                                    <div class="template-icon">
                                        <i class="fa fa-file-alt"></i>
                                    </div>
                                    <h4>Monthly Payroll Summary</h4>
                                    <p>Last used: Sep 30, 2025</p>
                                    <button class="btn btn-sm btn-primary">Use Template</button>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="template-card">
                                    <div class="template-icon">
                                        <i class="fa fa-file-alt"></i>
                                    </div>
                                    <h4>SSS Monthly Contribution</h4>
                                    <p>Last used: Sep 25, 2025</p>
                                    <button class="btn btn-sm btn-primary">Use Template</button>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="template-card">
                                    <div class="template-icon">
                                        <i class="fa fa-file-alt"></i>
                                    </div>
                                    <h4>Attendance Summary</h4>
                                    <p>Last used: Sep 29, 2025</p>
                                    <button class="btn btn-sm btn-primary">Use Template</button>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="template-card">
                                    <div class="template-icon">
                                        <i class="fa fa-plus-circle"></i>
                                    </div>
                                    <h4>Create New Template</h4>
                                    <p>&nbsp;</p>
                                    <button class="btn btn-sm btn-outline-primary">Create</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Report Generation Modal -->
<div class="modal fade" id="generate-report-modal" tabindex="-1" role="dialog" aria-labelledby="generateReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="generateReportModalLabel">Generate New Report</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="generate-report-form">
                    <div class="form-group">
                        <label for="report-type">Report Type</label>
                        <select class="form-control" id="report-type" required>
                            <option value="">Select Report Type</option>
                            <option value="payroll">Payroll Report</option>
                            <option value="attendance">Attendance Report</option>
                            <option value="government">Government Report</option>
                            <option value="analytics">HR Analytics</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="report-template">Report Template</label>
                        <select class="form-control" id="report-template">
                            <option value="">Select Template (Optional)</option>
                            <option value="1">Monthly Payroll Summary</option>
                            <option value="2">SSS Monthly Contribution</option>
                            <option value="3">Attendance Summary</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="date-from">Date From</label>
                            <input type="date" class="form-control" id="date-from" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="date-to">Date To</label>
                            <input type="date" class="form-control" id="date-to" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Location</label>
                        <select class="form-control" id="location" multiple>
                            <option value="all" selected>All Locations</option>
                            <option value="cao">Central Admin Office (CAO)</option>
                            <option value="amc_ne">AMC Nueva Ecija</option>
                            <option value="wise_buy">Wise Buy Lucena</option>
                            <option value="wise_choice">Wise Choice Malabon</option>
                            <option value="bravo">Bravo CAA</option>
                        </select>
                        <small class="form-text text-muted">Hold Ctrl key to select multiple locations</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="report-format">Output Format</label>
                        <select class="form-control" id="report-format" required>
                            <option value="excel">Excel (.xlsx)</option>
                            <option value="pdf">PDF</option>
                            <option value="csv">CSV</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="save-template">
                            <label class="custom-control-label" for="save-template">Save as template for future use</label>
                        </div>
                    </div>
                    
                    <div class="form-group template-name-group" style="display: none;">
                        <label for="template-name">Template Name</label>
                        <input type="text" class="form-control" id="template-name" placeholder="Enter template name">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="generate-report-submit">Generate Report</button>
            </div>
        </div>
    </div>
</div>

<?php
/**
 * Helper function to get the appropriate badge class for a report type
 * 
 * @param string $type Report type
 * @return string CSS class name
 */
function getReportTypeBadgeClass($type) {
    $classes = [
        'payroll' => 'primary',
        'attendance' => 'info',
        'government' => 'warning',
        'analytics' => 'success'
    ];
    
    return isset($classes[$type]) ? $classes[$type] : 'secondary';
}

// Include footer
include "admin/includes/footer.php";
?>