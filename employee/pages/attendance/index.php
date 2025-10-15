<?php
/**
 * Attendance Summary
 *
 * This file displays the employee's attendance summary for a selected month,
 * showing present days, absences, tardiness, and other attendance metrics.
 * 
 * @package HRIS
 * @subpackage Employee/Attendance
 */

require_once __DIR__ . '/../../../shared/init.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'employee') {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

// Set page title and active menu for header
$pageTitle = "Attendance Summary";
$currentPage = "attendance";

// Include required files using shared helpers; use sample data fallback
require_once __DIR__ . '/../../../shared/helpers/date-helper.php';

// Sample-data fallback (no DB) using shared/load_sample_data
$attendanceModel = new class {
    public function getMonthlyAttendance($employeeId, $month, $year) {
        return load_sample_data('attendance');
    }
    public function getMonthlyAttendanceSummary($employeeId, $month, $year) {
        return [
            'present_days' => 0,
            'absent_days' => 0,
            'leave_days' => 0,
            'late_count' => 0,
            'early_departure_count' => 0,
            'overtime_hours' => 0,
        ];
    }
};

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

// Get attendance data for the month
$attendanceData = $attendanceModel->getMonthlyAttendance($employeeId, $month, $year);

// Get attendance summary metrics
$attendanceSummary = $attendanceModel->getMonthlyAttendanceSummary($employeeId, $month, $year);

// Get previous and next month/year for navigation
$prevMonth = $month == 1 ? 12 : $month - 1;
$prevYear = $month == 1 ? $year - 1 : $year;
$nextMonth = $month == 12 ? 1 : $month + 1;
$nextYear = $month == 12 ? $year + 1 : $year;

// Add CSS and JS files needed for this page
$pageCss = ['attendance'];
$pageJs = ['attendance'];

// Include header
include "../includes/header.php";
?>

