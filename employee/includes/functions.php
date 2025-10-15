<?php
/**
 * Employee Portal - Helper Functions
 * 
 * Common utility functions used throughout the employee portal
 * 
 * @package HRIS
 * @subpackage Employee
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/HRIS/employee/');
}

/**
 * Safely get a value from the $_GET superglobal
 *
 * @param string $key The key to look for
 * @param mixed $default The default value to return if the key is not found
 * @param bool $sanitize Whether to sanitize the value
 * @return mixed The value or the default
 */
function getParam($key, $default = null, $sanitize = true) {
    $value = isset($_GET[$key]) ? $_GET[$key] : $default;
    return $sanitize ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8') : $value;
}

/**
 * Safely get a value from the $_POST superglobal
 *
 * @param string $key The key to look for
 * @param mixed $default The default value to return if the key is not found
 * @param bool $sanitize Whether to sanitize the value
 * @return mixed The value or the default
 */
function postParam($key, $default = null, $sanitize = true) {
    $value = isset($_POST[$key]) ? $_POST[$key] : $default;
    return $sanitize ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8') : $value;
}

/**
 * Format a date according to the system settings
 *
 * @param string|int $date The date to format (can be a string or a timestamp)
 * @param string $format The format to use (default: 'Y-m-d')
 * @return string The formatted date
 */
function formatDate($date, $format = 'Y-m-d') {
    if (is_numeric($date)) {
        return date($format, $date);
    }
    
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return 'Invalid date';
    }
    
    return date($format, $timestamp);
}

/**
 * Format a datetime according to the system settings
 *
 * @param string|int $datetime The datetime to format (can be a string or a timestamp)
 * @param string $format The format to use (default: 'Y-m-d H:i:s')
 * @return string The formatted datetime
 */
function formatDateTime($datetime, $format = 'Y-m-d H:i:s') {
    return formatDate($datetime, $format);
}

/**
 * Format a time according to the system settings
 *
 * @param string|int $time The time to format (can be a string or a timestamp)
 * @param string $format The format to use (default: 'H:i:s')
 * @return string The formatted time
 */
function formatTime($time, $format = 'H:i:s') {
    if (is_numeric($time)) {
        return date($format, $time);
    }
    
    if (strpos($time, ':') !== false) {
        // If it's just a time string like "14:30:00"
        list($hours, $minutes, $seconds) = explode(':', $time);
        $timestamp = mktime($hours, $minutes, $seconds);
        return date($format, $timestamp);
    }
    
    $timestamp = strtotime($time);
    if ($timestamp === false) {
        return 'Invalid time';
    }
    
    return date($format, $timestamp);
}

/**
 * Format a currency amount according to the system settings
 *
 * @param float $amount The amount to format
 * @param string $currency The currency code (default: 'PHP')
 * @return string The formatted amount
 */
function formatCurrency($amount, $currency = 'PHP') {
    if ($currency == 'PHP') {
        return '₱' . number_format($amount, 2, '.', ',');
    }
    
    return $currency . ' ' . number_format($amount, 2, '.', ',');
}

/**
 * Generate a pagination control
 *
 * @param int $currentPage The current page
 * @param int $totalPages The total number of pages
 * @param string $urlPattern The URL pattern to use (use %d for the page number)
 * @return string The generated pagination control
 */
function generatePagination($currentPage, $totalPages, $urlPattern) {
    if ($totalPages <= 1) {
        return '';
    }
    
    $output = '<div class="pagination">';
    
    // Previous button
    if ($currentPage > 1) {
        $output .= '<a href="' . sprintf($urlPattern, $currentPage - 1) . '" class="pagination-prev"><i class="fa fa-chevron-left"></i></a>';
    } else {
        $output .= '<span class="pagination-prev disabled"><i class="fa fa-chevron-left"></i></span>';
    }
    
    // Page numbers
    $start = max(1, $currentPage - 2);
    $end = min($totalPages, $currentPage + 2);
    
    if ($start > 1) {
        $output .= '<a href="' . sprintf($urlPattern, 1) . '">1</a>';
        if ($start > 2) {
            $output .= '<span class="pagination-ellipsis">...</span>';
        }
    }
    
    for ($i = $start; $i <= $end; $i++) {
        if ($i == $currentPage) {
            $output .= '<span class="pagination-current">' . $i . '</span>';
        } else {
            $output .= '<a href="' . sprintf($urlPattern, $i) . '">' . $i . '</a>';
        }
    }
    
    if ($end < $totalPages) {
        if ($end < $totalPages - 1) {
            $output .= '<span class="pagination-ellipsis">...</span>';
        }
        $output .= '<a href="' . sprintf($urlPattern, $totalPages) . '">' . $totalPages . '</a>';
    }
    
    // Next button
    if ($currentPage < $totalPages) {
        $output .= '<a href="' . sprintf($urlPattern, $currentPage + 1) . '" class="pagination-next"><i class="fa fa-chevron-right"></i></a>';
    } else {
        $output .= '<span class="pagination-next disabled"><i class="fa fa-chevron-right"></i></span>';
    }
    
    $output .= '</div>';
    
    return $output;
}

