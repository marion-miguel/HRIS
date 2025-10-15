<?php
/**
 * Performance Review - Employee View
 * 
 * This file provides a detailed view of performance reviews for the employee.
 * It shows past reviews, current review status, and related feedback.
 * 
 * PHP version 7.4+
 * 
 * @category   Performance
 * @package    HRIS
 * @author     HRIS Team
 * @version    1.0.0
 */

// Set the page title and specific CSS/JS files to include
$pageTitle = "Performance Review";
$pageCss = ["performance", "tables"];
$pageJs = ["performance"];
$currentPage = "performance";

// Include the header
include_once "../includes/header.php";
?>

<!-- Main content container -->
<div class="content-container">
    <div class="page-header">
        <div class="header-content">
            <h1>Performance Review</h1>
            <p>Review details will appear here.</p>
        </div>
    </div>

    <div class="page-content">
        <div class="container-fluid">
            <!-- Review details section -->
            <div class="review-details">
                <div class="review-header card">
                    <div class="review-header-content">
                        <div class="review-period">
                            <h2><?php echo $currentReview['period']; ?> Performance Review</h2>
                            <span class="status-<?php echo strtolower($currentReview['status']); ?>">
                                <?php echo $currentReview['status']; ?>
                            </span>
                        </div>
                        
                        <div class="review-meta">
                            <div class="meta-item">
                                <label>Submission Date:</label>
                                <span><?php echo formatDate($currentReview['submission_date']); ?></span>
                            </div>
                            <div class="meta-item">
                                <label>Manager:</label>
                                <span><?php echo $currentReview['manager']; ?></span>
                            </div>
                            <div class="meta-item">
                                <label>Feedback Received:</label>
                                <span><?php echo $currentReview['feedback_received']; ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="review-rating">
                        <div class="rating-value">
                            <span class="value"><?php echo $currentReview['overall_rating']; ?></span>
                            <span class="max">/ 5.0</span>
                        </div>
                        <div class="rating-stars">
                            <?php echo displayStarRating($currentReview['overall_rating']); ?>
                        </div>
                        <div class="rating-label">
                            <?php echo $currentReview['rating_text']; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Rating categories -->
                <?php if (!empty($currentReview['categories'])): ?>
                    <div class="card full-width">
                        <div class="card-header">
                            <h2>Performance Categories</h2>
                        </div>
                        <div class="card-body">
                            <div class="rating-categories">
                                <?php foreach ($currentReview['categories'] as $category): ?>
                                    <div class="category-item">
                                        <div class="category-header">
                                            <h3><?php echo $category['name']; ?></h3>
                                            <div class="category-rating">
                                                <?php echo displayStarRating($category['rating']); ?>
                                            </div>
                                        </div>
                                        <div class="category-comments">
                                            <p><?php echo $category['comments']; ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Feedback section -->
                <?php if (!empty($currentReview['feedback'])): ?>
                    <div class="card full-width">
                        <div class="card-header">
                            <h2>Feedback</h2>
                        </div>
                        <div class="card-body">
                            <div class="feedback-list">
                                <?php foreach ($currentReview['feedback'] as $feedback): ?>
                                    <div class="feedback-item">
                                        <div class="feedback-header">
                                            <div class="feedback-source">
                                                <span class="name"><?php echo $feedback['from']; ?></span>
                                                <span class="role"><?php echo $feedback['role']; ?></span>
                                            </div>
                                        </div>
                                        <div class="feedback-content">
                                            <p><?php echo $feedback['comments']; ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Summary section -->
                <div class="card full-width">
                    <div class="card-header">
                        <h2>Review Summary</h2>
                    </div>
                    <div class="card-body">
                        <div class="summary-section">
                            <h3>Strengths</h3>
                            <p><?php echo $currentReview['strengths']; ?></p>
                        </div>
                        
                        <div class="summary-section">
                            <h3>Areas for Improvement</h3>
                            <p><?php echo $currentReview['areas_for_improvement']; ?></p>
                        </div>
                        
                        <div class="summary-section">
                            <h3>Development Goals</h3>
                            <p><?php echo $currentReview['goals']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Review table section -->
            <div class="card">
                <div class="card-header">
                    <h3>Performance Reviews</h3>
                </div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Reviewer</th>
                                <th>Rating</th>
                                <th>Comments</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>2025-04-01</td>
                                <td>Manager</td>
                                <td>Meets Expectations</td>
                                <td>Good work overall.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include the footer
include_once "../includes/footer.php";
?>