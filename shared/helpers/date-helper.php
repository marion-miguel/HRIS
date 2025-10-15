<?php
/**
 * Date Helper Functions
 * 
 * This file contains date manipulation and calculation functions used
 * throughout the HRIS system.
 * 
 * @package HRIS
 * @subpackage Helpers
 * @version 1.0.0
 */

// Prevent direct script access
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

/**
 * Format a date into a readable format
 *
 * @param string $date The date to format (Y-m-d format)
 * @param string $format The desired output format (default: F j, Y)
 * @return string The formatted date
 */
function format_date($date, $format = 'F j, Y') {
    if (empty($date)) {
        return '';
    }
    
    $datetime = new DateTime($date);
    return $datetime->format($format);
}

/**
 * Format a datetime into a readable format
 *
 * @param string $datetime The datetime to format (Y-m-d H:i:s format)
 * @param string $format The desired output format (default: F j, Y g:i A)
 * @return string The formatted datetime
 */
function format_datetime($datetime, $format = 'F j, Y g:i A') {
    if (empty($datetime)) {
        return '';
    }
    
    $dt = new DateTime($datetime);
    return $dt->format($format);
}

/**
 * Get the current date in Y-m-d format
 *
 * @return string The current date
 */
function current_date() {
    return date('Y-m-d');
}

/**
 * Get the current datetime in Y-m-d H:i:s format
 *
 * @return string The current datetime
 */
function current_datetime() {
    return date('Y-m-d H:i:s');
}

/**
 * Calculate the number of days between two dates
 *
 * @param string $start_date The start date (Y-m-d format)
 * @param string $end_date The end date (Y-m-d format)
 * @return int The number of days between the dates
 */
function days_between($start_date, $end_date) {
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $interval = $start->diff($end);
    
    return $interval->days;
}

/**
 * Calculate the number of working days between two dates
 * (excluding weekends and holidays)
 *
 * @param string $start_date The start date (Y-m-d format)
 * @param string $end_date The end date (Y-m-d format)
 * @param array $holidays Array of holiday dates (Y-m-d format)
 * @return int The number of working days between the dates
 */
function working_days_between($start_date, $end_date, $holidays = []) {
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $end->modify('+1 day'); // Include the end date
    
    $interval = new DateInterval('P1D'); // 1-day interval
    $period = new DatePeriod($start, $interval, $end);
    
    $working_days = 0;
    
    foreach ($period as $day) {
        $day_of_week = $day->format('N'); // 1 (Mon) to 7 (Sun)
        $date = $day->format('Y-m-d');
        
        // Skip weekends (6=Saturday, 7=Sunday) and holidays
        if ($day_of_week < 6 && !in_array($date, $holidays)) {
            $working_days++;
        }
    }
    
    return $working_days;
}

/**
 * Add days to a date
 *
 * @param string $date The starting date (Y-m-d format)
 * @param int $days The number of days to add
 * @return string The resulting date (Y-m-d format)
 */
function add_days($date, $days) {
    $result = new DateTime($date);
    $result->modify("+$days days");
    
    return $result->format('Y-m-d');
}

/**
 * Subtract days from a date
 *
 * @param string $date The starting date (Y-m-d format)
 * @param int $days The number of days to subtract
 * @return string The resulting date (Y-m-d format)
 */
function subtract_days($date, $days) {
    $result = new DateTime($date);
    $result->modify("-$days days");
    
    return $result->format('Y-m-d');
}

/**
 * Add months to a date
 *
 * @param string $date The starting date (Y-m-d format)
 * @param int $months The number of months to add
 * @return string The resulting date (Y-m-d format)
 */
function add_months($date, $months) {
    $result = new DateTime($date);
    $result->modify("+$months months");
    
    return $result->format('Y-m-d');
}

/**
 * Subtract months from a date
 *
 * @param string $date The starting date (Y-m-d format)
 * @param int $months The number of months to subtract
 * @return string The resulting date (Y-m-d format)
 */
function subtract_months($date, $months) {
    $result = new DateTime($date);
    $result->modify("-$months months");
    
    return $result->format('Y-m-d');
}

/**
 * Get the month name from a date
 *
 * @param string $date The date (Y-m-d format)
 * @param bool $short Whether to return the short month name (default: false)
 * @return string The month name
 */
function get_month_name($date, $short = false) {
    $datetime = new DateTime($date);
    return $datetime->format($short ? 'M' : 'F');
}

/**
 * Get the day name from a date
 *
 * @param string $date The date (Y-m-d format)
 * @param bool $short Whether to return the short day name (default: false)
 * @return string The day name
 */
function get_day_name($date, $short = false) {
    $datetime = new DateTime($date);
    return $datetime->format($short ? 'D' : 'l');
}

/**
 * Check if a date is a weekend (Saturday or Sunday)
 *
 * @param string $date The date to check (Y-m-d format)
 * @return bool True if the date is a weekend, false otherwise
 */
function is_weekend($date) {
    $datetime = new DateTime($date);
    $day_of_week = $datetime->format('N');
    
    return $day_of_week >= 6; // 6=Saturday, 7=Sunday
}

