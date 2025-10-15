<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}
/**
 * Performance Dashboard
 * 
 * Main entry point for the Performance module displaying summary of all
 * performance-related metrics and recent activities
 * 
 * @package HRIS
 * @subpackage Performance
 */

// Set page title and current menu item
$pageTitle = "Performance Dashboard";
$currentPage = "performance";

// Include required files
require_once "includes/config.php";
require_once "includes/auth.php";
require_once "includes/functions.php";

// Only admin and HR personnel can access this page
if (!hasPermission('view_performance')) {
    header("Location: " . BASE_URL . "access-denied.php");
    exit();
}

// Load CSS and JS files for this page
$pageCss = ['dashboard', 'performance'];
$pageJs = ['dashboard', 'performance', 'charts'];

// Include header
include "includes/header.php";

// Get performance metrics summary
$pendingReviews = 15; // This would come from your database
$completedReviews = 42;
$avgRating = 4.2;
$pendingApprovals = 8;

// Get recent activities (normally from database)
$recentActivities = [
    [
        'id' => 1,
        'type' => 'review_completed',
        'employee_name' => 'Juan Cruz',
        'employee_id' => '200001',
        'department' => 'Sales',
        'date' => '2025-09-29',
        'status' => 'Completed',
        'rating' => 4.5
    ],
    [
        'id' => 2,
        'type' => 'pending_approval',
        'employee_name' => 'Maria Santos',
        'employee_id' => '200042',
        'department' => 'Marketing',
        'date' => '2025-09-28',
        'status' => 'Pending Approval',
        'rating' => 4.2
    ],
    [
        'id' => 3,
        'type' => 'increase_approved',
        'employee_name' => 'Carlos Reyes',
        'employee_id' => '800015',
        'department' => 'Finance',
        'date' => '2025-09-25',
        'status' => 'Increase Approved',
        'amount' => '5%' 
    ],
    [
        'id' => 4,
        'type' => 'escalated',
        'employee_name' => 'Ana Lim',
        'employee_id' => '200105',
        'department' => 'Operations',
        'date' => '2025-09-24',
        'status' => 'Escalated to Higher Management',
        'requestedAmount' => '12%'
    ]
];

// Get department performance summary (normally from database)
$departmentPerformance = [
    ['department' => 'Sales', 'avg_score' => 4.1, 'count' => 32],
    ['department' => 'Operations', 'avg_score' => 3.9, 'count' => 28],
    ['department' => 'Finance', 'avg_score' => 4.3, 'count' => 14],
    ['department' => 'IT', 'avg_score' => 4.5, 'count' => 8],
    ['department' => 'Admin', 'avg_score' => 4.2, 'count' => 12],
    ['department' => 'Marketing', 'avg_score' => 4.0, 'count' => 6]
];
?>

