<?php
/**
 * Leave Application Form - Employee Portal
 * 
 * This page allows employees to apply for different types of leaves,
 * select dates, and provide required documentation or justification.
 * 
 * @package HRIS
 * @subpackage Employee/Leave
 */

// Set page title and custom CSS/JS files
$pageTitle = "Apply for Leave";
$pageCss = ["forms", "leave"];
$pageJs = ["leave", "forms"];

// Define current page for the sidebar active state
$currentPage = "leave";

// Path configurations - using relative paths as requested
require_once "../../config/config.php";
require_once "../../includes/functions.php";

// Include header which includes the sidebar
require_once "../includes/header.php";

// Sample data for leave types - in a real application, this would come from the database
$leaveTypes = [
    ["id" => 1, "name" => "Service Incentive Leave (SIL)", "balance" => 4.5, "requires_attachment" => false],
    ["id" => 2, "name" => "Vacation Leave", "balance" => 3.0, "requires_attachment" => false],
    ["id" => 3, "name" => "Sick Leave", "balance" => 4.0, "requires_attachment" => true],
    ["id" => 4, "name" => "Emergency Leave", "balance" => 3.0, "requires_attachment" => false],
    ["id" => 5, "name" => "Maternity Leave", "balance" => 105.0, "requires_attachment" => true],
    ["id" => 6, "name" => "Paternity Leave", "balance" => 7.0, "requires_attachment" => true]
];

// Check if the form was submitted
$formSubmitted = isset($_POST['submit']);
$formSuccess = false;

// In a real application, you would process the form submission here
if ($formSubmitted) {
    // Process form data, validate inputs, and save to database
    // This is just a placeholder for demonstration
    $formSuccess = true;
}
?>

