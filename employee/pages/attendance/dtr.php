<?php
/**
 * Daily Time Record (DTR)
 *
 * This file displays the employee's detailed daily time record for a selected month,
 * showing daily time in/out, regular hours, overtime, and leave status.
 * 
 * @package HRIS
 * @subpackage Employee/Attendance
 */

// Initialize the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and is an employee
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'employee') {
    // Redirect to login page
    header("Location: ../../login.php");
    exit;
}

// Set page title and active menu for header
$pageTitle = "Daily Time Record";
$currentPage = "attendance";

// Include required files using relative paths
require_once "includes/config.php";
require_once "includes/functions.php";
require_once "models/Employee.php";
require_once "models/Attendance.php";
require_once "helpers/date-helper.php";

// Initialize models
$employeeModel = new Employee();
$attendanceModel = new Attendance();

// Get employee ID from session
$employeeId = $_SESSION['user_id'];

// Get current month and year if not provided
$month = isset($_GET['month']) ? intval($_GET['month']) : date('m');
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

// Validate month and year
if ($month < 1 || $month > 12) {
    $month = date('m');
}
if ($year < 2000 || $year > date('Y') + 1) {
    $year = date('Y');
}

// Get employee details
$employee = $employeeModel->getEmployeeById($employeeId);
if (!$employee) {
    $errorMessage = "Employee record not found. Please contact HR.";
}

// Get cutoff periods for the selected month
$cutoffPeriods = getCutoffPeriods($month, $year);

// Get daily time records for the month
$dailyRecords = $attendanceModel->getMonthlyAttendanceDetailed($employeeId, $month, $year);

// Get previous and next month/year for navigation
$prevMonth = $month == 1 ? 12 : $month - 1;
$prevYear = $month == 1 ? $year - 1 : $year;
$nextMonth = $month == 12 ? 1 : $month + 1;
$nextYear = $month == 12 ? $year + 1 : $year;

// Process print request
$printMode = isset($_GET['print']) && $_GET['print'] === 'true';

// Add CSS and JS files needed for this page
$pageCss = ['attendance', 'dtr'];
$pageJs = ['dtr'];

// If print mode, use simplified header
if ($printMode) {
    include "../includes/print-header.php";
} else {
    include "../includes/header.php";
}
?>

