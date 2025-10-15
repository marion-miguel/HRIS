<?php
/**
 * Payslip List - Employee Portal
 * 
 * This page displays a list of the employee's payslips,
 * allowing them to view and download their pay records.
 * 
 * @package HRIS
 * @subpackage Employee/Payslips
 */

// Set page title and custom CSS/JS files
$pageTitle = "Payslips";
$pageCss = ["tables", "payslips"];
$pageJs = ["datatables"];

// Define current page for the sidebar active state
$currentPage = "payslips";

// Path configurations - using relative paths as requested
require_once "../../config/config.php";
require_once "../../includes/functions.php";

// Include header which includes the sidebar
require_once "../includes/header.php";

// Sample data - in a real application, this would come from the database
$payslips = [
    [
        "id" => "PS-202510-001",
        "period" => "October 11-25, 2025",
        "payment_date" => "2025-10-31",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ],
    [
        "id" => "PS-202509-002",
        "period" => "September 26 - October 10, 2025",
        "payment_date" => "2025-10-15",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ],
    [
        "id" => "PS-202509-001",
        "period" => "September 11-25, 2025",
        "payment_date" => "2025-09-30",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ],
    [
        "id" => "PS-202508-002",
        "period" => "August 26 - September 10, 2025",
        "payment_date" => "2025-09-15",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ],
    [
        "id" => "PS-202508-001",
        "period" => "August 11-25, 2025",
        "payment_date" => "2025-08-30",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ],
    [
        "id" => "PS-202507-002",
        "period" => "July 26 - August 10, 2025",
        "payment_date" => "2025-08-15",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ],
    [
        "id" => "PS-202507-001",
        "period" => "July 11-25, 2025",
        "payment_date" => "2025-07-31",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ],
    [
        "id" => "PS-202506-002",
        "period" => "June 26 - July 10, 2025",
        "payment_date" => "2025-07-15",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ],
    [
        "id" => "PS-202506-001",
        "period" => "June 11-25, 2025",
        "payment_date" => "2025-06-30",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ],
    [
        "id" => "PS-202505-002",
        "period" => "May 26 - June 10, 2025",
        "payment_date" => "2025-06-15",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ],
    [
        "id" => "PS-202505-001",
        "period" => "May 11-25, 2025",
        "payment_date" => "2025-05-30",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ],
    [
        "id" => "PS-202504-002",
        "period" => "April 26 - May 10, 2025",
        "payment_date" => "2025-05-15",
        "gross_pay" => 25000.00,
        "net_pay" => 21875.00,
        "status" => "Paid"
    ]
];

// Get the current year for filtering
$currentYear = date('Y');

// Calculate earnings summary
$totalGross = array_sum(array_column($payslips, 'gross_pay'));
$totalNet = array_sum(array_column($payslips, 'net_pay'));
$totalDeductions = $totalGross - $totalNet;
?>

