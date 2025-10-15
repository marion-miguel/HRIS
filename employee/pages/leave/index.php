<?php
/**
 * Leave Dashboard - Employee Portal
 * 
 * This page displays the employee's leave summary, showing current leave balances,
 * recently filed leave applications, and upcoming approved leaves.
 * 
 * @package HRIS
 * @subpackage Employee/Leave
 */

// Set page title and custom CSS/JS files
$pageTitle = "Leave Dashboard";
$pageCss = ["dashboard", "tables", "leave"];
$pageJs = ["leave"];

// Define current page for the sidebar active state
$currentPage = "leave";

// Path configurations - using relative paths as requested
require_once "../../config/config.php";
require_once "../../includes/functions.php";

// Include header which includes the sidebar
require_once "../includes/header.php";
?>

<div class="page-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h1 class="page-header-title">Leave Dashboard</h1>
                    <p class="page-header-subtitle">Manage your leave applications and view balances</p>
                </div>
                <div class="col-auto">
                    <a href="apply.php" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Apply for Leave
                    </a>
                </div>
            </div>
        </div>

        <!-- Leave Summary Cards -->
        <div class="row">
            <?php foreach($leaveBalances as $leave): ?>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $leave['type']; ?></h5>
                        <div class="leave-progress-wrapper">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" 
                                    style="width: <?php echo ($leave['used'] / $leave['total']) * 100; ?>%" 
                                    aria-valuenow="<?php echo $leave['used']; ?>" 
                                    aria-valuemin="0" 
                                    aria-valuemax="<?php echo $leave['total']; ?>">
                                </div>
                            </div>
                            <div class="leave-stats">
                                <span class="leave-balance">Available: <?php echo $leave['balance']; ?> days</span>
                                <span class="leave-used">Used: <?php echo $leave['used']; ?> days</span>
                                <span class="leave-total">Total: <?php echo $leave['total']; ?> days</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="row">
            <!-- Recent Leave Applications -->
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-header-title">Recent Leave Applications</h5>
                        <a href="history.php" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Ref No.</th>
                                        <th>Type</th>
                                        <th>Date(s)</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recentApplications as $application): ?>
                                    <tr>
                                        <td><?php echo $application['id']; ?></td>
                                        <td><?php echo $application['type']; ?></td>
                                        <td><?php echo $application['dates']; ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $application['status'] == 'Approved' ? 'success' : 
                                                    ($application['status'] == 'Pending' ? 'warning' : 'danger'); 
                                            ?>">
                                                <?php echo $application['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-icon btn-outline-primary" title="View Details">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <?php if($application['status'] == 'Pending'): ?>
                                            <a href="#" class="btn btn-sm btn-icon btn-outline-danger" title="Cancel Application">
                                                <i class="fa fa-times"></i>
                                            </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Upcoming Leaves -->
            <div class="col-lg-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-header-title">Upcoming Leaves</h5>
                    </div>
                    <div class="card-body">
                        <?php if(count($upcomingLeaves) > 0): ?>
                            <div class="upcoming-leaves">
                                <?php foreach($upcomingLeaves as $leave): ?>
                                <div class="upcoming-leave-item">
                                    <div class="leave-date">
                                        <span class="date"><?php echo date('d', strtotime($leave['start_date'])); ?></span>
                                        <span class="month"><?php echo date('M', strtotime($leave['start_date'])); ?></span>
                                    </div>
                                    <div class="leave-details">
                                        <h6 class="leave-type"><?php echo $leave['type']; ?></h6>
                                        <p class="leave-period">
                                            <?php 
                                            if($leave['start_date'] == $leave['end_date']) {
                                                echo date('F d, Y', strtotime($leave['start_date']));
                                            } else {
                                                echo date('F d', strtotime($leave['start_date'])) . ' - ' . 
                                                    date('F d, Y', strtotime($leave['end_date']));
                                            }
                                            ?>
                                            <span class="leave-days">(<?php echo $leave['days']; ?> day<?php echo $leave['days'] > 1 ? 's' : ''; ?>)</span>
                                        </p>
                                    </div>
                                    <div class="leave-status">
                                        <span class="badge bg-success">Approved</span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <img src="../../assets/images/icons/calendar.svg" alt="No Upcoming Leaves" class="mb-3" style="width: 64px; height: 64px; opacity: 0.5;">
                                <p class="mb-0">No upcoming leaves scheduled</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Leave Policy Reminder -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-header-title">Leave Policy Reminder</h5>
                    </div>
                    <div class="card-body">
                        <ul class="policy-list">
                            <li>Leaves must be filed at least two (2) days before the date of leave</li>
                            <li>Service Incentive Leaves (SIL) are accumulated after one year of service</li>
                            <li>Unused SIL can be converted to cash at the end of the year</li>
                            <li>A maximum of 5 leave days can be carried over to the next year</li>
                            <li>Leave filed one day before a holiday requires special approval</li>
                        </ul>
                        <a href="#" class="btn btn-sm btn-link">View Complete Leave Policy</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leave Summary Card - New Section -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-header-title">Leave Summary</h3>
                    </div>
                    <div class="card-body">
                        <p>Current SIL Balance: <strong><?php echo $leaveBalances[0]['balance']; ?></strong></p>
                        <p>Current VL Balance: <strong><?php echo $leaveBalances[1]['balance']; ?></strong></p>
                        <p>Current SL Balance: <strong><?php echo $leaveBalances[2]['balance']; ?></strong></p>
                        <a href="apply.php" class="btn btn-primary">Apply for Leave</a>
                        <a href="history.php" class="btn btn-secondary">View History</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
require_once "../includes/footer.php";
?>