/**
 * Get the leave balance for the current user
 * This is a placeholder function - in a real system, this would query the database
 *
 * @param int $employeeId The employee ID
 * @param string $leaveType The leave type (optional)
 * @return array|float The leave balance(s)
 */
function getLeaveBalance($employeeId, $leaveType = null) {
    // This is a placeholder - in a real system, this would query the database
    $balances = [
        'SIL' => 5.0,    // Service Incentive Leave
        'VL' => 0.0,     // Vacation Leave
        'SL' => 0.0      // Sick Leave
    ];
    
    if ($leaveType !== null) {
        return $balances[$leaveType] ?? 0.0;
    }
    
    return $balances;
}

/**
 * Get the resignation status text based on status code
 *
 * @param string $statusCode The status code
 * @return string The status text
 */
function getResignationStatusText($statusCode) {
    $statuses = [
        'pending' => 'Pending Initial Review',
        'initial_approved' => 'Approved by Manager',
        'initial_rejected' => 'Rejected by Manager',
        'hr_approved' => 'Approved by HR',
        'hr_rejected' => 'Rejected by HR',
        'admin_approved' => 'Approved by Admin',
        'admin_rejected' => 'Rejected by Admin',
        'final_approved' => 'Approved - Clearance Process Started',
        'clearance_pending' => 'Clearance In Progress',
        'clearance_completed' => 'Clearance Completed',
        'backpay_pending' => 'Backpay Processing',
        'backpay_completed' => 'Backpay Completed',
        'completed' => 'Resignation Process Completed'
    ];
    
    return $statuses[$statusCode] ?? 'Unknown Status';
}

/**
 * Get the resignation status color based on status code
 *
 * @param string $statusCode The status code
 * @return string The status color class
 */
function getResignationStatusColor($statusCode) {
    $colors = [
        'pending' => 'status-pending',
        'initial_approved' => 'status-progress',
        'initial_rejected' => 'status-rejected',
        'hr_approved' => 'status-progress',
        'hr_rejected' => 'status-rejected',
        'admin_approved' => 'status-progress',
        'admin_rejected' => 'status-rejected',
        'final_approved' => 'status-progress',
        'clearance_pending' => 'status-progress',
        'clearance_completed' => 'status-progress',
        'backpay_pending' => 'status-progress',
        'backpay_completed' => 'status-progress',
        'completed' => 'status-completed'
    ];
    
    return $colors[$statusCode] ?? 'status-pending';
}

/**
 * Check if the current employee is eligible to file a resignation
 * This is a placeholder function - in a real system, this would check the employee's status
 *
 * @param int $employeeId The employee ID
 * @return bool True if eligible, false otherwise
 */
function isEligibleForResignation($employeeId) {
    // This is a placeholder - in a real system, this would query the database
    // to check if the employee is already in the resignation process, etc.
    return true;
}

/**
 * Display a flash message to the user
 *
 * @param string $type The message type (success, error, warning, info)
 * @param string $message The message text
 */
function flashMessage($type, $message) {
    if (!isset($_SESSION['flash_messages'])) {
        $_SESSION['flash_messages'] = [];
    }
    
    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Display and then clear any flash messages
 */
function displayFlashMessages() {
    if (isset($_SESSION['flash_messages']) && !empty($_SESSION['flash_messages'])) {
        foreach ($_SESSION['flash_messages'] as $message) {
            echo '<div class="alert alert-' . htmlspecialchars($message['type']) . '">';
            echo htmlspecialchars($message['message']);
            echo '</div>';
        }
        
        // Clear the flash messages
        $_SESSION['flash_messages'] = [];
    }
}

/**
 * Basic formatters
 */
function basic_formatDate($date) {
    if (empty($date)) return '-';
    return date('F j, Y', strtotime($date));
}
function basic_formatDateTime($dt) {
    if (empty($dt)) return '-';
    return date('M j, Y h:i A', strtotime($dt));
}
function basic_formatTime($t) {
    if (empty($t)) return '-';
    return date('h:i A', strtotime($t));
}

/**
 * Resignation helpers (simple mapping)
 */
function basic_getResignationStatusText($status) {
    $map = [
        'pending_manager' => 'Awaiting Manager Approval',
        'pending_hr' => 'Awaiting HR Approval',
        'approved' => 'Approved',
        'rejected' => 'Rejected'
    ];
    return $map[$status] ?? ucfirst(str_replace('_', ' ', $status ?? 'Unknown'));
}
function basic_getResignationStatusColor($status) {
    $map = [
        'pending_manager' => 'badge-warning',
        'pending_hr' => 'badge-info',
        'approved' => 'badge-success',
        'rejected' => 'badge-danger'
    ];
    return $map[$status] ?? 'badge-secondary';
}

/**
 * Minimal logger (no-op for now)
 */
function logUserActivity($userId, $action, $message = '') {
    // For a real app, write to DB or file. For now, keep in session for debug.
    if (!isset($_SESSION['_activity_log'])) $_SESSION['_activity_log'] = [];
    $_SESSION['_activity_log'][] = [
        'user' => $userId, 'action' => $action, 'message' => $message, 'ts' => date('c')
    ];
}

/**
 * Safe echo helper
 */
function e($val) {
    return htmlspecialchars($val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>