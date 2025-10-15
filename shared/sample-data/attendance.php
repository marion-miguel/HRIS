<?php
/**
 * Sample Attendance Data
 * 
 * This file contains sample data for employee attendance.
 * Used for development and testing purposes.
 * 
 * @package HRIS
 * @subpackage SampleData
 * @version 1.0.0
 */

// Prevent direct script access
if (!defined('HRIS_SYSTEM')) {
    die('Direct access to this file is not allowed.');
}

/**
 * Sample Attendance Records Array (Most Recent Week)
 */
$current_date = date('Y-m-d');
$day_of_week = date('w', strtotime($current_date));
$start_of_week = date('Y-m-d', strtotime("-$day_of_week days", strtotime($current_date)));

// Sample attendance records for the current week
$attendance_records = [
    // Juan Dela Cruz (CEO) - Regular office hours
    [
        'id' => 1,
        'employee_id' => 1,
        'date' => date('Y-m-d', strtotime("$start_of_week +0 days")), // Monday
        'time_in' => '08:30:00',
        'time_out' => '17:45:00',
        'status' => 'present',
        'work_hours' => 9.25,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 2,
        'employee_id' => 1,
        'date' => date('Y-m-d', strtotime("$start_of_week +1 days")), // Tuesday
        'time_in' => '08:15:00',
        'time_out' => '17:30:00',
        'status' => 'present',
        'work_hours' => 9.25,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 3,
        'employee_id' => 1,
        'date' => date('Y-m-d', strtotime("$start_of_week +2 days")), // Wednesday
        'time_in' => '08:10:00',
        'time_out' => '18:15:00',
        'status' => 'present',
        'work_hours' => 10.08,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 45,
        'remarks' => 'Extended meeting with investors',
        'is_approved' => true,
        'approved_by' => 2, // Maria Santos (CFO)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 4,
        'employee_id' => 1,
        'date' => date('Y-m-d', strtotime("$start_of_week +3 days")), // Thursday
        'time_in' => '08:00:00',
        'time_out' => '17:30:00',
        'status' => 'present',
        'work_hours' => 9.5,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 5,
        'employee_id' => 1,
        'date' => date('Y-m-d', strtotime("$start_of_week +4 days")), // Friday
        'time_in' => '08:20:00',
        'time_out' => '17:30:00',
        'status' => 'present',
        'work_hours' => 9.17,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    
    // Maria Santos (CFO) - Regular office hours with some overtime
    [
        'id' => 6,
        'employee_id' => 2,
        'date' => date('Y-m-d', strtotime("$start_of_week +0 days")), // Monday
        'time_in' => '08:05:00',
        'time_out' => '17:45:00',
        'status' => 'present',
        'work_hours' => 9.67,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 15,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 7,
        'employee_id' => 2,
        'date' => date('Y-m-d', strtotime("$start_of_week +1 days")), // Tuesday
        'time_in' => '07:55:00',
        'time_out' => '18:30:00',
        'status' => 'present',
        'work_hours' => 10.58,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 60,
        'remarks' => 'Month-end financial review',
        'is_approved' => true,
        'approved_by' => 1, // Juan Dela Cruz (CEO)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 8,
        'employee_id' => 2,
        'date' => date('Y-m-d', strtotime("$start_of_week +2 days")), // Wednesday
        'time_in' => '08:10:00',
        'time_out' => '17:40:00',
        'status' => 'present',
        'work_hours' => 9.5,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 10,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 9,
        'employee_id' => 2,
        'date' => date('Y-m-d', strtotime("$start_of_week +3 days")), // Thursday
        'time_in' => '08:30:00',
        'time_out' => '17:30:00',
        'status' => 'present',
        'work_hours' => 9,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 10,
        'employee_id' => 2,
        'date' => date('Y-m-d', strtotime("$start_of_week +4 days")), // Friday
        'time_in' => null,
        'time_out' => null,
        'status' => 'on_leave',
        'work_hours' => 0,
'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => 'Vacation leave (approved)',
        'is_approved' => true,
        'approved_by' => 1, // Juan Dela Cruz (CEO)
        'approved_at' => date('Y-m-d H:i:s', strtotime("-3 days")),
    ],
    
    // Roberto Reyes (HR Manager) - Some tardiness
    [
        'id' => 11,
        'employee_id' => 3,
        'date' => date('Y-m-d', strtotime("$start_of_week +0 days")), // Monday
        'time_in' => '08:45:00',
        'time_out' => '17:30:00',
        'status' => 'present',
        'work_hours' => 8.75,
        'late_minutes' => 15,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => 'Traffic due to heavy rain',
        'is_approved' => true,
        'approved_by' => 1, // Juan Dela Cruz (CEO)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 12,
        'employee_id' => 3,
        'date' => date('Y-m-d', strtotime("$start_of_week +1 days")), // Tuesday
        'time_in' => '08:15:00',
        'time_out' => '17:30:00',
        'status' => 'present',
        'work_hours' => 9.25,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 13,
        'employee_id' => 3,
        'date' => date('Y-m-d', strtotime("$start_of_week +2 days")), // Wednesday
        'time_in' => '08:50:00',
        'time_out' => '18:00:00',
        'status' => 'present',
        'work_hours' => 9.17,
        'late_minutes' => 20,
        'undertime_minutes' => 0,
        'overtime_minutes' => 30,
        'remarks' => 'Extended work to complete employee onboarding documents',
        'is_approved' => true,
        'approved_by' => 1, // Juan Dela Cruz (CEO)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 14,
        'employee_id' => 3,
        'date' => date('Y-m-d', strtotime("$start_of_week +3 days")), // Thursday
        'time_in' => '08:10:00',
        'time_out' => '17:30:00',
        'status' => 'present',
        'work_hours' => 9.33,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 15,
        'employee_id' => 3,
        'date' => date('Y-m-d', strtotime("$start_of_week +4 days")), // Friday
        'time_in' => '09:00:00',
        'time_out' => '18:30:00',
        'status' => 'present',
        'work_hours' => 9.5,
        'late_minutes' => 30,
        'undertime_minutes' => 0,
        'overtime_minutes' => 60,
        'remarks' => 'Late due to car trouble; overtime to complete monthly HR reports',
        'is_approved' => true,
        'approved_by' => 1, // Juan Dela Cruz (CEO)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    
    // John Cruz (AMC-NE Site Supervisor)
    [
        'id' => 16,
        'employee_id' => 11,
        'date' => date('Y-m-d', strtotime("$start_of_week +0 days")), // Monday
        'time_in' => '08:00:00',
        'time_out' => '17:00:00',
        'status' => 'present',
        'work_hours' => 9,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 17,
        'employee_id' => 11,
        'date' => date('Y-m-d', strtotime("$start_of_week +1 days")), // Tuesday
        'time_in' => '07:45:00',
        'time_out' => '18:15:00',
        'status' => 'present',
        'work_hours' => 10.5,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 75,
        'remarks' => 'Inventory count and reconciliation',
        'is_approved' => true,
        'approved_by' => 7, // Rafael Tan (Marketing Manager)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 18,
        'employee_id' => 11,
        'date' => date('Y-m-d', strtotime("$start_of_week +2 days")), // Wednesday
        'time_in' => '08:10:00',
        'time_out' => '17:00:00',
        'status' => 'present',
        'work_hours' => 8.83,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 19,
        'employee_id' => 11,
        'date' => date('Y-m-d', strtotime("$start_of_week +3 days")), // Thursday
        'time_in' => '08:00:00',
        'time_out' => '17:30:00',
        'status' => 'present',
        'work_hours' => 9.5,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 30,
        'remarks' => 'Extended work for new product orientation',
        'is_approved' => true,
        'approved_by' => 7, // Rafael Tan (Marketing Manager)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 20,
        'employee_id' => 11,
        'date' => date('Y-m-d', strtotime("$start_of_week +4 days")), // Friday
        'time_in' => '08:05:00',
        'time_out' => '17:00:00',
        'status' => 'present',
        'work_hours' => 8.92,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    
    // Sarah Reyes (AMC-NE Administrative Assistant)
    [
        'id' => 21,
        'employee_id' => 12,
        'date' => date('Y-m-d', strtotime("$start_of_week +0 days")), // Monday
        'time_in' => null,
        'time_out' => null,
        'status' => 'on_leave',
        'work_hours' => 0,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => 'Sick leave (approved)',
        'is_approved' => true,
        'approved_by' => 11, // John Cruz (Site Supervisor)
        'approved_at' => date('Y-m-d H:i:s', strtotime("-1 days")),
    ],
    [
        'id' => 22,
        'employee_id' => 12,
        'date' => date('Y-m-d', strtotime("$start_of_week +1 days")), // Tuesday
        'time_in' => null,
        'time_out' => null,
        'status' => 'on_leave',
        'work_hours' => 0,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => 'Sick leave (approved)',
        'is_approved' => true,
        'approved_by' => 11, // John Cruz (Site Supervisor)
        'approved_at' => date('Y-m-d H:i:s', strtotime("-1 days")),
    ],
    [
        'id' => 23,
        'employee_id' => 12,
        'date' => date('Y-m-d', strtotime("$start_of_week +2 days")), // Wednesday
        'time_in' => '08:15:00',
        'time_out' => '17:00:00',
        'status' => 'present',
        'work_hours' => 8.75,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 24,
        'employee_id' => 12,
        'date' => date('Y-m-d', strtotime("$start_of_week +3 days")), // Thursday
        'time_in' => '08:10:00',
        'time_out' => '17:15:00',
        'status' => 'present',
        'work_hours' => 9.08,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 15,
        'remarks' => 'Completed filing of documents',
        'is_approved' => true,
        'approved_by' => 11, // John Cruz (Site Supervisor)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 25,
        'employee_id' => 12,
        'date' => date('Y-m-d', strtotime("$start_of_week +4 days")), // Friday
        'time_in' => '08:30:00',
        'time_out' => '17:00:00',
        'status' => 'present',
        'work_hours' => 8.5,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    
    // Michael Santos (AMC-NE Sales Agent)
    [
        'id' => 26,
        'employee_id' => 13,
        'date' => date('Y-m-d', strtotime("$start_of_week +0 days")), // Monday
        'time_in' => '08:40:00',
        'time_out' => '17:00:00',
        'status' => 'present',
        'work_hours' => 8.33,
        'late_minutes' => 10,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => 'Slight tardiness due to traffic',
        'is_approved' => true,
        'approved_by' => 11, // John Cruz (Site Supervisor)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 27,
        'employee_id' => 13,
        'date' => date('Y-m-d', strtotime("$start_of_week +1 days")), // Tuesday
        'time_in' => '08:05:00',
        'time_out' => '17:30:00',
        'status' => 'present',
        'work_hours' => 9.42,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 30,
        'remarks' => 'Extended time to finish sales report',
        'is_approved' => true,
        'approved_by' => 11, // John Cruz (Site Supervisor)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 28,
        'employee_id' => 13,
        'date' => date('Y-m-d', strtotime("$start_of_week +2 days")), // Wednesday
        'time_in' => '08:00:00',
        'time_out' => '17:00:00',
        'status' => 'present',
        'work_hours' => 9,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => null,
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 29,
        'employee_id' => 13,
        'date' => date('Y-m-d', strtotime("$start_of_week +3 days")), // Thursday
        'time_in' => '08:15:00',
        'time_out' => '19:00:00',
        'status' => 'present',
        'work_hours' => 10.75,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 120,
        'remarks' => 'Sales event preparation and client meeting',
        'is_approved' => true,
        'approved_by' => 11, // John Cruz (Site Supervisor)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    [
        'id' => 30,
        'employee_id' => 13,
        'date' => date('Y-m-d', strtotime("$start_of_week +4 days")), // Friday
        'time_in' => '07:30:00',
        'time_out' => '17:30:00',
        'status' => 'present',
        'work_hours' => 10,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 30,
        'remarks' => 'Started early to prepare for sales event',
        'is_approved' => true,
        'approved_by' => 11, // John Cruz (Site Supervisor)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    
    // Special cases
    
    // Missing Time-in record - needs correction
    [
        'id' => 31,
        'employee_id' => 16, // Ricardo Lim (WB-LUC Site Supervisor)
        'date' => date('Y-m-d', strtotime("$start_of_week +0 days")), // Monday
        'time_in' => null,
        'time_out' => '17:30:00',
        'status' => 'present',
        'work_hours' => 9.5, // Will be updated after correction
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => 'Forgot to log time-in, correction needed',
        'is_approved' => false,
        'approved_by' => null,
        'approved_at' => null,
        'correction_requested' => true,
        'correction_status' => 'pending',
        'correction_remarks' => 'System error with biometrics, actual time-in was 8:00 AM',
        'correction_requested_by' => 16, // Ricardo Lim
        'correction_requested_at' => date('Y-m-d H:i:s', strtotime("-1 days")),
    ],
    
    // Official Business
    [
        'id' => 32,
        'employee_id' => 17, // Patricia Reyes (WB-LUC Administrative Assistant)
        'date' => date('Y-m-d', strtotime("$start_of_week +2 days")), // Wednesday
        'time_in' => null,
        'time_out' => null,
        'status' => 'official_business',
        'work_hours' => 8, // Standard work day
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => 'Official Business - Document filing at government office',
        'is_approved' => true,
        'approved_by' => 16, // Ricardo Lim (Site Supervisor)
        'approved_at' => date('Y-m-d H:i:s', strtotime("-3 days")),
    ],
    
    // Absent without notice
    [
        'id' => 33,
        'employee_id' => 18, // Javier Martinez (WB-LUC Sales Agent)
        'date' => date('Y-m-d', strtotime("$start_of_week +1 days")), // Tuesday
        'time_in' => null,
        'time_out' => null,
        'status' => 'absent',
        'work_hours' => 0,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 0,
        'remarks' => 'Absent without notice',
        'is_approved' => true,
        'approved_by' => 16, // Ricardo Lim (Site Supervisor)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    
    // Half-day (undertime)
    [
        'id' => 34,
        'employee_id' => 19, // Catherine Villanueva (WB-LUC Sales Agent)
        'date' => date('Y-m-d', strtotime("$start_of_week +3 days")), // Thursday
        'time_in' => '08:00:00',
        'time_out' => '12:30:00',
        'status' => 'present',
        'work_hours' => 4.5,
        'late_minutes' => 0,
        'undertime_minutes' => 240, // 4 hours
        'overtime_minutes' => 0,
        'remarks' => 'Half-day (personal emergency)',
        'is_approved' => true,
        'approved_by' => 16, // Ricardo Lim (Site Supervisor)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
    
    // Probationary employee
    [
        'id' => 35,
        'employee_id' => 21, // Marco Rivera (AMC-NE Sales Agent, Probationary)
        'date' => date('Y-m-d', strtotime("$start_of_week +0 days")), // Monday
        'time_in' => '07:45:00',
        'time_out' => '17:15:00',
        'status' => 'present',
        'work_hours' => 9.5,
        'late_minutes' => 0,
        'undertime_minutes' => 0,
        'overtime_minutes' => 15,
        'remarks' => '',
        'is_approved' => true,
        'approved_by' => 11, // John Cruz (Site Supervisor)
        'approved_at' => date('Y-m-d H:i:s'),
    ],
];

return $attendance_records;