<div class="page-content">
    <!-- Page header -->
    <div class="page-header">
        <h1><i class="fa fa-chart-line"></i> Performance Dashboard</h1>
        <div class="header-actions">
            <button class="btn btn-primary" onclick="location.href='<?php echo BASE_URL; ?>pages/performance/appraisals.php'"><i class="fa fa-plus"></i> New Review</button>
        </div>
    </div>

    <!-- Dashboard summary cards -->
    <div class="dashboard-cards">
        <div class="card">
            <div class="card-body">
                <div class="card-value"><?php echo $pendingReviews; ?></div>
                <div class="card-label">Pending Reviews</div>
                <div class="card-icon bg-warning"><i class="fa fa-clock"></i></div>
            </div>
            <div class="card-footer">
                <a href="<?php echo BASE_URL; ?>pages/performance/appraisals.php?status=pending">View all <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="card-value"><?php echo $completedReviews; ?></div>
                <div class="card-label">Completed Reviews</div>
                <div class="card-icon bg-success"><i class="fa fa-check-circle"></i></div>
            </div>
            <div class="card-footer">
                <a href="<?php echo BASE_URL; ?>pages/performance/appraisals.php?status=completed">View all <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="card-value"><?php echo $avgRating; ?></div>
                <div class="card-label">Average Rating</div>
                <div class="card-icon bg-info"><i class="fa fa-star"></i></div>
            </div>
            <div class="card-footer">
                <a href="<?php echo BASE_URL; ?>pages/performance/kpis.php">View KPIs <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="card-value"><?php echo $pendingApprovals; ?></div>
                <div class="card-label">Pending Approvals</div>
                <div class="card-icon bg-danger"><i class="fa fa-thumbs-up"></i></div>
            </div>
            <div class="card-footer">
                <a href="<?php echo BASE_URL; ?>pages/performance/salary-review.php?status=pending">View all <i class="fa fa-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Main content section -->
    <div class="row">
        <!-- Performance chart -->
        <div class="col-md-8">
            <div class="panel">
                <div class="panel-header">
                    <h3>Department Performance Overview</h3>
                    <div class="panel-actions">
                        <select id="chart-period" class="form-select form-select-sm">
                            <option value="year">Last 12 Months</option>
                            <option value="quarter">Last Quarter</option>
                            <option value="month" selected>This Month</option>
                        </select>
                    </div>
                </div>
                <div class="panel-body">
                    <canvas id="departmentChart" height="300"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Recent activities -->
        <div class="col-md-4">
            <div class="panel">
                <div class="panel-header">
                    <h3>Recent Activities</h3>
                </div>
                <div class="panel-body p-0">
                    <div class="activity-feed">
                        <?php foreach ($recentActivities as $activity): ?>
                            <div class="activity-item">
                                <div class="activity-icon 
                                    <?php 
                                        switch($activity['type']) {
                                            case 'review_completed': echo 'bg-success'; break;
                                            case 'pending_approval': echo 'bg-warning'; break;
                                            case 'increase_approved': echo 'bg-primary'; break;
                                            case 'escalated': echo 'bg-danger'; break;
                                            default: echo 'bg-secondary';
                                        }
                                    ?>">
                                    <?php 
                                        switch($activity['type']) {
                                            case 'review_completed': echo '<i class="fa fa-check-circle"></i>'; break;
                                            case 'pending_approval': echo '<i class="fa fa-clock"></i>'; break;
                                            case 'increase_approved': echo '<i class="fa fa-dollar-sign"></i>'; break;
                                            case 'escalated': echo '<i class="fa fa-arrow-up"></i>'; break;
                                            default: echo '<i class="fa fa-info-circle"></i>';
                                        }
                                    ?>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">
                                        <strong><?php echo htmlspecialchars($activity['employee_name']); ?></strong> 
                                        <small>(<?php echo htmlspecialchars($activity['employee_id']); ?>)</small>
                                    </div>
                                    <div class="activity-subtitle">
                                        <?php echo htmlspecialchars($activity['department']); ?> - <?php echo htmlspecialchars($activity['status']); ?>
                                    </div>
                                    <div class="activity-date">
                                        <?php echo date('M d, Y', strtotime($activity['date'])); ?>
                                    </div>
                                </div>
                                <div class="activity-actions">
                                    <a href="<?php echo BASE_URL; ?>pages/performance/appraisals.php?id=<?php echo $activity['id']; ?>" 
                                       class="btn btn-sm btn-outline-secondary">View</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="panel-footer">
                    <a href="<?php echo BASE_URL; ?>pages/performance/appraisals.php" class="btn btn-link">View All Activities</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Department performance table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="panel">
                <div class="panel-header">
                    <h3>Department Performance</h3>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Department</th>
                                    <th>Average Score</th>
                                    <th>Employees Reviewed</th>
                                    <th>Performance Level</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($departmentPerformance as $dept): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($dept['department']); ?></td>
                                        <td><?php echo htmlspecialchars($dept['avg_score']); ?></td>
                                        <td><?php echo htmlspecialchars($dept['count']); ?></td>
                                        <td>
                                            <?php
                                                $score = $dept['avg_score']; 
                                                if ($score >= 4.5) {
                                                    echo '<span class="badge bg-success">Excellent</span>';
                                                } elseif ($score >= 4.0) {
                                                    echo '<span class="badge bg-primary">Very Good</span>';
                                                } elseif ($score >= 3.5) {
                                                    echo '<span class="badge bg-info">Good</span>';
                                                } elseif ($score >= 3.0) {
                                                    echo '<span class="badge bg-warning">Average</span>';
                                                } else {
                                                    echo '<span class="badge bg-danger">Needs Improvement</span>';
                                                }
                                            ?>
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
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize department performance chart
    const ctx = document.getElementById('departmentChart').getContext('2d');
    const departmentChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [
                <?php foreach ($departmentPerformance as $dept): ?>
                    '<?php echo $dept['department']; ?>',
                <?php endforeach; ?>
            ],
            datasets: [{
                label: 'Average Performance Score',
                data: [
                    <?php foreach ($departmentPerformance as $dept): ?>
                        <?php echo $dept['avg_score']; ?>,
                    <?php endforeach; ?>
                ],
                backgroundColor: 'rgba(58, 134, 255, 0.5)',
                borderColor: 'rgba(58, 134, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: false,
                    min: 3.0,
                    max: 5.0
                }
            }
        }
    });

    // Handle chart period change
    document.getElementById('chart-period').addEventListener('change', function() {
        // In a real app, this would fetch new data from the server based on period
        // For demo purposes, we're just showing the change works
        const period = this.value;
        let newData;
        
        switch(period) {
            case 'year':
                // Simulate different data for yearly view
                newData = [4.3, 4.1, 4.5, 4.7, 4.4, 4.2];
                break;
            case 'quarter':
                // Simulate different data for quarterly view
                newData = [4.2, 3.8, 4.4, 4.6, 4.3, 4.1];
                break;
            case 'month':
            default:
                // Use current data
                newData = [
                    <?php foreach ($departmentPerformance as $dept): ?>
                        <?php echo $dept['avg_score']; ?>,
                    <?php endforeach; ?>
                ];
                break;
        }
        
        departmentChart.data.datasets[0].data = newData;
        departmentChart.update();
    });
});
</script>

<?php include "includes/footer.php"; ?>