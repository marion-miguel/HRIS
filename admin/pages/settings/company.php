<?php
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}
/**
 * Company Settings
 * 
 * This page allows administrators to configure company-wide settings,
 * including business information, payroll cycles, government contribution
 * rates, and tax configurations.
 *
 * @package HRIS
 * @subpackage Admin/Settings
 */

// Set page title and other variables
$pageTitle = 'Company Settings';
$currentPage = 'settings';

// Additional CSS files
$pageCss = ['settings'];

// Additional JS files
$pageJs = ['settings', 'company'];

// Include shared initialization
require_once(dirname(__DIR__, 4) . '/shared/init.php');

// Include header and sidebar
include_once(dirname(__DIR__, 3) . '/includes/header.php');
include_once(dirname(__DIR__, 3) . '/includes/sidebar.php');
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>admin/assets/css/forms.css">

<!-- Breadcrumbs -->
<div class="breadcrumbs">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>admin/index.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>admin/pages/settings/index.php">Settings</a></li>
            <li class="breadcrumb-item active" aria-current="page">Company Settings</li>
        </ol>
    </nav>
</div>

<!-- Settings Content -->
<div class="settings-content">
    <div class="row">
        <!-- Settings Menu -->
        <div class="col-md-3">
            <div class="card settings-menu">
                <div class="card-header">
                    <h5>Settings</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/index.php">
                            <i class="fas fa-home"></i> Overview
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/sites.php">
                            <i class="fas fa-building"></i> Site Configuration
                        </a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/users.php">
                            <i class="fas fa-users-cog"></i> User Management
                        </a>
                    </li>
                    <li class="list-group-item active">
                        <a href="<?php echo BASE_URL; ?>admin/pages/settings/company.php">
                            <i class="fas fa-briefcase"></i> Company Settings
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Company Settings Content -->
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h5>Company Configuration</h5>
                </div>
                <div class="card-body">
                    <!-- Settings Tabs -->
                    <ul class="nav nav-tabs" id="companySettingsTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="company-info-tab" data-toggle="tab" href="#company-info" role="tab" aria-controls="company-info" aria-selected="true">
                                <i class="fas fa-info-circle"></i> Company Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="payroll-settings-tab" data-toggle="tab" href="#payroll-settings" role="tab" aria-controls="payroll-settings" aria-selected="false">
                                <i class="fas fa-money-bill-alt"></i> Payroll Settings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="govt-contributions-tab" data-toggle="tab" href="#govt-contributions" role="tab" aria-controls="govt-contributions" aria-selected="false">
                                <i class="fas fa-landmark"></i> Government Contributions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tax-settings-tab" data-toggle="tab" href="#tax-settings" role="tab" aria-controls="tax-settings" aria-selected="false">
                                <i class="fas fa-file-invoice-dollar"></i> Tax Settings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="system-config-tab" data-toggle="tab" href="#system-config" role="tab" aria-controls="system-config" aria-selected="false">
                                <i class="fas fa-cogs"></i> System Config
                            </a>
                        </li>
                    </ul>
                    
                    <div class="tab-content mt-3" id="companySettingsTabContent">
                        <!-- Company Info Tab -->
                        <div class="tab-pane fade show active" id="company-info" role="tabpanel" aria-labelledby="company-info-tab">
                            <form id="companyInfoForm">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="companyName">Company Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="companyName" name="company_name" value="<?php echo $companyData['company_name']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="companyLogo">Company Logo</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="companyLogo" name="company_logo">
                                                <label class="custom-file-label" for="companyLogo">Choose file</label>
                                            </div>
                                            <div class="mt-2 text-center">
                                                <img src="<?php echo BASE_URL; ?>admin/assets/images/<?php echo $companyData['logo']; ?>" alt="Company Logo" class="img-thumbnail" style="max-height: 100px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="companyAddress">Company Address <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="companyAddress" name="address" rows="2" required><?php echo $companyData['address']; ?></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="contactNumber">Contact Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="contactNumber" name="contact_number" value="<?php echo $companyData['contact_number']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="companyEmail">Company Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control" id="companyEmail" name="email" value="<?php echo $companyData['email']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="companyWebsite">Website</label>
                                            <input type="text" class="form-control" id="companyWebsite" name="website" value="<?php echo $companyData['website']; ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <h6 class="mt-4 mb-3">Government Registration Information</h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tin">Tax Identification Number (TIN) <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="tin" name="tin" value="<?php echo $companyData['tin']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="rdoCode">RDO Code <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="rdoCode" name="rdo_code" value="<?php echo $companyData['rdo_code']; ?>" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="sssNumber">SSS Employer Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="sssNumber" name="sss_number" value="<?php echo $companyData['sss_number']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="philhealthNumber">PhilHealth Employer Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="philhealthNumber" name="philhealth_number" value="<?php echo $companyData['philhealth_number']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="pagibigNumber">Pag-IBIG Employer Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="pagibigNumber" name="pagibig_number" value="<?php echo $companyData['pagibig_number']; ?>" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <h6 class="mt-4 mb-3">System Preferences</h6>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="fiscalYearStart">Fiscal Year Start</label>
                                            <select class="form-control" id="fiscalYearStart" name="fiscal_year_start">
                                                <option value="01-01" <?php echo ($companyData['fiscal_year_start'] == '01-01') ? 'selected' : ''; ?>>January 1</option>
                                                <option value="04-01" <?php echo ($companyData['fiscal_year_start'] == '04-01') ? 'selected' : ''; ?>>April 1</option>
                                                <option value="07-01" <?php echo ($companyData['fiscal_year_start'] == '07-01') ? 'selected' : ''; ?>>July 1</option>
                                                <option value="10-01" <?php echo ($companyData['fiscal_year_start'] == '10-01') ? 'selected' : ''; ?>>October 1</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="currency">Currency</label>
                                            <select class="form-control" id="currency" name="currency">
                                                <option value="PHP" <?php echo ($companyData['currency'] == 'PHP') ? 'selected' : ''; ?>>Philippine Peso (PHP)</option>
                                                <option value="USD" <?php echo ($companyData['currency'] == 'USD') ? 'selected' : ''; ?>>US Dollar (USD)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="timezone">Timezone</label>
                                            <select class="form-control" id="timezone" name="timezone">
                                                <option value="Asia/Manila" <?php echo ($companyData['timezone'] == 'Asia/Manila') ? 'selected' : ''; ?>>Manila (GMT+8)</option>
                                                <option value="Asia/Singapore" <?php echo ($companyData['timezone'] == 'Asia/Singapore') ? 'selected' : ''; ?>>Singapore (GMT+8)</option>
                                                <option value="Asia/Tokyo" <?php echo ($companyData['timezone'] == 'Asia/Tokyo') ? 'selected' : ''; ?>>Tokyo (GMT+9)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="dateFormat">Date Format</label>
                                            <select class="form-control" id="dateFormat" name="date_format">
                                                <option value="Y-m-d" <?php echo ($companyData['date_format'] == 'Y-m-d') ? 'selected' : ''; ?>>YYYY-MM-DD</option>
                                                <option value="m/d/Y" <?php echo ($companyData['date_format'] == 'm/d/Y') ? 'selected' : ''; ?>>MM/DD/YYYY</option>
                                                <option value="d/m/Y" <?php echo ($companyData['date_format'] == 'd/m/Y') ? 'selected' : ''; ?>>DD/MM/YYYY</option>
                                                <option value="d-M-Y" <?php echo ($companyData['date_format'] == 'd-M-Y') ? 'selected' : ''; ?>>DD-MMM-YYYY</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="timeFormat">Time Format</label>
                                            <select class="form-control" id="timeFormat" name="time_format">
                                                <option value="H:i:s" <?php echo ($companyData['time_format'] == 'H:i:s') ? 'selected' : ''; ?>>24-hour (HH:MM:SS)</option>
                                                <option value="h:i:s A" <?php echo ($companyData['time_format'] == 'h:i:s A') ? 'selected' : ''; ?>>12-hour (HH:MM:SS AM/PM)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save Company Info
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        <i class="fas fa-undo"></i> Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Payroll Settings Tab -->
                        <div class="tab-pane fade" id="payroll-settings" role="tabpanel" aria-labelledby="payroll-settings-tab">
                            <form id="payrollSettingsForm">
                                <h6 class="mb-3">Payroll Cycle Configuration</h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="payrollCycle">Payroll Cycle <span class="text-danger">*</span></label>
                                            <select class="form-control" id="payrollCycle" name="payroll_cycle" required>
                                                <option value="semi-monthly" <?php echo ($payrollSettings['payroll_cycle'] == 'semi-monthly') ? 'selected' : ''; ?>>Semi-Monthly</option>
                                                <option value="monthly" <?php echo ($payrollSettings['payroll_cycle'] == 'monthly') ? 'selected' : ''; ?>>Monthly</option>
                                                <option value="bi-weekly" <?php echo ($payrollSettings['payroll_cycle'] == 'bi-weekly') ? 'selected' : ''; ?>>Bi-weekly</option>
                                                <option value="weekly" <?php echo ($payrollSettings['payroll_cycle'] == 'weekly') ? 'selected' : ''; ?>>Weekly</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="payoutDayAdjust">Payout Day Adjustment</label>
                                            <select class="form-control" id="payoutDayAdjust" name="payout_day_adjust">
                                                <option value="previous-business-day" <?php echo ($payrollSettings['payout_day_adjust'] == 'previous-business-day') ? 'selected' : ''; ?>>Previous Business Day</option>
                                                <option value="next-business-day" <?php echo ($payrollSettings['payout_day_adjust'] == 'next-business-day') ? 'selected' : ''; ?>>Next Business Day</option>
                                                <option value="same-day" <?php echo ($payrollSettings['payout_day_adjust'] == 'same-day') ? 'selected' : ''; ?>>Same Day</option>
                                            </select>
                                            <small class="form-text text-muted">Determines payout date when it falls on a weekend or holiday</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row" id="semiMonthlySettings" <?php echo ($payrollSettings['payroll_cycle'] != 'semi-monthly') ? 'style="display: none;"' : ''; ?>>
                                    <div class="col-md-6">
                                        <h6 class="mt-3 mb-2">Period 1 (First Half)</h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="period1Start">Start Day</label>
                                                    <input type="text" class="form-control" id="period1Start" name="period_1_start" value="<?php echo $payrollSettings['period_1_start']; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="period1End">End Day</label>
                                                    <input type="text" class="form-control" id="period1End" name="period_1_end" value="<?php echo $payrollSettings['period_1_end']; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="period1Payout">Payout</label>
                                                    <select class="form-control" id="period1Payout" name="period_1_payout">
                                                        <option value="month-end" <?php echo ($payrollSettings['period_1_payout'] == 'month-end') ? 'selected' : ''; ?>>Month End</option>
                                                        <option value="next-day" <?php echo ($payrollSettings['period_1_payout'] == 'next-day') ? 'selected' : ''; ?>>Next Day</option>
                                                        <option value="day-after" <?php echo ($payrollSettings['period_1_payout'] == 'day-after') ? 'selected' : ''; ?>>Day After</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="mt-3 mb-2">Period 2 (Second Half)</h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="period2Start">Start Day</label>
                                                    <input type="text" class="form-control" id="period2Start" name="period_2_start" value="<?php echo $payrollSettings['period_2_start']; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="period2End">End Day</label>
                                                    <input type="text" class="form-control" id="period2End" name="period_2_end" value="<?php echo $payrollSettings['period_2_end']; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="period2Payout">Payout</label>
                                                    <select class="form-control" id="period2Payout" name="period_2_payout">
                                                        <option value="15" <?php echo ($payrollSettings['period_2_payout'] == '15') ? 'selected' : ''; ?>>15th</option>
                                                        <option value="next-day" <?php echo ($payrollSettings['period_2_payout'] == 'next-day') ? 'selected' : ''; ?>>Next Day</option>
                                                        <option value="day-after" <?php echo ($payrollSettings['period_2_payout'] == 'day-after') ? 'selected' : ''; ?>>Day After</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <h6 class="mt-4 mb-3">Work Hours & Rate Configuration</h6>
                                
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="defaultWorkHours">Default Work Hours</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="defaultWorkHours" name="default_work_hours" value="<?php echo $payrollSettings['default_work_hours']; ?>" min="1" max="12" step="0.5">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">hrs/day</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="overtimeMultiplier">Overtime Multiplier</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="overtimeMultiplier" name="overtime_multiplier" value="<?php echo $payrollSettings['overtime_multiplier']; ?>" min="1" max="5" step="0.05">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">x</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="nightDiffMultiplier">Night Differential</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="nightDiffMultiplier" name="night_diff_multiplier" value="<?php echo $payrollSettings['night_diff_multiplier']; ?>" min="1" max="5" step="0.05">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">x</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="includeNationalHolidays">Include Holidays</label>
                                            <div class="custom-control custom-switch mt-2">
                                                <input type="checkbox" class="custom-control-input" id="includeNationalHolidays" name="include_national_holidays" <?php echo ($payrollSettings['include_national_holidays']) ? 'checked' : ''; ?>>
                                                <label class="custom-control-label" for="includeNationalHolidays">Use national holidays</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="regularHolidayMultiplier">Regular Holiday Multiplier</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="regularHolidayMultiplier" name="regular_holiday_multiplier" value="<?php echo $payrollSettings['regular_holiday_multiplier']; ?>" min="1" max="5" step="0.1">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">x</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="specialHolidayMultiplier">Special Holiday Multiplier</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="specialHolidayMultiplier" name="special_holiday_multiplier" value="<?php echo $payrollSettings['special_holiday_multiplier']; ?>" min="1" max="5" step="0.1">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">x</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <h6 class="mt-4 mb-3">Allowances</h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="mealAllowance">Default Meal Allowance</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">₱</span>
                                                </div>
                                                <input type="number" class="form-control" id="mealAllowance" name="meal_allowance" value="<?php echo $payrollSettings['meal_allowance']; ?>" min="0" step="1">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">/day</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="transportationAllowance">Default Transportation Allowance</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">₱</span>
                                                </div>
                                                <input type="number" class="form-control" id="transportationAllowance" name="transportation_allowance" value="<?php echo $payrollSettings['transportation_allowance']; ?>" min="0" step="1">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">/day</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save Payroll Settings
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        <i class="fas fa-undo"></i> Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Government Contributions Tab -->
                        <div class="tab-pane fade" id="govt-contributions" role="tabpanel" aria-labelledby="govt-contributions-tab">
                            <form id="govContributionsForm">
                                <!-- SSS Contributions -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0">SSS Contribution Rates</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="sssEmployeeShare">Employee Share (%)</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" id="sssEmployeeShare" name="sss_employee_share" value="<?php echo $govContributionRates['sss']['employee_share']; ?>" min="0" max="50" step="0.01">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="sssEmployerShare">Employer Share (%)</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" id="sssEmployerShare" name="sss_employer_share" value="<?php echo $govContributionRates['sss']['employer_share']; ?>" min="0" max="50" step="0.01">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="sssMinMonthlySalary">Minimum Monthly Salary</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">₱</span>
                                                        </div>
                                                        <input type="number" class="form-control" id="sssMinMonthlySalary" name="sss_min_monthly_salary" value="<?php echo $govContributionRates['sss']['minimum_monthly_salary']; ?>" min="0" step="100">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="sssMaxMonthlySalary">Maximum Monthly Salary</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">₱</span>
                                                        </div>
                                                        <input type="number" class="form-control" id="sssMaxMonthlySalary" name="sss_max_monthly_salary" value="<?php echo $govContributionRates['sss']['maximum_monthly_salary']; ?>" min="0" step="500">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="sssEcContribution">EC Contribution (Fixed Amount)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">₱</span>
                                                </div>
                                                <input type="number" class="form-control" id="sssEcContribution" name="sss_ec_contribution" value="<?php echo $govContributionRates['sss']['ec_contribution']; ?>" min="0" step="1">
                                            </div>
                                            <small class="form-text text-muted">Employee Compensation (EC) paid by employer</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- PhilHealth Contributions -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0">PhilHealth Contribution Rates</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="philhealthEmployeeShare">Employee Share (%)</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" id="philhealthEmployeeShare" name="philhealth_employee_share" value="<?php echo $govContributionRates['philhealth']['employee_share']; ?>" min="0" max="50" step="0.01">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="philhealthEmployerShare">Employer Share (%)</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" id="philhealthEmployerShare" name="philhealth_employer_share" value="<?php echo $govContributionRates['philhealth']['employer_share']; ?>" min="0" max="50" step="0.01">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="philhealthMinMonthlySalary">Minimum Monthly Salary</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">₱</span>
                                                        </div>
                                                        <input type="number" class="form-control" id="philhealthMinMonthlySalary" name="philhealth_min_monthly_salary" value="<?php echo $govContributionRates['philhealth']['minimum_monthly_salary']; ?>" min="0" step="100">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="philhealthMaxMonthlySalary">Maximum Monthly Salary</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">₱</span>
                                                        </div>
                                                        <input type="number" class="form-control" id="philhealthMaxMonthlySalary" name="philhealth_max_monthly_salary" value="<?php echo $govContributionRates['philhealth']['maximum_monthly_salary']; ?>" min="0" step="1000">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Pag-IBIG Contributions -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0">Pag-IBIG Contribution Rates</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="pagibigEmployeeShare">Employee Share (%)</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" id="pagibigEmployeeShare" name="pagibig_employee_share" value="<?php echo $govContributionRates['pagibig']['employee_share']; ?>" min="0" max="50" step="0.01">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="pagibigEmployerShare">Employer Share (%)</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control" id="pagibigEmployerShare" name="pagibig_employer_share" value="<?php echo $govContributionRates['pagibig']['employer_share']; ?>" min="0" max="50" step="0.01">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="pagibigMaxMonthlyContribution">Maximum Monthly Contribution</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">₱</span>
                                                </div>
                                                <input type="number" class="form-control" id="pagibigMaxMonthlyContribution" name="pagibig_max_monthly_contribution" value="<?php echo $govContributionRates['pagibig']['maximum_monthly_contribution']; ?>" min="0" step="10">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save Contribution Rates
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        <i class="fas fa-undo"></i> Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Tax Settings Tab -->
                        <div class="tab-pane fade" id="tax-settings" role="tabpanel" aria-labelledby="tax-settings-tab">
                            <form id="taxSettingsForm">
                                <h6 class="mb-3">Withholding Tax Settings</h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="taxTable">Tax Table</label>
                                            <select class="form-control" id="taxTable" name="tax_table">
                                                <option value="TRAIN" <?php echo ($taxSettings['tax_table'] == 'TRAIN') ? 'selected' : ''; ?>>TRAIN Law</option>
                                                <option value="LEGACY" <?php echo ($taxSettings['tax_table'] == 'LEGACY') ? 'selected' : ''; ?>>Legacy (pre-TRAIN)</option>
                                            </select>
                                            <small class="form-text text-muted">Tax table to use for withholding tax calculation</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="annualTaxFilingMonth">Annual Tax Filing Month</label>
                                            <select class="form-control" id="annualTaxFilingMonth" name="annual_tax_filing_month">
                                                <option value="January" <?php echo ($taxSettings['annual_tax_filing_month'] == 'January') ? 'selected' : ''; ?>>January</option>
                                                <option value="February" <?php echo ($taxSettings['annual_tax_filing_month'] == 'February') ? 'selected' : ''; ?>>February</option>
                                                <option value="March" <?php echo ($taxSettings['annual_tax_filing_month'] == 'March') ? 'selected' : ''; ?>>March</option>
                                                <option value="April" <?php echo ($taxSettings['annual_tax_filing_month'] == 'April') ? 'selected' : ''; ?>>April</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deduct1601c">Deduct 1601-C</label>
                                            <select class="form-control" id="deduct1601c" name="deduct_1601c">
                                                <option value="monthly" <?php echo ($taxSettings['deduct_1601c'] == 'monthly') ? 'selected' : ''; ?>>Monthly</option>
                                                <option value="quarterly" <?php echo ($taxSettings['deduct_1601c'] == 'quarterly') ? 'selected' : ''; ?>>Quarterly</option>
                                                <option value="semi-annually" <?php echo ($taxSettings['deduct_1601c'] == 'semi-annually') ? 'selected' : ''; ?>>Semi-annually</option>
                                                <option value="annually" <?php echo ($taxSettings['deduct_1601c'] == 'annually') ? 'selected' : ''; ?>>Annually</option>
                                            </select>
                                            <small class="form-text text-muted">Compensation withholding tax schedule</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="deduct1601e">Deduct 1601-E</label>
                                            <select class="form-control" id="deduct1601e" name="deduct_1601e">
                                                <option value="monthly" <?php echo ($taxSettings['deduct_1601e'] == 'monthly') ? 'selected' : ''; ?>>Monthly</option>
                                                <option value="quarterly" <?php echo ($taxSettings['deduct_1601e'] == 'quarterly') ? 'selected' : ''; ?>>Quarterly</option>
                                                <option value="semi-annually" <?php echo ($taxSettings['deduct_1601e'] == 'semi-annually') ? 'selected' : ''; ?>>Semi-annually</option>
                                                <option value="annually" <?php echo ($taxSettings['deduct_1601e'] == 'annually') ? 'selected' : ''; ?>>Annually</option>
                                            </select>
                                            <small class="form-text text-muted">Expanded withholding tax schedule</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <h6 class="mt-4 mb-3">Taxable Allowances</h6>
                                
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="taxableTransportation" name="taxable_allowances[transportation]" <?php echo ($taxSettings['taxable_allowances']['transportation']) ? 'checked' : ''; ?>>
                                                <label class="custom-control-label" for="taxableTransportation">Transportation</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="taxableMeal" name="taxable_allowances[meal]" <?php echo ($taxSettings['taxable_allowances']['meal']) ? 'checked' : ''; ?>>
                                                <label class="custom-control-label" for="taxableMeal">Meal</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="taxableHousing" name="taxable_allowances[housing]" <?php echo ($taxSettings['taxable_allowances']['housing']) ? 'checked' : ''; ?>>
                                                <label class="custom-control-label" for="taxableHousing">Housing</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="taxableCommunication" name="taxable_allowances[communication]" <?php echo ($taxSettings['taxable_allowances']['communication']) ? 'checked' : ''; ?>>
                                                <label class="custom-control-label" for="taxableCommunication">Communication</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <h6 class="mt-4 mb-3">VAT Settings</h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-switch">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="vatRate">VAT Rate (%)</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="vatRate" name="vat_rate" value="<?php echo $taxSettings['vat_rate']; ?>" min="0" max="100" step="0.01">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save Tax Settings
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        <i class="fas fa-undo"></i> Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- System Config Tab -->
                        <div class="tab-pane fade" id="system-config" role="tabpanel" aria-labelledby="system-config-tab">
                            <form id="systemConfigForm">
                                <h6 class="mb-3">Employee ID Configuration</h6>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="idPrefixLength">ID Prefix Length</label>
                                            <input type="number" class="form-control" id="idPrefixLength" name="id_prefix_length" value="<?php echo $systemConfig['id_prefix_length']; ?>" min="1" max="5">
                                            <small class="form-text text-muted">Number of digits for site prefix</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="idNumberLength">ID Number Length</label>
                                            <input type="number" class="form-control" id="idNumberLength" name="id_number_length" value="<?php echo $systemConfig['id_number_length']; ?>" min="3" max="10">
                                            <small class="form-text text-muted">Number of digits for employee number</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="employeeIdFormat">Employee ID Format</label>
                                            <input type="text" class="form-control" id="employeeIdFormat" name="employee_id_format" value="<?php echo $systemConfig['employee_id_format']; ?>">
                                            <small class="form-text text-muted">Use {site_prefix} and {employee_number} as placeholders</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <h6 class="mt-4 mb-3">Security Settings</h6>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="passwordComplexity">Password Complexity</label>
                                            <select class="form-control" id="passwordComplexity" name="password_complexity">
                                                <option value="low" <?php echo ($systemConfig['password_complexity'] == 'low') ? 'selected' : ''; ?>>Low (min 6 chars)</option>
                                                <option value="medium" <?php echo ($systemConfig['password_complexity'] == 'medium') ? 'selected' : ''; ?>>Medium (min 8 chars, mixed case)</option>
                                                <option value="high" <?php echo ($systemConfig['password_complexity'] == 'high') ? 'selected' : ''; ?>>High (min 10 chars, mixed case, numbers, symbols)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="passwordExpiryDays">Password Expiry (Days)</label>
                                            <input type="number" class="form-control" id="passwordExpiryDays" name="password_expiry_days" value="<?php echo $systemConfig['password_expiry_days']; ?>" min="0" max="365">
                                            <small class="form-text text-muted">0 = Never expires</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="sessionTimeoutMinutes">Session Timeout (Minutes)</label>
                                            <input type="number" class="form-control" id="sessionTimeoutMinutes" name="session_timeout_minutes" value="<?php echo $systemConfig['session_timeout_minutes']; ?>" min="5" max="240">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="maxLoginAttempts">Max Login Attempts</label>
                                            <input type="number" class="form-control" id="maxLoginAttempts" name="max_login_attempts" value="<?php echo $systemConfig['max_login_attempts']; ?>" min="1" max="10">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="lockoutDurationMinutes">Lockout Duration (Minutes)</label>
                                            <input type="number" class="form-control" id="lockoutDurationMinutes" name="lockout_duration_minutes" value="<?php echo $systemConfig['lockout_duration_minutes']; ?>" min="1" max="1440">
                                        </div>
                                    </div>
                                </div>
                                
                                <h6 class="mt-4 mb-3">System Logs</h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="logRetentionDays">Log Retention (Days)</label>
                                            <input type="number" class="form-control" id="logRetentionDays" name="log_retention_days" value="<?php echo $systemConfig['log_retention_days']; ?>" min="1" max="365">
                                            <small class="form-text text-muted">How long to keep system logs</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-switch mt-4">
                                                <input type="checkbox" class="custom-control-input" id="enableAuditTrail" name="enable_audit_trail" <?php echo ($systemConfig['enable_audit_trail']) ? 'checked' : ''; ?>>
                                                <label class="custom-control-label" for="enableAuditTrail">Enable Audit Trail</label>
                                            </div>
                                            <small class="form-text text-muted">Track all changes made to system data</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save System Config
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        <i class="fas fa-undo"></i> Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tab functionality
        const tabLinks = document.querySelectorAll('.nav-link');
        const tabPanes = document.querySelectorAll('.tab-pane');
        
        tabLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all tabs
                tabLinks.forEach(l => l.classList.remove('active'));
                tabPanes.forEach(p => p.classList.remove('show', 'active'));
                
                // Add active class to current tab
                this.classList.add('active');
                const target = this.getAttribute('href').substring(1);
                document.getElementById(target).classList.add('show', 'active');
            });
        });
        
        // Payroll cycle change
        const payrollCycle = document.getElementById('payrollCycle');
        const semiMonthlySettings = document.getElementById('semiMonthlySettings');
        
        if(payrollCycle && semiMonthlySettings) {
            payrollCycle.addEventListener('change', function() {
                if(this.value === 'semi-monthly') {
                    semiMonthlySettings.style.display = 'flex';
                } else {
                    semiMonthlySettings.style.display = 'none';
                }
            });
        }
        
        // Form submission handling
        const forms = [
            'companyInfoForm',
            'payrollSettingsForm',
            'govContributionsForm',
            'taxSettingsForm',
            'systemConfigForm'
        ];
        
        forms.forEach(formId => {
            const form = document.getElementById(formId);
            if(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    // In a real application, this would submit the form via AJAX
                    alert(`${formId} would be saved in a real application`);
                });
            }
        });
        
        // File input label
        const companyLogo = document.getElementById('companyLogo');
        if(companyLogo) {
            companyLogo.addEventListener('change', function() {
                const fileName = this.files[0]?.name || 'Choose file';
                this.nextElementSibling.textContent = fileName;
            });
        }
    });
</script>

<?php
// Include footer
include_once(dirname(__DIR__, 3) . '/includes/footer.php');
?>