<?php
/**
 * Leave Balance - Employee Portal
 * 
 * This page displays the employee's current leave balances and history,
 * with detailed tracking of accruals, usage, and conversions.
 * 
 * @package HRIS
 * @subpackage Employee/Leave
 */

// Set page title and custom CSS/JS files
$pageTitle = "Leave Credits";
$pageCss = ["tables", "leave"];
$pageJs = ["datatables", "charts"];

// Define current page for the sidebar active state
$currentPage = "leave";

// Path configurations - using relative paths as requested
require_once "../../config/config.php";
require_once "../../includes/functions.php";

// Include header which includes the sidebar
require_once "../includes/header.php";

// Sample data - in a real application, this would come from the database
$leaveBalances = [
    [
        "type" => "Service Incentive Leave (SIL)",
        "balance" => 2.0,
        "accrued" => 5.0,
        "used" => 3.0,
        "expired" => 0,
        "converted" => 0,
        "total_entitled" => 5.0,
        "policy" => "5 days per year after completing 1 year of service"
    ],
    [
        "type" => "Vacation Leave",
        "balance" => 3.0,
        "accrued" => 5.0,
        "used" => 2.0,
        "expired" => 0,
        "converted" => 0,
        "total_entitled" => 5.0,
        "policy" => "For officer level employees hired before June 30, 2016"
    ],
    [
        "type" => "Sick Leave",
        "balance" => 4.0,
        "accrued" => 5.0,
        "used" => 1.0,
        "expired" => 0,
        "converted" => 0,
        "total_entitled" => 5.0,
        "policy" => "For officer level employees hired before June 30, 2016"
    ]
];

$leaveTransactions = [
    [
        "date" => "2025-10-01",
        "type" => "Service Incentive Leave",
        "transaction" => "Used",
        "days" => 1.0,
        "balance" => 2.0,
        "reference" => "LV-2025010",
        "remarks" => "Approved leave application"
    ],
    [
        "date" => "2025-09-15",
        "type" => "Vacation Leave",
        "transaction" => "Used",
        "days" => 2.0,
        "balance" => 3.0,
        "reference" => "LV-2025009",
        "remarks" => "Approved leave application"
    ],
    [
        "date" => "2025-08-29",
        "type" => "Sick Leave",
        "transaction" => "Used",
        "days" => 1.0,
        "balance" => 4.0,
        "reference" => "LV-2025008",
        "remarks" => "Approved leave application"
    ],
    [
        "date" => "2025-01-15",
        "type" => "Service Incentive Leave",
        "transaction" => "Accrued",
        "days" => 5.0,
        "balance" => 5.0,
        "reference" => "SYS-2025001",
        "remarks" => "Annual SIL allocation"
    ],
    [
        "date" => "2025-01-15",
        "type" => "Vacation Leave",
        "transaction" => "Accrued",
        "days" => 5.0,
        "balance" => 5.0,
        "reference" => "SYS-2025002",
        "remarks" => "Annual VL allocation"
    ],
    [
        "date" => "2025-01-15",
        "type" => "Sick Leave",
        "transaction" => "Accrued",
        "days" => 5.0,
        "balance" => 5.0,
        "reference" => "SYS-2025003",
        "remarks" => "Annual SL allocation"
    ],
    [
        "date" => "2024-12-31",
        "type" => "Service Incentive Leave",
        "transaction" => "Converted",
        "days" => 2.0,
        "balance" => 0.0,
        "reference" => "SYS-2024050",
        "remarks" => "Converted to cash equivalent"
    ],
    [
        "date" => "2024-12-15",
        "type" => "Vacation Leave",
        "transaction" => "Expired",
        "days" => 1.0,
        "balance" => 0.0,
        "reference" => "SYS-2024045",
        "remarks" => "Unused leave credits exceeding carryover limit"
    ]
];

// Get current year for filtering
$currentYear = date('Y');
?>

<div class="page-content">
    <div class="container-fluid">
        <!-- Leave Balances Table -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title">Leave Credits Summary</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover" id="leaveBalancesTable">
                    <thead>
                        <tr>
                            <th>Leave Type</th>
                            <th>Current Balance</th>
                            <th>Accrued</th>
                            <th>Used</th>
                            <th>Expired</th>
                            <th>Converted</th>
                            <th>Total Entitled</th>
                            <th>Policy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leaveBalances as $leave): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($leave['type']); ?></td>
                            <td><?php echo number_format($leave['balance'], 1); ?></td>
                            <td><?php echo number_format($leave['accrued'], 1); ?></td>
                            <td><?php echo number_format($leave['used'], 1); ?></td>
                            <td><?php echo number_format($leave['expired'], 1); ?></td>
                            <td><?php echo number_format($leave['converted'], 1); ?></td>
                            <td><?php echo number_format($leave['total_entitled'], 1); ?></td>
                            <td><?php echo htmlspecialchars($leave['policy']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Leave Transactions Table -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-header-title">Leave Transactions History</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover" id="leaveTransactionsTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Transaction</th>
                            <th>Days</th>
                            <th>Balance After</th>
                            <th>Reference</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leaveTransactions as $txn): ?>
                        <?php if (!empty($txn['date'])): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($txn['date'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($txn['type'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($txn['transaction'] ?? '-'); ?></td>
                            <td><?php echo isset($txn['days']) ? number_format($txn['days'], 1) : '-'; ?></td>
                            <td><?php echo isset($txn['balance']) ? number_format($txn['balance'], 1) : '-'; ?></td>
                            <td><?php echo htmlspecialchars($txn['reference'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($txn['remarks'] ?? '-'); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // If DataTables is available, initialize tables
        if (typeof $ !== 'undefined' && $.fn.dataTable) {
            $('#leaveBalancesTable').DataTable({
                paging: false,
                searching: false,
                info: false
            });
            $('#leaveTransactionsTable').DataTable({
                order: [[0, 'desc']],
                pageLength: 10
            });
        }
    });
</script>

<?php
// Include footer
require_once "../includes/footer.php";
?>