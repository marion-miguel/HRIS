<?php
/**
 * Performance Dashboard - Employee View
 * 
 * This file provides the main dashboard for employees to view their performance metrics,
 * recent reviews, KPIs, and other performance-related information.
 * 
 * PHP version 7.4+
 * 
 * @category   Performance
 * @package    HRIS
 * @author     HRIS Team
 * @version    1.0.0
 */

// Set the page title and specific CSS/JS files to include
$pageTitle = "Performance Dashboard";
$pageCss = ["dashboard", "tables", "performance"];
$pageJs = ["performance"];

// Include the header
include_once "employee/includes/header.php";

// Get employee ID from the session
$employeeId = $_SESSION['employee_id'] ?? 0;

// Get performance data
// Using relative path import
include_once "shared/helpers/functions.php";

// Mock data for demonstration - in production, this would come from the database
$performanceData = [
    'current_rating' => 4.2,
    'last_review_date' => '2025-08-15',
    'next_review_date' => '2026-02-15',
    'review_status' => 'Completed',
    'performance_trend' => [3.8, 4.0, 4.1, 4.2, 4.2],
    'performance_period' => ['2024 Q1', '2024 Q2', '2024 Q3', '2024 Q4', '2025 Q1'],
    'kpi_completion' => 85,
    'pending_reviews' => [],
    'recent_feedback' => [
        [
            'date' => '2025-08-15',
            'from' => 'Line Manager',
            'type' => 'Performance Review',
            'comment' => 'Excellent work on the recent project. Your attention to detail and leadership skills were outstanding.'
        ],
        [
            'date' => '2025-07-20',
            'from' => 'Peer Review',
            'type' => '360 Feedback',
            'comment' => 'Great team player and always willing to help others. Communication skills are excellent.'
        ]
    ]
};
?>

<!-- Main content container -->
<div class="content-container">
    <div class="page-header">
        <h1>Performance Dashboard</h1>
        <p>View your performance metrics, goals, and recent feedback</p>
    </div>

    <!-- Performance summary cards -->
    <div class="card-container">
        <div class="card">
            <div class="card-header">
                <h2>Current Rating</h2>
            </div>
            <div class="card-body">
                <div class="rating-display">
                    <span class="rating-value"><?php echo $performanceData['current_rating']; ?></span>
                    <span class="rating-max">/ 5.0</span>
                </div>
                <div class="rating-label">
                    <?php 
                    $ratingLabel = "";
                    $ratingClass = "";
                    if ($performanceData['current_rating'] >= 4.5) {
                        $ratingLabel = "Outstanding";
                        $ratingClass = "outstanding";
                    } elseif ($performanceData['current_rating'] >= 4.0) {
                        $ratingLabel = "Exceeds Expectations";
                        $ratingClass = "exceeds";
                    } elseif ($performanceData['current_rating'] >= 3.0) {
                        $ratingLabel = "Meets Expectations";
                        $ratingClass = "meets";
                    } elseif ($performanceData['current_rating'] >= 2.0) {
                        $ratingLabel = "Needs Improvement";
                        $ratingClass = "needs-improvement";
                    } else {
                        $ratingLabel = "Unsatisfactory";
                        $ratingClass = "unsatisfactory";
                    }
                    ?>
                    <span class="rating-text <?php echo $ratingClass; ?>"><?php echo $ratingLabel; ?></span>
                </div>
            </div>
            <div class="card-footer">
                Last updated: <?php echo formatDate($performanceData['last_review_date']); ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>KPI Completion</h2>
            </div>
            <div class="card-body">
                <div class="progress-container">
                    <div class="progress-bar" style="width: <?php echo $performanceData['kpi_completion']; ?>%;">
                        <span><?php echo $performanceData['kpi_completion']; ?>%</span>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="employee/pages/performance/goals.php">View KPI Details</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Next Review</h2>
            </div>
            <div class="card-body">
                <div class="review-date">
                    <i class="fa fa-calendar"></i>
                    <span><?php echo formatDate($performanceData['next_review_date']); ?></span>
                </div>
                <div class="review-status">
                    Status: <span class="status-<?php echo strtolower($performanceData['review_status']); ?>">
                        <?php echo $performanceData['review_status']; ?>
                    </span>
                </div>
            </div>
            <div class="card-footer">
                <a href="employee/pages/performance/review.php">View Review Details</a>
            </div>
        </div>
    </div>

    <!-- Performance trend chart -->
    <div class="card full-width">
        <div class="card-header">
            <h2>Performance Trend</h2>
        </div>
        <div class="card-body">
            <div id="performance-chart" class="chart-container" 
                 data-ratings="<?php echo htmlspecialchars(json_encode($performanceData['performance_trend'])); ?>"
                 data-periods="<?php echo htmlspecialchars(json_encode($performanceData['performance_period'])); ?>">
                <!-- Chart will be rendered by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Recent feedback section -->
    <div class="card full-width">
        <div class="card-header">
            <h2>Recent Feedback</h2>
        </div>
        <div class="card-body">
            <?php if (empty($performanceData['recent_feedback'])): ?>
                <div class="empty-state">
                    <i class="fa fa-comment-slash"></i>
                    <p>No recent feedback available.</p>
                </div>
            <?php else: ?>
                <div class="feedback-list">
                    <?php foreach ($performanceData['recent_feedback'] as $feedback): ?>
                        <div class="feedback-item">
                            <div class="feedback-header">
                                <div class="feedback-meta">
                                    <span class="feedback-type"><?php echo $feedback['type']; ?></span>
                                    <span class="feedback-from">From: <?php echo $feedback['from']; ?></span>
                                    <span class="feedback-date"><?php echo formatDate($feedback['date']); ?></span>
                                </div>
                            </div>
                            <div class="feedback-content">
                                <p><?php echo $feedback['comment']; ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="card-footer">
            <a href="employee/pages/performance/review.php">View All Feedback</a>
        </div>
    </div>

    <!-- Quick links section -->
    <div class="quick-links">
        <h2>Performance Quick Links</h2>
        <div class="links-container">
            <a href="employee/pages/performance/goals.php" class="quick-link">
                <i class="fa fa-bullseye"></i>
                <span>My KPIs & Goals</span>
            </a>
            <a href="employee/pages/performance/review.php" class="quick-link">
                <i class="fa fa-file-alt"></i>
                <span>Performance Reviews</span>
            </a>
            <a href="employee/pages/documents/index.php?category=performance" class="quick-link">
                <i class="fa fa-folder-open"></i>
                <span>Performance Documents</span>
            </a>
        </div>
    </div>
</div>

<?php
// Include helper functions that would be defined in your functions.php file
function formatDate($date) {
    return date('F d, Y', strtotime($date));
}

// Include the footer
include_once "employee/includes/footer.php";
?>
<?php
$pageTitle = "Performance";
$pageCss = ["performance"];
$currentPage = "performance";
require_once "../includes/header.php";
?>
<div class="card">
    <div class="card-header">
        <h3>Performance Summary</h3>
    </div>
    <div class="card-body">
        <p>Your latest performance rating: <span class="badge badge-success">Meets Expectations</span></p>
        <a href="review.php" class="btn btn-primary">View Reviews</a>
        <a href="goals.php" class="btn btn-secondary">View Goals</a>
    </div>
</div>
<?php require_once "../includes/footer.php"; ?>