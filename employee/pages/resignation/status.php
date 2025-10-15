<?php
/**
 * Employee Portal - Resignation Status
 * 
 * This file displays the current status of an employee's resignation request.
 * 
 * @package HRIS
 * @subpackage Employee
 */

// Initialize session and define constants
session_start();

// Set page info
$pageTitle = 'Resignation Status';
$currentPage = 'resignation';
$pageCss = ['resignation'];
$pageJs = ['resignation'];

// Include functions
require_once '../../includes/functions.php';

// Define BASE_URL if not defined
if (!defined('BASE_URL')) {
    $current_dir = dirname($_SERVER['PHP_SELF']);
    $depth = substr_count($current_dir, '/');
    $base_url = str_repeat('../', $depth);
    define('BASE_URL', $base_url);
}

// Check if the user has an active resignation
// This would normally be retrieved from the database
$hasActiveResignation = true; // For demonstration purposes
$resignationData = [
    'id' => 1001,
    'status' => 'initial_approved', // For demonstration
    'submission_date' => '2025-09-15',
    'last_working_date' => '2025-10-20',
    'reason' => 'career_growth',
    'comments' => 'I have accepted a position with another company that aligns better with my career goals.',
    'exit_interview' => true,
    'manager_name' => 'John Smith',
    'manager_comments' => 'We understand the decision and wish you the best in your future endeavors.',
    'hr_review_date' => '2025-09-18',
    'hr_name' => 'Jane Doe',
    'hr_comments' => 'Resignation approved. Please complete the clearance process.',
    'clearance_status' => [
        'it_department' => false,
        'finance_department' => false,
        'hr_department' => false,
        'department_head' => false,
        'admin' => false
    ],
    'backpay_status' => 'pending',
    'backpay_amount' => 0,
    'backpay_date' => ''
];

// For demonstration purposes, define what status maps to what step in the process
$statusToStep = [
    'pending' => 1,
    'initial_approved' => 2,
    'initial_rejected' => 0, // Ends the process
    'hr_approved' => 3,
    'hr_rejected' => 0, // Ends the process
    'admin_approved' => 4,
    'admin_rejected' => 0, // Ends the process
    'final_approved' => 5,
    'clearance_pending' => 6,
    'clearance_completed' => 7,
    'backpay_pending' => 8,
    'backpay_completed' => 9,
    'completed' => 10
];

$currentStep = $statusToStep[$resignationData['status']] ?? 0;

// Reason mapping for display
$reasonMap = [
    'career_growth' => 'Career Growth',
    'better_opportunity' => 'Better Opportunity',
    'relocation' => 'Relocation',
    'family_reasons' => 'Family Reasons',
    'health_concerns' => 'Health Concerns',
    'work_environment' => 'Work Environment',
    'other' => 'Other'
];