/**
 * Check if a date is a holiday
 *
 * @param string $date The date to check (Y-m-d format)
 * @param array $holidays Array of holiday dates (Y-m-d format)
 * @return bool True if the date is a holiday, false otherwise
 */
function is_holiday($date, $holidays = []) {
    return in_array($date, $holidays);
}

/**
 * Get the start and end dates of a month
 *
 * @param int $month The month (1-12)
 * @param int $year The year (YYYY)
 * @return array Array with start_date and end_date keys
 */
function get_month_date_range($month, $year) {
    $start_date = new DateTime("$year-$month-01");
    $end_date = clone $start_date;
    $end_date->modify('last day of this month');
    
    return [
        'start_date' => $start_date->format('Y-m-d'),
        'end_date' => $end_date->format('Y-m-d')
    ];
}

/**
 * Get the start and end dates of a year
 *
 * @param int $year The year (YYYY)
 * @return array Array with start_date and end_date keys
 */
function get_year_date_range($year) {
    return [
        'start_date' => "$year-01-01",
        'end_date' => "$year-12-31"
    ];
}

/**
 * Get the age from a birthdate
 *
 * @param string $birthdate The birthdate (Y-m-d format)
 * @return int The age in years
 */
function calculate_age($birthdate) {
    $birth_date = new DateTime($birthdate);
    $today = new DateTime('today');
    $age = $birth_date->diff($today)->y;
    
    return $age;
}

/**
 * Get the payroll cut-off period dates
 *
 * @param int $month The month (1-12)
 * @param int $year The year (YYYY)
 * @param int $period The period (1 or 2)
 * @return array Array with start_date and end_date keys
 */
function get_payroll_cutoff_dates($month, $year, $period) {
    if ($period == 1) {
        // First cut-off: 11th to 25th
        $start_day = FIRST_CUTOFF_START;
        $end_day = FIRST_CUTOFF_END;
        
        $start_date = new DateTime("$year-$month-$start_day");
        $end_date = new DateTime("$year-$month-$end_day");
    } else {
        // Second cut-off: 26th to 10th of the next month
        $start_day = SECOND_CUTOFF_START;
        $end_day = SECOND_CUTOFF_END;
        
        $start_date = new DateTime("$year-$month-$start_day");
        
        // Calculate end date (10th of next month)
        $end_month = ($month == 12) ? 1 : $month + 1;
        $end_year = ($month == 12) ? $year + 1 : $year;
        $end_date = new DateTime("$end_year-$end_month-$end_day");
    }
    
    return [
        'start_date' => $start_date->format('Y-m-d'),
        'end_date' => $end_date->format('Y-m-d')
    ];
}

/**
 * Get the payroll payout date
 *
 * @param int $month The month (1-12)
 * @param int $year The year (YYYY)
 * @param int $period The period (1 or 2)
 * @return string The payout date (Y-m-d format)
 */
function get_payroll_payout_date($month, $year, $period) {
    if ($period == 1) {
        // First payout: 15th
        $payout_day = FIRST_PAYOUT_DAY;
        $payout_date = new DateTime("$year-$month-$payout_day");
    } else {
        // Second payout: 30th/28th/31st (last day of the month)
        $payout_date = new DateTime("$year-$month-" . SECOND_PAYOUT_DAY);
        
        // If the day is greater than the number of days in the month,
        // set it to the last day of the month
        $last_day = (int)date('t', strtotime("$year-$month-01"));
        if (SECOND_PAYOUT_DAY > $last_day) {
            $payout_date = new DateTime("$year-$month-$last_day");
        }
    }
    
    // If payout date is a Sunday, move to the previous day
    if ($payout_date->format('N') == 7) { // 7 = Sunday
        $payout_date->modify('-1 day');
    }
    
    // TODO: Check if payout date is a holiday and adjust accordingly
    // This would require a function to check against a holiday list
    
    return $payout_date->format('Y-m-d');
}

/**
 * Calculate the number of months between two dates
 *
 * @param string $start_date The start date (Y-m-d format)
 * @param string $end_date The end date (Y-m-d format)
 * @return int The number of months between the dates
 */
function months_between($start_date, $end_date) {
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $interval = $start->diff($end);
    
    return $interval->y * 12 + $interval->m;
}

/**
 * Calculate the number of years between two dates
 *
 * @param string $start_date The start date (Y-m-d format)
 * @param string $end_date The end date (Y-m-d format)
 * @return int The number of years between the dates
 */
function years_between($start_date, $end_date) {
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $interval = $start->diff($end);
    
    return $interval->y;
}

/**
 * Calculate pro-rated Service Incentive Leave (SIL) credits
 *
 * @param string $hire_date Employee's hire date (Y-m-d format)
 * @return float The prorated SIL credits
 */
function calculate_prorated_sil($hire_date) {
    $hire = new DateTime($hire_date);
    $hire_month = (int)$hire->format('n'); // 1-12
    
    $prorated_credits = [
        1 => 4.58,  // January
        2 => 4.17,  // February
        3 => 3.75,  // March
        4 => 3.33,  // April
        5 => 2.92,  // May
        6 => 2.50,  // June
        7 => 2.08,  // July
        8 => 1.67,  // August
        9 => 1.25,  // September
        10 => 0.83, // October
        11 => 0.42, // November
        12 => 0     // December
    ];
    
    return $prorated_credits[$hire_month] ?? 0;
}

