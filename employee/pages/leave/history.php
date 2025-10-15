<?php
/**
 * Leave History - Employee Portal
 * 
 * This page displays the employee's leave application history,
 * allowing them to view and track the status of all their leave requests.
 * 
 * @package HRIS
 * @subpackage Employee/Leave
 */

// Set page title and custom CSS/JS files
$pageTitle = "Leave History";
$pageCss = ["tables", "leave"];
$pageJs = ["datatables", "leave"];

// Define current page for the sidebar active state
$currentPage = "leave";

// Path configurations - using relative paths as requested
require_once "../../config/config.php";
require_once "../../includes/functions.php";

// Include header which includes the sidebar
require_once "../includes/header.php";

// Sample data - in a real application, this would come from the database
$leaveHistory = [
    [
        "id" => "LV-2025010",
        "type" => "Service Incentive Leave",
        "start_date" => "2025-10-01",
        "end_date" => "2025-10-01",
        "days" => 1,
        "reason" => "Personal matters",
        "date_filed" => "2025-09-25",
        "status" => "Approved",
        "approved_by" => "John Manager",
        "approved_date" => "2025-09-26"
    ],
    [
        "id" => "LV-2025009",
        "type" => "Vacation Leave",
        "start_date" => "2025-09-15",
        "end_date" => "2025-09-16",
        "days" => 2,
        "reason" => "Family vacation",
        "date_filed" => "2025-09-05",
        "status" => "Pending",
        "approved_by" => "-",
        "approved_date" => "-"
    ],
    [
        "id" => "LV-2025008",
        "type" => "Sick Leave",
        "start_date" => "2025-08-29",
        "end_date" => "2025-08-29",
        "days" => 1,
        "reason" => "Not feeling well",
        "date_filed" => "2025-08-27",
        "status" => "Approved",
        "approved_by" => "John Manager",
        "approved_date" => "2025-08-28"
    ],
    [
        "id" => "LV-2025007",
        "type" => "Vacation Leave",
        "start_date" => "2025-07-10",
        "end_date" => "2025-07-12",
        "days" => 3,
        "reason" => "Personal time off",
        "date_filed" => "2025-07-01",
        "status" => "Approved",
        "approved_by" => "John Manager",
        "approved_date" => "2025-07-02"
    ],
    [
        "id" => "LV-2025006",
        "type" => "Sick Leave",
        "start_date" => "2025-06-20",
        "end_date" => "2025-06-20",
        "days" => 1,
        "reason" => "Medical appointment",
        "date_filed" => "2025-06-18",
        "status" => "Approved",
        "approved_by" => "John Manager",
        "approved_date" => "2025-06-19"
    ],
    [
        "id" => "LV-2025005",
        "type" => "Service Incentive Leave",
        "start_date" => "2025-05-15",
        "end_date" => "2025-05-15",
        "days" => 1,
        "reason" => "Personal matters",
        "date_filed" => "2025-05-10",
        "status" => "Approved",
        "approved_by" => "John Manager",
        "approved_date" => "2025-05-11"
    ],
    [
        "id" => "LV-2025004",
        "type" => "Vacation Leave",
        "start_date" => "2025-04-23",
        "end_date" => "2025-04-24",
        "days" => 2,
        "reason" => "Family occasion",
        "date_filed" => "2025-04-15",
        "status" => "Rejected",
        "approved_by" => "John Manager",
        "approved_date" => "2025-04-16",
        "rejection_reason" => "Critical work deadline"
    ],
    [
        "id" => "LV-2025003",
        "type" => "Sick Leave",
        "start_date" => "2025-03-17",
        "end_date" => "2025-03-18",
        "days" => 2,
        "reason" => "Fever and flu",
        "date_filed" => "2025-03-17",
        "status" => "Approved",
        "approved_by" => "John Manager",
        "approved_date" => "2025-03-17"
    ],
    [
        "id" => "LV-2025002",
        "type" => "Service Incentive Leave",
        "start_date" => "2025-02-10",
        "end_date" => "2025-02-10",
        "days" => 1,
        "reason" => "Personal matters",
        "date_filed" => "2025-02-05",
        "status" => "Approved",
        "approved_by" => "John Manager",
        "approved_date" => "2025-02-06"
    ],
    [
        "id" => "LV-2025001",
        "type" => "Vacation Leave",
        "start_date" => "2025-01-22",
        "end_date" => "2025-01-23",
        "days" => 2,
        "reason" => "Family event",
        "date_filed" => "2025-01-15",
        "status" => "Approved",
        "approved_by" => "John Manager",
        "approved_date" => "2025-01-16"
    ]
];