<div class="page-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h1 class="page-header-title">Apply for Leave</h1>
                    <p class="page-header-subtitle">Submit your leave application for approval</p>
                </div>
                <div class="col-auto">
                    <a href="index.php" class="btn btn-outline-primary">
                        <i class="fa fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <?php if($formSubmitted && $formSuccess): ?>
        <!-- Success Message -->
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> Your leave application has been submitted for approval.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        
        <div class="text-center mb-4">
            <a href="index.php" class="btn btn-primary">Return to Leave Dashboard</a>
            <a href="apply.php" class="btn btn-outline-primary ms-2">Apply for Another Leave</a>
        </div>
        <?php else: ?>
        
        <!-- Leave Application Form -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-title">Leave Application Form</h5>
                    </div>
                    <div class="card-body">
                        <form action="apply.php" method="post" enctype="multipart/form-data" id="leaveApplicationForm">
                            <!-- Leave Type Selection -->
                            <div class="mb-4">
                                <label class="form-label required" for="leaveType">Leave Type</label>
                                <select class="form-select" id="leaveType" name="leave_type" required>
                                    <option value="">Select Leave Type</option>
                                    <?php foreach($leaveTypes as $type): ?>
                                    <option value="<?php echo $type['id']; ?>" 
                                            data-balance="<?php echo $type['balance']; ?>"
                                            data-requires-attachment="<?php echo $type['requires_attachment'] ? 'true' : 'false'; ?>">
                                        <?php echo $type['name']; ?> (Balance: <?php echo $type['balance']; ?> days)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Select the type of leave you want to apply for</div>
                            </div>
                            
                            <!-- Leave Duration -->
                            <div class="mb-4">
                                <label class="form-label required">Duration</label>
                                <div class="d-flex gap-2 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="duration_type" id="singleDay" value="single_day" checked>
                                        <label class="form-check-label" for="singleDay">Single Day</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="duration_type" id="multipleDays" value="multiple_days">
                                        <label class="form-check-label" for="multipleDays">Multiple Days</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="duration_type" id="halfDay" value="half_day">
                                        <label class="form-check-label" for="halfDay">Half Day</label>
                                    </div>
                                </div>
                                
                                <div id="singleDayContainer">
                                    <label class="form-label required" for="leaveDate">Leave Date</label>
                                    <input type="date" class="form-control" id="leaveDate" name="leave_date" required>
                                </div>
                                
                                <div id="multipleDaysContainer" class="d-none">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label required" for="startDate">Start Date</label>
                                            <input type="date" class="form-control" id="startDate" name="start_date">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label required" for="endDate">End Date</label>
                                            <input type="date" class="form-control" id="endDate" name="end_date">
                                        </div>
                                    </div>
                                    <div id="leaveDaysCalculation" class="form-text">
                                        Total working days: <span id="workingDaysCount">0</span> day(s)
                                    </div>
                                </div>
                                
                                <div id="halfDayContainer" class="d-none">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label required" for="halfDayDate">Date</label>
                                            <input type="date" class="form-control" id="halfDayDate" name="half_day_date">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label required" for="halfDayPortion">Portion</label>
                                            <select class="form-select" id="halfDayPortion" name="half_day_portion">
                                                <option value="morning">Morning (First Half)</option>
                                                <option value="afternoon">Afternoon (Second Half)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Reason for Leave -->
                            <div class="mb-4">
                                <label class="form-label required" for="leaveReason">Reason for Leave</label>
                                <textarea class="form-control" id="leaveReason" name="reason" rows="3" required></textarea>
                            </div>
                            
                            <!-- Contact During Leave -->
                            <div class="mb-4">
                                <label class="form-label" for="contactNumber">Contact Number During Leave</label>
                                <input type="tel" class="form-control" id="contactNumber" name="contact_number">
                                <div class="form-text">Optional - provide if different from your registered contact number</div>
                            </div>
                            
                            <!-- Supporting Documents -->
                            <div class="mb-4" id="documentUploadContainer" style="display: none;">
                                <label class="form-label required" for="supportingDocument">Supporting Document</label>
                                <input type="file" class="form-control" id="supportingDocument" name="supporting_document">
                                <div class="form-text">Upload medical certificate or other supporting documents (PDF, JPG, PNG)</div>
                            </div>
                            
                            <!-- Work Handover -->
                            <div class="mb-4">
                                <label class="form-label" for="workHandover">Work Handover Details</label>
                                <textarea class="form-control" id="workHandover" name="work_handover" rows="3"></textarea>
                                <div class="form-text">Provide details of pending tasks and who will handle them during your absence</div>
                            </div>
                            
                            <!-- Terms and Policy Acceptance -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="policyAgreement" name="policy_agreement" required>
                                    <label class="form-check-label" for="policyAgreement">
                                        I have read and agree to the company's leave policy and understand that false information may result in disciplinary action.
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-outline-secondary me-md-2" onclick="window.location.href='index.php'">Cancel</button>
                                <button type="submit" class="btn btn-primary" name="submit">Submit Application</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Leave Balance Card -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-header-title">Leave Balance</h5>
                    </div>
                    <div class="card-body">
                        <div id="selectedLeaveBalance">
                            <p class="text-muted text-center">Select a leave type to view your balance</p>
                        </div>
                        
                        <div id="leaveBalanceDetails" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>Current Balance:</span>
                                <span class="fw-bold" id="currentBalance">0</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>Days Requested:</span>
                                <span class="fw-bold" id="daysRequested">0</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>Remaining Balance:</span>
                                <span class="fw-bold" id="remainingBalance">0</span>
                            </div>
                            
                            <div class="alert alert-warning mt-3" id="insufficientBalanceAlert" style="display: none;">
                                <i class="fa fa-exclamation-triangle me-2"></i> 
                                The requested leave exceeds your available balance.
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Leave Policy Reminder -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-header-title">Important Reminders</h5>
                    </div>
                    <div class="card-body">
                        <ul class="policy-reminders">
                            <li><i class="fa fa-check-circle text-success"></i> Leave applications must be submitted at least 2 days in advance</li>
                            <li><i class="fa fa-check-circle text-success"></i> Medical certificates are required for sick leaves exceeding 2 days</li>
                            <li><i class="fa fa-check-circle text-success"></i> Leave applications are subject to manager approval</li>
                            <li><i class="fa fa-exclamation-circle text-warning"></i> Leaves filed before holidays require special approval</li>
                            <li><i class="fa fa-exclamation-circle text-warning"></i> Emergency leaves will be evaluated on a case-by-case basis</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Duration type toggle
        const singleDay = document.getElementById('singleDay');
        const multipleDays = document.getElementById('multipleDays');
        const halfDay = document.getElementById('halfDay');
        const singleDayContainer = document.getElementById('singleDayContainer');
        const multipleDaysContainer = document.getElementById('multipleDaysContainer');
        const halfDayContainer = document.getElementById('halfDayContainer');
        
        singleDay.addEventListener('change', function() {
            if(this.checked) {
                singleDayContainer.classList.remove('d-none');
                multipleDaysContainer.classList.add('d-none');
                halfDayContainer.classList.add('d-none');
                updateDaysRequested();
            }
        });
        
        multipleDays.addEventListener('change', function() {
            if(this.checked) {
                singleDayContainer.classList.add('d-none');
                multipleDaysContainer.classList.remove('d-none');
                halfDayContainer.classList.add('d-none');
                updateDaysRequested();
            }
        });
        
        halfDay.addEventListener('change', function() {
            if(this.checked) {
                singleDayContainer.classList.add('d-none');
                multipleDaysContainer.classList.add('d-none');
                halfDayContainer.classList.remove('d-none');
                updateDaysRequested();
            }
        });
        
        // Leave type change - show/hide document upload
        const leaveType = document.getElementById('leaveType');
        const documentUploadContainer = document.getElementById('documentUploadContainer');
        const supportingDocument = document.getElementById('supportingDocument');
        
        leaveType.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const requiresAttachment = selectedOption.getAttribute('data-requires-attachment') === 'true';
            
            if(requiresAttachment) {
                documentUploadContainer.style.display = 'block';
                supportingDocument.required = true;
            } else {
                documentUploadContainer.style.display = 'none';
                supportingDocument.required = false;
            }
            
            updateLeaveBalance();
        });
        
        // Date selection and working days calculation
        const startDate = document.getElementById('startDate');
        const endDate = document.getElementById('endDate');
        const workingDaysCount = document.getElementById('workingDaysCount');
        const leaveDate = document.getElementById('leaveDate');
        const halfDayDate = document.getElementById('halfDayDate');
        
        function calculateWorkingDays(start, end) {
            // In a real app, this would check holidays and weekends
            // For this example, we'll just calculate the difference in days
            const oneDay = 24 * 60 * 60 * 1000;
            const startTime = new Date(start);
            const endTime = new Date(end);
            const diffDays = Math.round(Math.abs((startTime - endTime) / oneDay)) + 1;
            
            return diffDays;
        }
        
        function updateWorkingDays() {
            if(startDate.value && endDate.value) {
                const days = calculateWorkingDays(startDate.value, endDate.value);
                workingDaysCount.textContent = days;
                updateDaysRequested();
            }
        }
        
        startDate.addEventListener('change', updateWorkingDays);
        endDate.addEventListener('change', updateWorkingDays);
        leaveDate.addEventListener('change', updateDaysRequested);
        halfDayDate.addEventListener('change', updateDaysRequested);
        
        // Update leave balance calculations
        const currentBalance = document.getElementById('currentBalance');
        const daysRequested = document.getElementById('daysRequested');
        const remainingBalance = document.getElementById('remainingBalance');
        const leaveBalanceDetails = document.getElementById('leaveBalanceDetails');
        const selectedLeaveBalance = document.getElementById('selectedLeaveBalance');
        const insufficientBalanceAlert = document.getElementById('insufficientBalanceAlert');
        
        function updateLeaveBalance() {
            const selectedOption = leaveType.options[leaveType.selectedIndex];
            if(selectedOption.value) {
                const balance = parseFloat(selectedOption.getAttribute('data-balance'));
                currentBalance.textContent = balance.toFixed(1) + ' days';
                selectedLeaveBalance.style.display = 'none';
                leaveBalanceDetails.style.display = 'block';
                updateDaysRequested();
            } else {
                selectedLeaveBalance.style.display = 'block';
                leaveBalanceDetails.style.display = 'none';
            }
        }
        
        function updateDaysRequested() {
            let days = 0;
            
            if(singleDay.checked && leaveDate.value) {
                days = 1;
            } else if(multipleDays.checked && startDate.value && endDate.value) {
                days = parseInt(workingDaysCount.textContent);
            } else if(halfDay.checked && halfDayDate.value) {
                days = 0.5;
            }
            
            daysRequested.textContent = days.toFixed(1) + ' days';
            
            // Update remaining balance
            const selectedOption = leaveType.options[leaveType.selectedIndex];
            if(selectedOption.value) {
                const balance = parseFloat(selectedOption.getAttribute('data-balance'));
                const remaining = balance - days;
                remainingBalance.textContent = remaining.toFixed(1) + ' days';
                
                if(remaining < 0) {
                    insufficientBalanceAlert.style.display = 'block';
                } else {
                    insufficientBalanceAlert.style.display = 'none';
                }
            }
        }
    });
</script>

<?php
// Include footer
require_once "../includes/footer.php";
?>