/**
 * Calculate leave credits for officer-level employees
 *
 * @param string $probation_end_date End of probation date (Y-m-d format)
 * @return float The leave credits
 */
function calculate_officer_leave_credits($probation_end_date) {
    $end_date = new DateTime($probation_end_date);
    $end_month = (int)$end_date->format('n'); // 1-12
    
    $leave_credits = [
        1 => 5.00,  // January
        2 => 4.00,  // February
        3 => 3.50,  // March
        4 => 3.00,  // April
        5 => 3.00,  // May
        6 => 2.50,  // June
        7 => 2.00,  // July
        8 => 1.50,  // August
        9 => 1.00,  // September
        10 => 1.00, // October
        11 => 0.50, // November
        12 => 0.00  // December
    ];
    
    return $leave_credits[$end_month] ?? 0;
}

/**
 * Check if a date is within a payroll cut-off period
 *
 * @param string $date The date to check (Y-m-d format)
 * @param int $month The month (1-12)
 * @param int $year The year (YYYY)
 * @param int $period The period (1 or 2)
 * @return bool True if date is within cut-off period, false otherwise
 */
function is_within_cutoff_period($date, $month, $year, $period) {
    $cutoff = get_payroll_cutoff_dates($month, $year, $period);
    $check_date = new DateTime($date);
    $start_date = new DateTime($cutoff['start_date']);
    $end_date = new DateTime($cutoff['end_date']);
    
    return $check_date >= $start_date && $check_date <= $end_date;
}

/**
 * Convert a time string to minutes
 *
 * @param string $time The time string (HH:MM:SS or HH:MM)
 * @return int The time in minutes
 */
function time_to_minutes($time) {
    $time_parts = explode(':', $time);
    $hours = (int)$time_parts[0];
    $minutes = isset($time_parts[1]) ? (int)$time_parts[1] : 0;
    
    return ($hours * 60) + $minutes;
}

/**
 * Convert minutes to a time string
 *
 * @param int $minutes The time in minutes
 * @param bool $include_seconds Whether to include seconds in output (default: false)
 * @return string The time string (HH:MM:SS or HH:MM)
 */
function minutes_to_time($minutes, $include_seconds = false) {
    $hours = floor($minutes / 60);
    $mins = $minutes % 60;
    
    if ($include_seconds) {
        return sprintf('%02d:%02d:00', $hours, $mins);
    }
    
    return sprintf('%02d:%02d', $hours, $mins);
}

/**
 * Calculate the difference between two times in minutes
 *
 * @param string $start_time The start time (HH:MM:SS or HH:MM)
 * @param string $end_time The end time (HH:MM:SS or HH:MM)
 * @return int The difference in minutes
 */
function time_diff_minutes($start_time, $end_time) {
    $start_minutes = time_to_minutes($start_time);
    $end_minutes = time_to_minutes($end_time);
    
    // Handle overnight shifts
    if ($end_minutes < $start_minutes) {
        $end_minutes += 24 * 60; // Add 24 hours
    }
    
    return $end_minutes - $start_minutes;
}

/**
 * Format a time difference as hours and minutes
 *
 * @param int $minutes The time difference in minutes
 * @return string The formatted time difference (e.g., "8 hrs 30 mins")
 */
function format_time_diff($minutes) {
    $hours = floor($minutes / 60);
    $mins = $minutes % 60;
    
    $result = '';
    
    if ($hours > 0) {
        $result .= "$hours hr" . ($hours != 1 ? 's' : '') . ' ';
    }
    
    if ($mins > 0 || $hours == 0) {
        $result .= "$mins min" . ($mins != 1 ? 's' : '');
    }
    
    return trim($result);
}

/**
 * Get current payroll period
 *
 * @return array Array with month, year, and period keys
 */
function get_current_payroll_period() {
    $today = new DateTime('today');
    $day = (int)$today->format('j');
    $month = (int)$today->format('n');
    $year = (int)$today->format('Y');
    
    // First period: 11th to 25th
    if ($day >= FIRST_CUTOFF_START && $day <= FIRST_CUTOFF_END) {
        return [
            'month' => $month,
            'year' => $year,
            'period' => 1
        ];
    } 
    // Second period: 26th to end of month
    else if ($day >= SECOND_CUTOFF_START) {
        return [
            'month' => $month,
            'year' => $year,
            'period' => 2
        ];
    } 
    // Second period continued: 1st to 10th of the next month
    else if ($day <= SECOND_CUTOFF_END) {
        // Previous month (because we're in the 1-10 day range of the current month)
        $prev_month = ($month == 1) ? 12 : $month - 1;
        $prev_year = ($month == 1) ? $year - 1 : $year;
        
        return [
            'month' => $prev_month,
            'year' => $prev_year,
            'period' => 2
        ];
    }
    
    // Fallback (shouldn't reach here)
    return [
        'month' => $month,
        'year' => $year,
        'period' => 1
    ];
}