<div class="attendance-summary-container">
    <div class="page-header">
        <h2>Attendance Summary</h2>
        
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
            <a href="dtr.php?month=<?php echo $month; ?>&year=<?php echo $year; ?>" class="btn btn-primary">
                <i class="fas fa-file-alt"></i> View DTR
            </a>
            <a href="corrections.php" class="btn btn-secondary">
                <i class="fas fa-edit"></i> File Time Correction
            </a>
            <a href="overtime.php" class="btn btn-secondary">
                <i class="fas fa-clock"></i> File Overtime
            </a>
        </div>
    </div>
    
    <!-- Attendance Summary Statistics -->
    <div class="attendance-stats">
        <div class="stat-card present-days">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value"><?php echo $attendanceSummary['present_days']; ?></div>
                <div class="stat-label">Present Days</div>
            </div>
        </div>
        
        <div class="stat-card absent-days">
            <div class="stat-icon">
                <i class="fas fa-calendar-times"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value"><?php echo $attendanceSummary['absent_days']; ?></div>
                <div class="stat-label">Absent Days</div>
            </div>
        </div>
        
        <div class="stat-card leave-days">
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value"><?php echo $attendanceSummary['leave_days']; ?></div>
                <div class="stat-label">Leave Days</div>
            </div>
        </div>
        
        <div class="stat-card late-count">
            <div class="stat-icon">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value"><?php echo $attendanceSummary['late_count']; ?></div>
                <div class="stat-label">Times Late</div>
            </div>
        </div>
        
        <div class="stat-card early-departure">
            <div class="stat-icon">
                <i class="fas fa-sign-out-alt"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value"><?php echo $attendanceSummary['early_departure_count']; ?></div>
                <div class="stat-label">Early Departures</div>
            </div>
        </div>
        
        <div class="stat-card overtime-hours">
            <div class="stat-icon">
                <i class="fas fa-business-time"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value"><?php echo number_format($attendanceSummary['overtime_hours'], 2); ?></div>
                <div class="stat-label">Overtime Hours</div>
            </div>
        </div>
    </div>
    
    <!-- Monthly Calendar View -->
    <div class="attendance-calendar">
        <h3>Monthly Attendance</h3>
        
        <div class="calendar">
            <div class="calendar-header">
                <div class="weekday">Sun</div>
                <div class="weekday">Mon</div>
                <div class="weekday">Tue</div>
                <div class="weekday">Wed</div>
                <div class="weekday">Thu</div>
                <div class="weekday">Fri</div>
                <div class="weekday">Sat</div>
            </div>
            
            <div class="calendar-body">
                <?php
                // Get the first day of the month
                $firstDay = new DateTime("$year-$month-01");
                $lastDay = new DateTime("$year-$month-" . $firstDay->format('t'));
                
                // Get the day of the week for the first day (0 = Sunday, 6 = Saturday)
                $firstDayOfWeek = $firstDay->format('w');
                
                // Output days from previous month as placeholders
                for ($i = 0; $i < $firstDayOfWeek; $i++) {
                    echo '<div class="calendar-day placeholder"></div>';
                }
                
                // Current day for highlighting
                $currentDate = date('Y-m-d');
                
                // Output days of the current month
                for ($day = 1; $day <= $firstDay->format('t'); $day++) {
                    $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
                    $dayClass = 'calendar-day';
                    $statusClass = '';
                    $statusLabel = '';
                    $timeInOut = '';
                    
                    // Check if this date exists in the attendance data
                    if (isset($attendanceData[$date])) {
                        $attendance = $attendanceData[$date];
                        
                        // Determine day status and class
                        if ($attendance['is_holiday']) {
                            $statusClass = 'holiday';
                            $statusLabel = 'Holiday';
                        } elseif ($attendance['is_leave']) {
                            $statusClass = 'leave';
                            $statusLabel = 'Leave';
                        } elseif ($attendance['is_absent']) {
                            $statusClass = 'absent';
                            $statusLabel = 'Absent';
                        } elseif ($attendance['is_present']) {
                            $statusClass = 'present';
                            
                            // Check for late or early departure
                            if ($attendance['is_late']) {
                                $statusClass .= ' late';
                                $statusLabel = 'Late';
                            } elseif ($attendance['is_early_departure']) {
                                $statusClass .= ' early-departure';
                                $statusLabel = 'Early Out';
                            } else {
                                $statusLabel = 'Present';
                            }
                            
                            // Add time in/out info
                            if ($attendance['time_in'] && $attendance['time_out']) {
                                $timeInOut = formatTime($attendance['time_in']) . ' - ' . formatTime($attendance['time_out']);
                            }
                        }
                    }
                    
                    // Add current day class if this is today
                    if ($date === $currentDate) {
                        $dayClass .= ' current-day';
                    }
                    
                    // Add status class
                    if ($statusClass) {
                        $dayClass .= ' ' . $statusClass;
                    }
                    
                    // Output the day cell
                    echo '<div class="' . $dayClass . '">';
                    echo '<div class="day-number">' . $day . '</div>';
                    
                    if ($statusLabel) {
                        echo '<div class="day-status">' . $statusLabel . '</div>';
                    }
                    
                    if ($timeInOut) {
                        echo '<div class="day-time">' . $timeInOut . '</div>';
                    }
                    
                    echo '</div>';
                }
                
                // Fill remaining cells with placeholder days from next month
                $remainingDays = 7 - (($firstDayOfWeek + $firstDay->format('t')) % 7);
                if ($remainingDays < 7) {
                    for ($i = 0; $i < $remainingDays; $i++) {
                        echo '<div class="calendar-day placeholder"></div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
    
    <!-- Legend for calendar -->
    <div class="calendar-legend">
        <div class="legend-item">
            <span class="legend-color present"></span>
            <span class="legend-label">Present</span>
        </div>
        <div class="legend-item">
            <span class="legend-color absent"></span>
            <span class="legend-label">Absent</span>
        </div>
        <div class="legend-item">
            <span class="legend-color leave"></span>
            <span class="legend-label">Leave</span>
        </div>
        <div class="legend-item">
            <span class="legend-color holiday"></span>
            <span class="legend-label">Holiday</span>
        </div>
        <div class="legend-item">
            <span class="legend-color late"></span>
            <span class="legend-label">Late</span>
        </div>
        <div class="legend-item">
            <span class="legend-color early-departure"></span>
            <span class="legend-label">Early Departure</span>
        </div>
    </div>
    
    <!-- Attendance Trend Chart -->
    <div class="attendance-trend">
        <h3>Attendance Trend</h3>
        <div class="chart-container">
            <canvas id="attendanceChart"></canvas>
        </div>
    </div>
</div>

<script>
    // Initialize attendance chart when document is loaded
    document.addEventListener('DOMContentLoaded', function() {
        var ctx = document.getElementById('attendanceChart').getContext('2d');
        
        // Convert PHP data to JavaScript
        var attendanceData = <?php echo json_encode($attendanceData); ?>;
        var daysInMonth = <?php echo $firstDay->format('t'); ?>;
        
        // Prepare data for chart
        var labels = [];
        var presentData = [];
        var lateData = [];
        var earlyDepartureData = [];
        var workHoursData = [];
        
        for (var i = 1; i <= daysInMonth; i++) {
            var dateStr = '<?php echo sprintf('%04d-%02d-', $year, $month); ?>' + (i < 10 ? '0' + i : i);
            labels.push(i);
            
            if (attendanceData[dateStr] && attendanceData[dateStr].is_present) {
                presentData.push(1);
                lateData.push(attendanceData[dateStr].is_late ? 1 : 0);
                earlyDepartureData.push(attendanceData[dateStr].is_early_departure ? 1 : 0);
                
                // Calculate work hours if both time in and out exist
                if (attendanceData[dateStr].time_in && attendanceData[dateStr].time_out) {
                    var timeIn = new Date('2000-01-01 ' + attendanceData[dateStr].time_in);
                    var timeOut = new Date('2000-01-01 ' + attendanceData[dateStr].time_out);
                    
                    // Handle case where time out is on the next day
                    if (timeOut < timeIn) {
                        timeOut.setDate(timeOut.getDate() + 1);
                    }
                    
                    var diffHours = (timeOut - timeIn) / (1000 * 60 * 60);
                    workHoursData.push(diffHours);
                } else {
                    workHoursData.push(0);
                }
            } else {
                presentData.push(0);
                lateData.push(0);
                earlyDepartureData.push(0);
                workHoursData.push(0);
            }
        }
        
        // Create chart
        var chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Work Hours',
                    data: workHoursData,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    type: 'line',
                    yAxisID: 'y1'
                }, {
                    label: 'Present',
                    data: presentData,
                    backgroundColor: 'rgba(75, 192, 192, 0.5)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    yAxisID: 'y'
                }, {
                    label: 'Late',
                    data: lateData,
                    backgroundColor: 'rgba(255, 159, 64, 0.5)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 1,
                    yAxisID: 'y'
                }, {
                    label: 'Early Departure',
                    data: earlyDepartureData,
                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1,
                    yAxisID: 'y'
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 1,
                        title: {
                            display: true,
                            text: 'Status'
                        }
                    },
                    y1: {
                        position: 'right',
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Hours'
                        }
                    }
                },
                responsive: true,
                maintainAspectRatio: false
            }
        });
    });
</script>

<?php
/**
 * Helper function to format time
 *
 * @param string $time Time in H:i:s format
 * @return string Formatted time in h:i A format
 */
function formatTime($time) {
    return date('h:i A', strtotime($time));
}

// Include footer
include "../includes/footer.php";
?>