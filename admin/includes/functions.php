<?php
/**
 * Admin Helper Functions
 * 
 * This file contains helper functions specifically for the admin section
 * of the HRIS application. These functions handle common tasks without
 * direct database access.
 *
 * @package HRIS
 * @subpackage Admin
 */

/**
 * Format a date based on the system's default format
 *
 * @param string|null $date Date string to format
 * @param string $format PHP date format (default: Y-m-d)
 * @return string Formatted date or empty string if date is invalid
 */
function formatDate($date, $format = 'Y-m-d') {
    if (empty($date)) {
        return '';
    }
    
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return '';
    }
    
    return date($format, $timestamp);
}

/**
 * Format a datetime for display
 *
 * @param string|null $datetime Datetime string to format
 * @param string $format PHP date format (default: M d, Y h:i A)
 * @return string Formatted datetime or empty string if datetime is invalid
 */
function formatDateTime($datetime, $format = 'M d, Y h:i A') {
    if (empty($datetime)) {
        return '';
    }
    
    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return '';
    }
    
    return date($format, $timestamp);
}

/**
 * Format a number as currency
 *
 * @param float|string $amount Amount to format
 * @param string $currency Currency symbol (default: ₱ for Philippine Peso)
 * @return string Formatted currency amount
 */
function formatCurrency($amount, $currency = '₱') {
    return $currency . ' ' . number_format((float)$amount, 2, '.', ',');
}

/**
 * Generate page title based on current page
 *
 * @param string $page Current page name
 * @param string|null $subPage Sub-page name if applicable
 * @return string Formatted page title
 */
function getPageTitle($page, $subPage = null) {
    $title = ucfirst($page);
    
    if ($subPage) {
        $title .= ' - ' . ucfirst($subPage);
    }
    
    return $title . ' | HRIS Admin';
}

/**
 * Check if a string contains a specific value
 *
 * @param string $haystack String to search within
 * @param string $needle String to search for
 * @return bool True if needle is found in haystack
 */
function stringContains($haystack, $needle) {
    return strpos($haystack, $needle) !== false;
}

/**
 * Truncate a string to a maximum length and append ellipsis
 *
 * @param string $string String to truncate
 * @param int $length Maximum length
 * @param string $append String to append if truncated
 * @return string Truncated string
 */
function truncateString($string, $length = 100, $append = '...') {
    if (strlen($string) <= $length) {
        return $string;
    }
    
    return substr($string, 0, $length) . $append;
}

/**
 * Create breadcrumb navigation
 *
 * @param array $items Array of breadcrumb items [label => url]
 * @return string HTML breadcrumb navigation
 */
function generateBreadcrumbs($items) {
    $html = '<div class="breadcrumb">';
    $html .= '<a href="' . BASE_URL . 'admin/index.php"><i class="fa fa-home"></i> Home</a>';
    
    foreach ($items as $label => $url) {
        $html .= '<span class="breadcrumb-separator">/</span>';
        
        if (!empty($url)) {
            $html .= '<a href="' . htmlspecialchars($url) . '">' . htmlspecialchars($label) . '</a>';
        } else {
            $html .= '<span class="current-page">' . htmlspecialchars($label) . '</span>';
        }
    }
    
    $html .= '</div>';
    
    return $html;
}

/**
 * Generate a unique ID for elements
 *
 * @param string $prefix Prefix for the ID
 * @return string Unique ID
 */
function generateUniqueId($prefix = 'element') {
    return $prefix . '_' . uniqid();
}

/**
 * Display a status badge with appropriate color
 *
 * @param string $status Status text
 * @return string HTML for status badge
 */
function getStatusBadge($status) {
    $statusClass = 'badge-secondary';
    $status = strtolower($status);
    
    if ($status === 'active' || $status === 'approved' || $status === 'completed') {
        $statusClass = 'badge-success';
    } elseif ($status === 'pending' || $status === 'in progress') {
        $statusClass = 'badge-warning';
    } elseif ($status === 'inactive' || $status === 'rejected' || $status === 'failed') {
        $statusClass = 'badge-danger';
    } elseif ($status === 'draft') {
        $statusClass = 'badge-info';
    }
    
    return '<span class="badge ' . $statusClass . '">' . ucfirst(htmlspecialchars($status)) . '</span>';
}

/**
 * Create a formatted alert message
 *
 * @param string $message Alert message
 * @param string $type Alert type (success, danger, warning, info)
 * @param bool $dismissible Whether the alert can be dismissed
 * @return string HTML for alert message
 */
function createAlert($message, $type = 'info', $dismissible = true) {
    $alertClass = 'alert-' . $type;
    $dismissButton = '';
    
    if ($dismissible) {
        $alertClass .= ' alert-dismissible';
        $dismissButton = '<button type="button" class="close" data-dismiss="alert">&times;</button>';
    }
    
    return '<div class="alert ' . $alertClass . '">' . $dismissButton . $message . '</div>';
}

/**
 * Convert a PHP array to a JavaScript array (JSON)
 *
 * @param array $array PHP array to convert
 * @return string JavaScript array as a string
 */
function arrayToJs($array) {
    return json_encode($array);
}

/**
 * Validate email address
 *
 * @param string $email Email address to validate
 * @return bool True if email is valid
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number format
 * Allows formats like: +63 XXX XXX XXXX, +63XXXXXXXXXX, 09XXXXXXXXX
 *
 * @param string $phone Phone number to validate
 * @return bool True if phone number is valid
 */