// Get the current year for filtering
$currentYear = date('Y');
?>

<div class="page-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h1 class="page-header-title">Leave History</h1>
                    <p class="page-header-subtitle">View your leave applications and their status</p>
                </div>
                <div class="col-auto">
                    <a href="apply.php" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Apply for Leave
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Leave History Card -->
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="card-header-title">Leave Applications</h5>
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
                                <select class="form-select form-select-sm" id="statusFilter">
                                    <option value="all">All Status</option>
                                    <option value="Approved">Approved</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Rejected">Rejected</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="leaveHistoryTable">
                        <thead>
                            <tr>
                                <th>Ref No.</th>
                                <th>Leave Type</th>
                                <th>Date(s)</th>
                                <th>Days</th>
                                <th>Date Filed</th>
                                <th>Status</th>
                                <th>Approved By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($leaveHistory as $leave): ?>
                            <tr>
                                <td><?php echo $leave['id']; ?></td>
                                <td><?php echo $leave['type']; ?></td>
                                <td>
                                    <?php
                                    if($leave['start_date'] == $leave['end_date']) {
                                        echo date('M d, Y', strtotime($leave['start_date']));
                                    } else {
                                        echo date('M d', strtotime($leave['start_date'])) . ' - ' . 
                                             date('M d, Y', strtotime($leave['end_date']));
                                    }
                                    ?>
                                </td>
                                <td><?php echo $leave['days']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($leave['date_filed'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $leave['status'] == 'Approved' ? 'success' : 
                                            ($leave['status'] == 'Pending' ? 'warning' : 'danger'); 
                                    ?>">
                                        <?php echo $leave['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo $leave['approved_by']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-icon btn-outline-primary view-leave-details" 
                                            data-bs-toggle="modal" data-bs-target="#leaveDetailsModal" 
                                            data-leave-id="<?php echo $leave['id']; ?>"
                                            title="View Details">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    
                                    <?php if($leave['status'] == 'Pending'): ?>
                                    <button type="button" class="btn btn-sm btn-icon btn-outline-danger cancel-leave" 
                                            data-leave-id="<?php echo $leave['id']; ?>"
                                            title="Cancel Application">
                                        <i class="fa fa-times"></i>
                                    </button>
                                    <?php endif; ?>
                                    
                                    <?php if($leave['status'] == 'Approved'): ?>
                                    <button type="button" class="btn btn-sm btn-icon btn-outline-secondary" 
                                            title="Print Leave Form">
                                        <i class="fa fa-print"></i>
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Leave Summary Section -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-title">Leave Summary (<?php echo $currentYear; ?>)</h5>
                    </div>
                    <div class="card-body">
                        <div class="leave-summary-item">
                            <div class="leave-summary-title">Service Incentive Leave (SIL)</div>
                            <div class="leave-summary-progress">
                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width: 60%"></div>
                                </div>
                                <div class="leave-summary-counts">
                                    <span>Used: 3</span>
                                    <span>Available: 2</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="leave-summary-item mt-3">
                            <div class="leave-summary-title">Vacation Leave</div>
                            <div class="leave-summary-progress">
                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width: 40%"></div>
                                </div>
                                <div class="leave-summary-counts">
                                    <span>Used: 2</span>
                                    <span>Available: 3</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="leave-summary-item mt-3">
                            <div class="leave-summary-title">Sick Leave</div>
                            <div class="leave-summary-progress">
                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width: 20%"></div>
                                </div>
                                <div class="leave-summary-counts">
                                    <span>Used: 1</span>
                                    <span>Available: 4</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-title">Leave Usage Trends</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="leaveUsageChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leave Details Modal -->
<div class="modal fade" id="leaveDetailsModal" tabindex="-1" aria-labelledby="leaveDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="leaveDetailsModalLabel">Leave Application Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="leave-details-content">
                    <div class="leave-detail-item">
                        <div class="leave-detail-label">Reference Number:</div>
                        <div class="leave-detail-value" id="modal-leave-id">LV-2025010</div>
                    </div>
                    
                    <div class="leave-detail-item">
                        <div class="leave-detail-label">Leave Type:</div>
                        <div class="leave-detail-value" id="modal-leave-type">Service Incentive Leave</div>
                    </div>
                    
                    <div class="leave-detail-item">
                        <div class="leave-detail-label">Date(s):</div>
                        <div class="leave-detail-value" id="modal-leave-dates">October 01, 2025</div>
                    </div>
                    
                    <div class="leave-detail-item">
                        <div class="leave-detail-label">Number of Days:</div>
                        <div class="leave-detail-value" id="modal-leave-days">1</div>
                    </div>
                    
                    <div class="leave-detail-item">
                        <div class="leave-detail-label">Reason:</div>
                        <div class="leave-detail-value" id="modal-leave-reason">Personal matters</div>
                    </div>
                    
                    <div class="leave-detail-item">
                        <div class="leave-detail-label">Date Filed:</div>
                        <div class="leave-detail-value" id="modal-date-filed">September 25, 2025</div>
                    </div>
                    
                    <div class="leave-detail-item">
                        <div class="leave-detail-label">Status:</div>
                        <div class="leave-detail-value">
                            <span class="badge bg-success" id="modal-leave-status">Approved</span>
                        </div>
                    </div>
                    
                    <div class="leave-detail-item">
                        <div class="leave-detail-label">Approved By:</div>
                        <div class="leave-detail-value" id="modal-approved-by">John Manager</div>
                    </div>
                    
                    <div class="leave-detail-item">
                        <div class="leave-detail-label">Approved Date:</div>
                        <div class="leave-detail-value" id="modal-approved-date">September 26, 2025</div>
                    </div>
                    
                    <div class="leave-detail-item" id="rejection-reason-container" style="display: none;">
                        <div class="leave-detail-label">Rejection Reason:</div>
                        <div class="leave-detail-value" id="modal-rejection-reason">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="printLeaveDetails">Print Details</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize DataTable
        const leaveHistoryTable = new DataTable('#leaveHistoryTable', {
            order: [[4, 'desc']], // Sort by Date Filed (descending)
            pageLength: 10,
            language: {
                search: "Search applications:",
                zeroRecords: "No leave applications found",
                info: "Showing _START_ to _END_ of _TOTAL_ applications",
                infoEmpty: "Showing 0 to 0 of 0 applications",
                infoFiltered: "(filtered from _MAX_ total applications)"
            }
        });
        
        // Year Filter
        const yearFilter = document.getElementById('yearFilter');
        yearFilter.addEventListener('change', function() {
            const selectedYear = this.value;
            
            if(selectedYear === 'all') {
                leaveHistoryTable.columns(4).search('').draw(); // Clear the filter
            } else {
                leaveHistoryTable.columns(4).search(selectedYear).draw();
            }
        });
        
        // Status Filter
        const statusFilter = document.getElementById('statusFilter');
        statusFilter.addEventListener('change', function() {
            const selectedStatus = this.value;
            
            if(selectedStatus === 'all') {
                leaveHistoryTable.columns(5).search('').draw(); // Clear the filter
            } else {
                leaveHistoryTable.columns(5).search(selectedStatus).draw();
            }
        });
        
        // Handle View Leave Details Modal
        const viewLeaveDetailsBtns = document.querySelectorAll('.view-leave-details');
        viewLeaveDetailsBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const leaveId = this.getAttribute('data-leave-id');
                
                // In a real application, you would fetch the details from the server
                // For this example, we'll use the sample data
                const leaveDetails = <?php echo json_encode($leaveHistory); ?>.find(
                    leave => leave.id === leaveId
                );
                
                if(leaveDetails) {
                    // Populate modal with leave details
                    document.getElementById('modal-leave-id').textContent = leaveDetails.id;
                    document.getElementById('modal-leave-type').textContent = leaveDetails.type;
                    
                    // Format dates
                    let dateDisplay = '';
                    if(leaveDetails.start_date === leaveDetails.end_date) {
                        dateDisplay = new Date(leaveDetails.start_date).toLocaleDateString('en-US', {
                            month: 'long', day: 'numeric', year: 'numeric'
                        });
                    } else {
                        const startDate = new Date(leaveDetails.start_date).toLocaleDateString('en-US', {
                            month: 'long', day: 'numeric'
                        });
                        const endDate = new Date(leaveDetails.end_date).toLocaleDateString('en-US', {
                            month: 'long', day: 'numeric', year: 'numeric'
                        });
                        dateDisplay = `${startDate} - ${endDate}`;
                    }
                    document.getElementById('modal-leave-dates').textContent = dateDisplay;
                    
                    document.getElementById('modal-leave-days').textContent = leaveDetails.days;
                    document.getElementById('modal-leave-reason').textContent = leaveDetails.reason;
                    
                    const dateFiled = new Date(leaveDetails.date_filed).toLocaleDateString('en-US', {
                        month: 'long', day: 'numeric', year: 'numeric'
                    });
                    document.getElementById('modal-date-filed').textContent = dateFiled;
                    
                    const statusElement = document.getElementById('modal-leave-status');
                    statusElement.textContent = leaveDetails.status;
                    statusElement.className = `badge bg-${leaveDetails.status === 'Approved' ? 'success' : 
                                                (leaveDetails.status === 'Pending' ? 'warning' : 'danger')}`;
                    
                    document.getElementById('modal-approved-by').textContent = leaveDetails.approved_by;
                    
                    const approvedDate = leaveDetails.approved_date !== '-' ? 
                        new Date(leaveDetails.approved_date).toLocaleDateString('en-US', {
                            month: 'long', day: 'numeric', year: 'numeric'
                        }) : '-';
                    document.getElementById('modal-approved-date').textContent = approvedDate;
                    
                    // Show/hide rejection reason
                    const rejectionContainer = document.getElementById('rejection-reason-container');
                    if(leaveDetails.status === 'Rejected' && leaveDetails.rejection_reason) {
                        rejectionContainer.style.display = 'flex';
                        document.getElementById('modal-rejection-reason').textContent = leaveDetails.rejection_reason;
                    } else {
                        rejectionContainer.style.display = 'none';
                    }
                }
            });
        });
        
        // Handle Cancel Leave Application
        const cancelLeaveBtns = document.querySelectorAll('.cancel-leave');
        cancelLeaveBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const leaveId = this.getAttribute('data-leave-id');
                
                // Show confirmation dialog
                if(confirm(`Are you sure you want to cancel leave application ${leaveId}?`)) {
                    // In a real application, you would send a request to the server
                    alert(`Leave application ${leaveId} has been cancelled.`);
                    // Reload page or update UI
                    location.reload();
                }
            });
        });
        
        // Initialize Leave Usage Chart
        const ctx = document.getElementById('leaveUsageChart').getContext('2d');
        const leaveUsageChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Service Incentive Leave',
                        data: [0, 1, 0, 0, 1, 0, 0, 0, 0, 1, 0, 0],
                        backgroundColor: 'rgba(75, 192, 192, 0.5)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Vacation Leave',
                        data: [1, 0, 0, 1, 0, 0, 1, 0, 1, 0, 0, 0],
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Sick Leave',
                        data: [0, 0, 1, 0, 0, 1, 0, 1, 0, 0, 0, 0],
                        backgroundColor: 'rgba(255, 99, 132, 0.5)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        title: {
                            display: true,
                            text: 'Days Taken'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Month'
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Leave Usage by Month (2025)'
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    });
</script>

<?php
// Include footer
require_once "../includes/footer.php";
?>