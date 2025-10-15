<?php
/**
 * HRIS - Leave Policies Setup
 * Admin Portal - Configure Leave Policies and Rules
 * File: admin/pages/leave/policies.php
 */

// Page configuration
$pageTitle = 'Leave Policies';
$currentPage = 'leave';
$pageCss = ['tables', 'forms'];
$pageJs = ['attendance'];

// Sample leave policies configuration
$leavePolicies = [
    'sil' => [
        'name' => 'Service Incentive Leave (SIL)',
        'type' => 'sil',
        'enabled' => true,
        'eligibility_period' => 12, // months
        'annual_entitlement' => 5.0, // days
        'max_carryover' => 5.0,
        'cash_conversion_allowed' => true,
        'advance_notice_required' => 2, // days
        'requires_approval' => true,
        'approval_levels' => ['manager', 'hr'],
        'pro_rated' => true,
        'expiry_period' => 12, // months after earning
        'restrictions' => [
            'no_leave_before_holiday' => true,
            'min_service_period' => 12,
            'blackout_periods' => []
        ]
    ],
    'vacation_leave' => [
        'name' => 'Vacation Leave',
        'type' => 'vacation_leave',
        'enabled' => true,
        'eligibility_period' => 6, // months
        'annual_entitlement' => 15.0, // days for officers
        'max_carryover' => 5.0,
        'cash_conversion_allowed' => false,
        'advance_notice_required' => 2,
        'requires_approval' => true,
        'approval_levels' => ['manager'],
        'pro_rated' => true,
        'expiry_period' => 12,
        'restrictions' => [
            'no_leave_before_holiday' => true,
            'min_service_period' => 6,
            'blackout_periods' => ['December 15-31', 'January 1-15']
        ]
    ],
    'sick_leave' => [
        'name' => 'Sick Leave',
        'type' => 'sick_leave',
        'enabled' => true,
        'eligibility_period' => 6,
        'annual_entitlement' => 15.0,
        'max_carryover' => 0,
        'cash_conversion_allowed' => false,
        'advance_notice_required' => 0, // Can be filed same day
        'requires_approval' => true,
        'approval_levels' => ['manager'],
        'pro_rated' => true,
        'expiry_period' => 12,
        'restrictions' => [
            'medical_certificate_required' => true,
            'min_service_period' => 6,
            'max_consecutive_days' => 3 // Without medical cert
        ]
    ],
    'emergency_leave' => [
        'name' => 'Emergency Leave',
        'type' => 'emergency_leave',
        'enabled' => true,
        'eligibility_period' => 0, // Immediate
        'annual_entitlement' => 5.0,
        'max_carryover' => 0,
        'cash_conversion_allowed' => false,
        'advance_notice_required' => 0,
        'requires_approval' => true,
        'approval_levels' => ['manager'],
        'pro_rated' => false,
        'expiry_period' => 12,
        'restrictions' => [
            'documentation_required' => true,
            'max_per_occurrence' => 3
        ]
    ],
    'maternity_leave' => [
        'name' => 'Maternity Leave',
        'type' => 'maternity_leave',
        'enabled' => true,
        'eligibility_period' => 0,
        'annual_entitlement' => 105.0, // 15 weeks
        'max_carryover' => 0,
        'cash_conversion_allowed' => false,
        'advance_notice_required' => 30,
        'requires_approval' => true,
        'approval_levels' => ['manager', 'hr'],
        'pro_rated' => false,
        'expiry_period' => 0,
        'restrictions' => [
            'medical_certificate_required' => true,
            'extends_probation' => false
        ]
    ],
    'paternity_leave' => [
        'name' => 'Paternity Leave',
        'type' => 'paternity_leave',
        'enabled' => true,
        'eligibility_period' => 12,
        'annual_entitlement' => 7.0, // 7 days
        'max_carryover' => 0,
        'cash_conversion_allowed' => false,
        'advance_notice_required' => 7,
        'requires_approval' => true,
        'approval_levels' => ['manager', 'hr'],
        'pro_rated' => false,
        'expiry_period' => 0,
        'restrictions' => [
            'birth_certificate_required' => true,
            'within_60_days_of_birth' => true
        ]
    ]
];

// General leave settings
$generalSettings = [
    'working_days_per_week' => 6,
    'weekend_days' => ['Sunday'],
    'include_holidays_in_leave' => false,
    'auto_deduct_absences' => true,
    'require_manager_approval' => true,
    'require_hr_approval_above_days' => 5,
    'email_notifications' => true,
    'portal_notifications' => true,
    'calendar_year_basis' => true, // vs anniversary date
    'probationary_leave_policy' => 'reduced', // full, reduced, none
    'officer_leave_multiplier' => 1.5 // Officers get 1.5x regular leave
];

// Include header
include_once '../../shared/config/config.php';
include_once '../includes/header.php';
?>