// Include header
include_once '../../includes/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2><i class="fa fa-door-open"></i> Resignation Status</h2>
        </div>
        <div class="card-body">
            <?php displayFlashMessages(); ?>
            
            <?php if (!$hasActiveResignation): ?>
            <div class="alert alert-info">
                <p>You do not have any active resignation requests.</p>
                <p><a href="index.php" class="btn btn-primary">File Resignation</a></p>
            </div>
            <?php else: ?>
            
            <div class="status-header">
                <div class="status-info">
                    <h3>Resignation Request #<?php echo htmlspecialchars($resignationData['id']); ?></h3>
                    <p>
                        <span class="label">Current Status:</span>
                        <span class="badge <?php echo getResignationStatusColor($resignationData['status']); ?>">
                            <?php echo htmlspecialchars(getResignationStatusText($resignationData['status'])); ?>
                        </span>
                    </p>
                    <p><span class="label">Submission Date:</span> <?php echo formatDate($resignationData['submission_date'], 'F j, Y'); ?></p>
                    <p><span class="label">Last Working Date:</span> <?php echo formatDate($resignationData['last_working_date'], 'F j, Y'); ?></p>
                </div>
                
                <div class="action-buttons">
                    <?php if (in_array($resignationData['status'], ['pending', 'initial_rejected', 'hr_rejected'])): ?>
                    <a href="index.php" class="btn btn-primary">Edit Resignation</a>
                    <?php endif; ?>
                    
                    <?php if ($resignationData['status'] === 'clearance_pending'): ?>
                    <a href="#clearance-section" class="btn btn-primary">View Clearance Status</a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="status-progress">
                <h3>Resignation Process Progress</h3>
                <div class="progress-steps">
                    <div class="progress-step <?php echo $currentStep >= 1 ? 'active' : ''; ?> <?php echo $currentStep > 1 ? 'completed' : ''; ?>">
                        <div class="step-number">1</div>
                        <div class="step-label">Submission</div>
                    </div>
                    <div class="progress-step <?php echo $currentStep >= 2 ? 'active' : ''; ?> <?php echo $currentStep > 2 ? 'completed' : ''; ?>">
                        <div class="step-number">2</div>
                        <div class="step-label">Manager Review</div>
                    </div>
                    <div class="progress-step <?php echo $currentStep >= 3 ? 'active' : ''; ?> <?php echo $currentStep > 3 ? 'completed' : ''; ?>">
                        <div class="step-number">3</div>
                        <div class="step-label">HR Review</div>
                    </div>
                    <div class="progress-step <?php echo $currentStep >= 4 ? 'active' : ''; ?> <?php echo $currentStep > 4 ? 'completed' : ''; ?>">
                        <div class="step-number">4</div>
                        <div class="step-label">Admin Approval</div>
                    </div>
                    <div class="progress-step <?php echo $currentStep >= 6 ? 'active' : ''; ?> <?php echo $currentStep > 6 ? 'completed' : ''; ?>">
                        <div class="step-number">5</div>
                        <div class="step-label">Clearance Process</div>
                    </div>
                    <div class="progress-step <?php echo $currentStep >= 8 ? 'active' : ''; ?> <?php echo $currentStep > 8 ? 'completed' : ''; ?>">
                        <div class="step-number">6</div>
                        <div class="step-label">Backpay Processing</div>
                    </div>
                    <div class="progress-step <?php echo $currentStep >= 10 ? 'active' : ''; ?> <?php echo $currentStep > 10 ? 'completed' : ''; ?>">
                        <div class="step-number">7</div>
                        <div class="step-label">Completed</div>
                    </div>
                </div>
            </div>
            
            <div class="details-section">
                <h3>Resignation Details</h3>
                <div class="details-grid">
                    <div class="detail-item">
                        <div class="detail-label">Reason for Resignation</div>
                        <div class="detail-value"><?php echo htmlspecialchars($reasonMap[$resignationData['reason']] ?? 'Unknown'); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Additional Comments</div>
                        <div class="detail-value"><?php echo htmlspecialchars($resignationData['comments']); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Exit Interview</div>
                        <div class="detail-value"><?php echo $resignationData['exit_interview'] ? 'Requested' : 'Not requested'; ?></div>
                    </div>
                </div>
            </div>
            
            <?php if ($currentStep >= 2): ?>
            <div class="review-section">
                <h3>Manager Review</h3>
                <div class="review-details">
                    <div class="review-item">
                        <div class="review-label">Reviewer</div>
                        <div class="review-value"><?php echo htmlspecialchars($resignationData['manager_name']); ?></div>
                    </div>
                    <div class="review-item">
                        <div class="review-label">Review Date</div>
                        <div class="review-value"><?php echo formatDate($resignationData['hr_review_date'], 'F j, Y'); ?></div>
                    </div>
                    <div class="review-item">
                        <div class="review-label">Comments</div>
                        <div class="review-value"><?php echo htmlspecialchars($resignationData['manager_comments']); ?></div>
                    </div>
                    <div class="review-item">
                        <div class="review-label">Status</div>
                        <div class="review-value">
                            <span class="badge <?php echo $currentStep >= 2 ? 'status-completed' : 'status-pending'; ?>">
                                <?php echo $currentStep >= 2 ? 'Approved' : 'Pending'; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($currentStep >= 3): ?>
            <div class="review-section">
                <h3>HR Review</h3>
                <div class="review-details">
                    <div class="review-item">
                        <div class="review-label">Reviewer</div>
                        <div class="review-value"><?php echo htmlspecialchars($resignationData['hr_name']); ?></div>
                    </div>
                    <div class="review-item">
                        <div class="review-label">Review Date</div>
                        <div class="review-value"><?php echo formatDate($resignationData['hr_review_date'], 'F j, Y'); ?></div>
                    </div>
                    <div class="review-item">
                        <div class="review-label">Comments</div>
                        <div class="review-value"><?php echo htmlspecialchars($resignationData['hr_comments']); ?></div>
                    </div>
                    <div class="review-item">
                        <div class="review-label">Status</div>
                        <div class="review-value">
                            <span class="badge <?php echo $currentStep >= 3 ? 'status-completed' : 'status-pending'; ?>">
                                <?php echo $currentStep >= 3 ? 'Approved' : 'Pending'; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($currentStep >= 6): ?>
            <div class="clearance-section" id="clearance-section">
                <h3>Clearance Status</h3>
                <div class="clearance-details">
                    <div class="clearance-item">
                        <div class="clearance-dept">IT Department</div>
                        <div class="clearance-status">
                            <span class="badge <?php echo $resignationData['clearance_status']['it_department'] ? 'status-completed' : 'status-pending'; ?>">
                                <?php echo $resignationData['clearance_status']['it_department'] ? 'Cleared' : 'Pending'; ?>
                            </span>
                        </div>
                    </div>
                    <div class="clearance-item">
                        <div class="clearance-dept">Finance Department</div>
                        <div class="clearance-status">
                            <span class="badge <?php echo $resignationData['clearance_status']['finance_department'] ? 'status-completed' : 'status-pending'; ?>">
                                <?php echo $resignationData['clearance_status']['finance_department'] ? 'Cleared' : 'Pending'; ?>
                            </span>
                        </div>
                    </div>
                    <div class="clearance-item">
                        <div class="clearance-dept">HR Department</div>
                        <div class="clearance-status">
                            <span class="badge <?php echo $resignationData['clearance_status']['hr_department'] ? 'status-completed' : 'status-pending'; ?>">
                                <?php echo $resignationData['clearance_status']['hr_department'] ? 'Cleared' : 'Pending'; ?>
                            </span>
                        </div>
                    </div>
                    <div class="clearance-item">
                        <div class="clearance-dept">Department Head</div>
                        <div class="clearance-status">
                            <span class="badge <?php echo $resignationData['clearance_status']['department_head'] ? 'status-completed' : 'status-pending'; ?>">
                                <?php echo $resignationData['clearance_status']['department_head'] ? 'Cleared' : 'Pending'; ?>
                            </span>
                        </div>
                    </div>
                    <div class="clearance-item">
                        <div class="clearance-dept">Admin</div>
                        <div class="clearance-status">
                            <span class="badge <?php echo $resignationData['clearance_status']['admin'] ? 'status-completed' : 'status-pending'; ?>">
                                <?php echo $resignationData['clearance_status']['admin'] ? 'Cleared' : 'Pending'; ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="clearance-note">
                    <p><strong>Note:</strong> You must complete the clearance process before your final pay can be processed. Please visit each department to obtain their clearance.</p>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($currentStep >= 8): ?>
            <div class="backpay-section">
                <h3>Backpay Status</h3>
                <div class="backpay-details">
                    <div class="backpay-item">
                        <div class="backpay-label">Status</div>
                        <div class="backpay-value">
                            <span class="badge <?php echo $resignationData['backpay_status'] === 'completed' ? 'status-completed' : 'status-pending'; ?>">
                                <?php echo $resignationData['backpay_status'] === 'completed' ? 'Completed' : 'Pending'; ?>
                            </span>
                        </div>
                    </div>
                    <?php if ($resignationData['backpay_status'] === 'completed'): ?>
                    <div class="backpay-item">
                        <div class="backpay-label">Amount</div>
                        <div class="backpay-value"><?php echo formatCurrency($resignationData['backpay_amount']); ?></div>
                    </div>
                    <div class="backpay-item">
                        <div class="backpay-label">Release Date</div>
                        <div class="backpay-value"><?php echo formatDate($resignationData['backpay_date'], 'F j, Y'); ?></div>
                    </div>
                    <?php else: ?>
                    <div class="backpay-note">
                        <p>Your backpay will be processed approximately one month after your last working day.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="status-footer">
                <a href="<?php echo BASE_URL; ?>employee/index.php" class="btn btn-secondary">Return to Dashboard</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3>Resignation Details</h3>
        </div>
        <div class="card-body">
            <p><strong>Status:</strong> Pending Initial Review</p>
            <p><strong>Date Filed:</strong> 2025-04-01</p>
            <p><strong>Remarks:</strong> Waiting for manager approval.</p>
        </div>
    </div>
</div>

<?php
// Include footer
include_once '../../includes/footer.php';
?>