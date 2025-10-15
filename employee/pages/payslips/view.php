<?php
/**
 * View Payslip - Employee Portal
 * 
 * This page displays the detailed view of a specific payslip,
 * showing earnings, deductions, and payment details.
 * 
 * @package HRIS
 * @subpackage Employee/Payslips
 */

// Set page title and custom CSS/JS files
$pageTitle = "View Payslip";
$pageCss = ["payslips"];
$pageJs = ["payslips"];

// Define current page for the sidebar active state
$currentPage = "payslips";

// Path configurations - using relative paths as requested
require_once "../../config/config.php";
require_once "../../includes/functions.php";

// Get payslip ID from URL
$payslipId = isset($_GET['id']) ? $_GET['id'] : '';

// If no payslip ID provided, redirect to index
if (empty($payslipId)) {
    header('Location: index.php');
    exit;
}

// Include header which includes the sidebar
require_once "../includes/header.php";
?>

<div class="page-content">
    <div class="container-fluid">
        <!-- Page Header with Actions -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h1 class="page-header-title">Payslip Details</h1>
                    <p class="page-header-subtitle">Reference No: <?php echo $payslipId; ?></p>
                </div>
                <div class="col-auto">
                    <div class="btn-group">
                        <a href="index.php" class="btn btn-outline-primary">
                            <i class="fa fa-arrow-left"></i> Back to List
                        </a>
                        <button type="button" class="btn btn-outline-success" id="downloadPayslip">
                            <i class="fa fa-download"></i> Download
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="printPayslip">
                            <i class="fa fa-print"></i> Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="payslip-container" id="payslipContent">
            <!-- Payslip Header -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="company-name">HRIS Company Inc.</h5>
                            <p class="company-address">123 Main Street, Makati City<br>Metro Manila, Philippines</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h2 class="payslip-title">PAYSLIP</h2>
                            <div class="payslip-period">
                                <strong>Pay Period:</strong> <?php echo $payslip['period']; ?><br>
                                <strong>Payment Date:</strong> <?php echo date('F d, Y', strtotime($payslip['payment_date'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Employee Information -->
                    <div class="employee-info mt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="employee-details">
                                    <tr>
                                        <td><strong>Employee ID:</strong></td>
                                        <td><?php echo $employee['id']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Name:</strong></td>
                                        <td><?php echo $employee['name']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Position:</strong></td>
                                        <td><?php echo $employee['position']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Department:</strong></td>
                                        <td><?php echo $employee['department']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Location:</strong></td>
                                        <td><?php echo $employee['location']; ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="employee-details">
                                    <tr>
                                        <td><strong>Bank Account:</strong></td>
                                        <td><?php echo $employee['bank_account']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tax ID (TIN):</strong></td>
                                        <td><?php echo $employee['tax_id']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>SSS No:</strong></td>
                                        <td><?php echo $employee['sss_number']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>PhilHealth ID:</strong></td>
                                        <td><?php echo $employee['philhealth_id']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Pag-IBIG ID:</strong></td>
                                        <td><?php echo $employee['pagibig_id']; ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Payslip Details -->
            <div class="row">
                <div class="col-md-6">
                    <!-- Earnings Section -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-header-title">Earnings</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0 payslip-table">
                                    <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th class="text-end">Amount (₱)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($earnings as $earning): ?>
                                        <tr>
                                            <td><?php echo $earning['description']; ?></td>
                                            <td class="text-end"><?php echo number_format($earning['amount'], 2); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Total Earnings</th>
                                            <th class="text-end"><?php echo number_format($totalEarnings, 2); ?></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Attendance Summary -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-header-title">Attendance Summary</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0 payslip-table">
                                    <tbody>
                                        <tr>
                                            <td>Cut-off Days</td>
                                            <td class="text-end"><?php echo $payslip['cut_off_days']; ?> days</td>
                                        </tr>
                                        <tr>
                                            <td>Working Days</td>
                                            <td class="text-end"><?php echo $payslip['working_days']; ?> days</td>
                                        </tr>
                                        <tr>
                                            <td>Absences</td>
                                            <td class="text-end"><?php echo $payslip['absences']; ?> days</td>
                                        </tr>
                                        <tr>
                                            <td>Lates/Undertime</td>
                                            <td class="text-end"><?php echo $payslip['lates']; ?> minutes</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <!-- Deductions Section -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-header-title">Deductions</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table mb-0 payslip-table">
                                    <thead>
                                        <tr>
                                            <th>Description</th>
                                            <th class="text-end">Amount (₱)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($deductions as $deduction): ?>
                                        <tr>
                                            <td><?php echo $deduction['description']; ?></td>
                                            <td class="text-end"><?php echo number_format($deduction['amount'], 2); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Total Deductions</th>
                                            <th class="text-end"><?php echo number_format($totalDeductions, 2); ?></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Net Pay Section -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-header-title">Net Pay</h5>
                        </div>
                        <div class="card-body">
                            <div class="net-pay-summary">
                                <div class="row">
                                    <div class="col-6">
                                        <span class="net-pay-label">Total Earnings:</span>
                                    </div>
                                    <div class="col-6 text-end">
                                        <span class="net-pay-value">₱<?php echo number_format($totalEarnings, 2); ?></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <span class="net-pay-label">Total Deductions:</span>
                                    </div>
                                    <div class="col-6 text-end">
                                        <span class="net-pay-value text-danger">- ₱<?php echo number_format($totalDeductions, 2); ?></span>
                                    </div>
                                </div>
                                <div class="net-pay-divider"></div>
                                <div class="row">
                                    <div class="col-6">
                                        <span class="net-pay-total">Net Pay:</span>
                                    </div>
                                    <div class="col-6 text-end">
                                        <span class="net-pay-total-value">₱<?php echo number_format($netPay, 2); ?></span>
                                    </div>
                                </div>
                                <div class="payment-method">
                                    <span class="payment-method-label">Payment Method:</span>
                                    <span class="payment-method-value"><?php echo $payslip['payment_method']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- YTD Summary -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-header-title">Year-to-Date Summary (<?php echo date('Y'); ?>)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 payslip-table">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th class="text-end">Amount (₱)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Total Gross Earnings</td>
                                    <td class="text-end"><?php echo number_format($ytdEarnings, 2); ?></td>
                                </tr>
                                <tr>
                                    <td>Total Deductions</td>
                                    <td class="text-end"><?php echo number_format($ytdDeductions, 2); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Total Net Pay</strong></td>
                                    <td class="text-end"><strong><?php echo number_format($ytdNetPay, 2); ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Disclaimer -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="payslip-footer">
                        <p class="disclaimer">
                            <small>This is a computer-generated document and does not require a signature. If you have any questions regarding this payslip, please contact the HR department.</small>
                        </p>
                        <p class="confidentiality">
                            <small>CONFIDENTIAL: This payslip is confidential and intended for the named employee only. Unauthorized access, disclosure, copying, distribution, or use of this document is prohibited.</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle Print Payslip
        const printButton = document.getElementById('printPayslip');
        printButton.addEventListener('click', function() {
            const printContent = document.getElementById('payslipContent');
            const originalContents = document.body.innerHTML;
            
            // Create print-friendly version
            const printCSS = '<style>' + 
                '@media print {' + 
                '  body { font-size: 12pt; }' + 
                '  .page-header, .btn-group, .main-footer, .sidebar { display: none; }' + 
                '  .card { border: 1px solid #ddd; margin-bottom: 20px; box-shadow: none; }' + 
                '  .card-header { background-color: #f8f9fa; padding: 10px 15px; border-bottom: 1px solid #ddd; }' + 
                '  .container-fluid { width: 100%; padding: 0; }' + 
                '  .table { width: 100%; border-collapse: collapse; }' + 
                '  .table th, .table td { border: 1px solid #ddd; padding: 8px; }' + 
                '  .page-content { margin: 0; padding: 0; }' + 
                '  .payslip-container { padding: 0; }' + 
                '  @page { size: A4; margin: 10mm; }' + 
                '}' + 
                '</style>';
            
            // Set print content
            document.body.innerHTML = printCSS + 
                                      '<div class="payslip-print-header">' + 
                                      '<h1>PAYSLIP</h1>' + 
                                      '<p>Pay Period: <?php echo $payslip['period']; ?></p>' + 
                                      '</div>' + 
                                      printContent.innerHTML;
            
            // Print
            window.print();
            
            // Restore original content
            document.body.innerHTML = originalContents;
        });
        
        // Handle Download Payslip
        const downloadButton = document.getElementById('downloadPayslip');
        downloadButton.addEventListener('click', function() {
            // In a real application, this would trigger a download of a PDF version
            alert('Downloading payslip as PDF...');
            // Example: window.location.href = 'download_payslip.php?id=<?php echo $payslipId; ?>';
        });
    });
</script>

<?php
// Include footer
require_once "../includes/footer.php";
?>