function isValidPhone($phone) {
    // Remove spaces, dashes, and parentheses
    $phone = preg_replace('/[\s\-\(\)]/', '', $phone);
    
    // Check for Philippine mobile number format
    return preg_match('/^(\+63|0)[0-9]{10}$/', $phone) === 1;
}

/**
 * Check if a given date is a holiday based on the system's holiday calendar
 * 
 * @param string $date Date to check in Y-m-d format
 * @param string|null $location Location code to check location-specific holidays
 * @return bool|array False if not a holiday, or holiday details if it is
 */
function isHoliday($date, $location = null) {
    // This is a placeholder - implement actual holiday checking from database
    // For demonstration, return false
    return false;
}

/**
 * Calculate employee age based on birthdate
 *
 * @param string $birthdate Birthdate in any format parsable by strtotime
 * @return int|null Age in years or null if invalid date
 */
function calculateAge($birthdate) {
    if (empty($birthdate)) {
        return null;
    }
    
    $birthdateTimestamp = strtotime($birthdate);
    if ($birthdateTimestamp === false) {
        return null;
    }
    
    $age = date('Y') - date('Y', $birthdateTimestamp);
    
    // Adjust age if birthday hasn't occurred this year yet
    if (date('md') < date('md', $birthdateTimestamp)) {
        $age--;
    }
    
    return $age;
}

/**
 * Generate a select dropdown with options
 *
 * @param string $name Input name
 * @param array $options Array of options [value => label]
 * @param string $selected Selected value
 * @param array $attributes Additional attributes as key-value pairs
 * @return string HTML select element
 */
function generateSelectDropdown($name, $options, $selected = '', $attributes = []) {
    $attrString = '';
    foreach ($attributes as $key => $value) {
        $attrString .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
    }
    
    $html = '<select name="' . htmlspecialchars($name) . '"' . $attrString . '>';
    
    foreach ($options as $value => $label) {
        $selectedAttr = ($value == $selected) ? ' selected' : '';
        $html .= '<option value="' . htmlspecialchars($value) . '"' . $selectedAttr . '>' . htmlspecialchars($label) . '</option>';
    }
    
    $html .= '</select>';
    
    return $html;
}

/**
 * Calculate the number of working days between two dates
 * Excludes weekends and holidays
 *
 * @param string $startDate Start date in Y-m-d format
 * @param string $endDate End date in Y-m-d format
 * @param string|null $location Location code for location-specific holidays
 * @return int Number of working days
 */
function getWorkingDays($startDate, $endDate, $location = null) {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $end->modify('+1 day'); // Include the end date
    
    $interval = new DateInterval('P1D');
    $dateRange = new DatePeriod($start, $interval, $end);
    
    $workingDays = 0;
    
    foreach ($dateRange as $date) {
        $dayOfWeek = $date->format('N');
        
        // Skip weekends (6 = Saturday, 7 = Sunday)
        if ($dayOfWeek >= 6) {
            continue;
        }
        
        // Skip holidays
        if (isHoliday($date->format('Y-m-d'), $location)) {
            continue;
        }
        
        $workingDays++;
    }
    
    return $workingDays;
}

/**
 * Generate pagination links
 *
 * @param int $currentPage Current page number
 * @param int $totalPages Total number of pages
 * @param string $urlPattern URL pattern with {page} placeholder
 * @return string HTML pagination links
 */
function generatePagination($currentPage, $totalPages, $urlPattern) {
    if ($totalPages <= 1) {
        return '';
    }
    
    $html = '<div class="pagination-container"><ul class="pagination">';
    
    // Previous page link
    if ($currentPage > 1) {
        $prevUrl = str_replace('{page}', $currentPage - 1, $urlPattern);
        $html .= '<li class="page-item"><a class="page-link" href="' . $prevUrl . '">Previous</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Previous</span></li>';
    }
    
    // Page numbers
    $startPage = max(1, $currentPage - 2);
    $endPage = min($totalPages, $currentPage + 2);
    
    if ($startPage > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . str_replace('{page}', 1, $urlPattern) . '">1</a></li>';
        if ($startPage > 2) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    for ($i = $startPage; $i <= $endPage; $i++) {
        if ($i == $currentPage) {
            $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
        } else {
            $pageUrl = str_replace('{page}', $i, $urlPattern);
            $html .= '<li class="page-item"><a class="page-link" href="' . $pageUrl . '">' . $i . '</a></li>';
        }
    }
    
    if ($endPage < $totalPages) {
        if ($endPage < $totalPages - 1) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $html .= '<li class="page-item"><a class="page-link" href="' . str_replace('{page}', $totalPages, $urlPattern) . '">' . $totalPages . '</a></li>';
    }
    
    // Next page link
    if ($currentPage < $totalPages) {
        $nextUrl = str_replace('{page}', $currentPage + 1, $urlPattern);
        $html .= '<li class="page-item"><a class="page-link" href="' . $nextUrl . '">Next</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Next</span></li>';
    }
    
    $html .= '</ul></div>';
    
    return $html;
}

/**
 * Escape HTML special characters
 *
 * @param string $val Value to escape
 * @return string Escaped string
 */
if (!function_exists('e')) {
    function e($val) {
        return htmlspecialchars($val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}