<div class="dtr-container <?php echo $printMode ? 'print-mode' : ''; ?>">
    <?php if (!$printMode): ?>
    <div class="page-header">
        <h2>Daily Time Record</h2>
        
        <!-- Month/Year Selection -->
        <div class="period-selector">
            <a href="?month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>" class="btn btn-sm btn-outline">
                <i class="fas fa-chevron-left"></i>
            </a>
            
            <div class="current-period">
                <?php echo date('F Y', mktime(0, 0, 0, $month, 1, $year)); ?>
            </div>
            
            <?php if ($nextMonth > date('m') || $nextYear > date('Y')): ?>
                <a href="#" class="btn btn-sm btn-outline disabled">
                    <i class="fas fa-chevron-right"></i>
                </a>
            <?php else: ?>
                <a href="?month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>" class="btn btn-sm btn-outline">
                    <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
        
        <div class="action-buttons">
            <a href="index.php?month=<?php echo $month; ?>&year=<?php echo $year; ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Summary
            </a>
            <a href="?month=<?php echo $month; ?>&year=<?php echo $year; ?>&print=true" class="btn btn-primary" target="_blank">
                <i class="fas fa-print"></i> Print DTR
            </a>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (isset($errorMessage)): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $errorMessage; ?>
        </div>
    <?php else: ?>
        <!-- DTR Header Information -->
        <div class="dtr-header">
            <?php if ($printMode): ?>
                <h2>Daily Time Record</h2>
                <h3><?php echo date('F Y', mktime(0, 0, 0, $month, 1, $year)); ?></h3>
            <?php endif; ?>
            
            <div class="employee-info">
                <div class="info-row">
                    <div class="info-group">
                        <div class="info-label">Employee Name:</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['middle_name'] . ' ' . $employee['last_name']); ?></div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Employee ID:</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['employee_id']); ?></div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-group">
                        <div class="info-label">Position:</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['position']); ?></div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Department:</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['department']); ?></div>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-group">
                        <div class="info-label">Site:</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['site_name']); ?></div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Period:</div>
                        <div class="info-value"><?php echo date('F 01, Y', mktime(0, 0, 0, $month, 1, $year)) . ' - ' . 
                            date('F t, Y', mktime(0, 0, 0, $month, 1, $year)); ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- DTR First Half (1st-15th) -->
        <div class="dtr-section first-half">
            <h3>First Half (<?php echo date('F 1', mktime(0, 0, 0, $month, 1, $year)); ?> - 
                <?php echo date('F 15', mktime(0, 0, 0, $month, 1, $year)); ?>)</h3>
            
            <table class="dtr-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Day</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Regular Hours</th>
                        <th>OT Hours</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Loop through first 15 days of the month
                    for ($day = 1; $day <= 15; $day++) {
                        $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
                        $dayOfWeek = date('D', strtotime($date));
                        $isWeekend = in_array($dayOfWeek, ['Sat', 'Sun']);
                        
                        // Check if this date exists in the attendance data
                        $record = isset($dailyRecords[$date]) ? $dailyRecords[$date] : null;
                        
                        $timeIn = $record ? $record['time_in'] : null;
                        $timeOut = $record ? $record['time_out'] : null;
                        $regularHours = $record ? $record['regular_hours'] : null;
                        $otHours = $record ? $record['overtime_hours'] : null;
                        $status = getStatusLabel($record);
                        $remarks = $record ? $record['remarks'] : null;
                        
                        // Determine row class based on status and weekend
                        $rowClass = '';
                        if ($isWeekend) $rowClass = 'weekend';
                        if ($record && $record['is_holiday']) $rowClass = 'holiday';
                        if ($record && $record['is_leave']) $rowClass = 'leave';
                        if ($record && $record['is_absent']) $rowClass = 'absent';
                        if ($record && $record['is_late']) $rowClass = 'late';
                        if ($record && $record['is_early_departure']) $rowClass = 'early-departure';
                    ?>
                    <tr class="<?php echo $rowClass; ?>">
                        <td><?php echo date('m/d/Y', strtotime($date)); ?></td>
                        <td><?php echo $dayOfWeek; ?></td>
                        <td><?php echo $timeIn ? formatTime($timeIn) : '-'; ?></td>
                        <td><?php echo $timeOut ? formatTime($timeOut) : '-'; ?></td>
                        <td><?php echo $regularHours !== null ? number_format($regularHours, 2) : '-'; ?></td>
                        <td><?php echo $otHours !== null ? number_format($otHours, 2) : '-'; ?></td>
                        <td><?php echo $status; ?></td>
                        <td><?php echo $remarks ? htmlspecialchars($remarks) : '-'; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <?php
                    // Calculate totals for first half
                    $totalRegularHours = 0;
                    $totalOTHours = 0;
                    $totalLates = 0;
                    $totalPresent = 0;
                    $totalAbsent = 0;
                    $totalLeaves = 0;
                    
                    for ($day = 1; $day <= 15; $day++) {
                        $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
                        if (isset($dailyRecords[$date])) {
                            $record = $dailyRecords[$date];
                            
                            if ($record['regular_hours'] !== null) {
                                $totalRegularHours += $record['regular_hours'];
                            }
                            
                            if ($record['overtime_hours'] !== null) {
                                $totalOTHours += $record['overtime_hours'];
                            }
                            
                            if ($record['is_late']) {
                                $totalLates++;
                            }
                            
                            if ($record['is_present']) {
                                $totalPresent++;
                            }
                            
                            if ($record['is_absent']) {
                                $totalAbsent++;
                            }
                            
                            if ($record['is_leave']) {
                                $totalLeaves++;
                            }
                        }
                    }
                    ?>
                    <tr class="totals">
                        <td colspan="4" class="text-right"><strong>First Half Totals:</strong></td>
                        <td><?php echo number_format($totalRegularHours, 2); ?></td>
                        <td><?php echo number_format($totalOTHours, 2); ?></td>
                        <td colspan="2">
                            Present: <?php echo $totalPresent; ?> |
                            Absent: <?php echo $totalAbsent; ?> |
                            Leave: <?php echo $totalLeaves; ?> |
                            Late: <?php echo $totalLates; ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- DTR Second Half (16th-end of month) -->
        <div class="dtr-section second-half">
            <h3>Second Half (<?php echo date('F 16', mktime(0, 0, 0, $month, 1, $year)); ?> - 
                <?php echo date('F t', mktime(0, 0, 0, $month, 1, $year)); ?>)</h3>
            
            <table class="dtr-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Day</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Regular Hours</th>
                        <th>OT Hours</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Get last day of month
                    $lastDay = date('t', mktime(0, 0, 0, $month, 1, $year));
                    
                    // Loop through remaining days of the month
                    for ($day = 16; $day <= $lastDay; $day++) {
                        $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
                        $dayOfWeek = date('D', strtotime($date));
                        $isWeekend = in_array($dayOfWeek, ['Sat', 'Sun']);
                        
                        // Check if this date exists in the attendance data
                        $record = isset($dailyRecords[$date]) ? $dailyRecords[$date] : null;
                        
                        $timeIn = $record ? $record['time_in'] : null;
                        $timeOut = $record ? $record['time_out'] : null;
                        $regularHours = $record ? $record['regular_hours'] : null;
                        $otHours = $record ? $record['overtime_hours'] : null;
                        $status = getStatusLabel($record);
                        $remarks = $record ? $record['remarks'] : null;
                        
                        // Determine row class based on status and weekend
                        $rowClass = '';
                        if ($isWeekend) $rowClass = 'weekend';
                        if ($record && $record['is_holiday']) $rowClass = 'holiday';
                        if ($record && $record['is_leave']) $rowClass = 'leave';
                        if ($record && $record['is_absent']) $rowClass = 'absent';
                        if ($record && $record['is_late']) $rowClass = 'late';
                        if ($record && $record['is_early_departure']) $rowClass = 'early-departure';
                        
                        // Don't show future dates
                        if (strtotime($date) <= time()) {
                    ?>
                    <tr class="<?php echo $rowClass; ?>">
                        <td><?php echo date('m/d/Y', strtotime($date)); ?></td>
                        <td><?php echo $dayOfWeek; ?></td>
                        <td><?php echo $timeIn ? formatTime($timeIn) : '-'; ?></td>
                        <td><?php echo $timeOut ? formatTime($timeOut) : '-'; ?></td>
                        <td><?php echo $regularHours !== null ? number_format($regularHours, 2) : '-'; ?></td>
                        <td><?php echo $otHours !== null ? number_format($otHours, 2) : '-'; ?></td>
                        <td><?php echo $status; ?></td>
                        <td><?php echo $remarks ? htmlspecialchars($remarks) : '-'; ?></td>
                    </tr>
                    <?php 
                        }
                    } 
                    ?>
                </tbody>
                <tfoot>
                    <?php
                    // Calculate totals for second half
                    $totalRegularHours = 0;
                    $totalOTHours = 0;
                    $totalLates = 0;
                    $totalPresent = 0;
                    $totalAbsent = 0;
                    $totalLeaves = 0;
                    
                    for ($day = 16; $day <= $lastDay; $day++) {
                        $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
                        if (isset($dailyRecords[$date])) {
                            $record = $dailyRecords[$date];
                            
                            if ($record['regular_hours'] !== null) {
                                $totalRegularHours += $record['regular_hours'];
                            }
                            
                            if ($record['overtime_hours'] !== null) {
                                $totalOTHours += $record['overtime_hours'];
                            }
                            
                            if ($record['is_late']) {
                                $totalLates++;
                            }
                            
                            if ($record['is_present']) {
                                $totalPresent++;
                            }
                            
                            if ($record['is_absent']) {
                                $totalAbsent++;
                            }
                            
                            if ($record['is_leave']) {
                                $totalLeaves++;
                            }
                        }
                    }
                    ?>
                    <tr class="totals">
                        <td colspan="4" class="text-right"><strong>Second Half Totals:</strong></td>
                        <td><?php echo number_format($totalRegularHours, 2); ?></td>
                        <td><?php echo number_format($totalOTHours, 2); ?></td>
                        <td colspan="2">
                            Present: <?php echo $totalPresent; ?> |
                            Absent: <?php echo $totalAbsent; ?> |
                            Leave: <?php echo $totalLeaves; ?> |
                            Late: <?php echo $totalLates; ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- DTR Summary -->
        <div class="dtr-summary">
            <h3>Monthly Summary</h3>
            
            <?php
            // Calculate monthly totals
            $totalRegularHours = 0;
            $totalOTHours = 0;
            $totalLates = 0;
            $totalEarlyDepartures = 0;
            $totalPresent = 0;
            $totalAbsent = 0;
            $totalLeaves = 0;
            $totalHolidays = 0;
            
            foreach ($dailyRecords as $record) {
                if ($record['regular_hours'] !== null) {
                    $totalRegularHours += $record['regular_hours'];
                }
                
                if ($record['overtime_hours'] !== null) {
                    $totalOTHours += $record['overtime_hours'];
                }
                
                if ($record['is_late']) {
                    $totalLates++;
                }
                
                if ($record['is_early_departure']) {
                    $totalEarlyDepartures++;
                }
                
                if ($record['is_present']) {
                    $totalPresent++;
                }
                
                if ($record['is_absent']) {
                    $totalAbsent++;
                }
                
                if ($record['is_leave']) {
                    $totalLeaves++;
                }
                
                if ($record['is_holiday']) {
                    $totalHolidays++;
                }
            }
            ?>
            
            <div class="summary-stats">
                <div class="summary-group">
                    <div class="summary-item">
                        <div class="summary-label">Total Work Days:</div>
                        <div class="summary-value"><?php echo $totalPresent + $totalLeaves; ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Total Regular Hours:</div>
                        <div class="summary-value"><?php echo number_format($totalRegularHours, 2); ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Total Overtime Hours:</div>
                        <div class="summary-value"><?php echo number_format($totalOTHours, 2); ?></div>
                    </div>
                </div>
                
                <div class="summary-group">
                    <div class="summary-item">
                        <div class="summary-label">Present Days:</div>
                        <div class="summary-value"><?php echo $totalPresent; ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Absent Days:</div>
                        <div class="summary-value"><?php echo $totalAbsent; ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Leave Days:</div>
                        <div class="summary-value"><?php echo $totalLeaves; ?></div>
                    </div>
                </div>
                
                <div class="summary-group">
                    <div class="summary-item">
                        <div class="summary-label">Late Instances:</div>
                        <div class="summary-value"><?php echo $totalLates; ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Early Departures:</div>
                        <div class="summary-value"><?php echo $totalEarlyDepartures; ?></div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Holidays:</div>
                        <div class="summary-value"><?php echo $totalHolidays; ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($printMode): ?>
        <!-- Signature Section for Printed DTR -->
        <div class="signature-section">
            <div class="signature-row">
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-name">Employee Signature</div>
                </div>
                
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-name">Line Manager Signature</div>
                </div>
                
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-name">HR Verification</div>
                </div>
            </div>
            
            <div class="print-timestamp">
                Printed on: <?php echo date('F d, Y h:i A'); ?>
            </div>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php if (!$printMode): ?>
<script>
    // Add print functionality
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('.btn-print').addEventListener('click', function() {
            window.print();
        });
    });