<!-- Summary Overview -->
<div class="policy-overview">
    <div class="overview-header">
        <h3><i class="fa fa-cogs"></i> Leave Policies Overview</h3>
        <div class="overview-actions">
            <button class="btn btn-success" onclick="exportPolicies()">
                <i class="fa fa-download"></i> Export Policies
            </button>
            <button class="btn btn-warning" onclick="importPolicies()">
                <i class="fa fa-upload"></i> Import Policies
            </button>
            <button class="btn btn-info" onclick="resetToDefaults()">
                <i class="fa fa-refresh"></i> Reset to Defaults
            </button>
        </div>
    </div>

    <div class="policy-cards">
        <?php foreach($leavePolicies as $policyKey => $policy): ?>
        <div class="policy-card <?php echo $policy['enabled'] ? 'enabled' : 'disabled'; ?>">
            <div class="policy-header">
                <div class="policy-name">
                    <h5><?php echo $policy['name']; ?></h5>
                    <span class="policy-status <?php echo $policy['enabled'] ? 'active' : 'inactive'; ?>">
                        <?php echo $policy['enabled'] ? 'Active' : 'Inactive'; ?>
                    </span>
                </div>
                <div class="policy-toggle">
                    <label class="toggle-switch">
                        <input type="checkbox" <?php echo $policy['enabled'] ? 'checked' : ''; ?> 
                               onchange="togglePolicy('<?php echo $policyKey; ?>', this.checked)">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
            <div class="policy-details">
                <div class="detail-row">
                    <span class="label">Annual Entitlement:</span>
                    <span class="value"><?php echo $policy['annual_entitlement']; ?> days</span>
                </div>
                <div class="detail-row">
                    <span class="label">Eligibility Period:</span>
                    <span class="value"><?php echo $policy['eligibility_period']; ?> months</span>
                </div>
                <div class="detail-row">
                    <span class="label">Advance Notice:</span>
                    <span class="value"><?php echo $policy['advance_notice_required']; ?> days</span>
                </div>
                <div class="detail-row">
                    <span class="label">Max Carryover:</span>
                    <span class="value"><?php echo $policy['max_carryover']; ?> days</span>
                </div>
            </div>
            <div class="policy-actions">
                <button class="btn btn-sm btn-primary" onclick="editPolicy('<?php echo $policyKey; ?>')">
                    <i class="fa fa-edit"></i> Edit
                </button>
                <button class="btn btn-sm btn-info" onclick="viewPolicyDetails('<?php echo $policyKey; ?>')">
                    <i class="fa fa-eye"></i> Details
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- General Settings -->
<div class="settings-section">
    <div class="section-header">
        <h3><i class="fa fa-sliders-h"></i> General Leave Settings</h3>
        <button class="btn btn-primary" onclick="saveGeneralSettings()">
            <i class="fa fa-save"></i> Save Settings
        </button>
    </div>

    <form id="generalSettingsForm">
        <div class="settings-grid">
            <div class="setting-group">
                <h5>Working Schedule</h5>
                <div class="form-group">
                    <label for="workingDaysPerWeek">Working Days per Week:</label>
                    <select id="workingDaysPerWeek" class="form-control">
                        <option value="5" <?php echo $generalSettings['working_days_per_week'] == 5 ? 'selected' : ''; ?>>5 days</option>
                        <option value="6" <?php echo $generalSettings['working_days_per_week'] == 6 ? 'selected' : ''; ?>>6 days</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="weekendDays">Weekend Days:</label>
                    <div class="checkbox-group">
                        <?php 
                        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                        foreach($days as $day):
                        ?>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" value="<?php echo $day; ?>" 
                                   id="weekend_<?php echo $day; ?>" <?php echo in_array($day, $generalSettings['weekend_days']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="weekend_<?php echo $day; ?>"><?php echo $day; ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="setting-group">
                <h5>Leave Calculation</h5>
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="includeHolidays" 
                               <?php echo $generalSettings['include_holidays_in_leave'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="includeHolidays">
                            Include holidays in leave calculation
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="autoDeductAbsences" 
                               <?php echo $generalSettings['auto_deduct_absences'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="autoDeductAbsences">
                            Auto-deduct unauthorized absences from leave balance
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="calendarYearBasis" 
                               <?php echo $generalSettings['calendar_year_basis'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="calendarYearBasis">
                            Use calendar year basis (vs. anniversary date)
                        </label>
                    </div>
                </div>
            </div>

            <div class="setting-group">
                <h5>Approval Settings</h5>
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="requireManagerApproval" 
                               <?php echo $generalSettings['require_manager_approval'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="requireManagerApproval">
                            Require manager approval for all leave requests
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="hrApprovalThreshold">Require HR approval for leave above:</label>
                    <div class="input-group">
                        <input type="number" id="hrApprovalThreshold" class="form-control" 
                               value="<?php echo $generalSettings['require_hr_approval_above_days']; ?>" min="1" max="30">
                        <span class="input-group-text">days</span>
                    </div>
                </div>
            </div>

            <div class="setting-group">
                <h5>Notifications</h5>
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="emailNotifications" 
                               <?php echo $generalSettings['email_notifications'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="emailNotifications">
                            Send email notifications
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="portalNotifications" 
                               <?php echo $generalSettings['portal_notifications'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="portalNotifications">
                            Send portal notifications
                        </label>
                    </div>
                </div>
            </div>

            <div class="setting-group">
                <h5>Special Provisions</h5>
                <div class="form-group">
                    <label for="probationaryPolicy">Probationary Employee Leave Policy:</label>
                    <select id="probationaryPolicy" class="form-control">
                        <option value="none" <?php echo $generalSettings['probationary_leave_policy'] == 'none' ? 'selected' : ''; ?>>No leave entitlement</option>
                        <option value="reduced" <?php echo $generalSettings['probationary_leave_policy'] == 'reduced' ? 'selected' : ''; ?>>Reduced entitlement</option>
                        <option value="full" <?php echo $generalSettings['probationary_leave_policy'] == 'full' ? 'selected' : ''; ?>>Full entitlement</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="officerMultiplier">Officer Leave Multiplier:</label>
                    <div class="input-group">
                        <input type="number" id="officerMultiplier" class="form-control" 
                               value="<?php echo $generalSettings['officer_leave_multiplier']; ?>" step="0.1" min="1" max="3">
                        <span class="input-group-text">x</span>
                    </div>
                    <small class="text-muted">Officers get this multiplier applied to regular leave entitlement</small>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Policy Rules & Restrictions -->
<div class="rules-section">
    <div class="section-header">
        <h3><i class="fa fa-list-ul"></i> Policy Rules & Restrictions</h3>
        <button class="btn btn-primary" onclick="addCustomRule()">
            <i class="fa fa-plus"></i> Add Custom Rule
        </button>
    </div>

    <div class="rules-container">
        <div class="rule-category">
            <h5>Leave Filing Rules</h5>
            <div class="rules-list">
                <div class="rule-item active">
                    <div class="rule-content">
                        <div class="rule-title">No leave filing one day before holidays</div>
                        <div class="rule-description">Prevents employees from filing leave the day before official holidays</div>
                    </div>
                    <div class="rule-actions">
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                        <button class="btn btn-xs btn-primary" onclick="editRule('holiday_restriction')">
                            <i class="fa fa-edit"></i>
                        </button>
                    </div>
                </div>

                <div class="rule-item active">
                    <div class="rule-content">
                        <div class="rule-title">Minimum 2-day advance notice</div>
                        <div class="rule-description">Requires leave requests to be filed at least 2 days in advance</div>
                    </div>
                    <div class="rule-actions">
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                        <button class="btn btn-xs btn-primary" onclick="editRule('advance_notice')">
                            <i class="fa fa-edit"></i>
                        </button>
                    </div>
                </div>

                <div class="rule-item active">
                    <div class="rule-content">
                        <div class="rule-title">Maximum 5-day carryover</div>
                        <div class="rule-description">Unused leave days above 5 will be forfeited at year-end</div>
                    </div>
                    <div class="rule-actions">
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                        <button class="btn btn-xs btn-primary" onclick="editRule('carryover_limit')">
                            <i class="fa fa-edit"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="rule-category">
            <h5>Approval Workflow Rules</h5>
            <div class="rules-list">
                <div class="rule-item active">
                    <div class="rule-content">
                        <div class="rule-title">Manager approval required</div>
                        <div class="rule-description">All leave requests must be approved by direct manager</div>
                    </div>
                    <div class="rule-actions">
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                        <button class="btn btn-xs btn-primary" onclick="editRule('manager_approval')">
                            <i class="fa fa-edit"></i>
                        </button>
                    </div>
                </div>

                <div class="rule-item active">
                    <div class="rule-content">
                        <div class="rule-title">HR approval for long leave</div>
                        <div class="rule-description">Leave requests above 5 days require additional HR approval</div>
                    </div>
                    <div class="rule-actions">
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                        <button class="btn btn-xs btn-primary" onclick="editRule('hr_approval_threshold')">
                            <i class="fa fa-edit"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="rule-category">
            <h5>Documentation Rules</h5>
            <div class="rules-list">
                <div class="rule-item active">
                    <div class="rule-content">
                        <div class="rule-title">Medical certificate for sick leave</div>
                        <div class="rule-description">Medical certificate required for sick leave applications</div>
                    </div>
                    <div class="rule-actions">
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                        <button class="btn btn-xs btn-primary" onclick="editRule('medical_cert_required')">
                            <i class="fa fa-edit"></i>
                        </button>
                    </div>
                </div>

                <div class="rule-item active">
                    <div class="rule-content">
                        <div class="rule-title">Supporting documents for emergency leave</div>
                        <div class="rule-description">Emergency leave requires supporting documentation</div>
                    </div>
                    <div class="rule-actions">
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                        <button class="btn btn-xs btn-primary" onclick="editRule('emergency_docs')">
                            <i class="fa fa-edit"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Policy Modal -->
<div id="editPolicyModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4 id="policyModalTitle">Edit Leave Policy</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editPolicyForm">
                <input type="hidden" id="policyType">
                
                <div class="form-tabs">
                    <div class="tab-headers">
                        <button type="button" class="tab-header active" onclick="switchTab('basic')">Basic Settings</button>
                        <button type="button" class="tab-header" onclick="switchTab('approval')">Approval Workflow</button>
                        <button type="button" class="tab-header" onclick="switchTab('restrictions')">Restrictions</button>
                        <button type="button" class="tab-header" onclick="switchTab('advanced')">Advanced</button>
                    </div>
                    
                    <div class="tab-content active" id="basicTab">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="policyName">Policy Name:</label>
                                <input type="text" id="policyName" class="form-control" readonly>
                            </div>
                            <div class="form-group">
                                <label for="annualEntitlement">Annual Entitlement (days): <span class="required">*</span></label>
                                <input type="number" id="annualEntitlement" class="form-control" step="0.5" min="0" max="365" required>
                            </div>
                            <div class="form-group">
                                <label for="eligibilityPeriod">Eligibility Period (months):</label>
                                <input type="number" id="eligibilityPeriod" class="form-control" min="0" max="24">
                            </div>
                            <div class="form-group">
                                <label for="maxCarryover">Max Carryover (days):</label>
                                <input type="number" id="maxCarryover" class="form-control" step="0.5" min="0">
                            </div>
                            <div class="form-group">
                                <label for="expiryPeriod">Expiry Period (months):</label>
                                <input type="number" id="expiryPeriod" class="form-control" min="0" max="36">
                            </div>
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="cashConversionAllowed">
                                    <label class="form-check-label" for="cashConversionAllowed">
                                        Allow cash conversion
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="proRated">
                                    <label class="form-check-label" for="proRated">
                                        Pro-rated based on start date
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="policyEnabled">
                                    <label class="form-check-label" for="policyEnabled">
                                        Policy enabled
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="tab-content" id="approvalTab">
                        <div class="form-group">
                            <label for="advanceNotice">Advance Notice Required (days):</label>
                            <input type="number" id="advanceNotice" class="form-control" min="0" max="30">
                        </div>
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="requiresApproval">
                                <label class="form-check-label" for="requiresApproval">
                                    Requires approval
                                </label>
                            </div>
                        </div>
                        <div class="form-group" id="approvalLevelsGroup">
                            <label>Approval Levels:</label>
                            <div class="checkbox-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input approval-level" value="manager" id="approval_manager">
                                    <label class="form-check-label" for="approval_manager">Manager</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input approval-level" value="hr" id="approval_hr">
                                    <label class="form-check-label" for="approval_hr">HR</label>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input approval-level" value="admin" id="approval_admin">
                                    <label class="form-check-label" for="approval_admin">Admin</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="tab-content" id="restrictionsTab">
<div class="restrictions-list">
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="noLeaveBeforeHoliday">
                                    <label class="form-check-label" for="noLeaveBeforeHoliday">
                                        No leave filing one day before holidays
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="medicalCertRequired">
                                    <label class="form-check-label" for="medicalCertRequired">
                                        Medical certificate required
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="documentationRequired">
                                    <label class="form-check-label" for="documentationRequired">
                                        Supporting documentation required
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="maxConsecutiveDays">Max Consecutive Days (without additional approval):</label>
                                <input type="number" id="maxConsecutiveDays" class="form-control" min="1" max="30">
                            </div>
                            <div class="form-group">
                                <label for="maxPerOccurrence">Max Days Per Occurrence:</label>
                                <input type="number" id="maxPerOccurrence" class="form-control" min="1" max="10">
                            </div>
                            <div class="form-group">
                                <label for="blackoutPeriods">Blackout Periods:</label>
                                <textarea id="blackoutPeriods" class="form-control" rows="3" 
                                          placeholder="e.g., December 15-31, January 1-15"></textarea>
                                <small class="text-muted">Enter date ranges when this leave type cannot be taken</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="tab-content" id="advancedTab">
                        <div class="form-group">
                            <label for="minServicePeriod">Minimum Service Period (months):</label>
                            <input type="number" id="minServicePeriod" class="form-control" min="0" max="60">
                        </div>
                        <div class="form-group">
                            <label for="accrualFrequency">Accrual Frequency:</label>
                            <select id="accrualFrequency" class="form-control">
                                <option value="annual">Annual</option>
                                <option value="monthly">Monthly</option>
                                <option value="quarterly">Quarterly</option>
                                <option value="semi-annual">Semi-Annual</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="conversionRate">Cash Conversion Rate (₱ per day):</label>
                            <input type="number" id="conversionRate" class="form-control" step="0.01" min="0">
                        </div>
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="extendsProbation">
                                <label class="form-check-label" for="extendsProbation">
                                    Taking this leave extends probationary period
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="affectsPerformanceReview">
                                <label class="form-check-label" for="affectsPerformanceReview">
                                    Affects performance review eligibility
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="savePolicy()">Save Policy</button>
            <button class="btn btn-info" onclick="previewPolicy()">Preview Changes</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<!-- Policy Details Modal -->
<div id="policyDetailsModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4>Policy Details</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div id="policyDetailsContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-warning" id="editPolicyFromDetailsBtn" onclick="editFromDetails()">Edit Policy</button>
            <button class="btn btn-info" onclick="auditPolicyUsage()">View Usage Report</button>
            <button class="btn btn-secondary" data-modal-close>Close</button>
        </div>
    </div>
</div>

<!-- Custom Rule Modal -->
<div id="customRuleModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Add Custom Rule</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <form id="customRuleForm">
                <div class="form-group">
                    <label for="ruleName">Rule Name: <span class="required">*</span></label>
                    <input type="text" id="ruleName" class="form-control" placeholder="Enter rule name" required>
                </div>
                <div class="form-group">
                    <label for="ruleDescription">Description:</label>
                    <textarea id="ruleDescription" class="form-control" rows="3" placeholder="Describe what this rule does..."></textarea>
                </div>
                <div class="form-group">
                    <label for="ruleCategory">Category:</label>
                    <select id="ruleCategory" class="form-control">
                        <option value="filing">Leave Filing Rules</option>
                        <option value="approval">Approval Workflow Rules</option>
                        <option value="documentation">Documentation Rules</option>
                        <option value="calculation">Calculation Rules</option>
                        <option value="restriction">Restriction Rules</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="affectedPolicies">Affected Leave Types:</label>
                    <div class="checkbox-group">
                        <?php foreach($leavePolicies as $policyKey => $policy): ?>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input policy-checkbox" value="<?php echo $policyKey; ?>" id="policy_<?php echo $policyKey; ?>">
                            <label class="form-check-label" for="policy_<?php echo $policyKey; ?>"><?php echo $policy['name']; ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label for="ruleCondition">Rule Condition:</label>
                    <textarea id="ruleCondition" class="form-control" rows="4" placeholder="Define the rule logic (e.g., IF leave_days > 5 THEN require_additional_approval = true)"></textarea>
                    <small class="text-muted">Use simple logical expressions to define the rule</small>
                </div>
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="ruleEnabled" checked>
                        <label class="form-check-label" for="ruleEnabled">
                            Enable this rule
                        </label>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-primary" onclick="saveCustomRule()">Save Rule</button>
            <button class="btn btn-info" onclick="testRule()">Test Rule</button>
            <button class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </div>
</div>

<!-- Policy Preview Modal -->
<div id="policyPreviewModal" class="modal">
    <div class="modal-content large">
        <div class="modal-header">
            <h4>Policy Changes Preview</h4>
            <span class="modal-close">&times;</span>
        </div>
        <div class="modal-body">
            <div class="preview-sections">
                <div class="preview-section">
                    <h5>Changes Summary</h5>
                    <div id="changesSummary">
                        <!-- Changes loaded via JavaScript -->
                    </div>
                </div>
                
                <div class="preview-section">
                    <h5>Impact Analysis</h5>
                    <div id="impactAnalysis">
                        <!-- Impact analysis loaded via JavaScript -->
                    </div>
                </div>
                
                <div class="preview-section">
                    <h5>Affected Employees</h5>
                    <div id="affectedEmployees">
                        <!-- Employee impact loaded via JavaScript -->
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-success" onclick="confirmPolicyChanges()">Confirm Changes</button>
            <button class="btn btn-warning" onclick="scheduleChanges()">Schedule Implementation</button>
            <button class="btn btn-secondary" data-modal-close>Back to Edit</button>
        </div>
    </div>
</div>

<script>
// Policy data for JavaScript operations
const policyData = <?php echo json_encode($leavePolicies); ?>;
const generalData = <?php echo json_encode($generalSettings); ?>;
let currentEditingPolicy = null;

function togglePolicy(policyType, enabled) {
    if (confirm(`${enabled ? 'Enable' : 'Disable'} ${policyData[policyType].name}?\n\nThis will affect all employees with this leave type.`)) {
        // Update policy status
        policyData[policyType].enabled = enabled;
        
        // Update UI
        const card = document.querySelector(`[data-policy="${policyType}"]`);
        if (card) {
            card.classList.toggle('enabled', enabled);
            card.classList.toggle('disabled', !enabled);
            const statusSpan = card.querySelector('.policy-status');
            statusSpan.textContent = enabled ? 'Active' : 'Inactive';
            statusSpan.className = `policy-status ${enabled ? 'active' : 'inactive'}`;
        }
        
        alert(`Policy ${enabled ? 'enabled' : 'disabled'} successfully!`);
    } else {
        // Revert toggle if user cancelled
        event.target.checked = !enabled;
    }
}

function editPolicy(policyType) {
    currentEditingPolicy = policyType;
    const policy = policyData[policyType];
    
    document.getElementById('editPolicyModal').style.display = 'block';
    document.getElementById('policyModalTitle').textContent = `Edit ${policy.name}`;
    document.getElementById('policyType').value = policyType;
    
    // Populate form fields
    document.getElementById('policyName').value = policy.name;
    document.getElementById('annualEntitlement').value = policy.annual_entitlement;
    document.getElementById('eligibilityPeriod').value = policy.eligibility_period;
    document.getElementById('maxCarryover').value = policy.max_carryover;
    document.getElementById('expiryPeriod').value = policy.expiry_period;
    document.getElementById('advanceNotice').value = policy.advance_notice_required;
    document.getElementById('cashConversionAllowed').checked = policy.cash_conversion_allowed;
    document.getElementById('proRated').checked = policy.pro_rated;
    document.getElementById('policyEnabled').checked = policy.enabled;
    document.getElementById('requiresApproval').checked = policy.requires_approval;
    
    // Set approval levels
    if (policy.approval_levels) {
        policy.approval_levels.forEach(level => {
            const checkbox = document.getElementById(`approval_${level}`);
            if (checkbox) checkbox.checked = true;
        });
    }
    
    // Set restrictions
    if (policy.restrictions) {
        document.getElementById('noLeaveBeforeHoliday').checked = policy.restrictions.no_leave_before_holiday || false;
        document.getElementById('medicalCertRequired').checked = policy.restrictions.medical_certificate_required || false;
        document.getElementById('documentationRequired').checked = policy.restrictions.documentation_required || false;
        document.getElementById('maxConsecutiveDays').value = policy.restrictions.max_consecutive_days || '';
        document.getElementById('maxPerOccurrence').value = policy.restrictions.max_per_occurrence || '';
        document.getElementById('blackoutPeriods').value = policy.restrictions.blackout_periods ? policy.restrictions.blackout_periods.join('\n') : '';
        document.getElementById('minServicePeriod').value = policy.restrictions.min_service_period || '';
    }
    
    // Switch to first tab
    switchTab('basic');
}

function viewPolicyDetails(policyType) {
    const policy = policyData[policyType];
    
    const detailsHTML = `
        <div class="policy-details">
            <div class="detail-section">
                <h5>Basic Information</h5>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Policy Name:</label>
                        <span>${policy.name}</span>
                    </div>
                    <div class="detail-item">
                        <label>Type:</label>
                        <span>${policy.type}</span>
                    </div>
                    <div class="detail-item">
                        <label>Status:</label>
                        <span class="status-badge status-${policy.enabled ? 'active' : 'inactive'}">${policy.enabled ? 'Active' : 'Inactive'}</span>
                    </div>
                    <div class="detail-item">
                        <label>Annual Entitlement:</label>
                        <span>${policy.annual_entitlement} days</span>
                    </div>
                    <div class="detail-item">
                        <label>Eligibility Period:</label>
                        <span>${policy.eligibility_period} months</span>
                    </div>
                    <div class="detail-item">
                        <label>Max Carryover:</label>
                        <span>${policy.max_carryover} days</span>
                    </div>
                </div>
            </div>
            
            <div class="detail-section">
                <h5>Approval Workflow</h5>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Advance Notice Required:</label>
                        <span>${policy.advance_notice_required} days</span>
                    </div>
                    <div class="detail-item">
                        <label>Requires Approval:</label>
                        <span>${policy.requires_approval ? 'Yes' : 'No'}</span>
                    </div>
                    <div class="detail-item">
                        <label>Approval Levels:</label>
                        <span>${policy.approval_levels ? policy.approval_levels.join(', ') : 'None'}</span>
                    </div>
                    <div class="detail-item">
                        <label>Pro-rated:</label>
                        <span>${policy.pro_rated ? 'Yes' : 'No'}</span>
                    </div>
                </div>
            </div>
            
            <div class="detail-section">
                <h5>Policy Restrictions</h5>
                <div class="restrictions-display">
                    ${policy.restrictions && policy.restrictions.no_leave_before_holiday ? '<div class="restriction-item"><i class="fa fa-check text-success"></i> No leave filing one day before holidays</div>' : ''}
                    ${policy.restrictions && policy.restrictions.medical_certificate_required ? '<div class="restriction-item"><i class="fa fa-check text-success"></i> Medical certificate required</div>' : ''}
                    ${policy.restrictions && policy.restrictions.documentation_required ? '<div class="restriction-item"><i class="fa fa-check text-success"></i> Supporting documentation required</div>' : ''}
                    ${policy.restrictions && policy.restrictions.blackout_periods && policy.restrictions.blackout_periods.length > 0 ? '<div class="restriction-item"><i class="fa fa-check text-success"></i> Has blackout periods: ' + policy.restrictions.blackout_periods.join(', ') + '</div>' : ''}
                </div>
            </div>
            
            <div class="detail-section">
                <h5>Financial Information</h5>
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>Cash Conversion Allowed:</label>
                        <span>${policy.cash_conversion_allowed ? 'Yes' : 'No'}</span>
                    </div>
                    <div class="detail-item">
                        <label>Expiry Period:</label>
                        <span>${policy.expiry_period} months</span>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('policyDetailsContent').innerHTML = detailsHTML;
    document.getElementById('policyDetailsModal').style.display = 'block';
    document.getElementById('policyDetailsModal').dataset.policyType = policyType;
}

function editFromDetails() {
    const policyType = document.getElementById('policyDetailsModal').dataset.policyType;
    document.getElementById('policyDetailsModal').style.display = 'none';
    editPolicy(policyType);
}

function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelectorAll('.tab-header').forEach(header => {
        header.classList.remove('active');
    });
    
    // Show selected tab
    document.getElementById(tabName + 'Tab').classList.add('active');
    event.target.classList.add('active');
}

function savePolicy() {
    if (!document.getElementById('editPolicyForm').checkValidity()) {
        alert('Please fill in all required fields');
        return;
    }
    
    const policyType = currentEditingPolicy;
    const policy = policyData[policyType];
    
    // Get updated values
    policy.annual_entitlement = parseFloat(document.getElementById('annualEntitlement').value);
    policy.eligibility_period = parseInt(document.getElementById('eligibilityPeriod').value);
    policy.max_carryover = parseFloat(document.getElementById('maxCarryover').value);
    policy.expiry_period = parseInt(document.getElementById('expiryPeriod').value);
    policy.advance_notice_required = parseInt(document.getElementById('advanceNotice').value);
    policy.cash_conversion_allowed = document.getElementById('cashConversionAllowed').checked;
    policy.pro_rated = document.getElementById('proRated').checked;
    policy.enabled = document.getElementById('policyEnabled').checked;
    policy.requires_approval = document.getElementById('requiresApproval').checked;
    
    // Get approval levels
    policy.approval_levels = [];
    document.querySelectorAll('.approval-level:checked').forEach(cb => {
        policy.approval_levels.push(cb.value);
    });
    
    // Get restrictions
    policy.restrictions = {
        no_leave_before_holiday: document.getElementById('noLeaveBeforeHoliday').checked,
        medical_certificate_required: document.getElementById('medicalCertRequired').checked,
        documentation_required: document.getElementById('documentationRequired').checked,
        max_consecutive_days: parseInt(document.getElementById('maxConsecutiveDays').value) || null,
        max_per_occurrence: parseInt(document.getElementById('maxPerOccurrence').value) || null,
        blackout_periods: document.getElementById('blackoutPeriods').value.split('\n').filter(p => p.trim()),
        min_service_period: parseInt(document.getElementById('minServicePeriod').value) || null
    };
    
    if (confirm('Save policy changes?\n\nThis will affect all employees with this leave type.')) {
        alert('Policy updated successfully!');
        document.getElementById('editPolicyModal').style.display = 'none';
        location.reload();
    }
}

function previewPolicy() {
    const policyType = currentEditingPolicy;
    const policy = policyData[policyType];
    
    // Generate changes summary
    const changesSummary = `
        <div class="changes-list">
            <div class="change-item">
                <span class="change-field">Annual Entitlement:</span>
                <span class="change-old">${policy.annual_entitlement} days</span>
                <span class="change-arrow">→</span>
                <span class="change-new">${document.getElementById('annualEntitlement').value} days</span>
            </div>
            <div class="change-item">
                <span class="change-field">Eligibility Period:</span>
                <span class="change-old">${policy.eligibility_period} months</span>
                <span class="change-arrow">→</span>
                <span class="change-new">${document.getElementById('eligibilityPeriod').value} months</span>
            </div>
            <div class="change-item">
                <span class="change-field">Max Carryover:</span>
                <span class="change-old">${policy.max_carryover} days</span>
                <span class="change-arrow">→</span>
                <span class="change-new">${document.getElementById('maxCarryover').value} days</span>
            </div>
        </div>
    `;
    
    document.getElementById('changesSummary').innerHTML = changesSummary;
    document.getElementById('impactAnalysis').innerHTML = '<p>Analyzing impact on employee leave balances...</p>';
    document.getElementById('affectedEmployees').innerHTML = '<p>Approximately 245 employees will be affected by these changes.</p>';
    
    document.getElementById('policyPreviewModal').style.display = 'block';
}

function confirmPolicyChanges() {
    document.getElementById('policyPreviewModal').style.display = 'none';
    savePolicy();
}

function scheduleChanges() {
    const scheduleDate = prompt('Enter implementation date (YYYY-MM-DD):');
    if (scheduleDate) {
        alert(`Policy changes scheduled for implementation on ${scheduleDate}`);
        document.getElementById('policyPreviewModal').style.display = 'none';
    }
}

function saveGeneralSettings() {
    if (confirm('Save general leave settings?\n\nThis will affect all leave policies and employees.')) {
        // Collect all general settings
        const settings = {
            working_days_per_week: parseInt(document.getElementById('workingDaysPerWeek').value),
            weekend_days: Array.from(document.querySelectorAll('input[id^="weekend_"]:checked')).map(cb => cb.value),
            include_holidays_in_leave: document.getElementById('includeHolidays').checked,
            auto_deduct_absences: document.getElementById('autoDeductAbsences').checked,
            require_manager_approval: document.getElementById('requireManagerApproval').checked,
            require_hr_approval_above_days: parseInt(document.getElementById('hrApprovalThreshold').value),
            email_notifications: document.getElementById('emailNotifications').checked,
            portal_notifications: document.getElementById('portalNotifications').checked,
            calendar_year_basis: document.getElementById('calendarYearBasis').checked,
            probationary_leave_policy: document.getElementById('probationaryPolicy').value,
            officer_leave_multiplier: parseFloat(document.getElementById('officerMultiplier').value)
        };
        
        alert('General settings saved successfully!');
    }
}

function addCustomRule() {
    document.getElementById('customRuleModal').style.display = 'block';
    document.getElementById('customRuleForm').reset();
}

function saveCustomRule() {
    if (!document.getElementById('customRuleForm').checkValidity()) {
        alert('Please fill in all required fields');
        return;
    }
    
    const ruleName = document.getElementById('ruleName').value;
    const selectedPolicies = Array.from(document.querySelectorAll('.policy-checkbox:checked')).map(cb => cb.value);
    
    if (selectedPolicies.length === 0) {
        alert('Please select at least one leave type for this rule');
        return;
    }
    
    if (confirm('Save custom rule?\n\nThis rule will be applied to the selected leave types.')) {
        alert('Custom rule created successfully!');
        document.getElementById('customRuleModal').style.display = 'none';
        location.reload();
    }
}

function testRule() {
    const ruleCondition = document.getElementById('ruleCondition').value;
    if (!ruleCondition.trim()) {
        alert('Please enter a rule condition to test');
        return;
    }
    
    // Simple rule validation
    alert('Rule syntax is valid and ready for implementation');
}

function editRule(ruleId) {
    alert(`Editing rule: ${ruleId}`);
    // Implementation for editing specific rules
}

function exportPolicies() {
    alert('Exporting leave policies configuration...');
    // Implementation for exporting policies
}

function importPolicies() {
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.accept = '.json,.xml,.csv';
    fileInput.onchange = function(e) {
        const file = e.target.files[0];
        if (file) {
            if (confirm(`Import leave policies from ${file.name}?\n\nThis will overwrite existing policies.`)) {
                alert('Policies imported successfully!');
                location.reload();
            }
        }
    };
    fileInput.click();
}

function resetToDefaults() {
    if (confirm('Reset all policies to default settings?\n\nThis will overwrite all current configurations and cannot be undone.')) {
        alert('Policies reset to default settings!');
        location.reload();
    }
}

function auditPolicyUsage() {
    const policyType = document.getElementById('policyDetailsModal').dataset.policyType;
    alert(`Generating usage report for ${policyData[policyType].name}...`);
    // Implementation for usage reporting
}

// Handle requires approval checkbox
document.getElementById('requiresApproval').addEventListener('change', function() {
    const approvalGroup = document.getElementById('approvalLevelsGroup');
    if (this.checked) {
        approvalGroup.style.display = 'block';
    } else {
        approvalGroup.style.display = 'none';
        // Uncheck all approval levels
        document.querySelectorAll('.approval-level').forEach(cb => cb.checked = false);
    }
});

// Modal close functionality
document.querySelectorAll('.modal-close, [data-modal-close]').forEach(element => {
    element.addEventListener('click', function() {
        document.querySelectorAll('.modal').forEach(modal => {
            modal.style.display = 'none';
        });
    });
});

// Add policy type data attributes to cards for easier manipulation
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.policy-card').forEach((card, index) => {
        const policyKeys = Object.keys(policyData);
        if (policyKeys[index]) {
            card.setAttribute('data-policy', policyKeys[index]);
        }
    });
    
    // Initialize tooltips for policy cards
    document.querySelectorAll('.policy-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            // Add hover effects and tooltips
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });
    
    // Auto-save indication
    let saveTimeout;
    document.querySelectorAll('#generalSettingsForm input, #generalSettingsForm select').forEach(input => {
        input.addEventListener('change', function() {
            clearTimeout(saveTimeout);
            
            // Show unsaved changes indicator
            const saveButton = document.querySelector('[onclick="saveGeneralSettings()"]');
            saveButton.innerHTML = '<i class="fa fa-exclamation-circle"></i> Save Settings (Unsaved Changes)';
            saveButton.className = 'btn btn-warning';
            
            saveTimeout = setTimeout(() => {
                saveButton.innerHTML = '<i class="fa fa-save"></i> Save Settings';
                saveButton.className = 'btn btn-primary';
            }, 10000);
        });
    });
});
</script>

<?php include_once '../includes/footer.php'; ?>