<div class="page-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h1 class="page-header-title">Payslips</h1>
                    <p class="page-header-subtitle">View and download your payslip records</p>
                </div>
            </div>
        </div>
        
        <!-- Earnings Summary Cards -->
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="summary-card">
                            <div class="summary-icon bg-primary-soft">
                                <i class="fa fa-money-bill-wave text-primary"></i>
                            </div>
                            <div class="summary-content">
                                <h6 class="summary-title">Total Gross Earnings (YTD)</h6>
                                <h3 class="summary-value">₱<?php echo number_format($totalGross, 2); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="summary-card">
                            <div class="summary-icon bg-danger-soft">
                                <i class="fa fa-hand-holding-usd text-danger"></i>
                            </div>
                            <div class="summary-content">
                                <h6 class="summary-title">Total Deductions (YTD)</h6>
                                <h3 class="summary-value">₱<?php echo number_format($totalDeductions, 2); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="summary-card">
                            <div class="summary-icon bg-success-soft">
                                <i class="fa fa-wallet text-success"></i>
                            </div>
                            <div class="summary-content">
                                <h6 class="summary-title">Total Net Pay (YTD)</h6>
                                <h3 class="summary-value">₱<?php echo number_format($totalNet, 2); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Payslip History -->
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="card-header-title">Payslip History</h5>
                    </div>
                    <div class="col-auto">
                        <!-- Filter Options -->
                        <div class="d-flex align-items-center gap-3">
                            <div class="form-group mb-0">
                                <select class="form-select form-select-sm" id="yearFilter">
                                    <option value="<?php echo $currentYear; ?>"><?php echo $currentYear; ?></option>
                                    <option value="<?php echo $currentYear - 1; ?>"><?php echo $currentYear - 1; ?></option>
                                    <option value="all">All Years</option>
                                </select>
                            </div>
                            <div class="form-group mb-0">
                                <select class="form-select form-select-sm" id="monthFilter">
                                    <option value="all">All Months</option>
                                    <option value="January">January</option>
                                    <option value="February">February</option>
                                    <option value="March">March</option>
                                    <option value="April">April</option>
                                    <option value="May">May</option>
                                    <option value="June">June</option>
                                    <option value="July">July</option>
                                    <option value="August">August</option>
                                    <option value="September">September</option>
                                    <option value="October">October</option>
                                    <option value="November">November</option>
                                    <option value="December">December</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="payslipTable">
                        <thead>
                            <tr>
                                <th>Reference No.</th>
                                <th>Pay Period</th>
                                <th>Payment Date</th>
                                <th>Gross Pay</th>
                                <th>Net Pay</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($payslips as $payslip): ?>
                            <tr>
                                <td><?php echo $payslip['id']; ?></td>
                                <td><?php echo $payslip['period']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($payslip['payment_date'])); ?></td>
                                <td class="text-end">₱<?php echo number_format($payslip['gross_pay'], 2); ?></td>
                                <td class="text-end">₱<?php echo number_format($payslip['net_pay'], 2); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $payslip['status'] == 'Paid' ? 'success' : 
                                            ($payslip['status'] == 'Processing' ? 'warning' : 'danger'); 
                                    ?>">
                                        <?php echo $payslip['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="view.php?id=<?php echo $payslip['id']; ?>" class="btn btn-sm btn-icon btn-outline-primary" title="View Payslip">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon btn-outline-success payslip-download" data-id="<?php echo $payslip['id']; ?>" title="Download Payslip">
                                        <i class="fa fa-download"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Payroll Information -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-header-title">Payroll Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-section">
                            <h6 class="info-title">Payroll Schedule</h6>
                            <ul class="info-list">
                                <li><strong>Semi-Monthly Schedule:</strong>
                                    <ul>
                                        <li>Period 1: 11th to 25th - Payout on 30th/31st</li>
                                        <li>Period 2: 26th to 10th - Payout on 15th</li>
                                    </ul>
                                </li>
                                <li><strong>Note:</strong> If payout falls on a Sunday or holiday, payment is released on the previous working day</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-section">
                            <h6 class="info-title">Government Contributions</h6>
                            <ul class="info-list">
                                <li><strong>SSS:</strong> Computed based on monthly salary bracket</li>
                                <li><strong>PhilHealth:</strong> Computed based on prescribed percentage rates</li>
                                <li><strong>Pag-IBIG:</strong> Fixed contribution based on salary bracket</li>
                                <li><strong>Withholding Tax:</strong> Computed based on income tax tables</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <i class="fa fa-info-circle me-2"></i> For questions regarding your payslip details, please contact the HR Department.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize DataTable
        const payslipTable = new DataTable('#payslipTable', {
            order: [[2, 'desc']], // Sort by Payment Date (descending)
            pageLength: 10,
            language: {
                search: "Search payslips:",
                zeroRecords: "No payslips found",
                info: "Showing _START_ to _END_ of _TOTAL_ payslips",
                infoEmpty: "Showing 0 to 0 of 0 payslips",
                infoFiltered: "(filtered from _MAX_ total payslips)"
            }
        });
        
        // Year Filter
        const yearFilter = document.getElementById('yearFilter');
        yearFilter.addEventListener('change', function() {
            const selectedYear = this.value;
            
            if(selectedYear === 'all') {
                payslipTable.columns(2).search('').draw(); // Clear the filter
            } else {
                payslipTable.columns(2).search(selectedYear).draw();
            }
        });
        
        // Month Filter
        const monthFilter = document.getElementById('monthFilter');
        monthFilter.addEventListener('change', function() {
            const selectedMonth = this.value;
            
            if(selectedMonth === 'all') {
                payslipTable.columns(2).search('').draw(); // Clear the filter
            } else {
                payslipTable.columns(2).search(selectedMonth).draw();
            }
        });
        
        // Handle Payslip Download
        const downloadButtons = document.querySelectorAll('.payslip-download');
        downloadButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const payslipId = this.getAttribute('data-id');
                
                // In a real application, this would trigger a download
                alert(`Downloading payslip ${payslipId}...`);
            });
        });
    });
</script>

<?php
// Include footer
require_once "../includes/footer.php";
?>