</script>
<?php endif; ?>

<?php
/**
 * Helper function to get status label from record
 *
 * @param array|null $record Attendance record
 * @return string Status label
 */
function getStatusLabel($record) {
    if (!$record) {
        return '-';
    }
    
    if ($record['is_holiday']) {
        return 'Holiday';
    } elseif ($record['is_leave']) {
        return 'Leave';
    } elseif ($record['is_absent']) {
        return 'Absent';
    } elseif ($record['is_present']) {
        if ($record['is_late'] && $record['is_early_departure']) {
            return 'Late & Early Out';
        } elseif ($record['is_late']) {
            return 'Late';
        } elseif ($record['is_early_departure']) {
            return 'Early Out';
        } else {
            return 'Present';
        }
    }
    
    return '-';
}

/**
 * Helper function to format time
 *
 * @param string $time Time in H:i:s format
 * @return string Formatted time in h:i A format
 */
function formatTime($time) {
    return date('h:i A', strtotime($time));
}

/**
 * Helper function to get cutoff periods for a month
 *
 * @param int $month Month (1-12)
 * @param int $year Year (e.g., 2023)
 * @return array Array with cutoff periods
 */
function getCutoffPeriods($month, $year) {
    $periods = [];
    
    // First cutoff: 11th to 25th of current month
    $periods[] = [
        'start' => sprintf('%04d-%02d-11', $year, $month),
        'end' => sprintf('%04d-%02d-25', $year, $month),
        'label' => 'First Cutoff (11-25)'
    ];
    
    // Second cutoff: 26th to 10th of next month
    $nextMonth = $month == 12 ? 1 : $month + 1;
    $nextYear = $month == 12 ? $year + 1 : $year;
    
    $periods[] = [
        'start' => sprintf('%04d-%02d-26', $year, $month),
        'end' => sprintf('%04d-%02d-10', $nextYear, $nextMonth),
        'label' => 'Second Cutoff (26-10)'
    ];
    
    return $periods;
}

// Include footer
if (!$printMode) {
    include "../includes/footer.php";
} else {
    include "../includes/print-footer.php";
}
?>